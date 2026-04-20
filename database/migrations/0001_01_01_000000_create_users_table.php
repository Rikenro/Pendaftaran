<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'pembimbing', 'peserta'])->default('peserta');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('pembimbing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nama');
            $table->string('unit_kerja');
            $table->string('no_telepon')->nullable();
            $table->timestamps();
        });

        // Tabel pendaftaran: menyimpan data lamaran yang masuk dari form
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            // FK ke user jika pendaftar sudah punya akun (pendaftaran ulang)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nama');
            $table->string('email');
            $table->string('no_telepon');
            $table->string('nim');
            $table->string('jurusan');
            $table->string('asal');
            $table->string('divisi');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('dokumen_path')->nullable();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->integer('hari_kerja')->nullable(); // total hari kerja (Senin-Jumat - libur)
            $table->decimal('biaya', 12, 2)->nullable(); // biaya = hari_kerja × tarif/hari
            $table->timestamps();
        });

        // Tabel peserta: data intern aktif yang telah diterima (berelasi ke pendaftaran)
        // Satu user bisa jadi peserta di beberapa periode magang (pendaftaran ulang)
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->nullable()->constrained('pendaftaran')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('pembimbing_id')->nullable()->constrained('pembimbing')->onDelete('set null');
            $table->string('nama');
            $table->string('email');
            $table->string('nim');
            $table->string('divisi');
            $table->string('asal');
            $table->string('jurusan');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->timestamps();
            // Satu pendaftaran hanya bisa menghasilkan satu record peserta
            $table->unique('pendaftaran_id');
        });

        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta')->onDelete('cascade');
            $table->date('tanggal');
            $table->time('waktu_masuk')->nullable();
            $table->time('waktu_keluar')->nullable();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha'])->default('hadir');
            $table->timestamps();
        });

        Schema::create('daily_report', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->constrained('peserta')->onDelete('cascade');
            $table->date('tanggal');
            $table->string('judul');
            $table->text('deskripsi_kegiatan');
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_report');
        Schema::dropIfExists('absensi');
        Schema::dropIfExists('peserta');
        Schema::dropIfExists('pendaftaran');
        Schema::dropIfExists('pembimbing');
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
