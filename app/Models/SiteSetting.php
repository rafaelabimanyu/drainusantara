<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\CacheService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    public const KEY_SHOW_PUBLIC_PRICING = 'show_public_pricing';
    public const KEY_PRICING_CTA_LABEL = 'pricing_cta_label';
    public const DEFAULT_PRICING_CTA_LABEL = 'Tanya Estimasi via WA';
    public const CACHE_KEY = 'site_settings.all';

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Load all key-value settings from cache safely.
     *
     * @return array<string, ?string>
     */
    public static function allCached(): array
    {
        try {
            $cached = Cache::get(self::CACHE_KEY);
            if (is_array($cached)) {
                return $cached;
            }
        } catch (\Throwable) {
            // Fall through to DB lookup without poisoning cache
        }

        try {
            if (! Schema::hasTable('site_settings')) {
                return [];
            }

            $rows = self::query()
                ->pluck('value', 'key')
                ->map(static fn ($v) => $v === null ? null : (string) $v)
                ->all();
        } catch (\Throwable) {
            return [];
        }

        try {
            Cache::forever(self::CACHE_KEY, $rows);
        } catch (\Throwable) {
            // Non-fatal if cache store is transiently unavailable
        }

        return $rows;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function set(string $key, mixed $value): void
    {
        self::setMany([$key => $value]);
    }

    /**
     * Persist multiple settings and flush public caches once.
     *
     * @param array<string, mixed> $values
     */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            $stored = is_bool($value) ? ($value ? '1' : '0') : ($value === null ? null : (string) $value);
            self::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $stored]
            );
        }

        Cache::forget(self::CACHE_KEY);
        CacheService::clearPublicCache();
    }

    /**
     * Whether numeric pricing (e.g. "Mulai Rp 400.000", rate table Rp column, Offer.price)
     * is visible on public pages, JSON-LD schemas, and AI endpoints.
     * Defaults to false (CTA WhatsApp mode) when not explicitly configured.
     */
    public static function showPublicPricing(): bool
    {
        $raw = self::get(self::KEY_SHOW_PUBLIC_PRICING, '0');

        if (is_bool($raw)) {
            return $raw;
        }

        return in_array(strtolower(trim((string) $raw)), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * CTA replacement label shown when public pricing is hidden.
     */
    public static function pricingCtaLabel(): string
    {
        $raw = trim((string) self::get(self::KEY_PRICING_CTA_LABEL, ''));

        return $raw !== '' ? $raw : self::DEFAULT_PRICING_CTA_LABEL;
    }

    /**
     * Schema.org LocalBusiness/Plumber priceRange aligned with public visibility.
     */
    public static function schemaPriceRange(?int $price = null): string
    {
        if (! self::showPublicPricing()) {
            return '$$';
        }

        return 'Mulai Rp ' . number_format((float) ($price ?: 400000), 0, ',', '.');
    }

    /**
     * Schema.org Service Offer block aligned with visible page pricing (avoids Google structured data mismatch).
     *
     * @return array<string, mixed>
     */
    public static function schemaOffer(?int $price = null): array
    {
        if (! self::showPublicPricing()) {
            return [
                '@type' => 'Offer',
                'description' => 'Estimasi biaya disepakati transparan via WhatsApp sebelum pengerjaan (No Cure No Pay & Garansi 30 Hari).',
            ];
        }

        $resolved = (string) ($price ?: 400000);

        return [
            '@type' => 'Offer',
            'price' => $resolved,
            'priceCurrency' => 'IDR',
            'priceSpecification' => [
                '@type' => 'PriceSpecification',
                'price' => $resolved,
                'priceCurrency' => 'IDR',
            ],
        ];
    }
}
