# Sistem Pendaftaran Magang Berbasis Web

Sistem Pendaftaran Magang Berbasis Web merupakan aplikasi berbasis Laravel yang digunakan untuk mengelola proses pendaftaran magang secara online, mulai dari pendaftaran peserta, pembayaran, verifikasi, hingga pencetakan sertifikat.

---

# Teknologi yang Digunakan

- PHP 8.2+
- Laravel 12
- MySQL / MariaDB
- Bootstrap
- Vite
- JavaScript
- Composer
- Node.js
- Midtrans Snap
- Laravel Snappy (wkhtmltopdf)

---

# Persyaratan Sistem

Pastikan perangkat telah terinstal software berikut:

- Git
- PHP 8.2 atau lebih baru
- Composer 2.x
- Node.js 18 atau lebih baru
- NPM
- MySQL / MariaDB
- wkhtmltopdf (untuk fitur download sertifikat)

Cek versi software:

```bash
php -v
composer -V
node -v
npm -v
git --version
```

---

# Instalasi

## 1. Clone Repository

```bash
git clone -b update1 https://github.com/Rikenro/Pendaftaran.git
```

Masuk ke folder project.

```bash
cd Pendaftaran
```

---

## 2. Install Dependency Backend

Install seluruh dependency Laravel.

```bash
composer install
```

> **Catatan**
>
> Jangan menjalankan perintah `php artisan` sebelum proses `composer install` selesai.

---

## 3. Install Dependency Frontend

```bash
npm install
```

Perintah ini akan membuat folder `node_modules`.

---

# Konfigurasi

## 1. Salin File Environment

Windows

```cmd
copy .env.example .env
```

Linux/macOS

```bash
cp .env.example .env
```

---

## 2. Konfigurasi Database

Buat database baru, misalnya:

```
pendaftaran
```

Kemudian ubah konfigurasi database pada file `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pendaftaran
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan dengan konfigurasi MySQL masing-masing.

---

## 3. Konfigurasi Midtrans

Aplikasi menggunakan **Midtrans Snap** sebagai payment gateway.

### Membuat Akun Sandbox

Daftar akun:

https://dashboard.sandbox.midtrans.com/register

Login Dashboard:

https://dashboard.sandbox.midtrans.com

---

### Mengambil API Key

Masuk ke:

```
Settings → Access Keys
```

Salin:

- Server Key
- Client Key

Tambahkan pada file `.env`

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxxxxxxxx

MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

Gunakan **Sandbox Key** saat proses development.

---

## 4. Konfigurasi Download Sertifikat

Fitur download sertifikat menggunakan package **Laravel Snappy** dan **wkhtmltopdf**.

### Install wkhtmltopdf

Download:

https://wkhtmltopdf.org/downloads.html

Contoh lokasi instalasi pada Windows:

```
C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe
```

Tambahkan ke file `.env`

Windows

```env
WKHTML_PDF_BINARY="C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe"
```

Linux

```env
WKHTML_PDF_BINARY="/usr/bin/wkhtmltopdf"
```

---

# Menyiapkan Aplikasi

## 1. Generate Application Key

```bash
php artisan key:generate
```

---

## 2. Bersihkan Cache

```bash
php artisan optimize:clear
```

---

## 3. Jalankan Migration

```bash
php artisan migrate
```

Jalankan seeder:

```bash
php artisan migrate --seed
```

---

## 4. Membuat Symbolic Link Storage

```bash
php artisan storage:link
```

---

# Menjalankan Aplikasi

## Terminal 1

Jalankan Laravel.

```bash
php artisan serve
```

---

## Terminal 2

Jalankan Vite.

```bash
npm run dev
```

---

Setelah kedua proses berjalan, buka browser dan akses:

```
http://127.0.0.1:8000
```

Aplikasi siap digunakan.

---

# Menjalankan Project Selanjutnya

Setelah proses instalasi selesai, Anda hanya perlu menjalankan:

Terminal 1

```bash
php artisan serve
```

Terminal 2

```bash
npm run dev
```

Tidak perlu menjalankan kembali `composer install`, `npm install`, atau `php artisan key:generate`, kecuali terdapat perubahan dependency atau melakukan clone ulang repository.

---
