<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pendaftar — Admin RSJ Tampan</title>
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
.page-header{margin-bottom:1.75rem;}
.page-title{font-size:22px;font-weight:800;color:var(--gray-900);}
.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}
.filters{display:flex;gap:10px;margin-bottom:1.25rem;flex-wrap:wrap;align-items:center;}
.filters input,.filters select{padding:8px 14px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;color:var(--gray-900);background:white;outline:none;transition:border-color 0.15s;}
.filters input:focus,.filters select:focus{border-color:var(--teal);}
.btn{padding:8px 16px;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;border:none;transition:all 0.15s;}
.btn-teal{background:var(--teal);color:white;}
.btn-teal:hover{background:var(--teal-dark);}
.card{background:white;border:1px solid var(--gray-200);border-radius:16px;overflow:hidden;}
table{width:100%;border-collapse:collapse;}
th{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.04em;padding:10px 14px;text-align:left;border-bottom:1px solid var(--gray-100);background:var(--gray-50);}
td{font-size:13px;color:var(--gray-900);padding:11px 14px;border-bottom:1px solid var(--gray-100);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:var(--gray-50);}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}
.badge-pending{background:#FEF3C7;color:#92400E;}
.badge-accepted{background:#D1FAE5;color:#065F46;}
.badge-rejected{background:#FEE2E2;color:#991B1B;}
.badge-selesai{background:#EDE9FE;color:#5B21B6;}
.alert{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:1.5rem;}
.alert-success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}
.alert-error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}
.modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:200;align-items:center;justify-content:center;}
.modal-bg.open{display:flex;}
.modal{background:white;border-radius:20px;padding:1.75rem;width:460px;max-width:90vw;}
.modal-title{font-size:16px;font-weight:700;color:var(--gray-900);margin-bottom:1rem;}
.field{display:flex;flex-direction:column;gap:5px;margin-bottom:1rem;}
.field label{font-size:12px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.04em;}
.field select,.field input{padding:9px 12px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;outline:none;}
.field select:focus{border-color:var(--teal);}
.modal-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:1.25rem;}
.btn-secondary{background:white;border:1.5px solid var(--gray-200);color:var(--gray-600);}
.paginate{display:flex;gap:6px;justify-content:center;padding:1.25rem;flex-wrap:wrap;}
.paginate a,.paginate span{padding:6px 14px;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none;border:1px solid var(--gray-200);color:var(--gray-600);display:inline-flex;align-items:center;}
.paginate .active-page{background:var(--teal);color:white;border-color:var(--teal);}
.paginate .disabled{opacity:0.4;pointer-events:none;}

