<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\SiteSetting;
use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MotionAndAuditRemediationTest extends TestCase
{
    use RefreshDatabase;

    public function test_html_sanitizer_strips_xss_vectors_and_preserves_editorial_markup_and_embeds(): void
    {
        $dirty = '<h2 id="bab-1" style="color:red" onclick="alert(1)">Judul Panduan</h2>'
            .'<p>Paragraf aman dengan <strong>tebal</strong> dan <a href="https://drainusantara.id" target="_blank">tautan resmi</a>.</p>'
            .'<a href="javascript:alert(1)">Tautan Jahat</a>'
            .'<img src="/images/test.webp" alt="Foto" onerror="alert(2)">'
            .'<script>alert("xss")</script>'
            .'<svg onload="alert(3)"><circle r="10"/></svg>'
            .'<iframe src="https://evil.example/embed"></iframe>'
            .'<iframe src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"></iframe>'
            .'<table><thead><tr><th colspan="2">Data</th></tr></thead><tbody><tr><td>A</td><td>B</td></tr></tbody></table>';

        $clean = HtmlSanitizer::sanitize($dirty);

        $this->assertStringContainsString('<h2 id="bab-1">Judul Panduan</h2>', $clean);
        $this->assertStringContainsString('<strong>tebal</strong>', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
        $this->assertStringContainsString('src="/images/test.webp"', $clean);
        $this->assertStringContainsString('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $clean);
        $this->assertStringContainsString('<th colspan="2">Data</th>', $clean);

        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('alert(', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('style=', $clean);
        $this->assertStringNotContainsString('<svg', $clean);
        $this->assertStringNotContainsString('evil.example', $clean);
    }

    public function test_article_detail_sanitizes_unsafe_html_and_renders_reading_progress_bar_without_pulse(): void
    {
        $article = Article::create([
            'title' => 'Uji Sanitasi dan Reading Progress Bar',
            'slug' => 'uji-sanitasi-dan-reading-progress-bar',
            'category' => 'Edukasi',
            'excerpt' => 'Ringkasan panduan sanitasi pipa.',
            'content' => "## Langkah Aman\n\n"
                ."<p>Teks normal <img src=\"/images/demo.webp\" onerror=\"alert(1)\"><script>alert('bad')</script></p>\n\n"
                ."[Info Penting]Catatan penting <script>alert('callout')</script>[/Info Penting]\n\n"
                ."[cta-konsultasi]\n\n"
                ."[foto-1]\n",
            'content_images' => [
                ['path' => '/images/demo-inline.webp', 'caption' => 'Dokumentasi Uji'],
            ],
            'is_published' => true,
            'published_at' => now()->subHour(),
        ]);

        $response = $this->get(route('articles.show', ['slug' => $article->slug]))->assertOk();

        $response->assertSee('id="langkah-aman"', false);
        $response->assertSee('Catatan penting', false);
        $response->assertSee('reading-progress-bar', false);
        $response->assertSee('transform: scaleX(', false);
        $response->assertSee('data-lightbox-src="/images/demo-inline.webp"', false);

        $response->assertDontSee("<script>alert('bad')</script>", false);
        $response->assertDontSee("<script>alert('callout')</script>", false);
        $response->assertDontSee('onerror="alert(1)"', false);
        $response->assertDontSee('onclick="if(window.__openLightbox)', false);
        $response->assertDontSee('animate-pulse', false);
    }

    public function test_security_headers_include_csp_report_only_on_public_pages(): void
    {
        $response = $this->get('/')->assertOk();

        $csp = (string) $response->headers->get('Content-Security-Policy-Report-Only');
        $this->assertNotSame('', $csp);
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString('https://www.googletagmanager.com', $csp);
        $this->assertStringContainsString("'unsafe-eval'", $csp);
    }

    public function test_dead_files_and_unused_routes_import_are_removed(): void
    {
        $this->assertFileDoesNotExist(app_path('Http/Controllers/PageController.php'));
        $this->assertFileDoesNotExist(resource_path('views/area.blade.php'));

        $routesContent = (string) file_get_contents(base_path('routes/web.php'));
        $this->assertStringNotContainsString('App\Http\Controllers\PageController', $routesContent);
    }

    public function test_search_modal_and_app_js_use_composite_key_and_inclusive_city_filter(): void
    {
        $home = $this->get('/')->assertOk();
        $home->assertSee(':key="area.type + \'|\' + area.name + \'|\' + area.url"', false);
        $home->assertDontSee(':key="area.url"', false);

        $appJs = (string) file_get_contents(resource_path('js/app.js'));
        $this->assertStringContainsString("'Kota Administrasi'", $appJs);
        $this->assertStringContainsString("'Kota & Kabupaten'", $appJs);
        $this->assertStringContainsString("'Kabupaten'", $appJs);
        $this->assertStringNotContainsString('drainusantara-areas-data', $appJs);
    }

    public function test_hero_reflects_eight_provinces_svh_height_and_pricing_aware_secondary_cta(): void
    {
        $homeOff = $this->get('/')->assertOk();
        $homeOff->assertSee('Seluruh Pulau Jawa (6 Provinsi), Sumatera Utara (Medan), Lampung &amp; Bali', false);
        $homeOff->assertSee('lg:min-h-[calc(100svh-5rem)]', false);
        $homeOff->assertDontSee('min-h-[calc(100vh-5rem)]', false);
        $homeOff->assertSee('Lihat Layanan Kami', false);
        $homeOff->assertDontSee('Lihat Biaya Layanan', false);

        SiteSetting::set(SiteSetting::KEY_SHOW_PUBLIC_PRICING, true);

        $homeOn = $this->get('/')->assertOk();
        $homeOn->assertSee('Lihat Biaya Layanan', false);
    }

    public function test_contact_page_exposes_eight_provinces_in_json_ld_and_submit_loading_state(): void
    {
        $response = $this->get('/kontak')->assertOk();

        $response->assertSee('D.I. Yogyakarta', false);
        $response->assertSee('Jawa Timur', false);
        $response->assertSee('Bali', false);
        $response->assertSee('Lampung', false);
        $response->assertSee('Mengirim Permohonan...', false);
        $response->assertDontSee('animate-pulse', false);
    }

    public function test_case_study_renders_interactive_before_after_slider_only_when_both_images_exist(): void
    {
        $withBeforeAfter = Gallery::create([
            'title' => 'Pelancaran Grease Trap Resto Surabaya',
            'slug' => 'pelancaran-grease-trap-resto-surabaya',
            'category' => 'fnb',
            'location' => 'Surabaya',
            'drain_type' => 'Grease Trap',
            'method' => 'Spiral Rotary Ridgid',
            'before_image' => '/images/dokumentasi/before-demo.webp',
            'after_image' => '/images/dokumentasi/after-demo.webp',
            'is_active' => true,
        ]);

        $singlePhoto = Gallery::create([
            'title' => 'Inspeksi Pipa Induk Ruko Malang',
            'slug' => 'inspeksi-pipa-induk-ruko-malang',
            'category' => 'ruko',
            'location' => 'Malang',
            'image' => '/images/dokumentasi/single-demo.webp',
            'is_active' => true,
        ]);

        $sliderResponse = $this->get(route('case-study.show', ['slug' => $withBeforeAfter->slug]))->assertOk();
        $sliderResponse->assertSee('role="slider"', false);
        $sliderResponse->assertSee('Slider Interaktif', false);
        $sliderResponse->assertSee('Berdampingan', false);
        $sliderResponse->assertSee('clip-path: inset(', false);

        $singleResponse = $this->get(route('case-study.show', ['slug' => $singlePhoto->slug]))->assertOk();
        $singleResponse->assertDontSee('role="slider"', false);
        $singleResponse->assertDontSee('Slider Interaktif', false);
    }

    public function test_pipeline_flow_accordions_sliding_tabs_and_zero_public_pulse_or_em_dash(): void
    {
        $howItWorks = $this->get('/cara-kerja')->assertOk();
        $howItWorks->assertSee('data-pipeline-step="1"', false);
        $howItWorks->assertSee('data-pipeline-step="5"', false);
        $howItWorks->assertSee('pipeline-fill', false);
        $howItWorks->assertDontSee('animate-pulse', false);

        $home = $this->get('/')->assertOk();
        $home->assertSee('pipeline-fill-x', false);
        $home->assertSee('faq-panel', false);
        $home->assertSee('reveal-soft', false);
        $home->assertSee('reveal-group', false);
        $home->assertSee('card-lift', false);
        $home->assertSee('btn-press', false);
        $home->assertDontSee('animate-pulse', false);
        $home->assertDontSee('}, 1500);', false);

        $gallery = $this->get('/galeri')->assertOk();
        $gallery->assertSee('tab-sliding-pill', false);
        $gallery->assertSee('reveal-group', false);
        $gallery->assertDontSee('properti—mulai', false);
        $gallery->assertDontSee('animate-pulse', false);

        $this->get('/layanan')->assertOk()->assertSee('reveal-group', false);
        $this->get('/pengetahuan')->assertOk()->assertSee('reveal-group', false);

        $areaIndex = $this->get('/area')->assertOk();
        $areaIndex->assertSee('tab-sliding-pill', false);
        $areaIndex->assertDontSee('animate-pulse', false);

        foreach (['/area/provinsi/jawa-timur', '/area/surabaya', '/area/surabaya/gubeng', '/tentang-kami/faq'] as $url) {
            $resp = $this->get($url)->assertOk();
            $resp->assertSee('faq-panel', false);
            $resp->assertDontSee('animate-pulse', false);
        }
    }

    public function test_motion_css_includes_view_transitions_grid_accordion_and_no_hover_hit_target_shift(): void
    {
        $css = (string) file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('@view-transition', $css);
        $this->assertStringContainsString('.reveal-group', $css);
        $this->assertStringContainsString('.faq-panel', $css);
        $this->assertStringContainsString('.ba-slider', $css);
        $this->assertStringContainsString('.pipeline-fill', $css);
        $this->assertStringContainsString('.reading-progress-bar', $css);
        $this->assertStringContainsString('.tab-sliding-pill', $css);
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $css);
        $this->assertStringNotContainsString('translateY(-4px)', $css);
    }

    public function test_alpine_x_data_attributes_never_leak_raw_js_into_visible_page_text(): void
    {
        $caseStudy = Gallery::create([
            'title' => 'Uji HTML Integrity D\'Cost "VIP" Galeri & Slider',
            'slug' => 'uji-html-integrity-galeri-slider',
            'category' => 'fnb',
            'location' => 'Medan',
            'drain_type' => 'Wastafel',
            'method' => 'Spiral Rotary',
            'before_image' => '/images/dokumentasi/before-check.webp',
            'after_image' => '/images/dokumentasi/after-check.webp',
            'is_active' => true,
        ]);

        $article = Article::create([
            'title' => 'Uji HTML Integrity Artikel',
            'slug' => 'uji-html-integrity-artikel',
            'category' => 'Edukasi',
            'content' => '<p>Konten artikel bersih.</p>',
            'is_published' => true,
            'published_at' => now()->subMinute(),
        ]);

        $routes = [
            '/',
            '/galeri',
            '/area',
            '/area/provinsi/sumatera-utara',
            '/area/medan',
            '/area/medan/medan-petisah',
            '/cara-kerja',
            '/kontak',
            '/layanan',
            '/pengetahuan',
            '/sitemap',
            '/tentang-kami/profil',
            '/tentang-kami/holding',
            '/tentang-kami/sop-k3',
            '/tentang-kami/peralatan',
            '/tentang-kami/portofolio',
            '/tentang-kami/garansi',
            '/tentang-kami/faq',
            '/customer-service',
            '/customer-service/facebook',
            '/kebijakan-privasi',
            '/syarat-dan-ketentuan',
            route('case-study.show', ['slug' => $caseStudy->slug]),
            route('articles.show', ['slug' => $article->slug]),
        ];

        $leakedJsRegexes = [
            '/[a-zA-Z0-9_\)]\s*=>\s*[\{\(a-zA-Z0-9_!\'"]/',
            '/===|!==/',
            '/\bthis\.[a-zA-Z_$]/',
            '/\$(?:refs|nextTick|watch|dispatch)\b/',
            '/\b(?:querySelector|querySelectorAll|getElementById|addEventListener)\b/',
            '/\b(?:const|let|var)\s+[a-zA-Z_$][a-zA-Z0-9_$]*\s*=/',
            '/\breturn\s+(?:true|false|null|this\.)/',
            '/\b(?:x-data|x-show|x-init|x-effect)\s*=/',
        ];

        foreach ($routes as $route) {
            $html = $this->get($route)->assertOk()->getContent();

            $dom = new \DOMDocument('1.0', 'UTF-8');
            $prev = libxml_use_internal_errors(true);
            $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
            libxml_clear_errors();
            libxml_use_internal_errors($prev);

            $xpath = new \DOMXPath($dom);
            foreach ($xpath->query('//script|//style|//noscript|//code|//pre') as $node) {
                $node->parentNode?->removeChild($node);
            }

            $visibleText = (string) ($dom->getElementsByTagName('body')->item(0)?->textContent ?? '');
            foreach ($leakedJsRegexes as $pattern) {
                $this->assertDoesNotMatchRegularExpression(
                    $pattern,
                    $visibleText,
                    "Leaked raw JS pattern {$pattern} detected in visible DOM of {$route}"
                );
            }
        }

        $admin = \App\Models\User::factory()->create();
        $adminGalleriesHtml = $this->actingAs($admin)->get(route('admin.galleries.index'))->assertOk()->getContent();
        $this->assertStringContainsString('Integrity D\u0027Cost \u0022VIP\u0022', $adminGalleriesHtml);
    }
}
