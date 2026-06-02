@extends('layouts.admin')
@section('title', $product->exists ? 'Edit Produk' : 'Produk Baru')
@section('heading', $product->exists ? 'Edit Produk' : 'Produk Baru')

@section('content')
<form action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w-3xl">@csrf
    @if($product->exists) @method('PUT') @endif
    <div class="bg-white border border-[var(--color-line)] rounded-xl p-6 space-y-4">
        <div class="grid md:grid-cols-2 gap-4">
            <div class="md:col-span-2"><label class="field-label">Nama Produk</label><input name="name" value="{{ old('name',$product->name) }}" required class="field-input"></div>
            <div><label class="field-label">Kategori</label><select name="category_id" class="field-input"><option value="">— Pilih —</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id',$product->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
            <div><label class="field-label">SKU (opsional)</label><input name="sku" value="{{ old('sku',$product->sku) }}" class="field-input"></div>
            <div><label class="field-label">Harga (Rp)</label><input name="price" type="number" value="{{ old('price',$product->price) }}" required class="field-input"></div>
            <div><label class="field-label">Harga Coret (opsional)</label><input name="compare_at_price" type="number" value="{{ old('compare_at_price',$product->compare_at_price) }}" class="field-input"></div>
            <div><label class="field-label">Stok</label><input name="stock" type="number" value="{{ old('stock',$product->stock ?? 0) }}" required class="field-input"></div>
            <div><label class="field-label">Berat (gram)</label><input name="weight" type="number" value="{{ old('weight',$product->weight ?? 1000) }}" required class="field-input"></div>
            <div class="md:col-span-2"><label class="field-label">Deskripsi Singkat</label><input name="short_description" value="{{ old('short_description',$product->short_description) }}" class="field-input"></div>
            <div class="md:col-span-2"><label class="field-label">Deskripsi Lengkap</label><textarea name="description" class="field-input" style="height:120px">{{ old('description',$product->description) }}</textarea></div>
            <div class="md:col-span-2"><label class="field-label">Gambar Produk (bisa pilih beberapa)</label><input name="images[]" type="file" accept="image/*" multiple class="field-input py-2.5"></div>
            <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$product->is_active ?? true)) > Aktif</label>
            <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_featured" value="0"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured ?? false)) > Unggulan (NEW)</label>
        </div>

        @if($product->exists && $product->images->count())
        <div class="flex gap-2 flex-wrap pt-2">
            @foreach($product->images as $im)
                @php $u=\Illuminate\Support\Str::startsWith($im->path,['http://','https://'])?$im->path:\Illuminate\Support\Facades\Storage::url($im->path); @endphp
                <img src="{{ $u }}" class="w-20 h-20 object-cover rounded-lg border border-[var(--color-line)]">
            @endforeach
        </div>
        @endif

        <div class="flex gap-2 pt-2">
            <button class="btn-brand">{{ $product->exists ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
            <a href="{{ route('admin.products.index') }}" class="px-5 py-3 rounded-lg bg-[#eef3fb] font-bold">Batal</a>
        </div>
    </div>
</form>
@endsection
