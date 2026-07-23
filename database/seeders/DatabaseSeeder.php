<?php

namespace Database\Seeders;

use App\Models\Pembimbing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@rsjtampan.go.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Pembimbing default
        $pb1User = User::create([
            'name'     => 'Dr. Siti Rahayu',
            'email'    => 'pembimbing@rsjtampan.go.id',
            'password' => Hash::make('password'),
            'role'     => 'pembimbing',
        ]);
        Pembimbing::create([
            'user_id'    => $pb1User->id,
            'nama'       => 'Dr. Siti Rahayu',
            'unit_kerja' => 'Keperawatan',
            'no_telepon' => '081234000001',
        ]);

        // Pembimbing kedua
        $pb2User = User::create([
            'name'     => 'Dr. Budi Santoso',
            'email'    => 'budi@rsjtampan.go.id',
            'password' => Hash::make('password'),
            'role'     => 'pembimbing',
        ]);
        Pembimbing::create([
            'user_id'    => $pb2User->id,
            'nama'       => 'Dr. Budi Santoso',
            'unit_kerja' => 'Farmasi',
            'no_telepon' => '081234000002',
        ]);
        // Tarif magang berdasarkan tingkat pendidikan
        $this->call(TarifMagangSeeder::class);

        // Unit kerja & kapasitas slot
        $this->call(UnitKerjaSeeder::class);

    }
}
