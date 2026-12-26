<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CoverageArea;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class SitePricingSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pricing_defaults_to_hidden_across_html_schema_and_ai_endpoints(): void
    {
        Service::create([
            'name' => 'Wastafel & Cuci Piring Dapur',
            'slug' => 'jasa-wastafel-dan-cucian-piring-mampet',
            'short_description' => 'Pelancaran pipa dapur tanpa bongkar.',
            'price_starting_from' => 400000,
            'is_active' => true,
            'order' => 1,
        ]);

        $this->assertFalse(SiteSetting::showPublicPricing());
        $this->assertSame('Tanya Estimasi via WA', SiteSetting::pricingCtaLabel());

        // Homepage hides Rp 400.000 in UI, transparent-rates column, and JSON-LD Offer.price
        $home = $this->get('/')->assertOk();
        $home->assertSee('Tanya Estimasi via WA', false);
        $home->assertSee('Estimasi Transparan &amp; No Cure No Pay', false);
        $home->assertDontSee('Mulai Rp 400.000', false);
        $home->assertDontSee('Rp 400.000 - Rp 550.000', false);
        $home->assertDontSee('"price":"400000"', false);
        $home->assertSee('"priceRange":"$$"', false);

        // Services index & detail hide Rp prices and render WA CTA
        $servicesIndex = $this->get('/layanan')->assertOk();
        $servicesIndex->assertSee('Tanya Estimasi via WA', false);
        $servicesIndex->assertDontSee('Mulai Rp 400.000', false);
        $servicesIndex->assertDontSee('Rp 400.000 - Rp 550.000', false);

        $serviceShow = $this->get('/layanan/jasa-wastafel-dan-cucian-piring-mampet')->assertOk();
        $serviceShow->assertSee('Tanya Estimasi via WA', false);
        $serviceShow->assertDontSee('Mulai Rp 400.000', false);
        $serviceShow->assertDontSee('"price":"400000"', false);

        // Area city & district pages hide Rp 400.000 in UI, FAQs, and JSON-LD
        $city = $this->get('/area/jakarta-timur')->assertOk();
        $city->assertSee('Tanya Estimasi via WA', false);
        $city->assertDontSee('Mulai Rp 400.000', false);
        $city->assertDontSee('"price":"400000"', false);

        $district = $this->get('/area/jakarta-selatan/cilandak')->assertOk();
        $district->assertSee('Tanya Estimasi via WA', false);
        $district->assertDontSee('Mulai Rp 400.000', false);
        $district->assertDontSee('Mulai Rp 400rb', false);
        $district->assertDontSee('"price":"400000"', false);

        // Customer Service hub & WA channel hide Rp 400.000
        $csWa = $this->get('/customer-service/whatsapp')->assertOk();
        $csWa->assertDontSee('Rp 400.000', false);

        // AI endpoints (llms.txt, llms-full.txt, ai-catalog.json) stay synchronized
        $llms = $this->get('/llms.txt')->assertOk();
        $llms->assertDontSee('Rp 400.000', false);

        $llmsFull = $this->get('/llms-full.txt')->assertOk();
        $llmsFull->assertDontSee('Rp 400.000', false);
        $llmsFull->assertSee('Matriks Layanan, Metode & Penanganan', false);

        $catalog = $this->get('/.well-known/ai-catalog.json')->assertOk();
        $catalog->assertDontSee('"startingPrice"', false);
        $catalog->assertDontSee('"startingRates"', false);
        $catalog->assertSee('"pricingPolicy"', false);
    }

    public function test_admin_can_toggle_public_pricing_on_and_off_via_cms_and_flush_cache(): void
    {
        $admin = User::factory()->create();

        // Guest redirected to login
        $this->get(route('admin.settings.edit'))->assertRedirect(route('login'));

        // Admin views settings page
        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Tampilan Harga', false);

        // Turn ON pricing via CMS
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'show_public_pricing' => '1',
                'pricing_cta_label' => 'Cek Biaya via WhatsApp',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertTrue(SiteSetting::showPublicPricing());
        $this->assertSame('Cek Biaya via WhatsApp', SiteSetting::pricingCtaLabel());

        // Public pages & AI endpoints immediately render prices again
        $this->get('/')->assertOk()
            ->assertSee('Rp 400.000 - Rp 550.000', false)
            ->assertSee('Estimasi Biaya Jelas Mulai Rp 400.000', false)
            ->assertSee('"price":"400000"', false);

        $this->get('/llms-full.txt')->assertOk()
            ->assertSee('Rp 400.000 - Rp 550.000', false);

        $this->get('/.well-known/ai-catalog.json')->assertOk()
            ->assertSee('"startingRates"', false);

        // Turn OFF again with custom CTA label
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'show_public_pricing' => '0',
                'pricing_cta_label' => 'Cek Biaya via WhatsApp',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertFalse(SiteSetting::showPublicPricing());

        $this->get('/')->assertOk()
            ->assertSee('Cek Biaya via WhatsApp', false)
            ->assertDontSee('Rp 400.000 - Rp 550.000', false);

        $this->get('/llms-full.txt')->assertOk()
            ->assertDontSee('Rp 400.000 - Rp 550.000', false);
    }

    public function test_kuliner_komersial_district_and_legacy_db_faqs_hide_rp_when_toggle_is_off(): void
    {
        // Unseeded kuliner_komersial district uses HyperLocalTaxonomy runtime fallback
        $unseeded = $this->get('/area/jakarta-selatan/tebet')->assertOk();
        $unseeded->assertDontSee('Rp 400.000', false);
        $unseeded->assertSee('Estimasi biaya disepakati transparan via WhatsApp sebelum pengerjaan', false);

        // Seeded district with legacy DB JSON faqs containing Rp 400.000 also hides price when OFF
        CoverageArea::create([
            'type' => 'district',
            'province_name' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'district' => 'Tebet',
            'slug' => 'jakarta-selatan-tebet',
            'is_active' => true,
            'is_priority' => true,
            'faqs' => [
                [
                    'question' => 'Berapa biaya pelancaran pipa lemak dapur di Tebet, Jakarta Selatan?',
                    'answer' => 'Biaya transparan mulai dari Rp 400.000 dengan prinsip No Cure No Pay. Jika saluran air dapur gagal mengalir plong lancar, Anda bebas dari biaya jasa pengerjaan.',
                ],
            ],
        ]);

        $seededOff = $this->get('/area/jakarta-selatan/tebet')->assertOk();
        $seededOff->assertDontSee('Rp 400.000', false);
        $seededOff->assertSee('Estimasi biaya disepakati transparan via WhatsApp sebelum pengerjaan', false);

        // Turning pricing ON restores original FAQ price text without mutating DB data
        SiteSetting::set(SiteSetting::KEY_SHOW_PUBLIC_PRICING, true);
        $seededOn = $this->get('/area/jakarta-selatan/tebet')->assertOk();
        $seededOn->assertSee('Rp 400.000', false);
    }

    public function test_admin_pricing_toggle_invalidates_public_page_cache_even_if_admin_visits_first(): void
    {
        config(['app.public_page_cache' => true]);
        Cache::flush();

        // Warm PublicPageCache as guest while pricing is OFF
        $firstGuest = $this->get('/')->assertOk();
        $this->assertSame('MISS', $firstGuest->headers->get('X-Page-Cache'));
        $firstGuest->assertDontSee('Rp 400.000 - Rp 550.000', false);

        $secondGuest = $this->get('/')->assertOk();
        $this->assertSame('HIT', $secondGuest->headers->get('X-Page-Cache'));

        // Admin enables pricing, then immediately views "/" (re-populating nav.services while bypassing PublicPageCache)
        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'show_public_pricing' => '1',
                'pricing_cta_label' => 'Tanya Estimasi via WA',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $adminPreview = $this->actingAs($admin)->get('/')->assertOk();
        $this->assertFalse($adminPreview->headers->has('X-Page-Cache'));
        $this->assertTrue(Cache::has('nav.services'));

        // Subsequent guest request MUST miss stale page cache and immediately render updated pricing
        $this->actingAsGuest();
        $this->flushSession();
        $freshGuest = $this->get('/')->assertOk();
        $this->assertSame('MISS', $freshGuest->headers->get('X-Page-Cache'));
        $freshGuest->assertSee('Rp 400.000 - Rp 550.000', false);
    }
}
