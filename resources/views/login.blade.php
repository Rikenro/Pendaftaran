<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - RSJ Tampan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --teal: #00A896;
            --teal-dark: #008B7A;
            --teal-light: #E6F7F5;
            --navy: #1A2B4A;
            --text-main: #1E293B;
            --text-sub: #64748B;
            --border: #E2E8F0;
            --bg: linear-gradient(135deg, #F0FDFA 0%, #E0F7F5 50%, #F0FDFA 100%);
            --white: #FFFFFF;
            --error: #EF4444;
            --success: #10B981;
        }

        html, body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            background-attachment: fixed;
            color: var(--text-main);
        }

        /* ── Page Layout ── */
        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── Header / Logo ── */
        .header {
            display: flex;
            justify-content: center;
            padding: 32px 24px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dark) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 168, 150, 0.3);
        }

        .logo-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .logo-text-wrapper {
            display: flex;
            flex-direction: column;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            letter-spacing: -0.3px;
            line-height: 1.2;
        }

        .logo-subtext {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-sub);
            line-height: 1.2;
        }

        /* ── Main Content ── */
        .main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px 48px;
            position: relative;
        }

        /* Decorative elements */
        .decoration {
            position: absolute;
            pointer-events: none;
            user-select: none;
        }

        .decoration-1 {
            top: 10%;
            left: 5%;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, rgba(0, 168, 150, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .decoration-2 {
            bottom: 15%;
            right: 8%;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(0, 168, 150, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .decoration-3 {
            top: 25%;
            right: 15%;
            width: 60px;
            height: 60px;
            border: 2px solid rgba(0, 168, 150, 0.15);
            border-radius: 50%;
        }

        /* ── Card ── */
        .card {
            background: var(--white);
            border-radius: 24px;
            box-shadow:
                0 4px 6px rgba(0, 0, 0, 0.02),
                0 20px 60px rgba(0, 0, 0, 0.08),
                0 0 0 1px rgba(0, 0, 0, 0.02);
            padding: 40px 40px 36px;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            animation: cardIn 0.5s cubic-bezier(.16, 1, .3, 1) forwards;
            opacity: 0;
            transform: translateY(24px) scale(0.98);
        }

        @keyframes cardIn {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .card-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--teal-light);
            color: var(--teal-dark);
            font-size: 12px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            margin-bottom: 16px;
        }

        .card-badge svg {
            width: 14px;
            height: 14px;
        }

        .card-title {
            font-size: 24px;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .card-subtitle {
            font-size: 14px;
            color: var(--text-sub);
            line-height: 1.5;
        }

        /* ── Form Fields ── */
        .field {
            margin-bottom: 20px;
        }

        .field-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
        }

        .forgot-link {
            font-size: 12px;
            font-weight: 600;
            color: var(--teal);
            text-decoration: none;
            transition: color .2s;
        }

        .forgot-link:hover { color: var(--teal-dark); }

        .input-wrap {
            position: relative;
        }

        input[type="email"],
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 44px 14px 16px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-main);
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            outline: none;
            transition: all .2s ease;
            appearance: none;
        }

        input::placeholder {
            color: #94A3B8;
            font-weight: 400;
        }

        input:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 4px rgba(0, 168, 150, 0.1);
        }

        input.is-error {
            border-color: var(--error);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        .input-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94A3B8;
            padding: 6px;
            border: none;
            background: none;
            display: flex;
            align-items: center;
            transition: color .2s;
            border-radius: 6px;
        }

        .input-icon:hover { 
            color: var(--teal);
            background: var(--teal-light);
        }

        /* Error messages */
        .field-error {
            margin-top: 6px;
            font-size: 12px;
            font-weight: 500;
            color: var(--error);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .field-error::before {
            content: '';
            width: 14px;
            height: 14px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%23EF4444' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cline x1='12' y1='8' x2='12' y2='12'/%3E%3Cline x1='12' y1='16' x2='12.01' y2='16'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
        }

        /* ── Alert ── */
        .alert {
            background: #FEF2F2;
            border: 1.5px solid #FECACA;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 500;
            color: var(--error);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* ── Submit Button ── */
        .btn-masuk {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 14px 24px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            color: var(--white);
            background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dark) 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            letter-spacing: 0.3px;
            transition: all .2s ease;
            margin-top: 8px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(0, 168, 150, 0.35);
        }

        .btn-masuk::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,.2) 0%, transparent 50%);
            pointer-events: none;
        }

        .btn-masuk:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 168, 150, 0.45);
        }

        .btn-masuk:active {
            transform: translateY(0);
            box-shadow: 0 4px 14px rgba(0, 168, 150, 0.35);
        }

        .btn-masuk:disabled {
            opacity: .7;
            cursor: not-allowed;
            transform: none;
        }

        .btn-masuk svg {
            width: 18px;
            height: 18px;
        }

        /* ── Back to Home Button ── */
        .btn-beranda {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px 24px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            color: #374151;
            background: #f8fafb;
            border: 1.5px solid #e2e6ea;
            border-radius: 13px;
            cursor: pointer;
            letter-spacing: 0;
            transition: all .15s ease;
            margin-top: 10px;
            text-decoration: none;
        }

        .btn-beranda:hover {
            background: var(--teal-light);
            border-color: #9FE1CB;
            color: var(--teal-dark);
        }

        .btn-beranda svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* ── Register Link ── */
        .register-text {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            font-size: 14px;
            color: var(--text-sub);
        }

        .register-text a {
            color: var(--teal);
            font-weight: 700;
            text-decoration: none;
            transition: color .2s;
        }

        .register-text a:hover { color: var(--teal-dark); }

        /* ── Footer ── */
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 13px;
            color: var(--text-sub);
        }

        /* ── Responsive ── */
        @media (max-width: 480px) {
            .card { 
                padding: 32px 24px 28px;
                margin: 0 12px;
            }
            .decoration { display: none; }
            .card-title { font-size: 22px; }
        }
    </style>
