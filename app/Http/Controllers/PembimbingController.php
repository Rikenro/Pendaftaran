<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\DailyReport;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Carbon;

class PembimbingController extends Controller
{
    private function getPembimbing()
    {
        return Auth::user()->pembimbing;
    }

    /**
     * Hitung jumlah peserta yang sudah selesai periode magang
     * tapi belum dikonfirmasi selesai oleh pembimbing.
     */
    private function getJumlahMenungguVerifikasi($pembimbing): int
    {
        if (!$pembimbing) return 0;

        $today = now()->toDateString();

        return $pembimbing->peserta()
            ->with('pendaftaran')
            ->whereHas('pendaftaran', fn($q) => $q->where('status', '!=', 'selesai'))
            ->where('tanggal_selesai', '<=', $today)
            ->count();
    }

    public function dashboard()
    {
        $pembimbing = $this->getPembimbing();
        $pesertaList = $pembimbing ? $pembimbing->peserta()->with('absensi')->get() : collect();

        $today = now()->toDateString();
        $stats = [
            'total_peserta'  => $pesertaList->count(),
            'hadir_hari_ini' => Absensi::whereIn('peserta_id', $pesertaList->pluck('id'))
                                    ->where('tanggal', $today)->where('status', 'hadir')->count(),
            'laporan_bulan'  => DailyReport::whereIn('peserta_id', $pesertaList->pluck('id'))
                                    ->whereMonth('tanggal', now()->month)->count(),
        ];

        $absensiHariIni = Absensi::with('peserta')
            ->whereIn('peserta_id', $pesertaList->pluck('id'))
            ->where('tanggal', $today)
            ->get();

        return view('dashboard.pembimbing', compact(
            'pembimbing', 'pesertaList', 'stats', 'absensiHariIni'
        ) + ['jumlahMenungguVerifikasi' => $this->getJumlahMenungguVerifikasi($pembimbing)]);
    }

    public function peserta()
    {
        $pembimbing = $this->getPembimbing();
        $peserta = $pembimbing
            ? $pembimbing->peserta()->with('pendaftaran')->orderBy('nama')->get()
            : collect();

        return view('dashboard.pembimbing_peserta', compact('pembimbing', 'peserta')
            + ['jumlahMenungguVerifikasi' => $this->getJumlahMenungguVerifikasi($pembimbing)]);
    }

    public function absensi()
    {
        $pembimbing = $this->getPembimbing();

        // Semua ID peserta bimbingan (untuk menampilkan rekap absensi)
        $allPesertaIds = $pembimbing ? $pembimbing->peserta->pluck('id') : collect();

        // Hanya peserta aktif (status != selesai) — untuk dropdown tambah absensi
        $pesertaList = $pembimbing
            ? $pembimbing->peserta()
                ->with('pendaftaran')
                ->whereHas('pendaftaran', fn($q) => $q->where('status', '!=', 'selesai'))
                ->orderBy('nama')
                ->get()
            : collect();

        $absensi = Absensi::with('peserta')
            ->whereIn('peserta_id', $allPesertaIds)
            ->orderBy('tanggal', 'desc')
            ->paginate(20);

        return view('dashboard.pembimbing_absensi', compact('pembimbing', 'absensi', 'pesertaList')
            + ['jumlahMenungguVerifikasi' => $this->getJumlahMenungguVerifikasi($pembimbing)]);
    }

    public function dailyReport(Request $request)
    {
        $pembimbing = $this->getPembimbing();
        $pesertaIds = $pembimbing ? $pembimbing->peserta->pluck('id') : collect();
        $pesertaList = $pembimbing ? $pembimbing->peserta()->orderBy('nama')->get() : collect();

        $query = DailyReport::with('peserta')
            ->whereIn('peserta_id', $pesertaIds);

        // Filter: hari_ini atau semua
        $filter = $request->get('filter', 'semua');
        if ($filter === 'hari_ini') {
            $query->whereDate('tanggal', now()->toDateString());
        }

        // Cari laporan peserta tertentu
        $selectedPeserta = $request->get('peserta_id', '');
        if ($selectedPeserta && $pesertaIds->contains($selectedPeserta)) {
            $query->where('peserta_id', $selectedPeserta);
        }

        $laporan = $query->orderBy('tanggal', 'desc')
            ->paginate(20)
            ->appends($request->query());

        return view('dashboard.pembimbing_report', compact(
            'pembimbing', 'laporan', 'pesertaList', 'filter', 'selectedPeserta'
        ) + ['jumlahMenungguVerifikasi' => $this->getJumlahMenungguVerifikasi($pembimbing)]);
    }

