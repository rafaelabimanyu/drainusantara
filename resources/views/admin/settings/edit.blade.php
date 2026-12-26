@extends('layouts.admin')

@section('page-title', 'Pengaturan Website')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
            Pengaturan Tampilan Harga &amp; CTA
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
            Kendalikan apakah nominal tarif (seperti <em>Mulai Rp 400.000</em> dan kolom rentang harga) ditampilkan ke pengunjung atau disembunyikan agar pelanggan langsung berkonsultasi via WhatsApp.
        </p>
    </div>

    <form method="POST"
          action="{{ route('admin.settings.update') }}"
          x-data="{
              showPricing: {{ old('show_public_pricing', $showPublicPricing ? '1' : '0') == '1' ? 'true' : 'false' }},
              ctaLabel: {{ json_encode(old('pricing_cta_label', $pricingCtaLabel)) }}
          }"
          class="bg-white rounded-lg border border-slate-200 divide-y divide-slate-200">
        @csrf
        @method('PUT')

        <div class="p-5 sm:p-6 space-y-5">
            <div class="flex items-start justify-between gap-4">
                <div class="space-y-1">
                    <label for="show_public_pricing" class="text-sm font-bold text-slate-900 block">
                        Tampilkan Nominal Harga Publik
                    </label>
                    <p class="text-xs text-slate-600 leading-relaxed max-w-xl">
                        Saat <strong>NONAKTIF (OFF)</strong>, seluruh angka Rupiah disembunyikan serentak di Beranda, katalog &amp; detail layanan, halaman area, modal estimasi, FAQ otomatis, JSON-LD Schema Google, serta endpoint AI (<code>llms.txt</code>, <code>llms-full.txt</code>, <code>ai-catalog.json</code>). Data harga di menu Layanan &amp; Area tetap tersimpan aman di database.
                    </p>
                </div>

                <div class="shrink-0 pt-0.5">
                    <input type="hidden" name="show_public_pricing" value="0">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox"
                               id="show_public_pricing"
                               name="show_public_pricing"
                               value="1"
                               x-model="showPricing"
                               class="sr-only peer">
                        <span class="relative w-11 h-6 bg-slate-300 peer-focus-visible:outline-hidden peer-focus-visible:ring-2 peer-focus-visible:ring-sky-600 rounded-full peer peer-checked:bg-sky-700 after:content-[''] after:absolute after:top-0.5 after:start-[2px] after:bg-white after:border after:border-slate-300 after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></span>
                        <span class="text-xs font-bold min-w-[68px]"
                              :class="showPricing ? 'text-sky-800' : 'text-emerald-800'"
                              x-text="showPricing ? 'ON (Harga)' : 'OFF (WA)'"></span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <label for="pricing_cta_label" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Label CTA Pengganti Harga (Saat Toggle OFF)
                </label>
                <input type="text"
                       name="pricing_cta_label"
                       id="pricing_cta_label"
                       maxlength="60"
                       x-model="ctaLabel"
                       placeholder="Tanya Estimasi via WA"
                       class="w-full max-w-md rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-sky-700 focus:ring-2 focus:ring-sky-700/20 outline-hidden">
                <p class="text-[11px] text-slate-500 mt-1.5">
                    Maksimal 60 karakter. Kosongkan untuk memakai default: <code>{{ \App\Models\SiteSetting::DEFAULT_PRICING_CTA_LABEL }}</code>.
                </p>
                @error('pricing_cta_label')
                    <p class="text-xs text-rose-700 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Live Preview Box -->
            <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 block">
                    Pratinjau Tampilan di Kartu Layanan
                </span>
                <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-3.5 rounded-md border border-slate-200">
                    <div>
                        <span class="text-[11px] text-slate-500 block">Estimasi Biaya:</span>
                        <strong class="text-sm font-extrabold text-slate-900"
                                x-text="showPricing ? 'Mulai Rp 400.000' : (ctaLabel.trim() || 'Tanya Estimasi via WA')"></strong>
                        <span class="text-[11px] font-semibold text-emerald-700 block">No Cure No Pay &bull; Garansi 30 Hari</span>
                    </div>
                    <span class="px-3 py-1.5 rounded-md bg-emerald-700 text-white text-xs font-bold"
                          x-text="showPricing ? 'Konsultasi WA' : (ctaLabel.trim() || 'Tanya Estimasi via WA')"></span>
                </div>
            </div>
        </div>

        <div class="px-5 py-4 sm:px-6 bg-slate-50 flex flex-wrap items-center justify-between gap-3 rounded-b-lg">
            <p class="text-xs text-slate-600">
                Menyimpan pengaturan akan otomatis menyegarkan cache publik &amp; endpoint AI.
            </p>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-sky-700 hover:bg-sky-800 text-white text-xs sm:text-sm font-bold transition-colors cursor-pointer">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
