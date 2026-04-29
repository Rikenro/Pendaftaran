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
        Schema::create('tarif_magang', function (Blueprint $table) {
            $table->id();
            $table->string('tingkat_pendidikan')->unique(); // e.g. 'SMA/SMK', 'Diploma I-III', 'Diploma IV/S1', 'S2', 'S3'
            $table->unsignedBigInteger('tarif_per_hari');   // tarif dalam rupiah per hari kerja
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarif_magang');
    }
};