    public function showReport(DailyReport $report)
    {
        $pembimbing = $this->getPembimbing();
        $pesertaIds = $pembimbing ? $pembimbing->peserta->pluck('id') : collect();

        // Pastikan laporan milik peserta bimbingannya
        if (!$pesertaIds->contains($report->peserta_id)) {
            abort(403);
        }

        $report->load('peserta');
        return response()->json([
            'id'                 => $report->id,
            'tanggal'            => $report->tanggal->isoFormat('D MMMM Y'),
            'judul'              => $report->judul,
            'deskripsi_kegiatan' => $report->deskripsi_kegiatan,
            'foto_url'           => $report->foto_kegiatan
                                        ? asset('storage/' . $report->foto_kegiatan)
                                        : null,
            'peserta_nama'       => $report->peserta?->nama,
            'peserta_nim'        => $report->peserta?->nim,
        ]);
    }

    public function storeAbsensi(Request $request)
    {
        $pembimbing = $this->getPembimbing();
        if (!$pembimbing) {
            return back()->with('error', 'Profil pembimbing tidak ditemukan.');
        }

        $pesertaIds = $pembimbing->peserta->pluck('id')->toArray();

        $request->validate([
            'peserta_id'  => 'required|integer|in:' . implode(',', $pesertaIds ?: [0]),
            'tanggal'     => 'required|date',
            'status'      => 'required|in:hadir,izin,sakit,alpha',
            'keterangan'  => 'nullable|string|max:255',
        ]);

        // Cek apakah sudah ada absensi di tanggal tersebut untuk peserta ini
        $existing = Absensi::where('peserta_id', $request->peserta_id)
            ->where('tanggal', $request->tanggal)
            ->first();

        if ($existing) {
            // Update yang sudah ada
            $existing->update([
                'status'     => $request->status,
                'keterangan' => $request->keterangan,
            ]);
            return back()->with('success', 'Keterangan absensi berhasil diperbarui.');
        }

        // Buat baru
        Absensi::create([
            'peserta_id'  => $request->peserta_id,
            'tanggal'     => $request->tanggal,
            'waktu_masuk' => null,
            'waktu_keluar'=> null,
            'status'      => $request->status,
            'keterangan'  => $request->keterangan,
        ]);

        return back()->with('success', 'Absensi berhasil ditambahkan.');
    }

