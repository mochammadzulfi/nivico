<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $lines = $this->cart->detailed();
        $subtotal = $this->cart->subtotal();
        return view('pages.cart', compact('lines', 'subtotal'));
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        $qty = (int) $request->input('qty', 1);
        $qty = max(1, $qty);

        // Cek ketersediaan sebelum menambah (UX; kepastian tetap saat checkout).
        if ($qty > $product->available_stock) {
            return back()->with('error', "Stok {$product->name} tidak mencukupi.");
        }

        $this->cart->add($product->id, $qty);

        if ($request->expectsJson()) {
            return response()->json([
                'count' => $this->cart->count(),
                'message' => 'Produk ditambahkan ke keranjang.',
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product)
    {
        $qty = (int) $request->input('qty', 1);

        if ($qty > 0 && $qty > $product->available_stock) {
            return back()->with('error', "Stok {$product->name} tidak mencukupi.");
        }

        $this->cart->update($product->id, $qty);
        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Product $product)
    {
        $this->cart->remove($product->id);
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
