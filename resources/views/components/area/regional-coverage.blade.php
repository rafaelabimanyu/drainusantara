@props([
    'currentCity' => null,
    'currentProvince' => null,
])

@php
    $whatsappNumber = config('app.whatsapp_number') ?: '6285609009009';
    $regions = [
        [
            'region' => 'Jabodetabek & Banten',
            'badge' => 'HUB METROPOLITAN & BANTEN',
            'province_slug' => 'dki-jakarta',
            'desc' => 'Pusat komando armada siaga melayani seluruh DKI Jakarta, Tangerang Raya, Depok, Bekasi, Bogor, hingga koridor industri Serang dan Cilegon.',
            'cities' => [
                ['name' => 'Jakarta Selatan', 'slug' => 'jakarta-selatan'],
                ['name' => 'Jakarta Timur', 'slug' => 'jakarta-timur'],
                ['name' => 'Jakarta Barat', 'slug' => 'jakarta-barat'],
                ['name' => 'Jakarta Utara', 'slug' => 'jakarta-utara'],
                ['name' => 'Jakarta Pusat', 'slug' => 'jakarta-pusat'],
                ['name' => 'Tangerang Selatan', 'slug' => 'tangerang-selatan'],
                ['name' => 'Tangerang Kota', 'slug' => 'tangerang-kota'],
                ['name' => 'Kab. Tangerang', 'slug' => 'kabupaten-tangerang'],
                ['name' => 'Depok & Cinere', 'slug' => 'depok-cinere'],
                ['name' => 'Bekasi & Cikarang', 'slug' => 'bekasi-cikarang'],
                ['name' => 'Kota Serang', 'slug' => 'serang'],
                ['name' => 'Kota Cilegon', 'slug' => 'cilegon'],
            ],
            'subregions' => ['Kebayoran', 'PIK & Kelapa Gading', 'BSD Serpong', 'Bintaro', 'Margonda', 'Cikarang', 'Cilegon'],
            'featured' => true,
        ],
        [
            'region' => 'Jawa Barat & Bandung Raya',
            'badge' => '27 KOTA/KAB JAWA BARAT',
            'province_slug' => 'jawa-barat',
            'desc' => 'Armada siaga kawasan dataran tinggi, kafe kuliner, klaster perumahan, dan kawasan industri Karawang hingga Cirebon.',
            'cities' => [
                ['name' => 'Kota Bandung', 'slug' => 'bandung'],
                ['name' => 'Kab. Bandung', 'slug' => 'kabupaten-bandung'],
                ['name' => 'Kota Cimahi', 'slug' => 'kota-cimahi'],
                ['name' => 'Kab. Karawang', 'slug' => 'kabupaten-karawang'],
                ['name' => 'Kota Cirebon', 'slug' => 'cirebon'],
            ],
            'subregions' => ['Bandung Utara', 'Bandung Barat', 'Lembang', 'KIIC Karawang', 'Cirebon'],
            'featured' => false,
        ],
        [
            'region' => 'Jawa Tengah & Pantura',
            'badge' => '35 KOTA/KAB JAWA TENGAH',
            'province_slug' => 'jawa-tengah',
            'desc' => 'Penanganan pipa mampet residensial, pesisir Pantura, Solo Raya, Magelang, hingga Banyumas dengan mesin spiral torsi tinggi.',
            'cities' => [
                ['name' => 'Kota Semarang', 'slug' => 'semarang'],
                ['name' => 'Kab. Semarang', 'slug' => 'kabupaten-semarang'],
                ['name' => 'Kab. Demak', 'slug' => 'demak'],
                ['name' => 'Surakarta (Solo)', 'slug' => 'surakarta'],
                ['name' => 'Purwokerto / Banyumas', 'slug' => 'kabupaten-banyumas'],
            ],
            'subregions' => ['Mranggen', 'Sayung', 'Ungaran', 'Solo Raya', 'Tegal & Pekalongan'],
            'featured' => false,
        ],
        [
            'region' => 'D.I. Yogyakarta',
            'badge' => '5 KOTA/KAB DIY',
            'province_slug' => 'di-yogyakarta',
            'desc' => 'Layanan pelancaran pipa non-destruktif untuk bangunan heritage, rumah kos kampus, hotel, dan kafe di seluruh D.I. Yogyakarta.',
            'cities' => [
                ['name' => 'Kota Yogyakarta', 'slug' => 'yogyakarta'],
                ['name' => 'Kab. Sleman', 'slug' => 'kabupaten-sleman'],
                ['name' => 'Kab. Bantul', 'slug' => 'kabupaten-bantul'],
                ['name' => 'Kulon Progo', 'slug' => 'kabupaten-kulon-progo'],
                ['name' => 'Gunungkidul', 'slug' => 'kabupaten-gunungkidul'],
            ],
            'subregions' => ['Malioboro', 'Seturan & Depok', 'Jl. Kaliurang', 'Kasihan', 'Banguntapan'],
            'featured' => false,
        ],
        [
            'region' => 'Jawa Timur',
            'badge' => '38 KOTA/KAB JAWA TIMUR',
            'province_slug' => 'jawa-timur',
            'desc' => 'Cakupan penuh Gerbangkertosusila, Malang Raya, Mataraman, Tapal Kuda hingga Banyuwangi dan 4 kabupaten Madura.',
            'cities' => [
                ['name' => 'Kota Surabaya', 'slug' => 'surabaya'],
                ['name' => 'Kab. Sidoarjo', 'slug' => 'kabupaten-sidoarjo'],
                ['name' => 'Kab. Gresik', 'slug' => 'kabupaten-gresik'],
                ['name' => 'Kota Malang', 'slug' => 'malang'],
                ['name' => 'Kota Batu', 'slug' => 'batu'],
            ],
            'subregions' => ['Gubeng & Rungkut', 'Waru & Juanda', 'Manyar', 'Lowokwaru', 'Banyuwangi'],
            'featured' => false,
        ],
        [
            'region' => 'Sumatera Utara & Medan Raya',
            'badge' => '33 KOTA/KAB SUMATERA UTARA',
            'province_slug' => 'sumatera-utara',
            'desc' => 'Ekspansi penuh 33 kota dan kabupaten Sumatera Utara berpusat di Kota Medan (21 kecamatan penuh), Mebidangro, Pematangsiantar, Tebing Tinggi, Danau Toba hingga Nias.',
            'cities' => [
                ['name' => 'Kota Medan', 'slug' => 'medan'],
                ['name' => 'Kab. Deli Serdang', 'slug' => 'kabupaten-deli-serdang'],
                ['name' => 'Kota Binjai', 'slug' => 'binjai'],
                ['name' => 'Pematangsiantar', 'slug' => 'pematangsiantar'],
                ['name' => 'Tebing Tinggi', 'slug' => 'tebing-tinggi'],
            ],
            'subregions' => ['Medan Petisah & Johor', 'Ring Road & Sunggal', 'Belawan', 'Deli Serdang', 'Binjai & Berastagi'],
            'featured' => false,
        ],
        [
            'region' => 'Sumatera / Lampung',
            'badge' => 'HUB REGIONAL SUMATERA',
            'province_slug' => 'lampung',
            'desc' => 'Pelayanan pelancaran pipa mampet bergaransi 30 hari dengan mesin spiral baja modern untuk hunian dan niaga di Bandar Lampung.',
            'cities' => [
                ['name' => 'Bandar Lampung', 'slug' => 'bandar-lampung'],
            ],
            'subregions' => ['Kedaton', 'Rajabasa', 'Way Halim', 'Sukarame', 'Teluk Betung'],
            'featured' => false,
        ],
        [
            'region' => 'Bali & Sekitarnya',
            'badge' => '9 KOTA/KAB HOSPITALITY BALI',
            'province_slug' => 'bali',
            'desc' => 'Armada teknisi siaga untuk vila, hotel, restoran, dan hunian di seluruh 9 kabupaten dan kota Provinsi Bali.',
            'cities' => [
                ['name' => 'Kota Denpasar', 'slug' => 'kota-denpasar'],
                ['name' => 'Kab. Badung', 'slug' => 'kabupaten-badung'],
                ['name' => 'Kab. Gianyar', 'slug' => 'kabupaten-gianyar'],
                ['name' => 'Kab. Tabanan', 'slug' => 'kabupaten-tabanan'],
            ],
            'subregions' => ['Sanur', 'Kuta', 'Seminyak', 'Canggu', 'Ubud', 'Nusa Dua'],
            'featured' => false,
        ],
    ];
