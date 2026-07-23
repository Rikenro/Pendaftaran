<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daily Report — Pembimbing RSJ Tampan</title>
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
.nav-item.active{background:var(--teal)!important;color:white!important;}
.nav-item svg{width:17px;height:17px;flex-shrink:0;}
.sidebar-footer{margin-top:auto;padding:1rem;border-top:1px solid rgba(255,255,255,0.1);}
.user-pill{display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;background:rgba(255,255,255,0.06);}
.user-avatar{width:36px;height:36px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:white;flex-shrink:0;}
.user-info{flex:1;min-width:0;}.user-name{font-size:13px;font-weight:600;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}.user-role{font-size:11px;color:rgba(255,255,255,0.4);}
.logout-btn{background:none;border:none;color:rgba(255,255,255,0.4);cursor:pointer;padding:4px;border-radius:6px;}.logout-btn:hover{color:var(--red);}
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;}
.topbar-title{font-size:18px;font-weight:700;}
.content{padding:2rem;flex:1;}

/* PAGE HEADER */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem;}
.page-title{font-size:22px;font-weight:800;}
.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}

/* FILTER BAR */
.filter-bar{background:white;border:1px solid var(--gray-200);border-radius:14px;padding:1rem 1.25rem;display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;margin-bottom:1.5rem;}
.filter-group{display:flex;flex-direction:column;gap:5px;}
.filter-label{font-size:10px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.06em;}
.filter-select,.filter-input{padding:8px 12px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;color:var(--gray-900);outline:none;transition:border-color 0.15s;background:white;min-width:150px;}
.filter-select:focus,.filter-input:focus{border-color:var(--teal);}
.filter-input{min-width:200px;}
.filter-actions{display:flex;gap:8px;margin-left:auto;}
.btn{padding:8px 16px;border-radius:9px;font-family:var(--font);font-size:12.5px;font-weight:700;cursor:pointer;border:none;transition:all 0.15s;display:inline-flex;align-items:center;gap:5px;text-decoration:none;}
.btn-teal{background:var(--teal);color:white;}.btn-teal:hover{background:var(--teal-dark);}
.btn-ghost{background:white;border:1.5px solid var(--gray-200);color:var(--gray-600);}.btn-ghost:hover{background:var(--gray-50);}
.btn-info{background:#DBEAFE;color:#1E3A8A;}.btn-info:hover{background:#BFDBFE;}

/* CHIPS aktif filter */
.chip-row{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:1rem;}
.chip{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:99px;font-size:11.5px;font-weight:600;background:var(--teal-light);color:var(--teal-dark);}
.chip a{color:var(--teal-dark);text-decoration:none;font-size:13px;line-height:1;}

/* REPORT LIST */
.report-list{display:flex;flex-direction:column;gap:12px;}
.report-card{background:white;border:1px solid var(--gray-200);border-radius:14px;overflow:hidden;animation:fadeUp 0.35s ease both;transition:border-color 0.15s,box-shadow 0.15s;}
.report-card:hover{border-color:var(--teal-mid);box-shadow:0 2px 14px rgba(29,158,117,0.07);}
.rc-body{padding:1.25rem;}
.rc-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:10px;gap:10px;}
.rc-peserta{display:flex;align-items:center;gap:10px;}
.rc-avatar{width:36px;height:36px;border-radius:50%;background:var(--teal-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--teal-dark);font-size:13px;flex-shrink:0;}
.rc-name{font-size:13px;font-weight:700;}
.rc-nim{font-size:11px;color:var(--gray-400);}
.rc-date{font-size:11px;color:var(--gray-400);background:var(--gray-100);padding:3px 10px;border-radius:99px;white-space:nowrap;flex-shrink:0;}
.rc-judul{font-size:14px;font-weight:700;color:var(--gray-900);margin-bottom:6px;}
.rc-desc{font-size:13px;color:var(--gray-600);line-height:1.6;}
.rc-foot{display:flex;align-items:center;justify-content:flex-end;margin-top:12px;}
.empty-state{text-align:center;color:var(--gray-400);padding:4rem 2rem;font-size:13px;}
.empty-state svg{width:48px;height:48px;stroke:var(--gray-200);margin:0 auto 1rem;display:block;}
.empty-state-title{font-size:15px;font-weight:700;color:var(--gray-600);margin-bottom:6px;}

