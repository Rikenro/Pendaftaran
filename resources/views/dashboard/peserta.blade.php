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
      from { opacity: 0; transform: translateY(12px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ── KALENDER ABSENSI ── */
    .cal-wrap {
      font-family: var(--font);
    }
    .cal-nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }
    .cal-month-label {
      font-size: 16px;
      font-weight: 800;
      color: var(--gray-900);
    }
    .cal-nav-btn {
      width: 32px;
      height: 32px;
      border: 1.5px solid var(--gray-200);
      border-radius: 8px;
      background: white;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gray-600);
      transition: all 0.15s;
    }
    .cal-nav-btn:hover {
      background: var(--teal-light);
      border-color: var(--teal);
      color: var(--teal-dark);
    }
    .cal-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 4px;
    }
    .cal-day-hdr {
      text-align: center;
      font-size: 11px;
      font-weight: 700;
      color: var(--gray-400);
      padding: 4px 0 8px;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .cal-day {
      position: relative;
      aspect-ratio: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 13px;
      font-weight: 600;
      cursor: default;
      transition: background 0.15s;
    }
    .cal-day.out-month {
      color: var(--gray-200);
    }
    .cal-day.today {
      border: 2px solid var(--teal);
      color: var(--teal-dark);
    }
    .cal-day.hadir {
      background: var(--teal);
      color: white;
    }
    .cal-day.hadir-partial {
      background: #9FE1CB;
      color: var(--teal-dark);
    }
    .cal-day.izin {
      background: #FEF3C7;
      color: #92400E;
    }
    .cal-day.weekend {
      color: var(--gray-200);
    }
    .cal-day[data-tip]:hover::after {
      content: attr(data-tip);
      position: absolute;
      bottom: calc(100% + 6px);
      left: 50%;
      transform: translateX(-50%);
      background: var(--navy);
      color: white;
      font-size: 11px;
      white-space: nowrap;
      padding: 4px 8px;
      border-radius: 6px;
      z-index: 10;
      pointer-events: none;
    }
    .cal-legend {
      display: flex;
      gap: 14px;
      margin-top: 14px;
      flex-wrap: wrap;
    }
    .cal-leg-item {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      color: var(--gray-600);
    }
    .cal-leg-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
    }

    /* REJECTION BANNER */
    .bukti-rejected-banner{background:linear-gradient(135deg,#FEF2F2,#FEE2E2);border:1.5px solid #FECACA;border-radius:12px;padding:14px 16px;margin-bottom:10px;}
    .bukti-rejected-title{font-size:13px;font-weight:800;color:#991B1B;display:flex;align-items:center;gap:6px;margin-bottom:6px;}
    .bukti-rejected-note{font-size:12.5px;color:#7F1D1D;background:rgba(255,255,255,0.6);border-radius:8px;padding:8px 12px;border-left:3px solid #F87171;font-style:italic;}
    .bukti-rejected-sub{font-size:12px;color:#991B1B;margin-top:8px;font-weight:500;}

    /* BELUM MULAI / SELESAI BANNER */
    .magang-locked-card{border-radius:20px;padding:1.75rem;margin-bottom:1.5rem;animation:fadeUp 0.4s ease both;display:flex;align-items:flex-start;gap:16px;}
    .magang-locked-card.belum{background:linear-gradient(135deg,#EFF6FF,#DBEAFE);border:1.5px solid #BFDBFE;}
    .magang-locked-card.selesai{background:linear-gradient(135deg,#F0FDF4,#DCFCE7);border:1.5px solid #A7F3D0;}
    .magang-locked-card.menunggu{background:linear-gradient(135deg,#FFFBEB,#FEF3C7);border:1.5px solid #FDE68A;}
    .mlc-icon{width:52px;height:52px;border-radius:16px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:24px;}
    .magang-locked-card.belum .mlc-icon{background:#BFDBFE;}
    .magang-locked-card.selesai .mlc-icon{background:#A7F3D0;}
    .magang-locked-card.menunggu .mlc-icon{background:#FDE68A;}
    .mlc-title{font-size:17px;font-weight:800;margin-bottom:4px;}
    .magang-locked-card.belum .mlc-title{color:#1E3A8A;}
    .magang-locked-card.selesai .mlc-title{color:#065F46;}
    .magang-locked-card.menunggu .mlc-title{color:#92400E;}
    .mlc-sub{font-size:13px;line-height:1.5;}
    .magang-locked-card.belum .mlc-sub{color:#1D4ED8;}
    .magang-locked-card.selesai .mlc-sub{color:#047857;}
    .magang-locked-card.menunggu .mlc-sub{color:#B45309;}
    .absensi-disabled{opacity:0.45;pointer-events:none;filter:grayscale(0.3);}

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
    .upload-btn-spinner{display:inline-block;width:12px;height:12px;border:2px solid rgba(255,255,255,0.4);border-top-color:white;border-radius:50%;animation:uploadSpin 0.6s linear infinite;vertical-align:middle;}
    @keyframes uploadSpin{to{transform:rotate(360deg);}}

    /* TOMBOL DOWNLOAD SERTIFIKAT */
    .btn-sertifikat{
      display:inline-flex;align-items:center;gap:8px;
      padding:11px 22px;
      background:linear-gradient(135deg,#059669,#047857);
      color:white;border:none;border-radius:12px;
      font-family:var(--font);font-size:13px;font-weight:700;
      cursor:pointer;text-decoration:none;
      transition:all 0.2s;
      box-shadow:0 4px 14px rgba(5,150,105,0.35);
      margin-top:10px;
    }
    .btn-sertifikat:hover{opacity:0.88;transform:translateY(-1px);}
    .btn-sertifikat svg{width:16px;height:16px;stroke:white;flex-shrink:0;}

    /* ── MOBILE OVERLAY ── */
    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15,31,46,0.55);
      z-index: 99;
      backdrop-filter: blur(2px);
    }
    .sidebar-overlay.open { display: block; }

    /* Hamburger button in topbar */
    .topbar-hamburger {
      display: none;
      background: none;
      border: 1.5px solid var(--gray-200);
      border-radius: 9px;
      width: 38px;
      height: 38px;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: var(--gray-600);
      flex-shrink: 0;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 768px) {
      body { display: block; }

      /* Sidebar becomes slide-in drawer */
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
        z-index: 200;
      }
      .sidebar.open {
        transform: translateX(0);
      }

      /* Main fills full width */
      .main {
        margin-left: 0;
      }

      /* Topbar */
      .topbar {
        padding: 0 1rem;
        gap: 10px;
      }
      .topbar-hamburger { display: flex; }
      .topbar-title { font-size: 15px; }
      .topbar-time { display: none; }

      /* Content padding */
      .content { padding: 1rem; }

      /* Stats grid: 2 columns on mobile */
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      /* Two-column grid becomes single column */
      .grid2 {
        grid-template-columns: 1fr;
      }

      /* Absensi card */
      .absensi-card { padding: 1.25rem; }
      .ac-top { flex-direction: column; gap: 6px; }
      .ac-actions { flex-direction: column; }
      .btn-checkin, .btn-checkout {
        width: 100%;
        justify-content: center;
      }

      /* Info banner wraps */
      .info-banner { font-size: 12px; flex-wrap: wrap; }

      /* magang locked card */
      .magang-locked-card { flex-direction: column; gap: 10px; }
      .mlc-icon { width: 40px; height: 40px; font-size: 20px; }
      .btn-sertifikat { width: 100%; justify-content: center; }

      /* Payment card */
      .payment-card-header { flex-wrap: wrap; gap: 6px; }
      .fee-row { flex-direction: column; align-items: flex-start; gap: 2px; }

      /* Toast position */
      .toast-container { right: 10px; left: 10px; }
      .toast { min-width: unset; }

      /* Page header */
      .page-title { font-size: 18px; }
    }

    @media (max-width: 400px) {
      .stats-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>

<body>
  <!-- Mobile sidebar overlay -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <nav class="sidebar" id="sidebar">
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
      <button class="topbar-hamburger" id="sidebarToggle" aria-label="Toggle menu">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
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
      {{-- ── BANNER MAGANG BELUM MULAI ── --}}
      @if($magangBelumMulai)
        <div class="magang-locked-card belum">
          <div class="mlc-icon">⏳</div>
          <div>
            <div class="mlc-title">Magang Belum Dimulai</div>
            <div class="mlc-sub">
              Periode magang Anda dimulai pada <strong>{{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }}</strong>.<br>
              Saat ini Anda hanya bisa melakukan pembayaran. Check-in, check-out, dan daily report akan tersedia setelah tanggal mulai.
            </div>
          </div>
        </div>
      @endif

      {{-- ── BANNER MAGANG SELESAI ── --}}
      @if($magangSelesai)
        <div class="magang-locked-card selesai">
          <div class="mlc-icon">🎓</div>
          <div style="flex:1;">
            <div class="mlc-title">Magang Telah Selesai!</div>
            <div class="mlc-sub">
              Selamat! Pembimbing telah mengkonfirmasi bahwa magang Anda telah selesai pada <strong>{{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') }}</strong>.<br>
              Terima kasih telah mengikuti program magang di RSJ Tampan.
            </div>
            <a href="{{ route('peserta.sertifikat') }}" class="btn-sertifikat">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                <polyline points="7 10 12 15 17 10"/>
                <line x1="12" y1="15" x2="12" y2="3"/>
              </svg>
              Unduh Sertifikat Magang (PDF)
            </a>
          </div>
        </div>
      @elseif($sudahCheckoutHariTerakhir)
        <div class="magang-locked-card menunggu">
          <div class="mlc-icon">🏁</div>
          <div>
            <div class="mlc-title">Menunggu Konfirmasi Pembimbing</div>
            <div class="mlc-sub">
              Selamat! Anda telah menyelesaikan hari terakhir magang. Pembimbing Anda akan segera mengkonfirmasi penyelesaian magang Anda.
            </div>
          </div>
        </div>
      @endif

      <div class="absensi-card{{ $magangBelumMulai || $magangSelesai ? ' absensi-disabled' : '' }}">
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
          @if($magangBelumMulai)
            <button class="btn-checkin btn-disabled" disabled title="Magang belum dimulai">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              Terkunci — Belum Mulai
            </button>
          @elseif($magangSelesai)
            <button class="btn-checkin btn-disabled" disabled>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12" />
              </svg>
              Magang Selesai
            </button>
          @elseif(!$absensiHariIni)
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
        $isRejected = $pembayaran && $pembayaran->status === 'rejected';
        $hasBukti = $pembayaran && $pembayaran->bukti_pembayaran;
        $isExpiredOrCancelled = $pembayaran && in_array($pembayaran->status, ['cancelled', 'expired', 'failed']);
        // Hanya pakai snap_token yang ada jika status masih pending
        $snapToken = ($pembayaran && $pembayaran->status === 'pending') ? $pembayaran->snap_token : null;
        $pendId = $peserta->pendaftaran_id;
        $hariKerja = $peserta->pendaftaran?->hari_kerja ?? 0;
        $biaya = $peserta->pendaftaran?->biaya ?? 0;
        $rejectionNote = $pembayaran?->rejection_note;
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
              <span style="font-size:11px;font-weight:700;background:#D1FAE5;color:#065F46;padding:4px 10px;border-radius:99px;">✓ Lunas</span>
            @elseif($isRejected)
              <span style="font-size:11px;font-weight:700;background:#FEE2E2;color:#991B1B;padding:4px 10px;border-radius:99px;">✗ Bukti Ditolak</span>
            @elseif($isExpiredOrCancelled)
              <span style="font-size:11px;font-weight:700;background:#FEE2E2;color:#991B1B;padding:4px 10px;border-radius:99px;">✗ Kadaluarsa</span>
            @else
              <span style="font-size:11px;font-weight:700;background:#FEF3C7;color:#92400E;padding:4px 10px;border-radius:99px;">⏳ Belum Dibayar</span>
            @endif
          </div>
          <div class="payment-card-body">
            <div class="fee-row">
              <div>
                <div class="fee-lbl">Total Biaya Magang</div>
                @php
                  $tarifHari = ($hariKerja > 0) ? intval($biaya / $hariKerja) : 0;
                  $tingkatPend = $peserta->pendaftaran?->tingkat_pendidikan;
                @endphp
                <div class="fee-det">
                  {{ $hariKerja }} hari kerja × Rp {{ number_format($tarifHari, 0, ',', '.') }}/hari
                  @if($tingkatPend)
                    <span style="font-size:11px;color:var(--gray-400);"></span>
                  @endif
                </div>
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

                {{-- NOTIFIKASI PENOLAKAN --}}
                @if($isRejected)
                  <div class="bukti-rejected-banner" id="rejection-banner">
                    <div class="bukti-rejected-title">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                      Bukti Pembayaran Ditolak
                    </div>
                    @if($rejectionNote)
                      <div class="bukti-rejected-note">"{{ $rejectionNote }}"</div>
                    @endif
                    <div class="bukti-rejected-sub">⬆ Silakan upload ulang bukti pembayaran yang benar di bawah ini.</div>
                  </div>
                @endif

                {{-- STATUS BUKTI --}}
                <div id="bukti-status-wrap">
                @if($hasBukti && !$isRejected)
                  <div class="bukti-ok" id="bukti-status-ok">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Bukti diunggah — menunggu verifikasi admin
                    <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank"
                      style="color:var(--teal-dark);font-weight:700;">Lihat</a>
                  </div>
                @endif
                </div>

                <form id="formBukti" enctype="multipart/form-data">
                  @csrf
                  <input type="file" name="bukti_pembayaran" accept="image/*,.pdf" class="upload-input-p" id="inputBukti" required>
                  <button type="submit" class="btn-upload-p" id="btnUpload">⬆ Upload / Perbarui Bukti Pembayaran</button>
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

      <!-- GRID: KALENDER + RIWAYAT LAPORAN -->
      <div class="grid2">

        <!-- KALENDER ABSENSI -->
        <div class="card">
          <div class="card-header">
            <div class="card-title">Kalender Absensi</div>
          </div>
          <div class="cal-wrap">
            <div class="cal-nav">
              <button class="cal-nav-btn" id="calPrev" onclick="calNav(-1)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
              </button>
              <span class="cal-month-label" id="calLabel"></span>
              <button class="cal-nav-btn" id="calNext" onclick="calNav(1)">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
              </button>
            </div>
            <div class="cal-grid" id="calGrid"></div>
            <div class="cal-legend">
              <div class="cal-leg-item"><div class="cal-leg-dot" style="background:var(--teal);"></div> Hadir</div>
              <div class="cal-leg-item"><div class="cal-leg-dot" style="background:#FEF3C7;border:1px solid #FDE68A;"></div> Izin</div>
            </div>
          </div>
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
    // ── Live Clock ─────────────────────────────────────────────────────────────
    function updateClock() {
      const now = new Date();
      const h = String(now.getHours()).padStart(2, '0');
      const m = String(now.getMinutes()).padStart(2, '0');
      const s = String(now.getSeconds()).padStart(2, '0');
      document.getElementById('liveClock').textContent = h + ':' + m + ':' + s;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ── Data Absensi dari Server ───────────────────────────────────────────────
    const ABSENSI_DATA = {!! json_encode($absensiJson) !!};

    // ── Kalender ──────────────────────────────────────────────────────────────
    const MONTH_NAMES = ['Januari','Februari','Maret','April','Mei','Juni',
                         'Juli','Agustus','September','Oktober','November','Desember'];
    const DAY_HDRS    = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

    const todayStr = new Date().toISOString().slice(0,10);
    let calYear  = new Date().getFullYear();
    let calMonth = new Date().getMonth(); // 0-indexed

    function pad2(n) { return String(n).padStart(2,'0'); }

    function renderCalendar() {
      const label = document.getElementById('calLabel');
      const grid  = document.getElementById('calGrid');
      label.textContent = MONTH_NAMES[calMonth] + ' ' + calYear;
      grid.innerHTML = '';

      // Header hari
      DAY_HDRS.forEach(d => {
        const hdr = document.createElement('div');
        hdr.className = 'cal-day-hdr';
        hdr.textContent = d;
        grid.appendChild(hdr);
      });

      const firstDay = new Date(calYear, calMonth, 1).getDay(); // 0=Sun
      const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
      const prevDays = new Date(calYear, calMonth, 0).getDate();

      // Isi hari dari bulan sebelumnya (placeholder)
      for (let i = 0; i < firstDay; i++) {
        const d = document.createElement('div');
        d.className = 'cal-day out-month';
        d.textContent = prevDays - firstDay + 1 + i;
        grid.appendChild(d);
      }

      // Hari-hari bulan ini
      for (let day = 1; day <= daysInMonth; day++) {
        const dateStr = calYear + '-' + pad2(calMonth + 1) + '-' + pad2(day);
        const dow = new Date(calYear, calMonth, day).getDay(); // 0=Sun,6=Sat
        const ab  = ABSENSI_DATA[dateStr];

        const el = document.createElement('div');
        el.className = 'cal-day';

        if (dateStr === todayStr && !ab) el.classList.add('today');
        if (dow === 0 || dow === 6) el.classList.add('weekend');

        if (ab) {
          if (ab.status === 'hadir') {
            if (ab.waktu_keluar) {
              el.classList.add('hadir');
              el.setAttribute('data-tip', `${ab.waktu_masuk} – ${ab.waktu_keluar}`);
            } else {
              el.classList.add('hadir-partial');
              el.setAttribute('data-tip', `Masuk ${ab.waktu_masuk}, belum checkout`);
            }
          } else if (ab.status === 'izin') {
            el.classList.add('izin');
            el.setAttribute('data-tip', 'Izin');
          }
        }

        // Hari ini dengan absensi: tambah ring di atas warna
        if (dateStr === todayStr && ab) {
          el.style.outline = '2.5px solid var(--teal-dark)';
          el.style.outlineOffset = '2px';
        }

        el.textContent = day;
        grid.appendChild(el);
      }

      // Isi sisa grid (bulan berikutnya)
      const total = firstDay + daysInMonth;
      const remaining = total % 7 === 0 ? 0 : 7 - (total % 7);
      for (let i = 1; i <= remaining; i++) {
        const d = document.createElement('div');
        d.className = 'cal-day out-month';
        d.textContent = i;
        grid.appendChild(d);
      }
    }

    function calNav(dir) {
      calMonth += dir;
      if (calMonth > 11) { calMonth = 0;  calYear++; }
      if (calMonth < 0)  { calMonth = 11; calYear--; }
      renderCalendar();
    }

    renderCalendar();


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
    // ── Toast Notification System ─────────────────────────────────────────────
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

    const TOAST_ICONS = {
      success: '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11 14 15 10"/></svg>',
      error:   '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
      info:    '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
    };

    function showToast(type, title, msg, duration = 5000) {
      const container = ensureToastContainer();
      const toast = document.createElement('div');
      toast.className = 'toast toast-' + type;
      toast.innerHTML = `
        ${TOAST_ICONS[type] || TOAST_ICONS.info}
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

    // ── AJAX Upload Bukti Pembayaran ───────────────────────────────────────────
    const formBukti = document.getElementById('formBukti');
    if (formBukti && PENDAFTARAN_ID) {
      formBukti.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn   = document.getElementById('btnUpload');
        const input = document.getElementById('inputBukti');

        if (!input.files.length) {
          showToast('error', 'File diperlukan', 'Pilih file bukti pembayaran terlebih dahulu.');
          return;
        }

        const originalBtnHTML = btn.innerHTML;
        btn.disabled  = true;
        btn.innerHTML = '<span class="upload-btn-spinner"></span> Mengunggah...';

        const fd = new FormData();
        fd.append('bukti_pembayaran', input.files[0]);
        fd.append('_token', CSRF_TOKEN);

        fetch('{{ route("peserta.pembayaran.bukti", ":id") }}'.replace(':id', PENDAFTARAN_ID), {
          method: 'POST',
          headers: { 'X-Requested-With': 'XMLHttpRequest' },
          body: fd
        })
        .then(r => r.json())
        .then(data => {
          btn.disabled  = false;
          btn.innerHTML = originalBtnHTML;

          if (data.success) {
            showToast('success', 'Bukti Berhasil Dikirim!', data.message || 'Admin akan segera memverifikasi bukti pembayaran Anda.');

            // Sembunyikan banner penolakan jika ada
            const rejBanner = document.getElementById('rejection-banner');
            if (rejBanner) rejBanner.remove();

            // Update status wrap
            const statusWrap = document.getElementById('bukti-status-wrap');
            if (statusWrap) {
              statusWrap.innerHTML = `<div class="bukti-ok" id="bukti-status-ok">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Bukti diunggah — menunggu verifikasi admin
                <a href="${data.preview_url}" target="_blank" style="color:var(--teal-dark);font-weight:700;">Lihat</a>
              </div>`;
            }

            input.value = '';
          } else {
            const errMsg = data.message || data.errors?.bukti_pembayaran?.[0] || 'Gagal mengupload bukti. Coba lagi.';
            showToast('error', 'Gagal Mengunggah', errMsg);
          }
        })
        .catch(() => {
          btn.disabled  = false;
          btn.innerHTML = originalBtnHTML;
          showToast('error', 'Koneksi Gagal', 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.');
        });
      });
    }

    // ── MOBILE SIDEBAR TOGGLE ──
    const sidebar      = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarToggle  = document.getElementById('sidebarToggle');

    function openSidebar() {
      sidebar.classList.add('open');
      sidebarOverlay.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
      sidebar.classList.remove('open');
      sidebarOverlay.classList.remove('open');
      document.body.style.overflow = '';
    }
    sidebarToggle.addEventListener('click', openSidebar);
    sidebarOverlay.addEventListener('click', closeSidebar);
    // Close sidebar when a nav-item is clicked (navigate)
    sidebar.querySelectorAll('.nav-item').forEach(item => {
      item.addEventListener('click', closeSidebar);
    });
  </script>

</body>

</html>
