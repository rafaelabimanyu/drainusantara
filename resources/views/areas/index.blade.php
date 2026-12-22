@extends('layouts.app')

@push('head')
    <meta name="geo.region" content="ID">
    <meta name="geo.placename" content="Jabodetabek, Semarang, Lampung, Indonesia">
    <meta name="geo.position" content="-6.2250;106.9004">
    <meta name="ICBM" content="-6.2250, 106.9004">
@endpush

@section('content')
@php
    $whatsappNumber = config('app.whatsapp_number') ?: '6285609009009';
    $generalWaUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode("Halo Admin Drainusantara, saya ingin cek ketersediaan teknisi saluran mampet untuk wilayah saya.");

    $heroBgImage = \App\Services\AreaImageResolver::resolveUrl(null, 'dki-jakarta');
@endphp

<section class="relative bg-slate-50 border-b border-slate-200 pt-8 pb-14 lg:pt-12 lg:pb-18 overflow-hidden">
    @if(!empty($heroBgImage))
        <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden" aria-hidden="true">
            <img src="{{ $heroBgImage }}" 
                 alt="Jasa Saluran Pipa Mampet Jabodetabek, Semarang, Lampung - Armada Drainusantara" 
                 loading="eager"
                 decoding="async"
                 class="w-full h-full object-cover object-center opacity-60 md:opacity-75 scale-105 transition-transform duration-700">
            <div class="absolute inset-0 bg-linear-to-r from-slate-50/40 via-slate-50/80 to-slate-50/45"></div>
                <div class="absolute inset-0 bg-linear-to-t from-slate-50/40 via-transparent to-slate-50/40"></div>
        </div>
    @endif
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6 flex-wrap font-medium" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="hover:text-sky-700 transition-colors flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Beranda</span>
            </a>
            <span class="text-slate-300">/</span>
            <span class="text-sky-700 font-bold">Direktori Wilayah Layanan</span>
        </nav>

        <div class="max-w-3xl space-y-4">
            <p class="text-xs font-bold uppercase tracking-wider text-sky-800">
                Jaringan Armada Siaga &bull; Jabodetabek, Jawa Barat, Jawa Tengah, Lampung, Bali
            </p>

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Pusat Jangkauan Layanan Drainusantara
            </h1>

            <p class="text-base text-slate-600 leading-relaxed">
                Pilih provinsi dan kota administrasi Anda di bawah untuk melihat posko siaga teknisi terdekat, daftar area yang dilayani, serta layanan respon cepat WhatsApp.
            </p>

            <div class="pt-2 flex flex-wrap gap-2">
                @foreach($provinces as $provSlug => $province)
                    <a href="#prov-{{ $provSlug }}" class="px-3.5 py-1.5 rounded-lg bg-white hover:bg-sky-50 text-slate-700 hover:text-sky-700 text-xs font-semibold border border-slate-200 hover:border-sky-300 shadow-2xs transition-all flex items-center gap-1.5 btn-press">
                        <span>{{ $province['name'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="py-14 lg:py-20 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        @foreach($provinces as $provSlug => $province)
            @php
                $provImg = \App\Services\RegionService::resolveAreaImage($provSlug);
            @endphp
            <div id="prov-{{ $provSlug }}" class="bg-slate-50 hover:bg-slate-50/80 rounded-xl p-6 sm:p-8 border border-slate-200 shadow-sm transition-all reveal-soft card-lift">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
                    <div class="flex items-start gap-4">
                        <div class="hidden sm:block w-20 h-20 rounded-lg overflow-hidden shrink-0 border border-slate-200 bg-slate-900 shadow-2xs">
                            <img src="{{ $provImg }}" 
                                 alt="Jasa Saluran Pipa Mampet {{ $province['name'] }} - Armada Drainusantara" 
                                 loading="lazy" 
                                 decoding="async" 
                                 class="w-full h-full object-cover">
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-2 text-xs">
                                <span class="font-bold uppercase tracking-wider text-sky-800">
                                    PROVINSI
                                </span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-500 font-medium">{{ count($province['cities']) }} Kota / Wilayah Siaga</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                {{ $province['name'] }}
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl leading-relaxed">
                                {{ $province['description'] }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <a href="{{ route('area.province', ['province' => $provSlug]) }}" 
                           class="inline-flex items-center gap-2 text-xs font-bold text-sky-700 hover:text-sky-800 bg-white hover:bg-sky-50 border border-slate-200 hover:border-sky-300 px-4 py-2.5 rounded-lg transition-all shadow-xs btn-press">
                            <span>Buka Halaman {{ $province['name'] }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Cities in this Province -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-6">
                    @foreach($province['cities'] as $citySlug => $city)
                        @php
                            $cityImg = \App\Services\RegionService::resolveAreaImage($provSlug, $citySlug);
                        @endphp
                        <div class="bg-white rounded-xl border border-slate-200 hover:border-sky-300 hover:shadow-md overflow-hidden transition-all flex flex-col justify-between group card-lift reveal-soft stagger-{{ ($loop->iteration % 3) + 1 }}">
                            <div class="relative h-40 bg-slate-900 overflow-hidden border-b border-slate-100">
                                <img src="{{ $cityImg }}" 
                                     alt="Jasa Saluran Pipa Mampet {{ $city['name'] }} - Armada Drainusantara" 
                                     loading="lazy" 
                                     decoding="async" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-linear-to-t from-slate-950/75 via-slate-950/20 to-transparent"></div>
                                <div class="absolute top-3 left-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-slate-900/80 backdrop-blur-xs text-sky-300 border border-white/10">
                                        {{ $city['type'] }}
                                    </span>
                                </div>
                                <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between text-white text-xs">
                                    <span class="font-extrabold text-sm text-white drop-shadow-xs">{{ $city['name'] }}</span>
                                    <span class="inline-flex items-center gap-1 bg-emerald-600/90 text-white font-bold text-[10px] px-2 py-0.5 rounded shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-300 animate-pulse"></span>
                                        Respon Cepat
                                    </span>
                                </div>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-2 text-xs">
                                        <span class="text-[11px] text-slate-500 font-semibold flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                            Posko Armada Siaga
                                        </span>
                                        <span class="text-[11px] text-sky-800 font-bold">
                                            {{ \App\Models\SiteSetting::showPublicPricing() ? 'Mulai Rp 400rb' : 'No Cure No Pay' }}
                                        </span>
                                    </div>

                                    <div class="mt-3 pt-3 border-t border-slate-100">
                                        <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider block mb-2">
                                            {{ count($city['districts']) }} AREA LAYANAN:
                                        </span>
                                        <div class="flex flex-wrap gap-1.5 text-xs text-slate-600">
                                            @foreach(array_slice($city['districts'], 0, 5) as $district)
                                                @php
                                                    $distSlug = \Illuminate\Support\Str::slug($district);
                                                    $isDistIndexable = empty(($nonPriorityDistrictKeys ?? [])[$citySlug . '|' . $distSlug])
                                                        && \App\Services\RegionService::isIndexableDistrict($citySlug, $distSlug);
                                                @endphp
                                                @if($isDistIndexable)
                                                    <a href="{{ route('area.detail', ['city' => $citySlug, 'district' => $distSlug]) }}" 
                                                       class="px-2 py-0.5 rounded-md bg-slate-50 hover:bg-sky-50 hover:text-sky-700 border border-slate-200 transition-colors text-[11px]">
                                                        {{ $district }}
                                                    </a>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 border border-slate-200 text-[11px]">
                                                        {{ $district }}
                                                    </span>
                                                @endif
                                            @endforeach
                                            @if(count($city['districts']) > 5)
                                                <a href="{{ route('area.city', ['city' => $citySlug]) }}" class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 text-[11px] font-semibold hover:bg-slate-200 transition-colors">
                                                    +{{ count($city['districts']) - 5 }} lainnya
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <a href="{{ route('area.city', ['city' => $citySlug]) }}" 
                                       class="text-xs font-bold text-sky-700 hover:text-sky-800 inline-flex items-center gap-1">
                                        <span>Lihat Area</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>

                                    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Halo Drainusantara, saya butuh penanganan pipa mampet di area ' . $city['name'] . '. Mohon info kedatangan teknisi.') }}"
                                       target="_blank" 
                                       rel="noopener noreferrer" 
                                       class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-emerald-700 hover:bg-emerald-800 px-3 py-1.5 rounded-lg shadow-2xs transition-colors btn-press">
                                        <svg class="w-3.5 h-3.5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        <span>Panggil WA</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="py-14 lg:py-20 bg-slate-900 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal-fade">
        <p class="text-xs font-bold uppercase tracking-wider text-sky-400 mb-2">
            KONSULTASI AREA
        </p>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
            Wilayah Hunian Anda Belum Terdaftar?
        </h2>
        <p class="text-slate-400 text-sm sm:text-base mt-3 max-w-xl mx-auto leading-relaxed">
            Hubungi customer service Drainusantara untuk mengecek ketersediaan rute dan penjadwalan armada teknisi terdekat langsung ke lokasi Anda.
        </p>
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ $generalWaUrl }}" target="_blank" rel="noopener noreferrer" 
               class="min-h-12 inline-flex items-center justify-center gap-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-md transition-all btn-press">
                <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                <span>Konsultasi Wilayah via WhatsApp</span>
            </a>
            <a href="{{ url('/') }}" 
               class="min-h-12 inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-sm px-6 py-3.5 rounded-xl border border-slate-700 transition-colors btn-press">
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</section>
@endsection
