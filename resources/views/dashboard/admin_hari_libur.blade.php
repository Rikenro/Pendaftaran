<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hari Libur — Admin RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
  --teal:#1D9E75;--teal-dark:#0F6E56;--teal-light:#E1F5EE;--teal-mid:#9FE1CB;
  --navy:#0f1f2e;--white:#fff;--gray-50:#f8fafb;--gray-100:#f0f2f4;
  --gray-200:#e2e6ea;--gray-400:#94a3b0;--gray-600:#5a6878;--gray-900:#0f1f2e;
  --red:#E24B4A;--yellow:#F59E0B;--green:#10B981;--font:'Plus Jakarta Sans',sans-serif;
}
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
.logout-btn{background:none;border:none;color:rgba(255,255,255,0.4);cursor:pointer;padding:4px;border-radius:6px;transition:all 0.15s;}
.logout-btn:hover{color:var(--red);background:rgba(226,75,74,0.15);}
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.topbar-title{font-size:18px;font-weight:700;color:var(--gray-900);}
.content{padding:2rem;flex:1;}
.page-header{margin-bottom:1.75rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
.page-title{font-size:22px;font-weight:800;color:var(--gray-900);}
.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}
.filters{display:flex;gap:10px;margin-bottom:1.25rem;flex-wrap:wrap;align-items:center;}
.filters input,.filters select{padding:8px 14px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;color:var(--gray-900);background:white;outline:none;transition:border-color 0.15s;}
.filters input:focus,.filters select:focus{border-color:var(--teal);}
.btn{padding:8px 16px;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;border:none;transition:all 0.15s;display:inline-flex;align-items:center;gap:6px;}
.btn-teal{background:var(--teal);color:white;}
.btn-teal:hover{background:var(--teal-dark);}
.btn-outline{background:white;border:1.5px solid var(--gray-200);color:var(--gray-600);}
.btn-outline:hover{border-color:var(--teal);color:var(--teal);}
.btn-danger{background:#FEE2E2;color:#991B1B;border:none;}
.btn-danger:hover{background:#FECACA;}
.card{background:white;border:1px solid var(--gray-200);border-radius:16px;overflow:hidden;}
table{width:100%;border-collapse:collapse;}
th{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.04em;padding:10px 14px;text-align:left;border-bottom:1px solid var(--gray-100);background:var(--gray-50);}
td{font-size:13px;color:var(--gray-900);padding:11px 14px;border-bottom:1px solid var(--gray-100);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:var(--gray-50);}
.alert{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:1.5rem;}
.alert-success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}
.alert-error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}
.paginate{display:flex;gap:6px;justify-content:center;padding:1.25rem;flex-wrap:wrap;}
.paginate a,.paginate span{padding:6px 14px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;border:1px solid var(--gray-200);color:var(--gray-600);display:inline-flex;align-items:center;}
.paginate .active-page{background:var(--teal);color:white;border-color:var(--teal);}
.paginate .disabled{opacity:0.4;pointer-events:none;}
/* MODAL */
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);backdrop-filter:blur(3px);z-index:200;align-items:center;justify-content:center;}
.modal-bg.open{display:flex;}
.modal{background:white;border-radius:20px;padding:2rem;width:480px;max-width:94vw;box-shadow:0 24px 60px rgba(0,0,0,0.2);}
.modal-header{display:flex;align-items:center;gap:12px;margin-bottom:1.5rem;}
.modal-icon{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.modal-icon.green{background:var(--teal-light);}
.modal-icon.yellow{background:#FEF3C7;}
.modal-icon.red{background:#FEE2E2;}
.modal-title{font-size:16px;font-weight:700;color:var(--gray-900);}
.modal-sub{font-size:12px;color:var(--gray-400);margin-top:2px;}
.field{display:flex;flex-direction:column;gap:5px;margin-bottom:1rem;}
.field label{font-size:12px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.04em;}
.field input,.field select,.field textarea{padding:9px 12px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;outline:none;transition:border-color 0.15s;width:100%;}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--teal);}
.modal-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:1.5rem;}
.btn-secondary{background:white;border:1.5px solid var(--gray-200);color:var(--gray-600);font-family:var(--font);font-size:13px;font-weight:600;padding:8px 16px;border-radius:9px;cursor:pointer;}
.btn-secondary:hover{border-color:var(--gray-400);}
/* STAT MINI */
.stat-row{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:1.5rem;}
.stat-card{background:white;border:1px solid var(--gray-200);border-radius:14px;padding:1.1rem 1.25rem;display:flex;align-items:center;gap:12px;}
.stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.stat-icon.teal{background:var(--teal-light);}
.stat-icon.blue{background:#EFF6FF;}
.stat-icon.orange{background:#FFF7ED;}
.stat-num{font-size:22px;font-weight:800;color:var(--gray-900);}
.stat-label{font-size:12px;color:var(--gray-400);margin-top:1px;}
/* MONTH BADGE */
.month-badge{display:inline-flex;align-items:center;gap:5px;background:var(--teal-light);color:var(--teal-dark);padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}
/* Import hint */
.import-hint{background:#F0FDF4;border:1px solid #BBF7D0;border-radius:12px;padding:14px 16px;display:flex;align-items:flex-start;gap:10px;margin-bottom:1.25rem;font-size:13px;color:#166534;}
.import-hint svg{flex-shrink:0;margin-top:1px;}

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
  .content{padding:1rem;}
  .page-header{flex-direction:column;align-items:flex-start;}
  .page-title{font-size:18px;}
  .stat-row{grid-template-columns:1fr;}
  .filters{flex-direction:column;}
  .filters input,.filters select,.btn{width:100%;}
  .table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;}
  table{min-width:500px;}
}
</style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<nav class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
    </div>
    <div><div class="brand-name">RSJ Tampan</div><div class="brand-sub">Unit Diklat</div></div>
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
  <a href="{{ route('admin.pembayaran') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
    Pembayaran
  </a>
  <a href="{{ route('admin.hari-libur') }}" class="nav-item active">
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
      <div class="user-info"><div class="user-name">{{ auth()->user()->name }}</div><div class="user-role">Administrator</div></div>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button type="submit" class="logout-btn" title="Logout">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        </button>
      </form>
    </div>
  </div>
</nav>

<div class="main">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:10px;">
      <button class="hamburger" onclick="openSidebar()" aria-label="Buka Menu">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <div class="topbar-title">Manajemen Hari Libur</div>
    </div>
  </div>
  <div class="content">

    @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">✗ {{ session('error') }}</div>@endif

    <div class="page-header">
      <div>
        <div class="page-title">Data Hari Libur Nasional</div>
        <div class="page-sub">Hari libur ini digunakan untuk menghitung hari kerja peserta magang</div>
      </div>
      <button class="btn btn-teal" onclick="openTambah()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Hari Libur
      </button>
    </div>

    {{-- STAT MINI --}}
    <div class="stat-row">
      <div class="stat-card">
        <div class="stat-icon teal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="16" y1="2" x2="16" y2="6"/></svg>
        </div>
        <div>
          <div class="stat-num">{{ $totalTahunIni }}</div>
          <div class="stat-label">Total Libur Tahun {{ $tahunFilter ?? date('Y') }}</div>
        </div>
      </div>
    </div>

    <div class="import-hint">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#166534" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <span>Data hari libur yang ditambahkan di sini akan <strong>langsung memengaruhi</strong> perhitungan hari kerja dan estimasi biaya magang peserta.</span>
    </div>

    {{-- FILTER TAHUN --}}
    <form method="GET" action="{{ route('admin.hari-libur') }}" class="filters">
      <select name="tahun" onchange="this.form.submit()">
        @foreach($daftarTahun as $t)
          <option value="{{ $t }}" {{ $tahunFilter == $t ? 'selected' : '' }}>Tahun {{ $t }}</option>
        @endforeach
      </select>
      <select name="bulan" onchange="this.form.submit()">
        <option value="">Semua Bulan</option>
        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bIdx => $bNama)
          <option value="{{ $bIdx+1 }}" {{ request('bulan') == $bIdx+1 ? 'selected' : '' }}>{{ $bNama }}</option>
        @endforeach
      </select>
      <input type="text" name="search" placeholder="Cari keterangan..." value="{{ request('search') }}">
      @if(request('search') || request('bulan'))
        <a href="{{ route('admin.hari-libur', ['tahun' => $tahunFilter]) }}" class="btn btn-outline" style="text-decoration:none;">Reset</a>
      @endif
    </form>

    <div class="card">
      <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Tanggal</th>
            <th>Hari</th>
            <th>Bulan</th>
            <th>Keterangan</th>
            <th style="text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @php
            $namaBulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            $namaHari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
          @endphp
          @forelse($hariLibur as $i => $hl)
          <tr>
            <td style="color:var(--gray-400);font-size:12px;">{{ $hariLibur->firstItem() + $i }}</td>
            <td>
              <div style="font-weight:700;font-size:14px;">{{ \Carbon\Carbon::parse($hl->tanggal)->format('d') }}</div>
              <div style="font-size:11px;color:var(--gray-400);">{{ \Carbon\Carbon::parse($hl->tanggal)->format('Y') }}</div>
            </td>
            <td>
              @php $dayOfWeek = \Carbon\Carbon::parse($hl->tanggal)->dayOfWeek; @endphp
              <span style="font-size:12px;font-weight:600;color:{{ in_array($dayOfWeek,[0,6]) ? 'var(--red)' : 'var(--gray-900)' }}">
                {{ $namaHari[$dayOfWeek] }}
              </span>
            </td>
            <td>
              <span class="month-badge">{{ $namaBulan[\Carbon\Carbon::parse($hl->tanggal)->month] }}</span>
            </td>
            <td>{{ $hl->keterangan }}</td>
            <td style="text-align:center;">
              <div style="display:flex;gap:6px;justify-content:center;">
                <button onclick="openEdit({{ $hl->id }}, '{{ $hl->tanggal->format('Y-m-d') }}', '{{ addslashes($hl->keterangan) }}')"
                  class="btn btn-outline" style="padding:5px 12px;font-size:12px;">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                  Edit
                </button>
                <button onclick="openHapus({{ $hl->id }}, '{{ \Carbon\Carbon::parse($hl->tanggal)->format('d M Y') }}', '{{ addslashes($hl->keterangan) }}')"
                  class="btn btn-danger" style="padding:5px 12px;font-size:12px;">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                  Hapus
                </button>
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" style="text-align:center;color:var(--gray-400);padding:3rem;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--gray-200)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 8px;display:block"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Tidak ada hari libur untuk filter yang dipilih
          </td></tr>
          @endforelse
        </tbody>
      </table>
      </div><!-- /.table-scroll -->
      @if($hariLibur->hasPages())
        <div class="paginate">
          @if($hariLibur->onFirstPage())
            <span class="disabled">&#8592; Prev</span>
          @else
            <a href="{{ $hariLibur->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}">&#8592; Prev</a>
          @endif
          @foreach($hariLibur->getUrlRange(1, $hariLibur->lastPage()) as $page => $url)
            @if($page == $hariLibur->currentPage())
              <span class="active-page">{{ $page }}</span>
            @else
              <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}">{{ $page }}</a>
            @endif
          @endforeach
          @if($hariLibur->hasMorePages())
            <a href="{{ $hariLibur->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}">Next &#8594;</a>
          @else
            <span class="disabled">Next &#8594;</span>
          @endif
        </div>
      @endif
    </div>
  </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal-bg" id="modalTambah">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-icon green">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      </div>
      <div>
        <div class="modal-title">Tambah Hari Libur</div>
        <div class="modal-sub">Masukkan tanggal dan keterangan hari libur</div>
      </div>
    </div>
    <form method="POST" action="{{ route('admin.hari-libur.store') }}">
      @csrf
      <div class="field">
        <label>Tanggal <span style="color:var(--red)">*</span></label>
        <input type="date" name="tanggal" required>
      </div>
      <div class="field">
        <label>Keterangan <span style="color:var(--red)">*</span></label>
        <input type="text" name="keterangan" placeholder="Contoh: Hari Raya Idul Fitri" required maxlength="255">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary" onclick="closeModal('modalTambah')">Batal</button>
        <button type="submit" class="btn btn-teal">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-bg" id="modalEdit">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-icon yellow">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#92400E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
      </div>
      <div>
        <div class="modal-title">Edit Hari Libur</div>
        <div class="modal-sub">Perbarui data hari libur yang dipilih</div>
      </div>
    </div>
    <form method="POST" id="editForm" action="">
      @csrf
      @method('PUT')
      <div class="field">
        <label>Tanggal <span style="color:var(--red)">*</span></label>
        <input type="date" name="tanggal" id="editTanggal" required>
      </div>
      <div class="field">
        <label>Keterangan <span style="color:var(--red)">*</span></label>
        <input type="text" name="keterangan" id="editKeterangan" placeholder="Keterangan hari libur" required maxlength="255">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-secondary" onclick="closeModal('modalEdit')">Batal</button>
        <button type="submit" class="btn btn-teal">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Perbarui
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal-bg" id="modalHapus">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-icon red">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
      </div>
      <div>
        <div class="modal-title">Hapus Hari Libur</div>
        <div class="modal-sub" id="hapusSub">Yakin menghapus data ini?</div>
      </div>
    </div>
    <p style="font-size:13px;color:var(--gray-600);background:var(--gray-50);border-radius:10px;padding:12px 14px;">
      ⚠️ Menghapus hari libur akan mempengaruhi perhitungan hari kerja peserta yang periodenya mencakup tanggal ini.
    </p>
    <form method="POST" id="hapusForm" action="">
      @csrf
      @method('DELETE')
      <div class="modal-footer">
        <button type="button" class="btn-secondary" onclick="closeModal('modalHapus')">Batal</button>
        <button type="submit" class="btn" style="background:var(--red);color:white;">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>
          Ya, Hapus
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
function openTambah() { document.getElementById('modalTambah').classList.add('open'); }

function openEdit(id, tanggal, keterangan) {
  document.getElementById('editTanggal').value = tanggal;
  document.getElementById('editKeterangan').value = keterangan;
  document.getElementById('editForm').action = '/admin/hari-libur/' + id;
  document.getElementById('modalEdit').classList.add('open');
}

function openHapus(id, tanggalFmt, keterangan) {
  document.getElementById('hapusSub').textContent = tanggalFmt + ' — ' + keterangan;
  document.getElementById('hapusForm').action = '/admin/hari-libur/' + id;
  document.getElementById('modalHapus').classList.add('open');
}

function closeModal(id) { document.getElementById(id).classList.remove('open'); }

// Tutup modal klik backdrop
['modalTambah','modalEdit','modalHapus'].forEach(id => {
  document.getElementById(id).addEventListener('click', function(e) {
    if (e.target === this) closeModal(id);
  });
});
</script>
</body>
</html>
