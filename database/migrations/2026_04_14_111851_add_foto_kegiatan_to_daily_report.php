<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('daily_report', function (Blueprint $table) {
            $table->string('foto_kegiatan')->nullable()->after('deskripsi_kegiatan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_report', function (Blueprint $table) {
            $table->dropColumn('foto_kegiatan');
        });
    }
};
