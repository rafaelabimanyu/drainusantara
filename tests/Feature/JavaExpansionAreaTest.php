<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CoverageArea;
use App\Services\RegionalTaxonomy;
use App\Services\RegionService;
use Database\Seeders\JavaExpansionAreaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Tests\TestCase;

class JavaExpansionAreaTest extends TestCase
{
    use RefreshDatabase;

    public function test_region_service_covers_9_provinces_and_162_cities_with_valid_iso_and_centroids(): void
    {
        $all = RegionService::all();

        $this->assertCount(9, $all);

        $expectedCounts = [
            'dki-jakarta' => 6,
            'banten' => 8,
            'jawa-barat' => 27,
            'jawa-tengah' => 35,
            'di-yogyakarta' => 5,
            'jawa-timur' => 38,
            'sumatera-utara' => 33,
            'lampung' => 1,
            'bali' => 9,
        ];

        $totalCities = 0;
        foreach ($expectedCounts as $provSlug => $expectedCityCount) {
            $this->assertArrayHasKey($provSlug, $all);
            $this->assertCount($expectedCityCount, $all[$provSlug]['cities'], "Unexpected city count for {$provSlug}");
            $totalCities += $expectedCityCount;
        }
        $this->assertSame(162, $totalCities);

        // ISO 3166-2 codes for new provinces
        $this->assertSame('ID-YO', RegionService::isoRegion('di-yogyakarta'));
        $this->assertSame('ID-JI', RegionService::isoRegion('jawa-timur'));

        // Every non-jakarta-timur city must have a distinct non-fallback centroid, and zero self-duplicate new slugs
        foreach ($all as $prov) {
            foreach ($prov['cities'] as $citySlug => $city) {
                $coords = RegionService::centroid($citySlug);
                if ($citySlug !== 'jakarta-timur') {
                    $this->assertFalse(
                        $coords['lat'] === -6.2250 && $coords['lng'] === 106.9004,
                        "City {$citySlug} fell back to Jakarta centroid"
                    );
                }

                foreach ($city['districts'] as $district) {
                    $distSlug = Str::slug($district);
                    if ($distSlug === $citySlug) {
                        $this->assertTrue(
                            RegionService::isForcedCityRedirect($citySlug, $distSlug),
                            "Self-duplicate city/district slug {$citySlug}/{$distSlug} must not exist"
                        );
                    }
                }
            }
        }

        // Non-overlapping districts between legacy Bogor/Bekasi and new Kabupaten Bogor/Bekasi
        $this->assertEmpty(array_intersect(
            array_map('strtolower', $all['jawa-barat']['cities']['bogor']['districts']),
            array_map('strtolower', $all['jawa-barat']['cities']['kabupaten-bogor']['districts'])
        ));
        $this->assertEmpty(array_intersect(
            array_map('strtolower', $all['jawa-barat']['cities']['bekasi-cikarang']['districts']),
            array_map('strtolower', $all['jawa-barat']['cities']['kabupaten-bekasi']['districts'])
        ));
    }

    public function test_legacy_urls_preserved_and_new_java_routes_and_aliases_work(): void
    {
        foreach ([
            '/area/bogor',
            '/area/depok-cinere',
            '/area/bekasi-cikarang',
            '/area/tangerang-kota',
            '/area/tangerang-selatan',
            '/area/demak',
            '/area/kabupaten-bogor',
            '/area/kabupaten-bekasi',
            '/area/kabupaten-tangerang',
            '/area/provinsi/di-yogyakarta',
            '/area/provinsi/jawa-timur',
            '/area/yogyakarta',
            '/area/surabaya',
            '/area/malang',
            '/area/surakarta',
        ] as $path) {
            $this->get($path)->assertOk();
        }

        // Verify ISO meta tags on new province pages
        $this->get('/area/provinsi/di-yogyakarta')->assertOk()->assertSee('<meta name="geo.region" content="ID-YO">', false);
        $this->get('/area/provinsi/jawa-timur')->assertOk()->assertSee('<meta name="geo.region" content="ID-JI">', false);

        // Helpful canonical aliases 301 redirect cleanly
        $this->get('/area/jogja')->assertStatus(301)->assertRedirect(route('area.city', ['city' => 'yogyakarta']));
        $this->get('/area/solo')->assertStatus(301)->assertRedirect(route('area.city', ['city' => 'surakarta']));
        $this->get('/area/purwokerto')->assertStatus(301)->assertRedirect(route('area.city', ['city' => 'kabupaten-banyumas']));
        $this->get('/area/sidoarjo')->assertStatus(301)->assertRedirect(route('area.city', ['city' => 'kabupaten-sidoarjo']));
    }

