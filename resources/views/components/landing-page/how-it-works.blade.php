<section id="cara-kerja" class="py-16 lg:py-20 bg-white border-b border-slate-200" x-data="mobileCarousel(3, 4000)">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-10 md:mb-14 reveal-soft">
            <span class="text-xs font-bold uppercase tracking-wider text-sky-700 block mb-2">
                Alur Penanganan
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                3 Langkah Cepat Saluran Kembali Plong
            </h2>
            <p class="text-slate-600 text-sm sm:text-base mt-3 leading-relaxed">
                Tanpa ribet, tanpa bongkar keramik, dan tanpa biaya tersembunyi. Solusi saluran air lancar dalam genggaman Anda.
            </p>
            <div class="flex md:hidden items-center justify-center gap-1.5 text-xs text-sky-700 font-medium mt-3" aria-hidden="true">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
                <span>Geser langkah kerja</span>
            </div>
        </div>

        <!-- Desktop Horizontal Water-Flow Pipeline Connector -->
        <div class="hidden md:block max-w-4xl mx-auto mb-8"
             x-data="{
                flow: 0.33,
                rafId: null,
                reducedMotion: false,
                init() {
                    this.reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    if (this.reducedMotion) {
                        this.flow = 1;
                        return;
                    }
                    this.update();
                },
                schedule() {
                    if (this.reducedMotion || this.rafId) return;
                    this.rafId = window.requestAnimationFrame(() => {
                        this.rafId = null;
                        this.update();
                    });
                },
                update() {
                    const rect = this.$el.getBoundingClientRect();
                    const vh = window.innerHeight || 800;
                    const pct = (vh * 0.85 - rect.top) / Math.max(1, vh * 0.55);
                    this.flow = Math.max(0.18, Math.min(1, pct));
                }
             }"
             @scroll.window.passive="schedule()"
             @resize.window.passive="schedule()">
            <div class="relative flex items-center justify-between px-12">
                <div class="absolute left-14 right-14 top-1/2 -translate-y-1/2 h-1 rounded-full pipeline-rail overflow-hidden" aria-hidden="true">
                    <div class="w-full h-full pipeline-fill-x" :style="'transform: scaleX(' + flow + ')'"></div>
                </div>
                <span class="relative z-10 inline-flex items-center justify-center w-8 h-8 rounded-md text-xs font-extrabold border-2 border-white transition-colors bg-sky-700 text-white">01</span>
                <span class="relative z-10 inline-flex items-center justify-center w-8 h-8 rounded-md text-xs font-extrabold border-2 border-white transition-colors"
                      :class="flow >= 0.5 ? 'bg-sky-700 text-white' : 'bg-slate-200 text-slate-600'">02</span>
                <span class="relative z-10 inline-flex items-center justify-center w-8 h-8 rounded-md text-xs font-extrabold border-2 border-white transition-colors"
                      :class="flow >= 0.9 ? 'bg-emerald-700 text-white' : 'bg-slate-200 text-slate-600'">03</span>
            </div>
        </div>

            <div x-ref="slider" tabindex="0" role="region" aria-label="Langkah penanganan - geser untuk melihat lainnya"
             @scroll.passive="onScroll()"
             @touchstart="pause()"
             @touchend="resume()"
             @touchcancel="resume()"
             class="reveal-group flex md:grid md:grid-cols-3 overflow-x-auto md:overflow-visible snap-x snap-mandatory no-scrollbar gap-4 md:gap-8 pb-4 pt-1 px-4 -mx-4 sm:mx-0 sm:px-0">
            
            <!-- Langkah 01 -->
            <div class="w-[84vw] sm:w-85 md:w-auto shrink-0 snap-center bg-slate-50 rounded-xl p-7 border border-slate-200/80 shadow-xs card-lift">
                <div>
                    <div class="mb-5">
                        <div class="w-11 h-11 rounded-lg bg-sky-700 text-white font-extrabold text-base flex items-center justify-center shadow-xs">
                            01
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-3 tracking-tight">
                        Hubungi Tim &amp; Ceritakan Masalah
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Kirim pesan singkat atau foto saluran mampet Anda via WhatsApp. Admin siaga kami merespon secepatnya untuk memberikan estimasi biaya awal yang transparan.
                    </p>
                </div>
            </div>

            <!-- Langkah 02 -->
            <div class="w-[84vw] sm:w-85 md:w-auto shrink-0 snap-center bg-slate-50 rounded-xl p-7 border border-slate-200/80 shadow-xs card-lift">
                <div>
                    <div class="mb-5">
                        <div class="w-11 h-11 rounded-lg bg-sky-700 text-white font-extrabold text-base flex items-center justify-center shadow-xs">
                            02
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-3 tracking-tight">
                        Teknisi Tiba &amp; Cek Lokasi (Tanpa Bongkar)
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Teknisi berseragam rapi tiba di lokasi dengan mesin spiral rotary dan kamera CCTV pipa. Pengecekan dilakukan aman tanpa merusak atau membongkar keramik lantai.
                    </p>
                </div>
            </div>

            <!-- Langkah 03 -->
            <div class="w-[84vw] sm:w-85 md:w-auto shrink-0 snap-center bg-slate-50 rounded-xl p-7 border border-slate-200/80 shadow-xs card-lift">
                <div>
                    <div class="mb-5">
                        <div class="w-11 h-11 rounded-lg bg-emerald-700 text-white font-extrabold text-base flex items-center justify-center shadow-xs">
                            03
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-slate-900 mb-3 tracking-tight">
                        Saluran Plong, Baru Bayar (Garansi 30 Hari)
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Aliran air diuji bersama hingga mengalir deras dan plong. Anda baru membayar setelah pekerjaan selesai sempurna, disertai terbitnya nota bukti garansi resmi selama 30 hari.
                    </p>
                </div>
            </div>

        </div>

        <!-- Mobile Slide Progress Bar & Counter -->
        <div class="mt-4 md:hidden space-y-2.5">
            <div class="max-w-xs mx-auto h-1 rounded-full pipeline-rail overflow-hidden" aria-hidden="true">
                <div class="w-full h-full pipeline-fill-x" :style="'transform: scaleX(' + ((active + 1) / 3) + ')'"></div>
            </div>
            <div class="flex items-center justify-center gap-3 text-xs text-slate-500 font-mono">
                <button type="button" @click="goTo(Math.max(0, active - 1))"
                        :disabled="active === 0"
                        :class="active === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 hover:text-slate-900 cursor-pointer'"
                        class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-md border border-slate-200 transition-colors"
                        aria-label="Langkah sebelumnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <span>Langkah <strong class="text-slate-900" x-text="active + 1">1</strong> dari 3</span>
                <button type="button" @click="goTo(Math.min(2, active + 1))"
                        :disabled="active === 2"
                        :class="active === 2 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 hover:text-slate-900 cursor-pointer'"
                        class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-md border border-slate-200 transition-colors"
                        aria-label="Langkah berikutnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

    </div>
</section>
