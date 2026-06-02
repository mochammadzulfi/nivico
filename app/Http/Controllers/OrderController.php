<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /** Detail order + instruksi pembayaran manual + form konfirmasi. */
    public function show(Order $order)
    {
        // Guest boleh lihat order miliknya via order_number (link langsung).
        // Jika login & order ada user_id, pastikan cocok.
        if ($order->user_id && auth()->id() !== $order->user_id && ! (auth()->user()?->isAdmin())) {
            abort(403);
        }

        $order->load('items', 'confirmations');

        return view('pages.order-show', [
            'order' => $order,
            'bank'  => config('store.bank'),
        ]);
    }

    /** Riwayat order milik user login. */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()->paginate(10);

        return view('pages.orders', compact('orders'));
    }

    /** Upload bukti transfer (konfirmasi pembayaran manual). */
    public function confirmPayment(Request $request, Order $order)
    {
        if (! in_array($order->status, ['pending', 'awaiting_confirmation'], true)) {
            return back()->with('error', 'Order ini tidak dapat dikonfirmasi.');
        }

        $data = $request->validate([
            'bank_name'     => 'nullable|string|max:60',
            'account_name'  => 'nullable|string|max:120',
            'amount'        => 'required|integer|min:1',
            'transfer_date' => 'nullable|date',
            // Bukti: gambar/pdf, maks 4MB, disimpan di disk PRIVAT.
            'proof'         => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ]);

        $path = $request->file('proof')->store("payments/{$order->id}", 'local');

        $order->confirmations()->create([
            'bank_name'     => $data['bank_name'] ?? null,
            'account_name'  => $data['account_name'] ?? null,
            'amount'        => $data['amount'],
            'transfer_date' => $data['transfer_date'] ?? null,
            'proof_path'    => $path,
            'status'        => 'pending',
        ]);

        $order->update(['status' => 'awaiting_confirmation']);

        return back()->with('success',
            'Bukti pembayaran terkirim. Pesanan akan diproses setelah dikonfirmasi admin.');
    }
}
