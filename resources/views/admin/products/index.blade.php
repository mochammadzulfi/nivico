@extends('layouts.admin')
@section('title','Produk')
@section('heading','Produk')

@section('content')
<div class="flex justify-between mb-4">
    <form method="GET"><input name="q" value="{{ request('q') }}" placeholder="Cari produk" class="field-input w-64 h-10"></form>
    <a href="{{ route('admin.products.create') }}" class="btn-brand py-2.5">+ Produk Baru</a>
</div>

<div class="bg-white border border-[var(--color-line)] rounded-xl p-5 overflow-x-auto">
<table class="w-full text-sm">
    <thead><tr class="text-left text-[var(--color-muted)] border-b border-[var(--color-line)]">
        <th class="py-2">Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Reserved</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($products as $p)
        <tr class="border-b border-[var(--color-line)] last:border-0">
            <td class="py-2.5 font-bold">{{ $p->name }}</td>
            <td class="text-xs">{{ $p->category?->name ?? '-' }}</td>
            <td>Rp{{ number_format($p->price,0,',','.') }}</td>
            <td>{{ $p->stock }}</td>
            <td class="text-amber-600">{{ $p->reserved }}</td>
            <td><span class="text-xs">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
            <td class="text-right whitespace-nowrap">
                <a href="{{ route('admin.products.edit',$p) }}" class="text-[var(--color-brand)] font-bold text-xs">Edit</a>
                <form action="{{ route('admin.products.destroy',$p) }}" method="POST" class="inline" onsubmit="return confirm('Nonaktifkan produk?')">@csrf @method('DELETE')
                    <button class="text-red-500 font-bold text-xs ml-2">Nonaktif</button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="py-6 text-center text-[var(--color-muted)]">Belum ada produk.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
