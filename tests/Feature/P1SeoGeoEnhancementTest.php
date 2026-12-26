<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CoverageArea;
use App\Models\Staff;
use App\Models\User;
use App\Services\CacheService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class P1SeoGeoEnhancementTest extends TestCase
{
    use RefreshDatabase;

    public function test_area_titles_stay_within_60_chars_and_area_index_includes_all_six_regions(): void
    {
        $indexResponse = $this->get(route('area.index'))->assertOk();
        $indexResponse->assertSee('Bandung Raya', false);
        $indexResponse->assertSee('Bali', false);

        foreach ([
            '/area/provinsi/dki-jakarta',
            '/area/jakarta-timur',
            '/area/kabupaten-karangasem',
            '/area/jakarta-timur/ciracas',
            '/area/bandar-lampung/tanjung-karang-timur',
        ] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            preg_match('/<title>(.*?)<\/title>/is', $html, $matches);
            $title = html_entity_decode(trim($matches[1] ?? ''), ENT_QUOTES, 'UTF-8');

            $this->assertNotEmpty($title, "Missing <title> on {$path}");
            $this->assertLessThanOrEqual(60, mb_strlen($title), "Title too long ({$title}) on {$path}");
            $this->assertStringNotContainsString('Tanpa Bongkar & Garansi 30 Hari', $title);
        }

        // City & district headlines must not contain em-dash; district links upward to parent city hub
        $cityHtml = $this->get('/area/jakarta-timur')->assertOk()->getContent();
        $this->assertStringNotContainsString('—', $cityHtml);
        $this->assertStringContainsString('Jasa Saluran Pipa Mampet', $cityHtml);

        $districtHtml = $this->get('/area/jakarta-timur/ciracas')->assertOk()->getContent();
        $this->assertStringNotContainsString('—', $districtHtml);
        $this->assertStringContainsString(route('area.city', ['city' => 'jakarta-timur']), $districtHtml);
    }

    public function test_article_uses_person_author_schema_official_logo_and_non_duplicate_edukasi_breadcrumb(): void
    {
        CacheService::clearPublicCache();

        Staff::create([
            'name' => 'Hendra Wijaya',
            'role' => 'Kepala Teknisi Senior',
            'order' => 1,
            'is_active' => true,
        ]);

        $article = Article::create([
            'title' => 'Panduan Deteksi Sumbatan Pipa Dapur',
            'slug' => 'panduan-deteksi-sumbatan-pipa-dapur',
            'category' => 'Edukasi',
            'content' => '<p>Konten panduan teknis drainase.</p>',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $html = $this->get(route('articles.show', ['slug' => $article->slug]))->assertOk()->getContent();

        $this->assertStringContainsString('Hendra Wijaya', $html);
        $this->assertStringContainsString('Kepala Teknisi Senior', $html);

        preg_match_all('/<script[^>]+type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $blocks);
        $schemas = [];
        foreach ($blocks[1] as $raw) {
            $decoded = json_decode(trim($raw), true);
            if (is_array($decoded) && isset($decoded['@type'])) {
                $schemas[$decoded['@type']] = $decoded;
            }
        }

        $this->assertArrayHasKey('Article', $schemas);
        $this->assertSame('Person', $schemas['Article']['author']['@type'] ?? null);
        $this->assertSame('Hendra Wijaya', $schemas['Article']['author']['name'] ?? null);
        $this->assertStringContainsString('images/logo/WebIcon.webp', (string) ($schemas['Article']['publisher']['logo']['url'] ?? ''));

        $this->assertArrayHasKey('BreadcrumbList', $schemas);
        $breadcrumbNames = array_column($schemas['BreadcrumbList']['itemListElement'] ?? [], 'name');
        $this->assertSame(['Beranda', 'Edukasi', 'Panduan Deteksi Sumbatan Pipa Dapur'], $breadcrumbNames);
    }

    public function test_llms_full_txt_exposes_pricing_matrix_canonical_services_and_robots_allow(): void
    {
        \App\Models\SiteSetting::set(\App\Models\SiteSetting::KEY_SHOW_PUBLIC_PRICING, true);

        $robots = $this->get('/robots.txt')->assertOk()->getContent();
        $this->assertStringContainsString('Allow: /llms-full.txt', $robots);

        $llms = $this->get('/llms.txt')->assertOk()->getContent();
        $this->assertStringContainsString('/llms-full.txt', $llms);

        $response = $this->get('/llms-full.txt')->assertOk();
        $this->assertStringContainsString('text/plain', (string) $response->headers->get('Content-Type'));
        $body = $response->getContent();
        $this->assertStringContainsString('Rp 400.000 - Rp 550.000', $body);
        $this->assertStringContainsString('e-Faktur PPN 11%', $body);
        $this->assertStringContainsString('/layanan/jasa-wc-dan-kloset-mampet', $body);
        $this->assertStringNotContainsString('/#layanan-', $body);
    }

    public function test_transparent_pricing_table_renders_on_homepage_and_service_pages(): void
    {
        \App\Models\SiteSetting::set(\App\Models\SiteSetting::KEY_SHOW_PUBLIC_PRICING, true);

        $this->get('/')
            ->assertOk()
            ->assertSee('id="daftar-tarif-transparan"', false)
            ->assertSee('Rp 400.000 - Rp 550.000', false);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('id="daftar-tarif-transparan"', false)
            ->assertSee('Kuras Grease Trap &amp; Hydro-Jetting Resto/Gedung', false);

        $this->get(route('services.show', ['slug' => 'jasa-wc-dan-kloset-mampet']))
            ->assertOk()
            ->assertSee('id="daftar-tarif-transparan"', false)
            ->assertSee('Halaman Ini', false);
    }

    public function test_admin_can_save_and_render_hyperlocal_district_fields(): void
    {
        $admin = User::factory()->create();
        $area = CoverageArea::create([
            'type' => 'district',
            'province_name' => 'DKI Jakarta',
            'city' => 'Jakarta Timur',
            'district' => 'Ciracas',
            'slug' => 'jakarta-timur-ciracas',
            'is_active' => true,
            'is_priority' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.coverage-areas.update', $area), [
            'type' => 'district',
            'province_name' => 'DKI Jakarta',
            'city' => 'Jakarta Timur',
            'district' => 'Ciracas',
            'local_problem_profile' => 'Endapan lemak dapur padat pada pipa PVC 2 inch klaster Kelapa Dua Wetan dan ruko Jl. Raya Bogor.',
            'dispatch_route_note' => 'Armada meluncur 25-35 menit via Jl. Lapangan Tembak dan akses Tol Jagorawi.',
            'is_active' => '1',
            'is_priority' => '1',
        ])->assertRedirect(route('admin.coverage-areas.index'));

        $this->assertDatabaseHas('coverage_areas', [
            'id' => $area->id,
            'local_problem_profile' => 'Endapan lemak dapur padat pada pipa PVC 2 inch klaster Kelapa Dua Wetan dan ruko Jl. Raya Bogor.',
            'dispatch_route_note' => 'Armada meluncur 25-35 menit via Jl. Lapangan Tembak dan akses Tol Jagorawi.',
        ]);

        $this->get('/area/jakarta-timur/ciracas')
            ->assertOk()
            ->assertSee('klaster Kelapa Dua Wetan', false)
            ->assertSee('Jl. Lapangan Tembak dan akses Tol Jagorawi', false);
    }
}
