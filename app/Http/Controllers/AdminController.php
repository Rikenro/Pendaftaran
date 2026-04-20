<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use App\Models\Peserta;
use App\Models\User;
use App\Models\Pembimbing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
        $msg = "Pendaftaran {$pendaftaran->nama} diterima.";
        if ($isNew) {
            $msg .= " Akun baru dibuat — login: {$pendaftaran->email} / password: {$pendaftaran->nim}";
        } else {
            $msg .= " Menggunakan akun yang sudah ada.";
        }

        return back()->with('success', $msg);
    }

    public function tolak($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        if ($pendaftaran->status !== 'pending') {
            return back()->with('error', 'Pendaftaran ini sudah diproses.');
        }

        $pendaftaran->update(['status' => 'rejected']);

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

    public function downloadDokumen(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        if (empty($pendaftaran->dokumen_path)) {
            return back()->with('error', 'Tidak ada dokumen yang tersimpan untuk pendaftar ini.');
        }

        // dokumen_path bisa berisi beberapa path dipisah koma
        $paths    = array_map('trim', explode(',', $pendaftaran->dokumen_path));
        $fileIdx  = (int) $request->query('file', 0);
        $filePath = $paths[$fileIdx] ?? $paths[0];

        // File disimpan di storage/app/public/dokumen → public/storage/dokumen
        if (!Storage::disk('public')->exists($filePath)) {
            return back()->with('error', 'File dokumen tidak ditemukan di server.');
        }

        $absolutePath = Storage::disk('public')->path($filePath);
        $fileName     = basename($absolutePath);

        return response()->download($absolutePath, $pendaftaran->nama . '_Dok' . ($fileIdx + 1) . '_' . $fileName);
    }
}
