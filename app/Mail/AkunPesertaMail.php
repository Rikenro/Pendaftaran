<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AkunPesertaMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $namaPeserta;
    public string $email;
    public string $password;
    public string $tanggalMulai;
    public string $tanggalSelesai;
    public string $divisi;
    public string $asal;
    public bool   $akunBaru;

    /**
     * @param  string  $namaPeserta
     * @param  string  $email
     * @param  string  $password       Plain-text password (NIM)
     * @param  string  $tanggalMulai
     * @param  string  $tanggalSelesai
     * @param  string  $divisi
     * @param  string  $asal
     * @param  bool    $akunBaru       true = akun baru dibuat, false = akun lama dipakai
     */
    public function __construct(
        string $namaPeserta,
        string $email,
        string $password,
        string $tanggalMulai,
        string $tanggalSelesai,
        string $divisi,
        string $asal,
        bool   $akunBaru = true
    ) {
        $this->namaPeserta    = $namaPeserta;
        $this->email          = $email;
        $this->password       = $password;
        $this->tanggalMulai   = $tanggalMulai;
        $this->tanggalSelesai = $tanggalSelesai;
        $this->divisi         = $divisi;
        $this->asal           = $asal;
        $this->akunBaru       = $akunBaru;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Selamat! Pendaftaran Magang Anda Diterima — Informasi Akun',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.akun_peserta',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
