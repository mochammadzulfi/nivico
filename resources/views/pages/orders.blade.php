@extends('layouts.app')
@section('title', 'Pesanan Saya — NIVICO')

@section('content')
<div class="mx-auto w-[min(900px,calc(100%-32px))] py-8">
    <h1 class="text-xl font-black text-[#0f275e] mb-6">PESANAN SAYA</h1>
    @if($orders->isEmpty())
        <div class="text-center py-20 text-[var(--color-muted)]">Belum ada pesanan.</div>
    @else
    <div class="space-y-3">
        @foreach($orders as $o)
        <a href="{{ route('orders.show',$o) }}" class="block bg-white border border-[var(--color-line)] rounded-xl p-4 hover:border-[var(--color-brand)]">
            <div class="flex justify-between items-center">
                <div>
                    <b class="text-[#1c315d]">{{ $o->order_number }}</b>
                    <div class="text-xs text-[var(--color-muted)]">{{ $o->created_at->translatedFormat('d M Y H:i') }} · {{ $o->items->count() }} item</div>
                </div>
                <div class="text-right">
                    <b class="text-[var(--color-brand)]">Rp{{ number_format($o->grand_total,0,',','.') }}</b>
                    <div class="text-xs text-[var(--color-muted)]">{{ ucfirst(str_replace('_',' ',$o->status)) }}</div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
