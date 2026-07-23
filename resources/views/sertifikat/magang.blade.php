<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sertifikat Magang - RSJ Tampan</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

/* ── Screen: tampilkan halaman di tengah ── */
body {
    background: #e0e0e0;
    font-family: 'Georgia', 'Times New Roman', serif;
    color: #1a1a1a;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 24px 0 80px 0;
}

/* ── Kertas A4 Landscape ── */
.page {
    width: 297mm;
    height: 210mm;
    background: #ffffff;
    position: relative;
    box-shadow: 0 4px 24px rgba(0,0,0,0.18);
    overflow: hidden;
    flex-shrink: 0;
}

.b1 {
    position: absolute;
    top: 8mm; left: 8mm; right: 8mm; bottom: 8mm;
    border: 2px solid #1a5276;
    pointer-events: none;
}
.b2 {
    position: absolute;
    top: 10.5mm; left: 10.5mm; right: 10.5mm; bottom: 10.5mm;
    border: 0.8px solid #2e86c1;
    pointer-events: none;
}

/* ── Konten wrapper ── */
.content {
    position: absolute;
    top: 14mm; left: 16mm; right: 16mm; bottom: 14mm;
    text-align: center;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.cert-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 0;
}
.cert-ttd {
    flex-shrink: 0;
    padding-bottom: 8mm;
}

/* ── Header ── */
.header {
    display: table;
    width: 100%;
    padding-bottom: 3mm;
    margin-bottom: 3mm;
}
.header-left {
    display: table-cell;
    width: 70%;
    vertical-align: middle;
    text-align: left;
}
.header-right {
    display: table-cell;
    width: 30%;
    vertical-align: middle;
    text-align: right;
}
.logo-text {
    font-size: 15pt;
    font-weight: bold;
    color: #1a5276;
    letter-spacing: 0.5px;
    line-height: 1.2;
}
.logo-sub {
    font-size: 10pt;
    color: #555;
    font-family: Arial, sans-serif;
    margin-top: 2px;
}
.logo-region {
    font-size: 10pt;
    color: #777;
    font-family: Arial, sans-serif;
}
.logo-img {
    height: 14mm;
    width: auto;
    vertical-align: middle;
    margin-right: 4mm;
    float: left;
}

/* ── Judul ── */
.cert-label {
    font-size: 15pt;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: #555;
    font-family: Arial, sans-serif;
    margin-bottom: 2mm;
}
.cert-title {
    font-size: 30pt;
    font-weight: bold;
    letter-spacing: 4px;
    color: #1a1a1a;
    text-transform: uppercase;
    margin-bottom: 1mm;
}
.cert-title-line {
    width: 40mm;
    height: 2px;
    background: #1a5276;
    margin: 0 auto 4mm auto;
}

/* ── Penerima ── */
.given-label {
    font-size: 13pt;
    color: #666;
    font-family: Arial, sans-serif;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 2mm;
}
.recipient-name {
    font-size: 30pt;
    font-style: italic;
    color: #1a1a1a;
    text-decoration: underline;
    text-decoration-color: #1a5276;
    text-underline-offset: 3px;
    margin-bottom: 3mm;
    line-height: 1.2;
}

/* ── Deskripsi ── */
.cert-desc {
    font-size: 13pt;
    color: #333;
    line-height: 1.55;
    margin-bottom: 4mm;
    font-family: Arial, sans-serif;
}

