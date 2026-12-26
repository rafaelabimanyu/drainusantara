@props([
    'whatsappNumber' => null,
])

@php
    $whatsappNumber = $whatsappNumber ?: (config('app.whatsapp_number') ?: '6285609009009');
    $allRegions = \App\Services\RegionService::all();
    $totalProvinces = count($allRegions);
    $totalCities = array_sum(array_map(static fn (array $p): int => count($p['cities']), $allRegions));

    $javaHubs = [
        [
            'slug' => 'dki-jakarta',
            'name' => 'DKI Jakarta',
            'desc' => 'Posko siaga 24 jam untuk hunian padat, apartemen, ruko F&B, dan gedung kantor di seluruh 5 kota administrasi serta Kepulauan Seribu.',
            'highlights' => [
                ['slug' => 'jakarta-selatan', 'label' => 'Jakarta Selatan', 'sub' => 'Kebayoran, Tebet, Cilandak'],
                ['slug' => 'jakarta-timur', 'label' => 'Jakarta Timur', 'sub' => 'Duren Sawit, Cipayung, Cakung'],
                ['slug' => 'jakarta-utara', 'label' => 'Jakarta Utara', 'sub' => 'Kelapa Gading, PIK, Pluit'],
            ],
        ],
        [
            'slug' => 'banten',
            'name' => 'Banten',
            'desc' => 'Melayani perumahan klaster modern Tangerang Raya hingga koridor industri dan niaga Serang, Cilegon, Lebak, dan Pandeglang.',
            'highlights' => [
                ['slug' => 'tangerang-selatan', 'label' => 'Tangerang Selatan', 'sub' => 'BSD City, Bintaro, Serpong'],
                ['slug' => 'tangerang-kota', 'label' => 'Tangerang Kota', 'sub' => 'Cipondoh, Karawaci, Pinang'],
                ['slug' => 'kabupaten-tangerang', 'label' => 'Kab. Tangerang', 'sub' => 'Kelapa Dua, Cikupa, Balaraja'],
            ],
        ],
        [
            'slug' => 'jawa-barat',
            'name' => 'Jawa Barat',
            'desc' => 'Cakupan penuh 27 wilayah dari penyangga Bodebek, Bandung Raya & Cimahi, kawasan industri Karawang, hingga Cirebon dan Priangan.',
            'highlights' => [
                ['slug' => 'bandung', 'label' => 'Kota Bandung', 'sub' => 'Dago, Buahbatu, Sukajadi'],
                ['slug' => 'bekasi-cikarang', 'label' => 'Bekasi & Cikarang', 'sub' => 'Bekasi Selatan, Cikarang'],
                ['slug' => 'bogor', 'label' => 'Bogor & Sentul', 'sub' => 'Cibinong, Sentul City'],
            ],
        ],
        [
            'slug' => 'jawa-tengah',
            'name' => 'Jawa Tengah',
            'desc' => 'Jaringan lengkap 35 kota dan kabupaten meliputi Semarang Raya & Demak, Solo Raya, Magelang, Banyumas, Kudus, dan Pantura.',
            'highlights' => [
                ['slug' => 'semarang', 'label' => 'Kota Semarang', 'sub' => 'Banyumanik, Tembalang, Simpang Lima'],
                ['slug' => 'surakarta', 'label' => 'Surakarta (Solo)', 'sub' => 'Laweyan, Jebres, Banjarsari'],
                ['slug' => 'demak', 'label' => 'Kab. Demak', 'sub' => 'Mranggen, Sayung, Bonang'],
            ],
        ],
        [
            'slug' => 'di-yogyakarta',
            'name' => 'D.I. Yogyakarta',
            'desc' => 'Layanan mekanis aman untuk bangunan heritage, rumah kos kampus, hotel, dan kafe di seluruh 5 wilayah Daerah Istimewa Yogyakarta.',
            'highlights' => [
                ['slug' => 'yogyakarta', 'label' => 'Kota Yogyakarta', 'sub' => 'Gondokusuman, Umbulharjo, Kotagede'],
                ['slug' => 'kabupaten-sleman', 'label' => 'Kab. Sleman', 'sub' => 'Depok, Mlati, Ngaglik'],
                ['slug' => 'kabupaten-bantul', 'label' => 'Kab. Bantul', 'sub' => 'Kasihan, Sewon, Banguntapan'],
            ],
        ],
        [
            'slug' => 'jawa-timur',
            'name' => 'Jawa Timur',
            'desc' => 'Cakupan penuh 38 kota dan kabupaten dari Gerbangkertosusila, Malang Raya, Mataraman, Tapal Kuda hingga Banyuwangi dan Madura.',
            'highlights' => [
                ['slug' => 'surabaya', 'label' => 'Kota Surabaya', 'sub' => 'Gubeng, Wonokromo, Rungkut'],
                ['slug' => 'kabupaten-sidoarjo', 'label' => 'Kab. Sidoarjo', 'sub' => 'Waru, Taman, Buduran'],
                ['slug' => 'malang', 'label' => 'Kota Malang', 'sub' => 'Klojen, Lowokwaru, Blimbing'],
            ],
        ],
    ];

    $outsideJavaHubs = [
        [
            'slug' => 'sumatera-utara',
            'name' => 'Sumatera Utara',
            'desc' => 'Hub ekspansi Sumatera Utara mencakup penuh 33 kota dan kabupaten dari Kota Medan (21 kecamatan penuh), Mebidangro, Pematangsiantar, Tebing Tinggi, Danau Toba hingga Nias.',
            'highlights' => [
                ['slug' => 'medan', 'label' => 'Kota Medan', 'sub' => '21 Kecamatan Penuh (Petisah, Johor, Sunggal, Belawan)'],
                ['slug' => 'kabupaten-deli-serdang', 'label' => 'Kab. Deli Serdang', 'sub' => 'Lubuk Pakam, Percut Sei Tuan, Tanjung Morawa'],
                ['slug' => 'binjai', 'label' => 'Kota Binjai', 'sub' => 'Binjai Kota, Binjai Timur, Binjai Utara'],
            ],
        ],
        [
            'slug' => 'lampung',
            'name' => 'Lampung',
            'desc' => 'Posko regional Pulau Sumatera di Bandar Lampung melayani rumah tinggal, ruko niaga, restoran, dan gedung dengan garansi 30 hari.',
            'highlights' => [
                ['slug' => 'bandar-lampung', 'label' => 'Bandar Lampung', 'sub' => 'Kedaton, Tanjung Karang, Way Halim, Sukarame'],
            ],
        ],
        [
            'slug' => 'bali',
            'name' => 'Bali',
            'desc' => 'Armada teknisi siaga standar hospitality melayani vila, hotel, restoran, dan hunian di seluruh 9 kabupaten/kota Pulau Bali.',
            'highlights' => [
                ['slug' => 'kota-denpasar', 'label' => 'Kota Denpasar', 'sub' => 'Sanur, Renon, Denpasar Selatan'],
                ['slug' => 'kabupaten-badung', 'label' => 'Kab. Badung', 'sub' => 'Kuta, Seminyak, Canggu, Nusa Dua'],
                ['slug' => 'kabupaten-gianyar', 'label' => 'Kab. Gianyar', 'sub' => 'Ubud, Sukawati, Blahbatuh'],
            ],
        ],
    ];

    $anchorCities = [
        ['slug' => 'jakarta-selatan', 'label' => 'Jakarta Selatan'],
        ['slug' => 'jakarta-timur', 'label' => 'Jakarta Timur'],
        ['slug' => 'bogor', 'label' => 'Bogor'],
        ['slug' => 'depok-cinere', 'label' => 'Depok & Cinere'],
        ['slug' => 'tangerang-selatan', 'label' => 'Tangerang Selatan'],
        ['slug' => 'bekasi-cikarang', 'label' => 'Bekasi & Cikarang'],
        ['slug' => 'bandung', 'label' => 'Kota Bandung'],
        ['slug' => 'kabupaten-karawang', 'label' => 'Karawang'],
        ['slug' => 'cirebon', 'label' => 'Cirebon'],
        ['slug' => 'semarang', 'label' => 'Kota Semarang'],
        ['slug' => 'kabupaten-semarang', 'label' => 'Kab. Semarang'],
        ['slug' => 'demak', 'label' => 'Demak'],
        ['slug' => 'surakarta', 'label' => 'Surakarta (Solo)'],
        ['slug' => 'yogyakarta', 'label' => 'Yogyakarta'],
        ['slug' => 'kabupaten-sleman', 'label' => 'Sleman'],
        ['slug' => 'surabaya', 'label' => 'Surabaya'],
        ['slug' => 'kabupaten-sidoarjo', 'label' => 'Sidoarjo'],
        ['slug' => 'malang', 'label' => 'Malang'],
        ['slug' => 'medan', 'label' => 'Kota Medan'],
        ['slug' => 'kabupaten-deli-serdang', 'label' => 'Deli Serdang'],
        ['slug' => 'binjai', 'label' => 'Binjai'],
        ['slug' => 'bandar-lampung', 'label' => 'Bandar Lampung'],
        ['slug' => 'kota-denpasar', 'label' => 'Denpasar'],
        ['slug' => 'kabupaten-badung', 'label' => 'Badung'],
    ];
