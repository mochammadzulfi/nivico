@extends('layouts.admin')
@section('title','Dashboard')
@section('heading','Dashboard')

@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Perlu Konfirmasi', $stats['pending_payment'], 'text-amber-600'],
        ['Pesanan Dibayar', $stats['paid'], 'text-green-600'],
        ['Pesanan Hari Ini', $stats['today_orders'], 'text-[var(--color-brand)]'],
        ['Stok Menipis', $stats['low_stock'], 'text-red-600'],
    ] as $s)
    <div class="bg-white border border-[var(--color-line)] rounded-xl p-5">
        <div class="text-xs text-[var(--color-muted)] mb-1">{{ $s[0] }}</div>
        <div class="text-3xl font-black {{ $s[2] }}">{{ $s[1] }}</div>
    </div>
    @endforeach
</div>

<div class="bg-white border border-[var(--color-line)] rounded-xl p-5 mb-6">
    <div class="text-xs text-[var(--color-muted)] mb-1">Pendapatan Bulan Ini (dibayar)</div>
    <div class="text-2xl font-black text-[#0f275e]">Rp{{ number_format($stats['revenue_month'],0,',','.') }}</div>
</div>

<div class="bg-white border border-[var(--color-line)] rounded-xl p-5">
    <h3 class="font-black mb-4">Pesanan Terbaru</h3>
    <div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead><tr class="text-left text-[var(--color-muted)] border-b border-[var(--color-line)]">
            <th class="py-2">No</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($recentOrders as $o)
            <tr class="border-b border-[var(--color-line)] last:border-0">
                <td class="py-2.5 font-bold">{{ $o->order_number }}</td>
                <td>{{ $o->customer_name }}</td>
                <td>Rp{{ number_format($o->grand_total,0,',','.') }}</td>
                <td><span class="text-xs">{{ ucfirst(str_replace('_',' ',$o->status)) }}</span></td>
                <td><a href="{{ route('admin.orders.show',$o) }}" class="text-[var(--color-brand)] font-bold text-xs">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="py-6 text-center text-[var(--color-muted)]">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
