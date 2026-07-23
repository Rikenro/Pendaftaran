<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — RSJ Tampan</title>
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

/* SIDEBAR */
.sidebar {
  width: 260px; min-height: 100vh; background: var(--navy);
  display: flex; flex-direction: column; position: fixed; top: 0; left: 0; z-index: 100;
}
.sidebar-brand {
  padding: 1.5rem 1.25rem; display: flex; align-items: center; gap: 10px;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}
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

/* MAIN */
.main { margin-left: 260px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

/* TOPBAR */
.topbar { background: white; border-bottom: 1px solid var(--gray-200); padding: 0 2rem; height: 64px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; }
.topbar-title { font-size: 18px; font-weight: 700; color: var(--gray-900); }
.topbar-right { display: flex; align-items: center; gap: 12px; }
.topbar-date { font-size: 13px; color: var(--gray-400); }

/* CONTENT */
.content { padding: 2rem; flex: 1; }
.page-header { margin-bottom: 1.75rem; }
.page-title { font-size: 22px; font-weight: 800; color: var(--gray-900); }
.page-sub { font-size: 13px; color: var(--gray-400); margin-top: 3px; }

/* STATS GRID */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.75rem; }
.stat-card { background: white; border: 1px solid var(--gray-200); border-radius: 16px; padding: 1.25rem; display: flex; flex-direction: column; gap: 8px; animation: fadeUp 0.4s ease both; }
.stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
.stat-icon.teal { background: var(--teal-light); }
.stat-icon.yellow { background: #FEF3C7; }
.stat-icon.green { background: #D1FAE5; }
.stat-icon.red { background: #FEE2E2; }
.stat-icon svg { width: 18px; height: 18px; }
.stat-value { font-size: 28px; font-weight: 800; color: var(--gray-900); }
.stat-label { font-size: 12px; color: var(--gray-400); font-weight: 500; }

/* CARD */
.card { background: white; border: 1px solid var(--gray-200); border-radius: 16px; padding: 1.5rem; animation: fadeUp 0.45s ease both; }
.card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; }
.card-title { font-size: 15px; font-weight: 700; color: var(--gray-900); }
.card-link { font-size: 12px; color: var(--teal); font-weight: 600; text-decoration: none; }
.card-link:hover { color: var(--teal-dark); }

/* TABLE */
table { width: 100%; border-collapse: collapse; }
th { font-size: 11px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.04em; padding: 8px 12px; text-align: left; border-bottom: 1px solid var(--gray-100); }
td { font-size: 13px; color: var(--gray-900); padding: 10px 12px; border-bottom: 1px solid var(--gray-100); vertical-align: middle; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: var(--gray-50); }

/* BADGE */
.badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; }
.badge-pending  { background: #FEF3C7; color: #92400E; }
.badge-accepted { background: #D1FAE5; color: #065F46; }
.badge-rejected { background: #FEE2E2; color: #991B1B; }

/* GRID 2 */
.grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

/* ALERT */
.alert { padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 500; margin-bottom: 1.5rem; }
.alert-success { background: #D1FAE5; color: #065F46; border: 1px solid #A7F3D0; }
.alert-error { background: #FEE2E2; color: #991B1B; border: 1px solid #FECACA; }

@keyframes fadeUp { from { opacity:0; transform: translateY(12px); } to { opacity:1; transform: translateY(0); } }

/* SIDEBAR OVERLAY */
.sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:99; }
.sidebar-overlay.open { display:block; }

/* HAMBURGER */
.hamburger { display:none; background:none; border:none; cursor:pointer; padding:6px; border-radius:8px; color:var(--gray-900); }
.hamburger:hover { background:var(--gray-100); }
.hamburger svg { width:22px; height:22px; display:block; }

/* RESPONSIVE */
@media (max-width: 768px) {
  body { display:block; }
  .sidebar { transform: translateX(-100%); transition: transform 0.25s ease; z-index:200; }
  .sidebar.open { transform: translateX(0); }
  .main { margin-left: 0; }
  .topbar { padding: 0 1rem; }
  .hamburger { display:flex; }
  .content { padding: 1rem; }
  .stats-grid { grid-template-columns: repeat(2, 1fr) !important; }
  .grid2 { grid-template-columns: 1fr !important; }
  .page-title { font-size: 18px; }
  .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
  table { min-width: 600px; }
  .topbar-date { display:none; }
}
@media (max-width: 480px) {
  .stats-grid { grid-template-columns: 1fr !important; }
}
</style>
</head>
<body>

<!-- SIDEBAR OVERLAY -->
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
  <a href="{{ route('admin.dashboard') }}" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    Dashboard
  </a>
  <a href="{{ route('admin.pendaftar') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    Data Pendaftar
  </a>
  <a href="{{ route('admin.pembayaran') }}" class="nav-item">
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
      <button class="hamburger" id="hamburgerBtn" onclick="openSidebar()" aria-label="Buka Menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-title">Dashboard Admin</div>
    </div>
    <div class="topbar-right">
      <span class="topbar-date">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
    </div>
  </div>

  <div class="content">

    @if(session('success'))
      <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif

    <div class="page-header">
      <div class="page-title">Selamat datang, {{ auth()->user()->name }} 👋</div>
      <div class="page-sub">Berikut ringkasan data sistem magang RSJ Tampan</div>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon teal">
          <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-value">{{ $stats['total_pendaftar'] }}</div>
        <div class="stat-label">Total Pendaftar</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon yellow">
          <svg viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
        <div class="stat-value">{{ $stats['pending'] }}</div>
        <div class="stat-label">Menunggu Review</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green">
          <svg viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div class="stat-value">{{ $stats['diterima'] }}</div>
        <div class="stat-label">Diterima</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon red">
          <svg viewBox="0 0 24 24" fill="none" stroke="#E24B4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </div>
        <div class="stat-value">{{ $stats['ditolak'] }}</div>
        <div class="stat-label">Ditolak</div>
      </div>
    </div>

    {{-- Payment Stats Row --}}
    <div class="stats-grid" style="margin-bottom:1.75rem;">
      <div class="stat-card" style="border-left:3px solid #F59E0B;">
        <div class="stat-icon yellow">
          <svg viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
        </div>
        <div class="stat-value">{{ $stats['menunggu_pembayaran'] }}</div>
        <div class="stat-label">Menunggu Pembayaran</div>
      </div>
      <div class="stat-card" style="border-left:3px solid #10B981;">
        <div class="stat-icon green">
          <svg viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <div class="stat-value">{{ $stats['sudah_dibayar'] }}</div>
        <div class="stat-label">Sudah Dibayar</div>
      </div>
      <div class="stat-card" style="border-left:3px solid #1D9E75;grid-column:span 2;">
        <div class="stat-icon teal">
          <svg viewBox="0 0 24 24" fill="none" stroke="#1D9E75" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
        <div class="stat-label">Total Pendapatan Pembayaran</div>
      </div>
    </div>

    <!-- TABLE: PENDAFTAR TERBARU -->
    <div class="card">
      <div class="card-header">
        <div class="card-title">Pendaftar Terbaru</div>
        <a href="{{ route('admin.pendaftar') }}" class="card-link">Lihat Semua →</a>
      </div>
      <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>Nama</th><th>NIM</th><th>Asal</th><th>Divisi</th><th>Daftar</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendaftarTerbaru as $p)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $p->nama }}</div>
              <div style="font-size:11px;color:var(--gray-400);">{{ $p->email }}</div>
            </td>
            <td>{{ $p->nim }}</td>
            <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $p->asal }}</td>
            <td>{{ $p->divisi }}</td>
            <td style="color:var(--gray-400);font-size:12px;">{{ $p->created_at->format('d M Y') }}</td>
            <td>
              <span class="badge {{ $p->status === 'accepted' ? 'badge-accepted' : ($p->status === 'rejected' ? 'badge-rejected' : 'badge-pending') }}">
                {{ $p->status === 'accepted' ? 'Diterima' : ($p->status === 'rejected' ? 'Ditolak' : 'Pending') }}
              </span>
            </td>
            <td>
              @if($p->status === 'pending')
              <div style="display:flex;gap:6px;">
                <form method="POST" action="{{ route('admin.terima', $p->id) }}" style="display:inline;">
                  @csrf
                  <button type="submit" style="padding:4px 10px;background:#D1FAE5;border:none;border-radius:6px;color:#065F46;font-size:11px;font-weight:700;cursor:pointer;font-family:inherit;" onclick="return confirm('Terima pendaftaran {{ $p->nama }}?')">Terima</button>
                </form>
                <button onclick="openTolakModalDash({{ $p->id }}, '{{ addslashes($p->nama) }}')" style="padding:4px 10px;background:#FEE2E2;border:none;border-radius:6px;color:#991B1B;font-size:11px;font-weight:700;cursor:pointer;font-family:inherit;">Tolak</button>
              </div>
              @else
              <span style="font-size:12px;color:var(--gray-400);">{{ $p->status === 'accepted' ? '✓ Diterima' : '✗ Ditolak' }}</span>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="7" style="text-align:center;color:var(--gray-400);padding:2rem;">Belum ada data pendaftar</td></tr>
          @endforelse
        </tbody>
      </table>
      </div><!-- /.table-scroll -->
    </div>

  </div>
