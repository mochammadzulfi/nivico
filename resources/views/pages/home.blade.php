@extends('layouts.app')
@section('title', 'NIVICO Electronic Mart — Toko Elektronik Terpercaya')

@section('content')
{{-- Hero --}}
<section class="py-4">
    <div class="mx-auto w-[min(1180px,calc(100%-32px))]">
        <div class="rounded-xl overflow-hidden relative shadow-[0_14px_35px_rgba(10,30,80,.08)]"
             style="background:linear-gradient(115deg,#27387e 0%,#314493 48%,#27387e 100%)">
            <div class="grid md:grid-cols-[45%_55%] items-center">
                <div class="p-7 md:p-12 text-white">
                    <span class="inline-flex bg-[var(--color-brand-dark)] rounded-full px-3.5 py-1.5 text-xs font-bold mb-5">Toko Elektronik Terpercaya</span>
                    <h1 class="text-3xl md:text-[38px] leading-tight font-black mb-3.5 tracking-tight">Solusi Lengkap<br>Kebutuhan Elektronik Anda</h1>
                    <p class="text-[#d6e3ff] leading-relaxed max-w-[470px]">Menyediakan berbagai produk elektronik, aksesoris, tools, kabel, microphone, adaptor dan perlengkapan rumah tangga dengan harga terbaik dan kualitas terjamin.</p>
                    <a href="{{ route('products.index') }}" class="mt-6 inline-flex items-center gap-2 bg-white text-[var(--color-brand)] rounded-lg px-6 py-3.5 font-extrabold">Belanja Sekarang →</a>
                </div>
                <div class="hidden md:block h-full"></div>
            </div>
        </div>
    </div>
</section>

{{-- Kategori strip --}}
<section class="mb-10">
    <div class="mx-auto w-[min(1180px,calc(100%-32px))]">
        <div class="grid grid-cols-3 md:grid-cols-9 bg-white border border-[var(--color-line)] rounded-[10px] overflow-hidden">
            @foreach($categories as $c)
            <a href="{{ route('products.index', ['category'=>$c->slug]) }}" class="h-24 flex flex-col gap-3 items-center justify-center border-r border-b md:border-b-0 border-[var(--color-line)] text-xs font-semibold text-[#263b65] text-center px-1">
                <svg class="w-7 h-7 stroke-[var(--color-brand)]" viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="9"/></svg>
                {{ $c->name }}
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Produk terbaru --}}
<section class="mb-9">
    <div class="mx-auto w-[min(1180px,calc(100%-32px))]">
        <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-black text-[#0f275e]">PRODUK TERBARU</h2>
            <a href="{{ route('products.index') }}" class="text-xs font-extrabold text-[var(--color-brand)]">Lihat Semua →</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-6 gap-3 md:gap-4">
            @foreach($newProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </div>
</section>

{{-- Promo --}}
<section class="mx-auto w-[min(1180px,calc(100%-32px))] mb-10">
    <div class="grid md:grid-cols-2 gap-4.5 gap-4">
        <div class="h-[200px] md:h-[225px] rounded-xl overflow-hidden relative bg-[var(--color-brand)] text-white">
            <div class="p-8 relative z-[2]">
                <span class="inline-flex bg-[var(--color-brand-dark)] rounded text-[10px] font-black px-2 py-1 mb-3">SPECIAL OFFER</span>
                <h3 class="text-2xl font-extrabold leading-tight mb-2">DISKON SPESIAL<br>HINGGA</h3>
                <div class="text-5xl font-black leading-none">30%</div>
            </div>
        </div>
        <div class="h-[200px] md:h-[225px] rounded-xl overflow-hidden relative bg-[#eef6ff] text-[#0d2b68]">
            <div class="p-8 relative z-[2]">
                <span class="inline-flex bg-[var(--color-brand)] text-white rounded text-[10px] font-black px-2 py-1 mb-3">CASHBACK</span>
                <h3 class="text-2xl font-extrabold leading-tight mb-2">CASHBACK HINGGA</h3>
                <div class="text-[40px] font-black leading-none">Rp25.000</div>
            </div>
        </div>
    </div>
</section>

{{-- Kenapa belanja --}}
<section class="mb-9">
    <div class="mx-auto w-[min(1180px,calc(100%-32px))]">
        <h2 class="text-xl font-black text-[#0f275e] mb-5">KENAPA BELANJA DI NIVICO?</h2>
        <div class="grid grid-cols-1 md:grid-cols-5 border border-[var(--color-line)] rounded-[10px] overflow-hidden">
            @foreach([['Produk Original','100% original & bergaransi'],['Harga Kompetitif','Harga terbaik, kualitas terjamin'],['Pengiriman Cepat','Cepat & aman ke seluruh Indonesia'],['Pembayaran Aman','Metode bayar terpercaya'],['Support 24/7','Siap membantu kapan pun']] as $w)
            <div class="flex gap-3 items-center p-4.5 p-4 border-r border-b md:border-b-0 border-[var(--color-line)]">
                <div class="w-[42px] h-[42px] rounded-full border border-[#d7e1f3] grid place-items-center text-[var(--color-brand)] text-xl shrink-0">◎</div>
                <div><b class="text-xs block">{{ $w[0] }}</b><span class="text-[11px] text-[var(--color-muted)]">{{ $w[1] }}</span></div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
