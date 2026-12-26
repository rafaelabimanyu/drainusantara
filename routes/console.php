<?php

use App\Http\Controllers\Pages\SitemapController;
use App\Services\SearchEnginePingService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Artisan::command('deploy:check {--strict : Perlakukan peringatan (GA4/Maps/Vite build) sebagai kegagalan}', function () {
    $errors = [];
    $warnings = [];

    $number = config('app.whatsapp_number');
    if (! is_string($number) || ! preg_match('/^628[0-9]{8,11}$/D', $number) || $number === '6281234567890') {
        $errors[] = 'WHATSAPP_NUMBER tidak valid. Isi nomor WhatsApp asli dengan format 628xxxxxxxx.';
    } else {
        $this->info('OK: Konfigurasi WhatsApp valid.');
    }

    $gtmId = config('services.gtm.id');
    if (empty($gtmId)) {
        $warnings[] = 'GTM_CONTAINER_ID kosong; snippet Google Tag Manager tidak akan dirender.';
    } elseif (! is_string($gtmId) || ! preg_match('/^GTM-[A-Z0-9]+$/D', $gtmId)) {
        $errors[] = "GTM_CONTAINER_ID tidak valid ({$gtmId}). Gunakan format GTM-XXXXXXX.";
    } else {
        $this->info("OK: GTM container {$gtmId} valid.");
    }

    $ga4Id = config('services.ga4.id');
    if (! empty($gtmId) && ! empty($ga4Id)) {
        $warnings[] = "GA4_MEASUREMENT_ID ({$ga4Id}) masih terisi di .env; kosongkan jika GA4 sudah dikelola di dalam GTM {$gtmId}.";
    }

    if (empty(config('services.company.google_maps_url'))) {
        $warnings[] = 'GOOGLE_MAPS_URL kosong; properti schema JSON-LD hasMap tidak akan tampil.';
    } else {
        $this->info('OK: GOOGLE_MAPS_URL terkonfigurasi.');
    }

    $manifestPath = public_path('build/manifest.json');
    if (! is_file($manifestPath)) {
        $warnings[] = 'public/build/manifest.json tidak ditemukan; jalankan npm run build sebelum deploy.';
    } else {
        $this->info('OK: Asset build Vite (public/build/manifest.json) tersedia.');
    }

    $staleSitemapPath = public_path('sitemap.xml');
    if (is_file($staleSitemapPath)) {
        $errors[] = "File statis basi {$staleSitemapPath} terdeteksi dan dapat mem-bypass rute dinamis /sitemap.xml. Jalankan php artisan sitemap:generate.";
    } else {
        $this->info('OK: Tidak ada file statis public/sitemap.xml yang mem-bypass rute dinamis.');
    }

    foreach ($warnings as $warning) {
        $this->warn("WARN: {$warning}");
    }

    foreach ($errors as $error) {
        $this->error("ERROR: {$error}");
    }

    if ($errors !== [] || ($this->option('strict') && $warnings !== [])) {
        return 1;
    }

    return 0;
})->purpose('Periksa konfigurasi WhatsApp, GTM/GA4, Google Maps, asset Vite, dan sitemap sebelum deploy');

Artisan::command('sitemap:generate {--ping : Kirim sinyal ping SEO/IndexNow setelah cache sitemap diperbarui}', function (SitemapController $controller) {
    $this->info('Mengompilasi dan memperbarui cache sitemap.xml...');
    $start = microtime(true);

    $staticPath = public_path('sitemap.xml');
    if (is_file($staticPath) && @unlink($staticPath)) {
        $this->warn("File statis lama {$staticPath} dihapus agar rute dinamis /sitemap.xml tidak ter-bypass.");
    }

    $xml = $controller->generateSitemapXml();
    Cache::put('sitemap_xml', $xml, 86400);
    Cache::put('sitemap.xml', $xml, 86400);
    Cache::forget('sitemap.html_data');

    $time = round(microtime(true) - $start, 3);
    $this->info("Cache sitemap.xml berhasil diperbarui dalam {$time}s (" . strlen($xml) . ' bytes)');

    if ($this->option('ping')) {
        $ping = SearchEnginePingService::pingAll();
        $this->info($ping['message']);
    }

    return 0;
})->purpose('Warm dynamic sitemap.xml cache and remove stale static public/sitemap.xml');

Schedule::command('sitemap:generate --ping')
    ->dailyAt('02:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
