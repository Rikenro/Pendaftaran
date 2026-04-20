<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pendaftaran Magang — RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --teal: #1D9E75;
    --teal-dark: #0F6E56;
    --teal-light: #E1F5EE;
    --teal-mid: #9FE1CB;
    --mint: #f0faf6;
    --white: #ffffff;
    --gray-50: #f8fafb;
    --gray-100: #f0f2f4;
    --gray-200: #e2e6ea;
    --gray-400: #94a3b0;
    --gray-600: #5a6878;
    --gray-900: #0f1f2e;
    --purple: #7C3AED;
    --red: #E24B4A;
    --font: 'Plus Jakarta Sans', sans-serif;
  }

  body {
    font-family: var(--font);
    background: var(--mint);
    color: var(--gray-900);
    min-height: 100vh;
  }

  /* NAV */
  nav {
    background: white;
    border-bottom: 1px solid var(--gray-200);
    padding: 0 2rem;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 100;
  }

  .nav-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
  }

  .nav-logo {
    width: 40px;
    height: 40px;
    background: var(--teal-light);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .nav-logo svg { width: 22px; height: 22px; }

  .nav-brand-text { line-height: 1.2; }
  .nav-brand-name { font-size: 15px; font-weight: 700; color: var(--gray-900); }
  .nav-brand-sub { font-size: 11px; color: var(--gray-400); }

  .nav-links { display: flex; align-items: center; gap: 2rem; }
  .nav-links a { font-size: 14px; color: var(--gray-600); text-decoration: none; font-weight: 500; }
  .nav-links a:hover { color: var(--teal); }

  .btn-login {
    background: var(--teal);
    color: white;
    border: none;
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
  }

  /* PAGE LAYOUT */
  .page {
    max-width: 1100px;
    margin: 0 auto;
    padding: 3rem 2rem 4rem;
  }

  /* BREADCRUMB */
  .breadcrumb {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: var(--gray-400);
    margin-bottom: 2rem;
    animation: fadeUp 0.4s ease both;
  }

  .breadcrumb a { color: var(--teal); text-decoration: none; font-weight: 500; }
  .breadcrumb span { color: var(--gray-400); }

  /* PAGE HEADER */
  .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 2.5rem;
    animation: fadeUp 0.45s ease both;
  }

  .page-title-wrap {}
  .page-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--teal-light);
    color: var(--teal-dark);
    font-size: 12px;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 99px;
    margin-bottom: 10px;
  }

  .page-badge svg { width: 14px; height: 14px; }

  .page-title {
    font-size: 28px;
    font-weight: 800;
    color: var(--gray-900);
    line-height: 1.2;
    margin-bottom: 6px;
  }

  .page-title span { color: var(--teal); }

  .page-desc {
    font-size: 14px;
    color: var(--gray-600);
    max-width: 480px;
    line-height: 1.6;
  }

  .steps-indicator {
    display: flex;
    flex-direction: column;
    gap: 6px;
    align-items: flex-end;
  }

  .steps-label { font-size: 12px; color: var(--gray-400); font-weight: 500; }

  .steps-bar {
    display: flex;
    gap: 5px;
  }

  .step-dot {
    width: 28px;
    height: 6px;
    border-radius: 99px;
    background: var(--gray-200);
  }

  .step-dot.active { background: var(--teal); }
  .step-dot.done { background: var(--teal-mid); }

  /* FORM CARD */
  .form-card {
    background: white;
    border-radius: 20px;
    border: 1px solid var(--gray-200);
    overflow: hidden;
    animation: fadeUp 0.5s ease both;
  }

  .form-section-header {
    padding: 1.25rem 1.75rem;
    border-bottom: 1px solid var(--gray-100);
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .section-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: var(--teal-light);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .section-icon svg { width: 16px; height: 16px; color: var(--teal); }

  .section-title { font-size: 14px; font-weight: 700; color: var(--gray-900); }
  .section-desc { font-size: 12px; color: var(--gray-400); margin-top: 1px; }

  /* ENTRIES */
  .entries-wrap { padding: 1.5rem 1.75rem; display: flex; flex-direction: column; gap: 1rem; }

  .entry-block {
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.2s;
    animation: slideIn 0.25s ease both;
  }

  .entry-block:hover { border-color: var(--teal-mid); }

  @keyframes slideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .entry-top {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-100);
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .entry-num {
    font-size: 12px;
    font-weight: 700;
    color: var(--teal-dark);
    background: var(--teal-light);
    padding: 3px 12px;
    border-radius: 99px;
  }

  .entry-remove {
    background: none;
    border: 1px solid var(--gray-200);
    border-radius: 7px;
    font-size: 12px;
    color: var(--gray-400);
    cursor: pointer;
    padding: 4px 10px;
    font-family: var(--font);
    transition: all 0.15s;
    display: flex; align-items: center; gap: 5px;
  }

  .entry-remove:hover { border-color: var(--red); color: var(--red); background: #fff5f5; }

  .entry-fields {
    padding: 1.25rem 1.25rem 1.25rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }

  .field-col { display: flex; flex-direction: column; gap: 5px; }
  .field-col.span2 { grid-column: span 2; }

  .field-col label {
    font-size: 11.5px;
    font-weight: 700;
    color: var(--gray-600);
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  .field-col input,
  .field-col select {
    height: 40px;
    padding: 0 12px;
    border: 1.5px solid var(--gray-200);
    border-radius: 9px;
    font-family: var(--font);
    font-size: 14px;
    color: var(--gray-900);
    background: white;
    transition: border-color 0.15s, box-shadow 0.15s;
    width: 100%;
  }

  .field-col input:focus,
  .field-col select:focus {
    outline: none;
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(29,158,117,0.1);
  }

  .field-col input::placeholder { color: var(--gray-400); }

  /* UPLOAD ZONE */
  .upload-zone {
    border: 2px dashed var(--gray-200);
    border-radius: 11px;
    padding: 18px 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    transition: all 0.2s;
    background: var(--gray-50);
    text-align: center;
  }

  .upload-zone:hover, .upload-zone.drag-over {
    border-color: var(--teal);
    background: var(--teal-light);
  }

  .upload-zone input[type=file] { display: none; }

  .upload-icon-wrap {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: white;
    border: 1px solid var(--gray-200);
    display: flex; align-items: center; justify-content: center;
  }

  .upload-icon-wrap svg { width: 18px; height: 18px; stroke: var(--teal); }

  .upload-title { font-size: 13px; font-weight: 600; color: var(--gray-900); }
  .upload-sub { font-size: 11px; color: var(--gray-400); }

  /* FILE LIST */
  .file-list { display: flex; flex-direction: column; gap: 6px; margin-top: 8px; }

  .file-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 9px;
    padding: 8px 12px;
  }

  .file-thumb {
    width: 32px; height: 32px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; font-size: 10px; font-weight: 700;
  }

  .file-thumb.pdf { background: #fff0f0; color: var(--red); }
  .file-thumb.img { background: #eff6ff; color: #2563eb; }

  .file-info { flex: 1; min-width: 0; }
  .file-name { font-size: 13px; font-weight: 600; color: var(--gray-900); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .file-size { font-size: 11px; color: var(--gray-400); }

  .file-del { background: none; border: none; cursor: pointer; color: var(--gray-400); font-size: 18px; line-height: 1; padding: 0 2px; }
  .file-del:hover { color: var(--red); }

  /* ADD ENTRY BTN */
  .add-row {
    padding: 0 1.75rem 1.75rem;
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .btn-add-entry {
    display: flex; align-items: center; gap: 8px;
    padding: 9px 18px;
    border: 1.5px dashed var(--teal-mid);
    border-radius: 10px;
    background: var(--teal-light);
    color: var(--teal-dark);
    font-family: var(--font);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
  }

  .btn-add-entry:hover { border-color: var(--teal); background: #c8efe1; }

  .btn-add-entry .plus {
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--teal);
    color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; font-weight: 400; line-height: 1;
  }

  .entry-count-pill {
    font-size: 12px;
    color: var(--gray-400);
    background: var(--gray-100);
    border: 1px solid var(--gray-200);
    padding: 4px 12px;
    border-radius: 99px;
  }

  /* PERSETUJUAN */
  .consent-row {
    padding: 1.25rem 1.75rem;
    border-top: 1px solid var(--gray-100);
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .consent-row input[type=checkbox] {
    margin-top: 2px;
    width: 16px; height: 16px;
    accent-color: var(--teal);
    flex-shrink: 0;
    cursor: pointer;
  }

  .consent-text { font-size: 13px; color: var(--gray-600); line-height: 1.5; }
  .consent-text a { color: var(--teal); font-weight: 600; }

  /* FOOTER ACTIONS */
  .form-footer {
    padding: 1.25rem 1.75rem;
    border-top: 1px solid var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: var(--gray-50);
  }

  .footer-info { font-size: 12px; color: var(--gray-400); }
  .footer-info strong { color: var(--gray-900); font-weight: 600; }

  .footer-actions { display: flex; gap: 10px; }

  .btn-secondary {
    padding: 10px 20px;
    border: 1.5px solid var(--gray-200);
    border-radius: 10px;
    background: white;
    color: var(--gray-600);
    font-family: var(--font);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s;
  }

  .btn-secondary:hover { border-color: var(--gray-400); color: var(--gray-900); }

  .btn-primary {
    padding: 10px 24px;
    border: none;
    border-radius: 10px;
    background: var(--teal);
    color: white;
    font-family: var(--font);
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    display: flex; align-items: center; gap: 8px;
    transition: background 0.15s, transform 0.1s;
  }

  .btn-primary:hover { background: var(--teal-dark); }
  .btn-primary:active { transform: scale(0.98); }

  .btn-primary svg { width: 16px; height: 16px; }

  /* TOAST */
  .toast-wrap {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .toast {
    background: var(--gray-900);
    color: white;
    font-size: 13px;
    font-weight: 500;
    padding: 12px 18px;
    border-radius: 10px;
    max-width: 320px;
    opacity: 0;
    transform: translateY(10px);
    transition: all 0.25s;
    pointer-events: none;
  }

  .toast.show { opacity: 1; transform: translateY(0); }
  .toast.success { background: var(--teal-dark); }
  .toast.danger { background: var(--red); }

  /* INFO SIDEBAR */
  .layout { display: grid; grid-template-columns: 1fr 300px; gap: 1.5rem; align-items: start; }

  .sidebar { display: flex; flex-direction: column; gap: 1rem; animation: fadeUp 0.55s ease both; }

  .info-card {
    background: white;
    border: 1px solid var(--gray-200);
    border-radius: 16px;
    padding: 1.25rem;
  }

  .info-card-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 7px;
  }

  .info-card-title svg { width: 15px; height: 15px; stroke: var(--teal); }

  .req-list { display: flex; flex-direction: column; gap: 8px; }

  .req-item {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 13px;
    color: var(--gray-600);
    line-height: 1.4;
  }

  .req-dot {
    width: 18px; height: 18px; border-radius: 50%;
    background: var(--teal-light);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; margin-top: 1px;
  }

  .req-dot svg { width: 10px; height: 10px; stroke: var(--teal-dark); }

  .divisi-list { display: flex; flex-wrap: wrap; gap: 6px; }

  .divisi-pill {
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 99px;
    background: var(--gray-100);
    color: var(--gray-600);
    border: 1px solid var(--gray-200);
  }

  .divisi-pill.teal { background: var(--teal-light); color: var(--teal-dark); border-color: var(--teal-mid); }

  .contact-row { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--gray-600); margin-top: 6px; }
  .contact-row svg { width: 15px; height: 15px; stroke: var(--teal); flex-shrink: 0; }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a class="nav-brand" href="#">
    <div class="nav-logo">
      <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
      </svg>
    </div>
    <div class="nav-brand-text">
      <div class="nav-brand-name">RSJ Tampan</div>
      <div class="nav-brand-sub">Unit Diklat &amp; Pengembangan</div>
    </div>
  </a>
  <div class="nav-links">
    <a href="/">Beranda</a>
    <a href="/#program">Informasi Program</a>
    <a href="/#alur">Alur Pendaftaran</a>
    <a class="btn-login" href="/login">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
      Login
    </a>
  </div>
</nav>

<div class="page">

  <!-- BREADCRUMB -->
  <div class="breadcrumb">
    <a href="#">Beranda</a>
    <span>›</span>
    <span>Pendaftaran Magang</span>
  </div>

  <!-- HEADER -->
  <div class="page-header">
    <div class="page-title-wrap">
      <div class="page-badge">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Pendaftaran Dibuka Tahun 2026
      </div>
      <h1 class="page-title">Form Pendaftaran <span>Peserta Magang</span></h1>
      <p class="page-desc">Isi data peserta dengan lengkap dan benar. Kamu bisa mendaftarkan lebih dari satu peserta sekaligus dalam satu pengiriman.</p>
    </div>
    <div class="steps-indicator">
    </div>
  </div>

  <!-- LAYOUT -->
  <div class="layout">

    <!-- MAIN FORM -->
    <div>
      <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data" id="mainForm">
        @csrf

        <div class="form-card">

          <!-- SECTION HEADER -->
          <div class="form-section-header">
            <div class="section-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div>
              <div class="section-title">Data Peserta Magang</div>
              <div class="section-desc">Tambahkan satu atau lebih peserta, lalu kirim sekaligus</div>
            </div>
          </div>

          <!-- ENTRIES -->
          <div class="entries-wrap" id="entriesList"></div>

          <!-- ADD BTN -->
          <div class="add-row">
            <button type="button" class="btn-add-entry" onclick="addEntry()">
              <div class="plus">+</div>
              Tambah Peserta
            </button>
            <span class="entry-count-pill" id="countPill">1 peserta</span>
          </div>

          <!-- CONSENT -->
          <div class="consent-row">
            <input type="checkbox" id="consent" required>
            <label class="consent-text" for="consent">
              Saya menyatakan bahwa data yang diisi adalah benar dan saya menyetujui
              <a href="#">Syarat &amp; Ketentuan</a> serta
              <a href="#">Kebijakan Privasi</a> RSJ Tampan.
            </label>
          </div>

          <!-- FOOTER -->
          <div class="form-footer">
            <div class="footer-info">
              Data akan diverifikasi dalam <strong>2×24 jam</strong> kerja
            </div>
            <div class="footer-actions">
              <button type="button" class="btn-secondary">Batal</button>
              <button type="submit" class="btn-primary" onclick="handleSubmit(event)">
                <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                Kirim Pendaftaran
              </button>
            </div>
          </div>

        </div>
      </form>
    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">

      <div class="info-card">
        <div class="info-card-title">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          Persyaratan Dokumen
        </div>
        <div class="req-list">
          <div class="req-item">
            <div class="req-dot"><svg viewBox="0 0 12 12" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="2 6 5 9 10 3"/></svg></div>
            Surat pengantar dari institusi
          </div>
          <div class="req-item">
            <div class="req-dot"><svg viewBox="0 0 12 12" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="2 6 5 9 10 3"/></svg></div>
            Fotokopi KTP / KTM
          </div>
          <div class="req-item">
            <div class="req-dot"><svg viewBox="0 0 12 12" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="2 6 5 9 10 3"/></svg></div>
            CV atau portofolio (opsional)
          </div>
          <div class="req-item">
            <div class="req-dot"><svg viewBox="0 0 12 12" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="2 6 5 9 10 3"/></svg></div>
            Format: PDF, JPG, PNG · maks 2MB
          </div>
        </div>
      </div>

      <div class="info-card">
        <div class="info-card-title">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
          </svg>
          Unit Kerja Tersedia
        </div>
        <div class="divisi-list">
          <span class="divisi-pill teal">Keperawatan</span>
          <span class="divisi-pill teal">Farmasi</span>
          <span class="divisi-pill">IT &amp; Sistem</span>
          <span class="divisi-pill">Administrasi</span>
          <span class="divisi-pill">Rekam Medis</span>
          <span class="divisi-pill">Laboratorium</span>
          <span class="divisi-pill">Gizi</span>
          <span class="divisi-pill">Radiologi</span>
        </div>
      </div>

      <div class="info-card">
        <div class="info-card-title">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.56 2 2 0 0 1 3.6 1.36h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>
          </svg>
          Butuh Bantuan?
        </div>
        <div class="contact-row">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.56 2 2 0 0 1 3.6 1.36h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 9a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          (0761) 123-4567
        </div>
        <div class="contact-row">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          diklat@rsjtampan.go.id
        </div>
      </div>

    </div>
  </div>

</div>

<!-- TOAST -->
<div class="toast-wrap" id="toastWrap"></div>

<script>
let entryCount = 0;
const fileStore = {};
const unitKerja = ['Keperawatan','Farmasi','IT & Sistem','Administrasi','Rekam Medis','Laboratorium','Gizi','Radiologi'];

function addEntry(animated = true) {
  entryCount++;
  const idx = entryCount;
  fileStore[idx] = [];

  const wrap = document.getElementById('entriesList');
  const block = document.createElement('div');
  block.className = 'entry-block';
  block.id = 'entry-' + idx;
  block.style.animation = animated ? 'slideIn 0.25s ease both' : 'none';

  block.innerHTML = `
    <div class="entry-top">
      <span class="entry-num">Peserta #${idx}</span>
      ${idx > 1 ? `<button type="button" class="entry-remove" onclick="removeEntry(${idx})">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Hapus
      </button>` : '<span style="font-size:11px;color:#94a3b0;">Peserta utama</span>'}
    </div>
    <div class="entry-fields">
      <div class="field-col">
        <label>Nama Lengkap</label>
        <input type="text" name="peserta[${idx}][nama]" placeholder="Nama sesuai KTP/KTM" required>
      </div>
      <div class="field-col">
        <label>Nim</label>
        <input type="text" name="peserta[${idx}][nim]" placeholder="Nomor Induk Mahasiswa" required>
      </div>
      <div class="field-col">
        <label>Email Aktif</label>
        <input type="email" name="peserta[${idx}][email]" placeholder="email@institusi.ac.id" required>
      </div>
      <div class="field-col">
        <label>Nomor HP / WhatsApp</label>
        <input type="text" name="peserta[${idx}][no_hp]" placeholder="08xxxxxxxxxx" required>
      </div>
      <div class="field-col">
        <label>Unit Kerja / Divisi</label>
        <select name="peserta[${idx}][divisi]" required>
          <option value="">— Pilih unit kerja —</option>
          ${unitKerja.map(u => `<option value="${u.toLowerCase().replace(/[^a-z]/g,'-')}">${u}</option>`).join('')}
        </select>
      </div>
      <div class="field-col">
        <label>Asal Institusi</label>   
        <input type="text" name="peserta[${idx}][institusi]" placeholder="Universitas / SMK" required>
      </div>
      <div class="field-col">
        <label>Jurusan / Program Studi</label>
        <input type="text" name="peserta[${idx}][jurusan]" placeholder="Ilmu Keperawatan / Farmasi..." required>
      </div>
      <div class="field-col">
        <label>Mulai Magang</label>
        <input type="date" name="peserta[${idx}][periode_mulai]" required>
      </div>
      <div class="field-col">
        <label>Selesai Magang</label>
        <input type="date" name="peserta[${idx}][periode_selesai]" required>
      </div>
      <div class="field-col span2">
        <label>Upload Dokumen (PDF / JPG / PNG · maks 2MB · maks 5 file)</label>
        <div class="upload-zone" id="zone-${idx}"
          onclick="document.getElementById('file-${idx}').click()"
          ondragover="onDragOver(event,${idx})"
          ondragleave="onDragLeave(event,${idx})"
          ondrop="onDrop(event,${idx})">
          <div class="upload-icon-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/>
              <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
            </svg>
          </div>
          <span class="upload-title">Klik atau seret file ke sini</span>
          <span class="upload-sub">PDF, JPG, PNG · Maks 2MB per file</span>
          <input type="file" id="file-${idx}" name="peserta[${idx}][dokumen][]"
            multiple accept=".pdf,.jpg,.jpeg,.png"
            onchange="handleFiles(${idx}, this.files)">
        </div>
        <div class="file-list" id="flist-${idx}"></div>
      </div>
    </div>
  `;
  wrap.appendChild(block);
  updateCount();
}

function removeEntry(idx) {
  const el = document.getElementById('entry-' + idx);
  if (!el) return;
  el.style.opacity = '0';
  el.style.transform = 'translateY(-8px)';
  el.style.transition = 'all 0.15s';
  setTimeout(() => { el.remove(); delete fileStore[idx]; updateCount(); }, 150);
}

function updateCount() {
  const n = document.querySelectorAll('.entry-block').length;
  document.getElementById('countPill').textContent = n + (n === 1 ? ' peserta' : ' peserta');
}

function handleFiles(idx, files) {
  const store = fileStore[idx] || [];
  const remain = 5 - store.length;
  let added = 0;
  Array.from(files).forEach(f => {
    if (added >= remain) { showToast('Maks 5 file per peserta.', 'danger'); return; }
    if (!['application/pdf','image/jpeg','image/png','image/jpg'].includes(f.type)) {
      showToast(f.name + ': format tidak didukung.', 'danger'); return;
    }
    if (f.size > 2 * 1024 * 1024) {
      showToast(f.name + ': ukuran melebihi 2MB.', 'danger'); return;
    }
    store.push(f); added++;
  });
  fileStore[idx] = store;
  renderFiles(idx);
}

function renderFiles(idx) {
  const list = document.getElementById('flist-' + idx);
  list.innerHTML = '';
  (fileStore[idx] || []).forEach((f, i) => {
    const isPdf = f.type === 'application/pdf';
    const size = f.size < 1024*1024 ? (f.size/1024).toFixed(1)+' KB' : (f.size/1024/1024).toFixed(1)+' MB';
    const item = document.createElement('div');
    item.className = 'file-item';
    item.innerHTML = `
      <div class="file-thumb ${isPdf ? 'pdf' : 'img'}">${isPdf ? 'PDF' : 'IMG'}</div>
      <div class="file-info">
        <div class="file-name">${f.name}</div>
        <div class="file-size">${size}</div>
      </div>
      <button type="button" class="file-del" onclick="removeFile(${idx},${i})">×</button>
    `;
    list.appendChild(item);
  });
}

function removeFile(idx, i) { fileStore[idx].splice(i, 1); renderFiles(idx); }

function onDragOver(e, idx) { e.preventDefault(); document.getElementById('zone-'+idx).classList.add('drag-over'); }
function onDragLeave(e, idx) { document.getElementById('zone-'+idx).classList.remove('drag-over'); }
function onDrop(e, idx) { e.preventDefault(); document.getElementById('zone-'+idx).classList.remove('drag-over'); handleFiles(idx, e.dataTransfer.files); }

function handleSubmit(e) {
  const cards = document.querySelectorAll('.entry-block');
  let valid = true;
  cards.forEach(c => {
    c.querySelectorAll('input[required],select[required]').forEach(el => {
      if (!el.value.trim()) { valid = false; el.style.borderColor = '#E24B4A'; el.focus(); }
      else el.style.borderColor = '';
    });
  });
  if (!document.getElementById('consent').checked) {
    e.preventDefault();
    showToast('Centang persetujuan terlebih dahulu.', 'danger'); return;
  }
  if (!valid) {
    e.preventDefault();
    showToast('Lengkapi semua field yang wajib diisi.', 'danger'); return;
  }
  // Sync files from fileStore into actual hidden inputs using DataTransfer
  Object.keys(fileStore).forEach(idx => {
    const input = document.getElementById('file-' + idx);
    if (input && fileStore[idx].length > 0) {
      try {
        const dt = new DataTransfer();
        fileStore[idx].forEach(f => dt.items.add(f));
        input.files = dt.files;
      } catch(err) {}
    }
  });
  // Allow native form submit
}

function showToast(msg, type = '') {
  const wrap = document.getElementById('toastWrap');
  const t = document.createElement('div');
  t.className = 'toast ' + type;
  t.textContent = msg;
  wrap.appendChild(t);
  setTimeout(() => t.classList.add('show'), 10);
  setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 300); }, 3000);
}

addEntry(false);
</script>
</body>
</html>