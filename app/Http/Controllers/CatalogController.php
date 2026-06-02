<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CatalogController extends Controller
{
    /** Halaman beranda: hero, kategori, produk terbaru, populer. */
    public function home()
    {
        // Cache ringan untuk tahan banyak pengunjung; invalidasi saat produk diubah.
        $categories = Cache::remember('home:categories', now()->addMinutes(30),
            fn () => Category::active()->orderBy('sort_order')->take(9)->get()
        );

        $newProducts = Cache::remember('home:new_products', now()->addMinutes(10),
            fn () => Product::active()->with('images')
                ->latest()->take(12)->get()
        );

        $popularCategories = Cache::remember('home:popular_cats', now()->addMinutes(30),
            fn () => Category::active()->withCount('products')
                ->orderByDesc('products_count')->take(8)->get()
        );

        return view('pages.home', compact('categories', 'newProducts', 'popularCategories'));
    }

    /** Listing produk + filter kategori + pencarian + pagination. */
    public function products(Request $request)
    {
        $query = Product::active()->with('images');

        if ($request->filled('category')) {
            $category = Category::where('slug', $request->string('category'))->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        if ($request->filled('q')) {
            $keyword = $request->string('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('short_description', 'like', "%{$keyword}%");
            });
        }

        $sort = $request->string('sort', 'latest')->toString();
        match ($sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'popular'    => $query->orderByDesc('sold_count'),
            default      => $query->latest(),
        };

        $products = $query->paginate(18)->withQueryString();
        $categories = Category::active()->orderBy('sort_order')->get();

        return view('pages.products', compact('products', 'categories'));
    }

    /** Detail produk. */
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('images', 'category');

        $related = Product::active()->with('images')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(6)->get();

        return view('pages.detail', compact('product', 'related'));
    }
}
