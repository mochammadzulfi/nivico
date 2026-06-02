<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use Illuminate\Support\Facades\DB;

/**
 * CheckoutService
 * ---------------
 * Membuat order dari isi keranjang. Alur:
 *  1. Validasi keranjang tidak kosong.
 *  2. Reservasi stok (StockService::reserve) -> kunci & cek oversell.
 *  3. Buat order + items dalam satu transaction.
 *  4. Generate kode unik untuk transfer manual (pembeda nominal).
 *  5. Set hold_expires_at = now + STOCK_HOLD_MINUTES.
 *
 * Jika reservasi gagal (stok kurang), order TIDAK dibuat.
 */
class CheckoutService
{
    public function __construct(
        private CartService $cart,
        private StockService $stock,
    ) {}

    /**
     * @param  array  $shipping  data pengiriman tervalidasi
     * @param  array  $shippingChoice  ['courier','service','description','cost','etd']
     * @return Order
     */
    public function place(array $shipping, array $shippingChoice, ?int $userId = null): Order
    {
        $lines = $this->cart->detailed();

        if ($lines->isEmpty()) {
            throw new \RuntimeException('Keranjang kosong.');
        }

        $itemsMap = $lines->mapWithKeys(
            fn ($l) => [$l['product']->id => $l['qty']]
        )->toArray();

        // 1) Reservasi stok dulu — lempar exception jika kurang.
        $this->stock->reserve($itemsMap);

        // 2) Buat order dalam transaction.
        return DB::transaction(function () use ($lines, $shipping, $shippingChoice, $userId) {
            $subtotal     = (int) $lines->sum('line_subtotal');
            $totalWeight  = (int) $lines->sum('line_weight');
            $shippingCost = (int) ($shippingChoice['cost'] ?? 0);
            $uniqueCode   = $this->generateUniqueCode();
            $grandTotal   = $subtotal + $shippingCost + $uniqueCode;
            $holdMinutes  = (int) config('store.stock_hold_minutes', 120);

            $order = Order::create([
                'order_number'        => $this->generateOrderNumber(),
                'user_id'             => $userId,
                'customer_name'       => $shipping['customer_name'],
                'customer_phone'      => $shipping['customer_phone'],
                'customer_email'      => $shipping['customer_email'] ?? null,
                'shipping_address'    => $shipping['shipping_address'],
                'shipping_city'       => $shipping['shipping_city'],
                'shipping_province'   => $shipping['shipping_province'] ?? null,
                'shipping_postal_code'=> $shipping['shipping_postal_code'] ?? null,
                'destination_id'      => $shipping['destination_id'] ?? null,
                'courier'             => $shippingChoice['courier'] ?? null,
                'courier_service'     => $shippingChoice['service'] ?? null,
                'total_weight'        => $totalWeight,
                'shipping_cost'       => $shippingCost,
                'subtotal'            => $subtotal,
                'discount'            => 0,
                'unique_code'         => $uniqueCode,
                'grand_total'         => $grandTotal,
                'payment_method'      => 'manual_transfer',
                'bank_target'         => config('store.bank.name'),
                'status'              => 'pending',
                'hold_expires_at'     => now()->addMinutes($holdMinutes),
            ]);

            foreach ($lines as $l) {
                /** @var \App\Models\Product $p */
                $p = $l['product'];
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $p->id,
                    'product_name' => $p->name,
                    'price'        => $p->price,
                    'qty'          => $l['qty'],
                    'weight'       => $p->weight,
                    'subtotal'     => $l['line_subtotal'],
                ]);
            }

            OrderStatusLog::create([
                'order_id'   => $order->id,
                'from_status'=> null,
                'to_status'  => 'pending',
                'changed_by' => $userId,
                'note'       => 'Order dibuat, menunggu pembayaran.',
            ]);

            return $order->load('items');
        });
    }

    private function generateOrderNumber(): string
    {
        $prefix = 'INV/' . now()->format('Ym') . '/';
        // Ambil nomor terakhir bulan ini.
        $last = Order::where('order_number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('order_number');

        $seq = $last ? ((int) substr($last, strrpos($last, '/') + 1)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    /** Kode unik 3 digit (101–999) untuk membedakan nominal transfer manual. */
    private function generateUniqueCode(): int
    {
        return random_int(101, 999);
    }
}
