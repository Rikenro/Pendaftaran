<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    protected $table = 'unit_kerja';

    protected $fillable = ['nama', 'kapasitas', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    // ── Scope ─────────────────────────────────────────────────────────────────

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // ── Relasi ────────────────────────────────────────────────────────────────

    /** Semua pendaftaran yang memilih unit ini */
    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'unit_kerja_id');
    }

    /** Semua peserta aktif di unit ini */
    public function pesertas()
    {
        return $this->hasMany(Peserta::class, 'unit_kerja_id');
    }

    // ── Helper ────────────────────────────────────────────────────────────────

    /**
     * Jumlah peserta yang sedang aktif magang (status accepted)
     * Menggunakan FK unit_kerja_id jika tersedia, fallback ke nama divisi.
     */
    public function jumlahAktif(): int
    {
        return Pendaftaran::where('unit_kerja_id', $this->id)
            ->where('status', 'accepted')
            ->count();
    }

    /** Apakah slot sudah penuh? */
    public function isPenuh(): bool
    {
        return $this->jumlahAktif() >= $this->kapasitas;
    }

    /** Sisa slot tersedia */
    public function sisaSlot(): int
    {
        return max(0, $this->kapasitas - $this->jumlahAktif());
    }
}
