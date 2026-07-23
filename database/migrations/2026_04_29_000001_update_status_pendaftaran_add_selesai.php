<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah kolom status pada tabel pendaftaran menjadi ENUM dengan nilai tambahan 'selesai'.
     * Ubah kolom tingkat_pendidikan menjadi ENUM dengan nilai yang valid.
     */
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            // Ubah status menjadi ENUM dengan nilai lengkap termasuk 'selesai'
            $table->enum('status', ['pending', 'accepted', 'rejected', 'selesai'])
                  ->default('pending')
                  ->change();

            // Ubah tingkat_pendidikan menjadi ENUM
            $table->enum('tingkat_pendidikan', [
                'SMA/SMK',
                'Diploma I-III',
                'Diploma IV/S1',
                'S2',
                'S3',
            ])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            // Kembalikan status ke ENUM tanpa 'selesai'
            $table->enum('status', ['pending', 'accepted', 'rejected'])
                  ->default('pending')
                  ->change();

            // Kembalikan tingkat_pendidikan ke string
            $table->string('tingkat_pendidikan')->nullable()->change();
        });
    }
};

