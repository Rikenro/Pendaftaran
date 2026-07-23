<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Akun — Admin RSJ Tampan</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --teal:#1D9E75;--teal-dark:#0F6E56;--teal-light:#E1F5EE;--teal-mid:#9FE1CB;
  --navy:#0f1f2e;--white:#fff;--gray-50:#f8fafb;--gray-100:#f0f2f4;
  --gray-200:#e2e6ea;--gray-400:#94a3b0;--gray-600:#5a6878;--gray-900:#0f1f2e;
  --red:#E24B4A;--yellow:#F59E0B;--font:'Plus Jakarta Sans',sans-serif;
}
body{font-family:var(--font);background:#f0faf6;color:var(--gray-900);min-height:100vh;display:flex;}

/* SIDEBAR */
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
.user-info{flex:1;min-width:0;}.user-name{font-size:13px;font-weight:600;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}.user-role{font-size:11px;color:rgba(255,255,255,0.4);}
.logout-btn{background:none;border:none;color:rgba(255,255,255,0.4);cursor:pointer;padding:4px;border-radius:6px;}
.logout-btn:hover{color:var(--red);}

/* MAIN */
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.topbar-title{font-size:18px;font-weight:700;}
.content{padding:2rem;flex:1;}
.page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.75rem;gap:1rem;flex-wrap:wrap;}
.page-title{font-size:22px;font-weight:800;}.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}

/* FILTERS */
.filters{display:flex;gap:10px;margin-bottom:1.25rem;flex-wrap:wrap;align-items:center;}
.filters input,.filters select{padding:8px 14px;border:1.5px solid var(--gray-200);border-radius:9px;font-family:var(--font);font-size:13px;outline:none;transition:border-color 0.15s;}
.filters input:focus,.filters select:focus{border-color:var(--teal);}

/* BUTTONS */
.btn{padding:9px 18px;border-radius:10px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all 0.15s;display:inline-flex;align-items:center;gap:6px;}
.btn-teal{background:var(--teal);color:white;}.btn-teal:hover{background:var(--teal-dark);}
.btn-ghost{background:white;border:1.5px solid var(--gray-200);color:var(--gray-600);}.btn-ghost:hover{background:var(--gray-50);}
.btn-sm{padding:5px 11px;font-size:11px;border-radius:7px;font-weight:700;}
.btn-warn{background:#FEF3C7;color:#92400E;border:none;}.btn-warn:hover{background:#FDE68A;}
.btn-danger{background:#FEE2E2;color:#991B1B;border:none;}.btn-danger:hover{background:#FECACA;}
.btn-info{background:#DBEAFE;color:#1E3A8A;border:none;}.btn-info:hover{background:#BFDBFE;}

/* CARD */
.card{background:white;border:1px solid var(--gray-200);border-radius:16px;overflow:hidden;margin-bottom:1rem;}

/* TABLE */
table{width:100%;border-collapse:collapse;}
th{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.04em;padding:10px 16px;text-align:left;border-bottom:1px solid var(--gray-100);background:var(--gray-50);}
td{font-size:13px;padding:12px 16px;border-bottom:1px solid var(--gray-100);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:var(--gray-50);}

/* ROLE PILL */
.role-pill{display:inline-flex;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}
.role-admin{background:#EDE9FE;color:#4C1D95;}
.role-pembimbing{background:#DBEAFE;color:#1E3A8A;}
.role-peserta{background:var(--teal-light);color:var(--teal-dark);}

/* ALERT */
.alert{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:1.25rem;}
.alert-success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}
.alert-error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);backdrop-filter:blur(3px);z-index:500;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:white;border-radius:20px;padding:2rem;width:480px;max-width:92vw;animation:slideUp 0.25s ease;}
.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;}
.modal-title{font-size:17px;font-weight:800;color:var(--gray-900);}
.modal-close{background:none;border:none;color:var(--gray-400);cursor:pointer;padding:4px;border-radius:6px;font-size:18px;line-height:1;}
.modal-close:hover{color:var(--gray-900);background:var(--gray-100);}

/* FIELDS */
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px;}
.field label{font-size:11px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.05em;}
.field input,.field select{padding:10px 13px;border:1.5px solid var(--gray-200);border-radius:10px;font-family:var(--font);font-size:13px;color:var(--gray-900);outline:none;transition:border-color 0.15s;}
.field input:focus,.field select:focus{border-color:var(--teal);}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.modal-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:1.5rem;}