/* SIDEBAR OVERLAY */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:99;}
.sidebar-overlay.open{display:block;}
/* HAMBURGER */
.hamburger{display:none;background:none;border:none;cursor:pointer;padding:6px;border-radius:8px;color:var(--gray-900);}
.hamburger:hover{background:var(--gray-100);}
.hamburger svg{width:22px;height:22px;display:block;}
/* RESPONSIVE */
@media(max-width:768px){
  body{display:block;}
  .sidebar{transform:translateX(-100%);transition:transform 0.25s ease;z-index:200;}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .topbar{padding:0 1rem;}
  .hamburger{display:flex;}
  .content{padding:1rem;}
  .page-title{font-size:18px;}
  .filters{flex-direction:column;align-items:stretch;}
  .filters input,.filters select,.btn{width:100%;}
  .table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;}
  table{min-width:700px;}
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
  <a href="{{ route('admin.pendaftar') }}" class="nav-item active">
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
      <div class="topbar-title">Data Pendaftar</div>
    </div>
  </div>
  <div class="content">
    @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">✗ {{ session('error') }}</div>@endif

    <div class="page-header">
      <div class="page-title">Manajemen Pendaftar</div>
      <div class="page-sub">Review dan kelola lamaran peserta magang</div>
    </div>

    <!-- FILTERS -->
    <form method="GET" action="{{ route('admin.pendaftar') }}" class="filters">
      <input type="text" name="search" placeholder="Cari nama, NIM, atau email..." value="{{ request('search') }}">
      <select name="status">
        <option value="">Semua Status</option>
        <option value="pending"   {{ request('status')=='pending'   ? 'selected' : '' }}>Pending</option>
        <option value="accepted"  {{ request('status')=='accepted'  ? 'selected' : '' }}>Diterima</option>
        <option value="rejected"  {{ request('status')=='rejected'  ? 'selected' : '' }}>Ditolak</option>
        <option value="selesai"   {{ request('status')=='selesai'   ? 'selected' : '' }}>Selesai</option>
      </select>
      <button type="submit" class="btn btn-teal">Filter</button>
    </form>

    <div class="card">
      <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>#</th><th>Nama & Email</th><th>NIM</th><th>Asal / Jurusan</th>
            <th>Divisi</th><th>Periode</th><th>Surat Pengantar</th><th>KTM / KTP</th><th>Status</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendaftaran as $i => $p)
          <tr>
            <td style="color:var(--gray-400);font-size:12px;">{{ $pendaftaran->firstItem() + $i }}</td>
            <td>
              <div style="font-weight:600;">{{ $p->nama }}</div>
              <div style="font-size:11px;color:var(--gray-400);">{{ $p->email }}</div>
            </td>
            <td>{{ $p->nim }}</td>
            <td>
              <div>{{ $p->asal }}</div>
              <div style="font-size:11px;color:var(--gray-400);">{{ $p->jurusan }}</div>
            </td>
            <td>{{ $p->divisi }}</td>
            <td style="font-size:12px;color:var(--gray-400);">
              {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d M') }} –
              {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d M Y') }}
            </td>
            <td>
              {{-- SURAT PENGANTAR --}}
              @php $spPaths = array_filter(array_map('trim', explode(',', $p->dokumen_path ?? ''))); @endphp
              @if(count($spPaths))
                <div style="display:flex;flex-direction:column;gap:3px;">
                  @foreach(array_values($spPaths) as $k => $path)
                  <a href="{{ route('admin.pendaftar.dokumen', $p->id) }}?file={{ $k }}"
                     target="_blank" rel="noopener"
                     style="display:inline-flex;align-items:center;gap:4px;padding:3px 9px;background:#E0F2FE;border-radius:6px;font-size:11px;font-weight:700;color:#0369A1;text-decoration:none;white-space:nowrap;">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    SP-{{ $k+1 }}
                  </a>
                  @endforeach
                </div>
              @else
                <span style="font-size:11px;color:var(--gray-400);">—</span>
              @endif
            </td>
            <td>
              {{-- KTM / KTP --}}
              @php $ktmPaths = array_filter(array_map('trim', explode(',', $p->ktm_ktp_path ?? ''))); @endphp
              @if(count($ktmPaths))
                <div style="display:flex;flex-direction:column;gap:3px;">
                  @foreach(array_values($ktmPaths) as $k => $path)
                  <a href="{{ route('admin.pendaftar.ktm-ktp', $p->id) }}?file={{ $k }}"
                     target="_blank" rel="noopener"
                     style="display:inline-flex;align-items:center;gap:4px;padding:3px 9px;background:#F0FDF4;border-radius:6px;font-size:11px;font-weight:700;color:#166534;text-decoration:none;white-space:nowrap;">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    KTM-{{ $k+1 }}
                  </a>
                  @endforeach
                </div>
              @else
                <span style="font-size:11px;color:var(--gray-400);">—</span>
              @endif
            </td>
            <td>
              @php
                $badgeClass = match($p->status) {
                  'accepted' => 'badge-accepted',
                  'rejected' => 'badge-rejected',
                  'selesai'  => 'badge-selesai',
                  default    => 'badge-pending',
                };
                $badgeLabel = match($p->status) {
                  'accepted' => 'Diterima',
                  'rejected' => 'Ditolak',
                  'selesai'  => 'Selesai',
                  default    => 'Pending',
                };
              @endphp
              <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
            </td>
            <td>
              @if($p->status === 'pending')
              <div style="display:flex;gap:5px;flex-wrap:wrap;">
                <button onclick="openModal({{ $p->id }}, '{{ addslashes($p->nama) }}')" style="padding:4px 10px;background:#D1FAE5;border:none;border-radius:6px;color:#065F46;font-size:11px;font-weight:700;cursor:pointer;font-family:inherit;">Terima</button>
                <button onclick="openTolakModal({{ $p->id }}, '{{ addslashes($p->nama) }}')" style="padding:4px 10px;background:#FEE2E2;border:none;border-radius:6px;color:#991B1B;font-size:11px;font-weight:700;cursor:pointer;font-family:inherit;">Tolak</button>
              </div>
              @elseif($p->status === 'selesai')
                <div style="display:flex;align-items:center;gap:5px;">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#5B21B6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                  <span style="font-size:11px;color:#5B21B6;font-weight:600;">Magang Selesai</span>
                </div>
              @elseif($p->status === 'accepted')
                @if($p->peserta && $p->peserta->pembimbing)
                  <div style="display:flex;gap:5px;align-items:center;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span style="font-size:11px;color:#065F46;font-weight:600;">{{ $p->peserta->pembimbing->nama }}</span>
                  </div>
                @elseif($p->peserta)
                  <button onclick="openSetPembimbing({{ $p->peserta->id }}, '{{ addslashes($p->nama) }}')"
                    style="padding:4px 10px;background:#FEF3C7;border:none;border-radius:6px;color:#92400E;font-size:11px;font-weight:700;cursor:pointer;font-family:inherit;display:inline-flex;align-items:center;gap:4px;"
                    title="Belum ada pembimbing — klik untuk menetapkan">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    Set Pembimbing
                  </button>
                @else
                  <span style="font-size:11px;color:var(--gray-400);">—</span>
                @endif
              @else
                <span style="font-size:12px;color:var(--gray-400);">—</span>
              @endif
            </td>
          </tr>
          @empty
          <tr><td colspan="10" style="text-align:center;color:var(--gray-400);padding:2.5rem;">Tidak ada data yang sesuai</td></tr>
          @endforelse
        </tbody>
      </table>
      </div><!-- /.table-scroll -->
      @if($pendaftaran->hasPages())
        <div class="paginate">
          {{-- Prev --}}
          @if($pendaftaran->onFirstPage())
            <span class="disabled">&#8592; Prev</span>
          @else
            <a href="{{ $pendaftaran->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}">&#8592; Prev</a>
          @endif

          {{-- Page numbers --}}
          @foreach($pendaftaran->getUrlRange(1, $pendaftaran->lastPage()) as $page => $url)
            @if($page == $pendaftaran->currentPage())
              <span class="active-page">{{ $page }}</span>
            @else
              <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}">{{ $page }}</a>
            @endif
          @endforeach

          {{-- Next --}}
          @if($pendaftaran->hasMorePages())
            <a href="{{ $pendaftaran->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}">Next &#8594;</a>
          @else
            <span class="disabled">Next &#8594;</span>
          @endif
        </div>
      @endif
    </div>
  </div>
</div>

<!-- MODAL TOLAK -->
<div class="modal-bg" id="tolakModal">
  <div class="modal" style="max-width:480px;width:100%;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:1rem;">
      <div style="width:36px;height:36px;background:#FEE2E2;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#991B1B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </div>
      <div>
        <div class="modal-title" style="margin-bottom:2px;">Tolak Pendaftaran</div>
        <div style="font-size:12px;color:var(--gray-400);">Peserta: <strong id="tolakNama"></strong></div>
      </div>
    </div>
    <p style="font-size:13px;color:var(--gray-600);margin-bottom:1rem;">Anda akan menolak pendaftaran peserta ini. Masukkan alasan penolakan agar peserta dapat mengetahui alasannya.</p>
    <form method="POST" id="tolakForm" action="">
      @csrf
      <div class="field">
        <label>Alasan Penolakan <span style="color:var(--gray-400);font-weight:400;">(opsional)</span></label>
        <textarea name="alasan_penolakan" id="tolakAlasan" rows="4" placeholder="Contoh: Kuota divisi sudah penuh, atau dokumen tidak lengkap..." style="padding:9px 12px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;outline:none;resize:vertical;width:100%;color:var(--gray-900);transition:border-color 0.15s;" onfocus="this.style.borderColor='var(--red)'" onblur="this.style.borderColor='var(--gray-200)'"></textarea>
        <div style="font-size:11px;color:var(--gray-400);margin-top:4px;">Alasan ini akan tersimpan dan dapat dilihat peserta melalui halaman tracking.</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeTolakModal()">Batal</button>
        <button type="submit" style="padding:8px 18px;background:var(--red);color:white;border:none;border-radius:9px;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;" onclick="return confirm('Yakin ingin menolak pendaftaran ini?')">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          Tolak Pendaftaran
        </button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL TERIMA -->
<div class="modal-bg" id="terimModal">
  <div class="modal">
    <div class="modal-title">Terima Pendaftaran</div>
    <p style="font-size:13px;color:var(--gray-600);margin-bottom:1rem;">Pilih pembimbing untuk <strong id="modalNama"></strong></p>
    <form method="POST" id="terimForm" action="">
      @csrf
      <div class="field">
        <label>Pembimbing (Opsional)</label>
        <select name="pembimbing_id">
          <option value="">— Tanpa pembimbing dulu —</option>
          @foreach($pembimbingList as $pb)
            <option value="{{ $pb->id }}">{{ $pb->nama }} — {{ $pb->unit_kerja }}</option>
          @endforeach
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
        <button type="submit" class="btn btn-teal">Konfirmasi</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL SET PEMBIMBING (untuk peserta accepted yang belum punya pembimbing) -->
<div class="modal-bg" id="setPembimbingModal">
  <div class="modal">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:1rem;">
      <div style="width:36px;height:36px;background:#FEF3C7;border-radius:10px;display:flex;align-items:center;justify-content:center;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#92400E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      </div>
      <div>
        <div class="modal-title" style="margin-bottom:2px;">Tetapkan Pembimbing</div>
        <div style="font-size:12px;color:var(--gray-400);">Peserta: <strong id="setPembimbingNama"></strong></div>
      </div>
    </div>
    <p style="font-size:13px;color:var(--gray-600);margin-bottom:1rem;">Peserta ini sudah diterima namun belum memiliki pembimbing. Pilih pembimbing yang akan ditugaskan.</p>
    <form method="POST" id="setPembimbingForm" action="">
      @csrf
      <div class="field">
        <label>Pilih Pembimbing <span style="color:var(--red);">*</span></label>
        <select name="pembimbing_id" required>
          <option value="">— Pilih pembimbing —</option>
          @foreach($pembimbingList as $pb)
            <option value="{{ $pb->id }}">{{ $pb->nama }} — {{ $pb->unit_kerja }}</option>
          @endforeach
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeSetPembimbing()">Batal</button>
        <button type="submit" class="btn btn-teal" style="display:inline-flex;align-items:center;gap:6px;">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Simpan Pembimbing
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
  document.getElementById('tolakNama').textContent = nama;
  document.getElementById('tolakAlasan').value = '';
  document.getElementById('tolakForm').action = '/admin/tolak/' + id;
  document.getElementById('tolakModal').classList.add('open');
}
function closeTolakModal() {
  document.getElementById('tolakModal').classList.remove('open');
}
document.getElementById('tolakModal').addEventListener('click', function(e) {
  if (e.target === this) closeTolakModal();
});

function openModal(id, nama) {
  document.getElementById('modalNama').textContent = nama;
  document.getElementById('terimForm').action = '/admin/terima/' + id;
  document.getElementById('terimModal').classList.add('open');
}
function closeModal() {
  document.getElementById('terimModal').classList.remove('open');
}
document.getElementById('terimModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

function openSetPembimbing(pesertaId, nama) {
  document.getElementById('setPembimbingNama').textContent = nama;
  document.getElementById('setPembimbingForm').action = '/admin/peserta/' + pesertaId + '/set-pembimbing';
  document.getElementById('setPembimbingModal').classList.add('open');
}
function closeSetPembimbing() {
  document.getElementById('setPembimbingModal').classList.remove('open');
}
document.getElementById('setPembimbingModal').addEventListener('click', function(e) {
  if (e.target === this) closeSetPembimbing();
});
</script>
</body>
</html>
