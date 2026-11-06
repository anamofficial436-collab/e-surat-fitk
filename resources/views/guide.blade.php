<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Panduan resmi alur pengajuan persuratan digital mahasiswa FITK UIN Siber Syekh Nurjati Cirebon.">
  <title>Panduan Pengajuan Surat — E-Surat FITK UIN Siber Cirebon</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lora:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    :root {
      --navy: #0F172A;
      --navy-light: #1E293B;
      --emerald: #065F46;
      --emerald-dark: #064E3B;
      --emerald-light: #D1FAE5;
      --emerald-accent: #34D399;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', system-ui, sans-serif; background: #F8FAFC; color: #1E293B; line-height: 1.6; }
    a { text-decoration: none; color: inherit; }

    .gd-header {
      position: sticky; top: 0; z-index: 50;
      background: rgba(255,255,255,0.95); backdrop-filter: blur(12px);
      border-bottom: 1px solid #E2E8F0;
    }
    .gd-header-inner {
      max-width: 1100px; margin: 0 auto; padding: 0 24px; height: 72px;
      display: flex; align-items: center; justify-content: space-between;
    }
    .gd-brand { display: flex; align-items: center; gap: 12px; }
    .gd-brand img { height: 42px; width: auto; object-fit: contain; }
    .gd-brand-text strong { display: block; font-size: 18px; font-weight: 800; color: var(--navy); }
    .gd-brand-text span { font-size: 11px; color: #64748B; font-weight: 500; }
    .gd-header-actions { display: flex; align-items: center; gap: 16px; }
    .gd-link-back { font-size: 13.5px; font-weight: 600; color: #475569; display: flex; align-items: center; gap: 6px; }
    .gd-link-back:hover { color: var(--emerald); }
    .gd-btn-login {
      padding: 9px 18px; border-radius: 10px; background: var(--emerald); color: white;
      font-weight: 700; font-size: 13px; transition: background .2s;
    }
    .gd-btn-login:hover { background: var(--emerald-dark); }

    .gd-hero {
      background: linear-gradient(135deg, rgba(15,23,42,0.94) 0%, rgba(6,95,70,0.90) 100%),
                  url('{{ asset('img/gedung-kampus.jpg') }}') center/cover no-repeat;
      color: white; padding: 64px 24px 72px; text-align: center;
    }
    .gd-hero-inner { max-width: 800px; margin: 0 auto; }
    .gd-badge {
      display: inline-block; font-size: 11px; font-weight: 800; letter-spacing: 0.08em;
      text-transform: uppercase; color: #6EE7B7; background: rgba(6,95,70,0.3);
      padding: 5px 14px; border-radius: 999px; border: 1px solid rgba(52,211,153,0.3); margin-bottom: 16px;
    }
    .gd-hero h1 { font-size: clamp(1.8rem, 4vw, 2.75rem); font-weight: 800; font-family: 'Lora', serif; line-height: 1.25; margin-bottom: 16px; }
    .gd-hero p { font-size: 15px; color: #CBD5E1; line-height: 1.7; max-width: 650px; margin: 0 auto; }

    .gd-container { max-width: 900px; margin: 0 auto; padding: 56px 24px 72px; }

    .gd-step-card {
      background: white; border: 1px solid #E2E8F0; border-radius: 18px; padding: 28px;
      margin-bottom: 24px; display: flex; gap: 24px; align-items: flex-start;
      box-shadow: 0 4px 16px rgba(0,0,0,0.03); transition: transform .15s, box-shadow .2s;
    }
    .gd-step-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
    .gd-step-number {
      width: 48px; height: 48px; border-radius: 14px; background: var(--emerald); color: white;
      display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800;
      flex-shrink: 0; box-shadow: 0 4px 12px rgba(6,95,70,0.3);
    }
    .gd-step-content h3 { font-size: 17px; font-weight: 800; color: var(--navy); margin-bottom: 8px; }
    .gd-step-content p { font-size: 14px; color: #475569; line-height: 1.7; }
    .gd-step-list { margin-top: 12px; padding-left: 20px; font-size: 13.5px; color: #334155; }
    .gd-step-list li { margin-bottom: 6px; }

    .gd-step-docusign {
      background: #F0FDF4; border: 2px solid #A7F3D0;
    }
    .gd-step-docusign .gd-step-number {
      background: #047857;
    }

    .gd-cta-box {
      background: var(--navy); border-radius: 24px; padding: 40px 32px; text-align: center;
      color: white; margin-top: 48px; box-shadow: 0 16px 36px rgba(15,23,42,0.2);
    }
    .gd-cta-box h3 { font-size: 22px; font-weight: 800; font-family: 'Lora', serif; margin-bottom: 10px; }
    .gd-cta-box p { font-size: 14px; color: #94A3B8; max-width: 550px; margin: 0 auto 24px; line-height: 1.6; }
    .gd-cta-btn {
      display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px;
      border-radius: 12px; background: var(--emerald); color: white; font-weight: 700; font-size: 14px;
      box-shadow: 0 6px 20px rgba(6,95,70,0.4); transition: background .2s;
    }
    .gd-cta-btn:hover { background: var(--emerald-dark); }

    .gd-footer { background: var(--navy); color: #94A3B8; text-align: center; padding: 32px 24px; font-size: 12px; }

    @media (max-width: 640px) {
      .gd-step-card { flex-direction: column; gap: 16px; padding: 20px; }
      .gd-step-number { width: 40px; height: 40px; font-size: 17px; }
    }
  </style>
</head>
<body>

<header class="gd-header">
  <div class="gd-header-inner">
    <a href="{{ url('/') }}" class="gd-brand">
      <img src="{{ $logoUrl }}" alt="Logo FITK" onerror="this.src='{{ asset('img/logo-default.png') }}'">
      <div class="gd-brand-text">
        <strong>E-Surat <span style="color:var(--emerald)">FITK</span></strong>
        <span>UIN Siber Syekh Nurjati Cirebon</span>
      </div>
    </a>
    <div class="gd-header-actions">
      <a href="{{ url('/') }}" class="gd-link-back">
        &larr; Beranda
      </a>
      <a href="{{ route('login') }}" class="gd-btn-login">
        Masuk / Login
      </a>
    </div>
  </div>
</header>

<main>
  <section class="gd-hero">
    <div class="gd-hero-inner">
      <span class="gd-badge">Pedoman Resmi Mahasiswa</span>
      <h1>Panduan Tata Cara Pengajuan Surat Akademik FITK</h1>
      <p>Petunjuk praktis pengajuan surat mandiri, persyaratan berkas, otorisasi DocuSign UIN SSC, hingga penerbitan surat resmi bertanda tangan digital dan QR Code.</p>
    </div>
  </section>

  <div class="gd-container">
    <!-- Langkah 1 -->
    <div class="gd-step-card">
      <div class="gd-step-number">1</div>
      <div class="gd-step-content">
        <h3>Login Akun &amp; Lengkapi Profil Mahasiswa</h3>
        <p>Masuk ke portal E-Surat menggunakan <strong>NIM</strong> dan password portal Anda. Buka menu <strong>Profil Saya</strong> untuk memastikan nomor WhatsApp aktif dan alamat domisili sudah terisi, serta unggah <strong>Foto Profil / Avatar terbaru</strong>.</p>
      </div>
    </div>

    <!-- Langkah 2 -->
    <div class="gd-step-card">
      <div class="gd-step-number">2</div>
      <div class="gd-step-content">
        <h3>Pilih Jenis Surat Yang Dibutuhkan</h3>
        <p>Pada dasbor mahasiswa, klik tombol <strong>"Buat Pengajuan"</strong>. Sistem menyediakan 4 Layanan Utama Non-siCagur (Surat Izin Observasi Mata Kuliah, Surat SK Pembimbing Skripsi, Surat Keterangan Lulus / SKL, dan Surat Rekomendasi Beasiswa) serta 3 Lembar Persetujuan Khusus (Cuti, Mutasi, dan Aktif Kembali).</p>
      </div>
    </div>

    <!-- Langkah 3 -->
    <div class="gd-step-card">
      <div class="gd-step-number">3</div>
      <div class="gd-step-content">
        <h3>Unggah Dokumen Persyaratan Digital</h3>
        <p>Siapkan berkas persyaratan sesuai formulir (KHS, Bukti Pembayaran UKT, Cover Skripsi, dsb.) dalam format <strong>PDF atau gambar (JPG/PNG)</strong> dengan ukuran maksimal 5MB per berkas. Pastikan dokumen hasil scan terbaca tajam dan tidak buram.</p>
      </div>
    </div>

    <!-- Langkah 4: DocuSign -->
    <div class="gd-step-card gd-step-docusign">
      <div class="gd-step-number">4</div>
      <div class="gd-step-content">
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:8px;">
          <h3 style="color:#065F46; margin-bottom:0;">Khusus Alur 3 Lembar Persetujuan (Cuti, Mutasi, Aktif)</h3>
          <span style="font-size:10.5px; font-weight:800; background:#D1FAE5; color:#065F46; padding:3px 10px; border-radius:999px;">DocuSign UIN SSC</span>
        </div>
        <p>Mahasiswa mengunduh templat lembar persetujuan untuk ditandatangani via <strong>DocuSign UIN SSC</strong>. Setelah di-acc, lembar persetujuan tersebut dan berkas persyaratan diunggah kembali sebagai syarat pengajuan. Jika belum di-acc atau berkas tidak lengkap, sistem akan otomatis menolak pengajuan:</p>
        <ol class="gd-step-list">
          <li>Unduh draf resmi lembar persetujuan melalui tombol <strong>"Unduh Draf (PDF)"</strong> pada katalog layanan.</li>
          <li>Kunjungi portal resmi <a href="https://docusign.uinssc.ac.id" target="_blank" rel="noopener" style="color:#065F46; font-weight:700; text-decoration:underline;">docusign.uinssc.ac.id</a> untuk meminta persetujuan tanda tangan digital Dosen PA dan Pimpinan Jurusan.</li>
          <li>Setelah di-acc lengkap, unggah file PDF yang telah ber-TTD DocuSign beserta seluruh berkas persyaratan ke formulir pengajuan di E-Surat FITK.</li>
        </ol>
      </div>
    </div>

    <!-- Langkah 5 -->
    <div class="gd-step-card">
      <div class="gd-step-number">5</div>
      <div class="gd-step-content">
        <h3>Pantau Status Real-Time &amp; Unduh Surat Sah Ber-QR Code Server</h3>
        <p>Pantau perkembangan surat melalui linimasa: <strong>Diajukan &rarr; Verifikasi TU &rarr; Selesai</strong>. Jika telah <strong>Selesai</strong>, unduh surat resmi ber-QR Code Dekanat FITK langsung dari dasbor Anda.</p>
        <div style="margin-top:12px; background:#F0FDF4; border:1px solid #BBF7D0; border-radius:10px; padding:12px 16px; font-size:12.5px; color:#14532D; line-height:1.6;">
          <strong>Keamanan Dokumen &amp; Validasi QR Code Server:</strong> QR Code pada setiap surat resmi terhubung langsung ke server sistem E-Surat FITK. Apabila dokumen surat diubah, dipalsukan, atau dimanipulasi secara ilegal, saat QR Code tersebut di-scan, sistem akan otomatis mendeteksi ketidaksesuaian data dan menyatakan status surat adalah <strong>&ldquo;Tidak Resmi / Tidak Valid&rdquo;</strong>.
        </div>
      </div>
    </div>

    <!-- CTA Box -->
    <div class="gd-cta-box">
      <h3>Mulai Pengajuan Surat Anda Sekarang</h3>
      <p>Layanan persuratan digital terpadu Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon.</p>
      <a href="{{ route('login') }}" class="gd-cta-btn">
        Masuk / Login Sekarang &rarr;
      </a>
    </div>
  </div>
</main>

<footer class="gd-footer">
  <p>&copy; {{ date('Y') }} Fakultas Ilmu Tarbiyah dan Keguruan — UIN Siber Syekh Nurjati Cirebon.</p>
</footer>

</body>
</html>

