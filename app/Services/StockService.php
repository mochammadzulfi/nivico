<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * StockService
 * -------------
 * Mengelola "book stok" dengan aman dari race condition saat banyak
 * pembeli checkout bersamaan.
 *
 * Pola:
 *  - stock    : stok fisik
 *  - reserved : jumlah yang sedang di-hold order pending
 *  - available = stock - reserved
 *
 * Semua operasi memakai transaction + lockForUpdate() (pessimistic lock)
 * sehingga dua request tidak bisa membaca-lalu-menulis nilai yang sama
 * secara bersamaan (mencegah oversell).
 */
class StockService
{
    /**
     * Reservasi stok untuk order (saat checkout dibuat).
     * Mengunci baris produk, validasi ketersediaan, lalu menaikkan `reserved`.
     *
     * @param  array<int,int>  $items  map product_id => qty
     * @throws RuntimeException jika stok tidak cukup
     */
    public function reserve(array $items): void
    {
        DB::transaction(function () use ($items) {
            // Kunci semua baris produk sekaligus, urut by id untuk hindari deadlock.
            $ids = array_keys($items);
            sort($ids);

            $products = Product::whereIn('id', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $productId => $qty) {
                $product = $products->get($productId);

                if (! $product || ! $product->is_active) {
                    throw new RuntimeException("Produk tidak tersedia (ID: {$productId}).");
                }

                $available = $product->stock - $product->reserved;
                if ($qty > $available) {
                    throw new RuntimeException(
                        "Stok '{$product->name}' tidak mencukupi. Tersedia: {$available}, diminta: {$qty}."
                    );
                }

                $product->increment('reserved', $qty);
            }
        });
    }

    /**
     * Lepaskan reservasi (order dibatalkan / expired sebelum dibayar).
     * Menurunkan `reserved` tanpa menyentuh `stock`.
     *
     * @param  array<int,int>  $items  map product_id => qty
     */
    public function release(array $items): void
    {
        DB::transaction(function () use ($items) {
            $ids = array_keys($items);
            sort($ids);

            $products = Product::whereIn('id', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $productId => $qty) {
                $product = $products->get($productId);
                if (! $product) {
                    continue;
                }
                // Jangan sampai reserved negatif.
                $newReserved = max(0, $product->reserved - $qty);
                $product->update(['reserved' => $newReserved]);
            }
        });
    }

    /**
     * Konfirmasi pembayaran: potong stok fisik permanen.
     * stock -= qty, reserved -= qty (keluar dari hold menjadi terjual),
     * sold_count += qty.
     *
     * @param  array<int,int>  $items  map product_id => qty
     */
    public function commit(array $items): void
    {
        DB::transaction(function () use ($items) {
            $ids = array_keys($items);
            sort($ids);

            $products = Product::whereIn('id', $ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $productId => $qty) {
                $product = $products->get($productId);
                if (! $product) {
                    continue;
                }

                $newStock = max(0, $product->stock - $qty);
                $newReserved = max(0, $product->reserved - $qty);

                $product->update([
                    'stock' => $newStock,
                    'reserved' => $newReserved,
                    'sold_count' => $product->sold_count + $qty,
                ]);
            }
        });
    }

    /** Helper: ubah koleksi item order menjadi map product_id => qty. */
    public function itemsMapFromOrder(Order $order): array
    {
        return $order->items
            ->whereNotNull('product_id')
            ->mapWithKeys(fn ($i) => [$i->product_id => $i->qty])
            ->toArray();
    }
}
