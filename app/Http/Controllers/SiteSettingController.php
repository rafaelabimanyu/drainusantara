<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'showPublicPricing' => SiteSetting::showPublicPricing(),
            'pricingCtaLabel' => SiteSetting::pricingCtaLabel(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'show_public_pricing' => ['nullable', 'boolean'],
            'pricing_cta_label' => ['nullable', 'string', 'max:60'],
        ]);

        $showPricing = (bool) ($validated['show_public_pricing'] ?? false);
        $ctaLabel = trim((string) ($validated['pricing_cta_label'] ?? ''));

        SiteSetting::setMany([
            SiteSetting::KEY_SHOW_PUBLIC_PRICING => $showPricing,
            SiteSetting::KEY_PRICING_CTA_LABEL => $ctaLabel !== '' ? $ctaLabel : SiteSetting::DEFAULT_PRICING_CTA_LABEL,
        ]);

        $statusLabel = $showPricing ? 'AKTIF (nominal harga tampil)' : 'NONAKTIF (mode CTA WhatsApp)';

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', "Pengaturan tampilan harga disimpan: {$statusLabel}. Cache publik, schema, dan endpoint AI telah disegarkan.");
    }
}
