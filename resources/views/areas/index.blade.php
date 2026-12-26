@extends('layouts.app')

@push('head')
    <meta name="geo.region" content="ID">
    <meta name="geo.placename" content="Pulau Jawa, Sumatera Utara, Lampung, Bali, Indonesia">
    <meta name="geo.position" content="-6.2250;106.9004">
    <meta name="ICBM" content="-6.2250, 106.9004">
@endpush

@section('content')
@php
    $whatsappNumber = config('app.whatsapp_number') ?: '6285609009009';
    $generalWaUrl = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode('Halo Admin Drainusantara, saya ingin cek ketersediaan teknisi saluran mampet untuk wilayah saya.');
    $heroBgImage = \App\Services\AreaImageResolver::resolveUrl(null, 'dki-jakarta');

    $totalProvinces = count($provinces);
    $totalCities = 0;
    $searchIndex = [];

    foreach ($provinces as $provSlug => $province) {
        $totalCities += count($province['cities']);
        foreach ($province['cities'] as $citySlug => $city) {
            $searchIndex[] = [
                'prov' => $provSlug,
                'city' => $citySlug,
                'q' => mb_strtolower($city['name'] . ' ' . $citySlug . ' ' . $province['name'] . ' ' . implode(' ', $city['districts'])),
            ];
        }
    }
@endphp

<section class="relative bg-slate-50 border-b border-slate-200 pt-8 pb-12 lg:pt-12 lg:pb-16 overflow-hidden">
    @if(!empty($heroBgImage))
        <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
            <img src="{{ $heroBgImage }}"
                 alt="Jasa Saluran Pipa Mampet Seluruh Pulau Jawa, Lampung dan Bali - Armada Drainusantara"
                 width="1920"
                 height="1080"
                 loading="eager"
                 decoding="async"
                 class="w-full h-full object-cover object-center opacity-50 md:opacity-65 scale-105">
            <div class="absolute inset-0 bg-linear-to-r from-slate-50/90 via-slate-50/85 to-slate-50/65"></div>
            <div class="absolute inset-0 bg-linear-to-t from-slate-50 via-transparent to-slate-50/50"></div>
        </div>
    @endif
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-xs text-slate-600 mb-5 flex-wrap font-medium" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-sky-700 transition-colors inline-flex items-center gap-1.5 min-h-8">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Beranda</span>
            </a>
            <span class="text-slate-400" aria-hidden="true">/</span>
            <span class="text-sky-800 font-bold" aria-current="page">Direktori Wilayah Layanan</span>
        </nav>

        <div class="max-w-3xl space-y-4">
            <p class="text-xs font-bold uppercase tracking-wider text-sky-800">
                {{ $totalProvinces }} Provinsi &bull; {{ $totalCities }} Kota/Kabupaten (Seluruh Pulau Jawa, Sumatera Utara, Lampung &amp; Bali)
            </p>

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Pusat Jangkauan Layanan Drainusantara
            </h1>

            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                Cari kota, kabupaten, atau kecamatan Anda untuk melihat posko armada terdekat, cakupan pelancaran saluran pipa tanpa bongkar keramik, dan pemesanan cepat via WhatsApp.
            </p>
        </div>
    </div>
</section>

