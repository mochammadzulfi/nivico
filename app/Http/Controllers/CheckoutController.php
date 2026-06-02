<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private CheckoutService $checkout,
        private RajaOngkirService $rajaOngkir,
    ) {}

    public function index()
    {
        $lines = $this->cart->detailed();
        if ($lines->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = $this->cart->subtotal();
        $weight = $this->cart->totalWeight();

        return view('pages.checkout', [
            'lines' => $lines,
            'subtotal' => $subtotal,
            'weight' => $weight,
            'roConfigured' => $this->rajaOngkir->isConfigured(),
        ]);
    }

    /** AJAX: cari wilayah tujuan (autocomplete). */
    public function searchDestination(Request $request)
    {
        $request->validate(['q' => 'required|string|min:3|max:100']);
        return response()->json(
            $this->rajaOngkir->searchDestination($request->string('q')->toString())
        );
    }

    /** AJAX: hitung ongkir berdasarkan tujuan + berat keranjang. */
    public function calculateShipping(Request $request)
    {
        $request->validate(['destination_id' => 'required|string']);

        $weight = $this->cart->totalWeight();
        if ($weight <= 0) {
            return response()->json(['error' => 'Keranjang kosong.'], 422);
        }

        $options = $this->rajaOngkir->calculateCost(
            $request->string('destination_id')->toString(),
            $weight
        );

        return response()->json(['options' => $options, 'weight' => $weight]);
    }

    /** Submit order. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'        => 'required|string|max:120',
            'customer_phone'       => 'required|string|max:20',
            'customer_email'       => 'nullable|email|max:120',
            'shipping_address'     => 'required|string|max:500',
            'shipping_city'        => 'required|string|max:120',
            'shipping_province'    => 'nullable|string|max:120',
            'shipping_postal_code' => 'nullable|string|max:10',
            'destination_id'       => 'nullable|string|max:30',
            // pilihan kurir (datang dari hasil hitung ongkir; tetap divalidasi)
            'courier'              => 'nullable|string|max:30',
            'service'              => 'nullable|string|max:60',
            'shipping_cost'        => 'required|integer|min:0',
            'etd'                  => 'nullable|string|max:30',
        ]);

        $shippingChoice = [
            'courier'     => $data['courier'] ?? null,
            'service'     => $data['service'] ?? null,
            'description' => null,
            'cost'        => (int) $data['shipping_cost'],
            'etd'         => $data['etd'] ?? null,
        ];

        try {
            $order = $this->checkout->place(
                shipping: $data,
                shippingChoice: $shippingChoice,
                userId: auth()->id(),
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $this->cart->clear();

        return redirect()
            ->route('orders.show', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }
}
