<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifMagangSeeder extends Seeder
{
    /**
     * Tarif magang per hari kerja berdasarkan tingkat pendidikan.
     * Key harus sama persis dengan nilai yang disimpan di tabel pendaftaran.tingkat_pendidikan.
     */
    public function run(): void
    {
        $tarif = [
            ['tingkat_pendidikan' => 'SMA/SMK',        'tarif_per_hari' => 5000],
            ['tingkat_pendidikan' => 'Diploma I-III',   'tarif_per_hari' => 7500],
            ['tingkat_pendidikan' => 'Diploma IV/S1',   'tarif_per_hari' => 10000],
            ['tingkat_pendidikan' => 'S2',              'tarif_per_hari' => 20000],
            ['tingkat_pendidikan' => 'S3',              'tarif_per_hari' => 30000],
        ];

        foreach ($tarif as $row) {
            DB::table('tarif_magang')->updateOrInsert(
                ['tingkat_pendidikan' => $row['tingkat_pendidikan']],
                array_merge($row, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
