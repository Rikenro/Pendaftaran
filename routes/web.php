<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PembimbingController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ───────────────────────────────────────────────────────────

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/daftar', [PendaftaranController::class, 'index'])->name('daftar');

Route::post('/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
Route::post('/hitung-biaya', [PendaftaranController::class, 'hitungBiayaPreview'])->name('pendaftaran.hitung-biaya');

Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');
Route::post('/tracking/cek', [TrackingController::class, 'cekStatus'])->name('tracking.cek');

// ─── Auth Routes ──────────────────────────────────────────────────────────────

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Pembayaran Public (tidak perlu login — cek status dari tracking) ─────────

Route::post('/pendaftaran/{id}/checkout', [PembayaranController::class, 'checkout'])
    ->name('pendaftaran.checkout');

Route::post('/pendaftaran/{id}/bukti', [PembayaranController::class, 'uploadBukti'])
    ->name('pendaftaran.bukti');

// ─── Midtrans Webhook (HTTP Notification) ────────────────────────────────────
// Dipanggil oleh server Midtrans, dikecualikan dari CSRF (lihat bootstrap/app.php)
Route::post('/midtrans/notification', [PembayaranController::class, 'handleNotification'])
    ->name('midtrans.notification');

// Cek status pembayaran (public — dipakai polling dari halaman tracking & peserta)
Route::get('/pembayaran/{id}/status', [PembayaranController::class, 'checkStatus'])
    ->name('pembayaran.status');

// Verifikasi transaksi langsung ke Midtrans API & update status (tanpa webhook)
Route::post('/pembayaran/{id}/verify', [PembayaranController::class, 'verifyPayment'])
    ->name('pembayaran.verify');

// ─── Authenticated Routes ────────────────────────────────────────────────────

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Admin ────────────────────────────────────────────────────────────────
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard',   [AdminController::class, 'dashboard'])->name('dashboard');

        // Pendaftaran management
        Route::get('/pendaftar',                      [AdminController::class, 'pendaftar'])->name('pendaftar');
        Route::post('/terima/{id}',                   [AdminController::class, 'terima'])->name('terima');
        Route::post('/tolak/{id}',                    [AdminController::class, 'tolak'])->name('tolak');
        Route::get('/pendaftar/{id}/dokumen',         [AdminController::class, 'viewDokumen'])->name('pendaftar.dokumen');
        Route::get('/pendaftar/{id}/ktm-ktp',          [AdminController::class, 'viewKtmKtp'])->name('pendaftar.ktm-ktp');
        Route::post('/peserta/{id}/set-pembimbing',   [AdminController::class, 'setPembimbing'])->name('peserta.set-pembimbing');

        // Akun management
        Route::get('/akun',                           [AdminController::class, 'kelolaAkun'])->name('akun');
        Route::post('/akun/create',                   [AdminController::class, 'createAkun'])->name('akun.create');
        Route::delete('/akun/{id}',                   [AdminController::class, 'deleteAkun'])->name('akun.delete');
        Route::post('/akun/{id}/reset-password',      [AdminController::class, 'resetPassword'])->name('reset-password');
        Route::post('/akun/{id}/update',              [AdminController::class, 'updateUser'])->name('akun.update');

        // Pembayaran management
        Route::get('/pembayaran',                     [PembayaranController::class, 'adminIndex'])->name('pembayaran');
        Route::post('/pembayaran/{id}/konfirmasi',    [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
        Route::post('/pembayaran/{id}/tolak',         [PembayaranController::class, 'tolakBukti'])->name('pembayaran.tolak');

        // Hari Libur management
        Route::get('/hari-libur',                     [AdminController::class, 'hariLiburIndex'])->name('hari-libur');
        Route::post('/hari-libur',                    [AdminController::class, 'hariLiburStore'])->name('hari-libur.store');
        Route::put('/hari-libur/{id}',                [AdminController::class, 'hariLiburUpdate'])->name('hari-libur.update');
        Route::delete('/hari-libur/{id}',             [AdminController::class, 'hariLiburDestroy'])->name('hari-libur.destroy');
    });

    // ── Pembimbing ───────────────────────────────────────────────────────────
    Route::middleware('role:pembimbing')->prefix('pembimbing')->name('pembimbing.')->group(function () {
        Route::get('/dashboard',    [PembimbingController::class, 'dashboard'])->name('dashboard');
        Route::get('/peserta',      [PembimbingController::class, 'peserta'])->name('peserta');
        Route::get('/absensi',      [PembimbingController::class, 'absensi'])->name('absensi');
        Route::post('/absensi',     [PembimbingController::class, 'storeAbsensi'])->name('absensi.store');
        Route::get('/daily-report', [PembimbingController::class, 'dailyReport'])->name('daily-report');
        Route::get('/daily-report/{report}', [PembimbingController::class, 'showReport'])->name('daily-report.show');
        Route::get('/peserta/{peserta}/detail', [PembimbingController::class, 'pesertaDetail'])->name('peserta.detail');
        Route::post('/peserta/{peserta}/selesai', [PembimbingController::class, 'konfirmasiSelesai'])->name('peserta.selesai');
    });

    // ── Peserta ───────────────────────────────────────────────────────────────
    Route::middleware('role:peserta')->prefix('peserta')->name('peserta.')->group(function () {
        Route::get('/dashboard',     [PesertaController::class, 'dashboard'])->name('dashboard');
        Route::post('/check-in',     [PesertaController::class, 'checkIn'])->name('check-in');
        Route::post('/check-out',    [PesertaController::class, 'checkOut'])->name('check-out');
        Route::get('/daily-report',       [PesertaController::class, 'dailyReport'])->name('daily-report');
        Route::post('/daily-report',      [PesertaController::class, 'storeDailyReport'])->name('daily-report.store');
        Route::get('/daily-report/{report}', [PesertaController::class, 'showDailyReport'])->name('daily-report.show');
        Route::get('/sertifikat',    [PesertaController::class, 'downloadSertifikat'])->name('sertifikat');
        // Upload bukti pembayaran dari dashboard peserta
        Route::post('/pembayaran/{id}/bukti', [PembayaranController::class, 'uploadBukti'])->name('pembayaran.bukti');
    });

});
