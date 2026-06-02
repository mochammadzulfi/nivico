<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category', 'images')
            ->when($request->filled('q'), fn ($q) =>
                $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.products.form', ['product' => new Product(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $product = Product::create($data);
        $this->handleImages($request, $product);
        $this->flushCache();

        return redirect()->route('admin.products.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::active()->orderBy('name')->get();
        $product->load('images');
        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateData($request);
        $product->update($data);
        $this->handleImages($request, $product);
        $this->flushCache();

        return redirect()->route('admin.products.index')->with('success', 'Produk diperbarui.');
    }

    /** Penyesuaian stok manual (restock). Hanya menambah `stock`. */
    public function adjustStock(Request $request, Product $product)
    {
        $data = $request->validate(['stock' => 'required|integer|min:0']);
        $product->update(['stock' => $data['stock']]);
        $this->flushCache();
        return back()->with('success', 'Stok diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->update(['is_active' => false]); // soft disable, bukan hard delete
        $this->flushCache();
        return back()->with('success', 'Produk dinonaktifkan.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'category_id'      => 'nullable|exists:categories,id',
            'name'             => 'required|string|max:180',
            'sku'              => 'nullable|string|max:60',
            'short_description'=> 'nullable|string|max:300',
            'description'      => 'nullable|string',
            'price'            => 'required|integer|min:0',
            'compare_at_price' => 'nullable|integer|min:0',
            'stock'            => 'required|integer|min:0',
            'weight'           => 'required|integer|min:1',
            'is_active'        => 'boolean',
            'is_featured'      => 'boolean',
        ]);
    }

    private function handleImages(Request $request, Product $product): void
    {
        $request->validate([
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($request->hasFile('images')) {
            $sort = $product->images()->max('sort_order') ?? 0;
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $product->images()->create(['path' => $path, 'sort_order' => ++$sort]);
            }
        }
    }

    private function flushCache(): void
    {
        Cache::forget('home:new_products');
        Cache::forget('home:popular_cats');
        Cache::forget('home:categories');
    }
}
