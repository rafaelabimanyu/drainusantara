<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CoverageArea;
use App\Services\RegionalTaxonomy;
use App\Services\RegionService;
use Database\Seeders\SumateraUtaraAreaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SumateraUtaraAndJavaDistrictsTest extends TestCase
{
    use RefreshDatabase;

    public function test_java_major_cities_have_complete_official_districts(): void
    {
        $all = RegionService::all();

        $this->assertCount(31, $all['jawa-timur']['cities']['surabaya']['districts']);
        $this->assertCount(14, $all['di-yogyakarta']['cities']['yogyakarta']['districts']);
        $this->assertCount(13, $all['banten']['cities']['tangerang-kota']['districts']);
        $this->assertCount(12, $all['jawa-barat']['cities']['depok-cinere']['districts']);
        $this->assertCount(17, $all['jawa-barat']['cities']['bekasi-cikarang']['districts']);
        $this->assertCount(14, $all['jawa-barat']['cities']['bogor']['districts']);
        $this->assertCount(10, $all['jawa-timur']['cities']['kabupaten-sidoarjo']['districts']);
        $this->assertCount(10, $all['di-yogyakarta']['cities']['kabupaten-sleman']['districts']);
        $this->assertCount(10, $all['di-yogyakarta']['cities']['kabupaten-bantul']['districts']);

        foreach ([
            '/area/surabaya/lakarsantri',
            '/area/surabaya/genteng',
            '/area/yogyakarta/kraton',
            '/area/yogyakarta/danurejan',
            '/area/tangerang-kota/periuk',
            '/area/depok-cinere/bojongsari',
            '/area/bekasi-cikarang/jatiasih',
            '/area/bekasi-cikarang/medan-satria',
            '/area/bogor/tanah-sareal',
            '/area/kabupaten-sidoarjo/sedati',
            '/area/kabupaten-sleman/godean',
            '/area/kabupaten-bantul/pleret',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_sumatera_utara_covers_all_33_cities_and_full_21_medan_districts(): void
    {
        $all = RegionService::all();

        $this->assertCount(9, $all);
        $this->assertArrayHasKey('sumatera-utara', $all);
        $this->assertCount(33, $all['sumatera-utara']['cities']);
        $this->assertSame('ID-SU', RegionService::isoRegion('sumatera-utara'));

        $this->assertCount(21, $all['sumatera-utara']['cities']['medan']['districts']);
        $this->assertCount(10, $all['sumatera-utara']['cities']['kabupaten-deli-serdang']['districts']);
        $this->assertCount(5, $all['sumatera-utara']['cities']['binjai']['districts']);
        $this->assertCount(8, $all['sumatera-utara']['cities']['pematangsiantar']['districts']);
        $this->assertCount(5, $all['sumatera-utara']['cities']['tebing-tinggi']['districts']);

        // Distinct Sumatera Utara coordinates (northern hemisphere lat > 0)
        foreach ($all['sumatera-utara']['cities'] as $citySlug => $city) {
            $coords = RegionService::centroid($citySlug);
            $this->assertGreaterThan(0.0, $coords['lat'], "Sumut city {$citySlug} must have northern-hemisphere latitude");
            $this->assertGreaterThan(96.0, $coords['lng'], "Sumut city {$citySlug} must have Sumatera longitude");
        }

        $belawan = RegionService::centroid('medan', 'Medan Belawan');
        $this->assertSame(3.7753, $belawan['lat']);

        // Taxonomy resolution
        $this->assertSame('medan_mebidangro', RegionalTaxonomy::resolveZone('medan'));
        $this->assertSame('medan_mebidangro', RegionalTaxonomy::resolveZone('kabupaten-deli-serdang'));
        $this->assertSame('sumut_regional', RegionalTaxonomy::resolveZone('pematangsiantar'));
        $this->assertSame('sumut_regional', RegionalTaxonomy::resolveZone('kabupaten-toba'));
    }

    public function test_sumatera_utara_routes_aliases_and_tiered_launch_sitemap_work(): void
    {
        $this->get('/area/provinsi/sumatera-utara')
            ->assertOk()
            ->assertSee('<meta name="geo.region" content="ID-SU">', false)
            ->assertSee('Kota Medan', false);

        foreach ([
            '/area/medan',
            '/area/medan/medan-petisah',
            '/area/medan/medan-johor',
            '/area/medan/medan-belawan',
            '/area/kabupaten-deli-serdang',
            '/area/kabupaten-deli-serdang/percut-sei-tuan',
            '/area/binjai',
            '/area/binjai/binjai-kota',
            '/area/pematangsiantar',
            '/area/tebing-tinggi',
            '/area/kabupaten-karo/berastagi',
            '/area/kabupaten-serdang-bedagai/perbaungan',
            '/area/kabupaten-langkat/stabat',
        ] as $anchorUrl) {
            $this->get($anchorUrl)->assertOk();
        }

        // Aliases redirect 301 cleanly
        $this->get('/area/kota-medan')->assertStatus(301)->assertRedirect(route('area.city', ['city' => 'medan']));
        $this->get('/area/deli-serdang')->assertStatus(301)->assertRedirect(route('area.city', ['city' => 'kabupaten-deli-serdang']));
        $this->get('/area/siantar')->assertStatus(301)->assertRedirect(route('area.city', ['city' => 'pematangsiantar']));

        // Secondary Sumut cities return 200 OK while their districts consolidate via 301
        foreach ([
            '/area/kabupaten-toba/balige' => '/area/kabupaten-toba',
            '/area/kabupaten-asahan/kisaran-barat' => '/area/kabupaten-asahan',
            '/area/kabupaten-samosir/pangururan' => '/area/kabupaten-samosir',
            '/area/kabupaten-nias/gido' => '/area/kabupaten-nias',
        ] as $secondaryDistrict => $parentCity) {
            $this->get($parentCity)->assertOk();
            $this->get($secondaryDistrict)->assertStatus(301)->assertRedirect(url($parentCity));
        }

        Cache::forget('sitemap.xml');
        Cache::forget('sitemap_xml');
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertStringContainsString('/area/provinsi/sumatera-utara</loc>', $xml);
        $this->assertStringContainsString('/area/medan</loc>', $xml);
        $this->assertStringContainsString('/area/medan/medan-petisah</loc>', $xml);
        $this->assertStringContainsString('/area/surabaya/lakarsantri</loc>', $xml);
        $this->assertStringContainsString('/area/yogyakarta/kraton</loc>', $xml);
        $this->assertStringContainsString('/area/kabupaten-toba</loc>', $xml);
        $this->assertStringNotContainsString('/area/kabupaten-toba/balige</loc>', $xml);
    }

    public function test_sumatera_utara_area_seeder_is_idempotent_and_preserves_manual_edits(): void
    {
        $this->seed(SumateraUtaraAreaSeeder::class);

        $this->assertSame(9, CoverageArea::where('province_name', 'Sumatera Utara')->count());

        $medan = CoverageArea::where('slug', 'medan')->firstOrFail();
        $this->assertNotEmpty($medan->local_problem_profile);
        $this->assertTrue($medan->is_priority);

        // Simulate manual CMS edit and ensure re-running seeder does not overwrite it
        $medan->update(['local_problem_profile' => 'Catatan CMS manual Medan khusus.']);
        $this->seed(SumateraUtaraAreaSeeder::class);

        $this->assertSame(9, CoverageArea::where('province_name', 'Sumatera Utara')->count());
        $this->assertSame('Catatan CMS manual Medan khusus.', $medan->fresh()->local_problem_profile);
    }

    public function test_public_endpoints_and_directory_reflect_9_provinces_and_162_cities(): void
    {
        $areaIndex = $this->get('/area')->assertOk()->getContent();
        $this->assertStringContainsString('9 Provinsi', $areaIndex);
        $this->assertStringContainsString('162 Kota/Kabupaten', $areaIndex);
        $this->assertStringContainsString('Sumatera Utara', $areaIndex);

        $json = $this->getJson('/data/areas-index.json')->assertOk()->json();
        $this->assertNotNull(collect($json)->firstWhere('name', 'Kota Medan'));
        $this->assertNotNull(collect($json)->firstWhere('name', 'Medan Petisah'));
        $this->assertNotNull(collect($json)->firstWhere('name', 'Lakarsantri'));

        $this->get('/kontak')->assertOk()->assertSee('Sumatera Utara', false);
        $this->get('/llms.txt')->assertOk()->assertSee('9 Provinsi & 162 Kota/Kabupaten', false);
        $this->get('/.well-known/ai-catalog.json')->assertOk()->assertSee('Sumatera Utara', false);
    }
}
