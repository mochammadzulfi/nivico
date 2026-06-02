<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Admin') — NIVICO</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[var(--color-soft)] font-sans text-sm text-[var(--color-ink)]">
<div class="flex min-h-screen" x-data="{ open: false }">
    {{-- Sidebar --}}
    <aside class="w-60 bg-[var(--color-brand)] text-white fixed md:static inset-y-0 left-0 z-50 transform md:transform-none transition" :class="open?'translate-x-0':'-translate-x-full md:translate-x-0'">
        <div class="h-20 flex items-center gap-3 px-5 border-b border-white/10">
            <div class="w-11 h-11 rounded-full bg-white/10 grid place-items-center"><b class="text-xs">NV</b></div>
            <div><b class="text-lg">NIVICO</b><span class="block text-[10px] opacity-70">Admin Panel</span></div>
        </div>
        <nav class="p-3 space-y-1 text-[13px] font-semibold">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-lg @class(['bg-white/15'=>request()->routeIs('admin.dashboard'),'hover:bg-white/10'=>!request()->routeIs('admin.dashboard')])">Dashboard</a>
            <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2.5 rounded-lg @class(['bg-white/15'=>request()->routeIs('admin.orders.*'),'hover:bg-white/10'=>!request()->routeIs('admin.orders.*')])">Pesanan</a>
            <a href="{{ route('admin.products.index') }}" class="block px-4 py-2.5 rounded-lg @class(['bg-white/15'=>request()->routeIs('admin.products.*'),'hover:bg-white/10'=>!request()->routeIs('admin.products.*')])">Produk</a>
            <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-lg hover:bg-white/10">← Ke Toko</a>
        </nav>
    </aside>

    <div class="flex-1 min-w-0">
        {{-- Topbar --}}
        <header class="h-16 bg-white border-b border-[var(--color-line)] flex items-center justify-between px-5 sticky top-0 z-40">
            <button @click="open=!open" class="md:hidden text-2xl">☰</button>
            <h1 class="font-black text-[#0f275e]">@yield('heading', 'Dashboard')</h1>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="text-xs font-bold text-[var(--color-brand)]">Keluar</button></form>
        </header>

        @if(session('success') || session('error'))
        <div class="px-5 pt-4">
            @if(session('success'))<div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">{{ session('error') }}</div>@endif
        </div>
        @endif

        <main class="p-5">@yield('content')</main>
    </div>
</div>
@stack('scripts')
</body>
</html>
