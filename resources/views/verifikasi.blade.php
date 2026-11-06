<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verifikasi Surat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Lora:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
  <div style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:16px;">
    <div style="width:100%; max-width:380px;">
      <div style="text-align:center; margin-bottom:20px;">
        <div style="width:48px; height:48px; border-radius:10px; background:var(--primary-700); color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; overflow:hidden;">
          <img src="{{ $logoUrl }}" alt="Logo" style="width:100%; height:100%; object-fit:contain;" onerror="this.style.display='none'; document.getElementById('shieldIcon').style.display='block';">
          <span id="shieldIcon" style="display:none;"><x-icon name="shield" :size="22" /></span>
        </div>
        <p class="text-muted" style="margin:0;">Verifikasi Surat Rekomendasi</p>
      </div>

      <div class="card">
        @if ($surat)
          <div style="text-align:center; margin-bottom:16px;">
            <div style="color:var(--emerald);"><x-icon name="check-circle" :size="44" /></div>
            <p style="font-weight:700; font-size:17.5px; margin-top:8px; color:var(--emerald-hover);">SURAT TERVERIFIKASI</p>
            <p style="font-size:12px; color:#64748B; margin-top:2px;">Dokumen Resmi Sah Terdaftar di Server E-Surat FITK</p>
          </div>
          <dl class="data-list">
            <dt>Nomor Surat</dt><dd style="text-align:right; font-weight:500;">{{ $surat->nomor_surat }}</dd>
            <dt>Nama</dt><dd style="text-align:right;">{{ $surat->pengajuan->mahasiswa->nama ?? '-' }}</dd>
            <dt>NIM</dt><dd style="text-align:right;">{{ $surat->pengajuan->mahasiswa->nim ?? '-' }}</dd>
            <dt>Jenis Surat</dt><dd style="text-align:right;">{{ $surat->pengajuan->jenisSurat->nama ?? '-' }}</dd>
            <dt>Tanggal Terbit</dt><dd style="text-align:right;">{{ $surat->tanggal_surat ? $surat->tanggal_surat->translatedFormat('j F Y') : '-' }}</dd>
            <dt>Status</dt><dd style="text-align:right;"><span class="badge badge-disetujui">Selesai &amp; Sah</span></dd>
          </dl>
        @else
          <div style="text-align:center;">
            <div style="color:var(--status-error);"><x-icon name="x-circle" :size="44" /></div>
            <p style="font-weight:700; font-size:17.5px; margin-top:8px; color:var(--status-error);">Kode Tidak Ditemukan</p>
            <div style="display:inline-block; font-size:11.5px; font-weight:800; background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; padding:3px 12px; border-radius:999px; margin-top:4px;">
              STATUS: TIDAK RESMI / TIDAK VALID
            </div>
            <p class="text-muted" style="font-size:13px; margin-top:10px; line-height:1.6;">
              Surat dengan kode ini tidak terdaftar di server sistem atau dokumen telah mengalami manipulasi/pemalsuan data secara ilegal. QR Code resmi Dekanat FITK terhubung langsung ke database server sistem untuk mendeteksi integritas dokumen.
            </p>
          </div>
        @endif
      </div>
    </div>
  </div>
</body>
</html>
