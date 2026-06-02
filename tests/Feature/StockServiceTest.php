<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_reserve_mengurangi_stok_tersedia(): void
    {
        $p = Product::create([
            'name' => 'Tes', 'slug' => 'tes', 'price' => 1000,
            'stock' => 10, 'reserved' => 0, 'weight' => 100, 'is_active' => true,
        ]);

        app(StockService::class)->reserve([$p->id => 3]);

        $p->refresh();
        $this->assertSame(3, $p->reserved);
        $this->assertSame(7, $p->available_stock);
    }

    public function test_reserve_gagal_jika_melebihi_stok(): void
    {
        $p = Product::create([
            'name' => 'Tes', 'slug' => 'tes2', 'price' => 1000,
            'stock' => 2, 'reserved' => 0, 'weight' => 100, 'is_active' => true,
        ]);

        $this->expectException(\RuntimeException::class);
        app(StockService::class)->reserve([$p->id => 5]);
    }

    public function test_commit_memotong_stok_permanen(): void
    {
        $p = Product::create([
            'name' => 'Tes', 'slug' => 'tes3', 'price' => 1000,
            'stock' => 10, 'reserved' => 4, 'weight' => 100, 'is_active' => true,
        ]);

        app(StockService::class)->commit([$p->id => 4]);

        $p->refresh();
        $this->assertSame(6, $p->stock);
        $this->assertSame(0, $p->reserved);
        $this->assertSame(4, $p->sold_count);
    }
}
