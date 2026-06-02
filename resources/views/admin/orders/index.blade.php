@extends('layouts.admin')
@section('title','Pesanan')
@section('heading','Pesanan')

@section('content')
<form method="GET" class="flex gap-2 mb-4">
    <input name="q" value="{{ request('q') }}" placeholder="Cari no/nama/HP" class="field-input w-auto h-10">
    <select name="status" onchange="this.form.submit()" class="field-input w-auto h-10">
        <option value="">Semua Status</option>
        @foreach(['pending','awaiting_confirmation','paid','processing','shipped','completed','cancelled','expired'] as $st)
            <option value="{{ $st }}" @selected(request('status')===$st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
        @endforeach
    </select>
    <button class="btn-brand h-10 py-0">Cari</button>
</form>

<div class="bg-white border border-[var(--color-line)] rounded-xl p-5 overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left text-[var(--color-muted)] border-b border-[var(--color-line)]">
        <th class="py-2">No</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr class="border-b border-[var(--color-line)] last:border-0">
            <td class="py-2.5 font-bold">{{ $o->order_number }}</td>
            <td class="text-xs">{{ $o->created_at->format('d/m/y H:i') }}</td>
            <td>{{ $o->customer_name }}<div class="text-xs text-[var(--color-muted)]">{{ $o->customer_phone }}</div></td>
            <td>Rp{{ number_format($o->grand_total,0,',','.') }}</td>
            <td><span class="text-xs">{{ ucfirst(str_replace('_',' ',$o->status)) }}</span></td>
            <td><a href="{{ route('admin.orders.show',$o) }}" class="text-[var(--color-brand)] font-bold text-xs">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="py-6 text-center text-[var(--color-muted)]">Tidak ada pesanan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