@endphp

<section id="cakupan-daerah-operasional" class="py-14 sm:py-20 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 md:mb-12">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-wider text-sky-800 mb-2">
                    Armada Siaga Tersebar di 9 Provinsi &amp; 162 Kota/Kabupaten
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Cakupan Daerah Operasional Drainusantara
                </h2>
                <p class="text-slate-600 text-xs sm:text-sm md:text-base mt-2 leading-relaxed">
                    Mencakup seluruh 6 provinsi Pulau Jawa (DKI Jakarta, Banten, Jawa Barat, Jawa Tengah, D.I. Yogyakarta, dan Jawa Timur), Sumatera Utara (Kota Medan &amp; 33 kota/kabupaten), Bandar Lampung, hingga Provinsi Bali. Teknisi siaga di posko terdekat untuk penanganan tanpa bongkar keramik.
                </p>
            </div>

            <div class="shrink-0 flex items-center gap-2">
                <a href="{{ route('area.index') }}"
                   class="min-h-11 inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-sky-800 hover:text-sky-900 bg-white hover:bg-slate-100 border border-slate-300 px-4 py-2.5 rounded-lg transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                    <span>Direktori 129 Wilayah</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Grid 7 Hub Regional (1 Featured Full-Width + 2x3 Balanced Grid on Desktop) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($regions as $reg)
            @php
                $isFeaturedHub = !empty($reg['featured']);
            @endphp
            <div class="{{ $isFeaturedHub ? 'md:col-span-2 lg:col-span-3' : '' }} bg-white rounded-lg border border-slate-200 p-5 sm:p-6 flex flex-col justify-between transition-colors hover:border-sky-600">
                <div>
                    <!-- Header Card Wilayah -->
                    <div class="flex items-center justify-between gap-2 pb-3 mb-3 border-b border-slate-100">
                        <span class="text-[11px] font-bold uppercase tracking-wider leading-tight px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                            {{ $reg['badge'] }}
                        </span>
                        <span class="text-xs font-semibold text-emerald-800 shrink-0 whitespace-nowrap">
                            Siaga 24 Jam
                        </span>
                    </div>

                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight mb-2">
                        <a href="{{ route('area.province', ['province' => $reg['province_slug']]) }}" class="hover:text-sky-700 transition-colors">
                            {{ $reg['region'] }}
                        </a>
                    </h3>

                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                        {{ $reg['desc'] }}
                    </p>

                    <!-- Daftar Kota dalam Wilayah -->
                    <div class="space-y-2 mb-5">
                        <div class="flex items-center justify-between">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Pusat Layanan Kota:</p>
                            <a href="{{ route('area.province', ['province' => $reg['province_slug']]) }}" class="text-xs text-sky-800 font-bold hover:underline shrink-0">
                                Lihat Provinsi &rarr;
                            </a>
                        </div>

                        <div class="{{ $isFeaturedHub ? 'grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2' : 'flex flex-col gap-1.5' }}">
                            @foreach($reg['cities'] as $c)
                            @php
                                $isCurrent = ($currentCity && (str_contains(strtolower($currentCity), strtolower($c['name'])) || $currentCity === $c['slug']));
                            @endphp
                            <a href="{{ route('area.city', ['city' => $c['slug']]) }}"
                               class="group/city flex items-center justify-between gap-2 px-3 py-2 rounded-md text-xs transition-colors {{ $isCurrent ? 'bg-sky-50 text-sky-900 font-bold border border-sky-300' : 'bg-slate-50 hover:bg-sky-50 hover:text-sky-900 text-slate-800 border border-slate-200' }}">
                                <span class="leading-snug truncate font-medium">{{ $c['name'] }}</span>
                                <span class="text-xs text-slate-500 group-hover/city:text-sky-700 shrink-0" aria-hidden="true">&rarr;</span>
                            </a>
                            @endforeach
                        </div>

                        @if(!empty($reg['subregions']))
                        <div class="pt-2 border-t border-slate-100">
                            <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Klaster &amp; Koridor Strategis:</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($reg['subregions'] as $sub)
                                <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium border border-slate-200">
                                    {{ $sub }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Card Wilayah: Quick CTA -->
                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-xs font-medium text-slate-600">
                        Respon Secepatnya
                    </span>
                    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo Drainusantara, saya ingin order penanganan pipa mampet untuk wilayah ' . $reg['region']) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="min-h-11 inline-flex items-center gap-1.5 text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 px-3.5 py-2 rounded-lg transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-emerald-600">
                        <span>Panggil Posko</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Banner Jaminan Standar Wilayah -->
        <div class="mt-8 bg-white border border-slate-200 rounded-lg p-4 sm:p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold text-slate-900">Garansi Layanan Resmi 30 Hari Berlaku di Seluruh Wilayah</h4>
                    <p class="text-xs text-slate-600">Jika saluran mampet kembali dalam masa garansi 30 hari, teknisi kami datang kembali dan menuntaskan hingga lancar tanpa biaya tambahan (No Cure No Pay).</p>
                </div>
            </div>
            <a href="tel:085609009009" class="shrink-0 min-h-11 inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>Hotline: 0856-0900-9009</span>
            </a>
        </div>

    </div>
</section>
