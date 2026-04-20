<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Peserta Bimbingan — RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--teal:#1D9E75;--teal-dark:#0F6E56;--teal-light:#E1F5EE;--navy:#0f1f2e;--white:#fff;--gray-50:#f8fafb;--gray-100:#f0f2f4;--gray-200:#e2e6ea;--gray-400:#94a3b0;--gray-600:#5a6878;--gray-900:#0f1f2e;--red:#E24B4A;--font:'Plus Jakarta Sans',sans-serif;}
body{font-family:var(--font);background:#f0faf6;color:var(--gray-900);min-height:100vh;display:flex;}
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
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;}
.topbar-title{font-size:18px;font-weight:700;}
.content{padding:2rem;flex:1;}
.page-header{margin-bottom:1.75rem;}
.page-title{font-size:22px;font-weight:800;}
.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}
.cards-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1rem;}
.peserta-card{background:white;border:1px solid var(--gray-200);border-radius:16px;padding:1.25rem;transition:border-color 0.15s;animation:fadeUp 0.35s ease both;}
.peserta-card:hover{border-color:var(--teal-mid);box-shadow:0 4px 16px rgba(29,158,117,0.08);}
.pc-top{display:flex;align-items:center;gap:12px;margin-bottom:1rem;}
.pc-avatar{width:44px;height:44px;border-radius:50%;background:var(--teal-light);display:flex;align-items:center;justify-content:center;font-weight:800;color:var(--teal-dark);font-size:16px;flex-shrink:0;}
.pc-name{font-size:14px;font-weight:700;}
.pc-nim{font-size:11px;color:var(--gray-400);}
.pc-row{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--gray-600);margin-top:4px;}
.pc-row svg{width:13px;height:13px;stroke:var(--gray-400);flex-shrink:0;}
.badge{display:inline-flex;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}
.badge-accepted{background:#D1FAE5;color:#065F46;}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
</style>
</head>
<body>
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
<div class="main">
  <div class="topbar"><div class="topbar-title">Peserta Bimbingan</div></div>
  <div class="content">
    <div class="page-header">
      <div class="page-title">Daftar Peserta Bimbingan</div>
      <div class="page-sub">{{ $peserta->count() }} peserta terdaftar dalam bimbingan Anda</div>
    </div>
    <div class="cards-grid">
      @forelse($peserta as $p)
      <div class="peserta-card">
        <div class="pc-top">
          <div class="pc-avatar">{{ strtoupper(substr($p->nama, 0, 1)) }}</div>
          <div>
            <div class="pc-name">{{ $p->nama }}</div>
            <div class="pc-nim">NIM: {{ $p->nim }}</div>
          </div>
        </div>
        <div class="pc-row"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> {{ $p->asal }}</div>
        <div class="pc-row"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg> {{ $p->divisi }}</div>
        <div class="pc-row"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M Y') }} – {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}
        </div>
        <div style="margin-top:10px;"><span class="badge badge-accepted">Diterima</span></div>
      </div>
      @empty
      <div style="grid-column:1/-1;text-align:center;color:var(--gray-400);padding:3rem;font-size:13px;">Belum ada peserta yang dibimbing</div>
      @endforelse
    </div>
  </div>
</div>
</body>
</html>