/* MODAL DETAIL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(3px);z-index:500;align-items:center;justify-content:center;padding:1rem;}
.modal-overlay.open{display:flex;}
.modal{background:white;border-radius:20px;width:560px;max-width:100%;max-height:90vh;overflow-y:auto;animation:slideUp 0.25s ease;}
.modal-header{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid var(--gray-100);position:sticky;top:0;background:white;z-index:1;}
.modal-title{font-size:16px;font-weight:800;}
.modal-close{background:none;border:none;color:var(--gray-400);cursor:pointer;padding:4px;border-radius:6px;font-size:18px;line-height:1;}.modal-close:hover{color:var(--gray-900);background:var(--gray-100);}
.modal-body{padding:1.5rem;}
.detail-foto{width:100%;border-radius:12px;object-fit:cover;max-height:320px;display:block;margin-bottom:1.25rem;cursor:zoom-in;}
.detail-label{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;}
.detail-value{font-size:14px;color:var(--gray-900);line-height:1.6;margin-bottom:1rem;}
.detail-peserta-box{background:var(--gray-50);border-radius:12px;padding:12px 14px;margin-bottom:1.25rem;display:flex;align-items:center;gap:12px;}
.no-foto-box{background:var(--gray-50);border-radius:12px;padding:2rem;text-align:center;color:var(--gray-400);margin-bottom:1.25rem;font-size:13px;}

/* LIGHTBOX */
.lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:1000;align-items:center;justify-content:center;cursor:zoom-out;}
.lightbox.open{display:flex;}
.lightbox img{max-width:92vw;max-height:92vh;border-radius:10px;object-fit:contain;}
.lightbox-close{position:absolute;top:18px;right:22px;background:rgba(255,255,255,0.15);border:none;color:white;font-size:20px;width:38px;height:38px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;}.lightbox-close:hover{background:rgba(255,255,255,0.3);}

