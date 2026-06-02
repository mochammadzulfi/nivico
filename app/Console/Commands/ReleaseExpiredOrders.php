<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Services\StockService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Membatalkan order 'pending' yang melewati hold_expires_at dan
 * melepaskan kembali stok yang sudah di-reserve.
 *
 * Catatan: order 'awaiting_confirmation' (sudah upload bukti) TIDAK
 * di-expire otomatis — menunggu keputusan admin.
 *
 * Jalankan via scheduler (lihat routes/console.php) tiap 5 menit,
 * atau manual: php artisan orders:release-expired
 */
class ReleaseExpiredOrders extends Command
{
    protected $signature = 'orders:release-expired';
    protected $description = 'Batalkan order pending kedaluwarsa & lepaskan stok';

    public function handle(StockService $stock): int
    {
        $expired = Order::where('status', 'pending')
            ->whereNotNull('hold_expires_at')
            ->where('hold_expires_at', '<', now())
            ->with('items')
            ->limit(200)
            ->get();

        if ($expired->isEmpty()) {
            $this->info('Tidak ada order kedaluwarsa.');
            return self::SUCCESS;
        }

        foreach ($expired as $order) {
            DB::transaction(function () use ($order, $stock) {
                $stock->release($stock->itemsMapFromOrder($order));
                $from = $order->status;
                $order->update(['status' => 'expired']);
                OrderStatusLog::create([
                    'order_id' => $order->id,
                    'from_status' => $from,
                    'to_status' => 'expired',
                    'changed_by' => null,
                    'note' => 'Otomatis: melewati batas waktu pembayaran.',
                ]);
            });
        }

        $this->info("Berhasil meng-expire {$expired->count()} order & melepaskan stok.");
        return self::SUCCESS;
    }
}