    public function test_tiered_launch_indexes_anchor_districts_and_consolidates_secondary_city_districts(): void
    {
        // Anchor city districts return 200 OK
        foreach ([
            '/area/surabaya/gubeng',
            '/area/kabupaten-sidoarjo/waru',
            '/area/malang/lowokwaru',
            '/area/yogyakarta/gondokusuman',
            '/area/kabupaten-sleman/depok',
            '/area/surakarta/laweyan',
            '/area/kabupaten-karawang/karawang-barat',
            '/area/cirebon/kejaksan',
            '/area/serang/cipocok-jaya',
            '/area/kabupaten-tangerang/kelapa-dua',
        ] as $anchorDistrict) {
            $this->get($anchorDistrict)->assertOk();
        }

        // Secondary city hubs return 200 OK, while their direct district URLs 301 to parent city
        foreach ([
            '/area/kabupaten-banyuwangi/rogojampi' => '/area/kabupaten-banyuwangi',
            '/area/kabupaten-jember/kaliwates' => '/area/kabupaten-jember',
            '/area/kabupaten-garut/tarogong-kidul' => '/area/kabupaten-garut',
            '/area/kabupaten-klaten/klaten-tengah' => '/area/kabupaten-klaten',
            '/area/kabupaten-gunungkidul/wonosari' => '/area/kabupaten-gunungkidul',
            '/area/kepulauan-seribu/kepulauan-seribu-utara' => '/area/kepulauan-seribu',
        ] as $secondaryDistrict => $parentCity) {
            $this->get($parentCity)->assertOk();
            $this->get($secondaryDistrict)
                ->assertStatus(301)
                ->assertRedirect(url($parentCity));
        }

        // Sitemap includes new provinces, anchor districts, and secondary city hubs, excludes unpromoted secondary districts
        Cache::forget('sitemap.xml');
        Cache::forget('sitemap_xml');
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertStringContainsString('/area/provinsi/di-yogyakarta</loc>', $xml);
        $this->assertStringContainsString('/area/provinsi/jawa-timur</loc>', $xml);
        $this->assertStringContainsString('/area/surabaya/gubeng</loc>', $xml);
        $this->assertStringContainsString('/area/yogyakarta/gondokusuman</loc>', $xml);
        $this->assertStringContainsString('/area/kabupaten-banyuwangi</loc>', $xml);
        $this->assertStringNotContainsString('/area/kabupaten-banyuwangi/rogojampi</loc>', $xml);
        $this->assertStringNotContainsString('/area/kabupaten-garut/tarogong-kidul</loc>', $xml);

        $urlCount = substr_count($xml, '<url>');
        $this->assertGreaterThanOrEqual(500, $urlCount);
        $this->assertLessThanOrEqual(750, $urlCount);

        // Promoting a secondary city district in CMS (is_priority = true) unlocks 200 OK + sitemap inclusion
        CoverageArea::create([
            'type' => 'district',
            'province_name' => 'Jawa Timur',
            'city' => 'Kabupaten Banyuwangi',
            'district' => 'Rogojampi',
            'slug' => 'kabupaten-banyuwangi-rogojampi',
            'is_active' => true,
            'is_priority' => true,
        ]);

        $this->get('/area/kabupaten-banyuwangi/rogojampi')->assertOk();
        Cache::forget('sitemap.xml');
        Cache::forget('sitemap_xml');
        $updatedXml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/area/kabupaten-banyuwangi/rogojampi</loc>', $updatedXml);
    }

