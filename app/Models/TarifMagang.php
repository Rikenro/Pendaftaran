<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifMagang extends Model
{
    protected $table = 'tarif_magang';

    protected $fillable = ['tingkat_pendidikan', 'tarif_per_hari'];

    protected $casts = [
        'tarif_per_hari' => 'integer',
    ];

    /**
     * Tarif default jika tingkat pendidikan tidak ditemukan di tabel.
     */
    const DEFAULT_TARIF = 10000;

    /**
     * Lookup tarif per hari berdasarkan tingkat pendidikan.
     * Nilai 'tingkat_pendidikan' di tabel harus cocok dengan nilai
     * yang tersimpan di kolom peserta.tingkat_pendidikan.
     *
     * @param  string|null $tingkatPendidikan
     * @return int  tarif dalam rupiah per hari kerja
     */
    public static function getTarif(?string $tingkatPendidikan): int
    {
        if (empty($tingkatPendidikan)) {
            return self::DEFAULT_TARIF;
        }

        $record = self::where('tingkat_pendidikan', $tingkatPendidikan)->first();

        return $record ? (int) $record->tarif_per_hari : self::DEFAULT_TARIF;
    }
}
