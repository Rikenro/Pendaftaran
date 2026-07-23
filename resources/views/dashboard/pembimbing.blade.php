<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Pembimbing — RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--teal:#1D9E75;--teal-dark:#0F6E56;--teal-light:#E1F5EE;--teal-mid:#9FE1CB;--navy:#0f1f2e;--white:#fff;--gray-50:#f8fafb;--gray-100:#f0f2f4;--gray-200:#e2e6ea;--gray-400:#94a3b0;--gray-600:#5a6878;--gray-900:#0f1f2e;--red:#E24B4A;--font:'Plus Jakarta Sans',sans-serif;}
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
.main{margin-left:260px;flex:1;flex-direction:column;display:flex;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.topbar-title{font-size:18px;font-weight:700;}
.topbar-date{font-size:13px;color:var(--gray-400);}
.content{padding:2rem;flex:1;}
.page-header{margin-bottom:1.75rem;}
.page-title{font-size:22px;font-weight:800;}
.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}
.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.75rem;}
.stat-card{background:white;border:1px solid var(--gray-200);border-radius:16px;padding:1.25rem;display:flex;flex-direction:column;gap:8px;animation:fadeUp 0.4s ease both;}
.stat-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;}
.stat-icon.teal{background:var(--teal-light);}
.stat-icon.blue{background:#DBEAFE;}
.stat-icon.purple{background:#EDE9FE;}
.stat-icon svg{width:18px;height:18px;}
.stat-value{font-size:28px;font-weight:800;}
.stat-label{font-size:12px;color:var(--gray-400);font-weight:500;}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.card{background:white;border:1px solid var(--gray-200);border-radius:16px;padding:1.5rem;animation:fadeUp 0.45s ease both;}
.card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;}
.card-title{font-size:15px;font-weight:700;}
.card-link{font-size:12px;color:var(--teal);font-weight:600;text-decoration:none;}
.peserta-list{display:flex;flex-direction:column;gap:10px;}
.peserta-item{display:flex;align-items:center;gap:12px;padding:10px;border-radius:12px;border:1px solid var(--gray-100);background:var(--gray-50);}
.peserta-avatar{width:38px;height:38px;border-radius:50%;background:var(--teal-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--teal-dark);font-size:14px;flex-shrink:0;}
.peserta-name{font-size:13px;font-weight:600;}
.peserta-meta{font-size:11px;color:var(--gray-400);}
table{width:100%;border-collapse:collapse;}
th{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.04em;padding:8px 12px;text-align:left;border-bottom:1px solid var(--gray-100);}
td{font-size:13px;color:var(--gray-900);padding:10px 12px;border-bottom:1px solid var(--gray-100);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}
.badge-hadir{background:#D1FAE5;color:#065F46;}
.badge-izin{background:#DBEAFE;color:#1E3A8A;}
.badge-alpha{background:#FEE2E2;color:#991B1B;}
.badge-belum{background:var(--gray-100);color:var(--gray-600);}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
/* ── RESPONSIVE ── */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(15,31,46,0.5);backdrop-filter:blur(2px);z-index:99;opacity:0;transition:opacity 0.3s;}
.sidebar-overlay.open{display:block;opacity:1;}
.menu-btn{display:none;background:none;border:none;color:var(--gray-900);cursor:pointer;padding:6px;margin-right:12px;border-radius:6px;align-items:center;justify-content:center;}
.menu-btn:hover{background:var(--gray-100);}
.nav-badge{display:inline-flex;align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 5px;border-radius:99px;background:#E24B4A;color:white;font-size:10px;font-weight:800;line-height:1;margin-left:auto;animation:badgePop 0.3s cubic-bezier(0.34,1.56,0.64,1) both;}
@keyframes badgePop{from{opacity:0;transform:scale(0.5);}to{opacity:1;transform:scale(1);}}
@media (max-width:992px){
  .sidebar{transform:translateX(-100%);transition:transform 0.3s cubic-bezier(0.4,0,0.2,1);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .menu-btn{display:flex;}
  .stats-grid{grid-template-columns:1fr;gap:12px;}
  .grid2{grid-template-columns:1fr;gap:12px;}
  .topbar{padding:0 1.25rem;}
  .content{padding:1.5rem 1.25rem;}
  .card{padding:1.25rem;}
  .table-responsive{overflow-x:auto;margin:0 -1.25rem;padding:0 1.25rem;}
}
@media (min-width:993px){.menu-btn{display:none;}}
</style>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<nav class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></div>
    <div><div class="brand-name">RSJ Tampan</div><div class="brand-sub">Unit Diklat</div></div>
  </div>
  <span class="sidebar-label">Menu</span>
  <a href="{{ route('pembimbing.dashboard') }}" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    Dashboard
  </a>
  <a href="{{ route('pembimbing.peserta') }}" class="nav-item">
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
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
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
  <div class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <div class="topbar-title">Dashboard Pembimbing</div>
    <div class="topbar-date">{{ now()->isoFormat('dddd, D MMMM Y') }}</div>
  </div>
  <div class="content">
    <div class="page-header">
      <div class="page-title">Selamat datang, {{ $pembimbing ? $pembimbing->nama : auth()->user()->name }} 👋</div>
      <div class="page-sub">Unit: {{ $pembimbing ? $pembimbing->unit_kerja : '—' }}</div>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon teal"><svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <div class="stat-value">{{ $stats['total_peserta'] }}</div>
        <div class="stat-label">Total Peserta Bimbingan</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue"><svg viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
        <div class="stat-value">{{ $stats['hadir_hari_ini'] }}</div>
        <div class="stat-label">Hadir Hari Ini</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon purple"><svg viewBox="0 0 24 24" fill="none" stroke="#7C3AED" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
        <div class="stat-value">{{ $stats['laporan_bulan'] }}</div>
        <div class="stat-label">Laporan Bulan Ini</div>
      </div>
    </div>

    <div class="grid2">
      <!-- Daftar Peserta -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">Peserta Bimbingan Saya</div>
          <a href="{{ route('pembimbing.peserta') }}" class="card-link">Lihat Semua →</a>
        </div>
        <div class="peserta-list">
          @forelse($pesertaList->take(5) as $p)
          <div class="peserta-item">
            <div class="peserta-avatar">{{ strtoupper(substr($p->nama, 0, 1)) }}</div>
            <div>
              <div class="peserta-name">{{ $p->nama }}</div>
              <div class="peserta-meta">{{ $p->nim }} · {{ $p->divisi }}</div>
            </div>
          </div>
          @empty
          <p style="font-size:13px;color:var(--gray-400);text-align:center;padding:1rem;">Belum ada peserta yang dibimbing</p>
          @endforelse
        </div>
      </div>

      <!-- Absensi Hari Ini -->
      <div class="card">
        <div class="card-header">
          <div class="card-title">Absensi Hari Ini</div>
          </div>
        <div class="table-responsive">
        <table>
          <thead><tr><th>Nama</th><th>Masuk</th><th>Keluar</th><th>Status</th></tr></thead>
          <tbody>
            @forelse($absensiHariIni as $ab)
            <tr>
              <td style="font-weight:600;">{{ $ab->peserta->nama ?? '—' }}</td>
              <td>{{ $ab->waktu_masuk ? substr($ab->waktu_masuk, 0, 5) : '—' }}</td>
              <td>{{ $ab->waktu_keluar ? substr($ab->waktu_keluar, 0, 5) : '—' }}</td>
              <td><span class="badge badge-{{ $ab->status }}">{{ ucfirst($ab->status) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:var(--gray-400);padding:1.5rem;">Belum ada yang absen</td></tr>
            @endforelse
          </tbody>
        </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
}
</script>
</body>
</html>