/* CONFIRM DELETE MODAL */
.confirm-modal{background:white;border-radius:20px;padding:2rem;width:400px;max-width:92vw;text-align:center;animation:slideUp 0.25s ease;}
.confirm-icon{width:54px;height:54px;background:#FEE2E2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;}
.confirm-icon svg{width:24px;height:24px;stroke:#E24B4A;}
.confirm-title{font-size:16px;font-weight:800;margin-bottom:6px;}
.confirm-sub{font-size:13px;color:var(--gray-600);margin-bottom:1.5rem;}
.confirm-actions{display:flex;gap:8px;justify-content:center;}

/* PEMBIMBING FIELDS */
.extra-fields{display:none;}
.extra-fields.show{display:block;}

@keyframes slideUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeUp{from{opacity:0;transform:translateY(12px);}to{opacity:1;transform:translateY(0);}}

/* PAGINATION */
.pagination{display:flex;align-items:center;gap:4px;flex-wrap:wrap;justify-content:center;}
.pg-btn{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:8px;font-family:var(--font);font-size:13px;font-weight:600;text-decoration:none;border:1.5px solid var(--gray-200);color:var(--gray-600);background:white;transition:all 0.15s;white-space:nowrap;}
.pg-btn:hover{border-color:var(--teal-mid);color:var(--teal-dark);background:var(--teal-light);}
.pg-btn.active{background:var(--teal);border-color:var(--teal);color:white;pointer-events:none;}
.pg-btn.disabled{opacity:0.38;pointer-events:none;}
.pg-dots{padding:0 6px;color:var(--gray-400);font-size:13px;}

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
  .filters{flex-direction:column;align-items:stretch;}
  .filters input,.filters select,.btn{width:100%;}
  .table-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;}
  table{min-width:600px;}
  .field-row{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></div>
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
  <a href="{{ route('admin.hari-libur') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    Hari Libur
  </a>
  <a href="{{ route('admin.akun') }}" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
    Kelola Akun
  </a>
  <div class="sidebar-footer">
    <div class="user-pill">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div class="user-info"><div class="user-name">{{ auth()->user()->name }}</div><div class="user-role">Administrator</div></div>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button type="submit" class="logout-btn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></button>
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
      <div class="topbar-title">Kelola Akun</div>
    </div>
  </div>

  <div class="content">

    @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">✗ {{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <div class="page-header">
      <div>
        <div class="page-title">Manajemen Akun Pengguna</div>
        <div class="page-sub">Kelola akun admin, pembimbing, dan peserta magang</div>
      </div>
      <button class="btn btn-teal" onclick="openCreateModal()">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Akun
      </button>
    </div>

    <!-- FILTERS -->
    <form method="GET" action="{{ route('admin.akun') }}" class="filters">
      <input type="text" name="search" placeholder="Cari nama atau email..." value="{{ request('search') }}" style="min-width:220px;">
      <select name="role">
        <option value="">Semua Role</option>
        <option value="admin"      {{ request('role')=='admin'      ? 'selected':'' }}>Admin</option>
        <option value="pembimbing" {{ request('role')=='pembimbing' ? 'selected':'' }}>Pembimbing</option>
        <option value="peserta"    {{ request('role')=='peserta'    ? 'selected':'' }}>Peserta</option>
      </select>
      <button type="submit" class="btn btn-teal" style="padding:8px 16px;">Filter</button>
      @if(request()->hasAny(['search','role']))
        <a href="{{ route('admin.akun') }}" class="btn btn-ghost" style="padding:8px 16px;text-decoration:none;">Reset</a>
      @endif
    </form>

    <!-- TABLE -->
    <div class="card">
      <div class="table-scroll">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Info Tambahan</th>
            <th>Bergabung</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $i => $u)
          <tr>
            <td style="color:var(--gray-400);font-size:12px;">{{ $users->firstItem() + $i }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:9px;">
                <div style="width:32px;height:32px;border-radius:50%;background:var(--teal-light);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:var(--teal-dark);flex-shrink:0;">
                  {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <span style="font-weight:600;">{{ $u->name }}</span>
              </div>
            </td>
            <td style="color:var(--gray-600);">{{ $u->email }}</td>
            <td><span class="role-pill role-{{ $u->role }}">{{ ucfirst($u->role) }}</span></td>
            <td style="font-size:12px;color:var(--gray-400);">
              @if($u->role === 'pembimbing' && $u->pembimbing)
                {{ $u->pembimbing->unit_kerja }}
              @elseif($u->role === 'peserta' && $u->pesertaAktif)
                {{ $u->pesertaAktif->nim }} · {{ $u->pesertaAktif->divisi }}
              @else
                —
              @endif
            </td>
            <td style="font-size:12px;color:var(--gray-400);">{{ $u->created_at->format('d M Y') }}</td>
            <td>
              <div style="display:flex;gap:5px;flex-wrap:wrap;">
                <button class="btn btn-sm btn-info"
                  onclick="openEditModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ $u->role }}', '{{ addslashes($u->role === 'pembimbing' && $u->pembimbing ? $u->pembimbing->no_telepon : ($u->role === 'peserta' && $u->pesertaAktif && $u->pesertaAktif->pendaftaran ? $u->pesertaAktif->pendaftaran->no_telepon : '') ) }}')"
                  title="Edit Akun">
                  ✏️ Edit
                </button>
        
                @if($u->id !== auth()->id())
                <button class="btn btn-sm btn-danger"
                  onclick="confirmDelete({{ $u->id }}, '{{ addslashes($u->name) }}')"
                  title="Hapus Akun">
                  🗑 Hapus
                </button>
                @endif
              </div>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" style="text-align:center;color:var(--gray-400);padding:3rem;">Belum ada akun ditemukan</td></tr>
          @endforelse
        </tbody>
      </table>
      </div><!-- /.table-scroll -->
      @if($users->hasPages())
        <div style="padding:1rem 1.5rem;border-top:1px solid var(--gray-100);">
          <nav class="pagination">
            {{-- Prev --}}
            @if($users->onFirstPage())
              <span class="pg-btn disabled">‹ Prev</span>
            @else
              <a class="pg-btn" href="{{ $users->previousPageUrl() }}">‹ Prev</a>
            @endif

            {{-- Page numbers --}}
            @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
              @if($page == $users->currentPage())
                <span class="pg-btn active">{{ $page }}</span>
              @elseif($page == 1 || $page == $users->lastPage() || abs($page - $users->currentPage()) <= 2)
                <a class="pg-btn" href="{{ $url }}">{{ $page }}</a>
              @elseif(abs($page - $users->currentPage()) == 3)
                <span class="pg-dots">…</span>
              @endif
            @endforeach

            {{-- Next --}}
            @if($users->hasMorePages())
              <a class="pg-btn" href="{{ $users->nextPageUrl() }}">Next ›</a>
            @else
              <span class="pg-btn disabled">Next ›</span>
            @endif
          </nav>
          <div style="text-align:center;font-size:12px;color:var(--gray-400);margin-top:8px;">
            Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} akun
          </div>
        </div>
      @endif
    </div>

  </div>
</div>

<!-- ═══════════════════════════════════════════════
     MODAL: TAMBAH AKUN
════════════════════════════════════════════════ -->
<div class="modal-overlay" id="createModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px;"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
        Tambah Akun Baru
      </div>
      <button class="modal-close" onclick="closeCreateModal()">✕</button>
    </div>
    <form method="POST" action="{{ route('admin.akun.create') }}" id="createForm">
      @csrf
      <div class="field-row">
        <div class="field">
          <label>Nama Lengkap</label>
          <input type="text" name="name" id="inp-name" placeholder="Dr. Siti Rahayu" required>
        </div>
        <div class="field">
          <label>Role</label>
          <select name="role" id="roleSelect" onchange="handleRoleChange()">
            <option value="peserta">Peserta</option>
            <option value="pembimbing">Pembimbing</option>
            <option value="admin">Admin</option>
          </select>
        </div>
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" id="inp-email" placeholder="contoh@email.com" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" id="inp-password" placeholder="Minimal 6 karakter" required minlength="6">
      </div>

      <!-- Pembimbing-specific fields -->
      <div class="extra-fields" id="pembimbingFields">
        <div style="border-top:1px solid var(--gray-100);margin:12px 0 14px;"></div>
        <p style="font-size:12px;color:var(--gray-400);margin-bottom:12px;">
          Info Profil Pembimbing
        </p>
        <div class="field-row">
          <div class="field">
            <label>Unit Kerja</label>
            <input type="text" name="unit_kerja" placeholder="Keperawatan, Farmasi...">
          </div>
          <div class="field">
            <label>No. Telepon</label>
            <input type="text" name="no_telepon" placeholder="08xxxxxxxxxx">
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeCreateModal()">Batal</button>
        <button type="submit" class="btn btn-teal">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Buat Akun
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     MODAL: KONFIRMASI HAPUS
════════════════════════════════════════════════ -->
<div class="modal-overlay" id="deleteModal">
  <div class="confirm-modal">
    <div class="confirm-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
        <path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
      </svg>
    </div>
    <div class="confirm-title">Hapus Akun?</div>
    <div class="confirm-sub" id="deleteSubText">Akun akan dihapus permanen dan tidak bisa dikembalikan.</div>
    <div class="confirm-actions">
      <button class="btn btn-ghost" onclick="closeDeleteModal()">Batal</button>
      <form method="POST" id="deleteForm" action="">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn" style="background:var(--red);color:white;">Ya, Hapus</button>
      </form>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════
     FORM TERSEMBUNYI: RESET PASSWORD
════════════════════════════════════════════════ -->
<form method="POST" id="resetForm" action="" style="display:none;">@csrf</form>

<!-- ═══════════════════════════════════════════════
     MODAL: EDIT AKUN (Password + No. Telepon)
════════════════════════════════════════════════ -->
<div class="modal-overlay" id="editModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px;"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        Edit Akun
      </div>
      <button class="modal-close" onclick="closeEditModal()">✕</button>
    </div>
    <form method="POST" action="" id="editForm">
      @csrf
      <div style="background:var(--gray-50);border-radius:10px;padding:12px 14px;margin-bottom:16px;">
        <div style="font-size:12px;color:var(--gray-400);margin-bottom:2px;">Akun</div>
        <div style="font-weight:700;" id="editNamaDisplay">—</div>
        <div style="font-size:12px;color:var(--gray-400);" id="editEmailDisplay">—</div>
        <span class="role-pill" id="editRolePill" style="margin-top:6px;">—</span>
      </div>

      <div class="field">
        <label>No. Telepon Baru</label>
        <input type="text" name="no_telepon" id="editNoTelepon" placeholder="08xxxxxxxxxx">
        <span style="font-size:11px;color:var(--gray-400);margin-top:2px;">Kosongkan jika tidak ingin mengubah</span>
      </div>

      <div style="border-top:1px solid var(--gray-100);margin:14px 0 16px;"></div>
      <p style="font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:12px;">Ubah Password (opsional)</p>

      <div class="field">
        <label>Password Baru</label>
        <input type="password" name="password" id="editPassword" placeholder="Minimal 6 karakter" minlength="6">
      </div>
      <div class="field">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" id="editPasswordConfirm" placeholder="Ulangi password baru">
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeEditModal()">Batal</button>
        <button type="submit" class="btn btn-teal">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Simpan Perubahan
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
// ── Edit Modal ─────────────────────────────────
function openEditModal(id, nama, email, role, noTelepon) {
  document.getElementById('editNamaDisplay').textContent  = nama;
  document.getElementById('editEmailDisplay').textContent = email;
  const pill = document.getElementById('editRolePill');
  pill.textContent = role.charAt(0).toUpperCase() + role.slice(1);
  pill.className = 'role-pill role-' + role;
  document.getElementById('editNoTelepon').value     = noTelepon || '';
  document.getElementById('editPassword').value      = '';
  document.getElementById('editPasswordConfirm').value = '';
  document.getElementById('editForm').action = '{{ url("admin/akun") }}/' + id + '/update';
  document.getElementById('editModal').classList.add('open');
}
function closeEditModal() {
  document.getElementById('editModal').classList.remove('open');
  document.getElementById('editForm').reset();
}
document.getElementById('editModal').addEventListener('click', function(e) {
  if (e.target === this) closeEditModal();
});

// ── Create Modal ───────────────────────────────
function openCreateModal() {
  document.getElementById('createModal').classList.add('open');
}
function closeCreateModal() {
  document.getElementById('createModal').classList.remove('open');
  document.getElementById('createForm').reset();
  document.getElementById('pembimbingFields').classList.remove('show');
}
function handleRoleChange() {
  const role = document.getElementById('roleSelect').value;
  const pf   = document.getElementById('pembimbingFields');
  pf.classList.toggle('show', role === 'pembimbing');
}
document.getElementById('createModal').addEventListener('click', function(e) {
  if (e.target === this) closeCreateModal();
});

// ── Delete Modal ───────────────────────────────
function confirmDelete(id, nama) {
  document.getElementById('deleteSubText').textContent =
    `Akun "${nama}" akan dihapus permanen beserta semua data terkait.`;
  document.getElementById('deleteForm').action = '{{ url("admin/akun") }}/' + id;
  document.getElementById('deleteModal').classList.add('open');
}
function closeDeleteModal() {
  document.getElementById('deleteModal').classList.remove('open');
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
  if (e.target === this) closeDeleteModal();
});

// ── Reset Password ─────────────────────────────
function resetPassword(id, nama) {
  if (!confirm(`Reset password ${nama}?`)) return;
  const form = document.getElementById('resetForm');
  form.action = '{{ url("admin/akun") }}/' + id + '/reset-password';
  form.submit();
}

// Close with Esc key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeCreateModal();
    closeDeleteModal();
    closeEditModal();
  }
});
</script>
</body>
</html>
