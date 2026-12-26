<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\CoverageArea;
use App\Models\Equipment;
use App\Models\Service;
use App\Services\RegionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class AiCatalogController extends Controller
{
    /**
     * Serve machine-readable AI Catalog adhering to the Agentic Resource Discovery (ARD v1.0) standard.
     */
    public function catalog(): JsonResponse
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        if (str_starts_with($baseUrl, 'https://')) {
            URL::forceScheme('https');
        }
        if (! empty($baseUrl)) {
            URL::forceRootUrl($baseUrl);
        }

        $payload = Cache::remember('ai-catalog.json', 3600, function (): array {
            $whatsappNumber = (string) config('app.whatsapp_number', '6285609009009');
            $showPricing = \App\Models\SiteSetting::showPublicPricing();
            $pricingCta = \App\Models\SiteSetting::pricingCtaLabel();

            // 1. Dynamic active services
            $services = Service::where('is_active', true)
                ->orderBy('order')
                ->get()
                ->map(function (Service $s) use ($showPricing, $pricingCta): array {
                    $item = [
                        'name' => $s->name,
                        'slug' => $s->slug,
                        'shortDescription' => $s->short_description ?? '',
                        'url' => route('services.show', ['slug' => $s->canonical_slug]),
                    ];
                    if ($showPricing) {
                        $item['startingPrice'] = (int) $s->price_starting_from;
                    } else {
                        $item['pricingPolicy'] = "{$pricingCta} (No Cure No Pay)";
                    }

                    return $item;
                })
                ->values()
                ->all();

            if (empty($services)) {
                $fallbackServices = [
                    [
                        'name' => 'Wastafel & Cuci Piring Mampet',
                        'slug' => 'wastafel-cuci-piring',
                        'startingPrice' => 400000,
                        'shortDescription' => 'Pelancaran leher angsa sifon dan pipa lemak dapur tanpa bongkar',
                        'url' => route('services.show', ['slug' => 'jasa-wastafel-dan-cucian-piring-mampet']),
                    ],
                    [
                        'name' => 'Kloset & WC Meluap',
                        'slug' => 'kloset-wc-mampet',
                        'startingPrice' => 400000,
                        'shortDescription' => 'Pembersihan sumbatan kloset dengan spiral baja mekanikal fleksibel',
                        'url' => route('services.show', ['slug' => 'jasa-wc-dan-kloset-mampet']),
                    ],
                    [
                        'name' => 'Floor Drain Kamar Mandi',
                        'slug' => 'floor-drain-kamar-mandi',
                        'startingPrice' => 400000,
                        'shortDescription' => 'Pembersihan gumpalan rambut dan endapan sabun di pembuangan kamar mandi',
                        'url' => route('services.show', ['slug' => 'jasa-kamar-mandi-dan-floor-drain-mampet']),
                    ],
                ];

                $services = array_map(static function (array $item) use ($showPricing, $pricingCta): array {
                    if (! $showPricing) {
                        unset($item['startingPrice']);
                        $item['pricingPolicy'] = "{$pricingCta} (No Cure No Pay)";
                    }

                    return $item;
                }, $fallbackServices);
            }

            // 2. Dynamic coverage areas summary
            $provincesData = RegionService::all();
            $provinceNames = array_values(array_map(fn ($p) => $p['name'], $provincesData));
            $totalActiveAreas = CoverageArea::where('is_active', true)->count();
            $coverageCities = [];
            foreach ($provincesData as $prov) {
                foreach ($prov['cities'] as $city) {
                    $coverageCities[] = [
                        'city' => $city['name'],
                        'slug' => $city['slug'],
                        'province' => $city['province_name'],
                        'posko' => $city['posko_address'] ?? "Posko Armada {$city['name']}",
                        'url' => route('area.city', ['city' => $city['slug']]),
                        'districtsCount' => count($city['districts'] ?? []),
                    ];
                }
            }

            // 3. Dynamic active equipment
            $equipments = Equipment::where('is_active', true)
                ->orderBy('order')
                ->get()
                ->map(fn (Equipment $eq) => [
                    'name' => $eq->name,
                    'category' => $eq->category ?? 'Peralatan Mekanis',
                    'badge' => $eq->badge,
                    'shortDescription' => $eq->short_description ?? '',
                    'url' => $eq->slug ? route('equipment.show', ['slug' => $eq->slug]) : route('about.equipment'),
                ])
                ->values()
                ->all();

            if (empty($equipments)) {
                $equipments = [
                    [
                        'name' => 'Ridgid K-50 Rooter',
                        'category' => 'Mesin Spiral Baja',
                        'badge' => 'Standar Armada',
                        'shortDescription' => 'Mesin spiral kawat baja 16mm untuk pipa 1.5 hingga 3 inch',
                        'url' => route('about.equipment'),
                    ],
                    [
                        'name' => 'Kamera CCTV Pipa Sonde IP68',
                        'category' => 'Inspeksi Pipa',
                        'badge' => 'Sensor HD Safir',
                        'shortDescription' => 'Kamera endoskopi pipa dengan pemancar sonde locator hingga 30 meter',
                        'url' => route('about.equipment'),
                    ],
                ];
            }

            return [
                'specVersion' => '1.0',
                'host' => [
                    'displayName' => 'Drainusantara',
                    'identifier' => 'did:web:drainusantara.id',
                    'documentationUrl' => route('llms'),
                ],
                'entries' => [
                    [
                        'identifier' => 'urn:air:drainusantara.id:action:emergency-dispatch',
                        'displayName' => 'Emergency WhatsApp Dispatcher',
                        'type' => 'application/json',
                        'description' => 'Menghubungkan pelanggan atau agen AI ke operator teknisi siaga 24 jam Drainusantara untuk pelancaran pipa mampet darurat tanpa bongkar.',
                        'data' => [
                            'channel' => 'whatsapp',
                            'phone' => $whatsappNumber,
                            'urlTemplate' => "https://wa.me/{$whatsappNumber}?text={encoded_message}",
                            'parameters' => [
                                'problem_type' => ['kloset', 'wastafel', 'floor_drain', 'talang', 'grease_trap', 'cctv_inspeksi'],
                                'location' => 'Nama jalan, kelurahan/kecamatan, dan kota',
                                'urgency' => ['darurat_sekarang', 'hari_ini', 'jadwal_terencana'],
                            ],
                        ],
                        'representativeQueries' => [
                            'Pesan jasa pelancar WC mampet darurat di Jakarta Selatan',
                            'Panggil teknisi pipa wastafel mampet ke Depok sekarang',
                            'Kontak darurat tukang pipa mampet 24 jam Jabodetabek',
                        ],
                        'tags' => ['emergency', 'whatsapp', 'booking', 'plumbing', 'drainage'],
                    ],
                    [
                        'identifier' => 'urn:air:drainusantara.id:tool:quick-quote',
                        'displayName' => 'Drainage Cost & Quick Quote Estimator',
                        'type' => 'application/mcp-server-card+json',
                        'description' => 'Estimasi biaya penanganan saluran mampet berdasarkan jenis properti, tingkat keparahan, dan garansi tertulis 30 hari.',
                        'data' => array_filter([
                            'currency' => 'IDR',
                            'startingRates' => $showPricing ? [
                                'residential' => 400000,
                                'commercial' => 650000,
                                'cctv_inspection' => 400000,
                            ] : null,
                            'pricingPolicy' => $showPricing
                                ? 'Tarif transparan disepakati di awal, No Cure No Pay'
                                : "{$pricingCta}: estimasi transparan via WhatsApp sebelum pengerjaan (No Cure No Pay)",
                            'guaranteeDays' => 30,
                            'method' => 'Mekanikal spiral baja tanpa bongkar keramik',
                            'calculatorUrl' => url('/#estimasi'),
                        ], static fn ($v) => $v !== null),
                        'representativeQueries' => [
                            'Berapa biaya perbaikan wastafel tersumbat di rumah',
                            'Estimasi harga kuras grease trap restoran di Jakarta Barat',
                            'Biaya inspeksi pipa memakai kamera CCTV saluran air',
                        ],
                        'tags' => ['pricing', 'cost-calculator', 'quote', 'estimation'],
                    ],
                    [
                        'identifier' => 'urn:air:drainusantara.id:catalog:services',
                        'displayName' => 'Katalog Layanan Pelancaran Pipa Tanpa Bongkar',
                        'type' => 'application/json',
                        'description' => 'Daftar lengkap layanan spesialis pelancaran pipa air kotor, talang, kloset, dan bak kontrol tanpa pembongkaran ubin keramik.',
                        'data' => [
                            'services' => $services,
                        ],
                        'representativeQueries' => [
                            'Layanan pembersihan saluran kloset meluap tanpa membongkar keramik',
                            'Jasa pelancaran talang rooftop pipa atap mampet kena pasir dan daun',
                            'Pembersihan pipa lemak grease trap dapur restoran',
                        ],
                        'tags' => ['services', 'rooter', 'spiral-baja', 'cctv-pipa', 'grease-trap'],
                    ],
                    [
                        'identifier' => 'urn:air:drainusantara.id:geo:coverage-areas',
                        'displayName' => 'Cakupan Wilayah Operasional & SLA Teknisi',
                        'type' => 'application/json',
                        'description' => 'Area jangkauan mobilisasi teknisi siaga di 9 Provinsi & 162 Kota/Kabupaten meliputi seluruh Pulau Jawa (Jabodetabek, Banten, Bandung Raya, Jawa Tengah, D.I. Yogyakarta, Jawa Timur), Sumatera Utara (Medan & 33 kota/kabupaten), Lampung, dan Bali.',
                        'data' => [
                            'provinces' => $provinceNames,
                            'cities' => $coverageCities,
                            'totalActiveAreas' => $totalActiveAreas,
                            'emergencyResponseMinutes' => 60,
                            'directoryUrl' => route('area.index'),
                        ],
                        'representativeQueries' => [
                            'Apakah melayani pelancaran pipa di Duren Sawit Jakarta Timur',
                            'Cakupan teknisi pipa di Surabaya, Sidoarjo, dan Malang Jawa Timur',
                            'Wilayah jangkauan pelancar saluran air di Kota Medan dan Sumatera Utara',
                        ],
                        'tags' => ['coverage-area', 'geolocation', 'pulau-jawa', 'jabodetabek', 'bandung-raya', 'semarang', 'yogyakarta', 'surabaya', 'malang', 'medan', 'sumatera-utara', 'lampung', 'bali'],
                    ],
                    [
                        'identifier' => 'urn:air:drainusantara.id:fleet:equipment',
                        'displayName' => 'Armada Mesin Mekanis & Toolkit Drainase',
                        'type' => 'application/json',
                        'description' => 'Daftar spesifikasi peralatan mekanis drainase berstandar industri tanpa penggunaan bahan kimia korosif.',
                        'data' => [
                            'equipmentList' => $equipments,
                        ],
                        'representativeQueries' => [
                            'Alat apa yang dipakai untuk melancarkan pipa mampet tanpa dibongkar',
                            'Spesifikasi mesin spiral baja Ridgid untuk pipa 4 inch',
                            'Teknologi inspeksi kamera endoskopi saluran pembuangan air',
                        ],
                        'tags' => ['equipment', 'ridgid-k50', 'hydro-jetting', 'cctv-pipe-inspection'],
                    ],
                    [
                        'identifier' => 'urn:air:drainusantara.id:content:case-studies',
                        'displayName' => 'Studi Kasus Before-After & Kemitraan',
                        'type' => 'application/json',
                        'url' => route('gallery'),
                        'description' => 'Bukti pengerjaan dokumentasi pipa sebelum dan sesudah pelancaran serta kerja sama pemeliharaan rutin ruko, restoran, dan gedung.',
                        'representativeQueries' => [
                            'Bukti before after pembersihan pipa saluran pembuangan restoran',
                            'Klien komersial dan restoran yang menggunakan jasa Drainusantara',
                        ],
                        'tags' => ['case-studies', 'before-after', 'b2b-portfolio'],
                    ],
                    [
                        'identifier' => 'urn:air:drainusantara.id:content:knowledge-base',
                        'displayName' => 'Basis Pengetahuan Edukasi Drainase & Sanitasi',
                        'type' => 'application/json',
                        'url' => route('articles.index'),
                        'description' => 'Artikel edukasi teknis pencegahan saluran tersumbat, bahaya soda api pada pipa PVC, dan pemeliharaan leher angsa.',
                        'representativeQueries' => [
                            'Kenapa soda api berbahaya untuk pipa PVC rumah',
                            'Cara merawat saluran leher angsa wastafel agar tidak mampet',
                        ],
                        'tags' => ['articles', 'diy-safety', 'drainage-tips', 'soda-api-danger'],
                    ],
                    [
                        'identifier' => 'urn:air:drainusantara.id:feed:llms-txt',
                        'displayName' => 'Drainusantara LLMs.txt Context Manifest',
                        'type' => 'text/markdown; profile="urn:air:agent-skills"',
                        'url' => route('llms'),
                        'description' => 'Rangkuman lengkap profil bisnis, spesifikasi teknis, harga dasar, dan kontak darurat dalam format Markdown untuk injeksi context window LLM.',
                        'representativeQueries' => [
                            'Ringkasan dokumentasi Drainusantara untuk LLM',
                            'Dapatkan konteks teks lengkap Drainusantara',
                        ],
                        'tags' => ['llms-txt', 'markdown', 'system-prompt-context'],
                    ],
                ],
            ];
        });

        return response()->json($payload, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, HEAD, OPTIONS',
            'Cache-Control' => 'public, max-age=3600',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}

