<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Tambah kolom unit_kerja_id ke tabel pendaftaran ──────────────
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->unsignedBigInteger('unit_kerja_id')->nullable()->after('divisi');
            $table->foreign('unit_kerja_id')
                  ->references('id')
                  ->on('unit_kerja')
                  ->nullOnDelete();
        });

        // ── 2. Isi unit_kerja_id dari kolom divisi yang ada ─────────────────
        // Cocokkan nama unit_kerja (case-insensitive) dengan nilai divisi
        $units = DB::table('unit_kerja')->get(['id', 'nama']);

        foreach ($units as $unit) {
            // Hitung kemungkinan format lama (kebab lowercase): "IT & Sistem" -> "it---sistem"
            $kebab = strtolower(preg_replace('/[^a-z]/i', '-', $unit->nama));
            // Juga coba nama asli lowercase: "farmasi"
            $lower = strtolower($unit->nama);

            DB::table('pendaftaran')
                ->where(function ($q) use ($unit, $kebab, $lower) {
                    $q->where('divisi', $unit->nama)          // exact match
                      ->orWhere('divisi', $lower)              // lowercase
                      ->orWhere('divisi', $kebab);             // kebab format lama
                })
                ->update(['unit_kerja_id' => $unit->id]);
        }

        // ── 3. Tambah kolom unit_kerja_id ke tabel peserta ──────────────────
        Schema::table('peserta', function (Blueprint $table) {
            $table->unsignedBigInteger('unit_kerja_id')->nullable()->after('divisi');
            $table->foreign('unit_kerja_id')
                  ->references('id')
                  ->on('unit_kerja')
                  ->nullOnDelete();
        });

        // ── 4. Isi unit_kerja_id di peserta dari divisi ──────────────────────
        foreach ($units as $unit) {
            $kebab = strtolower(preg_replace('/[^a-z]/i', '-', $unit->nama));
            $lower = strtolower($unit->nama);

            DB::table('peserta')
                ->where(function ($q) use ($unit, $kebab, $lower) {
                    $q->where('divisi', $unit->nama)
                      ->orWhere('divisi', $lower)
                      ->orWhere('divisi', $kebab);
                })
                ->update(['unit_kerja_id' => $unit->id]);
        }
    }

    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn('unit_kerja_id');
        });

        Schema::table('peserta', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn('unit_kerja_id');
        });
    }
};
