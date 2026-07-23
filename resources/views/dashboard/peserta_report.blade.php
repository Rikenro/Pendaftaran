<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daily Report — Peserta RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--teal:#1D9E75;--teal-dark:#0F6E56;--teal-light:#E1F5EE;--teal-mid:#9FE1CB;--navy:#0f1f2e;--white:#fff;--gray-50:#f8fafb;--gray-100:#f0f2f4;--gray-200:#e2e6ea;--gray-400:#94a3b0;--gray-600:#5a6878;--gray-900:#0f1f2e;--red:#E24B4A;--font:'Plus Jakarta Sans',sans-serif;}
body{font-family:var(--font);background:#f0faf6;color:var(--gray-900);min-height:100vh;display:flex;}
.sidebar{width:260px;min-height:100vh;background:var(--navy);display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:100;}
.sidebar-brand{padding:1.5rem 1.25rem;display:flex;align-items:center;gap:10px;border-bottom:1px solid rgba(255,255,255,0.1);}
.brand-icon{width:38px;height:38px;background:var(--teal);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.brand-icon svg{width:20px;height:20px;}
.brand-name{font-size:14px;font-weight:700;color:white;}.brand-sub{font-size:11px;color:rgba(255,255,255,0.4);}
.sidebar-label{font-size:10px;font-weight:700;color:rgba(255,255,255,0.3);letter-spacing:0.1em;text-transform:uppercase;padding:1.25rem 1.25rem 0.5rem;}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 1.25rem;font-size:13.5px;font-weight:500;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.15s;border-radius:8px;margin:1px 8px;}
.nav-item:hover,.nav-item.active{background:rgba(255,255,255,0.1);color:white;}
.nav-item.active{background:var(--teal)!important;color:white!important;}
.nav-item svg{width:17px;height:17px;flex-shrink:0;}
.sidebar-footer{margin-top:auto;padding:1rem;border-top:1px solid rgba(255,255,255,0.1);}
.user-pill{display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;background:rgba(255,255,255,0.06);}
.user-avatar{width:36px;height:36px;border-radius:50%;background:var(--teal);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:white;flex-shrink:0;}
.user-info{flex:1;min-width:0;}.user-name{font-size:13px;font-weight:600;color:white;}.user-role{font-size:11px;color:rgba(255,255,255,0.4);}
.logout-btn{background:none;border:none;color:rgba(255,255,255,0.4);cursor:pointer;padding:4px;border-radius:6px;}.logout-btn:hover{color:var(--red);}
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.topbar-title{font-size:18px;font-weight:700;}
.content{padding:2rem;flex:1;}
.btn{padding:9px 18px;border-radius:10px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all 0.15s;display:inline-flex;align-items:center;gap:6px;text-decoration:none;}
.btn-teal{background:var(--teal);color:white;}.btn-teal:hover{background:var(--teal-dark);transform:translateY(-1px);box-shadow:0 4px 14px rgba(29,158,117,0.3);}
.btn-ghost{background:white;border:1.5px solid var(--gray-200);color:var(--gray-600);}.btn-ghost:hover{background:var(--gray-50);}
.btn-info{background:#DBEAFE;color:#1E3A8A;border:none;}.btn-info:hover{background:#BFDBFE;}
.btn-sm{padding:6px 13px;font-size:12px;}
.alert{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:1.5rem;}
.alert-success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}
.alert-error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}

/* PAGE HEADER */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem;}
.page-title{font-size:22px;font-weight:800;}.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}

