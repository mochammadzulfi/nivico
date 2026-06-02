@extends('layouts.admin')
@section('title','Pesanan '.$order->order_number)
@section('heading','Detail Pesanan')

@section('content')
<div class="grid md:grid-cols-[1fr_340px] gap-5">
    <div class="space-y-5">
        {{-- Info --}}
        <div class="bg-white border border-[var(--color-line)] rounded-xl p-5">
            <div class="flex justify-between items-start mb-4">
                <div><b class="text-lg text-[#0f275e]">{{ $order->order_number }}</b><div class="text-xs text-[var(--color-muted)]">{{ $order->created_at->translatedFormat('d M Y H:i') }}</div></div>
                <span class="text-xs font-bold px-3 py-1.5 rounded-full bg-gray-100">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span>
            </div>
            <table class="w-full text-sm">
                <thead><tr class="text-left text-[var(--color-muted)] border-b border-[var(--color-line)]"><th class="py-2">Produk</th><th>Qty</th><th class="text-right">Subtotal</th></tr></thead>
                <tbody>
                @foreach($order->items as $it)
                    <tr class="border-b border-[var(--color-line)] last:border-0"><td class="py-2">{{ $it->product_name }}</td><td>{{ $it->qty }}</td><td class="text-right">Rp{{ number_format($it->subtotal,0,',','.') }}</td></tr>
                @endforeach
                </tbody>
            </table>
            <div class="mt-4 space-y-1.5 text-sm">
                <div class="flex justify-between text-[#52627f]"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
                <div class="flex justify-between text-[#52627f]"><span>Ongkir ({{ $order->courier }} {{ $order->courier_service }})</span><span>Rp{{ number_format($order->shipping_cost,0,',','.') }}</span></div>
                <div class="flex justify-between text-[#52627f]"><span>Kode Unik</span><span>Rp{{ number_format($order->unique_code,0,',','.') }}</span></div>
                <div class="flex justify-between font-black text-[#0f2352] pt-2 border-t border-[var(--color-line)]"><span>Total</span><span>Rp{{ number_format($order->grand_total,0,',','.') }}</span></div>
            </div>
        </div>

        {{-- Konfirmasi pembayaran --}}
        <div class="bg-white border border-[var(--color-line)] rounded-xl p-5">
            <h3 class="font-black mb-4">Konfirmasi Pembayaran</h3>
            @forelse($order->confirmations as $c)
            <div class="border border-[var(--color-line)] rounded-lg p-4 mb-3">
                <div class="flex justify-between text-sm mb-2">
                    <div>
                        <b>Rp{{ number_format($c->amount,0,',','.') }}</b>
                        <div class="text-xs text-[var(--color-muted)]">{{ $c->bank_name }} · {{ $c->account_name }} · {{ $c->transfer_date?->format('d/m/Y') }}</div>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded {{ ['pending'=>'bg-amber-100 text-amber-800','approved'=>'bg-green-100 text-green-800','rejected'=>'bg-red-100 text-red-700'][$c->status] }}">{{ ucfirst($c->status) }}</span>
                </div>
                <a href="{{ route('admin.payment.proof',$c) }}" target="_blank" class="text-xs text-[var(--color-brand)] font-bold">Lihat Bukti Transfer →</a>
                @if($c->status==='pending')
                <div class="flex gap-2 mt-3">
                    <form action="{{ route('admin.payment.approve',$c) }}" method="POST" onsubmit="return confirm('Setujui pembayaran ini? Stok akan dipotong permanen.')">@csrf
                        <button class="bg-green-600 text-white rounded-lg px-4 py-2 text-xs font-bold">Setujui</button></form>
                    <form action="{{ route('admin.payment.reject',$c) }}" method="POST" class="flex gap-2">@csrf
                        <input name="note" placeholder="Alasan tolak" class="field-input h-9 text-xs">
                        <button class="bg-red-500 text-white rounded-lg px-4 py-2 text-xs font-bold">Tolak</button></form>
                </div>
                @elseif($c->admin_note)
                    <div class="text-xs text-[var(--color-muted)] mt-2">Catatan: {{ $c->admin_note }}</div>
                @endif
            </div>
            @empty
                <p class="text-sm text-[var(--color-muted)]">Belum ada bukti pembayaran masuk.</p>
            @endforelse
        </div>

        {{-- Riwayat status --}}
        <div class="bg-white border border-[var(--color-line)] rounded-xl p-5">
            <h3 class="font-black mb-3">Riwayat Status</h3>
            <div class="space-y-2 text-sm">
                @foreach($order->statusLogs as $log)
                <div class="flex justify-between text-[#52627f]">
                    <span>{{ $log->from_status ? ucfirst(str_replace('_',' ',$log->from_status)).' → ' : '' }}<b>{{ ucfirst(str_replace('_',' ',$log->to_status)) }}</b> {{ $log->note ? '· '.$log->note : '' }}</span>
                    <span class="text-xs">{{ $log->created_at->format('d/m H:i') }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Sidebar aksi --}}
    <div class="space-y-5">
        <div class="bg-white border border-[var(--color-line)] rounded-xl p-5">
            <h3 class="font-black mb-3">Pengiriman</h3>
            <div class="text-sm text-[#52627f] leading-relaxed">
                <b class="text-[#1c315d]">{{ $order->customer_name }}</b><br>{{ $order->customer_phone }}<br>
                {{ $order->shipping_address }}<br>{{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
            </div>
        </div>

        <div class="bg-white border border-[var(--color-line)] rounded-xl p-5">
            <h3 class="font-black mb-3">Ubah Status</h3>
            <form action="{{ route('admin.orders.status',$order) }}" method="POST" class="space-y-3">@csrf @method('PATCH')
                <select name="status" class="field-input">
                    <option value="processing">Diproses</option>
                    <option value="shipped">Dikirim</option>
                    <option value="completed">Selesai</option>
                    <option value="cancelled">Batalkan</option>
                </select>
                <input name="tracking_number" value="{{ $order->tracking_number }}" placeholder="No. Resi (jika dikirim)" class="field-input">
                <input name="note" placeholder="Catatan (opsional)" class="field-input">
                <button class="btn-brand w-full">Simpan Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
