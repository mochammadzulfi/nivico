@extends('layouts.app')
@section('title', 'Pesanan '.$order->order_number.' — NIVICO')

@section('content')
@php
    $statusLabel = [
        'pending' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-800'],
        'awaiting_confirmation' => ['Menunggu Konfirmasi Admin', 'bg-blue-100 text-blue-800'],
        'paid' => ['Pembayaran Diterima', 'bg-green-100 text-green-800'],
        'processing' => ['Sedang Diproses', 'bg-indigo-100 text-indigo-800'],
        'shipped' => ['Dikirim', 'bg-cyan-100 text-cyan-800'],
        'completed' => ['Selesai', 'bg-green-100 text-green-800'],
        'cancelled' => ['Dibatalkan', 'bg-red-100 text-red-700'],
        'expired' => ['Kedaluwarsa', 'bg-gray-200 text-gray-700'],
    ][$order->status] ?? [$order->status, 'bg-gray-100 text-gray-700'];
@endphp

<div class="mx-auto w-[min(900px,calc(100%-32px))] py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="text-[13px] text-[var(--color-muted)]">Nomor Pesanan</div>
            <h1 class="text-xl font-black text-[#0f275e]">{{ $order->order_number }}</h1>
        </div>
        <span class="text-xs font-bold px-3 py-1.5 rounded-full {{ $statusLabel[1] }}">{{ $statusLabel[0] }}</span>
    </div>

    {{-- Instruksi pembayaran (hanya saat pending) --}}
    @if($order->status === 'pending')
    <div class="bg-white border-2 border-[var(--color-brand)] rounded-xl p-6 mb-5">
        <h3 class="font-black text-[var(--color-brand)] mb-3">Instruksi Pembayaran</h3>
        <p class="text-sm text-[#52627f] mb-4">Silakan transfer <b>tepat sesuai nominal</b> di bawah ini (termasuk kode unik 3 digit) agar pembayaran otomatis mudah diverifikasi. Batas waktu: <b>{{ $order->hold_expires_at?->translatedFormat('d M Y H:i') }}</b>.</p>
        <div class="bg-[var(--color-soft)] rounded-lg p-4 mb-4">
            <div class="flex justify-between mb-2"><span class="text-[#52627f]">Bank</span><b>{{ $bank['name'] }}</b></div>
            <div class="flex justify-between mb-2"><span class="text-[#52627f]">No. Rekening</span><b class="select-all">{{ $bank['account'] }}</b></div>
            <div class="flex justify-between"><span class="text-[#52627f]">Atas Nama</span><b>{{ $bank['holder'] }}</b></div>
        </div>
        <div class="bg-[var(--color-brand)] text-white rounded-lg p-4 text-center">
            <div class="text-xs opacity-80">Total yang harus ditransfer</div>
            <div class="text-3xl font-black my-1">Rp{{ number_format($order->grand_total,0,',','.') }}</div>
            <div class="text-xs opacity-80">Termasuk kode unik <b>{{ $order->unique_code }}</b></div>
        </div>
    </div>
    @endif

    {{-- Rincian --}}
    <div class="grid md:grid-cols-[1fr_320px] gap-5">
        <div class="bg-white border border-[var(--color-line)] rounded-xl p-6">
            <h3 class="font-black mb-4">Rincian Pesanan</h3>
            @foreach($order->items as $it)
            <div class="flex justify-between text-sm mb-2.5 pb-2.5 border-b border-[var(--color-line)] last:border-0">
                <span>{{ $it->qty }}× {{ $it->product_name }}</span>
                <b>Rp{{ number_format($it->subtotal,0,',','.') }}</b>
            </div>
            @endforeach
            <div class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between text-[#52627f]"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
                <div class="flex justify-between text-[#52627f]"><span>Ongkir {{ $order->courier ? '('.$order->courier.' '.$order->courier_service.')' : '' }}</span><span>Rp{{ number_format($order->shipping_cost,0,',','.') }}</span></div>
                <div class="flex justify-between text-[#52627f]"><span>Kode Unik</span><span>Rp{{ number_format($order->unique_code,0,',','.') }}</span></div>
                <div class="flex justify-between font-black text-[#0f2352] text-base pt-2 border-t border-[var(--color-line)]"><span>Total</span><span>Rp{{ number_format($order->grand_total,0,',','.') }}</span></div>
            </div>
        </div>
        <div class="bg-white border border-[var(--color-line)] rounded-xl p-6 h-fit">
            <h3 class="font-black mb-3">Pengiriman</h3>
            <div class="text-sm text-[#52627f] leading-relaxed">
                <b class="text-[#1c315d]">{{ $order->customer_name }}</b><br>
                {{ $order->customer_phone }}<br>
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_city }}{{ $order->shipping_province ? ', '.$order->shipping_province : '' }} {{ $order->shipping_postal_code }}
            </div>
            @if($order->tracking_number)
            <div class="mt-3 pt-3 border-t border-[var(--color-line)] text-sm"><span class="text-[var(--color-muted)]">No. Resi:</span> <b>{{ $order->tracking_number }}</b></div>
            @endif
        </div>
    </div>

    {{-- Form konfirmasi (pending / awaiting / ditolak agar bisa kirim ulang) --}}
    @if(in_array($order->status, ['pending','awaiting_confirmation']))
    <div class="bg-white border border-[var(--color-line)] rounded-xl p-6 mt-5">
        <h3 class="font-black mb-4">Konfirmasi Pembayaran</h3>
        @php $pending = $order->confirmations->where('status','pending')->first(); $rejected = $order->confirmations->where('status','rejected')->last(); @endphp
        @if($pending)
            <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-lg p-3 text-sm">Bukti transfer sudah kami terima ({{ $pending->created_at->translatedFormat('d M Y H:i') }}) dan sedang menunggu verifikasi admin.</div>
        @else
            @if($rejected)<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm mb-4">Bukti sebelumnya ditolak: {{ $rejected->admin_note }}. Silakan kirim ulang.</div>@endif
            <form action="{{ route('orders.confirm', $order) }}" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-3.5">@csrf
                <div><label class="field-label">Bank Pengirim</label><input name="bank_name" class="field-input" placeholder="mis. BCA"></div>
                <div><label class="field-label">Nama Pengirim</label><input name="account_name" class="field-input"></div>
                <div><label class="field-label">Nominal Transfer</label><input name="amount" type="number" value="{{ $order->grand_total }}" required class="field-input"></div>
                <div><label class="field-label">Tanggal Transfer</label><input name="transfer_date" type="date" class="field-input"></div>
                <div class="md:col-span-2"><label class="field-label">Bukti Transfer (jpg/png/pdf, maks 4MB)</label><input name="proof" type="file" accept="image/*,application/pdf" required class="field-input py-2.5"></div>
                <div class="md:col-span-2"><button class="btn-brand">Kirim Bukti Pembayaran</button></div>
            </form>
        @endif
    </div>
    @endif
</div>
@endsection
