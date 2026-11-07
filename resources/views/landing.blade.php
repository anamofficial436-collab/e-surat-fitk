<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Portal persuratan digital FITK UIN Siber Syekh Nurjati Cirebon — ajukan surat rekomendasi, perizinan, dan akademik secara online cepat dan transparan.">
  <title>E-Surat FITK — Portal Persuratan Digital UIN Siber Syekh Nurjati Cirebon</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  {{-- AOS Animation CSS --}}
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  {{-- Anti-flicker Dark Mode detection --}}
  <script>
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  {{-- Tailwind CSS CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            emerald: {
              50:  '#ecfdf5',
              100: '#d1fae5',
              200: '#a7f3d0',
              300: '#6ee7b7',
              400: '#34d399',
              500: '#10b981',
              600: '#059669',
              700: '#047857',
              800: '#065f46',
              900: '#064e3b',
              950: '#022c22',
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            serif: ['Lora', 'Georgia', 'serif'],
          }
        }
      }
    }
  </script>

  {{-- Alpine.js CDN --}}
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
      background: #FFFFFF;
      color: #1E293B;
      line-height: 1.6;
      overflow-x: hidden;
      -webkit-font-smoothing: antialiased;
      transition: background-color 0.25s ease, color 0.25s ease;
    }
    html.dark body {
      background: #020617;
      color: #F8FAFC;
    }
    a { text-decoration: none; color: inherit; }

    /* ── Sticky Clean Navbar Mobile Optimized ── */
    .lp-nav {
      position: sticky; top: 0; z-index: 50;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
      transition: all 0.3s ease;
    }
    html.dark .lp-nav {
      background: rgba(15, 23, 42, 0.92);
      border-bottom-color: #1E293B;
      box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.3);
    }
    .lp-nav-inner {
      max-width: 1280px; margin: 0 auto; padding: 0 16px;
      height: 68px; display: flex; align-items: center; justify-content: space-between;
    }
    .lp-brand { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .lp-brand-logo { height: 38px; width: auto; object-fit: contain; flex-shrink: 0; }
    .lp-brand-text { min-width: 0; }
    .lp-brand-text strong {
      display: block; font-size: 15px; font-weight: 800;
      color: #0F172A; line-height: 1.2; letter-spacing: -0.02em;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    html.dark .lp-brand-text strong { color: #FFFFFF; }
    .lp-brand-text span {
      font-size: 10px; color: #64748B; font-weight: 600; display: block;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    html.dark .lp-brand-text span { color: #94A3B8; }

    .lp-nav-links { display: none; gap: 32px; font-size: 14.5px; font-weight: 600; color: #475569; }
    html.dark .lp-nav-links { color: #CBD5E1; }
    @media (min-width: 860px) { .lp-nav-links { display: flex; } }
    .lp-nav-links a:hover { color: #059669; }
    html.dark .lp-nav-links a:hover { color: #34D399; }

    .lp-nav-cta {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 8px 14px; border-radius: 10px;
      background: #059669; color: white;
      font-weight: 700; font-size: 12.5px;
      box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
      white-space: nowrap;
    }
    @media (min-width: 640px) {
      .lp-nav-cta { padding: 10px 20px; font-size: 13.5px; border-radius: 12px; }
    }
    .lp-nav-cta:hover { background: #047857; transform: translateY(-2px); }
    .lp-nav-cta:active { transform: scale(0.97); }

    .lp-nav-cta-dashboard {
      background: #ECFDF5; color: #065F46;
      border: 1.5px solid #A7F3D0; box-shadow: none;
    }
    html.dark .lp-nav-cta-dashboard {
      background: rgba(6, 95, 70, 0.35); color: #34D399;
      border-color: #059669;
    }

    /* ── Hero Section ── */
    .lp-hero {
      position: relative;
      background-color: #064E3B;
      background-image:
        linear-gradient(135deg, rgba(6, 78, 59, 0.92) 0%, rgba(6, 95, 70, 0.88) 45%, rgba(15, 23, 42, 0.93) 100%),
        url('{{ asset('img/gedung-kampus.jpeg') }}');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      padding: 72px 16px 88px;
      overflow: hidden;
      border-bottom: 1px solid rgba(16, 185, 129, 0.2);
      color: #FFFFFF;
    }
    @media (min-width: 640px) { .lp-hero { padding: 104px 24px 116px; } }

    .lp-hero-inner {
      max-width: 960px; margin: 0 auto; text-align: center; position: relative; z-index: 2;
    }
    .lp-hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 6px 16px; border-radius: 999px;
      background: rgba(6, 95, 70, 0.65); border: 1.5px solid rgba(52, 211, 153, 0.45);
      color: #6EE7B7; font-size: 11.5px; font-weight: 700;
      letter-spacing: 0.04em; text-transform: uppercase; margin-bottom: 20px;
      backdrop-filter: blur(8px);
    }
    @media (min-width: 640px) { .lp-hero-badge { padding: 8px 20px; font-size: 12.5px; } }
    .lp-hero-badge span {
      width: 7px; height: 7px; border-radius: 50%; background: #34D399;
      box-shadow: 0 0 10px #34D399; animation: pulseDot 2s infinite ease-in-out;
    }
    @keyframes pulseDot {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.4; transform: scale(0.85); }
    }

    .lp-hero h1 {
      font-size: clamp(2rem, 7vw, 3.8rem);
      font-weight: 800; line-height: 1.2; margin-bottom: 20px;
      font-family: 'Lora', Georgia, serif; color: #FFFFFF; letter-spacing: -0.03em;
    }
    .lp-hero h1 em { color: #34D399; font-style: italic; }
    .lp-hero p {
      font-size: 14.5px; color: #E2E8F0; line-height: 1.7;
      max-width: 780px; margin: 0 auto 30px;
    }
    @media (min-width: 640px) { .lp-hero p { font-size: 17px; margin-bottom: 38px; } }

    .lp-hero-btns { display: flex; justify-content: center; flex-wrap: wrap; gap: 12px; }
    .lp-btn-hero {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      padding: 12px 22px; border-radius: 12px; font-weight: 700; font-size: 13.5px;
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1); width: 100%;
    }
    @media (min-width: 540px) { .lp-btn-hero { width: auto; padding: 15px 32px; font-size: 15px; border-radius: 14px; } }
    .lp-btn-hero:active { transform: scale(0.97); }

    .lp-btn-hero-primary {
      background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: white;
      box-shadow: 0 8px 24px -4px rgba(16, 185, 129, 0.4);
    }
    .lp-btn-hero-secondary {
      background: rgba(255, 255, 255, 0.12); color: #FFFFFF;
      border: 1.5px solid rgba(255, 255, 255, 0.3); backdrop-filter: blur(10px);
    }

    .lp-hero-stats {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;
      margin: 40px auto 0; padding-top: 28px;
      border-top: 1px solid rgba(255, 255, 255, 0.18); max-width: 760px;
    }
    .lp-hero-stat strong { display: block; font-size: 22px; font-weight: 800; color: #FFFFFF; }
    @media (min-width: 640px) { .lp-hero-stat strong { font-size: 32px; } }
    .lp-hero-stat span { font-size: 11.5px; color: #CBD5E1; font-weight: 600; margin-top: 2px; display: block; }
    @media (min-width: 640px) { .lp-hero-stat span { font-size: 13px; } }

    /* ── Banner siCagur ── */
    .sicagur-banner-wrap { background: #FFFFFF; padding: 20px 16px; border-bottom: 1px solid #E2E8F0; }
    @media (min-width: 640px) { .sicagur-banner-wrap { padding: 32px 24px; } }
    html.dark .sicagur-banner-wrap { background: #020617; border-bottom-color: #1E293B; }
    .sicagur-banner {
      max-width: 1280px; margin: 0 auto;
      background: linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 100%);
      border: 1.5px solid #A7F3D0; border-radius: 18px; padding: 18px 20px;
      display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    }
    @media (min-width: 640px) { .sicagur-banner { padding: 24px 32px; border-radius: 20px; } }
    html.dark .sicagur-banner {
      background: linear-gradient(135deg, rgba(6, 78, 59, 0.4) 0%, rgba(2, 44, 34, 0.6) 100%);
      border-color: #059669;
    }

    /* ── Section Umum ── */
    .lp-section { padding: 60px 16px; }
    @media (min-width: 640px) { .lp-section { padding: 88px 24px; } }
    .lp-section-inner { max-width: 1280px; margin: 0 auto; }
    .lp-section-label {
      display: inline-block; font-size: 11.5px; font-weight: 800; letter-spacing: 0.08em;
      text-transform: uppercase; color: #059669; background: #ECFDF5;
      padding: 4px 14px; border-radius: 999px; border: 1.5px solid #A7F3D0; margin-bottom: 12px;
    }
    .lp-section-title {
      font-size: clamp(1.6rem, 3.4vw, 2.6rem); font-weight: 800;
      color: #0F172A; margin-bottom: 10px; font-family: 'Lora', Georgia, serif;
    }
    html.dark .lp-section-title { color: #FFFFFF; }
    .lp-section-desc { font-size: 14.5px; color: #64748B; max-width: 640px; line-height: 1.6; }
    @media (min-width: 640px) { .lp-section-desc { font-size: 16px; } }
    html.dark .lp-section-desc { color: #94A3B8; }

    /* ── Horizontal Scroll untuk 4 Layanan di Mobile (Bisa digeser ke samping) ── */
    .lp-scroll-container {
      display: flex; gap: 16px; overflow-x: auto; padding-bottom: 16px; margin-top: 30px;
      scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch;
      scrollbar-width: thin; scrollbar-color: #10B981 #E2E8F0;
    }
    .lp-scroll-container::-webkit-scrollbar { height: 6px; }
    .lp-scroll-container::-webkit-scrollbar-track { background: #F1F5F9; border-radius: 999px; }
    .lp-scroll-container::-webkit-scrollbar-thumb { background: #10B981; border-radius: 999px; }

    .lp-card-layanan {
      background: white; border: 1.5px solid #E2E8F0; border-radius: 18px; padding: 22px;
      display: flex; flex-direction: column; justify-content: space-between;
      flex: 0 0 280px; width: 280px; scroll-snap-align: start;
      box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03); 
      transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    /* Efek Hover Mouse pada Kartu Layanan */
    .lp-card-layanan:hover {
      border-color: #34D399 !important;
      transform: translateY(-6px) !important;
      box-shadow: 0 20px 40px -12px rgba(5, 150, 105, 0.2) !important;
    }
    html.dark .lp-card-layanan:hover {
      border-color: #059669 !important;
      box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.5) !important;
    }

    @media (min-width: 640px) {
      .lp-scroll-container { display: grid; grid-template-columns: repeat(2, 1fr); overflow-x: visible; }
      .lp-card-layanan { flex: unset; width: auto; }
    }
    @media (min-width: 1024px) {
      .lp-scroll-container { grid-template-columns: repeat(4, 1fr); }
    }
    html.dark .lp-card-layanan {
      background: #0F172A; border-color: #1E293B;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
    }
    .lp-card-icon {
      width: 44px; height: 44px; border-radius: 12px; background: #ECFDF5; color: #059669;
      display: flex; align-items: center; justify-content: center; margin-bottom: 14px;
      border: 1px solid #A7F3D0;
    }
    html.dark .lp-card-icon { background: rgba(6, 95, 70, 0.35); color: #34D399; border-color: #059669; }
    .lp-card-badge {
      font-size: 10.5px; font-weight: 700; padding: 3px 10px; border-radius: 999px;
      background: #F1F5F9; color: #334155; border: 1px solid #E2E8F0;
    }
    html.dark .lp-card-badge { background: #1E293B; color: #CBD5E1; border-color: #334155; }
    .lp-card-title { font-size: 15.5px; font-weight: 800; color: #0F172A; margin: 12px 0 6px; line-height: 1.35; }
    html.dark .lp-card-title { color: #F8FAFC; }
    .lp-card-desc { font-size: 13px; color: #64748B; line-height: 1.6; flex: 1; }
    html.dark .lp-card-desc { color: #94A3B8; }
    .lp-card-footer { margin-top: 20px; padding-top: 14px; border-top: 1px solid #F1F5F9; }
    html.dark .lp-card-footer { border-top-color: #1E293B; }

    .lp-btn-masuk {
      display: inline-flex; align-items: center; justify-content: center; gap: 6px;
      width: 100%; padding: 10px 16px; border-radius: 10px; background: #059669; color: white;
      font-weight: 700; font-size: 13px; transition: all 0.2s ease;
      box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
    }
    .lp-btn-masuk:active { transform: scale(0.97); }

    /* ── Panduan Section Bersih ── */
    .lp-panduan-box {
      background: white; border: 1.5px solid #E2E8F0; border-radius: 20px; padding: 24px 16px; margin-top: 30px;
      box-shadow: 0 8px 30px rgba(15, 23, 42, 0.04);
    }
    @media (min-width: 640px) { .lp-panduan-box { padding: 40px 32px; border-radius: 24px; } }
    html.dark .lp-panduan-box { background: #0F172A; border-color: #1E293B; }
    .lp-panduan-steps { display: grid; grid-template-columns: 1fr; gap: 14px; }
    @media (min-width: 768px) { .lp-panduan-steps { grid-template-columns: repeat(2, 1fr); gap: 20px; } }
    @media (min-width: 1024px) { .lp-panduan-steps { grid-template-columns: repeat(5, 1fr); } }

    .lp-pstep {
      background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 16px; padding: 18px;
      display: flex; flex-direction: column; gap: 10px; transition: all 0.2s ease;
    }
    html.dark .lp-pstep { background: #1E293B; border-color: #334155; }
    .lp-pstep-num {
      width: 32px; height: 32px; border-radius: 9px; background: linear-gradient(135deg, #059669 0%, #047857 100%);
      color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;
    }
    .lp-pstep h4 { font-size: 14px; font-weight: 800; color: #0F172A; }
    html.dark .lp-pstep h4 { color: #FFFFFF; }
    .lp-pstep p { font-size: 12px; color: #64748B; line-height: 1.5; }
    html.dark .lp-pstep p { color: #94A3B8; }

    /* ── Footer ── */
    .lp-footer {
      background: #064E3B; color: #A7F3D0; border-top: 4px solid #10B981;
      padding: 48px 16px 32px; text-align: center; font-size: 13px;
    }
    @media (min-width: 640px) { .lp-footer { padding: 64px 24px 44px; font-size: 14px; } }
    .lp-footer-brand { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 10px; flex-wrap: wrap; }
    .lp-footer strong { color: #FFFFFF; font-size: 16px; }
    .lp-footer p { color: #CBD5E1; }
    .lp-footer hr { border: 0; border-top: 1px solid rgba(16, 185, 129, 0.25); margin: 22px auto; max-width: 640px; }

    .svg-inline { display: inline-block; vertical-align: middle; }
  </style>
</head>
<body x-data="{
        darkMode: document.documentElement.classList.contains('dark'),
        toggleDark() {
          this.darkMode = !this.darkMode;
          if (this.darkMode) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
          } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
          }
        }
      }">

{{-- ════════════════════════ NAVBAR MOBILE OPTIMIZED ════════════════════════ --}}
<header class="lp-nav">
  <div class="lp-nav-inner">
    <a href="{{ url('/') }}" class="lp-brand">
      <img class="lp-brand-logo" src="{{ $logoUrl }}" alt="Logo FITK"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
      <div class="lp-brand-logo-fallback" style="display:none; width:36px; height:36px; border-radius:10px; background:#059669; color:white; font-weight:800; align-items:center; justify-content:center;">E</div>
      <div class="lp-brand-text">
        <strong>E-Surat <span style="color:#059669">FITK</span></strong>
        <span>{{ __('UIN Siber Cirebon') }}</span>
      </div>
    </a>

    <nav class="lp-nav-links">
      <a href="#beranda">{{ __('Beranda') }}</a>
      <a href="#cek-surat">{{ __('Cek Surat') }}</a>
      <a href="#jenis-surat">{{ __('Layanan') }}</a>
      <a href="{{ route('panduan') }}">{{ __('Panduan') }}</a>
    </nav>

    <div style="display:flex; align-items:center; gap:8px;">
      {{-- Dark Mode Toggle --}}
      <button type="button"
              @click="toggleDark()"
              class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800 text-slate-700 dark:text-amber-400 shadow-xs"
              title="Toggle Theme">
        <svg x-show="darkMode" x-cloak class="w-3.5 h-3.5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line>
        </svg>
        <svg x-show="!darkMode" class="w-3.5 h-3.5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
      </button>

      {{-- Language Switcher --}}
      <div style="transform: scale(0.9); transform-origin: right center;">
        <x-language-switcher />
      </div>

      @auth
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
           class="lp-nav-cta lp-nav-cta-dashboard">
          <span>{{ __('Dashboard') }}</span>
        </a>
      @else
        <a href="{{ route('login') }}" class="lp-nav-cta">
          <span>{{ __('Masuk') }}</span>
        </a>
      @endauth
    </div>
  </div>
</header>

<main>
{{-- ════════════════════════ HERO SECTION ════════════════════════ --}}
<section id="beranda" class="lp-hero" data-aos="fade-in">
  <div class="lp-hero-inner" data-aos="fade-up" data-aos-duration="1000">
    <div class="lp-hero-badge">
      <span></span> {{ __('Sistem Persuratan Digital FITK') }}
    </div>
    <h1>{{ __('Portal Layanan Persuratan Digital') }} <em>FITK</em> UIN Siber Syekh Nurjati Cirebon</h1>
    <p>{{ __('Mewujudkan transparansi dan kecepatan pelayanan akademik secara real-time dan terverifikasi tanda tangan digital sah.') }}</p>
    
    <div class="lp-hero-btns">
      <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.pengajuan.create')) : route('login') }}" class="lp-btn-hero lp-btn-hero-primary">
        <svg class="svg-inline" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('Ajukan Surat Sekarang') }}
      </a>
      <a href="{{ route('panduan') }}" class="lp-btn-hero lp-btn-hero-secondary">
        <svg class="svg-inline" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        {{ __('Pedoman Penggunaan') }}
      </a>
    </div>

    <div class="lp-hero-stats">
      <div class="lp-hero-stat">
        <strong style="color:#34D399;">100%</strong>
        <span>{{ __('Paperless') }}</span>
      </div>
      <div class="lp-hero-stat">
        <strong style="color:#38BDF8;">{{ __('Real-time') }}</strong>
        <span>{{ __('Pelacakan') }}</span>
      </div>
      <div class="lp-hero-stat">
        <strong style="color:#FBBF24;">{{ __('Resmi') }}</strong>
        <span>{{ __('QR Code') }}</span>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════ BANNER siCAGUR ════════════════════════ --}}
<div class="sicagur-banner-wrap" data-aos="fade-up">
  <div class="sicagur-banner">
    <div style="display:flex; align-items:center; gap:14px; flex:1; min-width:240px;">
      <div style="flex-shrink:0; width:44px; height:44px; border-radius:12px; background:#DCFCE7; display:flex; align-items:center; justify-content:center; border:1px solid #86EFAC;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <div>
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:2px; flex-wrap:wrap;">
          <span style="font-size:14.5px; font-weight:800; color:#14532D;" class="dark:text-emerald-300">{{ __('Pemberitahuan Layanan siCagur') }}</span>
          <span style="font-size:10px; font-weight:700; text-transform:uppercase; background:#DCFCE7; color:#166534; border:1px solid #86EFAC; padding:2px 8px; border-radius:999px;" class="dark:bg-emerald-950 dark:text-emerald-300">{{ __('Universitas') }}</span>
        </div>
        <p style="font-size:12.5px; color:#15803D; line-height:1.5; margin:0;" class="dark:text-emerald-200/90">
          {{ __('Khusus Permohonan Surat Keterangan Aktif Kuliah Reguler, Izin Penelitian Skripsi, dan Izin Magang tetap dilayani secara terpusat melalui siCagur') }}
        </p>
      </div>
    </div>
    <div style="flex-shrink:0; width:100%; sm:width:auto; margin-top:4px; sm:margin-top:0;">
      <a href="https://sicagur.syekhnurjati.ac.id/auth" target="_blank" rel="noopener noreferrer"
         style="display:flex; justify-content:center; align-items:center; gap:6px; padding:10px 18px; border-radius:10px; background:#16A34A; color:white; font-weight:700; font-size:12.5px; text-decoration:none; box-shadow:0 4px 12px rgba(22,163,74,0.3);">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        <span>{{ __('Buka siCagur') }}</span>
      </a>
    </div>
  </div>
</div>

{{-- ════════════════════════ 4 LAYANAN UTAMA (HORIZONTAL SCROLL / GESER SAMPING DI MOBILE) ════════════════════════ --}}
<section id="jenis-surat" class="lp-section bg-slate-50 dark:bg-slate-950">
  <div class="lp-section-inner">
    <div style="text-align:center; margin-bottom:10px;" data-aos="fade-up">
      <span class="lp-section-label">{{ __('Katalog Persuratan Mandiri') }}</span>
      <h2 class="lp-section-title">{{ __('4 Layanan Surat Akademik Utama') }}</h2>
      <p class="lp-section-desc" style="margin:0 auto;">{{ __('Geser ke samping untuk melihat pilihan layanan surat mandiri.') }}</p>
    </div>

    {{-- Kontainer Geser ke Samping Khusus Mobile --}}
    <div class="lp-scroll-container" data-aos="fade-up" data-aos-delay="100">
      @foreach ($layananUtama as $item)
      <div class="lp-card-layanan">
        <div>
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:10px;">
            <div class="lp-card-icon">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            </div>
            <div style="display:flex; align-items:center; gap:4px;">
              @php
                $isBuka = isset($setting) && property_exists($setting, 'status_layanan') ? ($setting->status_layanan === 'buka') : true;
              @endphp
              <span style="font-size:9.5px; font-weight:700; padding:2px 6px; border-radius:999px; background: {{ $isBuka ? '#DCFCE7' : '#FEE2E2' }}; color: {{ $isBuka ? '#15803D' : '#B91C1C' }}; border: 1px solid {{ $isBuka ? '#86EFAC' : '#FCA5A5' }};">
                {{ $isBuka ? __('Buka') : __('Tutup') }}
              </span>
              <span class="lp-card-badge">{{ __($item['badge']) }}</span>
            </div>
          </div>
          <h3 class="lp-card-title">{{ __($item['nama']) }}</h3>
          <p class="lp-card-desc">{{ __($item['deskripsi']) }}</p>
        </div>
        <div class="lp-card-footer">
          @if($isBuka)
            @auth
              <a href="{{ route('mahasiswa.pengajuan.create') }}" class="lp-btn-masuk">
                <span>{{ __('Ajukan Surat') }}</span>
                <svg class="svg-inline" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </a>
            @else
              <a href="{{ route('login') }}" class="lp-btn-masuk">
                <span>{{ __('Masuk untuk Mengajukan') }}</span>
                <svg class="svg-inline" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </a>
            @endauth
          @else
            <button type="button" disabled class="lp-btn-masuk" style="background:#94A3B8; cursor:not-allowed; box-shadow:none;">
              <span>{{ __('Ditutup Sementara') }}</span>
            </button>
          @endif
        </div>
      </div>
      @endforeach
    </div>

    {{-- Keterangan Khusus Draf Prasyarat SK --}}
    <div style="margin-top:28px; background:linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 100%); border:1.5px solid #A7F3D0; border-radius:18px; padding:20px; box-shadow:0 6px 20px rgba(5,150,105,0.06);" class="dark:from-emerald-950/40 dark:to-teal-950/40 dark:border-emerald-700/60" data-aos="fade-up">
      <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
        <div style="width:42px; height:42px; border-radius:12px; background:#DCFCE7; border:1px solid #86EFAC; display:flex; align-items:center; justify-content:center; flex-shrink:0;" class="dark:bg-emerald-900/60">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <div style="flex:1; min-width:240px;">
          <div style="display:flex; align-items:center; gap:8px; margin-bottom:2px; flex-wrap:wrap;">
            <strong style="font-size:14.5px; color:#064E3B;" class="dark:text-emerald-300">{{ __('Layanan Khusus Draf Prasyarat SK ( DocuSign UIN SSC )') }}</strong>
            <span style="font-size:10px; font-weight:700; background:#D1FAE5; color:#065F46; border:1px solid #6EE7B7; padding:2px 8px; border-radius:999px;" class="dark:bg-emerald-900 dark:text-emerald-200">{{ __('Syarat Awal SK') }}</span>
          </div>
          <p style="font-size:12.5px; color:#064E3B; line-height:1.5; margin:0;" class="dark:text-emerald-200/90">
            {{ __('Untuk permohonan Cuti Akademik, Mutasi Mahasiswa, dan Aktif Kuliah Setelah Cuti, Draf Prasyarat SK ini berfungsi sebagai persetujuan awal untuk mengajukan penerbitan Surat Keputusan ( SK ).') }}
          </p>
        </div>
        <div>
          @auth
            <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-sm btn-primary" style="background:#059669; border-color:#059669; font-weight:700; padding:10px 18px; border-radius:10px; display:inline-flex; align-items:center; gap:6px; font-size:13px;">
              <span>{{ __('Buat Pengajuan') }}</span> &rarr;
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary" style="background:#059669; border-color:#059669; font-weight:700; padding:10px 18px; border-radius:10px; display:inline-flex; align-items:center; gap:6px; font-size:13px;">
              <span>{{ __('Masuk') }}</span> &rarr;
            </a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════ SECTION PEDOMAN PENGGUNAAN BERSIH ════════════════════════ --}}
<section id="panduan" class="lp-section bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800">
  <div class="lp-section-inner" data-aos="fade-up">
    <div style="display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:16px; margin-bottom:6px;">
      <div>
        <span class="lp-section-label">{{ __('Petunjuk') }}</span>
        <h2 class="lp-section-title">{{ __('Tata Cara Pengajuan Surat') }}</h2>
        <p class="lp-section-desc">{{ __('Ikuti 5 langkah sederhana berikut agar permohonan surat cepat diproses.') }}</p>
      </div>
      <a href="{{ route('panduan') }}"
         style="display:inline-flex; align-items:center; gap:6px; font-size:13px; font-weight:700; color:#059669; background:#ECFDF5; padding:10px 18px; border-radius:10px; border:1.5px solid #A7F3D0;" class="dark:bg-emerald-950/60 dark:text-emerald-300">
        <span>{{ __('Panduan Lengkap') }}</span> &rarr;
      </a>
    </div>

    <div class="lp-panduan-box" data-aos="fade-up" data-aos-delay="100">
      <div class="lp-panduan-steps">
        <div class="lp-pstep">
          <div class="lp-pstep-num">1</div>
          <h4>{{ __('Login & Profil') }}</h4>
          <p>{{ __('Masuk dengan NIM & lengkapi nomor WhatsApp.') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">2</div>
          <h4>{{ __('Pilih Layanan') }}</h4>
          <p>{{ __('Tentukan jenis surat mandiri atau draf prasyarat SK.') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">3</div>
          <h4>{{ __('Unggah Berkas') }}</h4>
          <p>{{ __('Upload pindaian persyaratan format PDF/JPG.') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">4</div>
          <h4>{{ __('DocuSign') }}</h4>
          <p>{{ __('Lakukan TTD digital via DocuSign UIN SSC.') }}</p>
        </div>
        <div class="lp-pstep">
          <div class="lp-pstep-num">5</div>
          <h4>{{ __('Unduh Resmi') }}</h4>
          <p>{{ __('Pantau linimasa hingga selesai & unduh surat ber-QR Code.') }}</p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════ WIDGET CEK KEASLIAN SURAT & QR CODE ════════════════════════ --}}
<section id="cek-surat" class="px-4 py-10 max-w-5xl mx-auto space-y-4" data-aos="fade-up">
  <div class="bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-2xl border border-slate-200/90 dark:border-slate-800 p-5 sm:p-8 shadow-xl">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      <div class="lg:max-w-md">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 mb-2">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          {{ __('Verifikasi Dokumen') }}
        </div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100">
          {{ __('Cek Keaslian Surat') }}
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">
          {{ __('Masukkan token unik di dekat QR Code untuk menelusuri keabsahan dokumen.') }}
        </p>
      </div>

      <div class="flex-1 w-full lg:max-w-lg">
        <form action="{{ route('surat.cek-token') }}" method="POST" class="space-y-2">
          @csrf
          <div class="flex flex-col sm:flex-row items-stretch gap-2">
            <div class="relative flex-1">
              <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </span>
              <input type="text"
                     name="token"
                     placeholder="{{ __('Masukkan token surat...') }}"
                     required
                     class="w-full pl-10 pr-3.5 py-3 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 outline-none font-mono">
            </div>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 text-xs sm:text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-md active:scale-[0.97] shrink-0">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <span>{{ __('Cek') }}</span>
            </button>
          </div>
          @if (session('error'))
            <p class="text-xs text-rose-600 dark:text-rose-400 font-medium pt-1">{{ session('error') }}</p>
          @endif
        </form>
      </div>
    </div>
  </div>

  {{-- Card Keamanan QR Code --}}
  <div style="background:linear-gradient(135deg, #0F172A 0%, #064E3B 100%); border-radius:18px; padding:20px; color:white; text-align:center;">
    <div style="width:38px; height:38px; border-radius:10px; background:rgba(52,211,153,0.18); border:1px solid rgba(52,211,153,0.35); display:inline-flex; align-items:center; justify-content:center; margin-bottom:8px;">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#34D399" stroke-width="2.2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    </div>
    <div style="max-width:720px; margin:0 auto;">
      <h3 style="font-size:15px; font-weight:800; color:#FFFFFF; margin-bottom:4px;">
        {{ __('Keamanan & Keaslian QR Code') }}
      </h3>
      <p style="font-size:12px; color:#E2E8F0; line-height:1.5; margin:0;">
        {{ __('Setiap surat resmi dilengkapi QR Code terenkripsi yang terhubung langsung ke server sistem untuk mencegah pemalsuan dokumen.') }}
      </p>
    </div>
  </div>
</section>

</main>

{{-- ════════════════════════ FOOTER RAPI ════════════════════════ --}}
<footer class="lp-footer">
  <div class="lp-footer-brand">
    <strong>E-Surat FITK</strong> &bull; <span>{{ __('Fakultas Ilmu Tarbiyah dan Keguruan') }}</span>
  </div>
  <p>{{ __('UIN Siber Syekh Nurjati Cirebon') }}</p>
  <p style="margin-top:6px; font-size:11.5px; color:#94A3B8;">
    Jl. Perjuangan By Pass Sunyaragi Cirebon, Jawa Barat 45131
  </p>
  <hr>
  <p style="font-size:11.5px; color:#94A3B8;">
    &copy; {{ date('Y') }} E-Surat FITK. {{ __('Hak Cipta Dilindungi.') }}
  </p>
</footer>

{{-- AOS Animation JS (once: false agar animasi berulang terus setiap scroll) --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ 
    duration: 800, 
    once: false, 
    offset: 60 
  });
</script>

</body>
</html>