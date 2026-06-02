<?php

namespace App\Providers;

use App\Services\CartService;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // CartService singleton agar konsisten dalam satu request.
        $this->app->singleton(CartService::class, fn () => new CartService());
    }

    public function boot(): void
    {
        // Rate limiter untuk endpoint sensitif.
        RateLimiter::for('login', fn (Request $r) =>
            Limit::perMinute(5)->by($r->ip()));

        RateLimiter::for('checkout', fn (Request $r) =>
            Limit::perMinute(10)->by($r->ip()));

        RateLimiter::for('shipping', fn (Request $r) =>
            Limit::perMinute(30)->by($r->ip()));

        // Bagikan jumlah item keranjang ke semua view (badge header).
        View::composer('*', function ($view) {
            $view->with('cartCount', app(CartService::class)->count());
        });
    }
}
