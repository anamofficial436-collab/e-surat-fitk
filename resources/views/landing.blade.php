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

    /* ── Sticky Clean Navbar Luxury Style ── */
    .lp-nav {
      position: sticky; top: 0; z-index: 50;
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(226, 232, 240, 0.8);
      box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.03);
      transition: all 0.3s ease;
    }
    html.dark .lp-nav {
      background: rgba(15, 23, 42, 0.85);
      border-bottom-color: rgba(30, 41, 59, 0.8);
      box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.3);
    }
    .lp-nav-inner {
      max-width: 1280px; margin: 0 auto; padding: 0 16px;
      height: 72px; display: flex; align-items: center; justify-content: space-between;
    }
    .lp-brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .lp-brand-logo { height: 40px; width: auto; object-fit: contain; flex-shrink: 0; }
    .lp-brand-text { min-width: 0; }
    .lp-brand-text strong {
      display: block; font-size: 15.5px; font-weight: 800;
      color: #0F172A; line-height: 1.2; letter-spacing: -0.02em;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    html.dark .lp-brand-text strong { color: #FFFFFF; }
    .lp-brand-text span {
      font-size: 10.5px; color: #64748B; font-weight: 600; display: block;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    html.dark .lp-brand-text span { color: #94A3B8; }

    .lp-nav-links { display: none; gap: 32px; font-size: 14.5px; font-weight: 600; color: #475569; }
    html.dark .lp-nav-links { color: #CBD5E1; }
    @media (min-width: 860px) { .lp-nav-links { display: flex; } }
    
    .lp-nav-links a {
      position: relative;
      transition: color 0.2s ease;
    }
    .lp-nav-links a::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: -4px;
      left: 0;
      background-color: #059669;
      transition: width 0.25s ease-in-out;
    }
    .lp-nav-links a:hover { color: #059669; }
    .lp-nav-links a:hover::after { width: 100%; }
    html.dark .lp-nav-links a:hover { color: #34D399; }
    html.dark .lp-nav-links a:hover::after { background-color: #34D399; }

    .lp-nav-cta {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 9px 18px; border-radius: 12px;
      background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: white;
      font-weight: 700; font-size: 13px;
      box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      white-space: nowrap;
    }
    @media (min-width: 640px) {
      .lp-nav-cta { padding: 10px 22px; font-size: 14px; border-radius: 14px; }
    }
    .lp-nav-cta:hover { background: linear-gradient(135deg, #059669 0%, #047857 100%); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(5, 150, 105, 0.4); }
    .lp-nav-cta:active { transform: scale(0.97); }

    .lp-nav-cta-dashboard {
      background: #ECFDF5; color: #065F46;
      border: 1.5px solid #A7F3D0; box-shadow: none;
    }
    html.dark .lp-nav-cta-dashboard {
      background: rgba(6, 95, 70, 0.35); color: #34D399;
      border-color: #059669;
    }

    /* ── Hero Section Luxury ── */
    .lp-hero {
      position: relative;
      background-color: #064E3B;
      background-image:
        radial-gradient(circle at 20% 30%, rgba(16, 185, 129, 0.25) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(5, 150, 105, 0.2) 0%, transparent 50%),
        linear-gradient(135deg, rgba(6, 78, 59, 0.94) 0%, rgba(6, 95, 70, 0.9) 45%, rgba(2, 6, 23, 0.95) 100%),
        url('{{ asset('img/gedung-kampus.jpeg') }}');
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      padding: 80px 16px 100px;
      overflow: hidden;
      border-bottom: 1px solid rgba(16, 185, 129, 0.25);
      color: #FFFFFF;
    }
    @media (min-width: 640px) { .lp-hero { padding: 110px 24px 130px; } }

    .lp-hero-inner {
      max-width: 980px; margin: 0 auto; text-align: center; position: relative; z-index: 2;
    }
    .lp-hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 7px 18px; border-radius: 999px;
      background: rgba(6, 95, 70, 0.7); border: 1.5px solid rgba(52, 211, 153, 0.5);
      color: #6EE7B7; font-size: 12px; font-weight: 700;
      letter-spacing: 0.05em; text-transform: uppercase; margin-bottom: 24px;
      backdrop-filter: blur(12px);
      box-shadow: 0 4px 20px rgba(5, 150, 105, 0.2);
    }
    @media (min-width: 640px) { .lp-hero-badge { padding: 8px 22px; font-size: 13px; } }
    .lp-hero-badge span {
      width: 8px; height: 8px; border-radius: 50%; background: #34D399;
      box-shadow: 0 0 12px #34D399; animation: pulseDot 2s infinite ease-in-out;
    }
    @keyframes pulseDot {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.4; transform: scale(0.85); }
    }

    .lp-hero h1 {
      font-size: clamp(2.2rem, 7vw, 4rem);
      font-weight: 800; line-height: 1.15; margin-bottom: 22px;
      font-family: 'Lora', Georgia, serif; letter-spacing: -0.03em;
      background: linear-gradient(135deg, #FFFFFF 30%, #34D399 75%, #A7F3D0 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .lp-hero h1 em { color: #34D399; font-style: italic; -webkit-text-fill-color: #34D399; }
    .lp-hero p {
      font-size: 15px; color: #E2E8F0; line-height: 1.75;
      max-width: 780px; margin: 0 auto 36px;
    }
    @media (min-width: 640px) { .lp-hero p { font-size: 17.5px; margin-bottom: 42px; } }

    .lp-hero-btns { display: flex; justify-content: center; flex-wrap: wrap; gap: 14px; }
    .lp-btn-hero {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      padding: 13px 24px; border-radius: 14px; font-weight: 700; font-size: 14px;
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1); width: 100%;
      position: relative; overflow: hidden;
    }
    @media (min-width: 540px) { .lp-btn-hero { width: auto; padding: 16px 36px; font-size: 15.5px; border-radius: 16px; } }
    .lp-btn-hero:active { transform: scale(0.97); }

    .lp-btn-hero-primary {
      background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: white;
      box-shadow: 0 10px 30px -4px rgba(16, 185, 129, 0.5);
    }
    .lp-btn-hero-primary::after {
      content: '';
      position: absolute;
      top: -50%; left: -50%; width: 200%; height: 200%;
      background: linear-gradient(60deg, transparent, rgba(255,255,255,0.2), transparent);
      transform: rotate(30deg) translateX(-100%);
      transition: transform 0.7s ease-in-out;
    }
    .lp-btn-hero-primary:hover::after {
      transform: rotate(30deg) translateX(100%);
    }
    .lp-btn-hero-primary:hover {
      box-shadow: 0 14px 35px -4px rgba(16, 185, 129, 0.7);
      transform: translateY(-2px);
    }

    .lp-btn-hero-secondary {
      background: rgba(255, 255, 255, 0.1); color: #FFFFFF;
      border: 1.5px solid rgba(255, 255, 255, 0.3); backdrop-filter: blur(12px);
    }
    .lp-btn-hero-secondary:hover {
      background: rgba(255, 255, 255, 0.18);
      border-color: rgba(255, 255, 255, 0.5);
      transform: translateY(-2px);
    }

    .lp-hero-stats {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;
      margin: 48px auto 0; padding-top: 32px;
      border-top: 1px solid rgba(255, 255, 255, 0.2); max-width: 780px;
    }
    .lp-hero-stat strong { display: block; font-size: 24px; font-weight: 800; color: #FFFFFF; }
    @media (min-width: 640px) { .lp-hero-stat strong { font-size: 34px; } }
    .lp-hero-stat span { font-size: 12px; color: #CBD5E1; font-weight: 600; margin-top: 4px; display: block; }
    @media (min-width: 640px) { .lp-hero-stat span { font-size: 13.5px; } }

    /* ── Banner siCagur Luxury ── */
    .sicagur-banner-wrap { background: #FFFFFF; padding: 24px 16px; border-bottom: 1px solid #E2E8F0; }
    @media (min-width: 640px) { .sicagur-banner-wrap { padding: 36px 24px; } }
    html.dark .sicagur-banner-wrap { background: #020617; border-bottom-color: #1E293B; }
    .sicagur-banner {
      max-width: 1280px; margin: 0 auto;
      background: linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 100%);
      border: 1.5px solid #A7F3D0; border-radius: 20px; padding: 20px 22px;
      display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
      box-shadow: 0 10px 30px rgba(16, 185, 129, 0.05);
    }
    @media (min-width: 640px) { .sicagur-banner { padding: 26px 36px; border-radius: 24px; } }
    html.dark .sicagur-banner {
      background: linear-gradient(135deg, rgba(6, 78, 59, 0.45) 0%, rgba(2, 44, 34, 0.7) 100%);
      border-color: #059669;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    /* ── Section Umum ── */
    .lp-section { padding: 70px 16px; position: relative; }
    @media (min-width: 640px) { .lp-section { padding: 96px 24px; } }
    
    /* Dot Grid Background Pattern untuk section genap agar mewah */
    .lp-section.bg-dot-pattern {
      background-image: radial-gradient(rgba(16, 185, 129, 0.1) 1px, transparent 1px);
      background-size: 28px 28px;
    }
    html.dark .lp-section.bg-dot-pattern {
      background-image: radial-gradient(rgba(52, 211, 153, 0.08) 1px, transparent 1px);
    }

    .lp-section-inner { max-width: 1280px; margin: 0 auto; position: relative; z-index: 2; }
    .lp-section-label {
      display: inline-block; font-size: 12px; font-weight: 800; letter-spacing: 0.08em;
      text-transform: uppercase; color: #059669; background: #ECFDF5;
      padding: 5px 16px; border-radius: 999px; border: 1.5px solid #A7F3D0; margin-bottom: 14px;
    }
    .lp-section-title {
      font-size: clamp(1.8rem, 3.6vw, 2.8rem); font-weight: 800;
      color: #0F172A; margin-bottom: 12px; font-family: 'Lora', Georgia, serif;
    }
    html.dark .lp-section-title { color: #FFFFFF; }
    .lp-section-desc { font-size: 15px; color: #64748B; max-width: 660px; line-height: 1.7; }
    @media (min-width: 640px) { .lp-section-desc { font-size: 16.5px; } }
    html.dark .lp-section-desc { color: #94A3B8; }

    /* ── Horizontal Scroll untuk 4 Layanan di Mobile ── */
    .lp-scroll-container {
      display: flex; gap: 18px; overflow-x: auto; padding-bottom: 20px; margin-top: 36px;
      scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch;
      scrollbar-width: thin; scrollbar-color: #10B981 #E2E8F0;
    }
    .lp-scroll-container::-webkit-scrollbar { height: 6px; }
    .lp-scroll-container::-webkit-scrollbar-track { background: #F1F5F9; border-radius: 999px; }
    .lp-scroll-container::-webkit-scrollbar-thumb { background: #10B981; border-radius: 999px; }

    /* Kartu Layanan Glassmorphism */
    .lp-card-layanan {
      background: linear-gradient(145deg, rgba(255,255,255,0.95), rgba(248,250,252,0.85));
      backdrop-filter: blur(16px);
      border: 1.5px solid rgba(226, 232, 240, 0.9);
      border-radius: 20px; padding: 24px;
      display: flex; flex-direction: column; justify-content: space-between;
      flex: 0 0 290px; width: 290px; scroll-snap-align: start;
      box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.05); 
      transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .lp-card-layanan:hover {
      border-color: #34D399 !important;
      transform: translateY(-8px) !important;
      box-shadow: 0 24px 50px -12px rgba(5, 150, 105, 0.25) !important;
    }
    html.dark .lp-card-layanan {
      background: linear-gradient(145deg, rgba(15, 23, 42, 0.85), rgba(30, 41, 59, 0.7));
      border-color: rgba(51, 65, 85, 0.8);
      box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.4);
    }
    html.dark .lp-card-layanan:hover {
      border-color: #059669 !important;
      box-shadow: 0 24px 50px -12px rgba(0, 0, 0, 0.7) !important;
    }

    @media (min-width: 640px) {
      .lp-scroll-container { display: grid; grid-template-columns: repeat(2, 1fr); overflow-x: visible; }
      .lp-card-layanan { flex: unset; width: auto; }
    }
    @media (min-width: 1024px) {
      .lp-scroll-container { grid-template-columns: repeat(4, 1fr); }
    }

    .lp-card-icon {
      width: 48px; height: 48px; border-radius: 14px; background: #ECFDF5; color: #059669;
      display: flex; align-items: center; justify-content: center; margin-bottom: 16px;
      border: 1px solid #A7F3D0;
      box-shadow: 0 4px 12px rgba(5, 150, 105, 0.1);
    }
    html.dark .lp-card-icon { background: rgba(6, 95, 70, 0.4); color: #34D399; border-color: #059669; }
    .lp-card-badge {
      font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 999px;
      background: #F1F5F9; color: #334155; border: 1px solid #E2E8F0;
    }
    html.dark .lp-card-badge { background: #1E293B; color: #CBD5E1; border-color: #334155; }
    .lp-card-title { font-size: 16px; font-weight: 800; color: #0F172A; margin: 12px 0 8px; line-height: 1.4; }
    html.dark .lp-card-title { color: #F8FAFC; }
    .lp-card-desc { font-size: 13.5px; color: #64748B; line-height: 1.65; flex: 1; }
    html.dark .lp-card-desc { color: #94A3B8; }
    .lp-card-footer { margin-top: 22px; padding-top: 16px; border-top: 1px solid rgba(226, 232, 240, 0.8); }
    html.dark .lp-card-footer { border-top-color: rgba(51, 65, 85, 0.8); }

    .lp-btn-masuk {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      width: 100%; padding: 11px 18px; border-radius: 12px; background: #059669; color: white;
      font-weight: 700; font-size: 13.5px; transition: all 0.25s ease;
      box-shadow: 0 4px 15px rgba(5, 150, 105, 0.25);
    }
    .lp-btn-masuk:hover { background: #047857; transform: translateY(-1px); box-shadow: 0 6px 18px rgba(5, 150, 105, 0.35); }
    .lp-btn-masuk:active { transform: scale(0.97); }

    /* ── Panduan Section Luxury ── */
    .lp-panduan-box {
      background: linear-gradient(145deg, rgba(255,255,255,0.95), rgba(248,250,252,0.9));
      backdrop-filter: blur(16px);
      border: 1.5px solid rgba(226, 232, 240, 0.9);
      border-radius: 24px; padding: 28px 20px; margin-top: 36px;
      box-shadow: 0 12px 40px -10px rgba(15, 23, 42, 0.05);
    }
    @media (min-width: 640px) { .lp-panduan-box { padding: 44px 36px; border-radius: 28px; } }
    html.dark .lp-panduan-box { 
      background: linear-gradient(145deg, rgba(15, 23, 42, 0.85), rgba(30, 41, 59, 0.75)); 
      border-color: rgba(51, 65, 85, 0.8); 
      box-shadow: 0 12px 40px -10px rgba(0, 0, 0, 0.4);
    }
    .lp-panduan-steps { display: grid; grid-template-columns: 1fr; gap: 16px; }
    @media (min-width: 768px) { .lp-panduan-steps { grid-template-columns: repeat(2, 1fr); gap: 22px; } }
    @media (min-width: 1024px) { .lp-panduan-steps { grid-template-columns: repeat(5, 1fr); } }

    .lp-pstep {
      background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 18px; padding: 20px;
      display: flex; flex-direction: column; gap: 12px; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .lp-pstep:hover {
      border-color: #34D399;
      transform: translateY(-5px);
      box-shadow: 0 16px 30px -10px rgba(5, 150, 105, 0.18);
      background: #FFFFFF;
    }
    html.dark .lp-pstep:hover {
      border-color: #059669;
      background: #111827;
      box-shadow: 0 16px 30px -10px rgba(0, 0, 0, 0.5);
    }
    html.dark .lp-pstep { background: #1E293B; border-color: #334155; }
    .lp-pstep-num {
      width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #059669 0%, #047857 100%);
      color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14.5px;
      box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
    }
    .lp-pstep h4 { font-size: 14.5px; font-weight: 800; color: #0F172A; }
    html.dark .lp-pstep h4 { color: #FFFFFF; }
    .lp-pstep p { font-size: 12.5px; color: #64748B; line-height: 1.6; }
    html.dark .lp-pstep p { color: #94A3B8; }

    /* ── Footer Luxury ── */
    .lp-footer {
      background: #064E3B; color: #A7F3D0; border-top: 4px solid #10B981;
      padding: 56px 16px 36px; text-align: center; font-size: 13.5px;
    }
    @media (min-width: 640px) { .lp-footer { padding: 72px 24px 48px; font-size: 14.5px; } }
    .lp-footer-brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; }
    .lp-footer strong { color: #FFFFFF; font-size: 17px; }
    .lp-footer p { color: #CBD5E1; }
    .lp-footer hr { border: 0; border-top: 1px solid rgba(16, 185, 129, 0.25); margin: 24px auto; max-width: 680px; }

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
      <div class="lp-brand-logo-fallback" style="display:none; width:38px; height:38px; border-radius:10px; background:#059669; color:white; font-weight:800; align-items:center; justify-content:center;">E</div>
      <div class="lp-brand-text">
        <strong>E-Surat <span style="color:#059669">FITK</span></strong>
        <span>{{ __('UIN Siber Cirebon') }}</span>
      </div>
    </a>

    {{-- Urutan Menu: Beranda, Layanan, Cek Surat, Panduan --}}
    <nav class="lp-nav-links">
      <a href="#beranda">{{ __('Beranda') }}</a>
      <a href="#jenis-surat">{{ __('Layanan') }}</a>
      <a href="#cek-surat">{{ __('Cek Surat') }}</a>
      <a href="{{ route('panduan') }}">{{ __('Panduan') }}</a>
    </nav>

    <div style="display:flex; align-items:center; gap:10px;">
      {{-- Dark Mode Toggle --}}
      <button type="button"
              @click="toggleDark()"
              class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-white/90 dark:bg-slate-800 text-slate-700 dark:text-amber-400 shadow-xs transition-transform active:scale-95"
              title="Toggle Theme">
        <svg x-show="darkMode" x-cloak class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line>
        </svg>
        <svg x-show="!darkMode" class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
      </button>

      {{-- Language Switcher --}}
      <div style="transform: scale(0.92); transform-origin: right center;">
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
        <svg class="svg-inline" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        {{ __('Ajukan Surat Sekarang') }}
      </a>
      <a href="{{ route('panduan') }}" class="lp-btn-hero lp-btn-hero-secondary">
        <svg class="svg-inline" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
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
    <div style="display:flex; align-items:center; gap:16px; flex:1; min-width:240px;">
      <div style="flex-shrink:0; width:48px; height:48px; border-radius:14px; background:#DCFCE7; display:flex; align-items:center; justify-content:center; border:1px solid #86EFAC; box-shadow:0 4px 12px rgba(22,163,74,0.15);">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#15803D" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      </div>
      <div>
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:3px; flex-wrap:wrap;">
          <span style="font-size:15px; font-weight:800; color:#14532D;" class="dark:text-emerald-300">{{ __('Pemberitahuan Layanan siCagur') }}</span>
          <span style="font-size:10.5px; font-weight:700; text-transform:uppercase; background:#DCFCE7; color:#166534; border:1px solid #86EFAC; padding:2px 10px; border-radius:999px;" class="dark:bg-emerald-950 dark:text-emerald-300">{{ __('Universitas') }}</span>
        </div>
        <p style="font-size:13px; color:#15803D; line-height:1.55; margin:0;" class="dark:text-emerald-200/90">
          {{ __('Khusus Permohonan Surat Keterangan Aktif Kuliah Reguler, Izin Penelitian Skripsi, dan Izin Magang tetap dilayani secara terpusat melalui siCagur') }}
        </p>
      </div>
    </div>
    <div style="flex-shrink:0; width:100%; sm:width:auto; margin-top:6px; sm:margin-top:0;">
      <a href="https://sicagur.syekhnurjati.ac.id/auth" target="_blank" rel="noopener noreferrer"
         style="display:flex; justify-content:center; align-items:center; gap:8px; padding:11px 20px; border-radius:12px; background:#16A34A; color:white; font-weight:700; font-size:13px; text-decoration:none; box-shadow:0 6px 20px rgba(22,163,74,0.35); transition: all 0.2s ease;">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
        <span>{{ __('Buka siCagur') }}</span>
      </a>
    </div>
  </div>
</div>

{{-- ════════════════════════ 4 LAYANAN UTAMA (HORIZONTAL SCROLL DI MOBILE) ════════════════════════ --}}
<section id="jenis-surat" class="lp-section bg-slate-50 dark:bg-slate-950 bg-dot-pattern">
  <div class="lp-section-inner">
    <div style="text-align:center; margin-bottom:12px;" data-aos="fade-up">
      <span class="lp-section-label">{{ __('Katalog Persuratan Mandiri') }}</span>
      <h2 class="lp-section-title">{{ __('4 Layanan Surat Akademik Utama') }}</h2>
      <p class="lp-section-desc" style="margin:0 auto;">{{ __('Geser ke samping untuk melihat pilihan layanan surat mandiri.') }}</p>
    </div>

    {{-- Kontainer Geser ke Samping Khusus Mobile --}}
    <div class="lp-scroll-container" data-aos="fade-up" data-aos-delay="100">
      @foreach ($layananUtama as $item)
      <div class="lp-card-layanan">
        <div>
          <div style="display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:12px;">
            <div class="lp-card-icon">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
            </div>
            <div style="display:flex; align-items:center; gap:6px;">
              @php
                $isBuka = isset($setting) && property_exists($setting, 'status_layanan') ? ($setting->status_layanan === 'buka') : true;
              @endphp
              <span style="font-size:10px; font-weight:700; padding:3px 8px; border-radius:999px; background: {{ $isBuka ? '#DCFCE7' : '#FEE2E2' }}; color: {{ $isBuka ? '#15803D' : '#B91C1C' }}; border: 1px solid {{ $isBuka ? '#86EFAC' : '#FCA5A5' }};">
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
                <svg class="svg-inline" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </a>
            @else
              <a href="{{ route('login') }}" class="lp-btn-masuk">
                <span>{{ __('Masuk untuk Mengajukan') }}</span>
                <svg class="svg-inline" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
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
    <div style="margin-top:32px; background:linear-gradient(135deg, #F0FDF4 0%, #ECFDF5 100%); border:1.5px solid #A7F3D0; border-radius:20px; padding:22px; box-shadow:0 8px 25px rgba(5,150,105,0.08);" class="dark:from-emerald-950/40 dark:to-teal-950/40 dark:border-emerald-700/60" data-aos="fade-up">
      <div style="display:flex; align-items:center; gap:18px; flex-wrap:wrap;">
        <div style="width:46px; height:46px; border-radius:14px; background:#DCFCE7; border:1px solid #86EFAC; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 4px 12px rgba(5,150,105,0.15);" class="dark:bg-emerald-900/60">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        </div>
        <div style="flex:1; min-width:260px;">
          <div style="display:flex; align-items:center; gap:10px; margin-bottom:4px; flex-wrap:wrap;">
            <strong style="font-size:15px; color:#064E3B;" class="dark:text-emerald-300">{{ __('Layanan Khusus Draf Prasyarat SK ( DocuSign UIN SSC )') }}</strong>
            <span style="font-size:10.5px; font-weight:700; background:#D1FAE5; color:#065F46; border:1px solid #6EE7B7; padding:2px 10px; border-radius:999px;" class="dark:bg-emerald-900 dark:text-emerald-200">{{ __('Syarat Awal SK') }}</span>
          </div>
          <p style="font-size:13px; color:#064E3B; line-height:1.55; margin:0;" class="dark:text-emerald-200/90">
            {{ __('Untuk permohonan Cuti Akademik, Mutasi Mahasiswa, dan Aktif Kuliah Setelah Cuti, Draf Prasyarat SK ini berfungsi sebagai persetujuan awal untuk mengajukan penerbitan Surat Keputusan ( SK ).') }}
          </p>
        </div>
        <div>
          @auth
            <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-sm btn-primary" style="background:#059669; border-color:#059669; font-weight:700; padding:11px 20px; border-radius:12px; display:inline-flex; align-items:center; gap:6px; font-size:13.5px; box-shadow:0 4px 15px rgba(5,150,105,0.3);">
              <span>{{ __('Buat Pengajuan') }}</span> &rarr;
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-primary" style="background:#059669; border-color:#059669; font-weight:700; padding:11px 20px; border-radius:12px; display:inline-flex; align-items:center; gap:6px; font-size:13.5px; box-shadow:0 4px 15px rgba(5,150,105,0.3);">
              <span>{{ __('Masuk') }}</span> &rarr;
            </a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ════════════════════════ SECTION PEDOMAN PENGGUNAAN (DENGAN EFEK HOVER & GLOW) ════════════════════════ --}}
<section id="panduan" class="lp-section bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800">
  <div class="lp-section-inner" data-aos="fade-up">
    <div style="display:flex; align-items:flex-end; justify-content:space-between; flex-wrap:wrap; gap:18px; margin-bottom:8px;">
      <div>
        <span class="lp-section-label">{{ __('Petunjuk') }}</span>
        <h2 class="lp-section-title">{{ __('Tata Cara Pengajuan Surat') }}</h2>
        <p class="lp-section-desc">{{ __('Ikuti 5 langkah sederhana berikut agar permohonan surat cepat diproses.') }}</p>
      </div>
      <a href="{{ route('panduan') }}"
         style="display:inline-flex; align-items:center; gap:6px; font-size:13.5px; font-weight:700; color:#059669; background:#ECFDF5; padding:11px 20px; border-radius:12px; border:1.5px solid #A7F3D0; transition: all 0.2s ease;" class="dark:bg-emerald-950/60 dark:text-emerald-300">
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
<section id="cek-surat" class="px-4 py-12 max-w-5xl mx-auto space-y-5 bg-dot-pattern" data-aos="fade-up">
  <div class="bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-2xl border border-slate-200/90 dark:border-slate-800 p-6 sm:p-9 shadow-2xl">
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
          <div class="flex flex-col sm:flex-row items-stretch gap-2.5">
            <div class="relative flex-1">
              <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </span>
              <input type="text"
                     name="token"
                     placeholder="{{ __('Masukkan token surat...') }}"
                     required
                     class="w-full pl-11 pr-4 py-3.5 text-xs sm:text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 outline-none font-mono focus:border-emerald-500 transition-colors">
            </div>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3.5 text-xs sm:text-sm font-bold rounded-xl text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/25 active:scale-[0.97] shrink-0 transition-all">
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
  <div style="background:linear-gradient(135deg, #0F172A 0%, #064E3B 100%); border-radius:20px; padding:24px; color:white; text-align:center; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
    <div style="width:42px; height:42px; border-radius:12px; background:rgba(52,211,153,0.2); border:1px solid rgba(52,211,153,0.4); display:inline-flex; align-items:center; justify-content:center; margin-bottom:10px;">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#34D399" stroke-width="2.2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
    </div>
    <div style="max-width:740px; margin:0 auto;">
      <h3 style="font-size:16px; font-weight:800; color:#FFFFFF; margin-bottom:6px;">
        {{ __('Keamanan & Keaslian QR Code') }}
      </h3>
      <p style="font-size:13px; color:#E2E8F0; line-height:1.6; margin:0;">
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
  <p style="margin-top:8px; font-size:12px; color:#94A3B8;">
    Jl. Perjuangan By Pass Sunyaragi Cirebon, Jawa Barat 45131
  </p>
  <hr>
  <p style="font-size:12px; color:#94A3B8;">
    &copy; {{ date('Y') }} E-Surat FITK. {{ __('Hak Cipta Dilindungi.') }}
  </p>
</footer>

{{-- AOS Animation JS --}}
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
