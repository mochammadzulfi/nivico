@extends('layouts.app')
@section('title', 'Semua Produk — NIVICO')

@section('content')
<div class="mx-auto w-[min(1180px,calc(100%-32px))] py-8">
    <div class="text-[13px] text-[var(--color-muted)] mb-4">Beranda / Produk</div>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-xl font-black text-[#0f275e]">PRODUK {{ request('q') ? '— "'.request('q').'"' : '' }}</h1>
        <form method="GET" class="flex gap-2">
            @if(request('q'))<input type="hidden" name="q" value="{{ request('q') }}">@endif
            <select name="category" onchange="this.form.submit()" class="field-input w-auto h-10">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category')===$c->slug)>{{ $c->name }}</option>@endforeach
            </select>
            <select name="sort" onchange="this.form.submit()" class="field-input w-auto h-10">
                <option value="latest" @selected(request('sort')==='latest')>Terbaru</option>
                <option value="price_asc" @selected(request('sort')==='price_asc')>Harga Termurah</option>
                <option value="price_desc" @selected(request('sort')==='price_desc')>Harga Tertinggi</option>
                <option value="popular" @selected(request('sort')==='popular')>Terlaris</option>
            </select>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="text-center py-20 text-[var(--color-muted)]">Tidak ada produk ditemukan.</div>
    @else
        <div class="grid grid-cols-2 md:grid-cols-6 gap-3 md:gap-4">
            @foreach($products as $product)<x-product-card :product="$product" />@endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
</div>
@endsection
