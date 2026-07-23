<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah kolom status dan tingkat_pendidikan pada tabel pendaftaran
     * menjadi tipe ENUM yang proper untuk MySQL.
     */
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            // Ubah status menjadi ENUM dengan empat nilai valid
            $table->enum('status', ['pending', 'accepted', 'rejected', 'selesai'])
                  ->default('pending')
                  ->change();

            // Ubah tingkat_pendidikan menjadi ENUM sesuai pilihan form pendaftaran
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
            $table->string('status')->default('pending')->change();
            $table->string('tingkat_pendidikan')->nullable()->change();
        });
    }
};
