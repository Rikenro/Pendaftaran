<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;
use Midtrans\Notification;

class PembayaranController extends Controller
{
    public function __construct()
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Buat atau ambil snap token untuk pendaftaran yang diterima.
     * Jika transaksi sebelumnya sudah kadaluarsa (cancelled/expire),
     * sistem akan otomatis membuat snap token baru.
     * Endpoint: POST /pendaftaran/checkout/{id}
     */
    public function checkout(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::with('pembayaran')->findOrFail($id);

        if ($pendaftaran->status !== 'accepted') {
            return response()->json(['error' => 'Pendaftaran belum diterima.'], 422);
        }

        if (!$pendaftaran->biaya || $pendaftaran->biaya <= 0) {
            return response()->json(['error' => 'Biaya belum terhitung.'], 422);
        }

        // Jika sudah ada pembayaran dan sudah lunas
        if ($pendaftaran->pembayaran && $pendaftaran->pembayaran->isPaid()) {
            return response()->json(['error' => 'Pembayaran sudah lunas.'], 422);
        }

        // CATATAN: Kita SELALU generate token baru setiap kali checkout dipanggil.
        // Alasan: Midtrans tidak mengirim webhook 'expired' secara otomatis (terutama di sandbox),
        // sehingga status DB tetap 'pending' meski token sudah kadaluarsa.
        // Solusi: order_id menggunakan timestamp sehingga selalu unik setiap request.

        // --- Transaksi kadaluarsa atau belum ada snap token: buat yang baru ---
        // Buat order ID unik baru (timestamp baru setiap request baru)
        $orderId = 'MAGANG-' . $pendaftaran->id . '-' . time();

        // Hitung tarif per hari dari total biaya yang sudah tersimpan di DB
        // (sudah sesuai tingkat pendidikan saat pendaftaran diterima)
        $tarifPerHari = ($pendaftaran->hari_kerja > 0)
            ? (int) round($pendaftaran->biaya / $pendaftaran->hari_kerja)
            : (int) $pendaftaran->biaya;

        $namaItem = 'Biaya Magang ' . $pendaftaran->hari_kerja . ' Hari Kerja';
        if ($pendaftaran->tingkat_pendidikan) {
            $namaItem .= ' (' . $pendaftaran->tingkat_pendidikan . ')';
        }

        // Parameter transaksi Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $pendaftaran->biaya,
            ],
            'customer_details' => [
                'first_name' => $pendaftaran->nama,
                'email' => $pendaftaran->email,
                'phone' => $pendaftaran->no_telepon,
            ],
            'item_details' => [
                [
                    'id'       => 'MAGANG-' . $pendaftaran->id,
                    'price'    => $tarifPerHari,
                    'quantity' => $pendaftaran->hari_kerja,
                    'name'     => $namaItem,
                ],
            ],
            'expiry' => [
                'unit'     => 'day',
                'duration' => 1,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            // Buat atau update record pembayaran (reset token lama jika ada)
            Pembayaran::updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id],
                [
                    'user_id' => $pendaftaran->peserta?->user_id,
                    'order_id' => $orderId,
                    'amount' => $pendaftaran->biaya,
                    'status' => 'pending',
                    'snap_token' => $snapToken,
                    'payment_type' => null,
                    'midtrans_response' => null,
                    'paid_at' => null,
                ]
            );

            Log::info("Checkout berhasil: pendaftaran_id={$pendaftaran->id}, order_id={$orderId}");

            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            Log::error('Midtrans checkout error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal membuat transaksi: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Upload bukti pembayaran oleh peserta.
     * Endpoint: POST /pendaftaran/{id}/bukti
     */
    public function uploadBukti(Request $request, $id)
    {
        // Deteksi AJAX / JSON request
        $isAjax = $request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest';

        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'bukti_pembayaran.required' => 'File bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.mimes'    => 'Format file harus JPG, PNG, atau PDF.',
            'bukti_pembayaran.max'      => 'Ukuran file maksimal 5 MB.',
        ]);

        $pendaftaran = Pendaftaran::with('pembayaran')->findOrFail($id);

        if ($pendaftaran->status !== 'accepted') {
            if ($isAjax) return response()->json(['success' => false, 'message' => 'Pendaftaran belum diterima.'], 422);
            return back()->with('error', 'Pendaftaran belum diterima.');
        }

        // Buat atau ambil record pembayaran
        $pembayaran = $pendaftaran->pembayaran ?? Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'user_id'        => $pendaftaran->peserta?->user_id,
            'order_id'       => 'BUKTI-' . $pendaftaran->id . '-' . time(),
            'amount'         => $pendaftaran->biaya ?? 0,
            'status'         => 'pending',
        ]);

        // Hapus bukti lama
        if ($pembayaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        $pembayaran->update([
            'bukti_pembayaran' => $path,
            'status'           => 'pending',   // reset ke pending setelah upload ulang
            'rejection_note'   => null,         // hapus catatan penolakan lama
        ]);

        $previewUrl = asset('storage/' . $path);

        if ($isAjax) {
            return response()->json([
                'success'     => true,
                'message'     => 'Bukti pembayaran berhasil diunggah. Admin akan segera memverifikasi.',
                'preview_url' => $previewUrl,
                'file_name'   => basename($path),
            ]);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Admin akan segera memverifikasi.');
    }

    /**
     * Admin: konfirmasi pembayaran manual.
     * Endpoint: POST /admin/pembayaran/{id}/konfirmasi
     */
    public function konfirmasi($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);

        if ($pembayaran->isPaid()) {
            return back()->with('error', 'Pembayaran ini sudah dikonfirmasi.');
        }

        $pembayaran->update([
            'status'         => 'paid',
            'paid_at'        => now(),
            'snap_token'     => null,
            'rejection_note' => null,
        ]);

        return back()->with('success', "Pembayaran atas nama {$pembayaran->pendaftaran->nama} berhasil dikonfirmasi.");
    }

    /**
     * Admin: tolak bukti pembayaran peserta.
     * Endpoint: POST /admin/pembayaran/{id}/tolak
     */
    public function tolakBukti(Request $request, $id)
    {
        $request->validate([
            'rejection_note' => 'required|string|max:500',
        ], [
            'rejection_note.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $pembayaran = Pembayaran::with('pendaftaran')->findOrFail($id);

        if ($pembayaran->isPaid()) {
            return back()->with('error', 'Pembayaran ini sudah dikonfirmasi, tidak dapat ditolak.');
        }

        $pembayaran->update([
            'status'           => 'rejected',
            'rejection_note'   => $request->rejection_note,
            'bukti_pembayaran' => null,   // hapus bukti yang salah
        ]);

        // Hapus file bukti lama
        if ($pembayaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pembayaran->bukti_pembayaran);
        }

        return back()->with('success', "Bukti pembayaran {$pembayaran->pendaftaran->nama} telah ditolak. Peserta akan mendapat notifikasi.");
    }

    /**
     * Cek status pembayaran terkini — dipakai oleh frontend polling.
     * Endpoint: GET /pembayaran/{id}/status
     */
    public function checkStatus($pendaftaranId)
    {
        $pendaftaran = Pendaftaran::with('pembayaran')->findOrFail($pendaftaranId);
        $pembayaran  = $pendaftaran->pembayaran;

        return response()->json([
            'status'   => $pembayaran?->status ?? 'not_found',
            'paid_at'  => $pembayaran?->paid_at?->format('d M Y H:i'),
            'is_paid'  => $pembayaran?->isPaid() ?? false,
        ]);
    }

    /**
     * Verifikasi transaksi ke Midtrans API dan langsung update status.
     * Dipanggil dari frontend setelah Snap onSuccess / onPending.
     * Tidak bergantung webhook — bekerja langsung dari lokal tanpa ngrok.
     *
     * Endpoint: POST /pembayaran/{id}/verify
     */
    public function verifyPayment(Request $request, $pendaftaranId)
    {
        $pendaftaran = Pendaftaran::with('pembayaran')->findOrFail($pendaftaranId);
        $pembayaran  = $pendaftaran->pembayaran;

        if (!$pembayaran) {
            return response()->json(['error' => 'Data pembayaran tidak ditemukan.'], 404);
        }

        // Jika sudah paid, tidak perlu verifikasi ulang
        if ($pembayaran->isPaid()) {
            return response()->json([
                'status'  => 'paid',
                'is_paid' => true,
                'paid_at' => $pembayaran->paid_at?->format('d M Y H:i'),
            ]);
        }

        // Panggil Midtrans Transaction Status API (server-to-server, tanpa webhook)
        try {
            $txData = \Midtrans\Transaction::status($pembayaran->order_id);
        } catch (\Exception $e) {
            Log::error('Midtrans verifyPayment error: ' . $e->getMessage(), [
                'order_id' => $pembayaran->order_id,
            ]);
            return response()->json([
                'status' => $pembayaran->status,
                'is_paid' => false,
                'error'  => 'Gagal verifikasi ke Midtrans.',
            ], 500);
        }

        $txStatus    = $txData->transaction_status ?? null;
        $fraudStatus = $txData->fraud_status       ?? null;
        $paymentType = $txData->payment_type        ?? null;

        Log::info('verifyPayment', [
            'order_id'  => $pembayaran->order_id,
            'tx_status' => $txStatus,
            'fraud'     => $fraudStatus,
        ]);

        // Tentukan status baru
        $newStatus = null;
        $paidAt    = null;

        if ($txStatus === 'settlement') {
            $newStatus = 'paid';
            $paidAt    = now();
        } elseif ($txStatus === 'capture' && in_array($fraudStatus, ['accept', null, ''])) {
            $newStatus = 'paid';
            $paidAt    = now();
        } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'])) {
            $newStatus = 'cancelled';
        } elseif ($txStatus === 'pending') {
            $newStatus = 'pending';
        }

        if ($newStatus && $newStatus !== $pembayaran->status) {
            $pembayaran->update([
                'status'            => $newStatus,
                'payment_type'      => $paymentType,
                'midtrans_response' => (array) $txData,
                'paid_at'           => $paidAt,
                'snap_token'        => in_array($newStatus, ['paid', 'cancelled']) ? null : $pembayaran->snap_token,
            ]);
        }

        $fresh = $pembayaran->fresh();
        return response()->json([
            'status'  => $fresh->status,
            'is_paid' => $fresh->isPaid(),
            'paid_at' => $fresh->paid_at?->format('d M Y H:i'),
        ]);
    }


    /**
     * HTTP Notification / Webhook dari Midtrans.
     * Endpoint: POST /midtrans/notification
     * Route ini HARUS dikecualikan dari CSRF.
     *
     * Midtrans akan mengirim POST request ke URL ini setiap kali
     * status transaksi berubah (settlement, pending, expire, deny, cancel).
     */

    public function handleNotification(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        // ── 1. Ambil payload JSON dari Midtrans ──────────────────────────────
        $payload = $request->all();

        $orderId           = $payload['order_id']           ?? null;
        $statusCode        = $payload['status_code']        ?? null;
        $grossAmount       = $payload['gross_amount']       ?? null;
        $signatureKeyRaw   = $payload['signature_key']      ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus       = $payload['fraud_status']       ?? null;
        $paymentType       = $payload['payment_type']       ?? null;

        // ── 2. Verifikasi Signature Key ─────────────────────────────────────
        // Format: SHA512(order_id + status_code + gross_amount + server_key)
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKeyRaw !== $expectedSignature) {
            Log::warning('Midtrans webhook: signature tidak valid', [
                'order_id'  => $orderId,
                'received'  => $signatureKeyRaw,
                'expected'  => $expectedSignature,
            ]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // ── 3. Cari record pembayaran berdasarkan order_id ──────────────────
        $pembayaran = Pembayaran::where('order_id', $orderId)->first();

        if (!$pembayaran) {
            Log::warning('Midtrans webhook: order_id tidak ditemukan', ['order_id' => $orderId]);
            return response()->json(['message' => 'Order not found'], 404);
        }

        // ── 4. Tentukan status baru berdasarkan transaction_status ──────────
        //
        // Midtrans transaction_status:
        //   settlement  → pembayaran berhasil (untuk transfer bank / e-wallet)
        //   capture     → pembayaran berhasil (untuk kartu kredit)
        //   pending     → menunggu pembayaran
        //   deny        → ditolak
        //   expire      → kedaluwarsa
        //   cancel      → dibatalkan
        //
        $newStatus = null;
        $paidAt    = null;

        if ($transactionStatus === 'settlement') {
            $newStatus = 'paid';
            $paidAt    = now();
        } elseif ($transactionStatus === 'capture') {
            // Kartu kredit: cek fraud_status
            if ($fraudStatus === 'challenge') {
                $newStatus = 'pending'; // perlu review manual
            } else {
                $newStatus = 'paid';
                $paidAt    = now();
            }
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $newStatus = 'cancelled';
        } elseif ($transactionStatus === 'pending') {
            $newStatus = 'pending';
        }

        // ── 5. Update pembayaran (hanya jika status baru dikenali) ───────────
        if ($newStatus !== null) {
            // Jangan downgrade jika sudah paid
            if ($pembayaran->status === 'paid' && $newStatus !== 'paid') {
                Log::info('Midtrans webhook: skip — sudah paid', ['order_id' => $orderId]);
                return response()->json(['message' => 'Already paid']);
            }

            $pembayaran->update([
                'status'            => $newStatus,
                'payment_type'      => $paymentType,
                'midtrans_response' => $payload,
                'paid_at'           => $paidAt,
                // Hapus snap_token setelah transaksi selesai
                'snap_token'        => in_array($newStatus, ['paid', 'cancelled']) ? null : $pembayaran->snap_token,
            ]);

            Log::info('Midtrans webhook: status diperbarui', [
                'order_id'   => $orderId,
                'old_status' => $pembayaran->getOriginal('status'),
                'new_status' => $newStatus,
                'tx_status'  => $transactionStatus,
                'fraud'      => $fraudStatus,
            ]);
        } else {
            Log::warning('Midtrans webhook: transaction_status tidak dikenali', [
                'order_id'  => $orderId,
                'tx_status' => $transactionStatus,
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * Admin: lihat daftar semua pembayaran.
     * Endpoint: GET /admin/pembayaran
     */
    public function adminIndex(Request $request)
    {
        $query = Pembayaran::with('pendaftaran', 'user')
            ->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas(
                'pendaftaran',
                fn($q) => $q
                    ->where('nama', 'like', "%$s%")
                    ->orWhere('nim', 'like', "%$s%")
                    ->orWhere('email', 'like', "%$s%")
            );
        }

        $pembayaran = $query->paginate(15);
        $stats = [
            'total'         => Pembayaran::count(),
            'paid'          => Pembayaran::where('status', 'paid')->count(),
            'pending'       => Pembayaran::where('status', 'pending')->count(),
            'cancelled'     => Pembayaran::where('status', 'cancelled')->count(),
            'total_revenue' => Pembayaran::where('status', 'paid')->sum('amount'),
        ];

        return view('dashboard.admin_pembayaran', compact('pembayaran', 'stats'));
    }
}
