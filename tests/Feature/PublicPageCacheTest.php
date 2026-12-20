<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Middleware\PublicPageCache;
use App\Models\User;
use App\Services\CacheService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Cookie;
use Tests\TestCase;

class PublicPageCacheTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_public_page_cache_is_disabled_by_default_during_unit_tests(): void
    {
        $calls = 0;
        $handler = function () use (&$calls): Response {
            $calls++;

            return new Response('<html><body>Home</body></html>', 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
            ]);
        };

        $middleware = new PublicPageCache;
        $first = $middleware->handle(Request::create('/'), $handler);
        $second = $middleware->handle(Request::create('/'), $handler);

        $this->assertSame(2, $calls);
        $this->assertFalse($first->headers->has('X-Page-Cache'));
        $this->assertFalse($second->headers->has('X-Page-Cache'));
    }

    public function test_caches_guest_html_pages_strips_cookies_and_sets_public_headers(): void
    {
        config(['app.public_page_cache' => true]);

        $calls = 0;
        $handler = function () use (&$calls): Response {
            $calls++;
            $response = new Response('<html><body><h1>Drainusantara</h1></body></html>', 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
            ]);
            $response->headers->setCookie(Cookie::create('drainusantara-session', 'secret-session'));
            $response->headers->setCookie(Cookie::create('XSRF-TOKEN', 'secret-token'));

            return $response;
        };

        $middleware = new PublicPageCache;

        // First request: MISS, strips Set-Cookie, sets public Cache-Control
        $missRequest = Request::create('https://drainusantara.id/', 'GET', [], [], [], [
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
        ]);
        $miss = $middleware->handle($missRequest, $handler);

        $this->assertSame(1, $calls);
        $this->assertSame('MISS', $miss->headers->get('X-Page-Cache'));
        $this->assertEmpty($miss->headers->getCookies());
        $missCacheControl = strtolower((string) $miss->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', $missCacheControl);
        $this->assertStringContainsString('max-age=300', $missCacheControl);
        $this->assertStringContainsString('s-maxage=600', $missCacheControl);

        // Second request: HIT without invoking controller
        $hitRequest = Request::create('https://drainusantara.id/', 'GET', [], [], [], [
            'HTTP_USER_AGENT' => 'ClaudeBot/1.0',
        ]);
        $hit = $middleware->handle($hitRequest, $handler);

        $this->assertSame(1, $calls);
        $this->assertSame('HIT', $hit->headers->get('X-Page-Cache'));
        $this->assertSame('<html><body><h1>Drainusantara</h1></body></html>', $hit->getContent());
        $this->assertEmpty($hit->headers->getCookies());
        $hitCacheControl = strtolower((string) $hit->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', $hitCacheControl);
        $this->assertStringContainsString('max-age=300', $hitCacheControl);
        $this->assertStringContainsString('s-maxage=600', $hitCacheControl);

        // HEAD request shares cache cleanly
        $head = $middleware->handle(Request::create('https://drainusantara.id/', 'HEAD'), $handler);
        $this->assertSame(1, $calls);
        $this->assertSame('HIT', $head->headers->get('X-Page-Cache'));
        $this->assertEmpty($head->headers->getCookies());
    }

    public function test_invalidates_when_clear_public_cache_or_cache_flush_runs(): void
    {
        config(['app.public_page_cache' => true]);

        $calls = 0;
        $handler = function () use (&$calls): Response {
            $calls++;
            Cache::put('nav.services', ['wastafel'], 86400);

            return new Response("<html><body>Render #{$calls}</body></html>", 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
            ]);
        };

        $middleware = new PublicPageCache;
        $r1 = $middleware->handle(Request::create('/'), $handler);
        $this->assertSame('MISS', $r1->headers->get('X-Page-Cache'));
        $this->assertSame('<html><body>Render #1</body></html>', $r1->getContent());

        $r2 = $middleware->handle(Request::create('/'), $handler);
        $this->assertSame('HIT', $r2->headers->get('X-Page-Cache'));
        $this->assertSame('<html><body>Render #1</body></html>', $r2->getContent());

        // CacheService::clearPublicCache() forgets nav.services -> invalidates page cache
        CacheService::clearPublicCache();
        $r3 = $middleware->handle(Request::create('/'), $handler);
        $this->assertSame('MISS', $r3->headers->get('X-Page-Cache'));
        $this->assertSame('<html><body>Render #2</body></html>', $r3->getContent());

        // Cache::flush() also invalidates page cache
        Cache::flush();
        $r4 = $middleware->handle(Request::create('/'), $handler);
        $this->assertSame('MISS', $r4->headers->get('X-Page-Cache'));
        $this->assertSame('<html><body>Render #3</body></html>', $r4->getContent());
    }

    public static function excludedPathsProvider(): array
    {
        return [
            'admin root' => ['/admin'],
            'admin nested' => ['/admin/articles'],
            'login' => ['/login'],
            'logout' => ['/logout'],
            'kontak csrf form' => ['/kontak'],
            'linkedin csrf form' => ['/customer-service/linkedin'],
            'api' => ['/api/health'],
            'preview' => ['/preview-cards'],
            'sitemap.xml' => ['/sitemap.xml'],
            'robots.txt' => ['/robots.txt'],
            'llms.txt' => ['/llms.txt'],
            'well-known' => ['/.well-known/ai-catalog.json'],
            'ai-catalog alias' => ['/ai-catalog.json'],
            'data json' => ['/data/areas-index.json'],
            'health up' => ['/up'],
            'query string search' => ['/?q=wastafel'],
            'query string pagination' => ['/pengetahuan?page=2'],
        ];
    }

    #[DataProvider('excludedPathsProvider')]
    public function test_bypasses_excluded_paths_and_query_strings(string $uri): void
    {
        config(['app.public_page_cache' => true]);

        $middleware = new PublicPageCache;
        $response = $middleware->handle(
            Request::create($uri, 'GET'),
            fn () => new Response('<html><body>Dynamic</body></html>', 200, ['Content-Type' => 'text/html'])
        );

        $this->assertFalse($response->headers->has('X-Page-Cache'), "URI {$uri} must bypass PublicPageCache.");
    }

    public function test_bypasses_non_get_non_200_non_html_and_authenticated_requests(): void
    {
        config(['app.public_page_cache' => true]);
        $middleware = new PublicPageCache;
        $htmlHandler = fn () => new Response('<html><body>OK</body></html>', 200, ['Content-Type' => 'text/html']);

        // POST request
        $post = $middleware->handle(Request::create('/', 'POST'), $htmlHandler);
        $this->assertFalse($post->headers->has('X-Page-Cache'));

        // Non-200 status (301 / 404)
        $notFound = $middleware->handle(
            Request::create('/missing'),
            fn () => new Response('<html><body>404</body></html>', 404, ['Content-Type' => 'text/html'])
        );
        $this->assertFalse($notFound->headers->has('X-Page-Cache'));

        // Non-HTML Content-Type
        $json = $middleware->handle(
            Request::create('/feed'),
            fn () => new Response('{"ok":true}', 200, ['Content-Type' => 'application/json'])
        );
        $this->assertFalse($json->headers->has('X-Page-Cache'));

        // Session cookie present (logged-in browser)
        $cookieName = (string) config('session.cookie', 'laravel-session');
        $withCookie = $middleware->handle(
            Request::create('/', 'GET', [], [$cookieName => 'abc123']),
            $htmlHandler
        );
        $this->assertFalse($withCookie->headers->has('X-Page-Cache'));

        // Authorization header present
        $withAuthHeader = $middleware->handle(
            Request::create('/', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => 'Bearer token']),
            $htmlHandler
        );
        $this->assertFalse($withAuthHeader->headers->has('X-Page-Cache'));

        // Authenticated user via Auth::check()
        $user = new User;
        $user->id = 1;
        $this->actingAs($user);
        $authRes = $middleware->handle(Request::create('/'), $htmlHandler);
        $this->assertFalse($authRes->headers->has('X-Page-Cache'));
        $this->actingAsGuest();

        // Auth session key login_web_* present
        $this->withSession(['login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d' => 1]);
        $sessionAuthRes = $middleware->handle(Request::create('/'), $htmlHandler);
        $this->assertFalse($sessionAuthRes->headers->has('X-Page-Cache'));
    }

    public function test_robots_txt_and_areas_index_endpoints_pass_without_database(): void
    {
        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $content = $robots->getContent();
        $this->assertStringContainsString('User-agent: ClaudeBot', $content);
        $this->assertStringNotContainsString('User-agent: Claude-Bot', $content);
        foreach (['OAI-SearchBot', 'Claude-SearchBot', 'Claude-User', 'Perplexity-User', 'Applebot-Extended', 'Bingbot'] as $bot) {
            $this->assertStringContainsString('User-agent: ' . $bot, $content);
        }

        $areas = $this->get('/data/areas-index.json');
        $areas->assertOk();
        $this->assertStringContainsString('application/json', (string) $areas->headers->get('Content-Type'));
        $cacheControl = strtolower((string) $areas->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', $cacheControl);
        $this->assertStringContainsString('max-age=86400', $cacheControl);
        $items = $areas->json();
        $this->assertIsArray($items);
        $this->assertNotEmpty($items);
        $this->assertNotNull(collect($items)->firstWhere('name', 'Ciracas'));
        $this->assertSame('Kawasan', collect($items)->firstWhere('name', 'BSD City')['type']);
    }
}
