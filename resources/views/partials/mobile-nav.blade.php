<nav class="md:hidden fixed left-0 right-0 bottom-0 bg-white border-t border-[var(--color-line)] h-[62px] flex justify-around items-center z-[70]">
    <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 text-[10px] text-[#4c5d7b] font-extrabold">
        <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 10 12 3l9 7v10H3z"/></svg>Home</a>
    <a href="{{ route('products.index') }}" class="flex flex-col items-center gap-1 text-[10px] text-[#4c5d7b] font-extrabold">
        <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>Produk</a>
    <a href="{{ route('cart.index') }}" class="flex flex-col items-center gap-1 text-[10px] text-[#4c5d7b] font-extrabold relative">
        <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 6h15l-2 9H8z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>Cart
        @if(($cartCount ?? 0) > 0)<i class="absolute right-3 -top-1 bg-[var(--color-brand)] text-white rounded-full text-[9px] w-4 h-4 grid place-items-center not-italic">{{ $cartCount }}</i>@endif
    </a>
    <a href="{{ auth()->check() ? route('orders.index') : route('login') }}" class="flex flex-col items-center gap-1 text-[10px] text-[#4c5d7b] font-extrabold">
        <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="7" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>Akun</a>
</nav>
