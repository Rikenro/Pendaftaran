<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen Pembayaran — RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --teal: #1D9E75; --teal-dark: #0F6E56; --teal-light: #E1F5EE; --teal-mid: #9FE1CB;
  --navy: #0f1f2e; --white: #fff; --gray-50: #f8fafb; --gray-100: #f0f2f4;
  --gray-200: #e2e6ea; --gray-400: #94a3b0; --gray-600: #5a6878; --gray-900: #0f1f2e;
  --red: #E24B4A; --yellow: #F59E0B; --green: #10B981; --font: 'Plus Jakarta Sans', sans-serif;
}
body { font-family: var(--font); background: #f0faf6; color: var(--gray-900); min-height: 100vh; display: flex; }
.sidebar { width: 260px; min-height: 100vh; background: var(--navy); display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 100; }
.sidebar-brand { padding: 1.5rem 1.25rem; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid rgba(255,255,255,0.1); }
.brand-icon { width: 38px; height: 38px; background: var(--teal); border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.brand-icon svg { width: 20px; height: 20px; }
.brand-name { font-size: 14px; font-weight: 700; color: white; }
.brand-sub { font-size: 11px; color: rgba(255,255,255,0.4); }
.sidebar-label { font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.3); letter-spacing: 0.1em; text-transform: uppercase; padding: 1.25rem 1.25rem 0.5rem; }
.nav-item { display: flex; align-items: center; gap: 10px; padding: 10px 1.25rem; font-size: 13.5px; font-weight: 500; color: rgba(255,255,255,0.6); text-decoration: none; transition: all 0.15s; border-radius: 8px; margin: 1px 8px; }
.nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); color: white; }
.nav-item.active { background: var(--teal); color: white; }
.nav-item svg { width: 17px; height: 17px; flex-shrink: 0; }
.sidebar-footer { margin-top: auto; padding: 1rem; border-top: 1px solid rgba(255,255,255,0.1); }
.user-pill { display: flex; align-items: center; gap: 10px; padding: 10px; border-radius: 10px; background: rgba(255,255,255,0.06); }
.user-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--teal); display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; color: white; flex-shrink: 0; }
.user-info { flex: 1; min-width: 0; }
.user-name { font-size: 13px; font-weight: 600; color: white; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.user-role { font-size: 11px; color: rgba(255,255,255,0.4); }
.logout-btn { background: none; border: none; color: rgba(255,255,255,0.4); cursor: pointer; padding: 4px; border-radius: 6px; transition: all 0.15s; }
.logout-btn:hover { color: var(--red); background: rgba(226,75,74,0.15); }
.main { margin-left: 260px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
.topbar { background: white; border-bottom: 1px solid var(--gray-200); padding: 0 2rem; height: 64px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
.topbar-title { font-size: 18px; font-weight: 700; color: var(--gray-900); }
.content { padding: 2rem; flex: 1; }
.page-header { margin-bottom: 1.75rem; display: flex; align-items: flex-end; justify-content: space-between; }
.page-title { font-size: 22px; font-weight: 800; color: var(--gray-900); }
.page-sub { font-size: 13px; color: var(--gray-400); margin-top: 3px; }
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.75rem; }
.stat-card { background: white; border: 1px solid var(--gray-200); border-radius: 16px; padding: 1.25rem; display: flex; flex-direction: column; gap: 8px; }
.stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
.stat-icon.teal { background: var(--teal-light); }
.stat-icon.yellow { background: #FEF3C7; }
.stat-icon.green { background: #D1FAE5; }
.stat-icon.red { background: #FEE2E2; }
.stat-icon svg { width: 18px; height: 18px; }
.stat-value { font-size: 26px; font-weight: 800; color: var(--gray-900); }
.stat-label { font-size: 12px; color: var(--gray-400); font-weight: 500; }
.card { background: white; border: 1px solid var(--gray-200); border-radius: 16px; overflow: hidden; }
.card-header { padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--gray-100); }
.card-title { font-size: 15px; font-weight: 700; color: var(--gray-900); }
.filter-bar { display: flex; gap: 10px; align-items: center; }
.filter-bar input, .filter-bar select { padding: 8px 12px; border: 1.5px solid var(--gray-200); border-radius: 10px; font-family: var(--font); font-size: 13px; background: var(--gray-50); color: var(--gray-900); outline: none; }
.filter-bar input:focus, .filter-bar select:focus { border-color: var(--teal); }
.filter-bar button { padding: 8px 16px; background: var(--teal); color: white; border: none; border-radius: 10px; font-family: var(--font); font-size: 13px; font-weight: 600; cursor: pointer; }
table { width: 100%; border-collapse: collapse; }
th { font-size: 11px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.04em; padding: 10px 16px; text-align: left; border-bottom: 1px solid var(--gray-100); background: var(--gray-50); }
td { font-size: 13px; color: var(--gray-900); padding: 12px 16px; border-bottom: 1px solid var(--gray-100); vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #f8fffe; }
.badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 11px; border-radius: 99px; font-size: 11px; font-weight: 700; }
.badge-paid { background: #D1FAE5; color: #065F46; }
.badge-pending { background: #FEF3C7; color: #92400E; }
.badge-failed { background: #FEE2E2; color: #991B1B; }
.badge-cancelled { background: var(--gray-100); color: var(--gray-600); }
.badge-rejected { background: #FEE2E2; color: #991B1B; }
.btn-konfirmasi { padding: 6px 14px; background: linear-gradient(135deg, var(--teal), #0ea5e9); color: white; border: none; border-radius: 8px; font-family: var(--font); font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.15s; }
.btn-konfirmasi:hover { opacity: 0.85; transform: translateY(-1px); }
.btn-tolak { padding: 6px 14px; background: #FEE2E2; color: #991B1B; border: none; border-radius: 8px; font-family: var(--font); font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.15s; margin-top: 4px; }
.btn-tolak:hover { background: #FECACA; }
.btn-bukti { padding: 5px 12px; background: var(--gray-100); color: var(--gray-600); border: none; border-radius: 8px; font-family: var(--font); font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: all 0.15s; }
.btn-bukti:hover { background: var(--teal-light); color: var(--teal-dark); }
/* MODAL TOLAK */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);backdrop-filter:blur(3px);z-index:500;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal-box{background:white;border-radius:20px;padding:2rem;width:460px;max-width:92vw;}
.modal-box-title{font-size:16px;font-weight:800;margin-bottom:4px;}
.modal-box-sub{font-size:13px;color:var(--gray-600);margin-bottom:1.25rem;}
.modal-field label{font-size:11px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.04em;display:block;margin-bottom:5px;}
.modal-field textarea{width:100%;padding:10px 12px;border:1.5px solid var(--gray-200);border-radius:10px;font-family:var(--font);font-size:13px;resize:vertical;min-height:90px;outline:none;}
.modal-field textarea:focus{border-color:var(--red);}
.alert { padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; margin-bottom: 1.5rem; }
.alert-success { background: #D1FAE5; color: #065F46; border: 1px solid #A7F3D0; }
.alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }
.empty-state { text-align: center; padding: 4rem 2rem; color: var(--gray-400); }
.empty-state svg { width: 48px; height: 48px; margin-bottom: 1rem; stroke: var(--gray-200); }

/* PAGINATION */
.pagination-wrap { padding: 1rem 1.5rem; border-top: 1px solid var(--gray-100); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.pg-info { font-size: 12px; color: var(--gray-400); }
.pg-btns { display: flex; gap: 4px; flex-wrap: wrap; }
.pg-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 8px; border-radius: 8px; font-family: var(--font); font-size: 13px; font-weight: 600; text-decoration: none; border: 1.5px solid var(--gray-200); color: var(--gray-600); background: white; cursor: pointer; transition: all 0.15s; }
.pg-btn:hover { background: var(--teal-light); border-color: var(--teal); color: var(--teal-dark); }
.pg-btn.active { background: var(--teal); border-color: var(--teal); color: white; }
.pg-btn.disabled { opacity: 0.4; pointer-events: none; }
.pg-btn svg { width: 14px; height: 14px; stroke: currentColor; stroke-width: 2.5; }

/* RESPONSIVE */
@media (max-width: 900px) {
  .stats-grid { grid-template-columns: repeat(2, 1fr); }
  .card-header { flex-direction: column; align-items: flex-start; gap: 10px; }
  .filter-bar { flex-wrap: wrap; }
  .filter-bar input, .filter-bar select { flex: 1; min-width: 120px; }
  .content { padding: 1.25rem; }
  .table-wrap { overflow-x: auto; }
}
/* SIDEBAR OVERLAY */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:99;}
.sidebar-overlay.open{display:block;}
/* HAMBURGER */
.hamburger{display:none;background:none;border:none;cursor:pointer;padding:6px;border-radius:8px;color:var(--gray-900);}
.hamburger:hover{background:var(--gray-100);}
.hamburger svg{width:22px;height:22px;display:block;}
@media(max-width:768px){
  body{display:block;}
  .sidebar{transform:translateX(-100%);transition:transform 0.25s ease;z-index:200;}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .topbar{padding:0 1rem;}
  .hamburger{display:flex;}
  .stats-grid{grid-template-columns:repeat(2,1fr)!important;}
  .page-title{font-size:18px;}
  .pagination-wrap{flex-direction:column;align-items:flex-start;}
}
@media(max-width:480px){
  .stats-grid{grid-template-columns:1fr!important;}
}
</style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
      </svg>
    </div>
    <div>
      <div class="brand-name">RSJ Tampan</div>
      <div class="brand-sub">Unit Diklat</div>
    </div>
  </div>

  <span class="sidebar-label">Menu Utama</span>
  <a href="{{ route('admin.dashboard') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    Dashboard
  </a>
  <a href="{{ route('admin.pendaftar') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    Data Pendaftar
  </a>
  <a href="{{ route('admin.pembayaran') }}" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
    Pembayaran
  </a>
  <a href="{{ route('admin.hari-libur') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Hari Libur
  </a>
  <a href="{{ route('admin.akun') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
    Kelola Akun
  </a>

  <div class="sidebar-footer">
    <div class="user-pill">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div class="user-info">
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role">Administrator</div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn" title="Logout">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </button>
      </form>
    </div>
  </div>
</nav>

<!-- MAIN -->
<div class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:10px;">
      <button class="hamburger" onclick="openSidebar()" aria-label="Buka Menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-title">Manajemen Pembayaran</div>
    </div>
  </div>

  <div class="content">

    @if(session('success'))
      <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    <!-- STATS -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon teal">
          <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </div>
        <div class="stat-value">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Transaksi</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon yellow">
          <svg viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-label">Menunggu Konfirmasi</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">
          <svg viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div class="stat-value">{{ $stats['paid'] }}</div>
        <div class="stat-label">Sudah Dibayar</div>
      </div>
      <div class="stat-card" style="border-left:3px solid var(--teal);">
        <div class="stat-icon teal">
          <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="stat-value" style="font-size:18px;">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan</div>
      </div>
    </div>

    <!-- TABLE -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">Daftar Pembayaran Magang</div>
        <form method="GET" action="{{ route('admin.pembayaran') }}" class="filter-bar">
          <input type="text" name="search" placeholder="Cari nama / NIM…" value="{{ request('search') }}">
          <select name="status">
            <option value="">Semua Status</option>
            <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Menunggu</option>
            <option value="paid"      {{ request('status') === 'paid'      ? 'selected' : '' }}>Dibayar</option>
            <option value="failed"    {{ request('status') === 'failed'    ? 'selected' : '' }}>Gagal</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
          </select>
          <button type="submit">Filter</button>
        </form>
      </div>

      <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Pendaftar</th>
            <th>Periode Magang</th>
            <th>Hari Kerja</th>
            <th>Nominal</th>
            <th>Metode</th>
            <th>Status</th>
            <th>Bukti</th>
            <th>Tanggal Bayar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pembayaran as $i => $p)
          <tr>
            <td style="color:var(--gray-400);font-size:12px;">{{ $pembayaran->firstItem() + $i }}</td>
            <td>
              <div style="font-weight:700;">{{ $p->pendaftaran->nama ?? '-' }}</div>
              <div style="font-size:11px;color:var(--gray-400);">NIM: {{ $p->pendaftaran->nim ?? '-' }}</div>
              <div style="font-size:11px;color:var(--gray-400);">{{ $p->pendaftaran->email ?? '-' }}</div>
            </td>
            <td style="font-size:12px;">
              @if($p->pendaftaran)
                {{ \Carbon\Carbon::parse($p->pendaftaran->tanggal_mulai)->format('d M Y') }}
                <span style="color:var(--gray-400);">—</span>
                {{ \Carbon\Carbon::parse($p->pendaftaran->tanggal_selesai)->format('d M Y') }}
              @endif
            </td>
            <td style="text-align:center;font-weight:700;color:var(--teal-dark);">
              {{ $p->pendaftaran->hari_kerja ?? '—' }}
            </td>
            <td style="font-weight:700;">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
            <td style="font-size:12px;color:var(--gray-400);">
              {{ $p->payment_type ? ucfirst(str_replace('_', ' ', $p->payment_type)) : '—' }}
            </td>
            <td>
              <span class="badge badge-{{ $p->status }}">
                @if($p->status === 'paid') ✓ Dibayar
                @elseif($p->status === 'pending') ⏳ Menunggu
                @elseif($p->status === 'rejected') ✗ Ditolak
                @elseif($p->status === 'failed') ✗ Gagal
                @else Dibatalkan
                @endif
              </span>
            </td>
            <td>
              @if($p->bukti_pembayaran)
                <a href="{{ asset('storage/' . $p->bukti_pembayaran) }}" target="_blank" class="btn-bukti">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  Lihat
                </a>
              @elseif($p->status === 'rejected')
                <span style="font-size:11px;color:#991B1B;font-weight:600;">— Dihapus —</span>
              @else
                <span style="font-size:12px;color:var(--gray-400);">—</span>
              @endif
            </td>
            <td style="font-size:12px;color:var(--gray-400);">
              {{ $p->paid_at ? $p->paid_at->format('d M Y H:i') : '—' }}
            </td>
            <td>
              @if(!$p->isPaid())
                <div style="display:flex;flex-direction:column;gap:4px;">
                  @if($p->bukti_pembayaran)
                    {{-- Ada bukti: bisa konfirmasi atau tolak --}}
                    <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $p->id) }}" style="margin:0;">
                      @csrf
                      <button type="submit" class="btn-konfirmasi" onclick="return confirm('Konfirmasi pembayaran atas nama {{ $p->pendaftaran->nama ?? '' }}?')" style="width:100%;">
                        ✓ Konfirmasi
                      </button>
                    </form>
                    <button class="btn-tolak" onclick="openTolakModal({{ $p->id }}, '{{ addslashes($p->pendaftaran->nama ?? '') }}')">
                      ✗ Tolak Bukti
                    </button>
                  @elseif($p->status === 'rejected')
                    {{-- Sudah ditolak, tampilkan catatan --}}
                    <div style="font-size:11px;color:#991B1B;font-weight:600;margin-bottom:2px;">✗ Ditolak</div>
                    <div style="font-size:11px;color:var(--gray-600);max-width:140px;">{{ Str::limit($p->rejection_note, 60) }}</div>
                  @else
                    <span style="font-size:12px;color:var(--gray-400);">Menunggu bukti</span>
                  @endif
                </div>
              @else
                <span style="font-size:12px;color:#10B981;font-weight:600;">✓ Lunas</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" class="empty-state">
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
              <div>Belum ada data pembayaran</div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
      </div>

      @if($pembayaran->hasPages())
      <div class="pagination-wrap">
        <span class="pg-info">
          Menampilkan {{ $pembayaran->firstItem() }}–{{ $pembayaran->lastItem() }} dari {{ $pembayaran->total() }} data
        </span>
        <div class="pg-btns">
          {{-- Prev --}}
          @if($pembayaran->onFirstPage())
            <span class="pg-btn disabled">
              <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </span>
          @else
            <a href="{{ $pembayaran->previousPageUrl() }}" class="pg-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
          @endif

          {{-- Pages --}}
          @foreach($pembayaran->getUrlRange(1, $pembayaran->lastPage()) as $page => $url)
            @if($page == $pembayaran->currentPage())
              <span class="pg-btn active">{{ $page }}</span>
            @else
              <a href="{{ $url }}" class="pg-btn">{{ $page }}</a>
            @endif
          @endforeach

          {{-- Next --}}
          @if($pembayaran->hasMorePages())
            <a href="{{ $pembayaran->nextPageUrl() }}" class="pg-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
          @else
            <span class="pg-btn disabled">
              <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </span>
          @endif
        </div>
      </div>
      @endif
    </div>

  </div>
</div>

{{-- MODAL TOLAK BUKTI --}}
<div class="modal-overlay" id="tolakModal">
  <div class="modal-box">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:1.25rem;">
      <div style="width:40px;height:40px;background:#FEE2E2;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
      <div>
        <div class="modal-box-title">Tolak Bukti Pembayaran</div>
        <div class="modal-box-sub" id="tolakNamaSub">Peserta: —</div>
      </div>
    </div>
    <p style="font-size:13px;color:var(--gray-600);background:#FEF2F2;border-radius:10px;padding:12px 14px;margin-bottom:1rem;">
      ⚠️ Setelah ditolak, bukti pembayaran akan dihapus dan peserta akan mendapat notifikasi untuk mengirim ulang.
    </p>
    <form method="POST" id="tolakForm" action="">
      @csrf
      <div class="modal-field" style="margin-bottom:1rem;">
        <label>Alasan Penolakan <span style="color:var(--red)">*</span></label>
        <textarea name="rejection_note" id="tolakNote" placeholder="Contoh: Bukti tidak terbaca / salah rekening / jumlah tidak sesuai..." required maxlength="500"></textarea>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px;">
        <button type="button" style="padding:8px 18px;background:white;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;" onclick="closeTolakModal()">Batal</button>
        <button type="submit" style="padding:8px 18px;background:var(--red);color:white;border:none;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;">
          ✗ Tolak & Beritahu Peserta
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openSidebar(){
  document.querySelector('.sidebar').classList.add('open');
  document.getElementById('sidebarOverlay').classList.add('open');
}
function closeSidebar(){
  document.querySelector('.sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
}
function openTolakModal(id, nama) {
  document.getElementById('tolakNamaSub').textContent = 'Peserta: ' + nama;
  document.getElementById('tolakForm').action = '/admin/pembayaran/' + id + '/tolak';
  document.getElementById('tolakNote').value = '';
  document.getElementById('tolakModal').classList.add('open');
}
function closeTolakModal() {
  document.getElementById('tolakModal').classList.remove('open');
}
document.getElementById('tolakModal').addEventListener('click', function(e) {
  if (e.target === this) closeTolakModal();
});
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeTolakModal(); });
</script>
</body>
</html>
