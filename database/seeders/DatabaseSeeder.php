<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === Admin & contoh customer ===
        User::updateOrCreate(['email' => 'admin@nivico.test'], [
            'name' => 'Administrator NIVICO',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'customer@nivico.test'], [
            'name' => 'Pelanggan Demo',
            'phone' => '081200000000',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // === Kategori (sesuai prototype) ===
        $cats = [
            'Kabel & Kawat', 'Microphone', 'Adaptor & Charger', 'Baterai',
            'Tools', 'Audio', 'Lampu & LED', 'Rumah Tangga', 'Lainnya',
        ];
        $catModels = [];
        foreach ($cats as $i => $name) {
            $catModels[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $i, 'is_active' => true]
            );
        }

        // === Produk (dari data prototype) ===
        $products = [
            ['Dynamic Microphone Pro 318', 55250, 'Microphone', 'https://images.unsplash.com/photo-1590602847861-f357a9332bbc?auto=format&fit=crop&w=500&q=80'],
            ['Power Adaptor 12V 2A Universal', 120000, 'Adaptor & Charger', 'https://images.unsplash.com/photo-1601524909162-ae8725290836?auto=format&fit=crop&w=500&q=80'],
            ['Baterai Alkaline AA Pack 4 Pcs', 27500, 'Baterai', 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=500&q=80'],
            ['Kabel Listrik NYM 3x1.5 10 Meter', 98000, 'Kabel & Kawat', 'https://images.unsplash.com/photo-1583863788434-e58a36330cf0?auto=format&fit=crop&w=500&q=80'],
            ['Klem Kabel Round Cable Clip', 7500, 'Tools', 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=500&q=80'],
            ['Kabel Power IEC C13 1.5 Meter', 22000, 'Kabel & Kawat', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=500&q=80'],
        ];

        foreach ($products as $i => [$name, $price, $catName, $img]) {
            $product = Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'category_id' => $catModels[$catName]->id,
                    'name' => $name,
                    'short_description' => 'Produk elektronik NIVICO berkualitas, bergaransi toko, siap kirim.',
                    'description' => 'Barang siap kirim, bergaransi toko, packing aman, dan bisa diproses melalui ekspedisi pilihan. Cocok untuk kebutuhan elektronik harian dengan harga kompetitif.',
                    'price' => $price,
                    'stock' => 50,
                    'reserved' => 0,
                    'weight' => 500,
                    'is_active' => true,
                    'is_featured' => $i < 4,
                    'rating' => 4.8,
                    'reviews_count' => 120 - $i * 14,
                    'sold_count' => 100 - $i * 10,
                ]
            );

            if ($product->images()->count() === 0) {
                ProductImage::create(['product_id' => $product->id, 'path' => $img, 'sort_order' => 0]);
            }
        }
    }
}
