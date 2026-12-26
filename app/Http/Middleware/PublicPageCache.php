<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response as LaravelResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class PublicPageCache
{
    public const VERSION_KEY = 'public_page_cache.version';

    public const TTL_SECONDS = 300;

    private const CACHE_CONTROL = 'public, max-age=300, s-maxage=600';

    /**
     * Paths excluded from full-page caching (auth, CMS, CSRF forms, feeds, machine endpoints).
     *
     * @var list<string>
     */
    private const EXCLUDED_PATHS = [
        'admin',
        'admin/*',
        'login',
        'logout',
        'kontak',
        'kontak/*',
        'customer-service/linkedin',
        'api/*',
        'preview-*',
        'sitemap.xml',
        'robots.txt',
        'llms.txt',
        'llms-full.txt',
        '.well-known/*',
        'ai-catalog.json',
        'data/*',
        'up',
    ];

    /**
     * Serve and populate full-page response cache for public guest GET/HEAD HTML pages.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! (bool) config('app.public_page_cache', ! app()->runningUnitTests())) {
            return $next($request);
        }

        if (! $this->isCacheableRequest($request)) {
            return $next($request);
        }

        $cacheKey = $this->cacheKey($request);
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && isset($cached['content'], $cached['content_type'])) {
            $navSentinelValid = ! ($cached['nav_sentinel'] ?? false) || Cache::has('nav.services');

            if ($navSentinelValid) {
                $response = new LaravelResponse((string) $cached['content'], 200, [
                    'Content-Type' => (string) $cached['content_type'],
                ]);

                return $this->applyPublicCacheHeaders($response, 'HIT');
            }

            // Public data caches (nav.services) were flushed via CacheService::clearPublicCache().
            self::invalidate();
            $cacheKey = $this->cacheKey($request);
        }

        $response = $next($request);

        if (! $this->isCacheableResponse($request, $response)) {
            return $response;
        }

        $content = $response->getContent();
        if (! is_string($content) || $content === '') {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', 'text/html; charset=UTF-8');

        Cache::put($cacheKey, [
            'content' => $content,
            'content_type' => $contentType,
            'nav_sentinel' => Cache::has('nav.services'),
        ], self::TTL_SECONDS);

        return $this->applyPublicCacheHeaders($response, 'MISS');
    }

    /**
     * Bump the cache version key to invalidate all cached public HTML responses.
     */
    public static function invalidate(): void
    {
        Cache::forever(self::VERSION_KEY, uniqid('v', true));
    }

    private function isCacheableRequest(Request $request): bool
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return false;
        }

        if ((string) $request->getQueryString() !== '') {
            return false;
        }

        if ($request->is(self::EXCLUDED_PATHS)) {
            return false;
        }

        if ($this->isAuthenticatedRequest($request)) {
            return false;
        }

        return true;
    }

    private function isCacheableResponse(Request $request, Response $response): bool
    {
        if ($response->getStatusCode() !== 200) {
            return false;
        }

        if ($response->headers->has('Content-Encoding')) {
            return false;
        }

        $contentType = strtolower((string) $response->headers->get('Content-Type', ''));
        if (! str_contains($contentType, 'text/html')) {
            return false;
        }

        if ($this->isAuthenticatedRequest($request)) {
            return false;
        }

        return true;
    }

    private function isAuthenticatedRequest(Request $request): bool
    {
        if (Auth::hasUser() || $request->headers->has('Authorization')) {
            return true;
        }

        if ($this->hasAuthCookie($request)) {
            return true;
        }

        if ($request->hasSession() && $this->sessionHasAuthKey($request->session()->all())) {
            return true;
        }

        if (app()->bound('session.store') && app('session.store')->isStarted()) {
            if ($this->sessionHasAuthKey(app('session.store')->all())) {
                return true;
            }
        }

        return false;
    }

    private function hasAuthCookie(Request $request): bool
    {
        $sessionCookie = (string) config('session.cookie', '');
        if ($sessionCookie !== '' && $request->cookies->has($sessionCookie)) {
            return true;
        }

        foreach (array_keys($request->cookies->all()) as $cookieName) {
            if (is_string($cookieName) && str_starts_with($cookieName, 'remember_web_')) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function sessionHasAuthKey(array $data): bool
    {
        foreach (array_keys($data) as $key) {
            if (is_string($key) && str_starts_with($key, 'login_web_')) {
                return true;
            }
        }

        return false;
    }

    private function cacheKey(Request $request): string
    {
        $version = (string) Cache::get(self::VERSION_KEY, '1');
        $normalizedUrl = rtrim($request->getSchemeAndHttpHost() . '/' . ltrim($request->getPathInfo(), '/'), '/');

        return 'public_page_cache:' . $version . ':' . sha1($normalizedUrl);
    }

    private function applyPublicCacheHeaders(Response $response, string $cacheStatus): Response
    {
        $response->headers->remove('Set-Cookie');
        $response->headers->set('Cache-Control', self::CACHE_CONTROL);
        $response->headers->set('X-Page-Cache', $cacheStatus);

        return $response;
    }
}
