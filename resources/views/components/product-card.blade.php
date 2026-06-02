@props(['product'])
@php
    $img = $product->images->first()?->path;
    $imgUrl = $img ? (\Illuminate\Support\Str::startsWith($img, ['http://','https://']) ? $img : \Illuminate\Support\Facades\Storage::url($img)) : 'https://via.placeholder.com/300';
@endphp
<div class="card-product">
    @if($product->is_featured)<span class="absolute left-2.5 top-2.5 bg-[var(--color-brand)] text-white text-[10px] px-1.5 py-1 rounded font-extrabold z-[3]">NEW</span>@endif
    <a href="{{ route('products.show', $product) }}" class="block">
        <div class="h-[155px] bg-[#f7f9fc] grid place-items-center p-3">
            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-md" loading="lazy">
        </div>
        <div class="p-3">
            <div class="text-xs leading-snug h-[35px] font-extrabold text-[#1c315d] line-clamp-2">{{ $product->name }}</div>
            <div class="text-[11px] text-[#ffac00] my-1.5">★ {{ number_format($product->rating,1) }} <span class="text-[#8d98ac]">({{ $product->reviews_count }})</span></div>
            <div class="text-[15px] font-black text-[var(--color-brand)] mb-3">Rp{{ number_format($product->price,0,',','.') }}</div>
        </div>
    </a>
    <div class="px-3 pb-3">
        <form action="{{ route('cart.add', $product) }}" method="POST">@csrf
            <button class="w-full h-8 rounded-md bg-[var(--color-brand)] text-white text-xs font-extrabold @disabled($product->available_stock < 1)">
                {{ $product->available_stock < 1 ? 'Stok Habis' : '+ Keranjang' }}
            </button>
        </form>
    </div>
</div>
