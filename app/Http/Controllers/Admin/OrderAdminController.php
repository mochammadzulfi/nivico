<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\PaymentConfirmation;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderAdminController extends Controller
{
    public function __construct(private StockService $stock) {}

    public function index(Request $request)
    {
        $query = Order::query()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('q')) {
            $kw = $request->string('q');
            $query->where(fn ($q) => $q
                ->where('order_number', 'like', "%{$kw}%")
                ->orWhere('customer_name', 'like', "%{$kw}%")
                ->orWhere('customer_phone', 'like', "%{$kw}%"));
        }

        $orders = $query->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'confirmations.reviewer', 'statusLogs');
        return view('admin.orders.show', compact('order'));
    }

    /** Lihat bukti transfer (disk privat) — hanya admin. */
    public function proof(PaymentConfirmation $confirmation): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($confirmation->proof_path), 404);
        return Storage::disk('local')->response($confirmation->proof_path);
    }

    /** Approve pembayaran -> potong stok permanen -> status paid. */
    public function approvePayment(Request $request, PaymentConfirmation $confirmation)
    {
        $order = $confirmation->order;

        if ($confirmation->status !== 'pending') {
            return back()->with('error', 'Konfirmasi ini sudah diproses.');
        }
        if (! in_array($order->status, ['pending', 'awaiting_confirmation'], true)) {
            return back()->with('error', 'Status order tidak valid untuk approve.');
        }

        DB::transaction(function () use ($confirmation, $order, $request) {
            // Potong stok fisik permanen (keluar dari reserved).
            $this->stock->commit($this->stock->itemsMapFromOrder($order));

            $confirmation->update([
                'status'      => 'approved',
                'admin_note'  => $request->input('note'),
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            $this->changeStatus($order, 'paid', 'Pembayaran dikonfirmasi admin.');
            $order->update(['paid_at' => now()]);
        });

        return back()->with('success', 'Pembayaran disetujui & stok dipotong.');
    }

    public function rejectPayment(Request $request, PaymentConfirmation $confirmation)
    {
        if ($confirmation->status !== 'pending') {
            return back()->with('error', 'Konfirmasi ini sudah diproses.');
        }

        $confirmation->update([
            'status'      => 'rejected',
            'admin_note'  => $request->input('note', 'Bukti tidak valid.'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Kembalikan order ke pending agar pelanggan bisa upload ulang.
        $this->changeStatus($confirmation->order, 'pending', 'Bukti pembayaran ditolak.');

        return back()->with('success', 'Konfirmasi ditolak.');
    }

    /** Ubah status manual (processing/shipped/completed/cancelled). */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:processing,shipped,completed,cancelled',
            'tracking_number' => 'nullable|string|max:60',
            'note' => 'nullable|string|max:255',
        ]);

        // Jika cancel order yang stoknya masih di-hold, release dulu.
        if ($data['status'] === 'cancelled' && $order->isStockHeld()) {
            $this->stock->release($this->stock->itemsMapFromOrder($order));
        }

        $updates = [];
        if ($data['status'] === 'shipped') {
            $updates['shipped_at'] = now();
            $updates['tracking_number'] = $data['tracking_number'] ?? $order->tracking_number;
        }
        if ($data['status'] === 'completed') {
            $updates['completed_at'] = now();
        }

        $order->update($updates);
        $this->changeStatus($order, $data['status'], $data['note'] ?? null);

        return back()->with('success', 'Status order diperbarui.');
    }

    private function changeStatus(Order $order, string $to, ?string $note): void
    {
        $from = $order->status;
        $order->update(['status' => $to]);
        OrderStatusLog::create([
            'order_id' => $order->id,
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => auth()->id(),
            'note' => $note,
        ]);
    }
}