/* REPORT LIST */
.report-list{display:flex;flex-direction:column;gap:12px;}
.report-card{background:white;border:1px solid var(--gray-200);border-radius:14px;overflow:hidden;transition:border-color 0.15s,box-shadow 0.15s;animation:fadeUp 0.35s ease both;}
.report-card:hover{border-color:var(--teal-mid);box-shadow:0 2px 14px rgba(29,158,117,0.08);}
.report-card.new-report{border-color:var(--teal);box-shadow:0 0 0 3px rgba(29,158,117,0.15);animation:fadeUp 0.4s ease both,highlightNew 2.5s ease 0.4s forwards;}
@keyframes highlightNew{0%{border-color:var(--teal);box-shadow:0 0 0 3px rgba(29,158,117,0.2);}100%{border-color:var(--gray-200);box-shadow:none;}}
.rc-body{padding:1.25rem;}
.rc-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;gap:10px;flex-wrap:wrap;}
.rc-judul{font-size:14px;font-weight:700;color:var(--gray-900);}
.rc-date{font-size:11px;color:var(--gray-400);background:var(--gray-100);padding:3px 10px;border-radius:99px;white-space:nowrap;flex-shrink:0;}
.rc-desc{font-size:13px;color:var(--gray-600);line-height:1.6;}
.rc-foot{display:flex;align-items:center;justify-content:space-between;margin-top:12px;flex-wrap:wrap;gap:8px;}
.foto-badge{font-size:11px;background:var(--teal-light);color:var(--teal-dark);padding:3px 10px;border-radius:99px;font-weight:600;}
.empty-state{text-align:center;color:var(--gray-400);padding:4rem 2rem;font-size:13px;}
.empty-state svg{width:48px;height:48px;stroke:var(--gray-200);margin:0 auto 1rem;display:block;}
.empty-state-title{font-size:15px;font-weight:700;color:var(--gray-600);margin-bottom:6px;}

/* MODAL FORM */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(3px);z-index:500;align-items:center;justify-content:center;padding:1rem;}
.modal-overlay.open{display:flex;}
.modal{background:white;border-radius:20px;width:560px;max-width:100%;max-height:90vh;overflow-y:auto;animation:slideUp 0.25s ease;}
.modal-header{display:flex;align-items:center;justify-content:space-between;padding:1.25rem 1.5rem;border-bottom:1px solid var(--gray-100);position:sticky;top:0;background:white;z-index:1;}
.modal-title{font-size:16px;font-weight:800;}
.modal-close{background:none;border:none;color:var(--gray-400);cursor:pointer;padding:4px;border-radius:6px;font-size:18px;line-height:1;}.modal-close:hover{color:var(--gray-900);background:var(--gray-100);}
.modal-body{padding:1.5rem;}

/* FORM STYLES */
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px;}
.field label{font-size:11px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.05em;}
.field input,.field textarea,.field select{padding:10px 13px;border:1.5px solid var(--gray-200);border-radius:10px;font-family:var(--font);font-size:13px;color:var(--gray-900);outline:none;transition:border-color 0.15s;resize:vertical;}
.field input:focus,.field textarea:focus{border-color:var(--teal);}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.form-footer{display:flex;justify-content:flex-end;gap:10px;margin-top:4px;}

/* FOTO UPLOAD */
.foto-upload-area{border:2px dashed var(--gray-200);border-radius:12px;padding:1.25rem;text-align:center;cursor:pointer;transition:all 0.2s;position:relative;overflow:hidden;}
.foto-upload-area:hover{border-color:var(--teal);background:var(--teal-light);}
.foto-upload-area.has-file{border-color:var(--teal);border-style:solid;}
.foto-upload-area input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
.foto-upload-icon{width:40px;height:40px;background:var(--teal-light);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 8px;}
.foto-upload-icon svg{width:20px;height:20px;stroke:var(--teal);}
.foto-upload-text{font-size:12px;color:var(--gray-400);}
.foto-preview-wrap{position:relative;display:inline-block;}
.foto-preview{max-height:140px;border-radius:10px;object-fit:cover;max-width:100%;}
.foto-remove{position:absolute;top:4px;right:4px;background:rgba(0,0,0,0.6);border:none;color:white;border-radius:50%;width:22px;height:22px;font-size:13px;cursor:pointer;display:flex;align-items:center;justify-content:center;line-height:1;}

