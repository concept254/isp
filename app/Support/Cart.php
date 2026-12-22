<?php

namespace App\Support;

use App\Models\Product;

class Cart
{
    const KEY = 'isp_cart';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function add(int $productId, int $qty = 1): void
    {
        $cart = self::raw();
        $cart[$productId] = min(99, ($cart[$productId] ?? 0) + max(1, $qty));
        session([self::KEY => $cart]);
    }

    public static function set(int $productId, int $qty): void
    {
        $cart = self::raw();
        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = min(99, $qty);
        }
        session([self::KEY => $cart]);
    }

    public static function remove(int $productId): void
    {
        self::set($productId, 0);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    /** Currency of the items already in the cart (null when empty). */
    public static function currency(): ?string
    {
        $ids = array_keys(self::raw());

        return $ids ? Product::whereIn('id', $ids)->value('currency') : null;
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /** @return array{lines: \Illuminate\Support\Collection, subtotal: float, has_quote: bool, count: int} */
    public static function summary(): array
    {
        $raw = self::raw();
        $products = Product::whereIn('id', array_keys($raw))->where('is_active', true)->get()->keyBy('id');
        $subtotal = 0;
        $hasQuote = false;
        $lines = collect();
        foreach ($raw as $id => $qty) {
            $p = $products->get($id);
            if (! $p) {
                continue;
            }
            $unit = $p->current_price;
            if ($unit === null) {
                $hasQuote = true;
            } else {
                $subtotal += $unit * $qty;
            }
            $lines->push((object) ['product' => $p, 'qty' => $qty, 'unit' => $unit, 'total' => $unit === null ? null : $unit * $qty]);
        }

        return ['lines' => $lines, 'subtotal' => $subtotal, 'has_quote' => $hasQuote, 'count' => $lines->sum('qty'), 'currency' => $lines->first()?->product->currency ?? 'ZAR'];
    }
}
