<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hari libur nasional Indonesia 2025 & 2026
        $hariLibur = [
            // 2025
            ['tanggal' => '2025-01-01', 'keterangan' => 'Tahun Baru 2025'],
            ['tanggal' => '2025-01-27', 'keterangan' => 'Isra Miraj Nabi Muhammad SAW'],
            ['tanggal' => '2025-01-29', 'keterangan' => 'Tahun Baru Imlek'],
            ['tanggal' => '2025-03-29', 'keterangan' => 'Hari Suci Nyepi'],
            ['tanggal' => '2025-03-28', 'keterangan' => 'Wafat Isa Al Masih'],
            ['tanggal' => '2025-03-30', 'keterangan' => 'Cuti Bersama Nyepi'],
            ['tanggal' => '2025-03-31', 'keterangan' => 'Idul Fitri 1446 H'],
            ['tanggal' => '2025-04-01', 'keterangan' => 'Idul Fitri 1446 H'],
            ['tanggal' => '2025-04-18', 'keterangan' => 'Wafat Isa Al Masih'],
            ['tanggal' => '2025-05-01', 'keterangan' => 'Hari Buruh Internasional'],
            ['tanggal' => '2025-05-12', 'keterangan' => 'Hari Raya Waisak'],
            ['tanggal' => '2025-05-29', 'keterangan' => 'Kenaikan Isa Al Masih'],
            ['tanggal' => '2025-06-01', 'keterangan' => 'Hari Lahir Pancasila'],
            ['tanggal' => '2025-06-06', 'keterangan' => 'Idul Adha 1446 H'],
            ['tanggal' => '2025-06-27', 'keterangan' => 'Tahun Baru Islam 1447 H'],
            ['tanggal' => '2025-08-17', 'keterangan' => 'HUT Kemerdekaan RI'],
            ['tanggal' => '2025-09-05', 'keterangan' => 'Maulid Nabi Muhammad SAW'],
            ['tanggal' => '2025-12-25', 'keterangan' => 'Hari Raya Natal'],
            ['tanggal' => '2025-12-26', 'keterangan' => 'Cuti Bersama Natal'],
            // 2026
            ['tanggal' => '2026-01-01', 'keterangan' => 'Tahun Baru 2026'],
            ['tanggal' => '2026-02-17', 'keterangan' => 'Tahun Baru Imlek'],
            ['tanggal' => '2026-03-03', 'keterangan' => 'Isra Miraj Nabi Muhammad SAW'],
            ['tanggal' => '2026-03-19', 'keterangan' => 'Hari Suci Nyepi'],
            ['tanggal' => '2026-04-03', 'keterangan' => 'Wafat Isa Al Masih'],
            ['tanggal' => '2026-03-20', 'keterangan' => 'Idul Fitri 1447 H'],
            ['tanggal' => '2026-03-21', 'keterangan' => 'Idul Fitri 1447 H'],
            ['tanggal' => '2026-05-14', 'keterangan' => 'Kenaikan Isa Al Masih'],
            ['tanggal' => '2026-05-01', 'keterangan' => 'Hari Buruh Internasional'],
            ['tanggal' => '2026-06-01', 'keterangan' => 'Hari Lahir Pancasila'],
            ['tanggal' => '2026-05-25', 'keterangan' => 'Hari Raya Waisak'],
            ['tanggal' => '2026-05-27', 'keterangan' => 'Idul Adha 1447 H'],
            ['tanggal' => '2026-06-16', 'keterangan' => 'Tahun Baru Islam 1448 H'],
            ['tanggal' => '2026-08-17', 'keterangan' => 'HUT Kemerdekaan RI'],
            ['tanggal' => '2026-08-25', 'keterangan' => 'Maulid Nabi Muhammad SAW'],
            ['tanggal' => '2026-12-25', 'keterangan' => 'Hari Raya Natal'],
        ];

        foreach ($hariLibur as $item) {
            DB::table('hari_libur')->insertOrIgnore(array_merge($item, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        DB::table('hari_libur')->truncate();
    }
};
