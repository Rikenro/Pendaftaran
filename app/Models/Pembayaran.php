<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pendaftaran_id', 'user_id', 'order_id', 'amount', 'status',
        'snap_token', 'payment_type', 'midtrans_response',
        'bukti_pembayaran', 'rejection_note', 'paid_at',
    ];

    protected $casts = [
        'midtrans_response' => 'array',
        'paid_at'           => 'datetime',
        'amount'            => 'decimal:2',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Label status */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'paid'      => 'Sudah Dibayar',
            'pending'   => 'Belum Dibayar',
            'failed'    => 'Gagal',
            'cancelled' => 'Dibatalkan',
            'rejected'  => 'Bukti Ditolak',
            default     => ucfirst($this->status),
        };
    }

    /** Apakah pembayaran sudah lunas */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
