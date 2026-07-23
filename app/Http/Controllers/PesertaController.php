<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\DailyReport;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PesertaController extends Controller
{
    private function getPeserta()
    {
        // Ambil record peserta terbaru yang aktif milik user ini
        return Auth::user()->peserta()
            ->with('pendaftaran.pembayaran')
            ->latest()
            ->first();
    }

    public function dashboard()
    {
        $peserta = $this->getPeserta();
        if (!$peserta) {
            return redirect('/login')->with('error', 'Data peserta tidak ditemukan.');
        }

        $today = now()->toDateString();
        $tanggalMulai   = $peserta->tanggal_mulai instanceof \Carbon\Carbon
            ? $peserta->tanggal_mulai->toDateString()
            : \Carbon\Carbon::parse($peserta->tanggal_mulai)->toDateString();
        $tanggalSelesai = $peserta->tanggal_selesai instanceof \Carbon\Carbon
            ? $peserta->tanggal_selesai->toDateString()
            : \Carbon\Carbon::parse($peserta->tanggal_selesai)->toDateString();

        // Apakah magang belum dimulai?
        $magangBelumMulai = ($today < $tanggalMulai);

        // Apakah sudah selesai (dikonfirmasi pembimbing)?
        $statusPendaftaran = $peserta->pendaftaran?->status;
        $magangSelesai = ($statusPendaftaran === 'selesai');

        // Apakah ini hari terakhir dan sudah checkout? (notifikasi)
        $isHariTerakhir = ($today === $tanggalSelesai);

        $absensiHariIni = Absensi::where('peserta_id', $peserta->id)
            ->where('tanggal', $today)->first();

        // Cek apakah sudah checkout di hari terakhir
        $sudahCheckoutHariTerakhir = false;
        if ($isHariTerakhir && $absensiHariIni && $absensiHariIni->waktu_keluar) {
            $sudahCheckoutHariTerakhir = true;
        }

        $stats = [
            'total_hadir'  => Absensi::where('peserta_id', $peserta->id)->where('status', 'hadir')->count(),
            'total_izin'   => Absensi::where('peserta_id', $peserta->id)->where('status', 'izin')->count(),
            'total_laporan'=> DailyReport::where('peserta_id', $peserta->id)->count(),
        ];

        $laporanTerbaru = DailyReport::where('peserta_id', $peserta->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)->get();

        // Ambil data pembayaran untuk pendaftaran ini
        $pembayaran = $peserta->pendaftaran?->pembayaran;

        // Ambil SEMUA absensi peserta ini (untuk kalender — keyed by tanggal)
        $absensiJson = [];
        Absensi::where('peserta_id', $peserta->id)->get()->each(function ($a) use (&$absensiJson) {
            $tgl = $a->tanggal instanceof \Carbon\Carbon
                ? $a->tanggal->toDateString()
                : \Carbon\Carbon::parse($a->tanggal)->toDateString();
            $absensiJson[$tgl] = [
                'status'       => $a->status,
                'waktu_masuk'  => $a->waktu_masuk  ? substr($a->waktu_masuk,  0, 5) : null,
                'waktu_keluar' => $a->waktu_keluar ? substr($a->waktu_keluar, 0, 5) : null,
            ];
        });

        return view('dashboard.peserta', compact(
            'peserta', 'absensiHariIni', 'stats',
            'laporanTerbaru', 'pembayaran', 'absensiJson',
            'magangBelumMulai', 'magangSelesai',
            'isHariTerakhir', 'sudahCheckoutHariTerakhir',
            'tanggalMulai', 'tanggalSelesai', 'statusPendaftaran'
        ));
    }

    public function checkIn(Request $request)
    {
        $peserta = $this->getPeserta();
        $today = now()->toDateString();

        $tanggalMulai = $peserta->tanggal_mulai instanceof \Carbon\Carbon
            ? $peserta->tanggal_mulai->toDateString()
            : \Carbon\Carbon::parse($peserta->tanggal_mulai)->toDateString();

        // Blokir jika magang belum mulai
        if ($today < $tanggalMulai) {
            return back()->with('error', 'Magang Anda belum dimulai. Check-in tersedia mulai ' . \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') . '.');
        }

        // Blokir jika status sudah selesai
        if ($peserta->pendaftaran?->status === 'selesai') {
            return back()->with('error', 'Periode magang Anda telah selesai.');
        }

        $existing = Absensi::where('peserta_id', $peserta->id)->where('tanggal', $today)->first();
        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan check-in hari ini.');
        }

        Absensi::create([
            'peserta_id'  => $peserta->id,
            'tanggal'     => $today,
            'waktu_masuk' => now()->toTimeString(),
            'status'      => 'hadir',
        ]);

        return back()->with('success', 'Check-in berhasil! Selamat bekerja.');
    }

    public function checkOut(Request $request)
    {
        $peserta = $this->getPeserta();
        $today = now()->toDateString();

        $tanggalMulai = $peserta->tanggal_mulai instanceof \Carbon\Carbon
            ? $peserta->tanggal_mulai->toDateString()
            : \Carbon\Carbon::parse($peserta->tanggal_mulai)->toDateString();

        // Blokir jika magang belum mulai
        if ($today < $tanggalMulai) {
            return back()->with('error', 'Magang Anda belum dimulai.');
        }

        // Blokir jika status sudah selesai
        if ($peserta->pendaftaran?->status === 'selesai') {
            return back()->with('error', 'Periode magang Anda telah selesai.');
        }

        $absensi = Absensi::where('peserta_id', $peserta->id)->where('tanggal', $today)->first();
        if (!$absensi) {
            return back()->with('error', 'Anda belum melakukan check-in hari ini.');
        }
        if ($absensi->waktu_keluar) {
            return back()->with('error', 'Anda sudah melakukan check-out hari ini.');
        }

        $absensi->update(['waktu_keluar' => now()->toTimeString()]);

        $tanggalSelesai = $peserta->tanggal_selesai instanceof \Carbon\Carbon
            ? $peserta->tanggal_selesai->toDateString()
            : \Carbon\Carbon::parse($peserta->tanggal_selesai)->toDateString();

        // Jika ini hari terakhir magang, beri notifikasi khusus
        if ($today === $tanggalSelesai) {
            return back()->with('checkout_selesai', true)
                ->with('success', 'Check-out berhasil! Selamat — hari ini adalah hari terakhir magang Anda. Menunggu konfirmasi pembimbing.');
        }

        return back()->with('success', 'Check-out berhasil! Sampai jumpa besok!');
    }

    public function dailyReport()
    {
        $peserta = $this->getPeserta();
        $laporan = DailyReport::where('peserta_id', $peserta->id)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $today = now()->toDateString();
        $tanggalMulai = $peserta->tanggal_mulai instanceof \Carbon\Carbon
            ? $peserta->tanggal_mulai->toDateString()
            : \Carbon\Carbon::parse($peserta->tanggal_mulai)->toDateString();

        $magangBelumMulai = ($today < $tanggalMulai);
        $magangSelesai    = ($peserta->pendaftaran?->status === 'selesai');

        return view('dashboard.peserta_report', compact('peserta', 'laporan', 'magangBelumMulai', 'magangSelesai'));
    }

    public function showDailyReport(DailyReport $report)
    {
        $peserta = $this->getPeserta();

        // Pastikan laporan milik peserta yang sedang login
        if ($report->peserta_id !== $peserta->id) {
            abort(403);
        }

        return response()->json([
            'id'                 => $report->id,
            'tanggal'            => $report->tanggal instanceof \Carbon\Carbon
                                        ? $report->tanggal->isoFormat('D MMMM Y')
                                        : \Carbon\Carbon::parse($report->tanggal)->isoFormat('D MMMM Y'),
            'judul'              => $report->judul,
            'deskripsi_kegiatan' => $report->deskripsi_kegiatan,
            'foto_url'           => $report->foto_kegiatan
                                        ? asset('storage/' . $report->foto_kegiatan)
                                        : null,
        ]);
    }

    public function storeDailyReport(Request $request)
    {
        $peserta = $this->getPeserta();

        $today = now()->toDateString();
        $tanggalMulai = $peserta->tanggal_mulai instanceof \Carbon\Carbon
            ? $peserta->tanggal_mulai->toDateString()
            : \Carbon\Carbon::parse($peserta->tanggal_mulai)->toDateString();

        // Blokir jika magang belum mulai
        if ($today < $tanggalMulai) {
            return back()->with('error', 'Anda belum bisa membuat daily report. Magang belum dimulai.');
        }

        // Blokir jika sudah selesai
        if ($peserta->pendaftaran?->status === 'selesai') {
            return back()->with('error', 'Periode magang Anda telah selesai. Tidak bisa menambah daily report.');
        }

        $request->validate([
            'judul'              => 'required|string|max:255',
            'deskripsi_kegiatan' => 'required|string',
            'tanggal'            => 'required|date',
            'foto_kegiatan'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'foto_kegiatan.image' => 'File harus berupa gambar.',
            'foto_kegiatan.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto_kegiatan.max'   => 'Ukuran foto maksimal 5 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_kegiatan')) {
            $fotoPath = $request->file('foto_kegiatan')->store('foto_kegiatan', 'public');
        }

        DailyReport::create([
            'peserta_id'         => $peserta->id,
            'tanggal'            => $request->tanggal,
            'judul'              => $request->judul,
            'deskripsi_kegiatan' => $request->deskripsi_kegiatan,
            'foto_kegiatan'      => $fotoPath,
        ]);

        return back()->with('success', 'Daily report berhasil disimpan!');
    }
    public function downloadSertifikat()
    {
        $peserta = $this->getPeserta();

        if (!$peserta) {
            return redirect('/login')->with('error', 'Data peserta tidak ditemukan.');
        }

        // Hanya bisa didownload jika status pendaftaran sudah 'selesai'
        if ($peserta->pendaftaran?->status !== 'selesai') {
            return back()->with('error', 'Sertifikat hanya tersedia setelah pembimbing mengkonfirmasi penyelesaian magang.');
        }

        // Muat relasi yang diperlukan
        $peserta->loadMissing(['pendaftaran', 'pembimbing']);

        // Format nomor sertifikat: CERT/{id}/{tahun}/RSJ-TPn
        $tahun           = \Carbon\Carbon::parse($peserta->tanggal_selesai)->format('Y');
        $nomorSertifikat = 'CERT/' . str_pad($peserta->pendaftaran_id, 4, '0', STR_PAD_LEFT) . '/' . $tahun . '/RSJ-TPn';

        return view('sertifikat.magang', [
            'peserta'         => $peserta,
            'nomorSertifikat' => $nomorSertifikat,
        ]);
    }
}