</head>
<body>

<div class="page">

    <!-- Header -->
    <header class="header">
        <a href="{{ url('/') }}" class="logo">
            <div class="logo-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
            </div>
            <div class="logo-text-wrapper">
                <span class="logo-text">RSJ Tampan</span>
                <span class="logo-subtext">Unit Diklit</span>
            </div>
        </a>
    </header>

    <!-- Main -->
    <main class="main">
        <!-- Decorative elements -->
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>
        <div class="decoration decoration-3"></div>

        <!-- Login Card -->
        <div class="card">

            <div class="card-header">
                <div class="card-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                    </svg>
                    Portal Magang 2026
                </div>
                <h1 class="card-title">Selamat Datang Kembali</h1>
                <p class="card-subtitle">Masuk ke akun Anda</p>
            </div>

            {{-- Session status (e.g. logged out message) --}}
            @if (session('status'))
                <div class="alert" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- Email / Phone -->
                <div class="field">
                    <label for="email">Email</label>
                    <div class="input-wrap" style="margin-top:8px">
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            autocomplete="email"
                            autofocus
                            class="{{ $errors->has('email') ? 'is-error' : '' }}"
                            required
                        >
                    </div>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="field">
                    <div class="field-header">
                        <label for="password">Password</label>
                        @if (Route::has('password.request'))
                            <a class="forgot-link" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>
                    <div class="input-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            class="{{ $errors->has('password') ? 'is-error' : '' }}"
                            required
                        >
                        <button type="button" class="input-icon" onclick="togglePassword()" aria-label="Toggle password visibility">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-masuk" id="submitBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    Masuk
                </button>

                <!-- Back to Home -->
                <a href="{{ url('/') }}" class="btn-beranda" id="berandaBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </form>

            <!-- Register -->
            @if (Route::has('daftar'))
                <p class="register-text">
                    Belum memiliki akun?
                    <a href="{{ route('daftar') }}">Daftar Sekarang</a>
                </p>
            @endif

        </div>
        <!-- /card -->

    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} RSJ Tampan - Unit Diklat & Pengembangan
    </footer>

</div>

<script>
    // Toggle password visibility
    function togglePassword() {
        const pw = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        const isHidden = pw.type === 'password';
        pw.type = isHidden ? 'text' : 'password';

        // Swap icon: open eye vs. strikethrough
        icon.innerHTML = isHidden
            ? `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`
            : `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
            <line x1="1" y1="1" x2="23" y2="23"/>`;
    }

    // Loading state on submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-spin">
                <circle cx="12" cy="12" r="10" stroke-opacity="0.25"/>
                <path d="M12 2a10 10 0 0 1 10 10" stroke-opacity="1"/>
            </svg>
            Memproses...
        `;
    });
</script>

</body>
</html>
