<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Services\CacheService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_xml_renders_clean_xml_without_deprecated_xslt(): void
    {
        Article::create([
            'title' => 'Cara Mengatasi Saluran Pipa Mampet',
            'slug' => 'cara-mengatasi-saluran-pipa-mampet',
            'content' => 'Gunakan metode spiral baja atau inspeksi kamera.',
            'is_published' => true,
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');

        $content = $response->getContent();
        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $content);
        $this->assertStringNotContainsString('xml-stylesheet', $content);
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $content);
        $this->assertStringContainsString(url('/'), $content);
        $this->assertStringContainsString(url('/area'), $content);
        $this->assertStringContainsString(url('/tentang-kami'), $content);
        $this->assertStringContainsString('cara-mengatasi-saluran-pipa-mampet', $content);
    }

    public function test_sitemap_respects_custom_app_url_and_https(): void
    {
        config(['app.url' => 'https://drainusantara.id']);
        Cache::forget('sitemap.xml');

        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $content);
        $this->assertStringContainsString('<loc>https://drainusantara.id</loc>', $content);
        $this->assertStringContainsString('<loc>https://drainusantara.id/area</loc>', $content);
        $this->assertStringContainsString('<loc>https://drainusantara.id/tentang-kami/profil</loc>', $content);
        $this->assertStringNotContainsString('http://localhost', $content);
    }

    public function test_layanan_renders_dedicated_service_catalog_index(): void
    {
        $response = $this->get('/layanan');
        $response->assertOk();
        $response->assertSee('Layanan Jasa Saluran Pipa Mampet', false);
    }

    public function test_sitemap_xsl_file_exists_and_contains_proper_structure(): void
    {
        $xslPath = public_path('sitemap.xsl');
        $this->assertFileExists($xslPath);

        $xslContent = file_get_contents($xslPath);
        $this->assertStringContainsString('<xsl:stylesheet', $xslContent);
        $this->assertStringContainsString('DRAINUSANTARA', $xslContent);
        $this->assertStringContainsString('Peta Situs XML Resmi', $xslContent);
        $this->assertStringContainsString('sitemapTable', $xslContent);
    }

    public function test_robots_txt_renders_dynamically_with_sitemap_url(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $content = $response->getContent();

        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Disallow: /admin/', $content);
        $this->assertStringContainsString('Disallow: /api/', $content);
        $this->assertStringContainsString('Disallow: /preview-*', $content);
        $this->assertStringContainsString('Allow: /llms.txt', $content);
        $this->assertStringContainsString('User-agent: Google-Extended', $content);
        $this->assertStringContainsString('User-agent: GPTBot', $content);
        $this->assertStringContainsString('User-agent: ChatGPT-User', $content);
        $this->assertStringContainsString('User-agent: OAI-SearchBot', $content);
        $this->assertStringContainsString('User-agent: ClaudeBot', $content);
        $this->assertStringNotContainsString('User-agent: Claude-Bot', $content);
        $this->assertStringContainsString('User-agent: Claude-SearchBot', $content);
        $this->assertStringContainsString('User-agent: Claude-User', $content);
        $this->assertStringContainsString('User-agent: PerplexityBot', $content);
        $this->assertStringContainsString('User-agent: Perplexity-User', $content);
        $this->assertStringContainsString('User-agent: Applebot-Extended', $content);
        $this->assertStringContainsString('User-agent: Bingbot', $content);
        $this->assertStringContainsString('Sitemap: '.url('/sitemap.xml'), $content);
        $this->assertStringContainsString(url('/.well-known/ai-catalog.json'), $content);
    }

    public function test_legacy_artikel_url_redirects_301_to_pengetahuan(): void
    {
        $response = $this->get('/artikel');

        $response->assertStatus(301);
        $response->assertRedirect(route('articles.index'));
    }

    public function test_sitemap_is_cached(): void
    {
        Cache::forget('sitemap.xml');
        Cache::forget('sitemap_xml');
        $this->get('/sitemap.xml');

        $this->assertTrue(Cache::has('sitemap.xml'));
        $this->assertTrue(Cache::has('sitemap_xml'));
    }

    public function test_html_sitemap_renders_successfully_for_human_visitors(): void
    {
        Cache::forget('sitemap.html_data');

        $response = $this->get('/sitemap');

        $response->assertStatus(200);
        $response->assertSee('Peta Situs &amp; Panduan Direktori Drainusantara', false);
        $response->assertSee('Layanan Pelancar Saluran Pipa');
        $response->assertSee('Wilayah Layanan Siaga 24 Jam');
        $response->assertSee('Profil Perusahaan &amp; Tata Kelola', false);
        $response->assertSee('/sitemap.xml');
        $response->assertSee(route('area.detail', ['city' => 'bandung', 'district' => 'dago']));
        $response->assertSee(route('area.detail', ['city' => 'bandar-lampung', 'district' => 'sukarame']));

        $this->assertTrue(Cache::has('sitemap.html_data'));
    }

    public function test_sitemap_xml_contains_lastmod_and_priority_tags(): void
    {
        Article::create([
            'title' => 'Panduan Deteksi Pipa Mampet',
            'slug' => 'panduan-deteksi-pipa-mampet',
            'content' => 'Panduan lengkap deteksi pipa.',
            'is_published' => true,
        ]);

        Cache::forget('sitemap.xml');
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $content = $response->getContent();

        $this->assertStringContainsString('<lastmod>', $content);
        $this->assertStringContainsString('<priority>1.0</priority>', $content);
        $this->assertStringContainsString('<priority>0.9</priority>', $content);
        $this->assertStringContainsString('<priority>0.8</priority>', $content);
        $this->assertStringContainsString('<priority>0.5</priority>', $content);
        $this->assertStringContainsString(url('/area/bandung/dago'), $content);
        $this->assertStringContainsString(url('/tentang-kami/holding'), $content);
    }

    public function test_indexnow_verification_key_file_exists(): void
    {
        $keyPath = public_path('drainusantara-indexnow-key.txt');
        $this->assertFileExists($keyPath);
        $this->assertSame('drainusantara-indexnow-key', trim(file_get_contents($keyPath)));
    }

    public function test_peta_situs_alias_redirects_301_to_sitemap(): void
    {
        $response = $this->get('/peta-situs');

        $response->assertStatus(301);
        $response->assertRedirect(route('sitemap.html'));
    }

    public function test_sitemap_generate_command_warms_both_cache_keys_and_removes_stale_static_file(): void
    {
        $staticPath = public_path('sitemap.xml');
        file_put_contents($staticPath, '<urlset><url><loc>https://stale.test</loc></url></urlset>');

        try {
            Cache::put('sitemap_xml', '<stale/>', 60);
            Cache::put('sitemap.xml', '<stale/>', 60);
            Cache::forget('seo.last_ping');

            $this->artisan('sitemap:generate --ping')->assertSuccessful();

            $this->assertFileDoesNotExist($staticPath);

            $xmlPrimary = Cache::get('sitemap_xml');
            $xmlLegacy = Cache::get('sitemap.xml');

            $this->assertIsString($xmlPrimary);
            $this->assertSame($xmlPrimary, $xmlLegacy);
            $this->assertNotSame('<stale/>', $xmlPrimary);
            $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xmlPrimary);
            $this->assertStringContainsString(url('/'), $xmlPrimary);
            $this->assertTrue(Cache::has('seo.last_ping'));
        } finally {
            if (is_file($staticPath)) {
                @unlink($staticPath);
            }
        }
    }

    public function test_clear_public_cache_removes_stale_static_sitemap_file(): void
    {
        $staticPath = public_path('sitemap.xml');
        file_put_contents($staticPath, '<urlset/>');

        try {
            CacheService::clearPublicCache();

            $this->assertFileDoesNotExist($staticPath);
        } finally {
            if (is_file($staticPath)) {
                @unlink($staticPath);
            }
        }
    }

    public function test_sitemap_generate_is_scheduled_daily_in_jakarta_timezone(): void
    {
        $events = app(Schedule::class)->events();
        $matching = collect($events)->first(
            fn ($event) => str_contains((string) $event->command, 'sitemap:generate --ping')
        );

        $this->assertNotNull($matching);
        $this->assertSame('0 2 * * *', $matching->expression);
        $this->assertSame('Asia/Jakarta', $matching->timezone);
    }

    public function test_sitemap_decouples_service_and_static_lastmod_from_article_updates(): void
    {
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-03-01 10:00:00', 'UTC'));
        \App\Models\Service::create([
            'name' => 'Wastafel Mampet',
            'slug' => 'jasa-wastafel-dan-cucian-piring-mampet',
            'short_description' => 'Pelancaran wastafel tanpa bongkar.',
            'price_starting_from' => 400000,
            'is_active' => true,
            'order' => 1,
        ]);

        Cache::forget('sitemap.xml');
        Cache::forget('sitemap_xml');
        $beforeXml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $before = [];
        foreach ($beforeXml->url as $entry) {
            $before[(string) $entry->loc] = (string) $entry->lastmod;
        }

        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-03-15 14:00:00', 'UTC'));
        Article::create([
            'title' => 'Artikel Baru Tidak Mengubah Lastmod Layanan',
            'slug' => 'artikel-baru-tidak-mengubah-lastmod-layanan',
            'content' => 'Konten edukasi pipa.',
            'is_published' => true,
        ]);

        Cache::forget('sitemap.xml');
        Cache::forget('sitemap_xml');
        $afterXml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $after = [];
        foreach ($afterXml->url as $entry) {
            $after[(string) $entry->loc] = (string) $entry->lastmod;
        }

        $this->assertSame($before[url('/layanan')], $after[url('/layanan')]);
        $this->assertSame($before[route('customer-service.index')], $after[route('customer-service.index')]);
        $this->assertSame($before[route('contact')], $after[route('contact')]);
        $this->assertNotSame($before[url('/pengetahuan')], $after[url('/pengetahuan')]);
        $this->travelBack();
    }

    public function test_gsc_indexing_remediation_seeder_enriches_priority_districts_and_decannibalizes_semarang_article(): void
    {
        $existingKebonJeruk = \App\Models\CoverageArea::create([
            'type' => 'district',
            'province_name' => 'DKI Jakarta',
            'city' => 'Jakarta Barat',
            'district' => 'Kebon Jeruk',
            'slug' => 'jakarta-barat-kebon-jeruk',
            'local_problem_profile' => 'Catatan kustom CMS Kebon Jeruk.',
            'is_active' => true,
            'is_priority' => false,
        ]);

        $semarangArticle = Article::create([
            'title' => 'Jasa Saluran Pipa Mampet Semarang: Perbaikan Cepat Tanpa Bongkar Keramik',
            'slug' => \Database\Seeders\GscIndexingRemediationSeeder::SEMARANG_ARTICLE_SLUG,
            'content' => 'Konten panduan Semarang.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->seed(\Database\Seeders\GscIndexingRemediationSeeder::class);
        // Second run must be idempotent
        $this->seed(\Database\Seeders\GscIndexingRemediationSeeder::class);

        // All 15 unindexed districts seeded with unique hyperlocal fields and no duplicates across runs
        $this->assertSame(15, \App\Models\CoverageArea::count());
        $this->assertSame(
            15,
            \App\Models\CoverageArea::whereNotNull('local_problem_profile')
                ->whereNotNull('dispatch_route_note')
                ->where('is_priority', true)
                ->count()
        );

        // Existing custom local_problem_profile preserved, missing dispatch_route_note filled, is_priority promoted
        $existingKebonJeruk->refresh();
        $this->assertSame('Catatan kustom CMS Kebon Jeruk.', $existingKebonJeruk->local_problem_profile);
        $this->assertNotEmpty($existingKebonJeruk->dispatch_route_note);
        $this->assertTrue((bool) $existingKebonJeruk->is_priority);

        // Newly seeded districts (including Dec 19 drop Tanjung Karang Pusat and Kota Bandung alias) render hyperlocal data
        $cilandakHtml = $this->get('/area/jakarta-selatan/cilandak')->assertOk()->getContent();
        $this->assertStringContainsString('Tol JORR TB Simatupang', $cilandakHtml);
        $this->assertStringContainsString('Cipete, Fatmawati', $cilandakHtml);

        $tkpHtml = $this->get('/area/bandar-lampung/tanjung-karang-pusat')->assertOk()->getContent();
        $this->assertStringContainsString('Pasar Bambu Kuning', $tkpHtml);
        $this->assertStringContainsString('Jl. Raden Intan', $tkpHtml);

        $babakanCiparayHtml = $this->get('/area/bandung/babakan-ciparay')->assertOk()->getContent();
        $this->assertStringContainsString('Jl. Soekarno-Hatta, Caringin', $babakanCiparayHtml);
        $this->assertStringContainsString('Jl. Jamika-Caringin', $babakanCiparayHtml);

        // Semarang article title/meta rewritten to educational angle while keeping canonical slug
        $semarangArticle->refresh();
        $this->assertSame(\Database\Seeders\GscIndexingRemediationSeeder::SEMARANG_ARTICLE_SLUG, $semarangArticle->slug);
        $this->assertStringStartsWith('Panduan', $semarangArticle->title);
        $this->assertStringStartsWith('Panduan', (string) $semarangArticle->meta_title);
    }
}