    public function test_five_new_regional_taxonomy_zones_have_original_copy_without_minute_estimates(): void
    {
        $zoneSamples = [
            'yogyakarta' => 'yogyakarta_heritage',
            'surabaya' => 'jatim_metropolitan',
            'malang' => 'jatim_metropolitan',
            'surakarta' => 'solo_mataraman',
            'kabupaten-banyumas' => 'solo_mataraman',
            'cilegon' => 'banten_industri',
            'kabupaten-tangerang' => 'banten_industri',
            'kabupaten-karawang' => 'jabar_pantura_priangan',
            'cirebon' => 'jabar_pantura_priangan',
        ];

        foreach ($zoneSamples as $citySlug => $expectedZone) {
            $this->assertSame($expectedZone, RegionalTaxonomy::resolveZone($citySlug), "Wrong zone for {$citySlug}");

            $profile = RegionalTaxonomy::getProfile($citySlug);
            $this->assertSame($expectedZone, $profile['zone']);
            $this->assertNotEmpty($profile['challenges']);
            $this->assertNotEmpty($profile['local_faqs']);

            $serialized = json_encode([$profile, RegionalTaxonomy::getDistrictAnalysis($citySlug), RegionalTaxonomy::getLocalReviews($citySlug)], JSON_UNESCAPED_UNICODE);
            $this->assertIsString($serialized);
            $this->assertDoesNotMatchRegularExpression('/\d+\s*[-–]\s*\d+\s*menit/i', $serialized, "Minute estimate leaked in {$citySlug}");
            $this->assertStringNotContainsString('—', $serialized, "Em dash leaked in {$citySlug}");
        }
    }

    public function test_java_expansion_seeder_is_idempotent_non_destructive_and_renders_hyperlocal_notes(): void
    {
        $customSurabaya = CoverageArea::create([
            'type' => 'city',
            'province_name' => 'Jawa Timur',
            'city' => 'Kota Surabaya',
            'district' => '[KOTA]',
            'slug' => 'surabaya',
            'local_problem_profile' => 'Catatan CMS manual khusus Surabaya.',
            'is_active' => true,
            'is_priority' => true,
        ]);

        $this->seed(JavaExpansionAreaSeeder::class);
        $countAfterFirst = CoverageArea::count();

        $this->seed(JavaExpansionAreaSeeder::class);
        $this->assertSame($countAfterFirst, CoverageArea::count());
        $this->assertSame(22, $countAfterFirst); // 2 new provinces + 20 anchor cities

        // Custom CMS profile preserved, blank dispatch route filled
        $customSurabaya->refresh();
        $this->assertSame('Catatan CMS manual khusus Surabaya.', $customSurabaya->local_problem_profile);
        $this->assertStringContainsString('secepatnya', strtolower((string) $customSurabaya->dispatch_route_note));

        // Zero minute estimates across all seeded rows
        $this->assertSame(0, CoverageArea::where('dispatch_route_note', 'like', '%menit%')->count());

        // Rendered pages surface seeded hyperlocal route notes
        $yogyaHtml = $this->get('/area/yogyakarta')->assertOk()->getContent();
        $this->assertStringContainsString('Rute &amp; Akses Posko:', $yogyaHtml);
        $this->assertStringContainsString('Kotagede', $yogyaHtml);
    }

    public function test_area_directory_province_homepage_and_navbar_render_upgraded_java_ux(): void
    {
        // 1. /area directory with Live Search + 8 Province tabs + empty state
        $areaIndex = $this->get('/area')->assertOk()->getContent();
        $this->assertStringContainsString('id="area-directory-search"', $areaIndex);
        $this->assertStringContainsString('visibleCityCount', $areaIndex);
        $this->assertStringContainsString('D.I. Yogyakarta', $areaIndex);
        $this->assertStringContainsString('Jawa Timur', $areaIndex);
        $this->assertStringContainsString('162 Kota/Kabupaten', $areaIndex);

        // 2. Province page live city search
        $jatimPage = $this->get('/area/provinsi/jawa-timur')->assertOk()->getContent();
        $this->assertStringContainsString('id="province-city-search"', $jatimPage);
        $this->assertStringContainsString('Kota Surabaya', $jatimPage);
        $this->assertStringContainsString('Kabupaten Banyuwangi', $jatimPage);

        // 3. Homepage 8 hub cards + Anchor Cities + Navbar mega-dropdown
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Pulau Jawa (6 Provinsi Penuh', $home);
        $this->assertStringContainsString('Kota Jangkar Utama', $home);
        $this->assertStringContainsString('Hub 6 Provinsi Pulau Jawa', $home);
        $this->assertStringContainsString(route('area.province', ['province' => 'di-yogyakarta']), $home);
        $this->assertStringContainsString(route('area.province', ['province' => 'jawa-timur']), $home);
        $this->assertStringContainsString(route('area.city', ['city' => 'surabaya']), $home);
        $this->assertStringContainsString(route('area.city', ['city' => 'yogyakarta']), $home);
    }
}
