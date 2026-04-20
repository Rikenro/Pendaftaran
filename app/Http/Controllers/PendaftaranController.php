<?php

namespace App\Http\Controllers;

use App\Models\HariLibur;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'peserta'                          => 'required|array|min:1',
            'peserta.*.nama'                   => 'required|string|max:255',
            'peserta.*.nim'                    => 'required|string|max:50',
            'peserta.*.email'                  => 'required|email',
            'peserta.*.no_hp'                  => 'required|string|max:20',
            'peserta.*.divisi'                 => 'required|string',
            'peserta.*.institusi'              => 'required|string|max:255',
            'peserta.*.jurusan'                => 'required|string|max:255',
            'peserta.*.periode_mulai'          => 'required|date',
            'peserta.*.periode_selesai'        => 'required|date|after_or_equal:peserta.*.periode_mulai',
            'peserta.*.dokumen.*'              => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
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

            // ── UPLOAD DOKUMEN ─────────────────────────────────────────────
            $dokumenPath = null;
            if (isset($files[$idx]['dokumen']) && is_array($files[$idx]['dokumen'])) {
                $uploadedPaths = [];
                foreach ($files[$idx]['dokumen'] as $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('dokumen', 'public');
                        $uploadedPaths[] = $path;
                    }
                }
                $dokumenPath = implode(',', $uploadedPaths);
            }

            // ── SIMPAN PENDAFTARAN ─────────────────────────────────────────
            $pendaftaran = Pendaftaran::create([
                'user_id'         => auth()->id(), // null jika tidak login
                'nama'            => $data['nama'],
                'email'           => $data['email'],
                'no_telepon'      => $data['no_hp'],
                'nim'             => $data['nim'],
                'jurusan'         => $data['jurusan'],
                'asal'            => $data['institusi'],
                'divisi'          => $data['divisi'],
                'tanggal_mulai'   => $data['periode_mulai'],
                'tanggal_selesai' => $data['periode_selesai'],
                'dokumen_path'    => $dokumenPath,
                'status'          => 'pending',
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
}
