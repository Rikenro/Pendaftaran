<?php

namespace App\Http\Controllers;

use App\Models\HariLibur;
use App\Models\Pendaftaran;
use App\Models\TarifMagang;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function index()
    {
        // Ambil semua unit kerja aktif dari database
        $units = UnitKerja::aktif()->orderBy('nama')->get();

        // Hitung peserta aktif per unit kerja menggunakan FK (unit_kerja_id)
        $aktifPerId = Pendaftaran::where('status', 'accepted')
            ->whereNotNull('unit_kerja_id')
            ->selectRaw('unit_kerja_id, COUNT(*) as jumlah')
            ->groupBy('unit_kerja_id')
            ->pluck('jumlah', 'unit_kerja_id')
            ->toArray();

        // Bangun array slot
        $slotDivisi = [];
        foreach ($units as $unit) {
            $terisi = $aktifPerId[$unit->id] ?? 0;
            $slotDivisi[$unit->nama] = [
                'terisi'    => $terisi,
                'kapasitas' => $unit->kapasitas,
                'penuh'     => $terisi >= $unit->kapasitas,
            ];
        }

        return view('daftar', compact('slotDivisi', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'peserta'                              => 'required|array|min:1',
            'peserta.*.nama'                       => 'required|string|max:255',
            'peserta.*.nim'                        => 'required|string|max:50',
            'peserta.*.email'                      => 'required|email',
            'peserta.*.no_hp'                      => 'required|string|max:20',
            'peserta.*.divisi'                     => 'required|string',
            'peserta.*.institusi'                  => 'required|string|max:255',
            'peserta.*.jurusan'                    => 'required|string|max:255',
            'peserta.*.tingkat_pendidikan'         => 'required|string',
            'peserta.*.periode_mulai'              => 'required|date',
            'peserta.*.periode_selesai'            => 'required|date|after_or_equal:peserta.*.periode_mulai',
            'peserta.*.surat_pengantar.*'          => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'peserta.*.ktm_ktp.*'                  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $pesertaData = $request->input('peserta');
        $files       = $request->file('peserta', []);
        $created     = 0;
        $errors      = [];

        foreach ($pesertaData as $idx => $data) {

            // ── CEGAH PENDAFTARAN GANDA YANG BERMASALAH ───────────────────
            $konflik = Pendaftaran::where(function ($q) use ($data) {
                    $q->where('email', $data['email'])
                      ->orWhere('nim', $data['nim']);
                })
                ->where(function ($q) {
                    // Ada pendaftaran pending ATAU magang aktif yang belum selesai
                    $today = now()->toDateString();
                    $q->where('status', 'pending')
                      ->orWhere(function ($q2) use ($today) {
                          $q2->where('status', 'accepted')
                             ->where('tanggal_selesai', '>=', $today);
                      });
                })
                ->exists();

            if ($konflik) {
                $errors[] = "Peserta #{$data['nim']} ({$data['nama']}) masih memiliki pendaftaran aktif atau sedang dalam proses review. Tidak dapat mendaftar ulang.";
                continue;
            }

            // ── UPLOAD SURAT PENGANTAR ──────────────────────────────────────
            $dokumenPath = null;
            if (isset($files[$idx]['surat_pengantar']) && is_array($files[$idx]['surat_pengantar'])) {
                $uploadedPaths = [];
                foreach ($files[$idx]['surat_pengantar'] as $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('surat_pengantar', 'public');
                        $uploadedPaths[] = $path;
                    }
                }
                $dokumenPath = implode(',', $uploadedPaths);
            }

            // ── UPLOAD KTM / KTP ───────────────────────────────────────────
            $ktmKtpPath = null;
            if (isset($files[$idx]['ktm_ktp']) && is_array($files[$idx]['ktm_ktp'])) {
                $uploadedPaths = [];
                foreach ($files[$idx]['ktm_ktp'] as $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('ktm_ktp', 'public');
                        $uploadedPaths[] = $path;
                    }
                }
                $ktmKtpPath = implode(',', $uploadedPaths);
            }

            // ── SIMPAN PENDAFTARAN ─────────────────────────────────────────
            $pendaftaran = Pendaftaran::create([
                'user_id'            => auth()->id(), // null jika tidak login
                'nama'               => $data['nama'],
                'email'              => $data['email'],
                'no_telepon'         => $data['no_hp'],
                'nim'                => $data['nim'],
                'jurusan'            => $data['jurusan'],
                'tingkat_pendidikan' => $data['tingkat_pendidikan'],
                'asal'               => $data['institusi'],
                'divisi'             => $data['divisi'],
                'tanggal_mulai'      => $data['periode_mulai'],
                'tanggal_selesai'    => $data['periode_selesai'],
                'dokumen_path'       => $dokumenPath,
                'ktm_ktp_path'       => $ktmKtpPath,
                'status'             => 'pending',
            ]);

            // ── HITUNG HARI KERJA & BIAYA ──────────────────────────────────
            $pendaftaran->hitungDanSimpanBiaya();

            $created++;
        }

        if ($created === 0 && !empty($errors)) {
            return redirect()->route('tracking')
                ->with('error', implode(' | ', $errors));
        }

        $msg = $created . ' pendaftaran berhasil dikirim! Admin akan meninjau dalam 2×24 jam kerja.';
        if (!empty($errors)) {
            $msg .= ' Catatan: ' . implode(' | ', $errors);
        }

        return redirect()->route('tracking')->with('success', $msg);
    }

    /**
     * Hitung estimasi hari kerja dan biaya tanpa menyimpan ke DB.
     * Dipakai oleh form pendaftaran via AJAX untuk preview biaya di modal konfirmasi.
     */
    public function hitungBiayaPreview(Request $request)
    {
        $request->validate([
            'tanggal_mulai'      => 'required|date',
            'tanggal_selesai'    => 'required|date|after_or_equal:tanggal_mulai',
            'tingkat_pendidikan' => 'nullable|string',
        ]);

        $hariKerja = HariLibur::hitungHariKerja(
            $request->tanggal_mulai,
            $request->tanggal_selesai
        );

        $tarif = TarifMagang::getTarif($request->tingkat_pendidikan);
        $biaya = $hariKerja * $tarif;

        return response()->json([
            'hari_kerja'  => $hariKerja,
            'tarif'       => $tarif,
            'biaya'       => $biaya,
            'biaya_fmt'   => 'Rp ' . number_format($biaya, 0, ',', '.'),
            'tarif_fmt'   => 'Rp ' . number_format($tarif, 0, ',', '.'),
        ]);
    }
}
