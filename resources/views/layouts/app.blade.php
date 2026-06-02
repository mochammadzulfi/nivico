<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'NIVICO Electronic Mart')</title>
<meta name="description" content="@yield('meta_description', 'Toko elektronik terpercaya: kabel, microphone, adaptor, baterai, tools, dan perlengkapan rumah tangga dengan harga kompetitif.')">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[var(--color-ink)] font-sans text-sm pb-16 md:pb-0">

{{-- Topbar --}}
<div class="bg-[var(--color-brand)] text-white text-xs hidden md:block">
    <div class="mx-auto w-[min(1180px,calc(100%-32px))] h-[34px] flex items-center justify-between gap-4">
        <span>▣ Selamat datang di NIVICO Electronic Mart</span>
        <span>🚚 Gratis Ongkir untuk pembelian min. Rp150.000</span>
        <div class="flex gap-6">
            <a href="#">Instagram</a><a href="#">WhatsApp</a>
        </div>
    </div>
</div>

{{-- Header --}}
<header class="bg-white sticky top-0 z-50 border-b border-[var(--color-line)]">
    <div class="mx-auto w-[min(1180px,calc(100%-32px))] grid grid-cols-[54px_1fr] md:grid-cols-[250px_1fr_220px] gap-3 md:gap-6 items-center h-[76px] md:h-24">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-[50px] h-[50px] md:w-[70px] md:h-[70px] rounded-full grid place-items-center text-white"
                 style="background:radial-gradient(circle at 35% 25%,#27387e,#27387e 62%,#1f2d65);box-shadow:inset 0 0 0 2px rgba(255,255,255,.08)">
                <div class="text-center"><b class="text-[17px] tracking-wide">NIVICO</b><small class="block text-[7px] opacity-75">Electronic Mart</small></div>
            </div>
            <div class="hidden md:block">
                <b class="text-[31px] tracking-wide">NIVICO</b>
                <span class="block text-[13px] text-[#3f4d68] font-medium">Electronic Mart</span>
            </div>
        </a>

        {{-- Search --}}
        <form action="{{ route('products.index') }}" method="GET"
              class="h-11 md:h-12 border border-[#dfe6f2] rounded-lg flex overflow-hidden bg-white">
            <input name="q" value="{{ request('q') }}" placeholder="Cari produk elektronik, kabel, adaptor, dll..."
                   class="flex-1 border-0 outline-0 px-4 text-[#40506e]">
            <select name="category" class="hidden md:block w-[168px] border-0 border-l border-[#e8edf5] outline-0 text-[#263759] px-2.5 bg-white text-[13px]">
                <option value="">Semua Kategori</option>
                @foreach(($navCategories ?? \App\Models\Category::active()->orderBy('sort_order')->get()) as $c)
                    <option value="{{ $c->slug }}" @selected(request('category')===$c->slug)>{{ $c->name }}</option>
                @endforeach
            </select>
            <button class="w-12 md:w-[58px] bg-[var(--color-brand)] text-white grid place-items-center text-xl">⌕</button>
        </form>

        {{-- Actions --}}
        <div class="hidden md:flex justify-end gap-6">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-[13px] font-semibold text-[#142652]">Admin</a>
                @endif
                <a href="{{ route('orders.index') }}" class="flex items-center gap-2 text-[13px] font-semibold text-[#142652]">Pesanan</a>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="text-[13px] font-semibold text-[#142652]">Keluar</button></form>
            @else
                <a href="{{ route('login') }}" class="flex items-center gap-2 text-[13px] font-semibold text-[#142652]">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Masuk / Daftar</span>
                </a>
            @endauth
            <a href="{{ route('cart.index') }}" class="relative flex items-center gap-2 text-[13px] font-semibold text-[#142652]">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4A2 2 0 0 0 9.6 16H19a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                <i class="absolute -right-2.5 -top-2 bg-[var(--color-brand)] text-white rounded-full text-[10px] w-[18px] h-[18px] grid place-items-center not-italic">{{ $cartCount ?? 0 }}</i>
                <span>Keranjang</span>
            </a>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="border-t border-[#f0f3f9] bg-white hidden md:block">
        <div class="mx-auto w-[min(1180px,calc(100%-32px))] flex justify-center gap-9 h-12 items-center">
            <a href="{{ route('home') }}" class="text-xs font-extrabold text-[#152858] py-4 border-b-[3px] @class(['border-[var(--color-brand)] text-[var(--color-brand)]'=>request()->routeIs('home'),'border-transparent'=>!request()->routeIs('home')])">BERANDA</a>
            <a href="{{ route('products.index') }}" class="text-xs font-extrabold text-[#152858] py-4 border-b-[3px] @class(['border-[var(--color-brand)] text-[var(--color-brand)]'=>request()->routeIs('products.*'),'border-transparent'=>!request()->routeIs('products.*')])">PRODUK</a>
            <a href="{{ route('products.index') }}" class="text-xs font-extrabold text-[#152858] py-4 border-b-[3px] border-transparent">KATEGORI</a>
            <a href="{{ route('products.index') }}" class="text-xs font-extrabold text-[#152858] py-4 border-b-[3px] border-transparent">PROMO</a>
            <a href="#" class="text-xs font-extrabold text-[#152858] py-4 border-b-[3px] border-transparent">TENTANG KAMI</a>
            <a href="#" class="text-xs font-extrabold text-[#152858] py-4 border-b-[3px] border-transparent">KONTAK</a>
        </div>
    </nav>
</header>

{{-- Flash messages --}}
@if(session('success') || session('error') || $errors->any())
<div class="mx-auto w-[min(1180px,calc(100%-32px))] mt-4 space-y-2">
    @if(session('success'))<div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">{{ session('error') }}</div>@endif
    @if($errors->any())<div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm"><ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
</div>
@endif

<main>
    @yield('content')
</main>

@include('partials.footer')
@include('partials.mobile-nav')

@stack('scripts')
</body>
</html>
