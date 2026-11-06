<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portal persuratan digital FITK UIN Siber Syekh Nurjati Cirebon — ajukan surat rekomendasi, perizinan, dan akademik secara online cepat dan transparan.">
  <title>E-Surat FITK — Portal Persuratan Digital UIN Siber Syekh Nurjati Cirebon</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lora:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <style>
    :root {
      --navy:           #0F172A;
      --navy-light:     #1E293B;
      --navy-dark:      #020617;
      --emerald:        #065F46;
      --emerald-dark:   #064E3B;
      --emerald-light:  #D1FAE5;
      --emerald-accent: #34D399;
      --emerald-subtle: #ECFDF5;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', system-ui, sans-serif; background: #F8FAFC; color: #1E293B; line-height: 1.6; }
    a { text-decoration: none; color: inherit; }

    /* ── Navbar ── */
    .lp-nav {
      position: sticky; top: 0; z-index: 50;
      background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(12px);
      border-top: 3.5px solid var(--emerald);
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 2px 10px rgba(6, 95, 70, 0.05);
    }
    .lp-nav-inner {
      max-width: 1240px; margin: 0 auto; padding: 0 24px;
      height: 74px; display: flex; align-items: center; justify-content: space-between;
    }
    .lp-brand { display: flex; align-items: center; gap: 14px; }
    .lp-brand-logo { height: 46px; width: auto; object-fit: contain; }
    .lp-brand-logo-fallback {
      width: 42px; height: 42px; border-radius: 10px;
      background: var(--emerald); color: white;
      display: flex; align-items: center; justify-content: center;
      font-weight: 800; font-size: 19px;
    }
    .lp-brand-text strong { display: block; font-size: 18px; font-weight: 800; color: var(--navy); line-height: 1.2; }
    .lp-brand-text span { font-size: 11px; color: #64748B; font-weight: 600; display: block; }
    
    .lp-nav-links { display: none; gap: 28px; font-size: 14px; font-weight: 600; color: #475569; }
    @media (min-width: 860px) { .lp-nav-links { display: flex; } }
    .lp-nav-links a:hover { color: var(--emerald); }

    .lp-nav-cta {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 10px 22px; border-radius: 10px;
      background: var(--emerald); color: white;
      font-weight: 700; font-size: 13.5px;
      box-shadow: 0 4px 14px rgba(6, 95, 70, 0.3);
      transition: background .2s, transform .15s, box-shadow .2s;
    }
    .lp-nav-cta:hover { background: var(--emerald-dark); transform: translateY(-1px); box-shadow: 0 6px 18px rgba(6, 95, 70, 0.4); }
    .lp-nav-cta-dashboard {
      background: var(--emerald-subtle); color: var(--emerald); border: 1.5px solid #A7F3D0; box-shadow: none;
    }
    .lp-nav-cta-dashboard:hover { background: #D1FAE5; transform: translateY(-1px); }

    /* ── Hero Section Lapang & Elegan dengan Background Gedung FITK UINSSC ── */
    .lp-hero {
      position: relative;
      background-color: var(--navy);
      background-image:
        linear-gradient(135deg, rgba(15, 23, 42, 0.94) 0%, rgba(15, 23, 42, 0.88) 45%, rgba(6, 95, 70, 0.86) 100%),
        url('{{ asset('img/gedung-kampus.jpeg') }}');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      color: white;
      padding: 88px 24px 96px;
      overflow: hidden;
    }
    .lp-hero-inner {
      max-width: 920px; margin: 0 auto;
      text-align: center;
    }

    .lp-hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 7px 18px; border-radius: 999px;
      background: rgba(6, 95, 70, 0.4); border: 1px solid rgba(52, 211, 153, 0.4);
      color: #6EE7B7; font-size: 12px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase;
      margin-bottom: 22px;
    }
    .lp-hero-badge span {
      width: 8px; height: 8px; border-radius: 50%; background: #34D399;
      box-shadow: 0 0 10px #34D399; animation: pulse 2s infinite;
    }
    @keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: .4; transform: scale(0.85); } }

    .lp-hero h1 {
      font-size: clamp(2.3rem, 4.8vw, 3.6rem); font-weight: 800; line-height: 1.22;
      margin-bottom: 22px; font-family: 'Lora', Georgia, serif;
    }
    .lp-hero h1 em { color: #34D399; font-style: normal; }
    .lp-hero p {
      font-size: 16.5px; color: #E2E8F0; line-height: 1.8;
      max-width: 760px; margin: 0 auto 34px;
    }
    .lp-hero-btns { display: flex; justify-content: center; flex-wrap: wrap; gap: 14px; }
    .lp-btn-hero {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 14px 28px; border-radius: 12px; font-weight: 700; font-size: 15px;
      transition: all .2s;
    }
    .lp-btn-hero-primary {
      background: var(--emerald); color: white;
      box-shadow: 0 8px 24px rgba(6, 95, 70, 0.45);
    }
    .lp-btn-hero-primary:hover { background: var(--emerald-dark); transform: translateY(-2px); box-shadow: 0 10px 28px rgba(6, 95, 70, 0.55); }
    .lp-btn-hero-secondary {
      background: rgba(255, 255, 255, 0.1); color: #F1F5F9;
      border: 1px solid rgba(255, 255, 255, 0.25); backdrop-filter: blur(8px);
    }
    .lp-btn-hero-secondary:hover { background: rgba(255, 255, 255, 0.2); color: white; }

    /* Stats baris hero */
    .lp-hero-stats {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
      margin: 44px auto 0; padding-top: 32px; border-top: 1px solid rgba(255, 255, 255, 0.14);
      max-width: 720px;
    }
    .lp-hero-stat strong { display: block; font-size: 26px; font-weight: 800; }
    .lp-hero-stat span { font-size: 12.5px; color: #CBD5E1; font-weight: 500; margin-top: 4px; display: block; }

    /* ── Section Umum ── */
    .lp-section { padding: 76px 24px; }
    .lp-section-inner { max-width: 1240px; margin: 0 auto; }
    .lp-section-label {
      display: inline-block; font-size: 11.5px; font-weight: 800; letter-spacing: 0.08em;
      text-transform: uppercase; color: var(--emerald); background: var(--emerald-subtle);
      padding: 4px 14px; border-radius: 999px; border: 1px solid #A7F3D0; margin-bottom: 12px;
    }
    .lp-section-title {
      font-size: clamp(1.75rem, 3.2vw, 2.35rem); font-weight: 800;
      color: var(--navy); margin-bottom: 10px; font-family: 'Lora', Georgia, serif;
    }
    .lp-section-desc { font-size: 15px; color: #64748B; max-width: 620px; line-height: 1.65; }

    /* ── Grid Layanan 4 Kolom ── */
    .lp-grid-4 {
      display: grid; grid-template-columns: 1fr; gap: 24px; margin-top: 36px;
    }
    @media (min-width: 640px)  { .lp-grid-4 { grid-template-columns: 1fr 1fr; } }
    @media (min-width: 1024px) { .lp-grid-4 { grid-template-columns: repeat(4, 1fr); } }

    .lp-card-layanan {
      background: white; border: 1px solid #E2E8F0; border-radius: 18px; padding: 26px;
      display: flex; flex-direction: column; justify-content: space-between;
      box-shadow: 0 4px 16px rgba(0,0,0,0.02);
      transition: box-shadow .2s, border-color .2s, transform .15s;
    }
    .lp-card-layanan:hover {
      box-shadow: 0 12px 32px rgba(6, 95, 70, 0.08); border-color: #A7F3D0; transform: translateY(-3px);
    }
    .lp-card-icon {
      width: 46px; height: 46px; border-radius: 14px;
      background: var(--emerald-subtle); color: var(--emerald);
      display: flex; align-items: center; justify-content: center; margin-bottom: 14px;
      transition: background .2s, color .2s;
    }
    .lp-card-layanan:hover .lp-card-icon { background: var(--emerald); color: white; }
    .lp-card-badge {
      font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 999px;
      background: #F1F5F9; color: #475569;
    }
    .lp-card-title { font-size: 15.5px; font-weight: 800; color: var(--navy); margin: 12px 0 8px; line-height: 1.35; }
    .lp-card-desc { font-size: 13px; color: #64748B; line-height: 1.6; flex: 1; }
    .lp-card-footer { margin-top: 20px; padding-top: 16px; border-top: 1px solid #F1F5F9; }

    /* ── Grid 3 Lembar Persetujuan Spesifik ── */
    .lp-grid-3 {
      display: grid; grid-template-columns: 1fr; gap: 24px; margin-top: 36px;
    }
    @media (min-width: 768px) { .lp-grid-3 { grid-template-columns: repeat(3, 1fr); } }

    .lp-card-persetujuan {
      background: white; border: 2px solid #D1FAE5; border-radius: 20px; padding: 28px;
      display: flex; flex-direction: column; justify-content: space-between;
      box-shadow: 0 4px 18px rgba(6, 95, 70, 0.04);
      transition: box-shadow .2s, border-color .2s, transform .15s;
    }
    .lp-card-persetujuan:hover {
      box-shadow: 0 16px 36px rgba(6, 95, 70, 0.12); border-color: var(--emerald); transform: translateY(-3px);
    }
    .lp-badge-emerald {
      background: var(--emerald-subtle); color: var(--emerald); border: 1px solid #A7F3D0;
      font-size: 11px; font-weight: 700; padding: 3px 12px; border-radius: 999px;
    }

    /* Tombol Aksi */
    .lp-btn-masuk {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      width: 100%; padding: 11px 16px; border-radius: 10px;
      background: var(--emerald); color: white;
      font-weight: 700; font-size: 13px;
      transition: background .2s;
    }
    .lp-btn-masuk:hover { background: var(--emerald-dark); }
    .lp-btn-masuk.disabled { background: #94A3B8; cursor: not-allowed; opacity: .7; }
    
    .lp-btn-unduh {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      width: 100%; padding: 10px 16px; border-radius: 10px;
      background: white; color: var(--emerald);
      border: 1.5px solid var(--emerald);
      font-weight: 700; font-size: 13px;
      transition: background .2s, color .2s;
      margin-bottom: 10px;
    }
    .lp-btn-unduh:hover { background: var(--emerald-subtle); }

    .lp-periode-tutup {
      display: block; text-align: center; font-size: 11.5px; color: #DC2626;
      font-weight: 600; margin-bottom: 8px;
      padding: 5px 10px; background: #FEF2F2; border-radius: 8px; border: 1px solid #FCA5A5;
    }

    /* ── Section Panduan Ringkas di Landing Page ── */
    .lp-panduan-box {
      background: white; border: 1px solid #E2E8F0; border-radius: 24px; padding: 40px 32px;
      margin-top: 36px; box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }
    .lp-panduan-steps {
      display: grid; grid-template-columns: 1fr; gap: 20px;
    }
    @media (min-width: 640px) { .lp-panduan-steps { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .lp-panduan-steps { grid-template-columns: repeat(5, 1fr); } }

    .lp-pstep {
      background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 16px; padding: 20px;
      display: flex; flex-direction: column; gap: 10px;
    }
    .lp-pstep-num {
      width: 32px; height: 32px; border-radius: 10px; background: var(--emerald); color: white;
      display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;
    }
    .lp-pstep h4 { font-size: 14px; font-weight: 800; color: var(--navy); line-height: 1.35; }
    .lp-pstep p { font-size: 12px; color: #64748B; line-height: 1.55; }

    /* ── Footer Bernuansa Hijau Deep Emerald ── */
    .lp-footer {
      background: linear-gradient(180deg, #064E3B 0%, #022C22 100%);
      color: #A7F3D0;
      border-top: 3.5px solid #34D399;
      padding: 56px 24px 40px; text-align: center; font-size: 13.5px;
    }
    .lp-footer-brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 12px; }
    .lp-footer strong { color: #FFFFFF; font-size: 16px; }
    .lp-footer p { color: #CBD5E1; }
    .lp-footer hr { border: 0; border-top: 1px solid rgba(52, 211, 153, 0.25); margin: 24px auto; max-width: 600px; }

    .svg-inline { display: inline-block; vertical-align: middle; }
  </style>
</head>
<body>

{{-- ════════════════════════ NAVBAR ════════════════════════ --}}
<header class="lp-nav">
  <div class="lp-nav-inner">
    <a href="{{ url('/') }}" class="lp-brand">
      <img class="lp-brand-logo" src="{{ $logoUrl }}" alt="Logo FITK"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
      <div class="lp-brand-logo-fallback" style="display:none;">E</div>
      <div class="lp-brand-text">
        <strong>E-Surat <span style="color:var(--emerald)">FITK</span></strong>
        <span>{{ __('UIN Siber Syekh Nurjati Cirebon') }}</span>
      </div>
    </a>

    <nav class="lp-nav-links">
      <a href="#beranda">{{ __('Beranda') }}</a>
      <a href="#jenis-surat">{{ __('Layanan Surat') }}</a>
      <a href="{{ route('panduan') }}">{{ __('Pedoman Penggunaan') }}</a>
    </nav>

    <div style="display:flex; align-items:center; gap:12px;">
      <x-language-switcher />

      @auth
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
           class="lp-nav-cta lp-nav-cta-dashboard">
          <svg class="svg-inline" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
          {{ __('Buka Dashboard') }}
        </a>
      @else
        <a href="{{ route('login') }}" class="lp-nav-cta">
          <svg class="svg-inline" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
          {{ __('Masuk') }}
        </a>
      @endauth
    </div>
  </div>
</header>

<main>
{{-- ════════════════════════ HERO SECTION ════════════════════════ --}}
<section id="beranda" class="lp-hero">
  <div class="lp-hero-inner">
    <div class="lp-hero-badge">
      <span></span> {{ __('Sistem Persuratan Digital Terpadu FITK') }}
    </div>
    <h1>{{ __('Portal Layanan Persuratan Digital') }} <em>FITK</em> {{ __('UIN Siber Cirebon') }}</h1>
    <p>{{ __('Mewujudkan transparansi, kecepatan pelayanan akademik, serta pelacakan status pengajuan surat mahasiswa secara real-time dan terverifikasi tanda tangan digital sah Fakultas Ilmu Tarbiyah dan Keguruan.') }}</p>
    
    <div class="lp-hero-btns">
      <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.pengajuan.create')) : route('login') }}" class="lp-btn-hero lp-btn-hero-primary">
        <svg class="svg-inline" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('Ajukan Surat Sekarang') }}
      </a>
      <a href="{{ route('panduan') }}" class="lp-btn-hero lp-btn-hero-secondary">
        <svg class="svg-inline" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        {{ __('Pedoman Penggunaan') }}
      </a>
    </div>

    <div class="lp-hero-stats">
      <div class="lp-hero-stat">
        <strong style="color:#34D399;">100%</strong>
        <span>{{ __('Paperless & Transparan') }}</span>
      </div>
      <div class="lp-hero-stat">
        <strong style="color:#6EE7B7;">{{ __('Real-time') }}</strong>
        <span>{{ __('Pelacakan Status Surat') }}</span>
      </div>
      <div class="lp-hero-stat">
        <strong style="color:#FBBF24;">{{ __('Resmi') }}</strong>
        <span>{{ __('QR Code Server Dekanat') }}</span>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════ BANNER siCAGUR (POSISI TENGAH STRATEGIS) ════════════════════════ --}}
<section style="background:#F0FDF4; border-top:1px solid #BBF7D0; border-bottom:1px solid #BBF7D0; padding:28px 24px;">
  <div style="max-width:1240px; margin:0 auto;">
    <div style="display:flex; align-items:center; gap:24px; flex-wrap:wrap; background:white; border:1.5px solid #BBF7D0; border-radius:18px; padding:22px 28px; box-shadow:0 4px 20px rgba(6,95,70,0.06);">
      <div style="flex-shrink:0; width:52px; height:52px; border-radius:14px; background:#DCFCE7; display:flex; align-items:center; justify-content:center;">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <div style="flex:1; min-width:260px;">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px; flex-wrap:wrap;">
          <span style="font-size:16px; font-weight:800; color:#14532D;">{{ __('Pemberitahuan Layanan siCagur') }}</span>
          <span style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.05em; background:#DCFCE7; color:#166534; border:1px solid #86EFAC; padding:2px 10px; border-radius:999px;">{{ __('Portal Resmi Universitas') }}</span>
        </div>
        <p style="font-size:13.5px; color:#15803D; line-height:1.6; margin:0; max-width:820px;">
          {{ __('Khusus permohonan Surat Keterangan Aktif Kuliah Reguler, Izin Penelitian Skripsi, dan Izin Magang tetap dilayani secara terpusat melalui portal akademik siCagur Universitas. Layanan tersebut tidak termasuk dalam sistem E-Surat FITK ini.') }}
        </p>
      </div>
      <div style="flex-shrink:0;">
        <a href="https://sicagur.syekhnurjati.ac.id/auth" target="_blank" rel="noopener noreferrer"
           style="display:inline-flex; align-items:center; gap:8px; padding:11px 20px; border-radius:10px; background:#16A34A; color:white; font-weight:700; font-size:13.5px; text-decoration:none; box-shadow:0 4px 14px rgba(22,163,74,0.3); transition:background .2s;"
           onmouseover="this.style.background='#15803D'" onmouseout="this.style.background='#16A34A'">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          {{ __('Buka Portal siCagur') }}
        </a>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════ 4 LAYANAN UTAMA NON-SICAGUR ════════════════════════ --}}
<section id="jenis-surat" class="lp-section" style="background:#F8FAFC;">
  <div class="lp-section-inner">
    <div style="text-align:center;margin-bottom:12px;">
      <span class="lp-section-label">{{ __('Katalog Persuratan Mandiri') }}</span>
      <h2 class="lp-section-title">{{ __('4 Layanan Surat Akademik Utama') }}</h2>
      <p class="lp-section-desc" style="margin:0 auto;">{{ __('Pengajuan diproses secara digital penuh tanpa perlu antre di kantor fakultas.') }}</p>
    </div>

    <div class="lp-grid-4">
      @foreach ($layananUtama as $item)
      <div class="lp-card-layanan">
        <div>
          <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;">
            <div class="lp-card-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            </div>
            <span class="lp-card-badge">{{ __($item['badge']) }}</span>
          </div>
          <h3 class="lp-card-title">{{ __($item['nama']) }}</h3>
          <p class="lp-card-desc">{{ __($item['deskripsi']) }}</p>
        </div>
        <div class="lp-card-footer">
          @auth
            <a href="{{ route('mahasiswa.pengajuan.create') }}" class="lp-btn-masuk">
              {{ __('Ajukan Surat Mandiri') }}
              <svg class="svg-inline" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
          @else
            <a href="{{ route('login') }}" class="lp-btn-masuk">
              {{ __('Masuk untuk Mengajukan') }}
              <svg class="svg-inline" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
          @endauth
        </div>
      </div>
      @endforeach
    </div>

    {{-- Keterangan Khusus Lembar Persetujuan sebagai Syarat Awal SK --}}
    <div style="margin-top:32px; background:linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 100%); border:1.5px solid #A7F3D0; border-radius:18px; padding:22px 26px; box-shadow:0 4px 16px rgba(6,95,70,0.05);">
      <div style="display:flex; align-items:center; gap:18px; flex-wrap:wrap;">
        <div style="width:46px; height:46px; border-radius:12px; background:#DCFCE7; border:1px solid #86EFAC; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#065F46" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <div style="flex:1; min-width:260px;">
          <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px; flex-wrap:wrap;">
            <strong style="font-size:15px; color:#064E3B;">{{ __('Layanan Khusus Lembar Persetujuan (DocuSign UIN SSC)') }}</strong>
            <span style="font-size:10.5px; font-weight:700; background:#D1FAE5; color:#065F46; border:1px solid #6EE7B7; padding:2px 8px; border-radius:999px;">{{ __('Syarat Awal SK') }}</span>
          </div>
          <p style="font-size:13px; color:#065F46; line-height:1.6; margin:0;">
            {{ __('Untuk permohonan Cuti Akademik, Mutasi Mahasiswa, dan Aktif Kuliah, lembar persetujuan ini berfungsi sebagai draf/syarat awal untuk mengajukan penerbitan Surat Keputusan (SK) (di mana output akhirnya adalah dokumen SK resmi Dekanat). Pengunduhan draf dan pengisian dilakukan langsung melalui menu form Buat Pengajuan.') }}
          </p>
        </div>
        <div>
          @auth
            <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-sm btn-primary" style="background:var(--emerald); border-color:var(--emerald); font-weight:600; padding:9px 18px; border-radius:10px; display:inline-flex; align-items:center; gap:6px;">
              {{ __('Buka Form Pengajuan') }} &rarr;
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary" style="background:var(--emerald); border-color:var(--emerald); font-weight:600; padding:9px 18px; border-radius:10px; display:inline-flex; align-items:center; gap:6px;">
              {{ __('Masuk untuk Mengajukan') }} &rarr;
            </a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════ SECTION PEDOMAN PENGGUNAAN ════════════════════════ --}}
<section id="panduan" class="lp-section" style="background:#F8FAFC;border-top:1px solid #E2E8F0;">
  <div class="lp-section-inner">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:8px;">
      <div>
        <span class="lp-section-label">{{ __('Petunjuk Penggunaan') }}</span>
        <h2 class="lp-section-title">{{ __('Tata Cara Pengajuan Surat Langkah Demi Langkah') }}</h2>
        <p class="lp-section-desc">{{ __('Ikuti 5 langkah sederhana berikut agar permohonan surat Anda dapat diproses dengan cepat dan tanpa hambatan.') }}</p>
      </div>
      <a href="{{ route('panduan') }}"
         style="display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700;color:var(--emerald);background:var(--emerald-subtle);padding:10px 18px;border-radius:10px;border:1px solid #A7F3D0;">
        {{ __('Buka Halaman Panduan Lengkap') }} &rarr;
      </a>
    </div>

    <div class="lp-panduan-box">
      <div class="lp-panduan-steps">
        <div class="lp-pstep">
          <div class="lp-pstep-num">1</div>
          <h4>{{ __('Login & Lengkapi Profil') }}</h4>
          <p>{{ __('Masuk menggunakan NIM & lengkapi nomor WhatsApp serta unggah avatar profil terbaru.') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">2</div>
          <h4>{{ __('Pilih Jenis Layanan') }}</h4>
          <p>{{ __('Pilih surat yang diinginkan dari 4 Layanan Utama atau 3 Lembar Persetujuan Khusus.') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">3</div>
          <h4>{{ __('Unggah Berkas Digital') }}</h4>
          <p>{{ __('Unggah pindaian berkas persyaratan dalam format PDF/JPG (maksimal 5MB per berkas).') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">4</div>
          <h4>{{ __('Otorisasi DocuSign') }}</h4>
          <p>{{ __('Khusus SK Cuti, Mutasi, dan Aktif Kembali: lakukan TTD digital via DocuSign UIN SSC.') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">5</div>
          <h4>{{ __('Unduh Surat Resmi') }}</h4>
          <p>{{ __('Pantau linimasa hingga status Selesai, lalu unduh dokumen sah ber-QR Code Dekanat.') }}</p>
        </div>
      </div>

      {{-- Card Validasi Keamanan QR Code Server (Centered & Mobile Friendly) --}}
      <div style="margin-top:24px; background:linear-gradient(135deg, #0F172A 0%, #064E3B 100%); border-radius:16px; padding:24px 20px; color:white; text-align:center; box-shadow:0 8px 24px rgba(6,95,70,0.18);">
        <div style="width:48px; height:48px; border-radius:12px; background:rgba(52,211,153,0.18); border:1px solid rgba(52,211,153,0.35); display:inline-flex; align-items:center; justify-content:center; margin-bottom:12px;">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#34D399" stroke-width="2.2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        </div>
        <div style="max-width:700px; margin:0 auto;">
          <h3 style="font-size:16px; font-weight:800; color:#FFFFFF; margin-bottom:8px; letter-spacing:-0.01em;">
            {{ __('Keamanan & Keaslian QR Code') }}
          </h3>
          <p style="font-size:13px; color:#E2E8F0; line-height:1.65; margin:0;">
            {{ __('Setiap surat resmi dilengkapi QR Code terenkripsi yang terhubung langsung ke server sistem. Dokumen yang dipalsukan akan otomatis terdeteksi tidak valid saat di-scan.') }}
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
</main>

{{-- ════════════════════════ FOOTER RESMI ════════════════════════ --}}
<footer class="lp-footer">
  <div class="lp-footer-brand">
    <strong>E-Surat FITK</strong> &bull; {{ __('Fakultas Ilmu Tarbiyah dan Keguruan') }}
  </div>
  <p>{{ __('UIN Siber Syekh Nurjati Cirebon') }}</p>
  <p style="margin-top:6px;font-size:12px;color:#64748B;">
    Jl. Perjuangan By Pass Sunyaragi Cirebon, Jawa Barat 45131 | Telp: (0231) 481264 | Email: fitk@syekhnurjati.ac.id
  </p>
  <hr>
  <p style="font-size:11.5px;color:#64748B;">
    &copy; {{ date('Y') }} E-Surat FITK UIN Siber Cirebon. {{ __('Hak Cipta Dilindungi. Sistem Persuratan Digital Terpadu.') }}
  </p>
</footer>

</body>
</html>
