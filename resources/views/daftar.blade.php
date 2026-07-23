<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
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
    color: white !important;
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

  /* ── MOBILE NAV ──────────────────────────────────── */
  .nav-hamburger {
    display: none;
    background: none;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    width: 38px; height: 38px;
    align-items: center; justify-content: center;
    cursor: pointer;
    color: var(--gray-600);
  }
  .nav-mobile-menu {
    display: none;
    position: absolute;
    top: 64px; left: 0; right: 0;
    background: white;
    border-bottom: 1px solid var(--gray-200);
    padding: 0.75rem 1.25rem;
    flex-direction: column;
    gap: 2px;
    z-index: 99;
  }
  .nav-mobile-menu.open { display: flex; }
  .nav-mobile-menu a {
    font-size: 14px; font-weight: 500; color: var(--gray-600);
    text-decoration: none;
    padding: 10px 12px;
    border-radius: 8px;
    transition: background 0.15s;
  }
  .nav-mobile-menu a:hover { background: var(--teal-light); color: var(--teal-dark); }
  .nav-mobile-menu .btn-login { margin-top: 4px; justify-content: center; }

  /* ── RESPONSIVE ─────────────────────────────────── */
  @media (max-width: 768px) {
    nav { padding: 0 1rem; position: sticky; }
    .nav-links { display: none; }
    .nav-hamburger { display: flex; }

    .page { padding: 1.5rem 1rem 3rem; }

    .page-header { flex-direction: column; gap: 1rem; }
    .page-title { font-size: 22px; }
    .steps-indicator { align-items: flex-start; }

    .layout { grid-template-columns: 1fr; }

    .entry-fields { grid-template-columns: 1fr; }
    .field-col.span2 { grid-column: span 1; }

    /* Upload row menjadi satu kolom di mobile */
    .upload-row { grid-template-columns: 1fr !important; }

    .form-footer {
      flex-direction: column;
      align-items: stretch;
      gap: 10px;
    }
    .footer-actions { flex-direction: column; }
    .btn-primary, .btn-secondary { width: 100%; justify-content: center; }

    .modal-box { margin: 0.5rem; }
    .conf-grid { grid-template-columns: 1fr; }
    .conf-field { border-right: none !important; }
    .conf-field:nth-last-child(-n+2) { border-bottom: 1px solid var(--gray-100); }
    .conf-field:last-child { border-bottom: none; }

    .biaya-box { flex-direction: column; align-items: flex-start; gap: 8px; }
    .total-bar { flex-direction: column; align-items: flex-start; gap: 4px; }

    .modal-footer { flex-direction: column; gap: 8px; }
    .modal-footer .btn-primary, .modal-footer .btn-secondary { width: 100%; justify-content: center; }
  }

  .sidebar { display: flex; flex-direction: column; gap: 1rem; animation: fadeUp 0.55s ease both; }

  /* ── MODAL KONFIRMASI ─────────────────────────────── */
  .modal-backdrop {
    position: fixed; inset: 0;
    background: rgba(15,31,46,0.55);
    backdrop-filter: blur(4px);
    z-index: 1000;
    display: flex; align-items: flex-start; justify-content: center;
    padding: 1.5rem;
    overflow-y: auto;
    opacity: 0; pointer-events: none;
    transition: opacity 0.25s;
  }
  .modal-backdrop.open { opacity: 1; pointer-events: auto; }

  .modal-box {
    background: white;
    border-radius: 20px;
    width: 100%; max-width: 680px;
    display: flex; flex-direction: column;
    box-shadow: 0 24px 60px rgba(0,0,0,0.18);
    transform: scale(0.95) translateY(12px);
    transition: transform 0.25s;
    overflow: hidden;
    margin: auto;
    align-self: flex-start;
  }
  .modal-backdrop.open .modal-box { transform: scale(1) translateY(0); }

  .modal-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid var(--gray-100);
    display: flex; align-items: center; justify-content: space-between;
    flex-shrink: 0;
  }
  .modal-header-left { display: flex; align-items: center; gap: 10px; }
  .modal-header-icon {
    width: 38px; height: 38px; border-radius: 10px;
    background: var(--teal-light);
    display: flex; align-items: center; justify-content: center;
  }
  .modal-header-icon svg { width: 18px; height: 18px; }
  .modal-title { font-size: 15px; font-weight: 700; color: var(--gray-900); }
  .modal-subtitle { font-size: 12px; color: var(--gray-400); margin-top: 1px; }
  .modal-close {
    width: 32px; height: 32px; border-radius: 8px;
    background: var(--gray-100); border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: var(--gray-600); font-size: 18px; line-height: 1;
    transition: background 0.15s;
  }
  .modal-close:hover { background: var(--gray-200); }

  .modal-body {
    overflow-y: auto;
    padding: 1.25rem 1.5rem;
    display: flex; flex-direction: column; gap: 1rem;
  }

  .conf-card {
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    overflow: hidden;
  }

  .conf-card-head {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-100);
    padding: 10px 14px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .conf-card-head-title {
    font-size: 12px; font-weight: 700;
    color: var(--teal-dark);
    background: var(--teal-light);
    padding: 3px 12px; border-radius: 99px;
  }
  .conf-divisi-badge {
    font-size: 11px; font-weight: 600;
    color: var(--gray-600);
    background: var(--gray-100);
    padding: 3px 10px; border-radius: 99px;
    border: 1px solid var(--gray-200);
  }

  .conf-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
  }
  .conf-field {
    padding: 10px 14px;
    border-bottom: 1px solid var(--gray-100);
    border-right: 1px solid var(--gray-100);
  }
  .conf-field:nth-child(even) { border-right: none; }
  .conf-field:nth-last-child(-n+2) { border-bottom: none; }
  .conf-field:last-child:nth-child(odd) { grid-column: span 2; border-right: none; }
  .conf-label { font-size: 10.5px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 3px; }
  .conf-value { font-size: 13px; font-weight: 600; color: var(--gray-900); }
  .conf-value.mono { font-family: monospace; }

  .biaya-box {
    background: linear-gradient(135deg, var(--teal) 0%, var(--teal-dark) 100%);
    border-radius: 12px;
    padding: 16px 18px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .biaya-left { display: flex; flex-direction: column; gap: 2px; }
  .biaya-label { font-size: 11px; font-weight: 600; color: rgba(255,255,255,0.7); text-transform: uppercase; letter-spacing: 0.06em; }
  .biaya-hari { font-size: 13px; color: rgba(255,255,255,0.85); }
  .biaya-amount { font-size: 22px; font-weight: 800; color: white; letter-spacing: -0.5px; }
  .biaya-note { font-size: 10.5px; color: rgba(255,255,255,0.6); margin-top: 4px; }
  .biaya-loading { color: rgba(255,255,255,0.7); font-size: 13px; }

  .total-bar {
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 14px 16px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .total-label { font-size: 13px; font-weight: 600; color: var(--gray-600); }
  .total-amount { font-size: 18px; font-weight: 800; color: var(--teal-dark); }

  .modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--gray-100);
    background: var(--gray-50);
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px;
    flex-shrink: 0;
  }
  .modal-note { font-size: 11.5px; color: var(--gray-400); }
  .modal-note strong { color: var(--gray-600); }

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
  .divisi-pill.full { background: #fef2f2; color: #b91c1c; border-color: #fecaca; opacity: 0.85; }

  .slot-badge {
    display: inline-block;
    font-size: 10px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 99px;
    margin-left: 4px;
    vertical-align: middle;
  }
  .slot-badge.ok   { background: rgba(29,158,117,0.12); color: var(--teal-dark); }
  .slot-badge.warn { background: #fef3c7; color: #92400e; }
  .slot-badge.full { background: #fee2e2; color: #b91c1c; }

  .contact-row { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--gray-600); margin-top: 6px; }
  .contact-row svg { width: 15px; height: 15px; stroke: var(--teal); flex-shrink: 0; }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a class="nav-brand" href="/">
    <div class="nav-logo">
      <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
      </svg>
    </div>
    <div class="nav-brand-text">
      <div class="nav-brand-name">RSJ Tampan</div>
      <div class="nav-brand-sub">Unit Diklit</div>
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
  <!-- Hamburger -->
  <button class="nav-hamburger" id="navHamburger" aria-label="Menu">
    <svg id="hamIconOpen" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    <svg id="hamIconClose" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="display:none"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
  </button>
</nav>
<!-- Mobile dropdown menu -->
<div class="nav-mobile-menu" id="navMobileMenu">
  <a href="/">Beranda</a>
  <a href="/#program">Informasi Program</a>
  <a href="/#alur">Alur Program</a>
  <a class="btn-login" href="/login">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
    Login
  </a>
</div>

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
      <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data" id="mainForm" onsubmit="handleSubmit(event)">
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
              Saya menyatakan bahwa data yang diisi adalah benar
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
            Foto KTP / KTM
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
          @foreach($slotDivisi as $namaUnit => $slot)
            @php
              $pct   = $slot['terisi'] / $slot['kapasitas'];
              $kelas = $slot['penuh'] ? 'full' : ($pct >= 0.8 ? '' : 'teal');
              $badgeKelas = $slot['penuh'] ? 'full' : ($pct >= 0.8 ? 'warn' : 'ok');
            @endphp
            <span class="divisi-pill {{ $kelas }}">
              {{ $namaUnit }}
              <span class="slot-badge {{ $badgeKelas }}">{{ $slot['terisi'] }}/{{ $slot['kapasitas'] }}</span>
            </span>
          @endforeach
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

<!-- MODAL KONFIRMASI -->
<div class="modal-backdrop" id="modalKonfirmasi" onclick="if(event.target===this)tutupModal()">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-header-left">
        <div class="modal-header-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        </div>
        <div>
          <div class="modal-title">Konfirmasi Pendaftaran</div>
          <div class="modal-subtitle">Periksa kembali data sebelum mengirim</div>
        </div>
      </div>
      <button class="modal-close" onclick="tutupModal()">×</button>
    </div>
    <div class="modal-body" id="modalBody"></div>
    <div class="modal-footer">
      <span class="modal-note">Data akan diverifikasi dalam <strong>2×24 jam</strong> kerja</span>
      <div style="display:flex;gap:10px">
        <button type="button" class="btn-secondary" onclick="tutupModal()">← Kembali</button>
        <button type="button" class="btn-primary" onclick="konfirmasiKirim()">
          <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          Konfirmasi &amp; Kirim
        </button>
      </div>
    </div>
  </div>
</div>

<script>
let entryCount = 0;
// fileStore[idx] = { sp: [], ktm: [] }  — sp = surat pengantar, ktm = KTM/KTP
const fileStore = {};

// Unit kerja dari database — dirender server-side agar selalu sinkron
const unitKerja = @json($units->pluck('nama'));

function addEntry(animated = true) {
  entryCount++;
  const idx = entryCount;
  fileStore[idx] = { sp: [], ktm: [] };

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
        <label>Nim/NISN</label>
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
          ${unitKerja.map(u => `<option value="${u}">${u}</option>`).join('')}
        </select>
      </div>
      <div class="field-col">
        <label>Tingkat Pendidikan</label>
        <select name="peserta[${idx}][tingkat_pendidikan]" required>
          <option value="">— Pilih tingkat pendidikan —</option>
          <option value="SMA/SMK">SMA / SMK</option>
          <option value="Diploma I-III">Diploma I – III</option>
          <option value="Diploma IV/S1">Diploma IV / S1</option>
          <option value="S2">S2 (Magister)</option>
          <option value="S3">S3 (Doktor)</option>
        </select>
      </div>
      <div class="field-col">
        <label>Asal Institusi</label>   
        <input type="text" name="peserta[${idx}][institusi]" placeholder="Universitas / SMK / Politeknik" required>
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
      <div class="field-col span2 upload-row" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <!-- SURAT PENGANTAR -->
        <div style="display:flex;flex-direction:column;gap:6px">
          <label style="font-size:11.5px;font-weight:700;color:var(--gray-600);letter-spacing:0.04em;text-transform:uppercase">
            <svg style="width:12px;height:12px;stroke:var(--teal);vertical-align:middle;margin-right:4px" viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Surat Pengantar Instansi
          </label>
          <div class="upload-zone" id="zone-sp-${idx}"
            onclick="document.getElementById('file-sp-${idx}').click()"
            ondragover="onDragOver(event,'sp',${idx})"
            ondragleave="onDragLeave(event,'sp',${idx})"
            ondrop="onDrop(event,'sp',${idx})">
            <div class="upload-icon-wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/>
                <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
              </svg>
            </div>
            <span class="upload-title" style="font-size:12px">Klik atau seret file</span>
            <span class="upload-sub">PDF · Maks 2MB</span>
            <input type="file" id="file-sp-${idx}" name="peserta[${idx}][surat_pengantar][]"
              multiple accept=".pdf,.jpg,.jpeg,.png"
              onchange="handleFiles('sp',${idx}, this.files)">
          </div>
          <div class="file-list" id="flist-sp-${idx}"></div>
        </div>
        <!-- KTM / KTP -->
        <div style="display:flex;flex-direction:column;gap:6px">
          <label style="font-size:11.5px;font-weight:700;color:var(--gray-600);letter-spacing:0.04em;text-transform:uppercase">
            <svg style="width:12px;height:12px;stroke:var(--teal);vertical-align:middle;margin-right:4px" viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            KTM / KTP
          </label>
          <div class="upload-zone" id="zone-ktm-${idx}"
            onclick="document.getElementById('file-ktm-${idx}').click()"
            ondragover="onDragOver(event,'ktm',${idx})"
            ondragleave="onDragLeave(event,'ktm',${idx})"
            ondrop="onDrop(event,'ktm',${idx})">
            <div class="upload-icon-wrap">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/>
                <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
              </svg>
            </div>
            <span class="upload-title" style="font-size:12px">Klik atau seret file</span>
            <span class="upload-sub">PDF · Maks 2MB</span>
            <input type="file" id="file-ktm-${idx}" name="peserta[${idx}][ktm_ktp][]"
              multiple accept=".pdf,.jpg,.jpeg,.png"
              onchange="handleFiles('ktm',${idx}, this.files)">
          </div>
          <div class="file-list" id="flist-ktm-${idx}"></div>
        </div>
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

function handleFiles(type, idx, files) {
  if (!fileStore[idx]) fileStore[idx] = { sp: [], ktm: [] };
  const store = fileStore[idx][type] || [];
  const remain = 3 - store.length;
  let added = 0;
  Array.from(files).forEach(f => {
    if (added >= remain) { showToast('Maks 3 file per dokumen.', 'danger'); return; }
    if (!['application/pdf','image/jpeg','image/png','image/jpg'].includes(f.type)) {
      showToast(f.name + ': format tidak didukung.', 'danger'); return;
    }
    if (f.size > 2 * 1024 * 1024) {
      showToast(f.name + ': ukuran melebihi 2MB.', 'danger'); return;
    }
    store.push(f); added++;
  });
  fileStore[idx][type] = store;
  renderFiles(type, idx);
}

function renderFiles(type, idx) {
  const list = document.getElementById('flist-' + type + '-' + idx);
  if (!list) return;
  list.innerHTML = '';
  ((fileStore[idx] || {})[type] || []).forEach((f, i) => {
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
      <button type="button" class="file-del" onclick="removeFile('${type}',${idx},${i})">×</button>
    `;
    list.appendChild(item);
  });
}

function removeFile(type, idx, i) {
  if (fileStore[idx] && fileStore[idx][type]) {
    fileStore[idx][type].splice(i, 1);
    renderFiles(type, idx);
  }
}

function onDragOver(e, type, idx) { e.preventDefault(); document.getElementById('zone-'+type+'-'+idx).classList.add('drag-over'); }
function onDragLeave(e, type, idx) { document.getElementById('zone-'+type+'-'+idx).classList.remove('drag-over'); }
function onDrop(e, type, idx) { e.preventDefault(); document.getElementById('zone-'+type+'-'+idx).classList.remove('drag-over'); handleFiles(type, idx, e.dataTransfer.files); }

// ── MODAL KONFIRMASI ─────────────────────────────────────────────────────────
function handleSubmit(e) {
  e.preventDefault();

  const cards = document.querySelectorAll('.entry-block');
  let valid = true;
  cards.forEach(c => {
    c.querySelectorAll('input[required],select[required]').forEach(el => {
      if (!el.value.trim()) {
        valid = false;
        el.style.borderColor = '#E24B4A';
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
      else el.style.borderColor = '';
    });
  });
  if (!document.getElementById('consent').checked) {
    showToast('Centang persetujuan terlebih dahulu.', 'danger'); return;
  }
  if (!valid) {
    showToast('Lengkapi semua field yang wajib diisi.', 'danger'); return;
  }

  // Kumpulkan data semua peserta
  const pesertaList = [];
  cards.forEach(c => {
    const get = name => { const el = c.querySelector(`[name*="[${name}]"]`); return el ? el.value : ''; };
    const getLabel = name => {
      const el = c.querySelector(`[name*="[${name}]"]`);
      if (!el) return '';
      if (el.tagName === 'SELECT') return el.options[el.selectedIndex]?.text || el.value;
      return el.value;
    };
    pesertaList.push({
      nama: get('nama'), nim: get('nim'), email: get('email'),
      no_hp: get('no_hp'), institusi: get('institusi'), jurusan: get('jurusan'),
      tingkat_pendidikan: get('tingkat_pendidikan'),            // value DB, e.g. 'SMA/SMK'
      tingkat_pendidikan_label: getLabel('tingkat_pendidikan'), // teks tampilan, e.g. 'SMA / SMK'
      divisi: getLabel('divisi'),
      periode_mulai: get('periode_mulai'), periode_selesai: get('periode_selesai'),
      jml_sp: ((fileStore[c.id.replace('entry-', '')] || {}).sp || []).length,
      jml_ktm: ((fileStore[c.id.replace('entry-', '')] || {}).ktm || []).length,
    });
  });

  bukaModal(pesertaList);
}

async function bukaModal(list) {
  const backdrop = document.getElementById('modalKonfirmasi');
  const body = document.getElementById('modalBody');
  backdrop.classList.add('open');
  body.innerHTML = '<div style="text-align:center;padding:2rem;color:var(--gray-400)">Menghitung estimasi biaya…</div>';

  // Fetch biaya untuk semua peserta secara paralel
  const token = document.querySelector('meta[name="csrf-token"]').content;
  const results = await Promise.all(list.map(async (p, i) => {
    try {
      const res = await fetch('{{ route("pendaftaran.hitung-biaya") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
        body: JSON.stringify({ tanggal_mulai: p.periode_mulai, tanggal_selesai: p.periode_selesai, tingkat_pendidikan: p.tingkat_pendidikan })
      });
      const data = await res.json();
      return { ...p, hari_kerja: data.hari_kerja, biaya: data.biaya, biaya_fmt: data.biaya_fmt, tarif_fmt: data.tarif_fmt };
    } catch { return { ...p, hari_kerja: '-', biaya: 0, biaya_fmt: 'Gagal dihitung', tarif_fmt: '-' }; }
  }));

  const fmt = val => 'Rp ' + Number(val).toLocaleString('id-ID');
  const totalBiaya = results.reduce((s, r) => s + (Number(r.biaya) || 0), 0);
  const formatTgl = d => { if(!d) return '-'; const [y,m,dd] = d.split('-'); const bln=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; return `${+dd} ${bln[+m-1]} ${y}`; };

  body.innerHTML = results.map((p, i) => `
    <div class="conf-card">
      <div class="conf-card-head">
        <span class="conf-card-head-title">Peserta #${i + 1} — ${escHtml(p.nama)}</span>
        <span class="conf-divisi-badge">${escHtml(p.divisi)}</span>
      </div>
      <div class="conf-grid">
        <div class="conf-field">
          <div class="conf-label">NIM / NIS</div>
          <div class="conf-value mono">${escHtml(p.nim)}</div>
        </div>
        <div class="conf-field">
          <div class="conf-label">No. HP / WA</div>
          <div class="conf-value">${escHtml(p.no_hp)}</div>
        </div>
        <div class="conf-field">
          <div class="conf-label">Email</div>
          <div class="conf-value">${escHtml(p.email)}</div>
        </div>
        <div class="conf-field">
          <div class="conf-label">Tingkat Pendidikan</div>
          <div class="conf-value">${escHtml(p.tingkat_pendidikan_label || p.tingkat_pendidikan)}</div>
        </div>
        <div class="conf-field">
          <div class="conf-label">Asal Institusi</div>
          <div class="conf-value">${escHtml(p.institusi)}</div>
        </div>
        <div class="conf-field">
          <div class="conf-label">Jurusan / Prodi</div>
          <div class="conf-value">${escHtml(p.jurusan)}</div>
        </div>
        <div class="conf-field">
          <div class="conf-label">Mulai Magang</div>
          <div class="conf-value">${formatTgl(p.periode_mulai)}</div>
        </div>
        <div class="conf-field">
          <div class="conf-label">Selesai Magang</div>
          <div class="conf-value">${formatTgl(p.periode_selesai)}</div>
        </div>
        <div class="conf-field" style="border-bottom:none">
          <div class="conf-label">Surat Pengantar</div>
          <div class="conf-value">${p.jml_sp > 0 ? p.jml_sp + ' file dilampirkan' : '<span style="color:var(--gray-400);font-weight:500">Belum dilampirkan</span>'}</div>
        </div>
        <div class="conf-field" style="border-right:none;border-bottom:none">
          <div class="conf-label">KTM / KTP</div>
          <div class="conf-value">${p.jml_ktm > 0 ? p.jml_ktm + ' file dilampirkan' : '<span style="color:var(--gray-400);font-weight:500">Belum dilampirkan</span>'}</div>
        </div>
      </div>
      <div style="padding:12px 14px;border-top:1px solid var(--gray-100)">
        <div class="biaya-box">
          <div class="biaya-left">
            <span class="biaya-label">Estimasi Biaya Magang</span>
            <span class="biaya-hari">${p.hari_kerja} hari kerja × ${p.tarif_fmt || 'Rp 10.000'}</span>
            <span class="biaya-amount">${p.biaya_fmt}</span>
            <span class="biaya-note">*Sudah dikurangi hari libur nasional</span>
          </div>
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.4)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M7 15h.01M2 9.5h20"/></svg>
        </div>
      </div>
    </div>
  `).join('') + `
    <div class="total-bar">
      <div style="display:flex;align-items:center;gap:8px">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--teal-dark)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M7 15h.01M2 9.5h20"/></svg>
        <span class="total-label">Total Estimasi Biaya${results.length > 1 ? ` (${results.length} peserta)` : ''}</span>
      </div>
      <span class="total-amount">${fmt(totalBiaya)}</span>
    </div>`;
}

function tutupModal() {
  document.getElementById('modalKonfirmasi').classList.remove('open');
}

function konfirmasiKirim() {
  // Sync files — dua tipe upload per peserta
  Object.keys(fileStore).forEach(idx => {
    const entry = fileStore[idx] || {};
    // Surat Pengantar
    const inputSp = document.getElementById('file-sp-' + idx);
    if (inputSp && (entry.sp || []).length > 0) {
      try { const dt = new DataTransfer(); entry.sp.forEach(f => dt.items.add(f)); inputSp.files = dt.files; } catch(err) {}
    }
    // KTM / KTP
    const inputKtm = document.getElementById('file-ktm-' + idx);
    if (inputKtm && (entry.ktm || []).length > 0) {
      try { const dt = new DataTransfer(); entry.ktm.forEach(f => dt.items.add(f)); inputKtm.files = dt.files; } catch(err) {}
    }
  });
  tutupModal();
  document.getElementById('mainForm').submit();
}

function escHtml(str) {
  return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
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

// Mobile nav hamburger
const navHamburger = document.getElementById('navHamburger');
const navMobileMenu = document.getElementById('navMobileMenu');
const hamIconOpen = document.getElementById('hamIconOpen');
const hamIconClose = document.getElementById('hamIconClose');
navHamburger.addEventListener('click', () => {
  const isOpen = navMobileMenu.classList.toggle('open');
  hamIconOpen.style.display = isOpen ? 'none' : '';
  hamIconClose.style.display = isOpen ? '' : 'none';
});
</script>
</body>
</html>