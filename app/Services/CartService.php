<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * CartService
 * -----------
 * Keranjang disimpan di session (ringan, tidak butuh DB write per klik).
 * Struktur session 'cart': [ product_id => qty ].
 *
 * Harga & detail produk SELALU diambil ulang dari DB saat render/checkout,
 * tidak pernah dipercaya dari sisi klien — mencegah manipulasi harga.
 */
class CartService
{
    private const KEY = 'cart';

    public function all(): array
    {
        return session()->get(self::KEY, []);
    }

    public function add(int $productId, int $qty = 1): void
    {
        $qty = max(1, $qty);
        $cart = $this->all();
        $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
        $this->save($cart);
    }

    public function update(int $productId, int $qty): void
    {
        $cart = $this->all();
        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $qty;
        }
        $this->save($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->all();
        unset($cart[$productId]);
        $this->save($cart);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->all());
    }

    /**
     * Ambil isi keranjang lengkap dengan data produk terkini dari DB.
     * Mengembalikan koleksi baris: product, qty, line_subtotal, line_weight.
     * Item yang produknya tidak aktif / hilang otomatis dibuang.
     */
    public function detailed(): Collection
    {
        $cart = $this->all();
        if (empty($cart)) {
            return collect();
        }

        $products = Product::active()
            ->with('images')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        return collect($cart)
            ->filter(fn ($qty, $id) => $products->has($id))
            ->map(function ($qty, $id) use ($products) {
                $p = $products->get($id);
                $qty = (int) $qty;
                return [
                    'product' => $p,
                    'qty' => $qty,
                    'line_subtotal' => $p->price * $qty,
                    'line_weight' => $p->weight * $qty,
                ];
            })
            ->values();
    }

    public function subtotal(): int
    {
        return (int) $this->detailed()->sum('line_subtotal');
    }

    public function totalWeight(): int
    {
        return (int) $this->detailed()->sum('line_weight');
    }

    private function save(array $cart): void
    {
        session()->put(self::KEY, $cart);
    }
}
