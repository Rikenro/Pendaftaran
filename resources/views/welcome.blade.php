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
        :root {
            --hijau: #1D9E75;
            --hijau-dark: #0F6E56;
            --hijau-light: #E1F5EE;
        }
        .gradient-hero {
            background: linear-gradient(135deg, #f0faf6 0%, #ecfdf5 50%, #f0faf6 100%);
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
        /* Green button */
        .btn-hijau {
            background: var(--hijau);
            color: white;
            border: none;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
        }
        .btn-hijau:hover {
            background: var(--hijau-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(29,158,117,0.35);
        }
        .text-hijau-gradient {
            background: linear-gradient(135deg, var(--hijau) 0%, var(--hijau-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        @media (max-width: 767px) {
            .hero-title { font-size: 1.875rem; line-height: 2.25rem; }
            .hero-desc  { font-size: 1rem; }
            .step-connector { display: none; }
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
                        <p class="text-xs text-gray-500">Unit Diklit</p>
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
                    <a href="#alur-magang" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-colors">
                        Alur Program
                    </a>
                    <a href="{{ route('login') }}" class="btn-hijau ml-4 px-5 py-2.5 text-sm font-medium text-white rounded-lg flex items-center gap-2" style="background:#1D9E75;">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Login
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                    <i id="menu-icon-open" data-lucide="menu" class="w-6 h-6 text-gray-600"></i>
                    <i id="menu-icon-close" data-lucide="x" class="w-6 h-6 text-gray-600 hidden"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
            <div class="px-4 py-3 space-y-2">
                <a href="#awal" class="block px-4 py-3 text-sm font-medium text-gray-700 hover:bg-primary-50 rounded-lg">Beranda</a>
                <a href="#program" class="block px-4 py-3 text-sm font-medium text-gray-600 hover:bg-primary-50 rounded-lg">Informasi Program</a>
                <a href="#alur-magang" class="block px-4 py-3 text-sm font-medium text-gray-600 hover:bg-primary-50 rounded-lg">Alur Program</a>
                <a href="{{ route('login') }}" class="block px-4 py-3 text-sm font-medium text-primary-600 bg-primary-50 rounded-lg">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="awal" class="gradient-hero pt-24 pb-12 lg:pt-36 lg:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <!-- Left: Text -->
                <div class="space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-primary-100 text-primary-700 rounded-full text-sm font-medium">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        Pendaftaran Dibuka Tahun 2026
                    </div>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 leading-tight">
                        Sistem Informasi
                        <span class="block text-hijau-gradient">Pendaftaran Magang Online</span>
                    </h1>
                    <p class="text-base sm:text-lg text-gray-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Selamat datang di portal resmi penerimaan peserta magang RSJ Tampan. Kami membuka kesempatan bagi mahasiswa dan siswa SMK untuk belajar di lingkungan rumah sakit profesional.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-3">
                        <a href="{{ route('daftar') }}" class="btn-hijau inline-flex items-center justify-center gap-2 px-6 py-3.5 text-white font-semibold rounded-xl" style="background:#1D9E75;box-shadow:0 8px 20px rgba(29,158,117,0.3);">
                            <i data-lucide="user-plus" class="w-5 h-5"></i>
                            Daftar Sekarang
                        </a>
                        <a href="{{ route('tracking') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 text-gray-700 font-semibold bg-white hover:bg-gray-50 border border-gray-200 rounded-xl shadow-sm transition-all hover:shadow-md">
                            <i data-lucide="info" class="w-5 h-5"></i>
                            Lihat Status
                        </a>
                    </div>
                    <div class="flex flex-wrap justify-center lg:justify-start items-center gap-4 pt-2">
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

                <!-- Right: Stats Card (hidden on small mobile, shown sm+) -->
                <div class="relative hidden sm:block">
                    <div class="absolute inset-0 bg-gradient-to-r from-primary-400 to-medical-400 rounded-3xl blur-3xl opacity-20"></div>
                    <div class="relative glass-card rounded-3xl p-6 sm:p-8 shadow-2xl">
                        <div class="grid grid-cols-3 gap-3 sm:gap-4">
                            <div class="text-center p-3 sm:p-4 bg-primary-50 rounded-xl">
                                <div class="text-xl sm:text-2xl font-bold text-primary-600">500+</div>
                                <div class="text-xs text-gray-600">Peserta Magang</div>
                            </div>
                            <div class="text-center p-3 sm:p-4 bg-medical-50 rounded-xl">
                                <div class="text-xl sm:text-2xl font-bold text-medical-600">5+</div>
                                <div class="text-xs text-gray-600">Unit Kerja</div>
                            </div>
                            <div class="text-center p-3 sm:p-4 bg-purple-50 rounded-xl">
                                <div class="text-xl sm:text-2xl font-bold text-purple-600">98%</div>
                                <div class="text-xs text-gray-600">Kepuasan</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats inline for xs mobile only -->
                <div class="grid grid-cols-3 gap-3 sm:hidden">
                    <div class="text-center p-3 bg-primary-50 rounded-xl">
                        <div class="text-lg font-bold text-primary-600">500+</div>
                        <div class="text-xs text-gray-600">Peserta</div>
                    </div>
                    <div class="text-center p-3 bg-medical-50 rounded-xl">
                        <div class="text-lg font-bold text-medical-600">5+</div>
                        <div class="text-xs text-gray-600">Unit Kerja</div>
                    </div>
                    <div class="text-center p-3 bg-purple-50 rounded-xl">
                        <div class="text-lg font-bold text-purple-600">98%</div>
                        <div class="text-xs text-gray-600">Kepuasan</div>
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

    <!-- Alur Magang -->
    <section id="alur-magang" class="py-16 bg-gray-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Alur Magang RSJ Tampan</h2>
                <p class="text-gray-500 text-sm">Tahapan program magang dari awal hingga mendapatkan sertifikat resmi</p>
            </div>

            <!-- Stepper -->
            <div class="relative">
                <!-- Garis penghubung desktop -->
                <div class="hidden md:block absolute top-6 left-0 right-0 h-px bg-gray-300 mx-12"></div>

                <div class="grid grid-cols-3 md:grid-cols-6 gap-4 md:gap-6">

                    <!-- Step 1 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-primary-600 text-white font-bold text-sm flex items-center justify-center mb-3 shadow-md">1</div>
                        <p class="text-sm font-semibold text-gray-800">Pengisian Data Diri</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-primary-600 text-white font-bold text-sm flex items-center justify-center mb-3 shadow-md">2</div>
                        <p class="text-sm font-semibold text-gray-800">Pengajuan Magang</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-primary-600 text-white font-bold text-sm flex items-center justify-center mb-3 shadow-md">3</div>
                        <p class="text-sm font-semibold text-gray-800">Verifikasi Berkas</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-primary-600 text-white font-bold text-sm flex items-center justify-center mb-3 shadow-md">4</div>
                        <p class="text-sm font-semibold text-gray-800">Mulai Magang</p>
                    </div>

                    <!-- Step 5 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-primary-600 text-white font-bold text-sm flex items-center justify-center mb-3 shadow-md">5</div>
                        <p class="text-sm font-semibold text-gray-800">Pembayaran</p>
                    </div>

                    <!-- Step 6 -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-primary-700 text-white font-bold text-sm flex items-center justify-center mb-3 shadow-md ring-4 ring-primary-100">6</div>
                        <p class="text-sm font-semibold text-gray-800">Selesai Magang</p>
                    </div>

                </div>
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('daftar') }}" class="btn-hijau inline-flex items-center gap-2 px-6 py-3 text-sm text-white font-semibold rounded-lg" style="background:#1D9E75;box-shadow:0 4px 14px rgba(29,158,117,0.3);">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </section>


    <!-- Persyaratan Dokumen -->
    <section id="alur" class="py-10 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <div>
                    <span class="inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-xs font-medium mb-3">Persyaratan</span>
                    <h2 class="text-2xl font-bold text-gray-900 mb-3">Dokumen yang Diperlukan</h2>
                    <p class="text-gray-500 text-sm mb-5">Siapkan dokumen berikut sebelum melakukan pendaftaran online.</p>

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
                                <h4 class="font-semibold text-gray-900">Upload KTP/Kartu Pelajar</h4>
                                <p class="text-sm text-gray-600 mt-1">Identitas diri yang masih berlaku</p>
                            </div>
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

                <a href="https://wa.me/6289655345775" target="_blank" class="flex items-center gap-4 p-6 bg-white rounded-2xl shadow-lg hover:shadow-xl transition-shadow group">
                    <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center group-hover:bg-green-500 transition-colors">
                        <i data-lucide="message-circle" class="w-6 h-6 text-green-600 group-hover:text-white transition-colors"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 mb-1">WhatsApp</p>
                        <p class="font-semibold text-gray-900">0896-5534-5775</p>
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
                        <h3 class="font-bold">Rumah sakit jiwa Tampan</h3>
                        <p class="text-sm text-gray-400">Unit Diklit</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm">&copy; 2026 Unit Diklat - RSJ Tampan. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIconOpen = document.getElementById('menu-icon-open');
        const menuIconClose = document.getElementById('menu-icon-close');

        mobileMenuBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            menuIconOpen.classList.toggle('hidden', !isHidden);
            menuIconClose.classList.toggle('hidden', isHidden);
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
