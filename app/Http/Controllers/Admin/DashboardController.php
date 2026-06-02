<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_payment' => Order::where('status', 'awaiting_confirmation')->count(),
            'paid'            => Order::where('status', 'paid')->count(),
            'today_orders'    => Order::whereDate('created_at', today())->count(),
            'low_stock'       => Product::whereColumn('stock', '<=', 'reserved')
                                    ->orWhere('stock', '<=', 5)->count(),
            'revenue_month'   => Order::whereIn('status', ['paid','processing','shipped','completed'])
                                    ->whereMonth('paid_at', now()->month)
                                    ->sum('grand_total'),
        ];

        $recentOrders = Order::latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
