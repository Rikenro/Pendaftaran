<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('tracking');
    }

    public function cekStatus(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Ambil semua pendaftaran email ini, diurutkan terbaru duluan
        $semua = Pendaftaran::with('peserta.pembimbing', 'pembayaran')
            ->where('email', $request->email)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($semua->isEmpty()) {
            return back()->with('error', 'Tidak ditemukan pendaftaran dengan email tersebut.')
                         ->withInput();
        }

        // Selalu tampilkan hanya 1 pendaftaran TERBARU:
        // - Jika sudah selesai dan belum daftar ulang  → tampil status selesai
        // - Jika sudah selesai lalu daftar ulang lagi  → tampil pendaftaran baru (terbaru)
        $p = $semua->first();

        $pembimbing = $p->peserta?->pembimbing;
        $pembayaran = $p->pembayaran;

        $results = [[
            'id'                 => $p->id,
            'nama'               => $p->nama,
            'nim'                => $p->nim,
            'email'              => $p->email,
            'status'             => $p->status,
            'divisi'             => $p->divisi,
            'asal'               => $p->asal,
            'jurusan'            => $p->jurusan,
            'tanggal_mulai'      => $p->tanggal_mulai?->format('Y-m-d'),
            'tanggal_selesai'    => $p->tanggal_selesai?->format('Y-m-d'),
            'created_at'         => $p->created_at?->format('Y-m-d'),
            'hari_kerja'         => $p->hari_kerja,
            'biaya'              => $p->biaya,
            'tingkat_pendidikan' => $p->tingkat_pendidikan,
            'alasan_penolakan'   => $p->alasan_penolakan,
            'pembimbing' => $pembimbing ? [
                'nama'       => $pembimbing->nama,
                'unit_kerja' => $pembimbing->unit_kerja,
                'no_telepon' => $pembimbing->no_telepon,
            ] : null,
            'pembayaran' => $pembayaran ? [
                'id'               => $pembayaran->id,
                'status'           => $pembayaran->status,
                'status_label'     => $pembayaran->status_label,
                'amount'           => $pembayaran->amount,
                'paid_at'          => $pembayaran->paid_at?->format('d M Y H:i'),
                'payment_type'     => $pembayaran->payment_type,
                'snap_token'       => $pembayaran->snap_token,
                'bukti_pembayaran' => $pembayaran->bukti_pembayaran,
                'rejection_note'   => $pembayaran->rejection_note,
            ] : null,
        ]];

        return back()->with('results', $results)->withInput();
    }
}
