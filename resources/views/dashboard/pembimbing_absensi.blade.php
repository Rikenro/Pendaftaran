<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rekap Absensi — Pembimbing RSJ Tampan</title>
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
.user-info{flex:1;min-width:0;}.user-name{font-size:13px;font-weight:600;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}.user-role{font-size:11px;color:rgba(255,255,255,0.4);}
.logout-btn{background:none;border:none;color:rgba(255,255,255,0.4);cursor:pointer;padding:4px;}.logout-btn:hover{color:var(--red);}
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;}
.topbar{background:white;border-bottom:1px solid var(--gray-200);padding:0 2rem;height:64px;display:flex;align-items:center;}
.topbar-title{font-size:18px;font-weight:700;}
.content{padding:2rem;flex:1;}
.page-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:1.75rem;gap:1rem;flex-wrap:wrap;}
.page-title{font-size:22px;font-weight:800;}
.page-sub{font-size:13px;color:var(--gray-400);margin-top:3px;}
.card{background:white;border:1px solid var(--gray-200);border-radius:16px;overflow:hidden;}
table{width:100%;border-collapse:collapse;}
th{font-size:11px;font-weight:700;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.04em;padding:10px 14px;text-align:left;border-bottom:1px solid var(--gray-100);background:var(--gray-50);}
td{font-size:13px;padding:11px 14px;border-bottom:1px solid var(--gray-100);vertical-align:middle;}
tr:last-child td{border-bottom:none;}
tr:hover td{background:var(--gray-50);}
.badge{display:inline-flex;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;}
.badge-hadir{background:#D1FAE5;color:#065F46;}
.badge-izin{background:#DBEAFE;color:#1E3A8A;}
.badge-sakit{background:#FEF3C7;color:#92400E;}
.badge-alpha{background:#FEE2E2;color:#991B1B;}
.alert{padding:12px 16px;border-radius:12px;font-size:13px;font-weight:500;margin-bottom:1.25rem;}
.alert-success{background:#D1FAE5;color:#065F46;border:1px solid #A7F3D0;}
.alert-error{background:#FEE2E2;color:#991B1B;border:1px solid #FECACA;}
.btn{padding:9px 18px;border-radius:10px;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all 0.15s;display:inline-flex;align-items:center;gap:6px;}
.btn-teal{background:var(--teal);color:white;}.btn-teal:hover{background:var(--teal-dark);}
.btn-ghost{background:white;border:1.5px solid var(--gray-200);color:var(--gray-600);}.btn-ghost:hover{background:var(--gray-50);}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);backdrop-filter:blur(3px);z-index:500;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:white;border-radius:20px;padding:2rem;width:480px;max-width:92vw;animation:slideUp 0.25s ease;}
.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;}
.modal-title{font-size:17px;font-weight:800;color:var(--gray-900);}
.modal-close{background:none;border:none;color:var(--gray-400);cursor:pointer;padding:4px;border-radius:6px;font-size:18px;line-height:1;}
.modal-close:hover{color:var(--gray-900);background:var(--gray-100);}
.field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px;}
.field label{font-size:11px;font-weight:700;color:var(--gray-600);text-transform:uppercase;letter-spacing:0.05em;}
.field input,.field select,.field textarea{padding:10px 13px;border:1.5px solid var(--gray-200);border-radius:10px;font-family:var(--font);font-size:13px;color:var(--gray-900);outline:none;transition:border-color 0.15s;}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--teal);}
.field textarea{resize:vertical;min-height:70px;}
.modal-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:1.5rem;}
@keyframes slideUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}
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
  .table-responsive{overflow-x:auto;margin:0 -1.25rem;padding:0 1.25rem;}
}
@media (max-width:576px){
  .page-header{flex-direction:column;align-items:stretch;}
  .page-header .btn{width:100%;justify-content:center;}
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
  <a href="{{ route('pembimbing.dashboard') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>Dashboard
  </a>
  <a href="{{ route('pembimbing.peserta') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Peserta Bimbingan
    @if($jumlahMenungguVerifikasi > 0)
      <span class="nav-badge" title="{{ $jumlahMenungguVerifikasi }} peserta menunggu verifikasi selesai">{{ $jumlahMenungguVerifikasi }}</span>
    @endif
  </a>
  <a href="{{ route('pembimbing.absensi') }}" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Rekap Absensi
  </a>
  <a href="{{ route('pembimbing.daily-report') }}" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>Daily Report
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
    <div class="topbar-title">Rekap Absensi</div>
  </div>
  <div class="content">

    @if(session('success'))<div class="alert alert-success">✓ {{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-error">✗ {{ session('error') }}</div>@endif
    @if($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <div class="page-header">
      <div>
        <div class="page-title">Rekap Absensi Peserta</div>
        <div class="page-sub">Semua catatan absensi peserta bimbingan Anda</div>
      </div>
      <button class="btn btn-teal" onclick="openAbsensiModal()">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Absensi
      </button>
    </div>

    <div class="card">
      <div class="table-responsive">
      <table>
        <thead><tr><th>Peserta</th><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Status</th><th>Keterangan</th></tr></thead>
        <tbody>
          @forelse($absensi as $ab)
          <tr>
            <td>
              <div style="font-weight:600;">{{ $ab->peserta->nama ?? '—' }}</div>
              <div style="font-size:11px;color:var(--gray-400);">{{ $ab->peserta->nim ?? '' }}</div>
            </td>
            <td>{{ \Carbon\Carbon::parse($ab->tanggal)->isoFormat('ddd, D MMM Y') }}</td>
            <td>{{ $ab->waktu_masuk ? substr($ab->waktu_masuk, 0, 5) : '—' }}</td>
            <td>{{ $ab->waktu_keluar ? substr($ab->waktu_keluar, 0, 5) : '—' }}</td>
            <td style="color:var(--gray-400);font-size:12px;">
              @if($ab->waktu_masuk && $ab->waktu_keluar)
                @php
                  $masuk = \Carbon\Carbon::parse($ab->tanggal->format('Y-m-d') . ' ' . $ab->waktu_masuk);
                  $keluar = \Carbon\Carbon::parse($ab->tanggal->format('Y-m-d') . ' ' . $ab->waktu_keluar);
                  $diff = $masuk->diffInMinutes($keluar);
                @endphp
                {{ floor($diff/60) }}j {{ $diff%60 }}m
              @else —
              @endif
            </td>
            <td><span class="badge badge-{{ $ab->status }}">{{ ucfirst($ab->status) }}</span></td>
            <td style="font-size:12px;color:var(--gray-600);">{{ $ab->keterangan ?: '—' }}</td>
          </tr>
          @empty
          <tr><td colspan="7" style="text-align:center;color:var(--gray-400);padding:2.5rem;">Belum ada data absensi</td></tr>
          @endforelse
        </tbody>
      </table>
      </div>
      @if($absensi->hasPages())
        <div style="padding:1rem;display:flex;justify-content:center;">{{ $absensi->links() }}</div>
      @endif
    </div>
  </div>
</div>

<!-- MODAL TAMBAH ABSENSI -->
<div class="modal-overlay" id="absensiModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--teal)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px;"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        Tambah / Update Absensi
      </div>
      <button class="modal-close" onclick="closeAbsensiModal()">✕</button>
    </div>
    <form method="POST" action="{{ route('pembimbing.absensi.store') }}" id="absensiForm">
      @csrf
      <div class="field">
        <label>Peserta</label>
        <select name="peserta_id" required>
          <option value="">— Pilih peserta —</option>
          @foreach($pesertaList as $p)
            <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->nim }})</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label>Tanggal</label>
        <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}">
      </div>
      <div class="field">
        <label>Status Kehadiran</label>
        <select name="status" required>
          <option value="hadir">✅ Hadir</option>
          <option value="izin">📝 Izin</option>
          <option value="sakit">🤒 Sakit</option>
          <option value="alpha">❌ Alpha</option>
        </select>
      </div>
      <div class="field">
        <label>Keterangan (opsional)</label>
        <textarea name="keterangan" placeholder="Masukkan keterangan... (misal: izin keperluan keluarga, sakit dengan surat dokter, dll)"></textarea>
      </div>
      <div style="background:#FEF3C7;border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:12px;color:#92400E;">
        <strong>ℹ️ Catatan:</strong> Jika sudah ada absensi pada tanggal yang dipilih, data akan diperbarui.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeAbsensiModal()">Batal</button>
        <button type="submit" class="btn btn-teal">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Simpan Absensi
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openAbsensiModal() {
  document.getElementById('absensiModal').classList.add('open');
}
function closeAbsensiModal() {
  document.getElementById('absensiModal').classList.remove('open');
  document.getElementById('absensiForm').reset();
  document.querySelector('[name="tanggal"]').value = '{{ date("Y-m-d") }}';
}
document.getElementById('absensiModal').addEventListener('click', function(e) {
  if (e.target === this) closeAbsensiModal();
});
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeAbsensiModal();
});
function toggleSidebar() {
  document.querySelector('.sidebar').classList.toggle('open');
  document.getElementById('sidebarOverlay').classList.toggle('open');
}
</script>
</body>
</html>
