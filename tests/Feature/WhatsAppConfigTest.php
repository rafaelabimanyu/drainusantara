<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class WhatsAppConfigTest extends TestCase
{
    use RefreshDatabase;
    public function test_deploy_check_rejects_placeholder_or_invalid_number(): void
    {
        foreach (['628xxxxx', '6281234567890', '081234567890', '62812 34567890', ''] as $number) {
            config(['app.whatsapp_number' => $number]);
            $this->assertSame(1, Artisan::call('deploy:check'), "Should reject $number");
        }
    }

    public function test_deploy_check_accepts_international_indonesian_number(): void
    {
        config(['app.whatsapp_number' => '6285609009009']);
        $this->assertSame(0, Artisan::call('deploy:check'));
    }

    public function test_deploy_check_rejects_invalid_gtm_id_and_stale_static_sitemap(): void
    {
        config([
            'app.whatsapp_number' => '6285609009009',
            'services.gtm.id' => 'INVALID-GTM',
        ]);
        $this->assertSame(1, Artisan::call('deploy:check'));

        config(['services.gtm.id' => 'GTM-5C655FNM']);
        $staticSitemap = public_path('sitemap.xml');
        file_put_contents($staticSitemap, '<urlset/>');

        try {
            $this->assertSame(1, Artisan::call('deploy:check'));
        } finally {
            @unlink($staticSitemap);
        }
    }

    public function test_deploy_check_strict_mode_flags_missing_maps_or_double_ga4_warning(): void
    {
        config([
            'app.whatsapp_number' => '6285609009009',
            'services.gtm.id' => 'GTM-5C655FNM',
            'services.ga4.id' => 'G-VN5KHRRZ1D',
            'services.company.google_maps_url' => null,
        ]);

        // Default mode warns without failing
        $this->assertSame(0, Artisan::call('deploy:check'));
        // Strict mode fails on warnings
        $this->assertSame(1, Artisan::call('deploy:check', ['--strict' => true]));

        // Clean strict config (if Vite build manifest exists on disk) passes
        if (is_file(public_path('build/manifest.json'))) {
            config([
                'services.ga4.id' => null,
                'services.company.google_maps_url' => 'https://maps.app.goo.gl/drainusantara',
            ]);
            $this->assertSame(0, Artisan::call('deploy:check', ['--strict' => true]));
        }
    }

    public function test_google_verification_file_accessible_and_valid(): void
    {
        $filePath = public_path('google7b5352bb363c1dd7.html');
        $this->assertFileExists($filePath);
        $this->assertSame('google-site-verification: google7b5352bb363c1dd7.html', trim(file_get_contents($filePath)));
    }

    public function test_meta_tag_and_json_ld_schema_phone_on_homepage(): void
    {
        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('<meta name="google-site-verification" content="aoHQ2ZJhlGecoaMyq4c-0pnAqdqj6AViTLZUPxDbKgw">', false);
        $response->assertSee('"telephone":"+6285609009009"', false);
        $response->assertSee('https://wa.me/6285609009009', false);
    }
}