/* DETAIL MODAL */
.detail-foto{width:100%;border-radius:12px;object-fit:cover;max-height:320px;display:block;margin-bottom:1.25rem;cursor:zoom-in;}
.detail-label{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;}
.detail-value{font-size:14px;color:var(--gray-900);line-height:1.6;margin-bottom:1rem;}
.no-foto-box{background:var(--gray-50);border-radius:12px;padding:2rem;text-align:center;color:var(--gray-400);margin-bottom:1.25rem;font-size:13px;}
.spinner{width:32px;height:32px;border:3px solid var(--gray-200);border-top:3px solid var(--teal);border-radius:50%;animation:spin 0.7s linear infinite;margin:2rem auto;}

/* LIGHTBOX */
.lightbox{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:1000;align-items:center;justify-content:center;cursor:zoom-out;}
.lightbox.open{display:flex;}
.lightbox img{max-width:92vw;max-height:92vh;border-radius:10px;object-fit:contain;}
.lightbox-close{position:absolute;top:18px;right:22px;background:rgba(255,255,255,0.15);border:none;color:white;font-size:20px;width:38px;height:38px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;}.lightbox-close:hover{background:rgba(255,255,255,0.3);}

@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}
@keyframes slideUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
@keyframes spin{to{transform:rotate(360deg);}}

/* PAGINATION */
.pagination-wrap{display:flex;align-items:center;justify-content:center;gap:6px;padding:1.5rem 0;flex-wrap:wrap;}
.pg-btn{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;padding:0 10px;border-radius:10px;font-family:var(--font);font-size:13px;font-weight:600;text-decoration:none;transition:all 0.15s;border:1.5px solid var(--gray-200);color:var(--gray-600);background:white;cursor:pointer;gap:5px;}
.pg-btn:hover{background:var(--teal-light);border-color:var(--teal);color:var(--teal-dark);}
.pg-btn.active{background:var(--teal);border-color:var(--teal);color:white;box-shadow:0 3px 12px rgba(29,158,117,0.3);}
.pg-btn.disabled{opacity:0.4;cursor:not-allowed;pointer-events:none;}
.pg-btn svg{width:14px;height:14px;stroke:currentColor;stroke-width:2.5;}
.pg-info{font-size:12px;color:var(--gray-400);font-weight:500;padding:0 6px;}

/* ── MOBILE OVERLAY ── */
.sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(15,31,46,0.55);z-index:99;backdrop-filter:blur(2px);}
.sidebar-overlay.open{display:block;}
.topbar-hamburger{display:none;background:none;border:1.5px solid var(--gray-200);border-radius:9px;width:38px;height:38px;align-items:center;justify-content:center;cursor:pointer;color:var(--gray-600);flex-shrink:0;}

/* ── RESPONSIVE ── */
@media(max-width:768px){
  body{display:block;}
  .sidebar{transform:translateX(-100%);transition:transform 0.3s ease;z-index:200;}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .topbar{padding:0 1rem;gap:10px;}
  .topbar-hamburger{display:flex;}
  .topbar-title{font-size:15px;}
  .content{padding:1rem;}
  .page-header{flex-direction:column;align-items:flex-start;}
  .page-title{font-size:18px;}
  .field-row{grid-template-columns:1fr;}
  .form-footer{flex-direction:column;}
  .form-footer .btn{width:100%;justify-content:center;}
  .modal{border-radius:14px;}
}
</style>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<nav class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></div>
    <div><div class="brand-name">RSJ Tampan</div><div class="brand-sub">Portal Magang</div></div>
  </div>
  <span class="sidebar-label">Menu</span>
  <a href="{{ route('peserta.dashboard') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>Dashboard
  </a>
  <a href="{{ route('peserta.daily-report') }}" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Daily Report
  </a>
  <div class="sidebar-footer">
    <div class="user-pill">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div class="user-info"><div class="user-name">{{ $peserta->nama }}</div><div class="user-role">Peserta Magang</div></div>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button type="submit" class="logout-btn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></button>
      </form>
    </div>
  </div>
</nav>

