<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class HariLibur extends Model
{
    protected $table = 'hari_libur';

    protected $fillable = ['tanggal', 'keterangan'];

    protected $casts = ['tanggal' => 'date'];

    /**
     * Cek apakah suatu tanggal adalah hari libur nasional.
     */
    public static function isHoliday(Carbon|string $date): bool
    {
        $d = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();
        return static::where('tanggal', $d)->exists();
    }

    /**
     * Hitung total hari kerja (Senin–Jumat, tidak termasuk hari libur)
     * antara dua tanggal (inklusif).
     */
    public static function hitungHariKerja(Carbon|string $mulai, Carbon|string $selesai): int
    {
        $start  = ($mulai instanceof Carbon)   ? $mulai->copy()->startOfDay()   : Carbon::parse($mulai)->startOfDay();
        $end    = ($selesai instanceof Carbon) ? $selesai->copy()->startOfDay() : Carbon::parse($selesai)->startOfDay();

        if ($start->gt($end)) {
            return 0;
        }

        // Ambil semua tanggal libur dalam rentang sebagai array string
        $holidays = static::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->pluck('tanggal')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        $count   = 0;
        $current = $start->copy();

        while ($current->lte($end)) {
            // Senin(1) sampai Jumat(5)
            if ($current->isWeekday() && !in_array($current->toDateString(), $holidays)) {
                $count++;
            }
            $current->addDay();
        }

        return $count;
    }
}
