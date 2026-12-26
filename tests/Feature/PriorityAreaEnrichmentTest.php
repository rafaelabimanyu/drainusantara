<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\CompanyPage;
use App\Models\CoverageArea;
use App\Models\Faq;
use App\Models\Service;
use App\Services\RegionService;
use Database\Seeders\GscIndexingRemediationSeeder;
use Database\Seeders\PriorityAreaEnrichmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PriorityAreaEnrichmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_combined_seeders_enrich_all_66_recommended_priority_districts_and_12_city_hubs_idempotently(): void
    {
        $this->seed(GscIndexingRemediationSeeder::class);
        $this->seed(PriorityAreaEnrichmentSeeder::class);
        $countAfterFirstRun = CoverageArea::count();

        // Second pass must remain strictly idempotent
        $this->seed(GscIndexingRemediationSeeder::class);
        $this->seed(PriorityAreaEnrichmentSeeder::class);
        $this->assertSame($countAfterFirstRun, CoverageArea::count());

        // 15 (GSC seeder) + 58 (remaining priority districts) + 12 (core city hubs) = 85 unique rows
        $this->assertSame(85, $countAfterFirstRun);

        // Every single recommended_priority_district in config/area_priority.php is enriched
        $checkedDistricts = 0;
        foreach (config('area_priority.recommended_priority_districts', []) as $citySlug => $districtSlugs) {
            $cityData = RegionService::findCity($citySlug);
            $this->assertNotNull($cityData, "RegionService must resolve {$citySlug}");

            foreach ($districtSlugs as $districtSlug) {
                $districtName = collect($cityData['districts'])
                    ->first(fn (string $name) => Str::slug($name) === $districtSlug);
                $this->assertNotNull($districtName, "District {$citySlug}/{$districtSlug} must exist in RegionService");

                $row = CoverageArea::whereIn('city', [
                    $cityData['name'],
                    ucwords(str_replace('-', ' ', $citySlug)),
                ])->whereRaw('LOWER(district) = ?', [Str::lower($districtName)])->first();

                $this->assertNotNull($row, "Missing CoverageArea row for {$citySlug}/{$districtSlug}");
                $this->assertNotEmpty($row->local_problem_profile, "Blank local_problem_profile for {$citySlug}/{$districtSlug}");
                $this->assertNotEmpty($row->dispatch_route_note, "Blank dispatch_route_note for {$citySlug}/{$districtSlug}");
                $this->assertTrue((bool) $row->is_priority, "{$citySlug}/{$districtSlug} must be priority");
                $checkedDistricts++;
            }
        }

        $this->assertSame(66, $checkedDistricts);

        // All 12 core city hubs are enriched
        foreach (PriorityAreaEnrichmentSeeder::coreCityHubDefinitions() as $cityDef) {
            $hub = CoverageArea::where('slug', $cityDef['slug'])->first();
            $this->assertNotNull($hub, "Missing city hub {$cityDef['slug']}");
            $this->assertSame('city', $hub->type);
            $this->assertNotEmpty($hub->local_problem_profile);
            $this->assertNotEmpty($hub->dispatch_route_note);
        }
    }

    public function test_seeder_preserves_custom_cms_fields_and_upgrades_quick_win_ctr_metadata(): void
    {
        $jakartaTimur = CoverageArea::create([
            'type' => 'city',
            'province_name' => 'DKI Jakarta',
            'city' => 'Jakarta Timur',
            'district' => '[KOTA]',
            'slug' => 'jakarta-timur',
            'meta_description' => 'Jasa pelancaran wastafel, kloset toilet, dan saluran mampet di Jakarta Timur tanpa bongkar keramik & garansi 30 hari. Hubungi teknisi terdekat sekarang!',
            'local_problem_profile' => 'Catatan manual CMS khusus Jakarta Timur.',
            'is_active' => true,
            'is_priority' => true,
        ]);

        $bandarLampung = CoverageArea::create([
            'type' => 'city',
            'province_name' => 'Lampung',
            'city' => 'Bandar Lampung',
            'district' => '[KOTA]',
            'slug' => 'bandar-lampung',
            'meta_description' => 'Meta deskripsi kustom editorial Bandar Lampung yang tidak boleh tertimpa.',
            'is_active' => true,
            'is_priority' => true,
        ]);

        $bintaro = CoverageArea::create([
            'type' => 'district',
            'province_name' => 'Banten',
            'city' => 'Tangerang Selatan',
            'district' => 'Bintaro',
            'slug' => 'tangerang-selatan-bintaro',
            'meta_description' => 'Jasa pipa mampet wastafel, toilet, & talang air di Bintaro, Tangerang Selatan. Tanpa bongkar keramik pakai spiral baja, respons chat via WhatsApp & garansi 30 hari.',
            'is_active' => true,
            'is_priority' => false,
        ]);

        $ridgidArticle = Article::create([
            'title' => 'Mengenal Mesin RIDGID: Fungsi, Teknologi, dan Kegunaannya untuk Mengatasi Saluran Pipa Mampet',
            'slug' => PriorityAreaEnrichmentSeeder::RIDGID_ARTICLE_SLUG,
            'meta_title' => 'Mengenal Mesin RIDGID: Fungsi dan Kegunaannya | Drainusantara',
            'meta_description' => 'Pelajari fungsi mesin RIDGID.',
            'content' => 'Konten teknis mesin RIDGID.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->seed(PriorityAreaEnrichmentSeeder::class);
        $this->seed(PriorityAreaEnrichmentSeeder::class);

        // Jakarta Timur: custom local_problem_profile preserved, route filled, legacy meta upgraded
        $jakartaTimur->refresh();
        $this->assertSame('Catatan manual CMS khusus Jakarta Timur.', $jakartaTimur->local_problem_profile);
        $this->assertStringContainsString('Posko Utama Lubang Buaya', (string) $jakartaTimur->dispatch_route_note);
        $this->assertStringContainsString('No Cure No Pay', (string) $jakartaTimur->meta_description);
        $this->assertStringContainsString('Cek via WA', (string) $jakartaTimur->meta_description);

        // Bandar Lampung: custom editorial meta_description preserved untouched
        $bandarLampung->refresh();
        $this->assertSame('Meta deskripsi kustom editorial Bandar Lampung yang tidak boleh tertimpa.', $bandarLampung->meta_description);
        $this->assertNotEmpty($bandarLampung->local_problem_profile);
        $this->assertNotEmpty($bandarLampung->dispatch_route_note);

        // Bintaro: legacy meta upgraded and promoted to priority
        $bintaro->refresh();
        $this->assertTrue((bool) $bintaro->is_priority);
        $this->assertStringContainsString('Bintaro Jaya Sektor 1-9', (string) $bintaro->meta_description);
        $this->assertStringContainsString('No Cure No Pay', (string) $bintaro->meta_description);

        // Ridgid article: meta_title & meta_description sharpened while canonical slug unchanged
        $ridgidArticle->refresh();
        $this->assertSame(PriorityAreaEnrichmentSeeder::RIDGID_ARTICLE_SLUG, $ridgidArticle->slug);
        $this->assertSame('Mesin RIDGID Pipa Mampet: Jenis & Cara Kerja', $ridgidArticle->meta_title);
        $this->assertStringContainsString('Garansi 30 hari', (string) $ridgidArticle->meta_description);
    }

    public function test_city_and_district_pages_render_hyperlocal_profile_and_dispatch_route_note(): void
    {
        $this->seed(PriorityAreaEnrichmentSeeder::class);

        $jaktimHtml = $this->get('/area/jakarta-timur')->assertOk()->getContent();
        $this->assertStringContainsString('Rute &amp; Akses Posko:', $jaktimHtml);
        $this->assertStringContainsString('Posko Utama Lubang Buaya (Cipayung)', $jaktimHtml);

        $lampungHtml = $this->get('/area/bandar-lampung')->assertOk()->getContent();
        $this->assertStringContainsString('Jl. Zainal Abidin Pagar Alam', $lampungHtml);

        $bintaroHtml = $this->get('/area/tangerang-selatan/bintaro')->assertOk()->getContent();
        $this->assertStringContainsString('Bintaro Jaya Sektor 1 hingga Sektor 9', $bintaroHtml);
        $this->assertStringContainsString('Tol Pondok Aren', $bintaroHtml);

        $tembalangHtml = $this->get('/area/semarang/tembalang')->assertOk()->getContent();
        $this->assertStringContainsString('UNDIP', $tembalangHtml);

        $sayungHtml = $this->get('/area/demak/sayung')->assertOk()->getContent();
        $this->assertStringContainsString('Kaligawe-Sayung', $sayungHtml);

        $cangguHtml = $this->get('/area/kabupaten-badung/canggu')->assertOk()->getContent();
        $this->assertStringContainsString('Batu Bolong', $cangguHtml);
        $this->assertStringContainsString('secepatnya', strtolower($cangguHtml));
        $this->assertDoesNotMatchRegularExpression('/\d+\s*[-–]\s*\d+\s*menit/i', $cangguHtml);
    }

    public function test_seeder_and_runtime_views_replace_minute_estimates_with_secepatnya(): void
    {
        Faq::create([
            'category' => 'durasi',
            'question' => 'Berapa lama rata-rata durasi pengerjaan pelancaran saluran pipa?',
            'answer' => 'Pengerjaan standar 30 hingga 45 menit, kasus berat 1 hingga 2 jam.',
            'order' => 7,
            'is_active' => true,
            'is_featured' => true,
        ]);
        Faq::create([
            'category' => 'durasi',
            'question' => 'Berapa lama estimasi armada teknisi tiba di lokasi pemesan?',
            'answer' => 'Waktu kedatangan teknisi rata-rata berkisar antara 30 hingga 60 menit setelah konfirmasi pesanan.',
            'order' => 8,
            'is_active' => true,
            'is_featured' => false,
        ]);
        Service::create([
            'name' => 'Floor Drain Kamar Mandi',
            'slug' => 'floor-drain-kamar-mandi',
            'short_description' => 'Pelancaran floor drain.',
            'features' => ['Menembus endapan rambut & sabun', 'Pengerjaan cepat 30-45 menit'],
            'is_active' => true,
            'order' => 1,
        ]);
        CompanyPage::create([
            'page_key' => 'kemitraan',
            'title' => 'Kemitraan B2B',
            'sections_data' => [
                'benefits' => [
                    ['title' => 'SLA 24 Jam', 'desc' => 'Prioritas dispatch armada teknisi dalam waktu 30-45 menit untuk panggilan darurat bisnis F&B.'],
                ],
            ],
            'is_active' => true,
        ]);

        $this->seed(GscIndexingRemediationSeeder::class);
        $this->seed(PriorityAreaEnrichmentSeeder::class);

        // Zero minute-based ETA in seeded coverage_areas dispatch_route_note
        $this->assertSame(0, CoverageArea::where('dispatch_route_note', 'like', '%menit%')->count());

        // Legacy seeded FAQs, Service feature, and CompanyPage benefit updated to secepatnya
        foreach (Faq::all() as $faq) {
            $this->assertStringNotContainsString('menit', strtolower((string) $faq->answer));
            $this->assertStringContainsString('secepatnya', strtolower((string) $faq->answer));
        }

        $service = Service::where('slug', 'floor-drain-kamar-mandi')->firstOrFail();
        $this->assertContains('Pengerjaan secepatnya hingga tuntas', $service->features);
        $this->assertNotContains('Pengerjaan cepat 30-45 menit', $service->features);

        $kemitraan = CompanyPage::where('page_key', 'kemitraan')->firstOrFail();
        $this->assertStringContainsString('secepatnya', $kemitraan->sections_data['benefits'][0]['desc']);
        $this->assertStringNotContainsString('30-45 menit', $kemitraan->sections_data['benefits'][0]['desc']);

        // Contact page chat-response copy stays untouched as requested
        $this->get('/kontak')->assertOk()->assertSee('5-15 menit', false);
    }
}