<div class="main">
  <div class="topbar">
    <button class="topbar-hamburger" id="sidebarToggle" aria-label="Toggle menu">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <div class="topbar-title">Daily Report</div>
  </div>
  <div class="content">
    @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">✗ {{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <div class="page-header">
      <div>
        <div class="page-title">Riwayat Laporan Harian</div>
        <div class="page-sub">{{ $laporan->total() }} laporan telah ditulis</div>
      </div>
      @if($magangBelumMulai)
        <button class="btn btn-teal" disabled style="opacity:0.5;cursor:not-allowed;" title="Tersedia setelah tanggal mulai magang">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          Terkunci — Belum Mulai
        </button>
      @elseif($magangSelesai)
        <span style="font-size:13px;font-weight:700;background:#D1FAE5;color:#065F46;padding:8px 16px;border-radius:99px;display:inline-flex;align-items:center;gap:6px;">
          🎓 Magang Selesai
        </span>
      @else
        <button class="btn btn-teal" id="btnTambah" onclick="openFormModal()">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
          Tambah Daily Report
        </button>
      @endif
    </div>

    <div class="report-list" id="reportList">
      @forelse($laporan as $r)
      <div class="report-card {{ $loop->first && session('success') ? 'new-report' : '' }}">
        <div class="rc-body">
          <div class="rc-header">
            <div class="rc-judul">{{ $r->judul }}</div>
            <span class="rc-date">{{ \Carbon\Carbon::parse($r->tanggal)->isoFormat('ddd, D MMM Y') }}</span>
          </div>
          <div class="rc-desc">{{ \Illuminate\Support\Str::limit($r->deskripsi_kegiatan, 160) }}</div>
          <div class="rc-foot">
            <div></div>
            <button class="btn btn-info btn-sm" onclick="viewDetail({{ $r->id }})">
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
        <div>Klik tombol <strong>Tambah Daily Report</strong> untuk mulai mencatat kegiatan harian Anda.</div>
      </div>
      @endforelse
    </div>

    @if($laporan->hasPages())
    <div class="pagination-wrap">
      {{-- Prev --}}
      @if($laporan->onFirstPage())
        <span class="pg-btn disabled">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        </span>
      @else
        <a href="{{ $laporan->previousPageUrl() }}" class="pg-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        </a>
      @endif

      {{-- Page Numbers --}}
      @foreach($laporan->getUrlRange(1, $laporan->lastPage()) as $page => $url)
        @if($page == $laporan->currentPage())
          <span class="pg-btn active">{{ $page }}</span>
        @else
          <a href="{{ $url }}" class="pg-btn">{{ $page }}</a>
        @endif
      @endforeach

      {{-- Next --}}
      @if($laporan->hasMorePages())
        <a href="{{ $laporan->nextPageUrl() }}" class="pg-btn">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        </a>
      @else
        <span class="pg-btn disabled">
          <svg viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
        </span>
      @endif

      <span class="pg-info">Hal. {{ $laporan->currentPage() }} / {{ $laporan->lastPage() }}</span>
    </div>
    @endif
  </div>
</div>

<!-- MODAL FORM TAMBAH DAILY REPORT -->
<div class="modal-overlay" id="formModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-3px;margin-right:6px;"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        Tambah Daily Report
      </div>
      <button class="modal-close" onclick="closeFormModal()">✕</button>
    </div>
    <div class="modal-body">
      <form method="POST" action="{{ route('peserta.daily-report.store') }}" enctype="multipart/form-data" id="reportForm">
        @csrf
        <div class="field-row">
          <div class="field">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required>
          </div>
          <div class="field">
            <label>Judul Kegiatan</label>
            <input type="text" name="judul" placeholder="Contoh: Orientasi Unit Keperawatan" value="{{ old('judul') }}" required>
          </div>
        </div>
        <div class="field">
          <label>Deskripsi Kegiatan</label>
          <textarea name="deskripsi_kegiatan" rows="4" placeholder="Tuliskan kegiatan yang dilakukan hari ini..." required>{{ old('deskripsi_kegiatan') }}</textarea>
        </div>
        <div class="field">
          <label>Foto Kegiatan <span style="font-weight:400;text-transform:none;color:var(--gray-400)">(opsional, maks 5 MB)</span></label>
          <div class="foto-upload-area" id="fotoUploadArea" onclick="document.getElementById('fotoInput').click()">
            <input type="file" name="foto_kegiatan" id="fotoInput" accept="image/jpg,image/jpeg,image/png,image/webp" style="display:none">
            <div id="fotoPlaceholder">
              <div class="foto-upload-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
              </div>
              <div class="foto-upload-text">Klik untuk memilih foto kegiatan</div>
              <div style="font-size:11px;color:var(--gray-400);margin-top:3px;">JPG, PNG, WebP — maks 5 MB</div>
            </div>
            <div id="fotoPreviewWrap" style="display:none;">
              <div class="foto-preview-wrap">
                <img id="fotoPreview" class="foto-preview" src="" alt="Preview">
                <button type="button" class="foto-remove" id="fotoRemove" onclick="removeFoto(event)" title="Hapus foto">✕</button>
              </div>
              <div style="font-size:11px;color:var(--teal);margin-top:6px;" id="fotoName"></div>
            </div>
          </div>
        </div>
        <div class="form-footer">
          <button type="button" class="btn btn-ghost" onclick="closeFormModal()">Batal</button>
          <button type="submit" class="btn btn-teal">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Simpan Laporan
          </button>
        </div>
      </form>
    </div>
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
const REPORT_URL = '{{ url("peserta/daily-report") }}';

