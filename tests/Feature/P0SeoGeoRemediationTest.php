<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Service;
use App\Models\User;
use App\Services\CacheService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Facade;
use Tests\TestCase;

class P0SeoGeoRemediationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    private function resetSeoFacades(): void
    {
        foreach (['seotools.json-ld-multi', 'seotools.metatags', 'seotools.opengraph', 'seotools.twitter'] as $service) {
            app()->forgetInstance($service);
            Facade::clearResolvedInstance($service);
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function extractJsonLdSchemas(string $html): array
    {
        preg_match_all('~<script type="application/ld\\+json"[^>]*>(.*?)</script>~s', $html, $scripts);
        $schemas = [];

        foreach ($scripts[1] as $raw) {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
            if (isset($decoded['@graph']) && is_array($decoded['@graph'])) {
                foreach ($decoded['@graph'] as $node) {
                    $schemas[] = $node;
                }
            } elseif (array_is_list($decoded)) {
                foreach ($decoded as $node) {
                    $schemas[] = $node;
                }
            } else {
                $schemas[] = $decoded;
            }
        }

        return $schemas;
    }

    private function dom(string $html): \DOMXPath
    {
        $dom = new \DOMDocument;
        @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);

        return new \DOMXPath($dom);
    }

    public function test_article_view_increments_views_count_without_mutating_updated_at_or_date_modified(): void
    {
        $originalUpdatedAt = Carbon::parse('2026-01-15 08:30:00', 'UTC');

        $article = Article::create([
            'title' => 'Panduan Merawat Pipa Tanpa Mutasi Timestamp',
            'slug' => 'panduan-merawat-pipa-tanpa-mutasi-timestamp',
            'category' => 'Edukasi',
            'content' => '<p>Konten panduan perawatan saluran pipa.</p>',
            'is_published' => true,
            'published_at' => $originalUpdatedAt,
            'views_count' => 10,
        ]);

        Article::withoutTimestamps(function () use ($article, $originalUpdatedAt): void {
            $article->forceFill([
                'created_at' => $originalUpdatedAt,
                'updated_at' => $originalUpdatedAt,
            ])->save();
        });

        Carbon::setTestNow(Carbon::parse('2026-06-20 12:00:00', 'UTC'));

        try {
            $response = $this->get(route('articles.show', ['slug' => $article->slug]));
            $response->assertOk();

            $fresh = $article->fresh();
            $this->assertSame(11, $fresh->views_count);
            $this->assertSame(
                $originalUpdatedAt->toIso8601String(),
                $fresh->updated_at->toIso8601String(),
                'Viewing an article must not mutate updated_at.'
            );

            $schemas = $this->extractJsonLdSchemas($response->getContent());
            $articleSchema = collect($schemas)->firstWhere('@type', 'Article');
            $this->assertNotNull($articleSchema);
            $this->assertSame($originalUpdatedAt->toIso8601String(), $articleSchema['dateModified']);

            // Crawler visit must also leave updated_at intact and avoid inflating views_count
            $this->flushSession();
            $this->resetSeoFacades();
            $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')
                ->get(route('articles.show', ['slug' => $article->slug]))
                ->assertOk();

            $afterBot = $article->fresh();
            $this->assertSame(11, $afterBot->views_count);
            $this->assertSame($originalUpdatedAt->toIso8601String(), $afterBot->updated_at->toIso8601String());
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_schema_excludes_fake_google_maps_cid_and_uses_holding_url_on_parent_organization(): void
    {
        // Config (and its fallback in config/services.php) must never use fake maps.google.com/?cid=drainusantara
        $mapsUrl = config('services.company.google_maps_url');
        $this->assertStringNotContainsString('cid=drainusantara', (string) $mapsUrl);
        $this->assertStringNotContainsString('cid=drainusantara', (string) file_get_contents(config_path('services.php')));
        if ($mapsUrl !== null) {
            $this->assertNotFalse(filter_var($mapsUrl, FILTER_VALIDATE_URL));
        }
        $this->assertStringContainsString('jawajayagroup.co.id', (string) config('services.company.holding_url'));

        // HomeController renders sameAs without fake ?cid=drainusantara
        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeHtml = $homeResponse->getContent();

        $this->assertStringNotContainsString('maps.google.com/?cid=drainusantara', $homeHtml);

        $homeSchemas = $this->extractJsonLdSchemas($homeHtml);
        $homePlumber = collect($homeSchemas)->firstWhere('@type', 'Plumber');
        $this->assertNotNull($homePlumber);
        $this->assertIsArray($homePlumber['sameAs'] ?? null);

        foreach ($homePlumber['sameAs'] as $sameAsUrl) {
            $this->assertStringNotContainsString('cid=drainusantara', (string) $sameAsUrl);
        }

        // AreaController uses HasPageSeo::getParentOrganizationSchema() pointing to holding URL
        $this->resetSeoFacades();
        $areaResponse = $this->get('/area/jakarta-selatan');
        $areaResponse->assertOk();
        $areaSchemas = $this->extractJsonLdSchemas($areaResponse->getContent());
        $areaPlumber = collect($areaSchemas)->firstWhere('@type', 'Plumber');
        $this->assertNotNull($areaPlumber);
        $parentOrg = $areaPlumber['parentOrganization'] ?? null;
        $this->assertIsArray($parentOrg);
        $this->assertStringContainsString('jawajayagroup.co.id', (string) ($parentOrg['url'] ?? ''));

        // Also verify <x-schema.plumber> Blade component
        $rendered = Blade::render('<x-schema.plumber city-slug="bandung" district="dago" />');
        $componentSchemas = $this->extractJsonLdSchemas($rendered);
        $componentPlumber = collect($componentSchemas)->firstWhere('@type', 'Plumber');
        $this->assertNotNull($componentPlumber);
        $this->assertStringContainsString(
            'jawajayagroup.co.id',
            (string) ($componentPlumber['parentOrganization']['url'] ?? '')
        );
    }

    public function test_robots_txt_fixes_claudebot_and_allows_modern_ai_and_search_bots(): void
    {
        $response = $this->get('/robots.txt');
        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('User-agent: ClaudeBot', $content);
        $this->assertStringNotContainsString('User-agent: Claude-Bot', $content);

        foreach ([
            'OAI-SearchBot',
            'Claude-SearchBot',
            'Claude-User',
            'Perplexity-User',
            'Applebot-Extended',
            'Bingbot',
        ] as $bot) {
            $this->assertStringContainsString('User-agent: ' . $bot, $content, "Missing robots.txt block for {$bot}");
        }
    }

    public function test_ai_catalog_and_llms_txt_use_canonical_service_urls_not_hash_anchors(): void
    {
        // 1. Empty DB fallback case
        CacheService::clearPublicCache();

        $fallbackCatalog = $this->get('/.well-known/ai-catalog.json')->assertOk();
        $fallbackCatalogRaw = $fallbackCatalog->getContent();
        $this->assertStringNotContainsString('/#layanan-', $fallbackCatalogRaw);
        $this->assertStringContainsString('/layanan/jasa-wastafel-dan-cucian-piring-mampet', $fallbackCatalogRaw);
        $this->assertStringContainsString('/layanan/jasa-wc-dan-kloset-mampet', $fallbackCatalogRaw);
        $this->assertStringContainsString('/layanan/jasa-kamar-mandi-dan-floor-drain-mampet', $fallbackCatalogRaw);

        $fallbackLlms = $this->get('/llms.txt')->assertOk()->getContent();
        $this->assertStringNotContainsString('/#layanan', $fallbackLlms);
        $this->assertStringContainsString('/layanan/jasa-wc-dan-kloset-mampet', $fallbackLlms);
        $this->assertStringContainsString('/layanan/jasa-hydro-jetting-dan-rooter-pipa', $fallbackLlms);

        // 2. Populated DB services case
        Service::create([
            'name' => 'Wastafel Dapur Mampet',
            'slug' => 'wastafel-dapur',
            'short_description' => 'Pelancaran wastafel dapur tanpa bongkar.',
            'price_starting_from' => 400000,
            'is_active' => true,
            'order' => 1,
        ]);

        CacheService::clearPublicCache();

        $catalogResponse = $this->get('/.well-known/ai-catalog.json')->assertOk();
        $catalogRaw = $catalogResponse->getContent();
        $this->assertStringNotContainsString('/#layanan-', $catalogRaw);

        $servicesEntry = collect($catalogResponse->json('entries'))
            ->firstWhere('identifier', 'urn:air:drainusantara.id:catalog:services');
        $this->assertNotNull($servicesEntry);
        $this->assertNotEmpty($servicesEntry['data']['services'] ?? []);
        foreach ($servicesEntry['data']['services'] as $svc) {
            $this->assertStringContainsString('/layanan/', (string) ($svc['url'] ?? ''));
            $this->assertStringNotContainsString('/#layanan-', (string) ($svc['url'] ?? ''));
        }

        $geoEntry = collect($catalogResponse->json('entries'))
            ->firstWhere('identifier', 'urn:air:drainusantara.id:geo:coverage-areas');
        $this->assertNotNull($geoEntry);
        $this->assertStringContainsString('Bandung Raya', (string) ($geoEntry['description'] ?? ''));
        $this->assertStringContainsString('Bali', (string) ($geoEntry['description'] ?? ''));

        $llmsContent = $this->get('/llms.txt')->assertOk()->getContent();
        $this->assertStringNotContainsString('/#layanan-', $llmsContent);
        $this->assertStringContainsString('/layanan/', $llmsContent);
    }

    public function test_areas_index_json_endpoint_returns_cached_searchable_areas(): void
    {
        $response = $this->get('/data/areas-index.json');
        $response->assertOk();

        $this->assertStringContainsString('application/json', (string) $response->headers->get('Content-Type'));

        $cacheControl = strtolower((string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', $cacheControl);
        $this->assertStringContainsString('max-age=86400', $cacheControl);

        $data = $response->json();
        $this->assertIsArray($data);
        $this->assertNotEmpty($data);
        $this->assertNotNull(collect($data)->firstWhere('name', 'Ciracas'));
        $this->assertNotNull(collect($data)->firstWhere('name', 'BSD City'));
    }

    public function test_frontend_removes_inline_areas_json_modal_h2_headings_and_duplicate_gtag_js(): void
    {
        config([
            'services.gtm.id' => 'GTM-5C655FNM',
            'services.ga4.id' => 'G-VN5KHRRZ1D',
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $html = $response->getContent();

        // 1. No inline 64KB areas JSON script tag in HTML; search modal lazy-fetches /data/areas-index.json
        $this->assertStringNotContainsString('id="drainusantara-areas-data"', $html);
        $this->assertStringContainsString('/data/areas-index.json', $html);

        // 2. Modal/drawer headings exist with aria-labelledby intact, and NONE are <h2>
        $xpath = $this->dom($html);
        foreach (['area-search-title', 'quick-quote-modal-title', 'mobile-drawer-title'] as $headingId) {
            $node = $xpath->query('//*[@id="' . $headingId . '"]')->item(0);
            $this->assertNotNull($node, "Expected element #{$headingId} to exist.");
            $this->assertNotSame('h2', strtolower($node->nodeName), "#{$headingId} must not be an <h2>.");
            $this->assertGreaterThan(
                0,
                $xpath->query('//*[@aria-labelledby="' . $headingId . '"]')->length,
                "Dialog/drawer must retain aria-labelledby=\"{$headingId}\"."
            );
        }

        // 3. GTM stays active while standalone gtag.js is removed even when services.ga4.id is configured
        $this->assertStringContainsString("})(window,document,'script','dataLayer','GTM-5C655FNM');", $html);
        $this->assertStringContainsString('https://www.googletagmanager.com/ns.html?id=GTM-5C655FNM', $html);
        $this->assertStringContainsString('window.dataLayer = window.dataLayer || [];', $html);
        $this->assertStringNotContainsString('googletagmanager.com/gtag/js', $html);
    }

    public function test_article_detail_converts_body_h1_tags_to_h2_leaving_single_h1(): void
    {
        $article = Article::create([
            'title' => 'Judul Utama Artikel Pipa Mampet',
            'slug' => 'judul-utama-artikel-pipa-mampet',
            'category' => 'Edukasi',
            'content' => '<h1 class="lead-heading">Subjudul dari HTML H1</h1><p>Isi paragraf pertama.</p><H1>Subjudul Huruf Besar</H1><p>Isi paragraf kedua.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->get(route('articles.show', ['slug' => $article->slug]));
        $response->assertOk();

        $xpath = $this->dom($response->getContent());
        $h1Nodes = $xpath->query('//h1');
        $this->assertSame(1, $h1Nodes->length, 'Article detail page must contain strictly 1 <h1>.');
        $this->assertStringContainsString('Judul Utama Artikel Pipa Mampet', trim($h1Nodes->item(0)->textContent));

        $h2Texts = [];
        foreach ($xpath->query('//h2') as $h2) {
            $h2Texts[] = trim($h2->textContent);
        }
        $this->assertContains('Subjudul dari HTML H1', $h2Texts);
        $this->assertContains('Subjudul Huruf Besar', $h2Texts);
    }

    public function test_public_page_cache_caches_guest_pages_strips_cookies_and_bypasses_dynamic_routes(): void
    {
        config(['app.public_page_cache' => true]);
        Cache::flush();

        // 1. Cold MISS for guest / crawler -> public Cache-Control, no Set-Cookie, X-Page-Cache: MISS
        $miss = $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)')
            ->get('/');
        $miss->assertOk();
        $miss->assertHeader('X-Page-Cache', 'MISS');
        $miss->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $missCacheControl = strtolower((string) $miss->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', $missCacheControl);
        $this->assertStringContainsString('max-age=300', $missCacheControl);
        $this->assertStringContainsString('s-maxage=600', $missCacheControl);
        $this->assertEmpty($miss->headers->getCookies(), 'Cached public response must strip Set-Cookie headers.');

        // 2. Warm HIT -> X-Page-Cache: HIT, public Cache-Control, no Set-Cookie, security headers preserved
        $hit = $this->withHeader('User-Agent', 'ClaudeBot/1.0')
            ->get('/');
        $hit->assertOk();
        $hit->assertHeader('X-Page-Cache', 'HIT');
        $hit->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $hitCacheControl = strtolower((string) $hit->headers->get('Cache-Control'));
        $this->assertStringContainsString('public', $hitCacheControl);
        $this->assertStringContainsString('max-age=300', $hitCacheControl);
        $this->assertStringContainsString('s-maxage=600', $hitCacheControl);
        $this->assertEmpty($hit->headers->getCookies(), 'Cache HIT response must not emit Set-Cookie headers.');

        // 3. HEAD request also served cleanly from cache
        $head = $this->call('HEAD', '/');
        $head->assertOk();
        $head->assertHeader('X-Page-Cache', 'HIT');
        $this->assertEmpty($head->headers->getCookies());

        // 4. CacheService::clearPublicCache() invalidates cached HTML on next visit
        CacheService::clearPublicCache();
        $afterClear = $this->get('/');
        $afterClear->assertOk();
        $afterClear->assertHeader('X-Page-Cache', 'MISS');

        // 5. Bypass exclusions: /kontak (CSRF form), /customer-service/linkedin (CSRF form), /login, /admin, query strings
        foreach (['/kontak', '/customer-service/linkedin', '/login', '/?q=wastafel', '/pengetahuan?page=2'] as $excludedUrl) {
            $res = $this->get($excludedUrl);
            $res->assertOk();
            $this->assertFalse(
                $res->headers->has('X-Page-Cache'),
                "Excluded URL {$excludedUrl} must bypass PublicPageCache."
            );
        }

        // /admin redirects guest (non-200 & excluded path) and bypasses cache
        $adminGuest = $this->get('/admin');
        $this->assertFalse($adminGuest->headers->has('X-Page-Cache'));

        // Authenticated user bypasses cache even on cached homepage
        $admin = User::factory()->create();
        $authHome = $this->actingAs($admin)->get('/');
        $authHome->assertOk();
        $this->assertFalse($authHome->headers->has('X-Page-Cache'), 'Authenticated user must bypass PublicPageCache.');

        $authAdmin = $this->actingAs($admin)->get('/admin');
        $authAdmin->assertOk();
        $this->assertFalse($authAdmin->headers->has('X-Page-Cache'));
    }
}
