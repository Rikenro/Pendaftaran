<?php

namespace Database\Seeders;

use App\Models\UnitKerja;
use Illuminate\Database\Seeder;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            'Keperawatan',
            'Farmasi',
            'IT & Sistem',
            'Administrasi',
            'Rekam Medis',
            'Laboratorium',
            'Gizi',
            'Radiologi',
        ];

        foreach ($units as $nama) {
            UnitKerja::firstOrCreate(
                ['nama' => $nama],
                ['kapasitas' => 15, 'aktif' => true]
            );
        }
    }
}
