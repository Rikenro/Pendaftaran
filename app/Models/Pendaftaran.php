<?php

namespace App\Models;

use App\Models\HariLibur;
use App\Models\TarifMagang;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'user_id',
        'nama', 'email', 'no_telepon', 'nim', 'jurusan', 'tingkat_pendidikan',
        'asal', 'divisi', 'tanggal_mulai', 'tanggal_selesai',
        'dokumen_path', 'ktm_ktp_path', 'status', 'hari_kerja', 'biaya',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'biaya'           => 'decimal:2',
    ];

    // ─── Relasi ──────────────────────────────────────────────────────────────

    // Relasi ke User yang mendaftar (opsional, ada jika pendaftar sudah punya akun)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke peserta yang dihasilkan dari pendaftaran ini (one-to-one)
    public function peserta()
    {
        return $this->hasOne(Peserta::class);
    }

    // Relasi ke pembayaran (satu pendaftaran satu pembayaran)
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'Pending',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            default    => ucfirst($this->status),
        };
    }

    /**
     * Hitung dan simpan hari kerja + biaya ke record ini.
     * Tarif per hari diambil dari tabel tarif_magang berdasarkan tingkat_pendidikan.
     * Dipanggil setelah create/update tanggal_mulai/tanggal_selesai.
     */
    public function hitungDanSimpanBiaya(): void
    {
        $tarif     = TarifMagang::getTarif($this->tingkat_pendidikan);
        $hariKerja = HariLibur::hitungHariKerja($this->tanggal_mulai, $this->tanggal_selesai);
        $this->update([
            'hari_kerja' => $hariKerja,
            'biaya'      => $hariKerja * $tarif,
        ]);
    }
}
