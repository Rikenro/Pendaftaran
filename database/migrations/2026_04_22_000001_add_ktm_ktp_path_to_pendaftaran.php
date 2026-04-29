<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            // Kolom dokumen_path sudah ada (surat pengantar)
            // Tambah kolom baru untuk KTM/KTP
            $table->string('ktm_ktp_path')->nullable()->after('dokumen_path');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn('ktm_ktp_path');
        });
    }
};
