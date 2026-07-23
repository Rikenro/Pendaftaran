<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cek status pendaftaran magang RSJ Tampan secara real-time">
    <title>Cek Status Pendaftaran — RSJ Tampan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    :root{
      --teal:#1D9E75;--teal-dark:#0F6E56;--teal-light:#E1F5EE;--teal-mid:#9FE1CB;
      --blue:#0ea5e9;--blue-dark:#0369a1;
      --navy:#0f1f2e;--white:#fff;
      --gray-50:#f8fafb;--gray-100:#f0f2f4;--gray-200:#e2e6ea;
      --gray-400:#94a3b0;--gray-600:#5a6878;--gray-900:#0f1f2e;
      --red:#E24B4A;--yellow:#F59E0B;--green:#10B981;
      --font:'Plus Jakarta Sans',sans-serif;
    }
    body{font-family:var(--font);background:linear-gradient(135deg,#f0f9ff 0%,#ecfdf5 50%,#e0f2fe 100%);color:var(--gray-900);min-height:100vh;}

    /* NAV */
    nav{position:fixed;top:0;left:0;right:0;z-index:50;background:rgba(255,255,255,0.95);backdrop-filter:blur(12px);border-bottom:1px solid var(--gray-100);}
    .nav-inner{max-width:1100px;margin:0 auto;padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;}
    .nav-brand{display:flex;align-items:center;gap:10px;font-size:15px;font-weight:700;color:var(--gray-900);text-decoration:none;}
    .nav-brand-icon{width:36px;height:36px;background:linear-gradient(135deg,var(--teal),var(--blue));border-radius:10px;display:flex;align-items:center;justify-content:center;}
    .nav-links{display:flex;gap:4px;}
    .nav-link{padding:7px 15px;border-radius:9px;font-size:13.5px;font-weight:500;color:var(--gray-600);text-decoration:none;transition:all 0.15s;}
    .nav-link:hover{background:var(--teal-light);color:var(--teal-dark);}
    .nav-link.active{background:var(--teal-light);color:var(--teal-dark);font-weight:600;}

    /* MAIN */
    main{padding-top:96px;padding-bottom:4rem;min-height:100vh;display:flex;align-items:flex-start;justify-content:center;padding-left:1rem;padding-right:1rem;}
    .wrapper{width:100%;max-width:540px;}

    /* GLASS CARD */
    .card{background:rgba(255,255,255,0.97);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.6);border-radius:28px;box-shadow:0 20px 60px rgba(29,158,117,0.12),0 4px 20px rgba(0,0,0,0.06);overflow:hidden;}

    /* CARD HEADER */
    .card-header{background:linear-gradient(135deg,#00A896 0%,#008B7A 100%);padding:2.5rem 2rem;text-align:center;position:relative;overflow:hidden;}
    .card-header::before{content:'';position:absolute;top:-40px;right:-40px;width:120px;height:120px;background:rgba(255,255,255,0.15);border-radius:50%;}
    .card-header::after{content:'';position:absolute;bottom:-30px;left:-30px;width:80px;height:80px;background:rgba(255,255,255,0.1);border-radius:50%;}
    .card-header-icon{width:72px;height:72px;background:rgba(255,255,255,0.2);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;position:relative;z-index:1;animation:float 3s ease-in-out infinite;}
    .card-header-icon svg{width:36px;height:36px;}
    .card-header h1{font-size:23px;font-weight:800;color:white;margin-bottom:6px;position:relative;z-index:1;}
    .card-header p{font-size:13px;color:rgba(255,255,255,0.8);position:relative;z-index:1;}

    /* CARD BODY */
    .card-body{padding:2rem;}

    /* FORM */
    .form-group{display:flex;flex-direction:column;gap:6px;margin-bottom:1rem;}
    .form-label{font-size:12px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.05em;}
    .input-wrap{position:relative;}
    .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray-400);}
    .input-icon svg{width:18px;height:18px;}
    .form-input{width:100%;padding:13px 14px 13px 44px;border:1.5px solid var(--gray-200);border-radius:12px;font-family:var(--font);font-size:14px;color:var(--gray-900);background:var(--gray-50);outline:none;transition:all 0.15s;}
    .form-input:focus{border-color:var(--teal);background:white;box-shadow:0 0 0 4px rgba(29,158,117,0.12);}
    .btn-submit{width:100%;padding:14px;background:linear-gradient(135deg,#00A896 0%,#008B7A 100%);color:white;border:none;border-radius:13px;font-family:var(--font);font-size:14px;font-weight:700;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 15px rgba(0,168,150,0.35);position:relative;overflow:hidden;}
    .btn-submit::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(255,255,255,0.2) 0%,transparent 50%);pointer-events:none;}
    .btn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,168,150,0.45);}
    .btn-submit:active{transform:translateY(0);box-shadow:0 4px 15px rgba(0,168,150,0.35);}

    /* ALERT */
    .alert{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:1.25rem;display:flex;gap:10px;align-items:flex-start;}
    .alert-error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}
    .alert-success-bg{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}

    /* DIVIDER */
    .divider{display:flex;align-items:center;gap:12px;margin:1.5rem 0;color:var(--gray-400);font-size:13px;}
    .divider::before,.divider::after{content:'';flex:1;height:1px;background:var(--gray-200);}

    /* RESULTS */
    .results-area{margin-top:1.5rem;}
    .result-card{border-radius:16px;border:1.5px solid var(--gray-200);overflow:hidden;margin-bottom:1rem;transition:all 0.2s;}
    .result-card:hover{border-color:var(--teal-mid);box-shadow:0 4px 16px rgba(29,158,117,0.1);}
    .result-header{padding:14px 18px;display:flex;align-items:center;justify-content:space-between;background:var(--gray-50);}
    .result-nama{font-weight:700;font-size:14px;}
    .result-nim{font-size:12px;color:var(--gray-400);margin-top:2px;}
    .result-body{padding:14px 18px;display:flex;flex-direction:column;gap:10px;}
    .result-row{display:flex;gap:8px;align-items:flex-start;}
    .result-key{font-size:12px;color:var(--gray-400);min-width:120px;flex-shrink:0;}
    .result-val{font-size:13px;font-weight:500;color:var(--gray-900);}

    /* STATUS BADGE */
    .status-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:99px;font-size:12px;font-weight:700;}
    .status-pending{background:#FEF3C7;color:#92400E;}
    .status-accepted{background:#D1FAE5;color:#065F46;}
    .status-rejected{background:#FEE2E2;color:#991B1B;}
    .status-selesai{background:linear-gradient(135deg,#DBEAFE,#EDE9FE);color:#1E40AF;border:1px solid #BFDBFE;}

    /* ACCEPTED CARD */
    .accepted-banner{background:linear-gradient(135deg,#D1FAE5,#A7F3D0);border:1.5px solid #6EE7B7;border-radius:14px;padding:18px 20px;margin-top:12px;}
    .accepted-banner-title{font-size:15px;font-weight:800;color:#065F46;margin-bottom:4px;display:flex;align-items:center;gap:8px;}
    .accepted-banner-sub{font-size:13px;color:#047857;margin-bottom:14px;}
    .contact-card{background:white;border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:14px;box-shadow:0 2px 8px rgba(0,0,0,0.06);}
    .contact-avatar{width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--teal),var(--blue));display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:800;color:white;flex-shrink:0;}
    .contact-info-name{font-size:14px;font-weight:700;}
    .contact-info-unit{font-size:12px;color:var(--gray-400);margin-top:2px;}
    .contact-phone{display:inline-flex;align-items:center;gap:5px;margin-top:6px;font-size:12px;font-weight:600;color:var(--teal-dark);background:var(--teal-light);padding:4px 10px;border-radius:99px;text-decoration:none;}
    .contact-phone:hover{background:var(--teal-mid);}
    .no-pembimbing{font-size:13px;color:var(--gray-400);font-style:italic;}

    /* LINKS */
    .links{display:flex;flex-direction:column;gap:8px;margin-top:1.5rem;}
    .link-btn{display:flex;align-items:center;justify-content:center;gap:8px;padding:12px;border-radius:13px;text-decoration:none;font-size:13.5px;font-weight:600;border:1.5px solid var(--gray-200);color:var(--gray-700);background:var(--gray-50);transition:all 0.15s;}
    .link-btn:hover{background:var(--teal-light);border-color:var(--teal-mid);color:var(--teal-dark);}
    .link-btn svg{width:17px;height:17px;flex-shrink:0;}

    /* PAYMENT SECTION */
    .payment-section{margin:0 18px 18px;}
    .payment-box{border-radius:14px;overflow:hidden;border:1.5px solid var(--gray-200);}
    .payment-box-header{padding:14px 18px;display:flex;align-items:center;justify-content:space-between;background:linear-gradient(135deg,#fffbeb,#fef3c7);border-bottom:1px solid #fde68a;}
    .payment-box-title{font-size:14px;font-weight:800;color:#92400E;display:flex;align-items:center;gap:8px;}
    .payment-box-body{padding:16px 18px;background:white;display:flex;flex-direction:column;gap:12px;}
    .fee-row{display:flex;align-items:center;justify-content:space-between;}
    .fee-label{font-size:13px;color:var(--gray-600);}
    .fee-value{font-size:20px;font-weight:800;color:var(--gray-900);}
    .fee-detail{font-size:12px;color:var(--gray-400);}
    .badge-paid-box{display:inline-flex;align-items:center;gap:6px;background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;border-radius:10px;padding:8px 14px;font-size:13px;font-weight:700;}
    .btn-pay{width:100%;padding:13px;background:linear-gradient(135deg,#F59E0B,#D97706);color:white;border:none;border-radius:12px;font-family:var(--font);font-size:14px;font-weight:700;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 4px 15px rgba(245,158,11,0.3);}
    .btn-pay:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(245,158,11,0.4);}
    .divider-thin{height:1px;background:var(--gray-200);margin:4px 0;}
    .upload-section{display:flex;flex-direction:column;gap:8px;}
    .upload-label{font-size:12px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.05em;}
    .upload-input{width:100%;padding:10px 12px;border:1.5px dashed var(--gray-200);border-radius:10px;font-family:var(--font);font-size:13px;color:var(--gray-900);background:var(--gray-50);cursor:pointer;}
    .upload-input:focus{outline:none;border-color:var(--teal);}
    .btn-upload{width:100%;padding:11px;background:var(--teal);color:white;border:none;border-radius:10px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;transition:all 0.15s;}
    .btn-upload:hover{background:var(--teal-dark);}
    .bukti-existing{display:flex;align-items:center;gap:8px;padding:10px 14px;background:var(--teal-light);border-radius:10px;font-size:12px;color:var(--teal-dark);font-weight:600;}

    /* REJECTION BANNER */
    .bukti-rejected-banner{background:linear-gradient(135deg,#FEF2F2,#FEE2E2);border:1.5px solid #FECACA;border-radius:12px;padding:14px 16px;margin-bottom:10px;}
    .bukti-rejected-title{font-size:13px;font-weight:800;color:#991B1B;display:flex;align-items:center;gap:6px;margin-bottom:6px;}
    .bukti-rejected-note{font-size:12.5px;color:#7F1D1D;background:rgba(255,255,255,0.6);border-radius:8px;padding:8px 12px;border-left:3px solid #F87171;font-style:italic;}
    .bukti-rejected-sub{font-size:12px;color:#991B1B;margin-top:8px;font-weight:500;}

    /* TOAST NOTIFICATION */
    .toast-container{position:fixed;top:80px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;}
    .toast{background:white;border-radius:14px;padding:14px 18px;box-shadow:0 8px 30px rgba(0,0,0,0.15);display:flex;align-items:flex-start;gap:12px;min-width:280px;max-width:360px;pointer-events:all;transform:translateX(120%);transition:transform 0.35s cubic-bezier(0.34,1.56,0.64,1);border-left:4px solid transparent;}
    .toast.show{transform:translateX(0);}
    .toast-success{border-left-color:#10B981;}
    .toast-error{border-left-color:#EF4444;}
    .toast-info{border-left-color:#3B82F6;}
    .toast-icon{width:22px;height:22px;flex-shrink:0;margin-top:1px;}
    .toast-success .toast-icon{color:#10B981;}
    .toast-error .toast-icon{color:#EF4444;}
    .toast-info .toast-icon{color:#3B82F6;}
    .toast-body{flex:1;}
    .toast-title{font-size:13.5px;font-weight:700;color:var(--gray-900);margin-bottom:2px;}
    .toast-msg{font-size:12.5px;color:var(--gray-600);line-height:1.4;}
    .toast-close{font-size:16px;color:var(--gray-400);cursor:pointer;background:none;border:none;padding:0;line-height:1;flex-shrink:0;}
    .toast-close:hover{color:var(--gray-900);}
    .upload-btn-spinner{display:inline-block;width:12px;height:12px;border:2px solid rgba(255,255,255,0.4);border-top-color:white;border-radius:50%;animation:spin 0.6s linear infinite;}
    @keyframes spin{to{transform:rotate(360deg);}}

    @keyframes float{0%,100%{transform:translateY(0);}50%{transform:translateY(-8px);}}

    /* ── NAV HAMBURGER ── */
    .nav-hamburger{display:none;background:none;border:1.5px solid var(--gray-200);border-radius:9px;width:36px;height:36px;align-items:center;justify-content:center;cursor:pointer;color:var(--gray-600);flex-shrink:0;}
    .nav-mobile-menu{display:none;position:absolute;top:64px;left:0;right:0;background:rgba(255,255,255,0.98);backdrop-filter:blur(12px);border-bottom:1px solid var(--gray-100);padding:0.75rem 1rem;flex-direction:column;gap:4px;z-index:49;}
    .nav-mobile-menu.open{display:flex;}
    .nav-mobile-menu .nav-link{padding:11px 14px;font-size:14px;border-radius:10px;}

    /* ── RESPONSIVE ── */
    @media(max-width:600px){
      .nav-links{display:none;}
      .nav-hamburger{display:flex;}

      main{padding-top:80px;padding-left:0.75rem;padding-right:0.75rem;}

      .card{border-radius:20px;}
      .card-header{padding:1.75rem 1.25rem;}
      .card-header h1{font-size:19px;}
      .card-header-icon{width:58px;height:58px;}
      .card-body{padding:1.25rem;}

      .result-header{flex-direction:column;align-items:flex-start;gap:8px;}
      .result-row{flex-direction:column;gap:2px;}
      .result-key{min-width:unset;font-size:11px;}
      .result-val{font-size:13px;}

      .payment-box-header{flex-wrap:wrap;gap:6px;}
      .fee-row{flex-direction:column;align-items:flex-start;gap:4px;}
      .fee-value{font-size:18px;}

      .toast-container{left:10px;right:10px;}
      .toast{min-width:unset;max-width:100%;}

      .contact-card{flex-direction:column;align-items:flex-start;gap:10px;}
    }
    </style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="nav-brand">
      <div class="nav-brand-icon">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      </div>
      RSJ Tampan
    </a>
    <div class="nav-links">
      <a href="{{ route('daftar') }}" class="nav-link">Daftar Magang</a>
      <a href="{{ route('tracking') }}" class="nav-link active">Cek Status</a>
    </div>
    <button class="nav-hamburger" id="navHamburger" aria-label="Menu">
      <svg id="hamOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      <svg id="hamClose" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>
</nav>
<div class="nav-mobile-menu" id="navMobileMenu">
  <a href="{{ route('daftar') }}" class="nav-link">Daftar Magang</a>
  <a href="{{ route('tracking') }}" class="nav-link active">Cek Status</a>
</div>

<main>
  <div class="wrapper">

    <!-- CARD -->
    <div class="card">
      <!-- HEADER -->
      <div class="card-header">
        <div class="card-header-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </div>
        <h1>Cek Status Pendaftaran</h1>
        <p>Masukkan email untuk melihat status pendaftaran magang Anda</p>
      </div>

      <!-- BODY -->
      <div class="card-body">

        {{-- Alert error --}}
        @if(session('error'))
        <div class="alert alert-error">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          {{ session('error') }}
        </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('tracking.cek') }}" id="trackingForm">
          @csrf
          <div class="form-group">
            <label class="form-label" for="track-email">Alamat Email</label>
            <div class="input-wrap">
              <div class="input-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </div>
              <input
                type="email"
                id="track-email"
                name="email"
                class="form-input"
                placeholder="email@contoh.com"
                value="{{ old('email') }}"
                required
              >
            </div>
          </div>
          <button type="submit" class="btn-submit">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Lihat Status Pendaftaran
          </button>
        </form>

        {{-- RESULTS --}}
        @if(session('results'))
        <div class="results-area">
          <div class="divider">Status Pendaftaran Terbaru</div>
          @foreach(session('results') as $p)
          <div class="result-card">
            <div class="result-header">
              <div>
                <div class="result-nama">{{ $p['nama'] }}</div>
                <div class="result-nim">NIM: {{ $p['nim'] }}</div>
              </div>
              @if($p['status'] === 'accepted')
                <span class="status-badge status-accepted">✅ Diterima</span>
              @elseif($p['status'] === 'rejected')
                <span class="status-badge status-rejected">❌ Ditolak</span>
              @elseif($p['status'] === 'selesai')
                <span class="status-badge status-selesai">🎓 Selesai</span>
              @else
                <span class="status-badge status-pending">⏳ Menunggu Review</span>
              @endif
            </div>

            <div class="result-body">
              <div class="result-row">
                <span class="result-key">Divisi</span>
                <span class="result-val">{{ $p['divisi'] }}</span>
              </div>
              <div class="result-row">
                <span class="result-key">Institusi</span>
                <span class="result-val">{{ $p['asal'] }}</span>
              </div>
              <div class="result-row">
                <span class="result-key">Periode</span>
                <span class="result-val">{{ \Carbon\Carbon::parse($p['tanggal_mulai'])->isoFormat('D MMM Y') }} — {{ \Carbon\Carbon::parse($p['tanggal_selesai'])->isoFormat('D MMM Y') }}</span>
              </div>
              <div class="result-row">
                <span class="result-key">Didaftarkan</span>
                <span class="result-val">{{ \Carbon\Carbon::parse($p['created_at'])->isoFormat('D MMM Y') }}</span>
              </div>
            </div>

            {{-- ACCEPTED: tampilkan kontak pembimbing + PEMBAYARAN --}}
            @if($p['status'] === 'accepted')
            <div style="padding:0 18px 18px;">
              <div class="accepted-banner">
                <div class="accepted-banner-title">
                  🎉 Selamat! Pendaftaran Anda Diterima
                </div>
                <div class="accepted-banner-sub">
                  Silahkan hubungi pembimbing Anda untuk informasi lebih lanjut mengenai pelaksanaan magang.
                </div>
                @php $pembimbing = $p['pembimbing']; @endphp
                @if($pembimbing)
                <div class="accepted-banner-sub">
                  Informasi akun silahkan cek email anda
                </div>
                <div class="contact-card">
                  <div class="contact-avatar">{{ strtoupper(substr($pembimbing['nama'], 0, 1)) }}</div>
                  <div>
                    <div class="contact-info-name">{{ $pembimbing['nama'] }}</div>
                    <div class="contact-info-unit">{{ $pembimbing['unit_kerja'] }}</div>
                    @if($pembimbing['no_telepon'])
                      <a href="tel:{{ $pembimbing['no_telepon'] }}" class="contact-phone">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.44A2 2 0 0 1 3.58 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.55a16 16 0 0 0 6.29 6.29l1.62-1.62a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        {{ $pembimbing['no_telepon'] }}
                      </a>
                    @else
                      <span class="contact-phone" style="color:var(--gray-400);background:var(--gray-100);">Nomor belum tersedia</span>
                    @endif
                  </div>
                </div>
                @else
                <div class="no-pembimbing">
                  Pembimbing belum ditentukan. Silahkan menghubungi Unit Diklat RSJ Tampan.
                </div>
                @endif
              </div>
            </div>

            {{-- PAYMENT SECTION --}}
            @php
              $pay = $p['pembayaran'] ?? null;
              $isPaid = $pay && $pay['status'] === 'paid';
              $hasBukti = $pay && !empty($pay['bukti_pembayaran']);
            @endphp
            <div class="payment-section">
              <div class="payment-box">
                <div class="payment-box-header">
                  <div class="payment-box-title">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                    Pembayaran Magang
                  </div>
                  @if($isPaid)
                    <span class="badge-paid-box">✓ Lunas</span>
                  @else
                    <span style="font-size:11px;font-weight:700;background:#FEF3C7;color:#92400E;padding:4px 10px;border-radius:99px;">⏳ Belum Dibayar</span>
                  @endif
                </div>
                <div class="payment-box-body">

                  {{-- Rincian biaya --}}
                  <div class="fee-row">
                    <div>
                      <div class="fee-label">Total Biaya Magang</div>
                      <div class="fee-detail">
                        @php
                          $hk = $p['hari_kerja'] ?? 0;
                          $by = $p['biaya'] ?? 0;
                          $tarifHari = ($hk > 0) ? intval($by / $hk) : 0;
                        @endphp
                        {{ $hk }} hari kerja × Rp {{ number_format($tarifHari, 0, ',', '.') }}/hari
                        @if(!empty($p['tingkat_pendidikan']))
                          <span style="font-size:11px;color:var(--gray-400);"></span>
                        @endif
                      </div>
                    </div>
                    <div class="fee-value">Rp {{ number_format($p['biaya'] ?? 0, 0, ',', '.') }}</div>
                  </div>

                  @if($isPaid)
                    <div class="badge-paid-box" style="justify-content:center;">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                      Pembayaran dikonfirmasi pada {{ $pay['paid_at'] ?? '' }}
                      @if($pay['payment_type']) — {{ ucfirst(str_replace('_', ' ', $pay['payment_type'])) }} @endif
                    </div>
                  @else
                    {{-- Tombol Bayar via Midtrans --}}
                    @if($p['biaya'] && $p['biaya'] > 0)
                    <button class="btn-pay" id="pay-btn-{{ $p['id'] }}"
                            onclick="bayarSekarang({{ $p['id'] }})">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                      Bayar Sekarang via Midtrans
                    </button>
                    @endif

                    <div class="divider-thin"></div>

                    {{-- Upload bukti pembayaran manual --}}
                    <div class="upload-section">
                      <div class="upload-label">Atau Upload Bukti Transfer</div>

                      {{-- Notifikasi penolakan bukti --}}
                      @if($pay && $pay['status'] === 'rejected')
                        <div class="bukti-rejected-banner" id="rejection-banner-{{ $p['id'] }}">
                          <div class="bukti-rejected-title">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            Bukti Pembayaran Ditolak
                          </div>
                          @if(!empty($pay['rejection_note']))
                            <div class="bukti-rejected-note">"{{ $pay['rejection_note'] }}"</div>
                          @endif
                          <div class="bukti-rejected-sub">⬆ Silakan upload ulang bukti pembayaran yang benar di bawah ini.</div>
                        </div>
                      @elseif($hasBukti)
                        <div class="bukti-existing" id="bukti-existing-{{ $p['id'] }}">
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                          Bukti sudah diunggah — menunggu konfirmasi admin
                          <a href="{{ asset('storage/' . $pay['bukti_pembayaran']) }}" target="_blank" style="color:var(--teal-dark);font-weight:700;">Lihat</a>
                        </div>
                      @endif

                      {{-- Form upload AJAX --}}
                      <form id="bukti-form-{{ $p['id'] }}"
                            enctype="multipart/form-data"
                            onsubmit="uploadBukti(event, {{ $p['id'] }})">
                        @csrf
                        <input type="file" name="bukti_pembayaran" accept="image/*,.pdf" class="upload-input"
                               id="bukti-file-{{ $p['id'] }}" required>
                        <button type="submit" class="btn-upload" id="upload-btn-{{ $p['id'] }}" style="margin-top:8px;">
                          ⬆ Upload Bukti Pembayaran
                        </button>
                      </form>
                    </div>
                  @endif

                </div>
              </div>
            </div>
            @endif

            {{-- REJECTED --}}
            @if($p['status'] === 'rejected')
            <div style="padding:0 18px 18px;">
              <div style="background:linear-gradient(135deg,#FEF2F2,#FEE2E2);border-radius:14px;padding:16px 18px;border:1.5px solid #FECACA;">
                <div style="font-size:14px;font-weight:800;color:#991B1B;margin-bottom:6px;display:flex;align-items:center;gap:8px;">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                  Pendaftaran Tidak Dapat Diterima
                </div>
                @if(!empty($p['alasan_penolakan']))
                  <div style="background:rgba(255,255,255,0.7);border-radius:10px;padding:10px 14px;border-left:3px solid #F87171;margin-bottom:10px;">
                    <div style="font-size:11px;font-weight:700;color:#7F1D1D;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Alasan Penolakan:</div>
                    <div style="font-size:13px;color:#7F1D1D;font-style:italic;line-height:1.5;">"{{ $p['alasan_penolakan'] }}"</div>
                  </div>
                @endif
                <div style="font-size:12px;color:#991B1B;">Anda dapat mendaftar kembali di periode berikutnya atau menghubungi Unit Diklat untuk informasi lebih lanjut.</div>
              </div>
            </div>
            @endif

            {{-- SELESAI --}}
            @if($p['status'] === 'selesai')
            <div style="padding:0 18px 18px;">
              <div style="background:linear-gradient(135deg,#EFF6FF,#EDE9FE);border-radius:14px;padding:18px 20px;border:1.5px solid #BFDBFE;">
                <div style="font-size:15px;font-weight:800;color:#1E40AF;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                  🎓 Magang Telah Selesai
                </div>
                <div style="font-size:13px;color:#1E40AF;line-height:1.6;margin-bottom:10px;">
                  Anda telah berhasil menyelesaikan program magang di <strong>Rumah Sakit Jiwa Tampan</strong>
                  pada periode <strong>{{ \Carbon\Carbon::parse($p['tanggal_mulai'])->isoFormat('D MMM Y') }} — {{ \Carbon\Carbon::parse($p['tanggal_selesai'])->isoFormat('D MMM Y') }}</strong>.
                </div>
                <div style="background:rgba(255,255,255,0.7);border-radius:10px;padding:10px 14px;border-left:3px solid #93C5FD;font-size:12.5px;color:#1E40AF;line-height:1.5;">
                  Terima kasih telah mengikuti program magang RSJ Tampan. Jika Anda ingin mendaftar kembali di periode berikutnya, silakan isi formulir pendaftaran baru.
                </div>
              </div>
            </div>
            @endif

          </div>
          @endforeach

        </div>
        @endif

        <div class="divider">atau</div>

        <div class="links">
          <a href="{{ route('daftar') }}" class="link-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            Belum Daftar? Daftar Sekarang
          </a>
          <a href="{{ route('home') }}" class="link-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali ke Beranda
          </a>
        </div>
      </div>
    </div>

    <!-- HELP TEXT -->
    <div style="text-align:center;margin-top:1.5rem;font-size:13px;color:var(--gray-400);">
      Butuh bantuan? <a href="mailto:diklat@rsjtampan.com" style="color:var(--teal-dark);font-weight:600;">Hubungi Unit Diklat</a>
    </div>
  </div>
</main>

<footer style="background:white;border-top:1px solid var(--gray-100);padding:1.5rem;text-align:center;font-size:13px;color:var(--gray-400);">
  &copy; 2026 Unit Diklat &mdash; RSJ Tampan
</footer>

</body>
</html>

<script src="{{ config('midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
  data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
// ── State ─────────────────────────────────────────────────────────────────────
let pollingTimer  = null;
let pollingCount  = 0;
const POLL_MAX    = 20;    // 20 × 3 detik = 60 detik untuk pending (VA, dll)
const CSRFTOKEN   = '{{ csrf_token() }}';

// ── Verifikasi langsung ke server (server memanggil Midtrans API) ─────────────
// Tidak perlu webhook / ngrok. Bekerja di lokal.
function verifyDanUpdate(pendaftaranId, emailValue, onDone) {
  showAlert('info', '⏳ Memverifikasi pembayaran...');

  fetch('/pembayaran/' + pendaftaranId + '/verify', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': CSRFTOKEN
    }
  })
  .then(r => r.json())
  .then(data => {
    if (data.is_paid || data.status === 'paid') {
      showAlert('success', '✓ Pembayaran berhasil! Memperbarui data...');
      setTimeout(() => submitTrackingForm(emailValue), 1200);
    } else if (data.status === 'cancelled' || data.status === 'failed') {
      showAlert('error', '✗ Pembayaran dibatalkan atau gagal.');
      if (onDone) onDone('failed');
    } else {
      // Masih pending (misal VA belum ditransfer) — mulai polling status
      if (onDone) onDone('pending');
    }
  })
  .catch(() => {
    showAlert('error', '✗ Gagal terhubung ke server. Coba refresh halaman.');
    if (onDone) onDone('error');
  });
}

// ── Polling untuk status pending (VA / transfer belum selesai) ────────────────
function startPolling(pendaftaranId, emailValue) {
  pollingCount = 0;
  clearInterval(pollingTimer);
  showAlert('info', '⏳ Menunggu konfirmasi pembayaran (VA/Transfer)...');

  pollingTimer = setInterval(function () {
    pollingCount++;

    fetch('/pembayaran/' + pendaftaranId + '/status', {
      headers: { 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
      if (data.is_paid || data.status === 'paid') {
        clearInterval(pollingTimer);
        showAlert('success', '✓ Pembayaran dikonfirmasi! Memperbarui data...');
        setTimeout(() => submitTrackingForm(emailValue), 1200);

      } else if (data.status === 'cancelled' || data.status === 'failed') {
        clearInterval(pollingTimer);
        showAlert('error', '✗ Pembayaran gagal atau dibatalkan.');
        resetAllBtns();

      } else if (pollingCount >= POLL_MAX) {
        clearInterval(pollingTimer);
        showAlert('info', '⏳ Pembayaran belum dikonfirmasi. Klik "Lihat Status Pendaftaran" lagi untuk memperbarui.');
        resetAllBtns();
      }
    })
    .catch(() => { /* abaikan error sementara */ });
  }, 3000);
}

// ── Submit ulang form tracking ────────────────────────────────────────────────
function submitTrackingForm(emailValue) {
  const form = document.getElementById('trackingForm');
  if (!form) { location.reload(); return; }
  const emailEl = form.querySelector('input[name="email"]');
  if (emailEl && emailValue) emailEl.value = emailValue;
  form.submit();
}

// ── Fungsi Bayar Utama ────────────────────────────────────────────────────────
function bayarSekarang(pendaftaranId) {
  const btn = document.getElementById('pay-btn-' + pendaftaranId);
  const emailInput = document.querySelector('#trackingForm input[name="email"]');
  const emailValue = emailInput ? emailInput.value : '';

  if (btn) {
    btn.disabled  = true;
    btn.innerHTML = '<span style="opacity:.7">⏳ Memproses...</span>';
  }

  // Request snap token baru dari server
  fetch('/pendaftaran/' + pendaftaranId + '/checkout', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRFTOKEN }
  })
  .then(res => res.json())
  .then(data => {
    if (!data.snap_token) {
      showAlert('error', '✗ ' + (data.error || 'Gagal membuat transaksi. Coba lagi.'));
      resetBtn(pendaftaranId);
      return;
    }

    snap.pay(data.snap_token, {

      onSuccess: function(result) {
        // Kartu kredit / e-wallet — langsung verify ke server
        console.log('Snap onSuccess:', result);
        verifyDanUpdate(pendaftaranId, emailValue, function(status) {
          if (status !== 'paid') resetBtn(pendaftaranId);
        });
      },

      onPending: function(result) {
        // VA / Bank Transfer — user belum bayar, mulai polling
        console.log('Snap onPending:', result);
        showAlert('info', '⏳ Selesaikan pembayaran VA/Transfer. Sistem akan otomatis update...');
        startPolling(pendaftaranId, emailValue);
      },

      onError: function(result) {
        console.error('Snap onError:', result);
        showAlert('error', '✗ ' + (result.status_message || 'Terjadi kesalahan. Coba lagi.'));
        resetBtn(pendaftaranId);
      },

      onClose: function() {
        // Jika polling aktif (VA pending) biarkan lanjut
        if (pollingCount === 0) resetBtn(pendaftaranId);
      }

    });
  })
  .catch(() => {
    showAlert('error', '✗ Koneksi gagal. Periksa internet Anda.');
    resetBtn(pendaftaranId);
  });
}

// ── Helper ────────────────────────────────────────────────────────────────────
function resetBtn(pendaftaranId) {
  const btn = document.getElementById('pay-btn-' + pendaftaranId);
  if (!btn) return;
  btn.disabled  = false;
  btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> Bayar Sekarang via Midtrans';
}

function resetAllBtns() {
  document.querySelectorAll('[id^="pay-btn-"]').forEach(btn => {
    btn.disabled  = false;
    btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg> Bayar Sekarang via Midtrans';
  });
}

function showAlert(type, msg) {
  const old = document.getElementById('pay-alert');
  if (old) old.remove();
  const el  = document.createElement('div');
  el.id = 'pay-alert';
  const base = 'margin:12px 18px;padding:12px 16px;border-radius:10px;font-size:13px;font-weight:500;';
  if (type === 'success') el.style.cssText = base + 'background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;';
  else if (type === 'error') el.style.cssText = base + 'background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;';
  else el.style.cssText = base + 'background:#EFF6FF;color:#1E40AF;border:1px solid #BFDBFE;';
  el.textContent = msg;
  const box = document.querySelector('.payment-box-body');
  if (box) box.prepend(el);
  if (type !== 'info') setTimeout(() => { if (el.parentNode) el.remove(); }, 7000);
}

// ── Toast Notification System ─────────────────────────────────────────────────
function ensureToastContainer() {
  let c = document.getElementById('toast-container');
  if (!c) {
    c = document.createElement('div');
    c.id = 'toast-container';
    c.className = 'toast-container';
    document.body.appendChild(c);
  }
  return c;
}

const ICONS = {
  success: '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>',
  error:   '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
  info:    '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
};

function showToast(type, title, msg, duration = 5000) {
  const container = ensureToastContainer();
  const toast = document.createElement('div');
  toast.className = 'toast toast-' + type;
  toast.innerHTML = `
    ${ICONS[type] || ICONS.info}
    <div class="toast-body">
      <div class="toast-title">${title}</div>
      ${msg ? '<div class="toast-msg">' + msg + '</div>' : ''}
    </div>
    <button class="toast-close" onclick="this.closest('.toast').remove()" aria-label="Tutup">&times;</button>
  `;
  container.appendChild(toast);
  requestAnimationFrame(() => requestAnimationFrame(() => toast.classList.add('show')));
  if (duration > 0) setTimeout(() => { toast.classList.remove('show'); setTimeout(() => toast.remove(), 400); }, duration);
  return toast;
}

// ── Upload Bukti Pembayaran via AJAX ──────────────────────────────────────────
function uploadBukti(event, pendaftaranId) {
  event.preventDefault();
  const form   = document.getElementById('bukti-form-' + pendaftaranId);
  const btn    = document.getElementById('upload-btn-' + pendaftaranId);
  const fileEl = document.getElementById('bukti-file-' + pendaftaranId);

  if (!fileEl || !fileEl.files.length) {
    showToast('error', 'File diperlukan', 'Pilih file bukti pembayaran terlebih dahulu.');
    return;
  }

  // Tampilkan loading di tombol
  const originalBtnHTML = btn.innerHTML;
  btn.disabled  = true;
  btn.innerHTML = '<span class="upload-btn-spinner"></span> Mengunggah...';

  const formData = new FormData(form);

  fetch('{{ route("pendaftaran.bukti", "__ID__") }}'.replace('__ID__', pendaftaranId), {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': CSRFTOKEN,
      'X-Requested-With': 'XMLHttpRequest',
    },
    body: formData,
  })
  .then(r => r.json())
  .then(data => {
    btn.disabled  = false;
    btn.innerHTML = originalBtnHTML;

    if (data.success) {
      // Tampilkan toast sukses
      showToast('success', 'Bukti Berhasil Dikirim!', data.message || 'Admin akan segera memverifikasi bukti pembayaran Anda.');

      // Reset file input
      fileEl.value = '';

      // Hilangkan banner penolakan jika ada
      const rejBanner = document.getElementById('rejection-banner-' + pendaftaranId);
      if (rejBanner) rejBanner.remove();

      // Update / tampilkan info bukti sudah diunggah
      let existingEl = document.getElementById('bukti-existing-' + pendaftaranId);
      if (!existingEl) {
        existingEl = document.createElement('div');
        existingEl.id = 'bukti-existing-' + pendaftaranId;
        existingEl.className = 'bukti-existing';
        form.parentNode.insertBefore(existingEl, form);
      }
      existingEl.innerHTML = `
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Bukti sudah diunggah — menunggu konfirmasi admin
        <a href="${data.preview_url}" target="_blank" style="color:var(--teal-dark);font-weight:700;">Lihat</a>
      `;
    } else {
      // Error dari server
      const errMsg = data.message || data.errors?.bukti_pembayaran?.[0] || 'Terjadi kesalahan, coba lagi.';
      showToast('error', 'Gagal Mengunggah', errMsg);
    }
  })
  .catch(() => {
    btn.disabled  = false;
    btn.innerHTML = originalBtnHTML;
    showToast('error', 'Koneksi Gagal', 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.');
  });
}

// ── MOBILE NAV HAMBURGER ──
const navHamburger  = document.getElementById('navHamburger');
const navMobileMenu = document.getElementById('navMobileMenu');
const hamOpen       = document.getElementById('hamOpen');
const hamClose      = document.getElementById('hamClose');
if (navHamburger) {
  navHamburger.addEventListener('click', () => {
    const isOpen = navMobileMenu.classList.toggle('open');
    hamOpen.style.display  = isOpen ? 'none' : '';
    hamClose.style.display = isOpen ? '' : 'none';
  });
}
</script>



