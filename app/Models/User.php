<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Role helpers
    public function isAdmin(): bool      { return $this->role === 'admin'; }
    public function isPembimbing(): bool { return $this->role === 'pembimbing'; }
    public function isPeserta(): bool    { return $this->role === 'peserta'; }

    // Relations

    // Satu user bisa jadi peserta di beberapa periode magang
    public function peserta()
    {
        return $this->hasMany(Peserta::class);
    }

    // Peserta aktif saat ini (magang belum selesai)
    public function pesertaAktif()
    {
        return $this->hasOne(Peserta::class)
            ->whereHas('pendaftaran', fn($q) => $q->where('status', 'accepted'))
            ->latest();
    }

    public function pendaftaran()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function pembimbing()
    {
        return $this->hasOne(Pembimbing::class);
    }
}
