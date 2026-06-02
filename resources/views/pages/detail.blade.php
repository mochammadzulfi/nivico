@extends('layouts.app')
@section('title', $product->name.' — NIVICO')
@section('meta_description', \Illuminate\Support\Str::limit($product->short_description, 150))

@section('content')
@php
    $imgs = $product->images->map(fn($i)=>\Illuminate\Support\Str::startsWith($i->path,['http://','https://'])?$i->path:\Illuminate\Support\Facades\Storage::url($i->path));
    $main = $imgs->first() ?? 'https://via.placeholder.com/600';
@endphp
<div class="mx-auto w-[min(1180px,calc(100%-32px))] py-8">
    <div class="text-[13px] text-[var(--color-muted)] mb-4">Beranda / Produk / {{ $product->name }}</div>
    <div class="grid md:grid-cols-2 gap-9" x-data="{ img: '{{ $main }}', qty: 1, max: {{ $product->available_stock }} }">
        <div class="bg-white border border-[var(--color-line)] rounded-xl shadow-[0_14px_35px_rgba(10,30,80,.08)] p-5.5 p-5">
            <div class="h-[300px] md:h-[430px] bg-[#f7f9fc] rounded-[10px] overflow-hidden"><img :src="img" class="w-full h-full object-cover"></div>
            <div class="flex gap-3 mt-3">
                @foreach($imgs as $im)<img src="{{ $im }}" @click="img='{{ $im }}'" class="w-[76px] h-[76px] object-cover border-2 border-[var(--color-line)] rounded-lg cursor-pointer hover:border-[var(--color-brand)]">@endforeach
            </div>
        </div>
        <div class="bg-white border border-[var(--color-line)] rounded-xl shadow-[0_14px_35px_rgba(10,30,80,.08)] p-7">
            @if($product->is_featured)<span class="inline-flex bg-[var(--color-brand)] text-white rounded text-[10px] font-black px-2 py-1">NEW ARRIVAL</span>@endif
            <h1 class="text-2xl md:text-3xl font-bold leading-tight my-2.5">{{ $product->name }}</h1>
            <div class="text-[11px] text-[#ffac00]">★★★★★ <span class="text-[#8d98ac]">{{ number_format($product->rating,1) }} ({{ $product->reviews_count }} ulasan)</span></div>
            <div class="text-3xl md:text-[34px] font-black text-[var(--color-brand)] my-5">Rp{{ number_format($product->price,0,',','.') }}</div>
            <p class="text-[#596984] leading-relaxed">{{ $product->short_description }}</p>
            <div class="text-xs text-[var(--color-muted)] mt-2">Stok tersedia: <b>{{ $product->available_stock }}</b></div>

            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-5">@csrf
                <div class="flex items-center gap-3 mb-5">
                    <b>Jumlah</b>
                    <button type="button" @click="qty = Math.max(1, qty-1)" class="w-9 h-9 rounded-md bg-[#eef3fb] font-black">-</button>
                    <span x-text="qty" class="w-6 text-center"></span>
                    <button type="button" @click="qty = Math.min(max, qty+1)" class="w-9 h-9 rounded-md bg-[#eef3fb] font-black">+</button>
                    <input type="hidden" name="qty" :value="qty">
                </div>
                <div class="flex flex-col md:flex-row gap-3">
                    <button class="btn-brand flex-1 @disabled($product->available_stock<1)">{{ $product->available_stock<1?'Stok Habis':'+ Keranjang' }}</button>
                    <button formaction="{{ route('cart.add', $product) }}" class="bg-[#eaf1ff] text-[var(--color-brand)] rounded-lg px-5 py-3 font-black flex-1" @disabled($product->available_stock<1)>Beli Sekarang</button>
                </div>
            </form>

            <div class="mt-6 pt-5.5 pt-5 border-t border-[var(--color-line)] text-[#596984] leading-loose">
                <b>Deskripsi Produk</b><br>{{ $product->description }}
            </div>
        </div>
    </div>

    @if($related->isNotEmpty())
    <div class="mt-12">
        <h2 class="text-lg font-black text-[#0f275e] mb-5">PRODUK TERKAIT</h2>
        <div class="grid grid-cols-2 md:grid-cols-6 gap-3 md:gap-4">
            @foreach($related as $product)<x-product-card :product="$product" />@endforeach
        </div>
    </div>
    @endif
</div>
@endsection