@endphp

<section id="area" class="bg-slate-50 border-b border-slate-200 py-14 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-10">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-wider text-sky-800 mb-2">
                    {{ $totalProvinces }} Provinsi &bull; {{ $totalCities }} Kota/Kabupaten Aktif
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-slate-900">
                    Wilayah Jangkauan Armada Drainusantara
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-2 leading-relaxed">
                    Jaringan posko teknisi siaga 24 jam mencakup seluruh Pulau Jawa (6 provinsi dari Ujung Kulon hingga Banyuwangi), Sumatera Utara (Kota Medan &amp; 33 kota/kabupaten), Bandar Lampung, dan Pulau Bali untuk pelancaran pipa mampet tanpa bongkar keramik.
                </p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('area.index') }}"
                   class="min-h-11 inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-sky-50 text-sky-800 border border-slate-300 hover:border-sky-600 text-xs sm:text-sm font-bold rounded-lg transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                    <span>Lihat Area Layanan ({{ $totalCities }} Wilayah)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Group 1: Pulau Jawa (6 Provinsi Penuh, 119 Kota/Kab) -->
        <div class="mb-8">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">
                    Pulau Jawa (6 Provinsi Penuh &bull; 119 Kota/Kabupaten)
                </h3>
                <span class="hidden sm:inline text-xs font-semibold text-slate-600">Ujung Kulon hingga Banyuwangi</span>
            </div>

            <div class="reveal-group grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($javaHubs as $hub)
                    @php
                        $cityCount = count($allRegions[$hub['slug']]['cities'] ?? []);
                        $waText = rawurlencode("Halo Drainusantara, saya butuh teknisi saluran mampet untuk wilayah {$hub['name']}. Mohon info jadwal kedatangan.");
                    @endphp
                    <div class="bg-white rounded-lg p-5 sm:p-6 border border-slate-200 hover:border-sky-600 transition-colors flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-2.5">
                                <h4 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                                    <a href="{{ route('area.province', ['province' => $hub['slug']]) }}" class="hover:text-sky-700 transition-colors">
                                        {{ $hub['name'] }}
                                    </a>
                                </h4>
                                <span class="px-2.5 py-1 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-xs font-bold shrink-0">
                                    {{ $cityCount }} Kota/Kab
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                                {{ $hub['desc'] }}
                            </p>

                            <div class="pt-3.5 border-t border-slate-100 space-y-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">
                                    Koridor Unggulan:
                                </span>
                                @foreach($hub['highlights'] as $city)
                                    <a href="{{ route('area.city', ['city' => $city['slug']]) }}"
                                       class="group flex items-center justify-between gap-2 px-3 py-2 rounded-md bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 transition-colors">
                                        <span class="min-w-0">
                                            <span class="block text-xs font-bold text-slate-900 group-hover:text-sky-800 truncate">{{ $city['label'] }}</span>
                                            <span class="block text-[11px] text-slate-600 truncate">{{ $city['sub'] }}</span>
                                        </span>
                                        <span class="text-xs text-slate-500 group-hover:text-sky-700 shrink-0" aria-hidden="true">&rarr;</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <a href="{{ route('area.province', ['province' => $hub['slug']]) }}"
                               class="min-h-11 inline-flex items-center text-xs font-bold text-sky-800 hover:text-sky-900 hover:underline focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600 rounded-xs">
                                Lihat {{ $cityCount }} Kota/Kab &rarr;
                            </a>
                            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $waText }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="min-h-11 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-emerald-600">
                                <span>Panggil Teknisi</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Group 2: Sumatera & Bali (3 Provinsi, 43 Kota/Kab) -->
        <div class="mb-8">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">
                    Sumatera &amp; Bali (3 Provinsi &bull; 43 Kota/Kabupaten)
                </h3>
                <span class="hidden sm:inline text-xs font-semibold text-slate-600">Medan (Sumut), Lampung &amp; Hospitality Bali</span>
            </div>

            <div class="reveal-group grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($outsideJavaHubs as $hub)
                    @php
                        $cityCount = count($allRegions[$hub['slug']]['cities'] ?? []);
                        $waText = rawurlencode("Halo Drainusantara, saya butuh teknisi saluran mampet untuk wilayah {$hub['name']}. Mohon info jadwal kedatangan.");
                    @endphp
                    <div class="bg-white rounded-lg p-5 sm:p-6 border border-slate-200 hover:border-sky-600 transition-colors flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-3 mb-2.5">
                                <h4 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                                    <a href="{{ route('area.province', ['province' => $hub['slug']]) }}" class="hover:text-sky-700 transition-colors">
                                        {{ $hub['name'] }}
                                    </a>
                                </h4>
                                <span class="px-2.5 py-1 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-xs font-bold shrink-0">
                                    {{ $cityCount }} Kota/Kab
                                </span>
                            </div>

                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                                {{ $hub['desc'] }}
                            </p>

                            <div class="pt-3.5 border-t border-slate-100">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block mb-2">
                                    Koridor Unggulan:
                                </span>
                                <div class="grid grid-cols-1 {{ count($hub['highlights']) > 1 ? 'sm:grid-cols-3' : '' }} gap-2">
                                    @foreach($hub['highlights'] as $city)
                                        <a href="{{ route('area.city', ['city' => $city['slug']]) }}"
                                           class="group flex items-center justify-between gap-2 px-3 py-2 rounded-md bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-sky-300 transition-colors">
                                            <span class="min-w-0">
                                                <span class="block text-xs font-bold text-slate-900 group-hover:text-sky-800 truncate">{{ $city['label'] }}</span>
                                                <span class="block text-[11px] text-slate-600 truncate">{{ $city['sub'] }}</span>
                                            </span>
                                            <span class="text-xs text-slate-500 group-hover:text-sky-700 shrink-0" aria-hidden="true">&rarr;</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <a href="{{ route('area.province', ['province' => $hub['slug']]) }}"
                               class="min-h-11 inline-flex items-center text-xs font-bold text-sky-800 hover:text-sky-900 hover:underline focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600 rounded-xs">
                                Lihat {{ $hub['name'] }} ({{ $cityCount }} Wilayah) &rarr;
                            </a>
                            <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $waText }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="min-h-11 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-emerald-600">
                                <span>Panggil Teknisi</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kota Jangkar Utama Quick-Access Bar -->
        <div class="bg-white border border-slate-200 rounded-lg p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">
                        Kota Jangkar Utama
                    </h3>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Akses cepat halaman layanan kota dengan jadwal armada tertinggi.
                    </p>
                </div>
                <a href="{{ route('area.index') }}"
                   class="text-xs font-bold text-sky-800 hover:text-sky-900 hover:underline shrink-0">
                    Buka Semua {{ $totalCities }} Wilayah &rarr;
                </a>
            </div>

            <div class="flex flex-wrap gap-2">
                @foreach($anchorCities as $anchor)
                    <a href="{{ route('area.city', ['city' => $anchor['slug']]) }}"
                       class="min-h-11 inline-flex items-center px-3 py-2 rounded-md bg-slate-50 hover:bg-sky-50 text-slate-800 hover:text-sky-800 border border-slate-200 hover:border-sky-300 text-xs font-semibold transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                        {{ $anchor['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

    </div>
</section>
