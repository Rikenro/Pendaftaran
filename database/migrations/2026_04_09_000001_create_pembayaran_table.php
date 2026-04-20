<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('order_id')->unique(); // ID unik transaksi
            $table->decimal('amount', 12, 2);     // nominal pembayaran
            $table->enum('status', ['pending', 'paid', 'failed', 'cancelled'])->default('pending');
            $table->text('snap_token')->nullable();          // Midtrans Snap token
            $table->string('payment_type')->nullable();      // metode bayar dari Midtrans
            $table->json('midtrans_response')->nullable();   // raw response Midtrans
            $table->string('bukti_pembayaran')->nullable();  // path file bukti transfer upload
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
