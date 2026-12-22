@props([
    'highlightSlug' => null,
    'compact' => false,
    'whatsappNumber' => null,
])

@php
    $waNumber = $whatsappNumber ?: (config('app.whatsapp_number') ?: '6285609009009');
    $showPricing = \App\Models\SiteSetting::showPublicPricing();
    $pricingCta = \App\Models\SiteSetting::pricingCtaLabel();
    $rates = [
        [
            'segment' => 'Residensial',
            'segment_badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            'name' => 'Wastafel & Cuci Piring Dapur',
            'slug' => 'jasa-wastafel-dan-cucian-piring-mampet',
            'range' => 'Rp 400.000 - Rp 550.000',
            'duration' => 'Secepatnya (sesuai kondisi)',
            'method' => 'Spiral Baja Rotary 16mm (tanpa bongkar sifon)',
        ],
        [
            'segment' => 'Residensial',
            'segment_badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            'name' => 'Floor Drain & Saluran Kamar Mandi',
            'slug' => 'jasa-kamar-mandi-dan-floor-drain-mampet',
            'range' => 'Rp 400.000 - Rp 550.000',
            'duration' => 'Secepatnya (sesuai kondisi)',
            'method' => 'Spiral Baja Fleksibel & Ekstraktor Rambut',
        ],
        [
            'segment' => 'Residensial',
            'segment_badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            'name' => 'Kloset & WC Duduk/Jongkok',
            'slug' => 'jasa-wc-dan-kloset-mampet',
            'range' => 'Rp 450.000 - Rp 650.000',
            'duration' => 'Secepatnya (sesuai kondisi)',
            'method' => 'Rooter Torsi Meliuk (tanpa lepas kloset)',
        ],
        [
            'segment' => 'Residensial',
            'segment_badge' => 'bg-sky-50 text-sky-800 border-sky-200',
            'name' => 'Talang Rooftop & Bak Kontrol Utama',
            'slug' => 'jasa-talang-air-dan-saluran-utama-mampet',
            'range' => 'Rp 450.000 - Rp 750.000',
            'duration' => 'Secepatnya (sesuai kondisi)',
            'method' => 'Spiral Baja Heavy Duty s/d 30 Meter',
        ],
        [
            'segment' => 'B2B Komersial',
            'segment_badge' => 'bg-amber-50 text-amber-900 border-amber-200',
            'name' => 'Kuras Grease Trap & Hydro-Jetting Resto/Gedung',
            'slug' => 'jasa-hydro-jetting-dan-rooter-pipa',
            'range' => 'Rp 650.000 - Rp 2.500.000',
            'duration' => 'Secepatnya / after-hours',
            'method' => 'Hydro-Jetting 100-200 Bar & Rotary Degreaser',
        ],
        [
            'segment' => 'Residensial & B2B',
            'segment_badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'name' => 'Inspeksi Kamera CCTV Endoskopi Pipa IP68',
            'slug' => 'jasa-inspeksi-kamera-cctv-pipa',
            'range' => 'Rp 400.000 - Rp 750.000',
            'duration' => 'Secepatnya (sesuai kondisi)',
            'method' => 'Kamera Pipa IP68 30m + Dokumentasi Video',
        ],
    ];
@endphp

