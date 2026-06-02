<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/produk', [CatalogController::class, 'products'])->name('products.index');
Route::get('/produk/{product}', [CatalogController::class, 'show'])->name('products.show');

// Keranjang (session-based)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::middleware('throttle:shipping')->group(function () {
    Route::get('/checkout/cari-tujuan', [CheckoutController::class, 'searchDestination'])->name('checkout.destination');
    Route::post('/checkout/ongkir', [CheckoutController::class, 'calculateShipping'])->name('checkout.shipping');
});
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:checkout')->name('checkout.store');

// Order (akses via order_number, guest diizinkan untuk order tanpa user)
Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/pesanan/{order}/konfirmasi', [OrderController::class, 'confirmPayment'])->name('orders.confirm');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Riwayat pesanan user login
Route::middleware('auth')->group(function () {
    Route::get('/akun/pesanan', [OrderController::class, 'index'])->name('orders.index');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Produk
    Route::get('/produk', [ProductAdminController::class, 'index'])->name('products.index');
    Route::get('/produk/baru', [ProductAdminController::class, 'create'])->name('products.create');
    Route::post('/produk', [ProductAdminController::class, 'store'])->name('products.store');
    Route::get('/produk/{product}/edit', [ProductAdminController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{product}', [ProductAdminController::class, 'update'])->name('products.update');
    Route::patch('/produk/{product}/stok', [ProductAdminController::class, 'adjustStock'])->name('products.stock');
    Route::delete('/produk/{product}', [ProductAdminController::class, 'destroy'])->name('products.destroy');

    // Order
    Route::get('/pesanan', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.status');

    // Konfirmasi pembayaran
    Route::get('/bukti/{confirmation}', [OrderAdminController::class, 'proof'])->name('payment.proof');
    Route::post('/bukti/{confirmation}/approve', [OrderAdminController::class, 'approvePayment'])->name('payment.approve');
    Route::post('/bukti/{confirmation}/reject', [OrderAdminController::class, 'rejectPayment'])->name('payment.reject');
});
