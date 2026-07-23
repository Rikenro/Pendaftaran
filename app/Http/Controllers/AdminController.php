<?php

namespace App\Http\Controllers;

use App\Mail\AkunPesertaMail;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use App\Models\Peserta;
use App\Models\User;
use App\Models\Pembimbing;
use App\Models\HariLibur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ─── Dashboard ───────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total_pendaftar'    => \App\Models\Pendaftaran::count(),
            'pending'            => \App\Models\Pendaftaran::where('status', 'pending')->count(),
            'diterima'           => \App\Models\Pendaftaran::where('status', 'accepted')->count(),
            'ditolak'            => \App\Models\Pendaftaran::where('status', 'rejected')->count(),
            'total_peserta'      => \App\Models\Peserta::count(),
            'total_users'        => \App\Models\User::count(),
            'menunggu_pembayaran'=> \App\Models\Pembayaran::where('status', 'pending')->count(),
            'sudah_dibayar'      => \App\Models\Pembayaran::where('status', 'paid')->count(),
            'total_revenue'      => \App\Models\Pembayaran::where('status', 'paid')->sum('amount'),
        ];

        $pendaftarTerbaru = Pendaftaran::with('peserta.pembimbing')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('dashboard.admin', compact('stats', 'pendaftarTerbaru'));
    }

    // ─── Manajemen Pendaftaran ────────────────────────────────────────────────

    public function pendaftar(Request $request)
    {
        $query = Pendaftaran::with('peserta.pembimbing')->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama', 'like', "%$s%")
                  ->orWhere('nim', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%");
            });
        }

        $pendaftaran    = $query->paginate(15);
        $pembimbingList = Pembimbing::all();

        return view('dashboard.admin_pendaftar', compact('pendaftaran', 'pembimbingList'));
    }

    public function terima(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        if ($pendaftaran->status !== 'pending') {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        // Cari user lama berdasarkan email (pendaftaran ulang)
        $user = User::firstOrCreate(
            ['email' => $pendaftaran->email],
            [
                'name'     => $pendaftaran->nama,
                'password' => Hash::make($pendaftaran->nim),
                'role'     => 'peserta',
            ]
        );

        // Pastikan role peserta (mungkin sebelumnya sudah ada akunnya)
        if ($user->role !== 'peserta') {
            $user->update(['role' => 'peserta']);
        }

        // Buat record Peserta baru dari data Pendaftaran ini
        $peserta = Peserta::create([
            'pendaftaran_id'  => $pendaftaran->id,
            'user_id'         => $user->id,
            'pembimbing_id'   => $request->pembimbing_id ?: null,
            'nama'            => $pendaftaran->nama,
            'email'           => $pendaftaran->email,
            'nim'             => $pendaftaran->nim,
            'divisi'          => $pendaftaran->divisi,
            'asal'            => $pendaftaran->asal,
            'jurusan'         => $pendaftaran->jurusan,
            'tanggal_mulai'   => $pendaftaran->tanggal_mulai,
            'tanggal_selesai' => $pendaftaran->tanggal_selesai,
        ]);

        // Sambungkan user_id ke pendaftaran juga
        $pendaftaran->update(['status' => 'accepted', 'user_id' => $user->id]);

        // Hitung ulang biaya jika belum ada
        if (!$pendaftaran->biaya) {
            $pendaftaran->refresh()->hitungDanSimpanBiaya();
        }

        $isNew = $user->wasRecentlyCreated;

        // ── KIRIM EMAIL INFORMASI AKUN KE PESERTA ──────────────────────────
        try {
            Mail::to($pendaftaran->email)->send(new AkunPesertaMail(
                namaPeserta:    $pendaftaran->nama,
                email:          $pendaftaran->email,
                password:       $pendaftaran->nim,   // password default = NIM
                tanggalMulai:   $pendaftaran->tanggal_mulai,
                tanggalSelesai: $pendaftaran->tanggal_selesai,
                divisi:         $pendaftaran->divisi,
                asal:           $pendaftaran->asal,
                akunBaru:       $isNew,
            ));
            $emailStatus = ' Email informasi akun telah dikirim ke ' . $pendaftaran->email . '.';
        } catch (\Throwable $e) {
            Log::error('Gagal kirim email akun peserta: ' . $e->getMessage());
            $emailStatus = ' (Gagal mengirim email — periksa konfigurasi SMTP.)';
        }

        $msg = "Pendaftaran {$pendaftaran->nama} diterima.";
        if ($isNew) {
            $msg .= " Akun baru dibuat — login: {$pendaftaran->email} / password: {$pendaftaran->nim}.";
        } else {
            $msg .= " Menggunakan akun yang sudah ada.";
        }
        $msg .= $emailStatus;

        return back()->with('success', $msg);
    }

    public function tolak(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        if ($pendaftaran->status !== 'pending') {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        $request->validate([
            'alasan_penolakan' => 'nullable|string|max:1000',
        ]);

        $pendaftaran->update([
            'status'           => 'rejected',
            'alasan_penolakan' => $request->filled('alasan_penolakan')
                                    ? $request->alasan_penolakan
                                    : null,
        ]);

        return back()->with('success', "Pendaftaran {$pendaftaran->nama} telah ditolak.");
    }

    public function setPembimbing(Request $request, $id)
    {
        $request->validate([
            'pembimbing_id' => 'required|exists:pembimbing,id',
        ]);

        $peserta = \App\Models\Peserta::findOrFail($id);

        if ($peserta->pembimbing_id) {
            return back()->with('error', 'Peserta ini sudah memiliki pembimbing.');
        }

        $peserta->update(['pembimbing_id' => $request->pembimbing_id]);

        $pembimbing = Pembimbing::findOrFail($request->pembimbing_id);

        return back()->with('success', "Pembimbing {$pembimbing->nama} berhasil ditetapkan untuk {$peserta->nama}.");
    }

    // ─── Manajemen Akun ───────────────────────────────────────────────────────

    public function kelolaAkun(Request $request)
    {
        $query = User::with(['pesertaAktif.pendaftaran', 'pembimbing'])->orderBy('created_at', 'desc');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%");
            });
        }

        $users          = $query->paginate(15);
        $pembimbingList = Pembimbing::all();

        return view('dashboard.admin_akun', compact('users', 'pembimbingList'));
    }

    public function createAkun(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,pembimbing,peserta',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        // Jika role pembimbing, buat record pembimbing
        if ($request->role === 'pembimbing') {
            Pembimbing::create([
                'user_id'    => $user->id,
                'nama'       => $request->name,
                'unit_kerja' => $request->unit_kerja ?? 'Umum',
                'no_telepon' => $request->no_telepon,
            ]);
        }

        return back()->with('success', "Akun {$user->name} ({$user->role}) berhasil dibuat.");
    }

    public function deleteAkun($id)
    {
        $user = User::findOrFail($id);

        // Cegah admin menghapus dirinya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$nama} berhasil dihapus.");
    }

    public function resetPassword($id)
    {
        $user    = User::findOrFail($id);
        $peserta = $user->pesertaAktif;
        $newPass = $peserta ? $peserta->nim : 'password123';
        $user->update(['password' => Hash::make($newPass)]);

        return back()->with('success', "Password {$user->name} telah direset ke " . ($peserta ? 'NIM' : 'password123') . ".");
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'password'    => 'nullable|string|min:6|confirmed',
            'no_telepon'  => 'nullable|string|max:20',
        ]);

        // Update password jika diisi
        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        // Update no_telepon di relasi (peserta atau pembimbing)
        if ($request->filled('no_telepon')) {
            if ($user->role === 'peserta' && $user->peserta) {
                // Simpan di tabel peserta (tidak ada kolom no_telepon), kita simpan di pendaftaran jika ada
                // Karena tabel peserta tidak punya no_telepon, kita update tabel pendaftaran terkait
                if ($user->peserta->pendaftaran) {
                    $user->peserta->pendaftaran->update(['no_telepon' => $request->no_telepon]);
                }
            } elseif ($user->role === 'pembimbing' && $user->pembimbing) {
                $user->pembimbing->update(['no_telepon' => $request->no_telepon]);
            }
        }

        return back()->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    /**
     * Tampilkan dokumen surat pengantar di browser (tab baru) — tidak diunduh.
     */
    public function viewDokumen(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $paths   = array_filter(array_map('trim', explode(',', $pendaftaran->dokumen_path ?? '')));
        $fileIdx = (int) $request->query('file', 0);
        $filePath = array_values($paths)[$fileIdx] ?? null;

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            abort(404, 'File surat pengantar tidak ditemukan.');
        }

        $absolutePath = Storage::disk('public')->path($filePath);
        $mime         = mime_content_type($absolutePath) ?: 'application/octet-stream';

        return response()->file($absolutePath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($absolutePath) . '"',
        ]);
    }

    /**
     * Tampilkan file KTM/KTP di browser (tab baru) — tidak diunduh.
     */
    public function viewKtmKtp(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $paths   = array_filter(array_map('trim', explode(',', $pendaftaran->ktm_ktp_path ?? '')));
        $fileIdx = (int) $request->query('file', 0);
        $filePath = array_values($paths)[$fileIdx] ?? null;

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            abort(404, 'File KTM/KTP tidak ditemukan.');
        }

        $absolutePath = Storage::disk('public')->path($filePath);
        $mime         = mime_content_type($absolutePath) ?: 'application/octet-stream';

        return response()->file($absolutePath, [
            'Content-Type'        => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($absolutePath) . '"',
        ]);
    }

    // ─── Manajemen Hari Libur ─────────────────────────────────────────────────

    public function hariLiburIndex(Request $request)
    {
        $tahunFilter = $request->input('tahun', date('Y'));
        $bulanFilter = $request->input('bulan');
        $search      = $request->input('search');

        // Daftar tahun yang tersedia + tahun ini + 2 tahun ke depan
        $tahunDiDB   = HariLibur::selectRaw('YEAR(tanggal) as tahun')
                         ->groupBy('tahun')->pluck('tahun')->toArray();
        $tahunRange  = range(date('Y') - 1, date('Y') + 2);
        $daftarTahun = array_unique(array_merge($tahunDiDB, $tahunRange));
        rsort($daftarTahun);

        $query = HariLibur::whereYear('tanggal', $tahunFilter)
                          ->orderBy('tanggal', 'asc');

        if ($bulanFilter) {
            $query->whereMonth('tanggal', $bulanFilter);
        }
        if ($search) {
            $query->where('keterangan', 'like', "%{$search}%");
        }

        $hariLibur        = $query->paginate(20)->appends($request->except('page'));
        $totalSemuaTahun  = HariLibur::count();
        $totalTahunIni    = HariLibur::whereYear('tanggal', $tahunFilter)->count();
        $bulanTersedia    = HariLibur::whereYear('tanggal', $tahunFilter)
                             ->selectRaw('MONTH(tanggal) as bulan')
                             ->groupByRaw('MONTH(tanggal)')->count();

        return view('dashboard.admin_hari_libur', compact(
            'hariLibur', 'tahunFilter', 'daftarTahun',
            'totalSemuaTahun', 'totalTahunIni', 'bulanTersedia'
        ));
    }

    public function hariLiburStore(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date|unique:hari_libur,tanggal',
            'keterangan'  => 'required|string|max:255',
        ], [
            'tanggal.unique' => 'Tanggal ini sudah terdaftar sebagai hari libur.',
        ]);

        $hl = HariLibur::create([
            'tanggal'    => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        $tahun = Carbon::parse($hl->tanggal)->year;
        return redirect()->route('admin.hari-libur', ['tahun' => $tahun])
                         ->with('success', "Hari libur " . Carbon::parse($hl->tanggal)->translatedFormat('d F Y') . " berhasil ditambahkan.");
    }

    public function hariLiburUpdate(Request $request, $id)
    {
        $hl = HariLibur::findOrFail($id);

        $request->validate([
            'tanggal'    => ['required', 'date', Rule::unique('hari_libur', 'tanggal')->ignore($hl->id)],
            'keterangan' => 'required|string|max:255',
        ], [
            'tanggal.unique' => 'Tanggal ini sudah terdaftar sebagai hari libur lain.',
        ]);

        $hl->update([
            'tanggal'    => $request->tanggal,
            'keterangan' => $request->keterangan,
        ]);

        $tahun = Carbon::parse($hl->tanggal)->year;
        return redirect()->route('admin.hari-libur', ['tahun' => $tahun])
                         ->with('success', "Data hari libur berhasil diperbarui.");
    }

    public function hariLiburDestroy($id)
    {
        $hl = HariLibur::findOrFail($id);
        $tahun = Carbon::parse($hl->tanggal)->year;
        $label = Carbon::parse($hl->tanggal)->format('d M Y') . ' — ' . $hl->keterangan;
        $hl->delete();

        return redirect()->route('admin.hari-libur', ['tahun' => $tahun])
                         ->with('success', "Hari libur {$label} berhasil dihapus.");
    }
}
