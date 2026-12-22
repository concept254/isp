<?php

namespace App\Support;

use App\Models\PageBanner;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Site
{
    public static function defaults(): array
    {
        return [
            'site_name' => 'ISP Technologies SA',
            'tagline' => 'Forward Thinking IT Asset Management',
            'phone' => '+27 83 507 9750',
            'whatsapp' => '27835079750',
            'email' => 'ted@isptech.co.za',
            'admin_email' => 'ted@isptech.co.za',
            'address' => '25 Hulbert Rd, New Centre, Selby, Johannesburg, 2001, South Africa',
            'hours' => 'Mon - Fri: 08:00 - 17:00',
            'facebook' => 'https://facebook.com/',
            'twitter' => 'https://x.com/',
            'instagram' => 'https://instagram.com/',
            'youtube' => 'https://youtube.com/',
            'linkedin' => 'https://linkedin.com/',
            'about_short' => 'ISP Technologies SA is a South African provider of IT asset management, secure data erasure, decommissioning and remarketing services, backed by a store of quality refurbished technology.',
            'currency' => 'R',
            'require_admin_approval' => '1',
        ];
    }

    public static function all(): array
    {
        return Cache::remember('site.settings', 600, function () {
            $stored = [];
            try {
                if (Schema::hasTable('settings')) {
                    $stored = Setting::pluck('value', 'key')->toArray();
                }
            } catch (\Throwable $e) {
            }

            return array_merge(self::defaults(), array_filter($stored, fn ($v) => $v !== null));
        });
    }

    public static function get(string $key, $default = null)
    {
        return self::all()[$key] ?? $default;
    }

    public static function forget(): void
    {
        Cache::forget('site.settings');
        Cache::forget('site.banners');
    }

    /**
     * Header banner for a page key. Always returns an object with image/title/intro/overlay,
     * falling back to generated artwork when nothing is configured.
     */
    public static function banner(?string $key): object
    {
        $all = Cache::remember('site.banners', 600, function () {
            try {
                if (Schema::hasTable('page_banners')) {
                    return PageBanner::all()->keyBy('key')->map(fn ($b) => $b->only(['image', 'title', 'intro', 'overlay', 'label', 'body']))->toArray();
                }
            } catch (\Throwable $e) {
            }

            return [];
        });
        $b = $all[$key] ?? [];

        return (object) [
            'image' => $b['image'] ?? null,
            'title' => $b['title'] ?? null,
            'intro' => $b['intro'] ?? null,
            'overlay' => (int) ($b['overlay'] ?? 80),
            'body' => $b['body'] ?? null,
        ];
    }

    public static function whatsapp(string $text = ''): string
    {
        $n = preg_replace('/\D/', '', self::get('whatsapp'));

        return 'https://wa.me/'.$n.($text ? '?text='.rawurlencode($text) : '');
    }

    public const SYMBOLS = ['ZAR' => 'R', 'MZN' => 'MT'];

    public static function money($amount, ?string $currency = null): string
    {
        $symbol = $currency ? (self::SYMBOLS[$currency] ?? $currency) : self::get('currency', 'R');

        return $symbol.' '.number_format((float) $amount, 2, '.', ' ');
    }

    /** Visitor's chosen display currency (null = show each product in its own currency). */
    public static function displayCurrency(): ?string
    {
        $c = session('cur');

        return in_array($c, ['ZAR', 'MZN'], true) ? $c : null;
    }

    /** Amount converted to the visitor's chosen currency (or unchanged). Returns [formatted, converted?]. */
    public static function shown($amount, ?string $from): array
    {
        $from = $from ?: 'ZAR';
        $to = self::displayCurrency();
        $rate = (float) self::get('mzn_per_zar', 3.5);
        if ($amount === null || ! $to || $to === $from || $rate <= 0) {
            return [self::money($amount, $from), false];
        }
        $v = $from === 'ZAR' ? $amount * $rate : $amount / $rate;

        return ['≈ '.self::money($v, $to), true];
    }

    /** Indicative converted price shown under a product's own price when the visitor picked the other currency. */
    public static function approx($amount, ?string $from): ?string
    {
        $to = self::displayCurrency();
        $from = $from ?: 'ZAR';
        $rate = (float) self::get('mzn_per_zar', 3.5);
        if ($amount === null || ! $to || $to === $from || $rate <= 0) {
            return null;
        }
        $v = $from === 'ZAR' ? $amount * $rate : $amount / $rate;

        return '≈ '.self::money($v, $to);
    }
}
