<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Peserta Bimbingan — RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --teal:#1D9E75;--teal-dark:#0F6E56;--teal-light:#E1F5EE;--teal-mid:#9FE1CB;
  --navy:#0f1f2e;--white:#fff;
  --gray-50:#f8fafb;--gray-100:#f0f2f4;--gray-200:#e2e6ea;
  --gray-400:#94a3b0;--gray-600:#5a6878;--gray-900:#0f1f2e;
  --red:#E24B4A;--font:'Plus Jakarta Sans',sans-serif;
}
body{font-family:var(--font);background:#f0faf6;color:var(--gray-900);min-height:100vh;display:flex;}

/* ── SIDEBAR ── */
.sidebar{width:260px;min-height:100vh;background:var(--navy);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100;}
.sidebar-brand{padding:1.5rem 1.25rem;display:flex;align-items:center;gap:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
.brand-icon{width:38px;height:38px;background:var(--teal);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.brand-icon svg{width:20px;height:20px;}
.brand-name{font-size:14px;font-weight:700;color:white;}
.brand-sub{font-size:11px;color:rgba(255,255,255,0.4);}
.sidebar-label{font-size:10px;font-weight:700;color:rgba(255,255,255,0.3);letter-spacing:0.1em;text-transform:uppercase;padding:1.25rem 1.25rem 0.5rem;}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 1.25rem;font-size:13.5px;font-weight:500;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.15s;border-radius:8px;margin:1px 8px;}
.nav-item:hover,.nav-item.active{background:rgba(255,255,255,0.1);color:white;}
.nav-item.active{background:var(--teal);color:white;}
.nav-item svg{width:17px;height:17px;flex-shrink:0;}
.sidebar-footer{margin-top:auto;padding:1rem;border-top:1px solid rgba(255,255,255,0.1);}
.user-pill{display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;background:rgba(255,255,255,0.06);}
.user-avatar{width:36px;height:36px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:white;flex-shrink:0;}
.user-info{flex:1;min-width:0;}
.user-name{font-size:13px;font-weight:600;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.user-role{font-size:11px;color:rgba(255,255,255,0.4);}
.logout-btn{background:none;border:none;color:rgba(255,255,255,0.4);cursor:pointer;padding:4px;border-radius:6px;}
.logout-btn:hover{color:var(--red);}

/* ── MAIN ── */
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;}
.topbar-title{font-size:18px;font-weight:700;}
.content{padding:2rem;flex:1;}
.page-header{margin-bottom:1.75rem;}
.page-title{font-size:22px;font-weight:800;}
.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}

/* ── CARDS GRID ── */
.cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;}
.peserta-card{
  background:white;border:1.5px solid var(--gray-200);border-radius:18px;padding:1.25rem;
  transition:all 0.2s;animation:fadeUp 0.35s ease both;cursor:pointer;
}
.peserta-card:hover{
  border-color:var(--teal-mid);
  box-shadow:0 8px 24px rgba(29,158,117,0.12);
  transform:translateY(-2px);
}
.pc-top{display:flex;align-items:center;gap:12px;margin-bottom:1rem;}
.pc-avatar{
  width:48px;height:48px;border-radius:50%;
  background:linear-gradient(135deg,var(--teal),#0ea5e9);
  display:flex;align-items:center;justify-content:center;
  font-weight:800;color:white;font-size:18px;flex-shrink:0;
}
.pc-name{font-size:14px;font-weight:700;}
.pc-nim{font-size:11px;color:var(--gray-400);}
.pc-row{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--gray-600);margin-top:5px;}
.pc-row svg{width:13px;height:13px;stroke:var(--gray-400);flex-shrink:0;}
.badge{display:inline-flex;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}
.badge-accepted{background:#D1FAE5;color:#065F46;}
.badge-selesai{background:#D1FAE5;color:#065F46;}
.badge-belum{background:#DBEAFE;color:#1E3A8A;}
.badge-verif{background:#FEF3C7;color:#92400E;border:1px solid #FDE68A;display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}

/* ── KARTU MENUNGGU VERIFIKASI ── */
.peserta-card.need-verif{
  border-color:#FDE68A;
  box-shadow:0 0 0 2px rgba(251,191,36,0.25);
  position:relative;
}
.peserta-card.need-verif::before{
  content:'';
  position:absolute;inset:-2px;border-radius:20px;
  border:2px solid #FBBF24;
  animation:pulseRing 2s ease-in-out infinite;
  pointer-events:none;
}
@keyframes pulseRing{
  0%,100%{opacity:0.6;box-shadow:0 0 0 0 rgba(251,191,36,0.4);}
  50%{opacity:1;box-shadow:0 0 0 6px rgba(251,191,36,0);}
}
.verif-ribbon{
  position:absolute;top:0;right:0;
  background:linear-gradient(135deg,#F59E0B,#D97706);
  color:white;font-size:9.5px;font-weight:800;
  padding:4px 10px 4px 14px;
  border-radius:0 17px 0 12px;
  letter-spacing:0.04em;
  text-transform:uppercase;
  display:flex;align-items:center;gap:4px;
}

/* ── SLIDE OVER OVERLAY ── */
.slideover-overlay{
  position:fixed;inset:0;background:rgba(15,31,46,0.5);backdrop-filter:blur(4px);
  z-index:200;opacity:0;pointer-events:none;transition:opacity 0.25s;
}
.slideover-overlay.open{opacity:1;pointer-events:all;}

/* ── SLIDE OVER PANEL ── */
.slideover{
  position:fixed;top:0;right:0;bottom:0;width:560px;max-width:96vw;
  background:white;z-index:201;box-shadow:-20px 0 60px rgba(0,0,0,0.15);
  display:flex;flex-direction:column;
  transform:translateX(100%);transition:transform 0.3s cubic-bezier(0.32,0.72,0,1);
  overflow:hidden;
}
.slideover.open{transform:translateX(0);}

/* Panel Header */
.so-header{
  background:linear-gradient(135deg,var(--teal) 0%,#0ea5e9 100%);
  padding:1.5rem 1.75rem;display:flex;align-items:flex-start;gap:14px;flex-shrink:0;
  position:relative;
}
.so-avatar{
  width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,0.25);
  display:flex;align-items:center;justify-content:center;
  font-size:26px;font-weight:800;color:white;flex-shrink:0;
}
.so-header-info{flex:1;min-width:0;}
.so-name{font-size:20px;font-weight:800;color:white;margin-bottom:2px;}
.so-nim{font-size:12px;color:rgba(255,255,255,0.75);margin-bottom:6px;}
.so-chips{display:flex;flex-wrap:wrap;gap:6px;}
.so-chip{
  display:inline-flex;align-items:center;gap:4px;
  background:rgba(255,255,255,0.2);border-radius:99px;
  padding:3px 10px;font-size:11px;font-weight:600;color:white;
}
.so-close{
  position:absolute;top:14px;right:14px;
  width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,0.15);
  display:flex;align-items:center;justify-content:center;
  border:none;color:white;cursor:pointer;font-size:18px;line-height:1;
  transition:background 0.15s;
}
.so-close:hover{background:rgba(255,255,255,0.28);}

/* Panel Body */
.so-body{flex:1;overflow-y:auto;padding:0;}

/* Tabs */
.so-tabs{display:flex;border-bottom:1px solid var(--gray-200);background:var(--gray-50);flex-shrink:0;}
.so-tab{
  flex:1;padding:13px 8px;font-size:12.5px;font-weight:600;
  color:var(--gray-400);cursor:pointer;border:none;background:none;
  border-bottom:2.5px solid transparent;transition:all 0.15s;
  display:flex;align-items:center;justify-content:center;gap:5px;
}
.so-tab:hover{color:var(--gray-700);}
.so-tab.active{color:var(--teal-dark);border-bottom-color:var(--teal);}
.so-tab svg{width:14px;height:14px;}

/* Tab panels */
.so-panel{display:none;padding:1.5rem 1.75rem;}
.so-panel.active{display:block;}

/* Section headings */
.so-section-title{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.06em;margin-bottom:12px;}

/* Info grid */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:1.25rem;}
.info-cell{background:var(--gray-50);border-radius:10px;padding:10px 12px;}
.info-cell-label{font-size:10px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px;}
.info-cell-value{font-size:13px;font-weight:600;color:var(--gray-900);}
.info-cell.full{grid-column:1/-1;}

/* Stats mini */
.stats-mini{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-bottom:1.25rem;}
.stat-mini{background:white;border:1.5px solid var(--gray-200);border-radius:12px;padding:12px;text-align:center;}
.stat-mini-val{font-size:22px;font-weight:800;line-height:1;}
.stat-mini-lbl{font-size:10px;color:var(--gray-400);margin-top:3px;font-weight:500;}
.stat-mini.hadir .stat-mini-val{color:var(--teal);}
.stat-mini.izin  .stat-mini-val{color:#2563EB;}
.stat-mini.alpha .stat-mini-val{color:var(--red);}
.stat-mini.laporan .stat-mini-val{color:#7C3AED;}

/* Absensi list */
.ab-list{display:flex;flex-direction:column;gap:6px;}
.ab-item{display:flex;align-items:center;justify-content:space-between;padding:9px 12px;border-radius:10px;border:1px solid var(--gray-100);background:var(--gray-50);}
.ab-left{display:flex;flex-direction:column;gap:1px;}
.ab-date{font-size:12px;font-weight:600;color:var(--gray-900);}
.ab-time{font-size:11px;color:var(--gray-400);}
.ab-badge{display:inline-flex;padding:2px 9px;border-radius:99px;font-size:10px;font-weight:700;}
.ab-badge.hadir {background:#D1FAE5;color:#065F46;}
.ab-badge.izin  {background:#DBEAFE;color:#1E3A8A;}
.ab-badge.sakit {background:#FEF3C7;color:#92400E;}
.ab-badge.alpha {background:#FEE2E2;color:#991B1B;}

/* ── KALENDER KEHADIRAN ── */
.absensi-stats-row{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:1.25rem;}
.absensi-stat-card{background:var(--gray-50);border:1.5px solid var(--gray-200);border-radius:14px;padding:14px 16px;display:flex;align-items:center;gap:12px;}
.absensi-stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.absensi-stat-val{font-size:24px;font-weight:800;line-height:1;}
.absensi-stat-lbl{font-size:11px;color:var(--gray-400);margin-top:2px;}
.absensi-stat-card.hadir .absensi-stat-icon{background:#D1FAE5;}
.absensi-stat-card.hadir .absensi-stat-val{color:var(--teal);}
.absensi-stat-card.izin  .absensi-stat-icon{background:#DBEAFE;}
.absensi-stat-card.izin  .absensi-stat-val{color:#2563EB;}
.cal-wrap{font-family:var(--font);}
.cal-nav{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;}
.cal-month-label{font-size:15px;font-weight:800;color:var(--gray-900);}
.cal-nav-btn{width:30px;height:30px;border:1.5px solid var(--gray-200);border-radius:8px;background:white;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--gray-600);transition:all 0.15s;font-size:14px;line-height:1;}
.cal-nav-btn:hover{background:var(--teal-light);border-color:var(--teal);color:var(--teal-dark);}
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;}
.cal-day-hdr{text-align:center;font-size:10px;font-weight:700;color:var(--gray-400);padding:4px 0 8px;text-transform:uppercase;letter-spacing:0.04em;}
.cal-day{position:relative;aspect-ratio:1;display:flex;align-items:center;justify-content:center;border-radius:50%;font-size:12px;font-weight:600;cursor:default;transition:background 0.15s;}
.cal-day.out-month{color:var(--gray-200);}
.cal-day.today{border:2px solid var(--teal);color:var(--teal-dark);}
.cal-day.hadir{background:var(--teal);color:white;}
.cal-day.izin{background:#DBEAFE;color:#1E3A8A;}
.cal-day.sakit{background:#FEF3C7;color:#92400E;}
.cal-day.alpha{background:#FEE2E2;color:#991B1B;}
.cal-day.weekend{color:var(--gray-300);}
.cal-day[data-tip]:hover::after{content:attr(data-tip);position:absolute;bottom:calc(100% + 6px);left:50%;transform:translateX(-50%);background:var(--navy);color:white;font-size:10px;white-space:nowrap;padding:4px 8px;border-radius:6px;z-index:10;pointer-events:none;}
.cal-legend{display:flex;gap:12px;margin-top:12px;flex-wrap:wrap;}
.cal-leg-item{display:flex;align-items:center;gap:5px;font-size:10px;color:var(--gray-600);}
.cal-leg-dot{width:11px;height:11px;border-radius:50%;}

/* Laporan list */
.lr-list{display:flex;flex-direction:column;gap:8px;}
.lr-item{padding:11px 14px;border-radius:12px;border:1px solid var(--gray-100);background:var(--gray-50);}
.lr-date{font-size:11px;color:var(--gray-400);margin-bottom:3px;}
.lr-judul{font-size:13px;font-weight:700;color:var(--gray-900);margin-bottom:4px;}
.lr-isi{font-size:12px;color:var(--gray-600);line-height:1.5;}

/* Empty state */
.empty-state{text-align:center;padding:2.5rem 1rem;color:var(--gray-400);font-size:13px;}
.empty-state svg{width:40px;height:40px;stroke:var(--gray-200);margin:0 auto 10px;display:block;}

/* Loading spinner */
.so-loading{display:flex;align-items:center;justify-content:center;padding:3rem;gap:10px;color:var(--gray-400);font-size:13px;}
.spinner{width:20px;height:20px;border:2.5px solid var(--gray-200);border-top-color:var(--teal);border-radius:50%;animation:spin 0.7s linear infinite;flex-shrink:0;}
@keyframes spin{to{transform:rotate(360deg);}}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}

/* Konfirmasi Selesai */
.btn-konfirmasi-selesai{
  width:100%;padding:13px;background:linear-gradient(135deg,#10B981,#059669);
  color:white;border:none;border-radius:12px;font-family:var(--font);
  font-size:13px;font-weight:700;cursor:pointer;transition:all 0.2s;
  display:flex;align-items:center;justify-content:center;gap:8px;
  box-shadow:0 4px 15px rgba(16,185,129,0.3);margin-top:1rem;
}
.btn-konfirmasi-selesai:hover{opacity:0.88;transform:translateY(-1px);}
.btn-konfirmasi-selesai:disabled{opacity:0.5;cursor:not-allowed;transform:none;}
.badge-selesai-panel{
  display:inline-flex;align-items:center;gap:6px;
  background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;
  border-radius:10px;padding:10px 16px;font-size:13px;font-weight:700;
  width:100%;justify-content:center;margin-top:1rem;
}
.konfirmasi-notif{background:linear-gradient(135deg,#FFFBEB,#FEF3C7);border:1.5px solid #FDE68A;border-radius:12px;padding:12px 16px;margin-top:1rem;}
.konfirmasi-notif-title{font-size:12.5px;font-weight:800;color:#92400E;display:flex;align-items:center;gap:6px;margin-bottom:4px;}
.konfirmasi-notif-sub{font-size:12px;color:#B45309;line-height:1.5;}
.nav-badge{display:inline-flex;align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 5px;border-radius:99px;background:#E24B4A;color:white;font-size:10px;font-weight:800;line-height:1;margin-left:auto;animation:badgePop 0.3s cubic-bezier(0.34,1.56,0.64,1) both;}
@keyframes badgePop{from{opacity:0;transform:scale(0.5);}to{opacity:1;transform:scale(1);}}
/* Banner verifikasi */
.banner-verifikasi{display:flex;align-items:center;gap:12px;background:linear-gradient(135deg,#FFFBEB,#FEF3C7);border:1.5px solid #FDE68A;border-radius:14px;padding:14px 18px;margin-bottom:1.25rem;animation:fadeUp 0.35s ease both;}
.banner-verifikasi-icon{width:38px;height:38px;background:#FDE68A;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.banner-verifikasi-icon svg{width:20px;height:20px;stroke:#92400E;}
.banner-verifikasi-text{flex:1;}
.banner-verifikasi-title{font-size:13px;font-weight:800;color:#92400E;margin-bottom:2px;}
.banner-verifikasi-sub{font-size:12px;color:#B45309;}
/* ── RESPONSIVE ── */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(15,31,46,0.5);backdrop-filter:blur(2px);z-index:99;opacity:0;transition:opacity 0.3s;}
.sidebar-overlay.open{display:block;opacity:1;}
.menu-btn{display:none;background:none;border:none;color:var(--gray-900);cursor:pointer;padding:6px;margin-right:12px;border-radius:6px;align-items:center;justify-content:center;}
.menu-btn:hover{background:var(--gray-100);}
@media (max-width:992px){
  .sidebar{transform:translateX(-100%);transition:transform 0.3s cubic-bezier(0.4,0,0.2,1);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .menu-btn{display:flex;}
  .topbar{padding:0 1.25rem;}
  .content{padding:1.5rem 1.25rem;}
  .cards-grid{grid-template-columns:1fr;}
}
@media (max-width:576px){
  .slideover{width:100%;max-width:100%;}
  .info-grid{grid-template-columns:1fr;}
  .stats-mini{grid-template-columns:1fr 1fr;}
  .absensi-stats-row{grid-template-columns:1fr;}
}
@media (min-width:993px){.menu-btn{display:none;}}
</style>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></div>
    <div><div class="brand-name">RSJ Tampan</div><div class="brand-sub">Unit Diklat</div></div>
  </div>
  <span class="sidebar-label">Menu</span>
  <a href="{{ route('pembimbing.dashboard') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    Dashboard
  </a>
  <a href="{{ route('pembimbing.peserta') }}" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
    Peserta Bimbingan
    @if($jumlahMenungguVerifikasi > 0)
      <span class="nav-badge" title="{{ $jumlahMenungguVerifikasi }} peserta menunggu verifikasi selesai">{{ $jumlahMenungguVerifikasi }}</span>
    @endif
  </a>
  <a href="{{ route('pembimbing.absensi') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Rekap Absensi
  </a>
  <a href="{{ route('pembimbing.daily-report') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    Daily Report
  </a>
  <div class="sidebar-footer">
    <div class="user-pill">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div class="user-info"><div class="user-name">{{ auth()->user()->name }}</div><div class="user-role">Pembimbing</div></div>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button type="submit" class="logout-btn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></button>
      </form>
    </div>
  </div>
</nav>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <div class="topbar-title">Peserta Bimbingan</div>
  </div>
  <div class="content">
    <div class="page-header">
      <div class="page-title">Daftar Peserta Bimbingan</div>
      <div class="page-sub">{{ $peserta->count() }} peserta — klik kartu untuk melihat detail lengkap</div>
    </div>
    <div class="cards-grid">
      @if($jumlahMenungguVerifikasi > 0)
      <div style="grid-column:1/-1;">
        <div class="banner-verifikasi">
          <div class="banner-verifikasi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
              <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
          </div>
          <div class="banner-verifikasi-text">
            <div class="banner-verifikasi-title">⏳ {{ $jumlahMenungguVerifikasi }} Peserta Menunggu Verifikasi Selesai</div>
            <div class="banner-verifikasi-sub">Peserta berikut telah menyelesaikan periode magang dan perlu dikonfirmasi. Klik kartu peserta → tab <strong>Info Magang</strong> untuk memverifikasi.</div>
          </div>
        </div>
      </div>
      @endif
      @forelse($peserta as $p)
      @php
        $statusPend   = $p->pendaftaran?->status;
        $tglSelesai   = \Carbon\Carbon::parse($p->tanggal_selesai)->toDateString();
        $tglMulai     = \Carbon\Carbon::parse($p->tanggal_mulai)->toDateString();
        $today        = now()->toDateString();
        $needVerif    = ($statusPend !== 'selesai' && $tglSelesai <= $today && $tglMulai <= $today);
      @endphp
      <div class="peserta-card {{ $needVerif ? 'need-verif' : '' }}" onclick="openDetail({{ $p->id }})" title="Klik untuk detail">
        @if($needVerif)
          <div class="verif-ribbon">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            Perlu Verifikasi
          </div>
        @endif
        <div class="pc-top">
          <div class="pc-avatar">{{ strtoupper(substr($p->nama, 0, 1)) }}</div>
          <div>
            <div class="pc-name">{{ $p->nama }}</div>
            <div class="pc-nim">NIM: {{ $p->nim }}</div>
          </div>
        </div>
        <div class="pc-row">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          {{ $p->asal }}
        </div>
        <div class="pc-row">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          {{ $p->divisi }}
        </div>
        <div class="pc-row">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }} – {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}
        </div>
        <div style="margin-top:12px;display:flex;align-items:center;justify-content:space-between;">
          @if($statusPend === 'selesai')
            <span class="badge badge-selesai">🎓 Selesai</span>
          @elseif($today < $tglMulai)
            <span class="badge badge-belum">⏳ Belum Mulai</span>
          @else
            <span class="badge badge-accepted">✓ Aktif</span>
          @endif
          <span style="font-size:11px;color:var(--teal);font-weight:600;">Klik untuk detail →</span>
        </div>
      </div>
      @empty
      <div style="grid-column:1/-1;text-align:center;color:var(--gray-400);padding:3rem;font-size:13px;">Belum ada peserta yang dibimbing</div>
      @endforelse
    </div>
  </div>
</div>

<!-- ── SLIDE OVER OVERLAY ── -->
<div class="slideover-overlay" id="soOverlay" onclick="closeDetail()"></div>

<!-- ── SLIDE OVER PANEL ── -->
<div class="slideover" id="soPanel">
  <!-- Header (dinamis via JS) -->
  <div class="so-header" id="soHeader">
    <div class="so-avatar" id="soAvatar"></div>
    <div class="so-header-info">
      <div class="so-name" id="soName">—</div>
      <div class="so-nim" id="soNim">—</div>
      <div class="so-chips" id="soChips"></div>
    </div>
    <button class="so-close" onclick="closeDetail()" aria-label="Tutup">×</button>
  </div>

  <!-- Tabs -->
  <div class="so-tabs">
    <button class="so-tab active" id="tab-profil"   onclick="switchTab('profil')">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
      Profil
    </button>
    <button class="so-tab" id="tab-magang"  onclick="switchTab('magang')">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
      Info Magang
    </button>
    <button class="so-tab" id="tab-absensi" onclick="switchTab('absensi')">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Kehadiran
    </button>
    <button class="so-tab" id="tab-laporan" onclick="switchTab('laporan')">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      Laporan
    </button>
  </div>

  <!-- Body -->
  <div class="so-body" id="soBody">
    <div class="so-loading" id="soLoading">
      <div class="spinner"></div> Memuat data...
    </div>

    <!-- TAB: PROFIL -->
    <div class="so-panel" id="panel-profil">
      <div class="so-section-title">Informasi Pribadi</div>
      <div class="info-grid">
        <div class="info-cell full">
          <div class="info-cell-label">Nama Lengkap</div>
          <div class="info-cell-value" id="d-nama">—</div>
        </div>
        <div class="info-cell">
          <div class="info-cell-label">NIM / NISN</div>
          <div class="info-cell-value" id="d-nim">—</div>
        </div>
        <div class="info-cell">
          <div class="info-cell-label">Email</div>
          <div class="info-cell-value" id="d-email" style="word-break:break-all;">—</div>
        </div>
        <div class="info-cell full">
          <div class="info-cell-label">Asal Institusi</div>
          <div class="info-cell-value" id="d-asal">—</div>
        </div>
        <div class="info-cell">
          <div class="info-cell-label">Jurusan / Prodi</div>
          <div class="info-cell-value" id="d-jurusan">—</div>
        </div>
        <div class="info-cell">
          <div class="info-cell-label">Unit Kerja</div>
          <div class="info-cell-value" id="d-divisi">—</div>
        </div>
      </div>
    </div>

    <!-- TAB: MAGANG -->
    <div class="so-panel" id="panel-magang">
      <div class="so-section-title">Detail Pelaksanaan Magang</div>
      <div class="info-grid">
        <div class="info-cell">
          <div class="info-cell-label">Tanggal Mulai</div>
          <div class="info-cell-value" id="d-tgl-mulai">—</div>
        </div>
        <div class="info-cell">
          <div class="info-cell-label">Tanggal Selesai</div>
          <div class="info-cell-value" id="d-tgl-selesai">—</div>
        </div>
        <div class="info-cell">
          <div class="info-cell-label">Tingkat Pendidikan</div>
          <div class="info-cell-value" id="d-tingkat">—</div>
        </div>
        <div class="info-cell">
          <div class="info-cell-label">Total Hari Kerja</div>
          <div class="info-cell-value" id="d-hk">—</div>
        </div>
        <div class="info-cell full">
          <div class="info-cell-label">Sisa Waktu Magang</div>
          <div class="info-cell-value" id="d-sisa" style="color:var(--teal-dark);">—</div>
        </div>
      </div>

      {{-- Notifikasi / Tombol Konfirmasi Selesai --}}
      <div id="konfirmasi-selesai-wrap"></div>

      <div class="so-section-title" style="margin-top:1rem;">Ringkasan Kehadiran</div>
      <div class="stats-mini">
        <div class="stat-mini hadir">
          <div class="stat-mini-val" id="d-stat-hadir">0</div>
          <div class="stat-mini-lbl">Hadir</div>
        </div>
        <div class="stat-mini izin">
          <div class="stat-mini-val" id="d-stat-izin">0</div>
          <div class="stat-mini-lbl">Izin/Sakit</div>
        </div>
        <div class="stat-mini alpha">
          <div class="stat-mini-val" id="d-stat-alpha">0</div>
          <div class="stat-mini-lbl">Alpha</div>
        </div>
        <div class="stat-mini laporan">
          <div class="stat-mini-val" id="d-stat-laporan">0</div>
          <div class="stat-mini-lbl">Laporan</div>
        </div>
      </div>
    </div>

    <!-- TAB: KEHADIRAN -->
    <div class="so-panel" id="panel-absensi">
      <!-- Kalender -->
      <div class="so-section-title">Kalender Kehadiran</div>
      <div class="cal-wrap">
        <div class="cal-nav">
          <button class="cal-nav-btn" id="calPrev" onclick="calNav(-1)" aria-label="Bulan sebelumnya">&#8249;</button>
          <div class="cal-month-label" id="calLabel">—</div>
          <button class="cal-nav-btn" id="calNext" onclick="calNav(1)" aria-label="Bulan berikutnya">&#8250;</button>
        </div>
        <div class="cal-grid" id="calGrid"></div>
        <div class="cal-legend">
          <div class="cal-leg-item"><div class="cal-leg-dot" style="background:var(--teal);"></div>Hadir</div>
          <div class="cal-leg-item"><div class="cal-leg-dot" style="background:#DBEAFE;"></div>Izin</div>
          <div class="cal-leg-item"><div class="cal-leg-dot" style="background:#FEF3C7;"></div>Sakit</div>
          <div class="cal-leg-item"><div class="cal-leg-dot" style="background:#FEE2E2;"></div>Alpha</div>
          <div class="cal-leg-item"><div class="cal-leg-dot" style="border:2px solid var(--teal);background:transparent;"></div>Hari Ini</div>
        </div>
      </div>
    </div>

    <!-- TAB: LAPORAN -->
    <div class="so-panel" id="panel-laporan">
      <div class="so-section-title">Daily Report <span style="font-size:10px;font-weight:500;color:var(--gray-400);">(10 terbaru)</span></div>
      <div class="lr-list" id="d-laporan-list">
        <div class="empty-state">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Belum ada laporan
        </div>
      </div>
    </div>

  </div><!-- /so-body -->
</div><!-- /slideover -->

<script>
const DETAIL_BASE_URL = '{{ url("/pembimbing/peserta") }}';
const CSRF = '{{ csrf_token() }}';

let currentTab = 'profil';

// ── Kalender Kehadiran ────────────────────────────────────────────────────────
let calData  = {};   // { 'YYYY-MM-DD': { status, waktu_masuk, waktu_keluar } }
let calYear  = new Date().getFullYear();
let calMonth = new Date().getMonth();

const BULAN_ID = ['Januari','Februari','Maret','April','Mei','Juni',
                  'Juli','Agustus','September','Oktober','November','Desember'];
const HARI_ID  = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];

function renderCal() {
  document.getElementById('calLabel').textContent = BULAN_ID[calMonth] + ' ' + calYear;
  const grid = document.getElementById('calGrid');
  if (!grid) return;

  const today    = new Date();
  const todayStr = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;

  // Header hari
  let html = HARI_ID.map(h => `<div class="cal-day-hdr">${h}</div>`).join('');

  const firstDay = new Date(calYear, calMonth, 1).getDay(); // 0=Sun
  const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();

  // Padding awal
  for (let i = 0; i < firstDay; i++) html += `<div class="cal-day out-month"></div>`;

  for (let d = 1; d <= daysInMonth; d++) {
    const mm  = String(calMonth + 1).padStart(2,'0');
    const dd  = String(d).padStart(2,'0');
    const key = `${calYear}-${mm}-${dd}`;
    const dow = new Date(calYear, calMonth, d).getDay(); // 0=Sun, 6=Sat
    const isWeekend = (dow === 0 || dow === 6);
    const isToday   = (key === todayStr);

    let cls = 'cal-day';
    let tip = '';

    if (calData[key]) {
      const s = calData[key].status;
      cls += ' ' + s;
      const wm = calData[key].waktu_masuk;
      const wk = calData[key].waktu_keluar;
      if (s === 'hadir') {
        tip = wm ? (wm + (wk ? '–' + wk : ' belum checkout')) : 'Hadir';
      } else if (s === 'izin')  { tip = 'Izin'; }
      else if (s === 'sakit') { tip = 'Sakit'; }
      else if (s === 'alpha') { tip = 'Alpha'; }
    } else if (isWeekend) {
      cls += ' weekend';
    }
    if (isToday) cls += ' today';

    html += `<div class="${cls}"${tip ? ` data-tip="${tip}"` : ''}>${d}</div>`;
  }

  // Padding akhir agar genap 7 kolom
  const totalCells = firstDay + daysInMonth;
  const remainder  = totalCells % 7;
  if (remainder > 0) {
    for (let i = 0; i < 7 - remainder; i++) html += `<div class="cal-day out-month"></div>`;
  }

  grid.innerHTML = html;
}

function calNav(dir) {
  calMonth += dir;
  if (calMonth > 11) { calMonth = 0; calYear++; }
  if (calMonth < 0)  { calMonth = 11; calYear--; }
  renderCal();
}



// ── Buka Detail ──────────────────────────────────────────────────────────────
function openDetail(pesertaId) {
  // Reset UI
  showLoading(true);
  switchTab('profil', false);
  document.getElementById('soOverlay').classList.add('open');
  document.getElementById('soPanel').classList.add('open');
  document.body.style.overflow = 'hidden';

  fetch(`${DETAIL_BASE_URL}/${pesertaId}/detail`, {
    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
  })
  .then(r => r.json())
  .then(d => {
    showLoading(false);
    populatePanel(d);
  })
  .catch(() => {
    showLoading(false);
    document.getElementById('soBody').innerHTML = '<div class="so-loading" style="color:#991B1B;">Gagal memuat data. Coba lagi.</div>';
  });
}

function closeDetail() {
  document.getElementById('soOverlay').classList.remove('open');
  document.getElementById('soPanel').classList.remove('open');
  document.body.style.overflow = '';
}

// Close on Escape
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeDetail(); });

// ── Populate ─────────────────────────────────────────────────────────────────
function populatePanel(d) {
  // Header
  document.getElementById('soAvatar').textContent = d.avatar_initial;
  document.getElementById('soName').textContent   = d.nama;
  document.getElementById('soNim').textContent    = 'NIM: ' + d.nim;
  document.getElementById('soChips').innerHTML    = `
    <span class="so-chip">🏢 ${d.divisi}</span>
    <span class="so-chip">🎓 ${d.asal}</span>
    ${d.status_pendaftaran === 'selesai'
      ? '<span class="so-chip" style="background:rgba(16,185,129,0.4);">✓ Selesai Magang</span>'
      : d.sisa_hari > 0
        ? `<span class="so-chip">⏳ ${d.sisa_hari} hari tersisa</span>`
        : '<span class="so-chip" style="background:rgba(16,185,129,0.35);">✓ Periode Berakhir</span>'}
  `;

  // Tab Profil
  document.getElementById('d-nama').textContent    = d.nama;
  document.getElementById('d-nim').textContent     = d.nim;
  document.getElementById('d-email').textContent   = d.email || '—';
  document.getElementById('d-asal').textContent    = d.asal;
  document.getElementById('d-jurusan').textContent = d.jurusan || '—';
  document.getElementById('d-divisi').textContent  = d.divisi;

  // Tab Magang
  document.getElementById('d-tgl-mulai').textContent   = d.tanggal_mulai;
  document.getElementById('d-tgl-selesai').textContent = d.tanggal_selesai;
  document.getElementById('d-tingkat').textContent     = d.tingkat_pendidikan || '—';
  document.getElementById('d-hk').textContent          = d.hari_kerja ? d.hari_kerja + ' hari' : '—';
  document.getElementById('d-sisa').textContent        = d.sisa_hari > 0 ? d.sisa_hari + ' hari lagi' : 'Periode magang telah selesai';

  // Stats mini
  document.getElementById('d-stat-hadir').textContent   = d.total_hadir;
  document.getElementById('d-stat-izin').textContent    = d.total_izin;
  document.getElementById('d-stat-alpha').textContent   = d.total_alpha;
  document.getElementById('d-stat-laporan').textContent = d.total_laporan;

  // Render konfirmasi selesai
  renderKonfirmasiSelesai(d);

  // Tab Kehadiran — siapkan data kalender
  calData = d.absensi_json || {};
  // Mulai dari bulan yang ada data terbaru, atau bulan saat ini
  const dates = Object.keys(calData).sort();
  const latestDate = dates.length ? new Date(dates[dates.length - 1]) : new Date();
  calYear  = latestDate.getFullYear();
  calMonth = latestDate.getMonth();
  renderCal();

  // Tab Laporan
  const lrList = document.getElementById('d-laporan-list');
  if (d.laporan && d.laporan.length > 0) {
    lrList.innerHTML = d.laporan.map(l => `
      <div class="lr-item">
        <div class="lr-date">${l.tanggal}</div>
        <div class="lr-judul">${escHtml(l.judul)}</div>
        <div class="lr-isi">${escHtml(l.isi)}</div>
      </div>
    `).join('');
  } else {
    lrList.innerHTML = `<div class="empty-state">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
      Belum ada laporan
    </div>`;
  }
}

// ── Tab Switching ─────────────────────────────────────────────────────────────
function switchTab(name, scroll = true) {
  currentTab = name;
  ['profil', 'magang', 'absensi', 'laporan'].forEach(t => {
    document.getElementById('tab-' + t)?.classList.toggle('active', t === name);
    document.getElementById('panel-' + t)?.classList.toggle('active', t === name);
  });
  if (scroll) document.getElementById('soBody').scrollTop = 0;
}

// ── Loading ───────────────────────────────────────────────────────────────────
function showLoading(show) {
  document.getElementById('soLoading').style.display = show ? 'flex' : 'none';
  ['panel-profil','panel-magang','panel-absensi','panel-laporan'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.style.display = show ? 'none' : '';
  });
  // Re-apply active tab display
  if (!show) {
    const active = document.getElementById('panel-' + currentTab);
    if (active) active.classList.add('active');
  }
}

// ── Helpers ───────────────────────────────────────────────────────────────────
function ucfirst(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }
function escHtml(s) {
  if (!s) return '';
  return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ── Konfirmasi Selesai ────────────────────────────────────────────────────────
let currentPesertaId = null;

function renderKonfirmasiSelesai(d) {
  const wrap = document.getElementById('konfirmasi-selesai-wrap');
  if (!wrap) return;

  currentPesertaId = d.peserta_id;

  if (d.status_pendaftaran === 'selesai') {
    wrap.innerHTML = `
      <div class="badge-selesai-panel">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Magang Telah Dikonfirmasi Selesai
      </div>`;
  } else if (d.bisa_konfirmasi) {
    wrap.innerHTML = `
      <div class="konfirmasi-notif">
        <div class="konfirmasi-notif-title">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          Peserta Telah Menyelesaikan Magang
        </div>
        <div class="konfirmasi-notif-sub">Peserta sudah melakukan check-out di hari terakhir. Klik tombol di bawah untuk mengkonfirmasi penyelesaian magang.</div>
      </div>
      <button class="btn-konfirmasi-selesai" id="btnKonfirmasiSelesai" onclick="konfirmasiSelesai(${d.peserta_id})">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Konfirmasi Selesai Magang
      </button>`;
  } else {
    wrap.innerHTML = '';
  }
}

function konfirmasiSelesai(pesertaId) {
  const btn = document.getElementById('btnKonfirmasiSelesai');
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span style="border:2px solid rgba(255,255,255,0.4);border-top-color:white;border-radius:50%;width:14px;height:14px;display:inline-block;animation:spin 0.6s linear infinite;vertical-align:middle;"></span> Memproses...';
  }

  fetch(`${DETAIL_BASE_URL}/${pesertaId}/selesai`, {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': CSRF
    }
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      const wrap = document.getElementById('konfirmasi-selesai-wrap');
      if (wrap) {
        wrap.innerHTML = `
          <div class="badge-selesai-panel">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Magang Telah Dikonfirmasi Selesai
          </div>`;
      }
      // Update chip di header
      document.getElementById('soChips').innerHTML = `
        <span class="so-chip" style="background:rgba(16,185,129,0.4);">✓ Selesai Magang</span>`;
      // Update sisa hari
      document.getElementById('d-sisa').textContent = 'Magang telah selesai';
      document.getElementById('d-sisa').style.color = '#065F46';
    } else {
      alert(data.message || 'Gagal mengkonfirmasi.');
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Konfirmasi Selesai Magang';
      }
    }
  })
  .catch(() => {
    alert('Koneksi gagal. Coba lagi.');
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Konfirmasi Selesai Magang';
    }
  });
}

function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
}
</script>
</body>
</html>
