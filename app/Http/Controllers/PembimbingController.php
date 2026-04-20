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

        return view('dashboard.pembimbing', compact('pembimbing', 'pesertaList', 'stats', 'absensiHariIni'));
    }

    public function peserta()
    {
        $pembimbing = $this->getPembimbing();
        $peserta = $pembimbing ? $pembimbing->peserta()->orderBy('nama')->get() : collect();

        return view('dashboard.pembimbing_peserta', compact('pembimbing', 'peserta'));
    }

    public function absensi()
    {
        $pembimbing = $this->getPembimbing();
        $pesertaIds = $pembimbing ? $pembimbing->peserta->pluck('id') : collect();
        $pesertaList = $pembimbing ? $pembimbing->peserta()->orderBy('nama')->get() : collect();

        $absensi = Absensi::with('peserta')
            ->whereIn('peserta_id', $pesertaIds)
            ->orderBy('tanggal', 'desc')
            ->paginate(20);

        return view('dashboard.pembimbing_absensi', compact('pembimbing', 'absensi', 'pesertaList'));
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
        ));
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
}