    /**
     * JSON endpoint: detail lengkap satu peserta (profil, info magang, absensi, laporan)
     * Endpoint: GET /pembimbing/peserta/{peserta}/detail
     */
    public function pesertaDetail(Peserta $peserta)
    {
        $pembimbing = $this->getPembimbing();
        // Pastikan peserta milik pembimbing yang login
        if (!$pembimbing || $peserta->pembimbing_id !== $pembimbing->id) {
            abort(403);
        }

        $peserta->load(['pendaftaran', 'absensi', 'dailyReports']);

        // Absensi — ambil semua, hitung ringkasan, buat peta tanggal→status untuk kalender
        $absensiAll  = $peserta->absensi()->orderBy('tanggal', 'desc')->get();
        $absensiList = $absensiAll->take(20)->map(fn($a) => [
            'tanggal'      => \Carbon\Carbon::parse($a->tanggal)->isoFormat('D MMM Y'),
            'status'       => $a->status,
            'waktu_masuk'  => $a->waktu_masuk  ? substr($a->waktu_masuk,  0, 5) : null,
            'waktu_keluar' => $a->waktu_keluar ? substr($a->waktu_keluar, 0, 5) : null,
            'keterangan'   => $a->keterangan,
        ]);

        // Buat absensi_json keyed by tanggal (format: YYYY-MM-DD) untuk kalender
        $absensiJson = [];
        foreach ($absensiAll as $a) {
            $tgl = $a->tanggal instanceof \Carbon\Carbon
                ? $a->tanggal->toDateString()
                : \Carbon\Carbon::parse($a->tanggal)->toDateString();
            $absensiJson[$tgl] = [
                'status'       => $a->status,
                'waktu_masuk'  => $a->waktu_masuk  ? substr($a->waktu_masuk,  0, 5) : null,
                'waktu_keluar' => $a->waktu_keluar ? substr($a->waktu_keluar, 0, 5) : null,
            ];
        }

        $totalHadir = $absensiAll->where('status', 'hadir')->count();
        $totalIzin  = $absensiAll->whereIn('status', ['izin', 'sakit'])->count();
        $totalAlpha = $absensiAll->where('status', 'alpha')->count();

        // Daily Reports — ambil 10 terbaru
        $laporanList = $peserta->dailyReports()
            ->orderBy('tanggal', 'desc')
            ->take(10)
            ->get()
            ->map(fn($l) => [
                'id'      => $l->id,
                'tanggal' => \Carbon\Carbon::parse($l->tanggal)->isoFormat('D MMM Y'),
                'judul'   => $l->judul,
                'isi'     => \Illuminate\Support\Str::limit($l->deskripsi_kegiatan, 120),
            ]);

        // Hitung hari kerja tersisa
        $selesai   = \Carbon\Carbon::parse($peserta->tanggal_selesai);
        $sisaHari  = max(0, now()->startOfDay()->diffInDays($selesai->startOfDay(), false));

        // Cek apakah tombol konfirmasi selesai bisa ditampilkan:
        // Kondisi: (hari ini >= tanggal selesai ATAU peserta sudah checkout di hari terakhir)
        //          DAN status belum 'selesai'
        $tanggalSelesaiStr = \Carbon\Carbon::parse($peserta->tanggal_selesai)->toDateString();
        $today             = now()->toDateString();
        $checkoutTerakhir  = $peserta->absensi()
            ->where('tanggal', $tanggalSelesaiStr)
            ->whereNotNull('waktu_keluar')
            ->exists();
        $statusPendaftaran = $peserta->pendaftaran?->status;
        $bisaKonfirmasi    = ($today >= $tanggalSelesaiStr || $checkoutTerakhir)
                          && $statusPendaftaran !== 'selesai';

        return response()->json([
            // Profil
            'nama'               => $peserta->nama,
            'nim'                => $peserta->nim,
            'email'              => $peserta->email,
            'asal'               => $peserta->asal,
            'jurusan'            => $peserta->jurusan,
            'divisi'             => $peserta->divisi,
            'avatar_initial'     => strtoupper(substr($peserta->nama, 0, 1)),

            // Info Magang
            'tanggal_mulai'      => \Carbon\Carbon::parse($peserta->tanggal_mulai)->isoFormat('D MMMM Y'),
            'tanggal_selesai'    => \Carbon\Carbon::parse($peserta->tanggal_selesai)->isoFormat('D MMMM Y'),
            'tingkat_pendidikan' => $peserta->pendaftaran?->tingkat_pendidikan,
            'hari_kerja'         => $peserta->pendaftaran?->hari_kerja,
            'sisa_hari'          => $sisaHari,

            // Status
            'status_pendaftaran' => $statusPendaftaran,
            'bisa_konfirmasi'    => $bisaKonfirmasi,
            'peserta_id'         => $peserta->id,

            // Statistik Absensi
            'total_hadir'        => $totalHadir,
            'total_izin'         => $totalIzin,
            'total_alpha'        => $totalAlpha,
            'total_laporan'      => $peserta->dailyReports()->count(),

            // Data list
            'absensi'            => $absensiList,
            'absensi_json'       => $absensiJson,
            'laporan'            => $laporanList,
        ]);
    }

    /**
     * Konfirmasi bahwa peserta telah selesai magang.
     * Endpoint: POST /pembimbing/peserta/{peserta}/selesai
     */
    public function konfirmasiSelesai(Peserta $peserta)
    {
        $pembimbing = $this->getPembimbing();
        if (!$pembimbing || $peserta->pembimbing_id !== $pembimbing->id) {
            abort(403);
        }

        $pendaftaran = $peserta->pendaftaran;
        if (!$pendaftaran) {
            return response()->json(['success' => false, 'message' => 'Data pendaftaran tidak ditemukan.'], 404);
        }

        if ($pendaftaran->status === 'selesai') {
            return response()->json(['success' => false, 'message' => 'Status sudah selesai.']);
        }

        $pendaftaran->update(['status' => 'selesai']);

        return response()->json([
            'success' => true,
            'message' => "Magang {$peserta->nama} telah dikonfirmasi selesai.",
        ]);
    }
}
