<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom rejection_note
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->text('rejection_note')->nullable()->after('bukti_pembayaran');
        });

        // Tambah 'rejected' ke enum status
        DB::statement("ALTER TABLE pembayaran MODIFY COLUMN status ENUM('pending','paid','failed','cancelled','rejected') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn('rejection_note');
        });

        DB::statement("ALTER TABLE pembayaran MODIFY COLUMN status ENUM('pending','paid','failed','cancelled') NOT NULL DEFAULT 'pending'");
    }
};