<section class="py-10 lg:py-16 bg-white border-b border-slate-200"
         x-data="{
             search: '',
             activeProvince: 'all',
             tabPill: { x: 0, y: 0, w: 0, h: 0, ready: false },
             items: @js($searchIndex),
             init() {
                 this.$watch('activeProvince', () => {
                     this.$nextTick(() => this.updateTabPill());
                 });
                 window.addEventListener('resize', () => this.updateTabPill(), { passive: true });
                 this.$nextTick(() => this.updateTabPill());
             },
             updateTabPill() {
                 const rail = this.$refs.provTabRail;
                 if (!rail) return;
                 const activeBtn = Array.from(rail.querySelectorAll('[data-prov-tab]')).find(b => b.dataset.provTab === this.activeProvince);
                 if (!activeBtn) return;
                 this.tabPill = {
                     x: activeBtn.offsetLeft,
                     y: activeBtn.offsetTop,
                     w: activeBtn.offsetWidth,
                     h: activeBtn.offsetHeight,
                     ready: true,
                 };
             },
             get normalizedQuery() {
                 return this.search.trim().toLowerCase();
             },
             matchesCity(provSlug, citySlug) {
                 if (this.activeProvince !== 'all' && this.activeProvince !== provSlug) {
                     return false;
                 }
                 if (!this.normalizedQuery) {
                     return true;
                 }
                 const item = this.items.find(i => i.prov === provSlug && i.city === citySlug);
                 return item ? item.q.includes(this.normalizedQuery) : false;
             },
             provinceVisibleCount(provSlug) {
                 if (this.activeProvince !== 'all' && this.activeProvince !== provSlug) {
                     return 0;
                 }
                 const q = this.normalizedQuery;
                 return this.items.filter(i => i.prov === provSlug && (!q || i.q.includes(q))).length;
             },
             get visibleCityCount() {
                 const q = this.normalizedQuery;
                 return this.items.filter(i => (this.activeProvince === 'all' || i.prov === this.activeProvince) && (!q || i.q.includes(q))).length;
             },
             resetFilters() {
                 this.search = '';
                 this.activeProvince = 'all';
             }
         }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <svg class="hidden" aria-hidden="true">
            <symbol id="icon-wa-dir" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </symbol>
        </svg>

        <!-- Live Search & Province Tab Filter Bar -->
        <div class="bg-slate-50 rounded-lg border border-slate-200 p-4 sm:p-5 mb-8 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                <div class="relative flex-1">
                    <label for="area-directory-search" class="sr-only">Cari kota, kabupaten, atau kecamatan</label>
                    <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input id="area-directory-search"
                           type="search"
                           x-model.debounce.120ms="search"
                           placeholder="Ketik nama kota, kabupaten, atau kecamatan (mis. Surabaya, Sleman, Bintaro, Karawang)..."
                           class="w-full min-h-12 pl-10 pr-10 py-2.5 rounded-lg bg-white border border-slate-300 text-sm text-slate-900 placeholder:text-slate-500 focus:border-sky-600 focus:outline-hidden focus:ring-2 focus:ring-sky-600/30">
                    <button type="button"
                            x-cloak
                            x-show="search.length > 0"
                            @click="search = ''"
                            aria-label="Hapus kata pencarian"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-md text-slate-500 hover:text-slate-800 hover:bg-slate-100 flex items-center justify-center cursor-pointer focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="flex items-center justify-between lg:justify-end gap-3 shrink-0 text-xs sm:text-sm text-slate-700 font-semibold">
                    <span aria-live="polite">
                        Menampilkan <strong class="text-slate-900" x-text="visibleCityCount">{{ $totalCities }}</strong> dari {{ $totalCities }} wilayah
                    </span>
                    <button type="button"
                            x-cloak
                            x-show="search.length > 0 || activeProvince !== 'all'"
                            @click="resetFilters()"
                            class="min-h-11 px-3 py-1.5 rounded-md bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-100 hover:text-slate-900 cursor-pointer focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Province Filter Tabs with Sliding Active Indicator -->
            <div x-ref="provTabRail" role="tablist" aria-label="Filter berdasarkan provinsi" class="relative flex flex-wrap gap-2">
                <span x-show="tabPill.ready"
                      aria-hidden="true"
                      class="tab-sliding-pill pointer-events-none absolute top-0 left-0 rounded-lg bg-sky-700 shadow-2xs"
                      :style="'transform: translate3d(' + tabPill.x + 'px, ' + tabPill.y + 'px, 0); width: ' + tabPill.w + 'px; height: ' + tabPill.h + 'px;'"></span>
                <button type="button"
                        role="tab"
                        data-prov-tab="all"
                        :aria-selected="activeProvince === 'all' ? 'true' : 'false'"
                        @click="activeProvince = 'all'"
                        :class="activeProvince === 'all' ? 'text-white border-sky-700' : 'bg-white text-slate-700 border-slate-300 hover:bg-sky-50 hover:text-sky-800 hover:border-sky-300'"
                        class="relative z-10 min-h-11 px-3.5 py-2 rounded-lg border text-xs font-bold transition-colors cursor-pointer inline-flex items-center gap-1.5 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                    <span>Semua Provinsi</span>
                    <span :class="activeProvince === 'all' ? 'bg-sky-800 text-white' : 'bg-slate-100 text-slate-700'"
                          class="px-1.5 py-0.5 rounded text-[11px] font-bold">{{ $totalCities }}</span>
                </button>

                @foreach($provinces as $provSlug => $province)
                    <button type="button"
                            role="tab"
                            data-prov-tab="{{ $provSlug }}"
                            :aria-selected="activeProvince === '{{ $provSlug }}' ? 'true' : 'false'"
                            @click="activeProvince = '{{ $provSlug }}'"
                            :class="activeProvince === '{{ $provSlug }}' ? 'text-white border-sky-700' : 'bg-white text-slate-700 border-slate-300 hover:bg-sky-50 hover:text-sky-800 hover:border-sky-300'"
                            class="relative z-10 min-h-11 px-3.5 py-2 rounded-lg border text-xs font-bold transition-colors cursor-pointer inline-flex items-center gap-1.5 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                        <span>{{ $province['name'] }}</span>
                        <span :class="activeProvince === '{{ $provSlug }}' ? 'bg-sky-800 text-white' : 'bg-slate-100 text-slate-700'"
                              class="px-1.5 py-0.5 rounded text-[11px] font-bold">{{ count($province['cities']) }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Empty Search State (R-27) -->
        <div x-cloak x-show="visibleCityCount === 0" class="rounded-lg border border-slate-200 bg-slate-50 p-8 sm:p-10 text-center space-y-4">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">
                Wilayah "<span x-text="search"></span>" belum ditemukan di filter aktif
            </h2>
            <p class="text-sm text-slate-600 max-w-xl mx-auto leading-relaxed">
                Coba gunakan nama kota atau kabupaten utama terdekat, reset filter provinsi, atau langsung hubungi admin WhatsApp untuk konfirmasi jadwal armada ke lokasi Anda.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-1">
                <button type="button"
                        @click="resetFilters()"
                        class="min-h-11 px-5 py-2.5 rounded-lg bg-white border border-slate-300 text-slate-800 hover:bg-slate-100 font-bold text-xs sm:text-sm cursor-pointer focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                    Tampilkan Semua {{ $totalCities }} Wilayah
                </button>
                <a href="{{ $generalWaUrl }}" target="_blank" rel="noopener noreferrer"
                   class="min-h-11 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-emerald-600">
                    <span>Cek Lokasi via WhatsApp</span>
                </a>
            </div>
        </div>

        <!-- Province Groups -->
        <div class="space-y-10" x-show="visibleCityCount > 0">
            @foreach($provinces as $provSlug => $province)
                @php
                    $provImg = \App\Services\RegionService::resolveAreaImage($provSlug);
                @endphp
                <div id="prov-{{ $provSlug }}"
                     x-show="provinceVisibleCount('{{ $provSlug }}') > 0"
                     class="bg-slate-50 rounded-lg p-5 sm:p-7 border border-slate-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200">
                        <div class="flex items-start gap-4">
                            <div class="hidden sm:block w-16 h-16 rounded-lg overflow-hidden shrink-0 border border-slate-200 bg-slate-900">
                                <img src="{{ $provImg }}"
                                     alt="Jasa Saluran Pipa Mampet {{ $province['name'] }} - Armada Drainusantara"
                                     width="64"
                                     height="64"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-full h-full object-cover">
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-1 text-xs">
                                    <span class="font-bold uppercase tracking-wider text-sky-800">PROVINSI</span>
                                    <span class="text-slate-400" aria-hidden="true">&bull;</span>
                                    <span class="text-slate-600 font-semibold">
                                        <span x-text="provinceVisibleCount('{{ $provSlug }}')">{{ count($province['cities']) }}</span>
                                        dari {{ count($province['cities']) }} Kota/Kabupaten
                                    </span>
                                </div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                    {{ $province['name'] }}
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl leading-relaxed">
                                    {{ $province['description'] }}
                                </p>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <a href="{{ route('area.province', ['province' => $provSlug]) }}"
                               class="min-h-11 inline-flex items-center gap-2 text-xs font-bold text-sky-800 hover:text-white bg-white hover:bg-sky-700 border border-slate-300 hover:border-sky-700 px-4 py-2.5 rounded-lg transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                                <span>Halaman {{ $province['name'] }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Cities Grid in this Province -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-5">
                        @foreach($province['cities'] as $citySlug => $city)
                            <div x-show="matchesCity('{{ $provSlug }}', '{{ $citySlug }}')"
                                 class="bg-white rounded-lg border border-slate-200 hover:border-sky-600 p-4 sm:p-5 transition-colors flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-2">
                                        <div>
                                            <span class="text-[11px] font-bold uppercase tracking-wide text-sky-800 block">
                                                {{ $city['type'] }}
                                            </span>
                                            <h3 class="text-base font-extrabold text-slate-900 tracking-tight mt-0.5">
                                                <a href="{{ route('area.city', ['city' => $citySlug]) }}" class="hover:text-sky-700 transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600 rounded-xs">
                                                    {{ $city['name'] }}
                                                </a>
                                            </h3>
                                        </div>
                                        <span class="text-[11px] font-semibold text-slate-600 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded-md shrink-0">
                                            {{ count($city['districts']) }} Area
                                        </span>
                                    </div>

                                    <p class="text-xs text-slate-600 leading-relaxed mb-3">
                                        {{ $city['posko_address'] }}
                                    </p>

                                    <div class="pt-3 border-t border-slate-100">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach(array_slice($city['districts'], 0, 5) as $district)
                                                @php
                                                    $distSlug = \Illuminate\Support\Str::slug($district);
                                                    $isDistIndexable = empty(($nonPriorityDistrictKeys ?? [])[$citySlug . '|' . $distSlug])
                                                        && \App\Services\RegionService::isIndexableDistrict($citySlug, $distSlug);
                                                @endphp
                                                @if($isDistIndexable)
                                                    <a href="{{ route('area.detail', ['city' => $citySlug, 'district' => $distSlug]) }}"
                                                       class="px-2 py-1 rounded-md bg-slate-50 hover:bg-sky-50 hover:text-sky-800 text-slate-700 border border-slate-200 hover:border-sky-300 transition-colors text-xs font-medium">
                                                        {{ $district }}
                                                    </a>
                                                @else
                                                    <span class="px-2 py-1 rounded-md bg-slate-100 text-slate-600 border border-slate-200 text-xs">
                                                        {{ $district }}
                                                    </span>
                                                @endif
                                            @endforeach
                                            @if(count($city['districts']) > 5)
                                                <a href="{{ route('area.city', ['city' => $citySlug]) }}"
                                                   class="px-2 py-1 rounded-md bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition-colors">
                                                    +{{ count($city['districts']) - 5 }} lainnya
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <a href="{{ route('area.city', ['city' => $citySlug]) }}"
                                       class="min-h-11 inline-flex items-center gap-1 text-xs font-bold text-sky-800 hover:text-sky-900 hover:underline focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600 rounded-xs">
                                        <span>Lihat Area</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>

                                    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Halo Drainusantara, saya butuh penanganan pipa mampet di area ' . $city['name'] . '. Mohon info kedatangan teknisi.') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="min-h-11 inline-flex items-center gap-1.5 text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 px-3.5 py-2 rounded-lg transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-emerald-600">
                                        <svg class="w-3.5 h-3.5 fill-current shrink-0" aria-hidden="true"><use href="#icon-wa-dir"/></svg>
                                        <span>Panggil WA</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-14 lg:py-20 bg-slate-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-xs font-bold uppercase tracking-wider text-sky-400 mb-2">
            KONSULTASI AREA
        </p>
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight">
            Butuh Pengecekan Armada ke Alamat Spesifik Anda?
        </h2>
        <p class="text-slate-300 text-sm sm:text-base mt-3 max-w-xl mx-auto leading-relaxed">
            Hubungi customer service Drainusantara untuk mengecek ketersediaan rute dan penjadwalan armada teknisi terdekat langsung ke lokasi Anda.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ $generalWaUrl }}" target="_blank" rel="noopener noreferrer"
               class="min-h-12 inline-flex items-center justify-center gap-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm px-6 py-3.5 rounded-lg transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-emerald-500">
                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                <span>Konsultasi Wilayah via WhatsApp</span>
            </a>
            <a href="{{ url('/') }}"
               class="min-h-12 inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 text-slate-100 font-bold text-sm px-6 py-3.5 rounded-lg border border-slate-700 transition-colors focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-500">
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</section>
@endsection
