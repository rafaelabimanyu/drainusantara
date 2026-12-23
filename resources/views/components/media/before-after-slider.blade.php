@props([
    'beforeImage',
    'afterImage',
    'title',
    'drainType' => 'Saluran Pipa',
    'method' => 'Spiral Rotary Ridgid',
    'location' => 'lokasi kerja',
])

@php
    $safeTitleJs = \Illuminate\Support\Js::from($title);
    $beforeCaptionJs = \Illuminate\Support\Js::from('Kondisi Awal (Tersumbat) - ' . $title);
    $afterCaptionJs = \Illuminate\Support\Js::from('Hasil Akhir (Lancar) - ' . $title);
    $beforeUrlJs = \Illuminate\Support\Js::from($beforeImage);
    $afterUrlJs = \Illuminate\Support\Js::from($afterImage);
@endphp

<div x-data="{
        viewMode: 'slider',
        position: 50,
        dragging: false,
        updateFromClientX(clientX) {
            const stage = this.$refs.stage;
            if (!stage) return;
            const rect = stage.getBoundingClientRect();
            if (rect.width <= 0) return;
            const pct = ((clientX - rect.left) / rect.width) * 100;
            this.position = Math.max(2, Math.min(98, Math.round(pct * 10) / 10));
        },
        onPointerDown(event) {
            if (event.button !== undefined && event.button !== 0 && event.pointerType === 'mouse') return;
            this.dragging = true;
            if (event.currentTarget && event.currentTarget.setPointerCapture) {
                try { event.currentTarget.setPointerCapture(event.pointerId); } catch (e) {}
            }
            this.updateFromClientX(event.clientX);
        },
        onPointerMove(event) {
            if (!this.dragging) return;
            this.updateFromClientX(event.clientX);
        },
        onPointerUp(event) {
            if (!this.dragging) return;
            this.dragging = false;
            if (event.currentTarget && event.currentTarget.releasePointerCapture) {
                try { event.currentTarget.releasePointerCapture(event.pointerId); } catch (e) {}
            }
        }
    }"
    class="space-y-4">

    <!-- Mode Switcher & Guidance Toolbar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-xs sm:text-sm text-slate-600 font-medium">
            <span x-show="viewMode === 'slider'">Geser pembatas kiri atau kanan untuk membandingkan kondisi awal dan hasil akhir.</span>
            <span x-show="viewMode === 'side-by-side'" x-cloak>Tampilan berdampingan kondisi awal tersumbat vs hasil akhir lancar.</span>
        </p>

        <div class="inline-flex items-center p-1 rounded-lg bg-slate-100 border border-slate-200 self-start sm:self-auto"
             role="group"
             aria-label="Mode tampilan perbandingan foto">
            <button type="button"
                    @click="viewMode = 'slider'"
                    :aria-pressed="viewMode === 'slider'"
                    :class="viewMode === 'slider' ? 'bg-slate-900 text-white shadow-2xs' : 'text-slate-700 hover:text-slate-900'"
                    class="min-h-[38px] px-3.5 py-1.5 rounded-md text-xs font-bold transition-colors cursor-pointer focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                Slider Interaktif
            </button>
            <button type="button"
                    @click="viewMode = 'side-by-side'"
                    :aria-pressed="viewMode === 'side-by-side'"
                    :class="viewMode === 'side-by-side' ? 'bg-slate-900 text-white shadow-2xs' : 'text-slate-700 hover:text-slate-900'"
                    class="min-h-[38px] px-3.5 py-1.5 rounded-md text-xs font-bold transition-colors cursor-pointer focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-sky-600">
                Berdampingan
            </button>
        </div>
    </div>

    <!-- MODE 1: INTERACTIVE BEFORE/AFTER SLIDER -->
    <div x-show="viewMode === 'slider'" class="max-w-5xl mx-auto">
        <div class="rounded-lg border border-slate-200 overflow-hidden bg-slate-900 shadow-2xs">
            <div x-ref="stage"
                 role="slider"
                 tabindex="0"
                 aria-label="Perbandingan foto sebelum dan sesudah pengerjaan"
                 aria-valuemin="0"
                 aria-valuemax="100"
                 :aria-valuenow="Math.round(position)"
                 :aria-valuetext="Math.round(position) + '% kondisi awal ditampilkan'"
                 :data-dragging="dragging ? 'true' : 'false'"
                 @pointerdown="onPointerDown($event)"
                 @pointermove="onPointerMove($event)"
                 @pointerup="onPointerUp($event)"
                 @pointercancel="onPointerUp($event)"
                 @keydown.arrow-left.prevent="position = Math.max(0, Math.round(position) - 5)"
                 @keydown.arrow-right.prevent="position = Math.min(100, Math.round(position) + 5)"
                 @keydown.home.prevent="position = 0"
                 @keydown.end.prevent="position = 100"
                 class="ba-slider relative w-full aspect-[4/3] sm:aspect-[16/10] bg-slate-900 overflow-hidden cursor-ew-resize">

                <!-- Bottom Layer: After Image (Hasil Akhir) -->
                <img src="{{ $afterImage }}"
                     alt="Foto sesudah pengerjaan: saluran lancar tuntas di {{ $location }}"
                     width="1200"
                     height="750"
                     loading="eager"
                     decoding="async"
                     draggable="false"
                     class="absolute inset-0 w-full h-full object-cover pointer-events-none">

                <!-- Top Clipped Layer: Before Image (Kondisi Awal) -->
                <div class="absolute inset-0 pointer-events-none"
                     :style="'clip-path: inset(0 ' + (100 - position) + '% 0 0)'">
                    <img src="{{ $beforeImage }}"
                         alt="Foto sebelum pengerjaan: {{ $drainType }} tersumbat di {{ $location }}"
                         width="1200"
                         height="750"
                         loading="eager"
                         decoding="async"
                         draggable="false"
                         class="w-full h-full object-cover">
                </div>

                <!-- High-Contrast Corner Labels -->
                <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-rose-900/95 text-white px-2.5 py-1 rounded-sm border border-rose-700/60 pointer-events-none">
                    Sebelum (Tersumbat)
                </span>
                <span class="absolute top-3 right-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-emerald-900/95 text-white px-2.5 py-1 rounded-sm border border-emerald-700/60 pointer-events-none">
                    Sesudah (Lancar)
                </span>

                <!-- Vertical Split Line & 44px Tactile Handle -->
                <div class="absolute inset-y-0 z-20 w-0.5 bg-white pointer-events-none"
                     :style="'left: ' + position + '%'">
                    <div class="ba-handle-knob absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 rounded-full bg-slate-900 text-white border-2 border-white shadow-md flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 9l-3 3 3 3m8-6l3 3-3 3"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Metadata & Lightbox Actions Footer -->
            <div class="bg-white px-4 py-3 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-slate-700">
                    <span><strong class="text-slate-900">Titik:</strong> {{ $drainType }}</span>
                    <span class="text-slate-300 hidden sm:inline" aria-hidden="true">&bull;</span>
                    <span><strong class="text-slate-900">Metode:</strong> {{ $method }}</span>
                    <span class="text-slate-300 hidden sm:inline" aria-hidden="true">&bull;</span>
                    <span class="text-emerald-700 font-bold">Aliran Lancar 100%</span>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="button"
                            @click="if(window.__openLightbox){window.__openLightbox({{ $beforeUrlJs }}, {{ $beforeCaptionJs }});}"
                            class="min-h-[36px] inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-800 font-semibold text-xs transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                        </svg>
                        <span>Perbesar Sebelum</span>
                    </button>
                    <button type="button"
                            @click="if(window.__openLightbox){window.__openLightbox({{ $afterUrlJs }}, {{ $afterCaptionJs }});}"
                            class="min-h-[36px] inline-flex items-center gap-1 px-2.5 py-1 rounded-md border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-800 font-semibold text-xs transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                        </svg>
                        <span>Perbesar Sesudah</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODE 2: SIDE-BY-SIDE COMPARISON -->
    <div x-show="viewMode === 'side-by-side'" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="relative rounded-lg border border-slate-200 overflow-hidden bg-slate-900 shadow-2xs group cursor-zoom-in"
             @click="if(window.__openLightbox){window.__openLightbox({{ $beforeUrlJs }}, {{ $beforeCaptionJs }});}"
             title="Klik untuk memperbesar foto kondisi awal">
            <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-rose-900/95 text-white px-2.5 py-1 rounded-sm shadow-xs">
                Kondisi Awal (Tersumbat)
            </span>
            <img src="{{ $beforeImage }}"
                 alt="Foto sebelum pengerjaan: {{ $drainType }} tersumbat di {{ $location }}"
                 width="800"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="object-cover w-full aspect-[4/3] group-hover:scale-[1.02] transition-transform duration-300">
            <div class="absolute bottom-12 right-3 z-10 bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-semibold px-2.5 py-1 rounded-md border border-white/20 flex items-center gap-1 shadow-xs pointer-events-none">
                <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                <span>Perbesar</span>
            </div>
            <div class="bg-white px-3.5 py-2.5 border-t border-slate-200 text-xs text-slate-700 flex items-center justify-between">
                <span class="font-medium text-slate-800">Titik Masalah: {{ $drainType }}</span>
                <span class="text-rose-700 font-bold">Mampet Total</span>
            </div>
        </div>

        <div class="relative rounded-lg border border-slate-200 overflow-hidden bg-slate-900 shadow-2xs group cursor-zoom-in"
             @click="if(window.__openLightbox){window.__openLightbox({{ $afterUrlJs }}, {{ $afterCaptionJs }});}"
             title="Klik untuk memperbesar foto hasil akhir">
            <span class="absolute top-3 left-3 z-10 text-[11px] font-bold uppercase tracking-wider bg-emerald-900/95 text-white px-2.5 py-1 rounded-sm shadow-xs">
                Hasil Akhir (Lancar)
            </span>
            <img src="{{ $afterImage }}"
                 alt="Foto sesudah pengerjaan: saluran lancar tuntas di {{ $location }}"
                 width="800"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="object-cover w-full aspect-[4/3] group-hover:scale-[1.02] transition-transform duration-300">
            <div class="absolute bottom-12 right-3 z-10 bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-semibold px-2.5 py-1 rounded-md border border-white/20 flex items-center gap-1 shadow-xs pointer-events-none">
                <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                <span>Perbesar</span>
            </div>
            <div class="bg-white px-3.5 py-2.5 border-t border-slate-200 text-xs text-slate-700 flex items-center justify-between">
                <span class="font-medium text-slate-800">Metode: {{ $method }}</span>
                <span class="text-emerald-700 font-bold">Aliran Air Lancar 100%</span>
            </div>
        </div>
    </div>
</div>
