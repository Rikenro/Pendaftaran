<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Peserta — RSJ Tampan</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <style>
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --teal: #1D9E75;
      --teal-dark: #0F6E56;
      --teal-light: #E1F5EE;
      --teal-mid: #9FE1CB;
      --navy: #0f1f2e;
      --white: #fff;
      --gray-50: #f8fafb;
      --gray-100: #f0f2f4;
      --gray-200: #e2e6ea;
      --gray-400: #94a3b0;
      --gray-600: #5a6878;
      --gray-900: #0f1f2e;
      --red: #E24B4A;
      --yellow: #F59E0B;
      --font: 'Plus Jakarta Sans', sans-serif;
    }

    body {
      font-family: var(--font);
      background: #f0faf6;
      color: var(--gray-900);
      min-height: 100vh;
      display: flex;
    }

    /* SIDEBAR */
    .sidebar {
      width: 260px;
      min-height: 100vh;
      background: var(--navy);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 100;
    }

    .sidebar-brand {
      padding: 1.5rem 1.25rem;
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .brand-icon {
      width: 38px;
      height: 38px;
      background: var(--teal);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .brand-icon svg {
      width: 20px;
      height: 20px;
    }

    .brand-name {
      font-size: 14px;
      font-weight: 700;
      color: white;
    }

    .brand-sub {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.4);
    }

    .sidebar-label {
      font-size: 10px;
      font-weight: 700;
      color: rgba(255, 255, 255, 0.3);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 1.25rem 1.25rem 0.5rem;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 1.25rem;
      font-size: 13.5px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.6);
      text-decoration: none;
      transition: all 0.15s;
      border-radius: 8px;
      margin: 1px 8px;
    }

    .nav-item:hover,
    .nav-item.active {
      background: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .nav-item.active {
      background: var(--teal);
      color: white;
    }

    .nav-item svg {
      width: 17px;
      height: 17px;
      flex-shrink: 0;
    }

    .sidebar-footer {
      margin-top: auto;
      padding: 1rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .user-pill {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.06);
    }

    .user-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: var(--teal);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      font-weight: 700;
      color: white;
      flex-shrink: 0;
    }

    .user-info {
      flex: 1;
      min-width: 0;
    }

    .user-name {
      font-size: 13px;
      font-weight: 600;
      color: white;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .user-role {
      font-size: 11px;
      color: rgba(255, 255, 255, 0.4);
    }

    .logout-btn {
      background: none;
      border: none;
      color: rgba(255, 255, 255, 0.4);
      cursor: pointer;
      padding: 4px;
      border-radius: 6px;
    }

    .logout-btn:hover {
      color: var(--red);
    }

    /* MAIN */
    .main {
      margin-left: 260px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .topbar {
      background: white;
      border-bottom: 1px solid var(--gray-200);
      padding: 0 2rem;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .topbar-title {
      font-size: 18px;
      font-weight: 700;
    }

    .topbar-time {
      font-size: 13px;
      color: var(--gray-400);
    }

    .content {
      padding: 2rem;
      flex: 1;
    }

    .page-header {
      margin-bottom: 1.75rem;
    }

    .page-title {
      font-size: 22px;
      font-weight: 800;
    }

    .page-sub {
      font-size: 13px;
      color: var(--gray-400);
      margin-top: 3px;
    }

    /* ABSENSI CARD */
    .absensi-card {
      background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dark) 100%);
      border-radius: 20px;
      padding: 1.75rem;
      margin-bottom: 1.5rem;
      color: white;
      animation: fadeUp 0.4s ease both;
    }

    .ac-top {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      margin-bottom: 1.25rem;
    }

    .ac-date {
      font-size: 13px;
      opacity: 0.8;
    }

    .ac-title {
      font-size: 20px;
      font-weight: 800;
      margin-top: 4px;
    }

    .ac-status {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 600;
    }

    .ac-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #4ade80;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.4;
      }
    }

    .ac-times {
      display: flex;
      gap: 1.5rem;
      margin-bottom: 1.25rem;
    }

    .ac-time-block {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }

    .act-label {
      font-size: 10px;
      opacity: 0.7;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .act-value {
      font-size: 22px;
      font-weight: 800;
      letter-spacing: -0.5px;
    }

    .ac-bar {
      height: 4px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 99px;
      margin-bottom: 1.25rem;
      overflow: hidden;
    }

    .ac-bar-fill {
      height: 100%;
      background: rgba(255, 255, 255, 0.7);
      border-radius: 99px;
      transition: width 0.5s;
    }

    .ac-actions {
      display: flex;
      gap: 10px;
    }

    .btn-checkin {
      padding: 11px 22px;
      background: white;
      color: var(--teal-dark);
      border: none;
      border-radius: 12px;
      font-family: var(--font);
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s;
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .btn-checkin:hover {
      background: var(--teal-light);
    }

    .btn-checkout {
      padding: 11px 22px;
      background: rgba(255, 255, 255, 0.15);
      color: white;
      border: 1.5px solid rgba(255, 255, 255, 0.3);
      border-radius: 12px;
      font-family: var(--font);
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s;
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .btn-checkout:hover {
      background: rgba(255, 255, 255, 0.25);
    }

    .btn-disabled {
      opacity: 0.5;
      cursor: not-allowed !important;
    }

    /* STATS */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .stat-card {
      background: white;
      border: 1px solid var(--gray-200);
      border-radius: 16px;
      padding: 1.25rem;
      animation: fadeUp 0.45s ease both;
    }

    .stat-value {
      font-size: 26px;
      font-weight: 800;
    }

    .stat-label {
      font-size: 12px;
      color: var(--gray-400);
      margin-top: 4px;
    }

    /* GRID */
    .grid2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }

    /* CARD */
    .card {
      background: white;
      border: 1px solid var(--gray-200);
      border-radius: 16px;
      padding: 1.5rem;
      animation: fadeUp 0.5s ease both;
    }

    .card-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1.25rem;
    }

    .card-title {
      font-size: 15px;
      font-weight: 700;
    }

    .card-link {
      font-size: 12px;
      color: var(--teal);
      font-weight: 600;
      text-decoration: none;
    }

    /* FORM */
    .field {
      display: flex;
      flex-direction: column;
      gap: 5px;
      margin-bottom: 12px;
    }

    .field label {
      font-size: 11px;
      font-weight: 700;
      color: var(--gray-600);
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }

    .field input,
    .field textarea {
      padding: 9px 12px;
      border: 1.5px solid var(--gray-200);
      border-radius: 9px;
      font-family: var(--font);
      font-size: 13px;
      color: var(--gray-900);
      outline: none;
      transition: border-color 0.15s;
    }

    .field input:focus,
    .field textarea:focus {
      border-color: var(--teal);
    }

    .field textarea {
      resize: vertical;
      min-height: 80px;
    }

    /* REPORT LIST */
    .report-list {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .report-item {
      padding: 12px;
      border-radius: 12px;
      border: 1px solid var(--gray-100);
      background: var(--gray-50);
    }

    .ri-date {
      font-size: 11px;
      color: var(--gray-400);
      margin-bottom: 4px;
    }

    .ri-judul {
      font-size: 13px;
      font-weight: 700;
      margin-bottom: 3px;
    }

    .ri-body {
      font-size: 12px;
      color: var(--gray-600);
      line-height: 1.5;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* BTN */
    .btn {
      padding: 10px 20px;
      border-radius: 10px;
      font-family: var(--font);
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      border: none;
      transition: all 0.15s;
    }

    .btn-teal {
      background: var(--teal);
      color: white;
    }

    .btn-teal:hover {
      background: var(--teal-dark);
    }

    /* ALERT */
    .alert {
      padding: 12px 16px;
      border-radius: 12px;
      font-size: 13px;
      font-weight: 500;
      margin-bottom: 1.5rem;
    }

    .alert-success {
      background: #D1FAE5;
      color: #065F46;
      border: 1px solid #A7F3D0;
    }

    .alert-error {
      background: #FEE2E2;
      color: #991B1B;
      border: 1px solid #FECACA;
    }

    /* INFO BANNER */
    .info-banner {
      background: var(--teal-light);
      border: 1px solid var(--teal-mid);
      border-radius: 12px;
      padding: 12px 16px;
      font-size: 13px;
      color: var(--teal-dark);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .info-banner svg {
      width: 16px;
      height: 16px;
      stroke: var(--teal-dark);
      flex-shrink: 0;
    }

    /* PAYMENT CARD */
    .payment-card {
      border-radius: 16px;
      border: 1.5px solid var(--gray-200);
      overflow: hidden;
      margin-bottom: 1.5rem;
      animation: fadeUp 0.42s ease both;
    }

    .payment-card-header {
      padding: 14px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: linear-gradient(135deg, #fffbeb, #fef3c7);
      border-bottom: 1px solid #fde68a;
    }

    .payment-card-title {
      font-size: 14px;
      font-weight: 800;
      color: #92400E;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .payment-card-body {
      padding: 18px 20px;
      background: white;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .fee-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .fee-lbl {
      font-size: 13px;
      color: var(--gray-600);
    }

    .fee-det {
      font-size: 12px;
      color: var(--gray-400);
      margin-top: 2px;
    }

    .fee-val {
      font-size: 22px;
      font-weight: 800;
      color: var(--gray-900);
    }

    .badge-paid-inline {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #D1FAE5;
      color: #065F46;
      border: 1px solid #A7F3D0;
      border-radius: 10px;
      padding: 9px 16px;
      font-size: 13px;
      font-weight: 700;
      width: 100%;
      justify-content: center;
    }

    .btn-pay-peserta {
      width: 100%;
      padding: 13px;
      background: linear-gradient(135deg, #F59E0B, #D97706);
      color: white;
      border: none;
      border-radius: 12px;
      font-family: var(--font);
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-pay-peserta:hover {
      opacity: 0.88;
      transform: translateY(-1px);
    }

    .divider-p {
      height: 1px;
      background: var(--gray-200);
    }

    .upload-box {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .upload-lbl {
      font-size: 11px;
      font-weight: 700;
      color: var(--gray-600);
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }

    .upload-input-p {
      width: 100%;
      padding: 10px 12px;
      border: 1.5px dashed var(--gray-200);
      border-radius: 10px;
      font-family: var(--font);
      font-size: 13px;
      color: var(--gray-900);
      background: var(--gray-50);
      cursor: pointer;
    }

    .btn-upload-p {
      width: 100%;
      padding: 11px;
      background: var(--teal);
      color: white;
      border: none;
      border-radius: 10px;
      font-family: var(--font);
      font-size: 13px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.15s;
      margin-top: 8px;
    }

    .btn-upload-p:hover {
      background: var(--teal-dark);
    }

    .bukti-ok {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 14px;
      background: var(--teal-light);
      border-radius: 10px;
      font-size: 12px;
      color: var(--teal-dark);
      font-weight: 600;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>

<body>
  <nav class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"
          stroke-linecap="round" stroke-linejoin="round">
          <path
            d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
        </svg></div>
      <div>
        <div class="brand-name">RSJ Tampan</div>
        <div class="brand-sub">Portal Magang</div>
      </div>
    </div>
    <span class="sidebar-label">Menu</span>
    <a href="{{ route('peserta.dashboard') }}" class="nav-item active">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round">
        <rect x="3" y="3" width="7" height="7" />
        <rect x="14" y="3" width="7" height="7" />
        <rect x="14" y="14" width="7" height="7" />
        <rect x="3" y="14" width="7" height="7" />
      </svg>
      Dashboard
    </a>
    <a href="{{ route('peserta.daily-report') }}" class="nav-item">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
        stroke-linejoin="round">
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
        <polyline points="14 2 14 8 20 8" />
        <line x1="16" y1="13" x2="8" y2="13" />
        <line x1="16" y1="17" x2="8" y2="17" />
      </svg>
      Semua Laporan
    </a>
    <div class="sidebar-footer">
      <div class="user-pill">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
        <div class="user-info">
          <div class="user-name">{{ $peserta->nama }}</div>
          <div class="user-role">Peserta Magang</div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button type="submit" class="logout-btn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
              <polyline points="16 17 21 12 16 7" />
              <line x1="21" y1="12" x2="9" y2="12" />
            </svg></button>
        </form>
      </div>
    </div>
  </nav>

  <div class="main">
    <div class="topbar">
      <div class="topbar-title">Dashboard Peserta</div>
      <div class="topbar-time" id="liveClock"></div>
    </div>
    <div class="content">

      @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
      @endif

      <div class="page-header">
        <div class="page-title">Halo, {{ $peserta->nama }} 👋</div>
        <div class="page-sub">{{ $peserta->divisi }} · {{ $peserta->asal }}</div>
      </div>

      <div class="info-banner">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10" />
          <line x1="12" y1="8" x2="12" y2="12" />
          <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        Periode Magang: <strong>{{ \Carbon\Carbon::parse($peserta->tanggal_mulai)->isoFormat('D MMMM Y') }}</strong> –
        <strong>{{ \Carbon\Carbon::parse($peserta->tanggal_selesai)->isoFormat('D MMMM Y') }}</strong>
        @if($peserta->pembimbing)
          · Pembimbing: <strong>{{ $peserta->pembimbing->nama }}</strong>
        @endif
      </div>

      <!-- ABSENSI CARD -->
      <div class="absensi-card">
        <div class="ac-top">
          <div>
            <div class="ac-date">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
            <div class="ac-title">Absensi Hari Ini</div>
          </div>
          @if($absensiHariIni)
            <div class="ac-status">
              <span class="ac-dot"></span>
              @if($absensiHariIni->waktu_keluar) Selesai @else Sedang Berlangsung @endif
            </div>
          @endif
        </div>

        <div class="ac-times">
          <div class="ac-time-block">
            <div class="act-label">Check In</div>
            <div class="act-value">
              {{ $absensiHariIni && $absensiHariIni->waktu_masuk ? substr($absensiHariIni->waktu_masuk, 0, 5) : '—:—' }}
            </div>
          </div>
          <div class="ac-time-block">
            <div class="act-label">Check Out</div>
            <div class="act-value">
              {{ $absensiHariIni && $absensiHariIni->waktu_keluar ? substr($absensiHariIni->waktu_keluar, 0, 5) : '—:—' }}
            </div>
          </div>
        </div>

        @php
          $progressWidth = 0;
          if ($absensiHariIni && $absensiHariIni->waktu_masuk && $absensiHariIni->waktu_keluar)
            $progressWidth = 100;
          elseif ($absensiHariIni && $absensiHariIni->waktu_masuk)
            $progressWidth = 50;
        @endphp
        <div class="ac-bar">
          <div class="ac-bar-fill" style="width:{{ $progressWidth }}%"></div>
        </div>

        <div class="ac-actions">
          @if(!$absensiHariIni)
            <form method="POST" action="{{ route('peserta.check-in') }}">
              @csrf
              <button type="submit" class="btn-checkin">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                  stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12" />
                </svg>
                Check In Sekarang
              </button>
            </form>
          @elseif(!$absensiHariIni->waktu_keluar)
            <button class="btn-checkin btn-disabled" disabled>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12" />
              </svg>
              Sudah Check In ({{ substr($absensiHariIni->waktu_masuk, 0, 5) }})
            </button>
            <form method="POST" action="{{ route('peserta.check-out') }}">
              @csrf
              <button type="submit" class="btn-checkout">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                  stroke-linecap="round" stroke-linejoin="round">
                  <line x1="18" y1="6" x2="6" y2="18" />
                  <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
                Check Out
              </button>
            </form>
          @else
            <button class="btn-checkin btn-disabled" disabled>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12" />
              </svg>
              Selesai ({{ substr($absensiHariIni->waktu_masuk, 0, 5) }} – {{ substr($absensiHariIni->waktu_keluar, 0, 5) }})
            </button>
          @endif
        </div>
      </div>

          @php
        $isPaid = $pembayaran && $pembayaran->status === 'paid';
        $hasBukti = $pembayaran && $pembayaran->bukti_pembayaran;
        $isExpiredOrCancelled = $pembayaran && in_array($pembayaran->status, ['cancelled', 'expired', 'failed']);
        // Hanya pakai snap_token yang ada jika status masih pending
        $snapToken = ($pembayaran && $pembayaran->status === 'pending') ? $pembayaran->snap_token : null;
        $pendId = $peserta->pendaftaran_id;
        $hariKerja = $peserta->pendaftaran?->hari_kerja ?? 0;
        $biaya = $peserta->pendaftaran?->biaya ?? 0;
      @endphp
      @if($pendId)
        <div class="payment-card">
          <div class="payment-card-header">
            <div class="payment-card-title">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="1" y="4" width="22" height="16" rx="2" ry="2" />
                <line x1="1" y1="10" x2="23" y2="10" />
              </svg>
              Status Pembayaran Magang
            </div>
            @if($isPaid)
              <span
                style="font-size:11px;font-weight:700;background:#D1FAE5;color:#065F46;padding:4px 10px;border-radius:99px;">✓
                Lunas</span>
            @elseif($isExpiredOrCancelled)
              <span
                style="font-size:11px;font-weight:700;background:#FEE2E2;color:#991B1B;padding:4px 10px;border-radius:99px;">✗
                Kadaluarsa</span>
            @else
              <span
                style="font-size:11px;font-weight:700;background:#FEF3C7;color:#92400E;padding:4px 10px;border-radius:99px;">⏳
                Belum Dibayar</span>
            @endif
          </div>
          <div class="payment-card-body">
            <div class="fee-row">
              <div>
                <div class="fee-lbl">Total Biaya Magang</div>
                <div class="fee-det">{{ $hariKerja }} hari kerja × Rp {{ number_format(10000, 0, ',', '.') }}/hari</div>
              </div>
              <div class="fee-val">Rp {{ number_format($biaya, 0, ',', '.') }}</div>
            </div>

            @if($isPaid)
              <div class="badge-paid-inline">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                  stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12" />
                </svg>
                Pembayaran Dikonfirmasi — {{ $pembayaran->paid_at?->format('d M Y H:i') }}
              </div>
            @else
              @if($biaya > 0)
                @if($isExpiredOrCancelled)
                  <div style="background:#FEF3C7;border:1px solid #FDE68A;border-radius:10px;padding:10px 14px;font-size:12px;color:#92400E;margin-bottom:4px;">
                    ⚠ Transaksi sebelumnya sudah kadaluarsa. Klik tombol di bawah untuk membuat transaksi baru.
                  </div>
                @endif
                <button class="btn-pay-peserta" id="pay-btn-peserta"
                  onclick="bayarDashboard({{ $pendId }})">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2" />
                    <line x1="1" y1="10" x2="23" y2="10" />
                  </svg>
                  @if($isExpiredOrCancelled) Bayar Ulang via Midtrans @else Bayar via Midtrans @endif
                </button>
              @endif

              <div class="divider-p"></div>

              <div class="upload-box">
                <div class="upload-lbl">Atau Upload Bukti Transfer Manual</div>
                @if($hasBukti)
                  <div class="bukti-ok">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Bukti diunggah — menunggu verifikasi admin
                    <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank"
                      style="color:var(--teal-dark);font-weight:700;">Lihat</a>
                  </div>
                @endif
                <form method="POST" action="{{ route('peserta.pembayaran.bukti', $pendId) }}" enctype="multipart/form-data">
                  @csrf
                  <input type="file" name="bukti_pembayaran" accept="image/*,.pdf" class="upload-input-p" required>
                  <button type="submit" class="btn-upload-p">⬆ Upload / Perbarui Bukti Pembayaran</button>
                </form>
              </div>
            @endif
          </div>
        </div>
      @endif

      <!-- STATS -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-value" style="color:var(--teal);">{{ $stats['total_hadir'] }}</div>
          <div class="stat-label">Total Hari Hadir</div>
        </div>
        <div class="stat-card">
          <div class="stat-value" style="color:var(--yellow);">{{ $stats['total_izin'] }}</div>
          <div class="stat-label">Total Izin</div>
        </div>
        <div class="stat-card">
          <div class="stat-value" style="color:#7C3AED;">{{ $stats['total_laporan'] }}</div>
          <div class="stat-label">Total Laporan Ditulis</div>
        </div>
      </div>

      <!-- GRID: FORM REPORT + RIWAYAT -->
      <div class="grid2">

        <!-- FORM DAILY REPORT -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">Buat Daily Report</div>
          </div>
          <form method="POST" action="{{ route('peserta.daily-report.store') }}">
            @csrf
            <div class="field">
              <label>Tanggal Laporan</label>
              <input type="date" name="tanggal" value="{{ now()->toDateString() }}" required>
            </div>
            <div class="field">
              <label>Judul Kegiatan</label>
              <input type="text" name="judul" placeholder="Ringkasan kegiatan hari ini..." required>
            </div>
            <div class="field">
              <label>Deskripsi Kegiatan</label>
              <textarea name="deskripsi_kegiatan" rows="4"
                placeholder="Ceritakan detail kegiatan yang dilakukan hari ini..." required></textarea>
            </div>
            <button type="submit" class="btn btn-teal" style="width:100%;">Simpan Laporan</button>
          </form>
        </div>

        <!-- RIWAYAT LAPORAN -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">Laporan Terbaru</div>
            <a href="{{ route('peserta.daily-report') }}" class="card-link">Lihat Semua →</a>
          </div>
          <div class="report-list">
            @forelse($laporanTerbaru as $l)
              <div class="report-item">
                <div class="ri-date">{{ \Carbon\Carbon::parse($l->tanggal)->isoFormat('D MMMM Y') }}</div>
                <div class="ri-judul">{{ $l->judul }}</div>
                <div class="ri-body">{{ $l->deskripsi_kegiatan }}</div>
              </div>
            @empty
              <p style="text-align:center;font-size:13px;color:var(--gray-400);padding:1rem;">Belum ada laporan. Mulai
                tulis laporan pertamamu!</p>
            @endforelse
          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('midtrans.client_key') }}"></script>
  <script>
    // â”€â”€ Live Clock
    function updateClock() {
      const now = new Date();
      const h = String(now.getHours()).padStart(2, '0');
      const m = String(now.getMinutes()).padStart(2, '0');
      const s = String(now.getSeconds()).padStart(2, '0');
      document.getElementById('liveClock').textContent = h + ':' + m + ':' + s;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ── Konstanta ──────────────────────────────────────────────────────────────
    const PENDAFTARAN_ID = {{ $pendId ?? 'null' }};
    const CSRF_TOKEN     = '{{ csrf_token() }}';

    // ── Polling State (untuk VA/Transfer pending) ──────────────────────────────
    let pollingTimer  = null;
    let pollingCount  = 0;
    const POLL_MAX    = 20;

    // ── Request Snap Token (selalu baru dari server) ───────────────────────────
    function requestSnapToken(pendaftaranId) {
      return fetch('/pendaftaran/' + pendaftaranId + '/checkout', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
      }).then(r => r.json());
    }

    // ── Verifikasi langsung ke Midtrans API via server ─────────────────────────
    // Dipanggil setelah onSuccess — server memanggil Midtrans, update DB, return status.
    // Tidak perlu webhook / ngrok. Bekerja 100% di lokal.
    function verifyDanUpdate(pendaftaranId, callback) {
      showPaymentAlert('info', '⏳ Memverifikasi pembayaran...');

      fetch('/pembayaran/' + pendaftaranId + '/verify', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': CSRF_TOKEN
        }
      })
      .then(r => r.json())
      .then(data => {
        if (data.is_paid || data.status === 'paid') {
          showPaymentAlert('success', '✓ Pembayaran berhasil! Halaman akan diperbarui...');
          setTimeout(() => location.reload(), 1500);
        } else if (data.status === 'cancelled') {
          showPaymentAlert('error', '✗ Pembayaran dibatalkan.');
          if (callback) callback('cancelled');
        } else {
          // Pending (VA belum ditransfer) — lanjut polling
          if (callback) callback('pending');
        }
      })
      .catch(() => {
        showPaymentAlert('error', '✗ Gagal terhubung ke server.');
        if (callback) callback('error');
      });
    }

    // ── Polling untuk VA / Bank Transfer pending ───────────────────────────────
    function startPolling(pendaftaranId) {
      pollingCount = 0;
      clearInterval(pollingTimer);
      showPaymentAlert('info', '⏳ Menunggu konfirmasi pembayaran...');

      pollingTimer = setInterval(function () {
        pollingCount++;
        fetch('/pembayaran/' + pendaftaranId + '/status', {
          headers: { 'Accept': 'application/json' }
        })
        .then(r => r.json())
        .then(data => {
          if (data.is_paid || data.status === 'paid') {
            clearInterval(pollingTimer);
            showPaymentAlert('success', '✓ Pembayaran dikonfirmasi! Memperbarui halaman...');
            setTimeout(() => location.reload(), 1500);
          } else if (data.status === 'cancelled' || data.status === 'failed') {
            clearInterval(pollingTimer);
            showPaymentAlert('error', '✗ Pembayaran gagal atau dibatalkan.');
            resetBtn(document.getElementById('pay-btn-peserta'));
          } else if (pollingCount >= POLL_MAX) {
            clearInterval(pollingTimer);
            showPaymentAlert('info', '⏳ Pembayaran belum terkonfirmasi. Silakan refresh halaman dalam beberapa saat.');
            resetBtn(document.getElementById('pay-btn-peserta'));
          }
        })
        .catch(() => { /* abaikan */ });
      }, 3000);
    }

    // ── Open Midtrans Snap ─────────────────────────────────────────────────────
    function bayarDashboard(pendaftaranId) {
      const btn = document.getElementById('pay-btn-peserta');

      if (btn) {
        btn.disabled  = true;
        btn.innerHTML = '<span style="opacity:.7">⏳ Memproses...</span>';
      }

      requestSnapToken(pendaftaranId)
        .then(data => {
          if (!data.snap_token) {
            showPaymentAlert('error', 'âœ— ' + (data.error || 'Gagal membuat transaksi.'));
            resetBtn(btn);
            return;
          }

          snap.pay(data.snap_token, {
            onSuccess: function (result) {
              // Kartu kredit / e-wallet: langsung verifikasi ke Midtrans API via server
              console.log('Snap onSuccess:', result);
              verifyDanUpdate(pendaftaranId, function(status) {
                if (status === 'pending') startPolling(pendaftaranId);
                else resetBtn(btn);
              });
            },
            onPending: function (result) {
              // VA / bank transfer: user belum bayar, mulai polling
              console.log('Snap onPending:', result);
              showPaymentAlert('info', '⏳ Selesaikan pembayaran VA/Transfer. Sistem akan otomatis update...');
              startPolling(pendaftaranId);
            },
            onError: function (result) {
              console.error('Snap onError:', result);
              showPaymentAlert('error', '✗ Terjadi kesalahan pada pembayaran. Silakan coba lagi.');
              resetBtn(btn);
            },
            onClose: function () {
              if (pollingCount === 0) resetBtn(btn);
            }
          });
        })
        .catch(() => {
          showPaymentAlert('error', '✗ Koneksi gagal. Periksa koneksi internet Anda.');          resetBtn(btn);
        });
    }

    function resetBtn(btn) {
      if (!btn) return;
      btn.disabled  = false;
      btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> Bayar via Midtrans';
    }

    // Tampilkan Alert Pembayaran â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
    function showPaymentAlert(type, message) {
      const old = document.getElementById('payment-alert-dynamic');
      if (old) old.remove();

      const alertEl       = document.createElement('div');
      alertEl.id          = 'payment-alert-dynamic';
      alertEl.className   = 'alert ' + (type === 'success' ? 'alert-success' : type === 'error' ? 'alert-error' : '');

      if (type === 'info') {
        alertEl.style.cssText = 'background:#EFF6FF;color:#1E40AF;border:1px solid #BFDBFE;padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:1.5rem;';
      }
      alertEl.textContent = message;

      const payCard = document.querySelector('.payment-card');
      if (payCard) payCard.parentNode.insertBefore(alertEl, payCard);
      else document.querySelector('.content').prepend(alertEl);

      if (type !== 'info') {
        setTimeout(() => { if (alertEl.parentNode) alertEl.remove(); }, 6000);
      }
    }
  </script>

</body>

</html>