<div id="daftar-tarif-transparan" class="bg-white rounded-lg border border-slate-200 overflow-hidden">
    <div class="px-5 py-4 sm:px-6 sm:py-5 bg-slate-900 text-white border-b border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-sky-300">
                {{ $showPricing ? 'Transparansi Estimasi Tarif 2026' : 'Panduan Layanan & Konsultasi Estimasi 2026' }}
            </p>
            <h3 class="text-base sm:text-lg font-extrabold tracking-tight text-white mt-0.5">
                {{ $showPricing ? 'Daftar Rentang Biaya Jasa Pelancaran Pipa Mampet (Residensial & B2B)' : 'Panduan Penanganan, Metode & Estimasi Pipa Mampet (Residensial & B2B)' }}
            </h3>
        </div>
        <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold shrink-0">
            <span class="px-2.5 py-1 rounded-md bg-emerald-600/20 text-emerald-300 border border-emerald-500/30">
                No Cure No Pay
            </span>
            <span class="px-2.5 py-1 rounded-md bg-amber-500/20 text-amber-300 border border-amber-400/30">
                Garansi 30 Hari
            </span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs sm:text-sm">
            <caption class="sr-only">Tabel rentang estimasi biaya layanan pelancaran saluran pipa mampet residensial dan komersial B2B Drainusantara</caption>
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-600">
                    <th scope="col" class="px-4 py-3 font-bold">Segmen</th>
                    <th scope="col" class="px-4 py-3 font-bold">Layanan &amp; Titik Masalah</th>
                    @if($showPricing)
                        <th scope="col" class="px-4 py-3 font-bold whitespace-nowrap">Rentang Estimasi</th>
                    @endif
                    <th scope="col" class="px-4 py-3 font-bold whitespace-nowrap">Penanganan</th>
                    @if(!$compact)
                        <th scope="col" class="px-4 py-3 font-bold">Metode &amp; Peralatan</th>
                    @endif
                    <th scope="col" class="px-4 py-3 font-bold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($rates as $row)
                    @php
                        $isHighlighted = !empty($highlightSlug) && $highlightSlug === $row['slug'];
                        $rowWaText = $showPricing
                            ? "Halo Admin Drainusantara, saya ingin tanya estimasi biaya untuk {$row['name']} ({$row['range']}). Mohon info jadwal teknisi."
                            : "Halo Admin Drainusantara, saya ingin tanya estimasi biaya untuk {$row['name']}. Mohon info estimasi dan jadwal teknisi.";
                        $rowWaUrl = "https://wa.me/{$waNumber}?text=" . rawurlencode($rowWaText);
                    @endphp
                    <tr class="{{ $isHighlighted ? 'bg-sky-50/70' : 'hover:bg-slate-50/80' }} transition-colors">
                        <td class="px-4 py-3.5 align-middle whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-sm text-[10px] font-bold border {{ $row['segment_badge'] }}">
                                {{ $row['segment'] }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 align-middle font-bold text-slate-900">
                            <a href="{{ route('services.show', ['slug' => $row['slug']]) }}" class="hover:text-sky-700 transition-colors">
                                {{ $row['name'] }}
                            </a>
                            @if($isHighlighted)
                                <span class="ml-1.5 inline-flex items-center px-1.5 py-0.5 rounded-sm text-[10px] font-bold bg-sky-700 text-white">Halaman Ini</span>
                            @endif
                        </td>
                        @if($showPricing)
                            <td class="px-4 py-3.5 align-middle font-extrabold text-sky-800 whitespace-nowrap">
                                {{ $row['range'] }}
                            </td>
                        @endif
                        <td class="px-4 py-3.5 align-middle text-slate-600 whitespace-nowrap">
                            {{ $row['duration'] }}
                        </td>
                        @if(!$compact)
                            <td class="px-4 py-3.5 align-middle text-slate-600 text-xs">
                                {{ $row['method'] }}
                            </td>
                        @endif
                        <td class="px-4 py-3.5 align-middle text-right whitespace-nowrap">
                            <a href="{{ $rowWaUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors">
                                {{ $showPricing ? 'Tanya WA' : $pricingCta }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-600">
        <p>
            Biaya final disepakati di awal sebelum tindakan sesuai panjang jalur &amp; tingkat sumbatan. Untuk korporat/B2B tersedia jadwal <em>after-hours</em>, SPK, BAPP, serta e-Faktur PPN 11% (PT Jawa Jaya Rooter).
        </p>
        <a href="{{ route('about.warranty') }}" class="font-bold text-sky-700 hover:text-sky-900 shrink-0 underline">
            Baca Ketentuan Garansi 30 Hari
        </a>
    </div>
</div>