/* SPINNER */
.spinner{width:32px;height:32px;border:3px solid var(--gray-200);border-top:3px solid var(--teal);border-radius:50%;animation:spin 0.7s linear infinite;margin:2rem auto;}
@keyframes spin{to{transform:rotate(360deg);}}
@keyframes slideUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
.nav-badge{display:inline-flex;align-items:center;justify-content:center;min-width:18px;height:18px;padding:0 5px;border-radius:99px;background:#E24B4A;color:white;font-size:10px;font-weight:800;line-height:1;margin-left:auto;animation:badgePop 0.3s cubic-bezier(0.34,1.56,0.64,1) both;}
@keyframes badgePop{from{opacity:0;transform:scale(0.5);}to{opacity:1;transform:scale(1);}}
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
}
@media (max-width:576px){
  .filter-bar{flex-direction:column;align-items:stretch;}
  .filter-group{width:100%;}
  .filter-select,.filter-input{width:100%;min-width:0;}
  .filter-actions{width:100%;justify-content:flex-end;}
  .rc-header{flex-direction:column;}
  .rc-date{align-self:flex-start;}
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
  <a href="{{ route('pembimbing.dashboard') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>Dashboard</a>
  <a href="{{ route('pembimbing.peserta') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Peserta Bimbingan
    @if($jumlahMenungguVerifikasi > 0)
      <span class="nav-badge" title="{{ $jumlahMenungguVerifikasi }} peserta menunggu verifikasi selesai">{{ $jumlahMenungguVerifikasi }}</span>
    @endif
  </a>
  <a href="{{ route('pembimbing.absensi') }}" class="nav-item"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Rekap Absensi</a>
  <a href="{{ route('pembimbing.daily-report') }}" class="nav-item active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>Daily Report</a>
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
    <div class="topbar-title">Daily Report Peserta</div>
  </div>
  <div class="content">

    <div class="page-header">
      <div>
        <div class="page-title">Laporan Harian Peserta</div>
        <div class="page-sub">{{ $laporan->total() }} laporan ditemukan</div>
      </div>
    </div>

    {{-- FILTER BAR --}}
    <form method="GET" action="{{ route('pembimbing.daily-report') }}" class="filter-bar" id="filterForm">
      <div class="filter-group">
        <div class="filter-label">Periode</div>
        <select name="filter" class="filter-select" onchange="document.getElementById('filterForm').submit()">
          <option value="semua" {{ $filter === 'semua' ? 'selected' : '' }}>Semua Laporan</option>
          <option value="hari_ini" {{ $filter === 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
        </select>
      </div>
      <div class="filter-group">
        <div class="filter-label">Peserta</div>
        <select name="peserta_id" class="filter-select" onchange="document.getElementById('filterForm').submit()">
          <option value="">Semua Peserta</option>
          @foreach($pesertaList as $p)
          <option value="{{ $p->id }}" {{ $selectedPeserta == $p->id ? 'selected' : '' }}>
            {{ $p->nama }}@if($p->nim) — {{ $p->nim }}@endif
          </option>
          @endforeach
        </select>
      </div>
      <div class="filter-actions">
        @if($filter !== 'semua' || $selectedPeserta)
        <a href="{{ route('pembimbing.daily-report') }}" class="btn btn-ghost">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          Reset Filter
        </a>
        @endif
      </div>
    </form>

    {{-- Chips filter aktif --}}
    @if($filter === 'hari_ini' || $selectedPeserta)
    <div class="chip-row">
      @if($filter === 'hari_ini')
      <span class="chip">
        📅 Hari Ini
      </span>
      @endif
      @if($selectedPeserta)
      @php $namaP = $pesertaList->firstWhere('id', $selectedPeserta)?->nama ?? 'Peserta'; @endphp
      <span class="chip">
        👤 {{ $namaP }}
      </span>
      @endif
    </div>
    @endif

    <div class="report-list">
      @forelse($laporan as $r)
      <div class="report-card">
        <div class="rc-body">
          <div class="rc-header">
            <div class="rc-peserta">
              <div class="rc-avatar">{{ strtoupper(substr($r->peserta->nama ?? '?', 0, 1)) }}</div>
              <div>
                <div class="rc-name">{{ $r->peserta->nama ?? '—' }}</div>
                <div class="rc-nim">{{ $r->peserta->nim ?? '' }}</div>
              </div>
            </div>
            <span class="rc-date">{{ \Carbon\Carbon::parse($r->tanggal)->isoFormat('D MMM Y') }}</span>
          </div>
          <div class="rc-judul">{{ $r->judul }}</div>
          <div class="rc-desc">{{ \Illuminate\Support\Str::limit($r->deskripsi_kegiatan, 160) }}</div>
          <div class="rc-foot">
            <button class="btn btn-info" onclick="viewDetail({{ $r->id }})">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
              Lihat Detail
            </button>
          </div>
        </div>
      </div>
      @empty
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        <div class="empty-state-title">Belum ada daily report</div>
        <div>
          @if($filter === 'hari_ini')
            Belum ada laporan yang dikirim hari ini.
          @elseif($selectedPeserta)
            Peserta ini belum mengirim daily report.
          @else
            Belum ada laporan dari peserta bimbingan Anda.
          @endif
        </div>
      </div>
      @endforelse
    </div>

    @if($laporan->hasPages())
      <div style="padding:1.5rem;display:flex;justify-content:center;">{{ $laporan->links() }}</div>
    @endif
  </div>
</div>

<!-- MODAL DETAIL REPORT -->
<div class="modal-overlay" id="detailModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title" id="modalTitle">Detail Daily Report</div>
      <button class="modal-close" onclick="closeDetail()">✕</button>
    </div>
    <div class="modal-body" id="modalBody">
      <div class="spinner"></div>
    </div>
  </div>
</div>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="closeLightbox()">
  <button class="lightbox-close" onclick="closeLightbox()">✕</button>
  <img id="lightboxImg" src="" alt="Foto Kegiatan">
</div>

<script>
const REPORT_URL = '{{ url("pembimbing/daily-report") }}';

// ── Modal Detail ──────────────────────────────────────
function viewDetail(id) {
  document.getElementById('modalTitle').textContent = 'Detail Daily Report';
  document.getElementById('modalBody').innerHTML = '<div class="spinner"></div>';
  document.getElementById('detailModal').classList.add('open');

  fetch(REPORT_URL + '/' + id, {
    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(res => res.json())
  .then(data => {
    document.getElementById('modalTitle').textContent = data.judul;
    let html = '';

    // Foto — hanya tampil di sini (detail)
    if (data.foto_url) {
      html += `<img src="${data.foto_url}" alt="Foto Kegiatan" class="detail-foto" onclick="openLightbox(this.src)">`;
    } else {
      html += `<div class="no-foto-box">📷 Tidak ada foto kegiatan</div>`;
    }

    // Info peserta
    html += `<div class="detail-peserta-box">
      <div style="width:38px;height:38px;border-radius:50%;background:var(--teal-light);display:flex;align-items:center;justify-content:center;font-weight:800;color:var(--teal-dark);font-size:14px;flex-shrink:0;">
        ${data.peserta_nama ? data.peserta_nama.charAt(0).toUpperCase() : '?'}
      </div>
      <div>
        <div style="font-size:13px;font-weight:700;">${data.peserta_nama ?? '—'}</div>
        <div style="font-size:11px;color:var(--gray-400);">${data.peserta_nim ?? ''}</div>
      </div>
      <div style="margin-left:auto;font-size:11px;background:var(--gray-100);padding:3px 10px;border-radius:99px;color:var(--gray-400);">${data.tanggal}</div>
    </div>`;

    // Deskripsi
    html += `<div class="detail-label">Deskripsi Kegiatan</div>
    <div class="detail-value" style="white-space:pre-line">${data.deskripsi_kegiatan}</div>`;

    document.getElementById('modalBody').innerHTML = html;
  })
  .catch(() => {
    document.getElementById('modalBody').innerHTML = '<div style="text-align:center;color:var(--red);padding:2rem;">Gagal memuat data. Coba lagi.</div>';
  });
}

function closeDetail() {
  document.getElementById('detailModal').classList.remove('open');
}

document.getElementById('detailModal').addEventListener('click', function(e) {
  if (e.target === this) closeDetail();
});

// ── Lightbox ──────────────────────────────────────────
function openLightbox(src) {
  document.getElementById('lightboxImg').src = src;
  document.getElementById('lightbox').classList.add('open');
}
function closeLightbox() {
  document.getElementById('lightbox').classList.remove('open');
}

document.addEventListener('keydown', e => {
  if (e.key === 'Escape') { closeDetail(); closeLightbox(); }
});

function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
}
</script>
</body>
</html>
