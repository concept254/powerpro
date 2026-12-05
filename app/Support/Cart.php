<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/** Session cart: [product_id => quantity]. Prices are always re-read from the database. */
class Cart
{
    public const MAX_QTY = 99;

    public static function raw(): array
    {
        return session('cart', []);
    }

    public static function add(int $id, int $qty = 1): void
    {
        $cart = self::raw();
        $cart[$id] = min(self::MAX_QTY, ($cart[$id] ?? 0) + max(1, $qty));
        session(['cart' => $cart]);
    }

    public static function set(int $id, int $qty): void
    {
        $cart = self::raw();
        if ($qty < 1) {
            unset($cart[$id]);
        } else {
            $cart[$id] = min(self::MAX_QTY, $qty);
        }
        session(['cart' => $cart]);
    }

    public static function clear(): void
    {
        session()->forget('cart');
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    public static function lines(): Collection
    {
        $cart = self::raw();

        return Product::active()->whereIn('id', array_keys($cart))->get()->map(fn (Product $p) => (object) [
            'product' => $p,
            'qty' => $cart[$p->id],
            'subtotal' => (float) $p->price * $cart[$p->id],
        ]);
    }
}
