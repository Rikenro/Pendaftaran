<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Informasi Akun Magang</title>
    <style>
        /* ── Reset & Base ── */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Roboto, Arial, sans-serif;
            background-color: #f0f4f8;
            color: #2d3748;
            padding: 32px 16px;
        }

        /* ── Wrapper ── */
        .wrapper {
            max-width: 620px;
            margin: 0 auto;
        }

        /* ── Header ── */
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 60%, #06b6d4 100%);
            border-radius: 16px 16px 0 0;
            padding: 40px 36px 32px;
            text-align: center;
        }
        .header-logo {
            display: inline-block;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            padding: 14px;
            margin-bottom: 16px;
        }
        .header-logo svg {
            width: 40px; height: 40px;
            display: block;
        }
        .header h1 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.3px;
            line-height: 1.3;
        }
        .header p {
            color: rgba(255,255,255,0.85);
            font-size: 14px;
            margin-top: 6px;
        }

        /* ── Body Card ── */
        .body-card {
            background: #ffffff;
            border-radius: 0 0 16px 16px;
            padding: 36px 36px 40px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.07);
        }

        /* ── Status Badge ── */
        .badge-accepted {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #dcfce7;
            color: #15803d;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 20px;
        }
        .badge-accepted svg { width: 15px; height: 15px; }

        /* ── Greeting ── */
        .greeting {
            font-size: 16px;
            line-height: 1.6;
            color: #374151;
            margin-bottom: 24px;
        }
        .greeting strong { color: #1e40af; }

        /* ── Account Box ── */
        .account-box {
            background: linear-gradient(135deg, #eff6ff 0%, #f0fdf4 100%);
            border: 1.5px solid #bfdbfe;
            border-radius: 12px;
            padding: 24px 28px;
            margin-bottom: 28px;
        }
        .account-box h2 {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #6b7280;
            margin-bottom: 16px;
        }
        .account-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px dashed #dbeafe;
        }
        .account-row:last-child { border-bottom: none; }
        .account-label {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }
        .account-value {
            font-size: 15px;
            font-weight: 700;
            color: #1e3a8a;
            font-family: 'Courier New', Courier, monospace;
            letter-spacing: 0.3px;
        }
        .account-value.password-val {
            background: #1e3a8a;
            color: #ffffff;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 14px;
        }

        /* ── Info Table ── */
        .info-section { margin-bottom: 28px; }
        .info-section h2 {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #6b7280;
            margin-bottom: 12px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .info-table td {
            padding: 9px 12px;
        }
        .info-table tr:nth-child(odd) td { background: #f8fafc; }
        .info-table tr:nth-child(even) td { background: #ffffff; }
        .info-table td:first-child {
            color: #6b7280;
            width: 40%;
            border-radius: 6px 0 0 6px;
            font-weight: 500;
        }
        .info-table td:last-child {
            color: #1e293b;
            font-weight: 600;
            border-radius: 0 6px 6px 0;
        }

        /* ── CTA Button ── */
        .cta-wrap { text-align: center; margin: 28px 0; }
        .cta-btn {
            display: inline-block;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: #ffffff !important;
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            padding: 14px 36px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(59,130,246,0.35);
            letter-spacing: 0.2px;
        }

        /* ── Warning Notice ── */
        .notice {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 6px;
            padding: 14px 16px;
            font-size: 13px;
            color: #92400e;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .notice strong { color: #78350f; }

        /* ── Footer ── */
        .footer {
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
            margin-top: 32px;
            line-height: 1.8;
        }
        .footer strong { color: #6b7280; }
        .divider {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 24px 0;
        }
    </style>
</head>
<body>
<div class="wrapper">

    <!-- ── Header ── -->
    <div class="header">
        <div class="header-logo">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L2 7l10 5 10-5-10-5z" fill="white"/>
                <path d="M2 17l10 5 10-5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                <path d="M2 12l10 5 10-5" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            </svg>
        </div>
        <h1>Sistem Pendaftaran Magang<br>RSJ Tampan Provinsi Riau</h1>
        <p>Notifikasi Resmi Penerimaan Peserta Magang</p>
    </div>

    <!-- ── Body ── -->
    <div class="body-card">

        <!-- Badge -->
        <div>
            <span class="badge-accepted">
                <svg viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Pendaftaran Diterima
            </span>
        </div>

        <!-- Greeting -->
        <p class="greeting">
            Halo, <strong>{{ $namaPeserta }}</strong>!<br><br>
            Selamat🎉 Pendaftaran magang Anda di
            <strong>RSJ Tampan Provinsi Riau</strong> telah <strong>resmi diterima</strong>.
            @if($akunBaru)
            Berikut adalah informasi akun yang telah dibuat untuk Anda agar dapat mengakses portal peserta magang.
            @else
            Berikut adalah informasi akun Anda untuk mengakses portal peserta magang.
            @endif
        </p>

        <!-- Account Info Box -->
        <div class="account-box">
            <h2>🔐 Informasi Akun Portal</h2>
            <div class="account-row">
                <span class="account-label">Email Login : </span>
                <span class="account-value">{{ $email }}</span>
            </div>
            <div class="account-row">
                <span class="account-label">Password : </span>
                <span class="account-value password-val">{{ $password }}</span>
            </div>
        </div>

        <!-- Magang Info -->
        <div class="info-section">
            <h2>📋 Detail Program Magang</h2>
            <table class="info-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>{{ $namaPeserta }}</td>
                </tr>
                <tr>
                    <td>Institusi</td>
                    <td>{{ $asal }}</td>
                </tr>
                <tr>
                    <td>Divisi / Unit</td>
                    <td>{{ $divisi }}</td>
                </tr>
                <tr>
                    <td>Tanggal Mulai</td>
                    <td>{{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td>Tanggal Selesai</td>
                    <td>{{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') }}</td>
                </tr>
            </table>
        </div>

        <!-- CTA -->
        <div class="cta-wrap">
            <a href="{{ url('/login') }}" class="cta-btn">🚀 Login ke Portal Magang</a>
        </div>

        <!-- Warning -->
        <div class="notice">
            ⚠️ <strong>Penting:</strong> Segera ganti password Anda setelah login pertama kali demi keamanan akun.
            Password default Anda adalah <strong>NIM / nomor identitas</strong> yang didaftarkan.
            Jangan bagikan informasi ini kepada siapa pun.
        </div>

        <hr class="divider">

        <p style="font-size:13px; color:#6b7280; line-height:1.7;">
            Jika Anda mengalami kendala saat login atau ada pertanyaan terkait program magang,
            silakan hubungi bagian administrasi RSJ Tampan Provinsi Riau melalui email atau datang langsung
            ke kantor kami pada jam kerja.
        </p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <strong>RSJ Tampan Provinsi Riau</strong><br>
        Email ini dikirim secara otomatis oleh sistem. Mohon jangan membalas email ini.<br>
        © {{ date('Y') }} Sistem Pendaftaran Magang. Hak Cipta Dilindungi.
    </div>

</div>
</body>
</html>
