<?php

namespace App\Models;

use App\Models\HariLibur;
use App\Models\TarifMagang;
use App\Models\UnitKerja;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'user_id',
        'nama', 'email', 'no_telepon', 'nim', 'jurusan', 'tingkat_pendidikan',
        'asal', 'divisi', 'unit_kerja_id', 'tanggal_mulai', 'tanggal_selesai',
        'dokumen_path', 'ktm_ktp_path', 'status', 'hari_kerja', 'biaya',
        'alasan_penolakan',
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

    // Relasi ke unit kerja
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    /**
     * Accessor: $pendaftaran->divisi — ambil dari unit_kerja.nama jika sudah dilink,
     * fallback ke kolom divisi lama agar backward compatible.
     */
    public function getDivisiAttribute(): ?string
    {
        return $this->unitKerja?->nama ?? $this->attributes['divisi'] ?? null;
    }

    /**
     * Mutator: menyimpan divisi ke kolom divisi dan lookup unit_kerja_id otomatis.
     */
    public function setDivisiAttribute(string $value): void
    {
        $this->attributes['divisi'] = $value;
        $unit = UnitKerja::where('nama', $value)->first();
        $this->attributes['unit_kerja_id'] = $unit?->id;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'Pending',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            'selesai'  => 'Selesai',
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
