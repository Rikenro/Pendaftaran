<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $table = 'peserta';

    protected $fillable = [
        'pendaftaran_id', 'user_id', 'pembimbing_id',
        'nama', 'email', 'nim', 'divisi', 'unit_kerja_id', 'asal', 'jurusan',
        'tanggal_mulai', 'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    // ── Relasi ────────────────────────────────────────────────────────────────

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

    // Relasi ke unit kerja
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    /**
     * Accessor: $peserta->divisi — ambil dari unit_kerja.nama jika sudah dilink,
     * fallback ke kolom divisi lama agar backward compatible.
     */
    public function getDivisiAttribute(): ?string
    {
        return $this->unitKerja?->nama ?? $this->attributes['divisi'] ?? null;
    }

    /**
     * Mutator: simpan divisi ke kolom divisi dan set unit_kerja_id otomatis.
     */
    public function setDivisiAttribute(string $value): void
    {
        $this->attributes['divisi'] = $value;
        $unit = UnitKerja::where('nama', $value)->first();
        $this->attributes['unit_kerja_id'] = $unit?->id;
    }
}
