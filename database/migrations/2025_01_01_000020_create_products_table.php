<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->nullable()->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            // Harga disimpan integer (rupiah, tanpa desimal) untuk presisi & kecepatan.
            $table->unsignedBigInteger('price');
            $table->unsignedBigInteger('compare_at_price')->nullable(); // harga coret

            // === STOK: pola yang aman dari race condition ===
            // stock      = stok fisik total
            // reserved   = jumlah yang sedang di-hold (order pending belum bayar/konfirmasi)
            // tersedia   = stock - reserved  (dihitung, bukan kolom)
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('reserved')->default(0);

            $table->unsignedInteger('weight')->default(1000); // gram, untuk ongkir
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->decimal('rating', 2, 1)->default(0);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedBigInteger('sold_count')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'category_id']);
            $table->index('is_featured');
            $table->fullText(['name', 'short_description']); // pencarian katalog
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
