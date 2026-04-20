<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';

    protected $fillable = [
        'pendaftaran_id', 'user_id', 'pembimbing_id',
        'nama', 'email', 'nim', 'divisi', 'asal', 'jurusan',
        'tanggal_mulai', 'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Relasi balik ke pendaftaran (many-to-one / belongsTo)
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pembimbing()
    {
        return $this->belongsTo(Pembimbing::class);
    }

    public function absensi()
    {
        return $this->hasMany(Absensi::class);
    }

    public function dailyReports()
    {
        return $this->hasMany(DailyReport::class);
    }
}
