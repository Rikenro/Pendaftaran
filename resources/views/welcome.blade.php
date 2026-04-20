<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Beranda - RSJ Tampan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        medical: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .gradient-hero {
            background: linear-gradient(135deg, #f0f9ff 0%, #ecfdf5 50%, #e0f2fe 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="font-sans text-gray-700 bg-gray-50">
    
    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-medical-600 rounded-xl flex items-center justify-center">
                        <i data-lucide="heart-pulse" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">RSJ Tampan</h1>
                        <p class="text-xs text-gray-500">Unit Diklat & Pengembangan</p>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="/" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                        Beranda
                    </a>
                    <a href="#program" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                        Informasi Program
                    </a>
                    <a href="#alur" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                        Alur Pendaftaran
                    </a>
                    <a href="{{ route('login') }}" class="ml-4 px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-primary-600 to-medical-600 hover:from-primary-700 hover:to-medical-700 rounded-lg shadow-lg shadow-primary-500/25 transition-all hover:shadow-xl hover:shadow-primary-500/30">
                        <span class="flex items-center gap-2">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                            Login
                        </span>
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                    <i data-lucide="menu" class="w-6 h-6 text-gray-600"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
            <div class="px-4 py-3 space-y-2">
                <a href="#awal" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 rounded-lg">Beranda</a>
                <a href="#program" class="block px-4 py-3 text-sm font-medium text-gray-600 hover:bg-primary-50 rounded-lg">Informasi Program</a>
                <a href="#alur" class="block px-4 py-3 text-sm font-medium text-gray-600 hover:bg-primary-50 rounded-lg">Alur Pendaftaran</a>
                <a href="{{ route('login') }}" class="block px-4 py-3 text-sm font-medium text-primary-600 bg-primary-50 rounded-lg">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="awal" class="gradient-hero pt-28 pb-16 lg:pt-36 lg:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary-100 text-primary-700 rounded-full text-sm font-medium">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        Pendaftaran Dibuka Tahun 2026
                    </div>
                    <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight">
                        Sistem Informasi <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-medical-600">Pendaftaran Magang Online</span>
                    </h1>
                    <p class="text-lg text-gray-600 leading-relaxed max-w-xl">
                        Selamat datang di portal resmi penerimaan peserta magang RSJ Tampan. Kami membuka kesempatan bagi mahasiswa dan siswa SMK untuk belajar di lingkungan rumah sakit profesional.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('daftar') }}" class="inline-flex items-center gap-2 px-8 py-4 text-white font-semibold bg-gradient-to-r from-primary-600 to-medical-600 hover:from-primary-700 hover:to-medical-700 rounded-xl shadow-xl shadow-primary-500/25 transition-all hover:shadow-2xl hover:shadow-primary-500/30 hover:-translate-y-0.5">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('tracking') }}" class="inline-flex items-center gap-2 px-8 py-4 text-gray-700 font-semibold bg-white hover:bg-gray-50 border border-gray-200 rounded-xl shadow-sm transition-all hover:shadow-md">
                            <i data-lucide="info" class="w-5 h-5"></i>
                            Lihat Status
                        </a>
                    </div>
                    <div class="flex items-center gap-6 pt-4">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-500"></i>
                            Sertifikat Resmi
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-500"></i>
                            Pembimbing Ahli
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i data-lucide="check-circle" class="w-5 h-5 text-primary-500"></i>
                            Fasilitas Lengkap
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-r from-primary-400 to-medical-400 rounded-3xl blur-3xl opacity-20"></div>
                    <div class="relative glass-card rounded-3xl p-8 shadow-2xl">
                        <div class="grid grid-cols-3 gap-4">
                            <div class="text-center p-4 bg-primary-50 rounded-xl">
                                <div class="text-2xl font-bold text-primary-600">500+</div>
                                <div class="text-xs text-gray-600">Peserta Magang</div>
                            </div>
                            <div class="text-center p-4 bg-medical-50 rounded-xl">
                                <div class="text-2xl font-bold text-medical-600">15+</div>
                                <div class="text-xs text-gray-600">Unit Kerja</div>
                            </div>
                            <div class="text-center p-4 bg-purple-50 rounded-xl">
                                <div class="text-2xl font-bold text-purple-600">98%</div>
                                <div class="text-xs text-gray-600">Kepuasan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Program -->
    <section id="program" class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-block px-4 py-1.5 bg-primary-100 text-primary-700 rounded-full text-sm font-medium mb-4">Keunggulan Kami</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Mengapa Memilih Program Magang Kami?</h2>
                <p class="text-gray-600">Kami menyediakan pengalaman belajar terbaik dengan fasilitas modern dan tenaga pengajar profesional di bidang kesehatan.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="group p-8 bg-gradient-to-br from-primary-50 to-white rounded-2xl border border-primary-100 hover-lift">
                    <div class="w-14 h-14 bg-primary-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="award" class="w-7 h-7 text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Sertifikat Resmi</h3>
                    <p class="text-gray-600 leading-relaxed">Dapatkan sertifikat magang resmi dari pihak Rumah Sakit yang diakui secara nasional.</p>
                </div>

                <div class="group p-8 bg-gradient-to-br from-medical-50 to-white rounded-2xl border border-medical-100 hover-lift">
                    <div class="w-14 h-14 bg-medical-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="users" class="w-7 h-7 text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pembimbing Ahli</h3>
                    <p class="text-gray-600 leading-relaxed">Dibimbing oleh tenaga medis profesional yang ahli dan berpengalaman di bidangnya.</p>
                </div>

                <div class="group p-8 bg-gradient-to-br from-purple-50 to-white rounded-2xl border border-purple-100 hover-lift">
                    <div class="w-14 h-14 bg-purple-500 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="stethoscope" class="w-7 h-7 text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Paparan Langsung</h3>
                    <p class="text-gray-600 leading-relaxed">Pengalaman belajar langsung terhadap operasional layanan kesehatan di rumah sakit.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Posisi yang Tersedia -->
    <section class="py-16 lg:py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-block px-4 py-1.5 bg-medical-100 text-medical-700 rounded-full text-sm font-medium mb-4">Lowongan Magang</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Posisi yang Tersedia</h2>
                <p class="text-gray-600">Pilih posisi magang sesuai dengan bidang studi dan minat Anda.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gradient-to-r from-primary-600 to-medical-600 text-white">
                                <th class="px-6 py-5 text-left text-sm font-semibold">Unit Kerja</th>
                                <th class="px-6 py-5 text-left text-sm font-semibold">Kualifikasi Pendidikan</th>
                                <th class="px-6 py-5 text-left text-sm font-semibold">Durasi</th>
                                <th class="px-6 py-5 text-center text-sm font-semibold">Status</th>
                                <th class="px-6 py-5 text-center text-sm font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center">
                                            <i data-lucide="user-nurse" class="w-5 h-5 text-primary-600"></i>
                                        </div>
                                        <span class="font-medium text-gray-900">Keperawatan</span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-gray-600">D3/S1 Keperawatan</td>
                                <td class="px-6 py-5 text-gray-600">3 Bulan</td>
                                <td class="px-6 py-5 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                        Tersedia
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <a href="{{ route('daftar') }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">Daftar →</a>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-medical-100 rounded-lg flex items-center justify-center">
                                            <i data-lucide="file-text" class="w-5 h-5 text-medical-600"></i>
                                        </div>
                                        <span class="font-medium text-gray-900">Rekam Medis</span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-gray-600">D3 Rekam Medis</td>
                                <td class="px-6 py-5 text-gray-600">2 Bulan</td>
                                <td class="px-6 py-5 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm font-medium">
                                        <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                        Penuh
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="text-gray-400 text-sm">Tutup</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <i data-lucide="building-2" class="w-5 h-5 text-purple-600"></i>
                                        </div>
                                        <span class="font-medium text-gray-900">Administrasi Umum</span>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-gray-600">Semua Jurusan / SMK</td>
                                <td class="px-6 py-5 text-gray-600">2 Bulan</td>
                                <td class="px-6 py-5 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                        Tersedia
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <a href="{{ route('daftar') }}" class="text-primary-600 hover:text-primary-700 font-medium text-sm">Daftar →</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Persyaratan Dokumen -->
    <section id="alur" class="py-16 lg:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-start">
                <div>
                    <span class="inline-block px-4 py-1.5 bg-purple-100 text-purple-700 rounded-full text-sm font-medium mb-4">Persyaratan</span>
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-6">Dokumen yang Diperlukan</h2>
                    <p class="text-gray-600 mb-8">Pastikan Anda menyiapkan semua dokumen berikut sebelum melakukan pendaftaran online.</p>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                            <div class="w-10 h-10 bg-primary-500 text-white rounded-lg flex items-center justify-center font-bold shrink-0 group-hover:scale-110 transition-transform">1</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Surat Pengantar</h4>
                                <p class="text-sm text-gray-600 mt-1">Dari Instansi Pendidikan/Kampus asal</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                            <div class="w-10 h-10 bg-primary-500 text-white rounded-lg flex items-center justify-center font-bold shrink-0 group-hover:scale-110 transition-transform">2</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Curriculum Vitae (CV)</h4>
                                <p class="text-sm text-gray-600 mt-1">CV terbaru dengan foto formal</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                            <div class="w-10 h-10 bg-primary-500 text-white rounded-lg flex items-center justify-center font-bold shrink-0 group-hover:scale-110 transition-transform">3</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Fotokopi KTP/Kartu Pelajar</h4>
                                <p class="text-sm text-gray-600 mt-1">Identitas diri yang masih berlaku</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                            <div class="w-10 h-10 bg-primary-500 text-white rounded-lg flex items-center justify-center font-bold shrink-0 group-hover:scale-110 transition-transform">4</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Transkrip Nilai Terakhir</h4>
                                <p class="text-sm text-gray-600 mt-1">Dari semester terakhir yang ditempuh</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-5 bg-gray-50 rounded-xl hover:bg-primary-50 transition-colors group">
                            <div class="w-10 h-10 bg-primary-500 text-white rounded-lg flex items-center justify-center font-bold shrink-0 group-hover:scale-110 transition-transform">5</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Pas Foto 3x4</h4>
                                <p class="text-sm text-gray-600 mt-1">Background merah, terbaru</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:sticky lg:top-24">
                    <div class="bg-gradient-to-br from-primary-600 to-medical-600 rounded-2xl p-8 text-white shadow-2xl">
                        <div class="w-16 h-16 bg-white/20 rounded-xl flex items-center justify-center mb-6">
                            <i data-lucide="calendar-clock" class="w-8 h-8 text-white"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Jadwal Pendaftaran</h3>
                        <div class="space-y-4 mb-8">
                            <div class="flex justify-between items-center py-3 border-b border-white/20">
                                <span class="text-white/80">Pendaftaran Dibuka</span>
                                <span class="font-semibold">1 Januari 2026</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-white/20">
                                <span class="text-white/80">Pendaftaran Ditutup</span>
                                <span class="font-semibold">28 Februari 2026</span>
                            </div>
                            <div class="flex justify-between items-center py-3 border-b border-white/20">
                                <span class="text-white/80">Pengumuman</span>
                                <span class="font-semibold">15 Maret 2026</span>
                            </div>
                            <div class="flex justify-between items-center py-3">
                                <span class="text-white/80">Mulai Magang</span>
                                <span class="font-semibold">1 April 2026</span>
                            </div>
                        </div>
                        <a href="{{ route('daftar') }}" class="block w-full py-4 text-center bg-white text-primary-600 font-semibold rounded-xl hover:bg-gray-100 transition-colors">
                            Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hubungi Kami -->
    <section class="py-16 lg:py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="inline-block px-4 py-1.5 bg-primary-100 text-primary-700 rounded-full text-sm font-medium mb-4">Kontak</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4">Hubungi Kami</h2>
                <p class="text-gray-600">Jika memiliki pertanyaan terkait kendala teknis pendaftaran, silakan hubungi bagian Diklat kami.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 max-w-2xl mx-auto">
                <a href="mailto:diklat@rssehatsejahtera.com" class="flex items-center gap-4 p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow group">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center group-hover:bg-primary-500 transition-colors">
                        <i data-lucide="mail" class="w-6 h-6 text-primary-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Email</p>
                        <p class="font-semibold text-gray-900">diklat@rsjtampan.com</p>
                    </div>
                </a>

                <a href="https://wa.me/6281234567890" target="_blank" class="flex items-center gap-4 p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow group">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                        <i data-lucide="message-circle" class="w-6 h-6 text-green-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">WhatsApp</p>
                        <p class="font-semibold text-gray-900">0812-3456-7890</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-medical-600 rounded-xl flex items-center justify-center">
                        <i data-lucide="heart-pulse" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h3 class="font-bold">RS Sehat Sejahtera</h3>
                        <p class="text-sm text-gray-400">Unit Diklat & Pengembangan</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm">&copy; 2026 Unit Diklat - RS Sehat Sejahtera. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    mobileMenu.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
