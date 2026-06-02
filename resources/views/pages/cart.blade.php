@extends('layouts.app')
@section('title', 'Keranjang — NIVICO')

@section('content')
<div class="mx-auto w-[min(1180px,calc(100%-32px))] py-8">
    <div class="text-[13px] text-[var(--color-muted)] mb-4">Beranda / Keranjang</div>
    <h1 class="text-xl font-black text-[#0f275e] mb-6">KERANJANG BELANJA</h1>

    @if($lines->isEmpty())
        <div class="text-center py-20">
            <p class="text-[var(--color-muted)] mb-4">Keranjang Anda masih kosong.</p>
            <a href="{{ route('products.index') }}" class="btn-brand inline-block">Mulai Belanja</a>
        </div>
    @else
    <div class="grid md:grid-cols-[1fr_340px] gap-6">
        <div class="space-y-3">
            @foreach($lines as $l)
            @php $p=$l['product']; $img=$p->images->first()?->path; $url=$img?(\Illuminate\Support\Str::startsWith($img,['http://','https://'])?$img:\Illuminate\Support\Facades\Storage::url($img)):'https://via.placeholder.com/80'; @endphp
            <div class="bg-white border border-[var(--color-line)] rounded-xl p-4 flex gap-4 items-center">
                <img src="{{ $url }}" class="w-[70px] h-[70px] object-cover rounded-lg">
                <div class="flex-1">
                    <a href="{{ route('products.show',$p) }}" class="font-extrabold text-sm text-[#1c315d]">{{ $p->name }}</a>
                    <div class="text-[var(--color-brand)] font-black mt-1">Rp{{ number_format($p->price,0,',','.') }}</div>
                </div>
                <form action="{{ route('cart.update',$p) }}" method="POST" class="flex items-center gap-2">@csrf @method('PATCH')
                    <input type="number" name="qty" value="{{ $l['qty'] }}" min="1" max="{{ $p->available_stock }}" class="field-input w-16 h-9 text-center">
                    <button class="text-xs font-bold text-[var(--color-brand)]">Update</button>
                </form>
                <form action="{{ route('cart.remove',$p) }}" method="POST">@csrf @method('DELETE')
                    <button class="text-red-500 text-xl">×</button>
                </form>
            </div>
            @endforeach
        </div>
        <aside class="bg-white border border-[var(--color-line)] rounded-xl p-6 h-fit shadow-[0_14px_35px_rgba(10,30,80,.08)]">
            <h3 class="font-black mb-4">Ringkasan</h3>
            <div class="flex justify-between mb-3 text-[#52627f]"><span>Subtotal</span><b>Rp{{ number_format($subtotal,0,',','.') }}</b></div>
            <div class="text-xs text-[var(--color-muted)] mb-4">Ongkir dihitung di halaman checkout.</div>
            <a href="{{ route('checkout.index') }}" class="btn-brand w-full block text-center">Lanjut ke Checkout</a>
        </aside>
    </div>
    @endif
</div>
@endsection