// ── Form Modal ────────────────────────────────────────
function openFormModal() {
  document.getElementById('formModal').classList.add('open');
}
function closeFormModal() {
  document.getElementById('formModal').classList.remove('open');
}
document.getElementById('formModal').addEventListener('click', function(e) {
  if (e.target === this) closeFormModal();
});

// ── Foto upload preview ───────────────────────────────
const fotoInput = document.getElementById('fotoInput');
fotoInput.addEventListener('change', function() {
  const file = this.files[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('fotoPreview').src = e.target.result;
    document.getElementById('fotoName').textContent = file.name;
    document.getElementById('fotoPlaceholder').style.display = 'none';
    document.getElementById('fotoPreviewWrap').style.display = 'block';
    document.getElementById('fotoUploadArea').classList.add('has-file');
  };
  reader.readAsDataURL(file);
});

function removeFoto(e) {
  e.stopPropagation();
  fotoInput.value = '';
  document.getElementById('fotoPreview').src = '';
  document.getElementById('fotoPlaceholder').style.display = 'block';
  document.getElementById('fotoPreviewWrap').style.display = 'none';
  document.getElementById('fotoUploadArea').classList.remove('has-file');
}

// ── Detail Modal (peserta) ────────────────────────────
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

    // Foto (hanya tampil di sini)
    if (data.foto_url) {
      html += `<img src="${data.foto_url}" alt="Foto Kegiatan" class="detail-foto" onclick="openLightbox(this.src)">`;
    } else {
      html += `<div class="no-foto-box">📷 Tidak ada foto kegiatan</div>`;
    }

    html += `<div class="detail-label">Tanggal</div>
    <div class="detail-value">${data.tanggal}</div>`;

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
  if (e.key === 'Escape') { closeDetail(); closeFormModal(); closeLightbox(); }
});

// ── Scroll ke laporan terbaru setelah simpan ─────────
@if(session('success'))
(function() {
  const list = document.getElementById('reportList');
  if (list) {
    setTimeout(function() {
      list.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
  }
})();
@endif

// ── Auto-buka form jika ada validation error ──────────
@if($errors->any())
openFormModal();
@endif

// ── MOBILE SIDEBAR TOGGLE ──
const sidebar       = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');
const sidebarToggle  = document.getElementById('sidebarToggle');
function openSidebar()  { sidebar.classList.add('open'); sidebarOverlay.classList.add('open'); document.body.style.overflow='hidden'; }
function closeSidebar() { sidebar.classList.remove('open'); sidebarOverlay.classList.remove('open'); document.body.style.overflow=''; }
sidebarToggle.addEventListener('click', openSidebar);
sidebarOverlay.addEventListener('click', closeSidebar);
sidebar.querySelectorAll('.nav-item').forEach(i => i.addEventListener('click', closeSidebar));
</script>
</body>
</html>