/* ── Tabel data ── */
.data-table {
    width: auto;
    margin: 0 auto 4mm auto;
    border-collapse: collapse;
    font-size: 12pt;
    font-family: Arial, sans-serif;
}
.data-table td { padding: 2px 8px; color: #333; vertical-align: top; }
.data-table .lbl { text-align: right; color: #555; white-space: nowrap; min-width: 120px; }
.data-table .sep { text-align: center; color: #999; width: 12px; }
.data-table .val { font-weight: bold; color: #1a1a1a; text-align: left; }

/* ── Divider ── */
.divider {
    border: none;
    border-top: 1px solid #e0e0e0;
    margin: 10mm auto;
    width: 80%;
}

/* ── TTD ── */
.ttd-section { width: 100%; border-collapse: collapse; margin-top: 8mm; }
.ttd-section td { width: 50%; text-align: center; vertical-align: bottom; padding: 0 8mm; }
.ttd-date { font-size: 9pt; color: #444; font-family: Arial, sans-serif; margin-bottom: 2mm; }
.ttd-title { font-size: 9pt; color: #555; font-family: Arial, sans-serif; }
.ttd-space { height: 13mm; display: block; }
.ttd-line { border-top: 1px solid #1a1a1a; width: 55mm; margin: 0 auto 3px auto; }
.ttd-name { font-size: 9.5pt; font-weight: bold; color: #1a1a1a; font-family: Arial, sans-serif; }
.ttd-nip { font-size: 8pt; color: #666; font-family: Arial, sans-serif; margin-top: 1px; }

/* ── No. Sertifikat ── */
.cert-no {
    position: absolute;
    bottom: 0;
    left: 0; right: 0;
    text-align: center;
    font-size: 7pt;
    color: #bbb;
    font-family: Arial, sans-serif;
    font-style: italic;
}

/* ── Tombol print (tidak dicetak) ── */
.print-bar {
    width: 210mm;
    margin-top: 16px;
    display: flex;
    justify-content: center;
    gap: 12px;
}
.print-btn {
    background: #1a5276;
    color: #fff;
    border: none;
    padding: 12px 32px;
    border-radius: 6px;
    font-size: 14px;
    font-family: Arial, sans-serif;
    font-weight: bold;
    cursor: pointer;
    letter-spacing: 1px;
}
.print-btn:hover { background: #154360; }

/* ── Print rules ── */
@media print {
    @page {
        size: A4 landscape;
        margin: 0;
    }
    body {
        background: #fff !important;
        padding: 0 !important;
        display: block !important;
        min-height: 0 !important;
    }
    .page {
        width: 297mm !important;
        height: 210mm !important;
        box-shadow: none !important;
        overflow: hidden !important;
        page-break-after: avoid;
        page-break-inside: avoid;
    }
    .print-bar { display: none !important; }
    * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>
</head>
<body>

<div class="page">
    <div class="b1"></div>
    <div class="b2"></div>

    <div class="content">

        {{-- HEADER --}}
        <table class="header">
            <tr>
                <td class="header-left">
                    <img src="{{ asset('images/logo.png') }}" class="logo-img" alt="Logo RSJ Tampan">
                    <div style="display:inline-block; vertical-align:middle;">
                        <div class="logo-text">Rumah Sakit Jiwa Tampan</div>
                        <div class="logo-sub">Jl. HR. Soebrantas,kota Pekanbaru </div>
                        <div class="logo-region">Provinsi Riau</div>
                    </div>
                </td>
                <td class="header-right"></td>
            </tr>
        </table>

        {{-- KONTEN UTAMA (vertikal center) --}}
        <div class="cert-main">
        <div class="cert-label">Sertifikat</div>
        <div class="cert-title">Magang</div>
        <div class="cert-title-line"></div>

        {{-- PENERIMA --}}
        <div class="given-label">Diberikan Kepada</div>
        <div class="recipient-name">{{ $peserta->nama }}</div>

        {{-- DESKRIPSI --}}
        <div class="cert-desc">
            Telah melaksanakan kegiatan <strong>Magang / Praktik Kerja Lapangan (PKL)</strong><br>
            di <strong>Rumah Sakit Jiwa Tampan Provinsi Riau</strong><br>
            dengan baik dan penuh tanggung jawab.
        </div>

        {{-- DATA PESERTA --}}
        <table class="data-table">
            <tr>
                <td class="lbl">Unit Kerja</td>
                <td class="sep">:</td>
                <td class="val">{{ $peserta->divisi ?? ($peserta->unitKerja->nama ?? '-') }}</td>
            </tr>
            <tr>
                <td class="lbl">Periode Magang</td>
                <td class="sep">:</td>
                <td class="val">
                    {{ \Carbon\Carbon::parse($peserta->tanggal_mulai)->translatedFormat('d F Y') }}
                    &ndash;
                    {{ \Carbon\Carbon::parse($peserta->tanggal_selesai)->translatedFormat('d F Y') }}
                </td>
            </tr>
        </table>

        </div>{{-- end .cert-main --}}

        {{-- TANDA TANGAN --}}
        <div class="cert-ttd">
        <table class="ttd-section">
            <tr>
                {{-- Kolom Pembimbing (tanpa tanggal) --}}
                <td>
                    <div class="ttd-title">Pembimbing Lapangan,</div>
                    <span class="ttd-space"></span>
                    <div class="ttd-line"></div>
                    <div class="ttd-name">{{ $peserta->pembimbing->nama ?? '......................................' }}</div>
                    <div class="ttd-nip">
                        @if(!empty($peserta->pembimbing->nip))
                            NIP. {{ $peserta->pembimbing->nip }}
                        @else
                            &nbsp;
                        @endif
                    </div>
                </td>
                {{-- Kolom Direktur (tanggal di atas) --}}
                <td>
                    <div class="ttd-date">Pekanbaru, {{ \Carbon\Carbon::parse($peserta->tanggal_selesai)->translatedFormat('d F Y') }}</div>
                    <div class="ttd-title">Direktur RSJ Tampan,</div>
                    <span class="ttd-space"></span>
                    <div class="ttd-line"></div>
                    <div class="ttd-name">......................................</div>
                    <div class="ttd-nip">&nbsp;</div>
                </td>
            </tr>
        </table>
        <div class="cert-no">No. {{ $nomorSertifikat }}</div>
        </div>{{-- end .cert-ttd --}}

    </div>{{-- end .content --}}
</div>{{-- end .page --}}

<div class="print-bar">
    <button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</div>

<script>
    window.onload = function() {
        setTimeout(function() { window.print(); }, 500);
    };
</script>

</body>
</html>
