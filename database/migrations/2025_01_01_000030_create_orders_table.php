<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();           // INV/2026/0001
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Snapshot penerima (tidak ikut berubah jika profil user diubah)
            $table->string('customer_name');
            $table->string('customer_phone', 20);
            $table->string('customer_email')->nullable();
            $table->text('shipping_address');
            $table->string('shipping_city');
            $table->string('shipping_province')->nullable();
            $table->string('shipping_postal_code', 10)->nullable();
            $table->string('destination_id')->nullable();        // id wilayah rajaongkir

            // Pengiriman
            $table->string('courier')->nullable();               // jne
            $table->string('courier_service')->nullable();       // REG / YES
            $table->unsignedInteger('total_weight')->default(0); // gram
            $table->unsignedBigInteger('shipping_cost')->default(0);
            $table->string('tracking_number')->nullable();

            // Uang (integer rupiah)
            $table->unsignedBigInteger('subtotal')->default(0);
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('unique_code')->default(0); // kode unik transfer manual
            $table->unsignedBigInteger('grand_total')->default(0); // subtotal+ongkir-discount+unique_code

            // Pembayaran & status
            $table->enum('payment_method', ['manual_transfer', 'midtrans'])->default('manual_transfer');
            $table->string('bank_target')->nullable();           // BCA dll (snapshot)
            $table->enum('status', [
                'pending',          // baru dibuat, menunggu pembayaran (stok di-hold)
                'awaiting_confirmation', // bukti transfer diupload, menunggu admin
                'paid',             // dikonfirmasi admin, stok dipotong permanen
                'processing',       // sedang disiapkan
                'shipped',          // sudah dikirim
                'completed',        // selesai
                'cancelled',        // dibatalkan (stok di-release)
                'expired',          // kedaluwarsa belum bayar (stok di-release)
            ])->default('pending');

            $table->timestamp('hold_expires_at')->nullable();    // batas waktu hold stok
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['status', 'hold_expires_at']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            // Snapshot agar histori order tidak berubah saat produk diedit
            $table->string('product_name');
            $table->unsignedBigInteger('price');
            $table->unsignedInteger('qty');
            $table->unsignedInteger('weight')->default(0);
            $table->unsignedBigInteger('subtotal'); // price * qty
            $table->timestamps();
        });

        Schema::create('payment_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('bank_name')->nullable();      // bank pengirim
            $table->string('account_name')->nullable();   // nama pengirim
            $table->unsignedBigInteger('amount');         // nominal transfer
            $table->date('transfer_date')->nullable();
            $table->string('proof_path');                 // bukti (storage privat)
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_logs');
        Schema::dropIfExists('payment_confirmations');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
