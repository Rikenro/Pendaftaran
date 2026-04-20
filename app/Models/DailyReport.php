<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected $table = 'daily_report';

    protected $fillable = [
        'peserta_id', 'tanggal', 'judul', 'deskripsi_kegiatan', 'foto_kegiatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class);
    }
}