</div>

</body>

<!-- MODAL TOLAK (Dashboard Admin) -->
<div style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:200;align-items:center;justify-content:center;" id="tolakModalDash">
  <div style="background:white;border-radius:20px;padding:1.75rem;width:480px;max-width:90vw;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:1rem;">
      <div style="width:36px;height:36px;background:#FEE2E2;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
      <div>
        <div style="font-size:16px;font-weight:700;color:var(--gray-900);margin-bottom:2px;">Tolak Pendaftaran</div>
        <div style="font-size:12px;color:var(--gray-400);">Peserta: <strong id="tolakNamaDash"></strong></div>
      </div>
    </div>
    <p style="font-size:13px;color:var(--gray-600);margin-bottom:1rem;">Anda akan menolak pendaftaran peserta ini. Masukkan alasan penolakan agar peserta dapat mengetahui alasannya.</p>
    <form method="POST" id="tolakFormDash" action="">
      @csrf
      <div style="display:flex;flex-direction:column;gap:5px;margin-bottom:1rem;">
        <label style="font-size:12px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.04em;">Alasan Penolakan <span style="color:var(--gray-400);font-weight:400;text-transform:none;">(opsional)</span></label>
        <textarea name="alasan_penolakan" id="tolakAlasanDash" rows="4" placeholder="Contoh: Kuota divisi sudah penuh, atau dokumen tidak lengkap..." style="padding:9px 12px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;outline:none;resize:vertical;width:100%;color:var(--gray-900);transition:border-color 0.15s;" onfocus="this.style.borderColor='#E24B4A'" onblur="this.style.borderColor='#e2e6ea'"></textarea>
        <div style="font-size:11px;color:var(--gray-400);">Alasan ini akan tersimpan dan dapat dilihat peserta melalui halaman tracking.</div>
      </div>
      <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:1.25rem;">
        <button type="button" onclick="closeTolakModalDash()" style="padding:8px 16px;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;border:1.5px solid var(--gray-200);background:white;color:var(--gray-600);">Batal</button>
        <button type="submit" onclick="return confirm('Yakin ingin menolak pendaftaran ini?')" style="padding:8px 18px;background:#E24B4A;color:white;border:none;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          Tolak Pendaftaran
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openSidebar() {
  document.querySelector('.sidebar').classList.add('open');
  document.getElementById('sidebarOverlay').classList.add('open');
}
function closeSidebar() {
  document.querySelector('.sidebar').classList.remove('open');
  document.getElementById('sidebarOverlay').classList.remove('open');
}
function openTolakModalDash(id, nama) {
  document.getElementById('tolakNamaDash').textContent = nama;
  document.getElementById('tolakAlasanDash').value = '';
  document.getElementById('tolakFormDash').action = '/admin/tolak/' + id;
  var m = document.getElementById('tolakModalDash');
  m.style.display = 'flex';
}
function closeTolakModalDash() {
  document.getElementById('tolakModalDash').style.display = 'none';
}
document.getElementById('tolakModalDash').addEventListener('click', function(e) {
  if (e.target === this) closeTolakModalDash();
});
</script>
</body>
</html>
