<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle ?? 'E-Surat FITK — UIN Siber Cirebon' }}</title>

  {{-- Fonts: Plus Jakarta Sans (Modern UI) & Mono --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

  {{-- Anti-flicker Dark Mode detection --}}
  <script>
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  {{-- Tailwind CSS CDN & Institutional Emerald Config --}}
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
            sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          }
        }
      }
    }
  </script>

  {{-- Alpine.js CDN --}}
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    [x-cloak] { display: none !important; }

    /* ===== RESET & VIEWPORT ANTI HORIZONTAL SCROLL ===== */
    *, *::before, *::after { box-sizing: border-box; }
    html, body {
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      max-width: 100vw;
    }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
      background-color: #eef2f6;
      color: #0f172a;
      -webkit-font-smoothing: antialiased;
      transition: background-color 0.2s ease, color 0.2s ease;
    }
    html.dark body {
      background-color: #020617;
      color: #f8fafc;
    }

    /* Glassmorphism Classes */
    .glass-pill {
      background: rgba(255, 255, 255, 0.90);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    html.dark .glass-pill {
      background: rgba(15, 23, 42, 0.90);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    .glass-bottom-bar {
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
    }
    html.dark .glass-bottom-bar {
      background: rgba(15, 23, 42, 0.94);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
    }
    .glass-header {
      background: rgba(255, 255, 255, 0.88);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
    }
    html.dark .glass-header {
      background: rgba(15, 23, 42, 0.90);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
    }

    /* Custom Modern Slim Scrollbar */
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    html.dark ::-webkit-scrollbar-thumb { background: #334155; }

    /* Shimmer animations */
    @keyframes shimmer {
      0% { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }
    .animate-shimmer {
      background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
      background-size: 200% 100%;
      animation: shimmer 1.5s infinite;
    }
    html.dark .animate-shimmer {
      background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
      background-size: 200% 100%;
    }

    /* ===== ENTRANCE & DASHBOARD ANIMATIONS ===== */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(14px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }
    @keyframes scaleIn {
      from { opacity: 0; transform: scale(0.95); }
      to   { opacity: 1; transform: scale(1); }
    }
    .animate-fade-in-up {
      animation: fadeInUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .animate-fade-in {
      animation: fadeIn 0.35s ease-out both;
    }
    .animate-scale-in {
      animation: scaleIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .delay-50  { animation-delay: 50ms; }
    .delay-75  { animation-delay: 75ms; }
    .delay-100 { animation-delay: 100ms; }
    .delay-150 { animation-delay: 150ms; }
    .delay-200 { animation-delay: 200ms; }
    .delay-250 { animation-delay: 250ms; }
    .delay-300 { animation-delay: 300ms; }
    .delay-350 { animation-delay: 350ms; }
    .delay-400 { animation-delay: 400ms; }
    .delay-500 { animation-delay: 500ms; }

    /* ===== SKELETON SHIMMER LOADER ===== */
    .skeleton {
      background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
      background-size: 200% 100%;
      animation: shimmer 1.5s infinite;
      border-radius: 6px;
    }
    html.dark .skeleton {
      background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
      background-size: 200% 100%;
    }
    .skeleton-text   { height: 14px; margin-bottom: 8px; }
    .skeleton-title  { height: 20px; width: 60%; margin-bottom: 12px; }
    .skeleton-avatar { width: 38px; height: 38px; border-radius: 50%; }

    /* ===== CARD & TABLE MICRO-INTERACTIONS ===== */
    .dashboard-card-hover {
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .dashboard-card-hover:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.14), 0 8px 10px -6px rgba(16, 185, 129, 0.08);
      border-color: #a7f3d0 !important;
    }
    html.dark .dashboard-card-hover:hover {
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
      border-color: #065f46 !important;
    }
    .table-row-hover {
      transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .table-row-hover:hover {
      background-color: #ecfdf5 !important;
      box-shadow: inset 4px 0 0 0 #059669;
    }
    html.dark .table-row-hover:hover {
      background-color: #1e293b !important;
      box-shadow: inset 4px 0 0 0 #10b981;
    }

    /* Print styles */
    @media print {
      header, nav, aside, .no-print { display: none !important; }
      main { margin: 0 !important; padding: 0 !important; width: 100% !important; }
    }
  </style>

  @stack('styles')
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
        },
        sidebarCollapsed: localStorage.getItem('admin_sidebar_collapsed') === 'true',
        mobileSidebarOpen: false,
        toggleAdminSidebar() {
          this.sidebarCollapsed = !this.sidebarCollapsed;
          localStorage.setItem('admin_sidebar_collapsed', this.sidebarCollapsed);
        }
      }"
      class="min-h-screen flex flex-col font-sans selection:bg-emerald-500 selection:text-white bg-[#eef2f6] dark:bg-[#020617]">

@php
  $user      = auth()->user();
  $isAdmin   = $user && $user->isAdmin();
  $role      = $user ? strtoupper($user->role) : null;
  $initial   = $user ? strtoupper(substr($user->nama, 0, 1)) : '?';
  $logoUrl   = \App\Services\SuratService::logoUrl();

  // Data Mahasiswa
  $mahasiswa = $user?->mahasiswa;
  $namaMhs   = $mahasiswa?->nama_lengkap ?? $user?->name ?? 'Mahasiswa';
  $nimMhs    = $mahasiswa?->nim ?? '-';
  $prodiMhs  = $mahasiswa?->program_studi ?? $mahasiswa?->prodi?->nama_prodi ?? 'FITK';

  // Data Admin
  $admin     = $user?->admin;
  $namaAdmin = $admin?->nama ?? $user?->name ?? 'Administrator';
  $roleBadge = $user && $user->isSuperAdmin() ? 'SUPER ADMIN' : 'ADMIN TATA USAHA';
  $roleBadgeStyle = $user && $user->isSuperAdmin()
    ? 'background:#fef3c7; color:#92400e; border:1px solid #fde68a;'
    : 'background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;';

  // Hitung Pengajuan Belum Selesai (untuk notifikasi badge sidebar)
  $pendingPengajuanCount = \App\Models\Pengajuan::whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI'])->count();
@endphp

@if ($isAdmin)
  {{-- ========================================================================= --}}
  {{-- [TAMPILAN ADMIN TU / SUPER ADMIN] WORKSPACE LUAS & COLLAPSIBLE SIDEBAR    --}}
  {{-- ========================================================================= --}}
  <div class="flex min-h-screen overflow-x-hidden w-full max-w-full">

    {{-- Mobile Overlay Drawer --}}
    <div x-show="mobileSidebarOpen"
         x-cloak
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileSidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden">
    </div>

    {{-- 1. LEFT COLLAPSIBLE SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex flex-col bg-slate-900 text-slate-300 border-r border-slate-800 shadow-2xl transition-all duration-300 ease-in-out"
           :class="{
             'w-64': !sidebarCollapsed,
             'w-20': sidebarCollapsed,
             '-translate-x-full lg:translate-x-0': !mobileSidebarOpen,
             'translate-x-0': mobileSidebarOpen
           }">

      {{-- Sidebar Brand Header --}}
      <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 p-0.5 shadow-md shadow-emerald-500/20 shrink-0 flex items-center justify-center">
            <img src="{{ $logoUrl }}" alt="Logo FITK" class="w-full h-full object-contain rounded-[10px] bg-white p-0.5">
          </div>
          <div class="leading-tight transition-opacity duration-200" x-show="!sidebarCollapsed" x-transition>
            {{-- Tulisan E-Surat FITK: JELAS & TEGAS --}}
            <div class="flex items-center gap-1">
              <span class="text-sm font-black text-white tracking-tight">E-Surat</span>
              <span class="text-sm font-black text-emerald-400 tracking-tight">FITK</span>
            </div>
            <span class="text-[9.5px] font-bold text-slate-400 tracking-wider block">PANEL TATA USAHA</span>
          </div>
        </a>

        {{-- Mobile Close Drawer Button --}}
        <button @click="mobileSidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1 rounded-lg">
          <x-icon name="x" :size="20" />
        </button>
      </div>

      {{-- Sidebar Nav Groups --}}
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
        
        {{-- Group 1: UTAMA --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500" x-show="!sidebarCollapsed" x-transition>
            Menu Utama
          </p>
          <div class="mt-1.5 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="dashboard" :size="18" class="{{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Dashboard</span>

              <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Dashboard
              </div>
            </a>
          </div>
        </div>

        {{-- Group 2: PERSURATAN --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500" x-show="!sidebarCollapsed" x-transition>
            Persuratan
          </p>
          <div class="mt-1.5 space-y-1">
            <a href="{{ route('admin.pengajuan.index') }}"
               class="group relative flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.pengajuan.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <div class="flex items-center gap-3 min-w-0">
                <x-icon name="inbox" :size="18" class="{{ request()->routeIs('admin.pengajuan.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
                <span class="truncate" x-show="!sidebarCollapsed" x-transition>Pengajuan Masuk</span>
              </div>
              @if ($pendingPengajuanCount > 0)
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-400 text-slate-950 shadow-xs shrink-0" x-show="!sidebarCollapsed" x-transition>
                  {{ $pendingPengajuanCount }}
                </span>
              @endif

              <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Pengajuan Masuk ({{ $pendingPengajuanCount }})
              </div>
            </a>

            <a href="{{ route('admin.surat.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.surat.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="file" :size="18" class="{{ request()->routeIs('admin.surat.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Surat Diterbitkan</span>

              <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Surat Diterbitkan
              </div>
            </a>
          </div>
        </div>

        {{-- Group 3: MASTER DATA --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500" x-show="!sidebarCollapsed" x-transition>
            Master Dokumen
          </p>
          <div class="mt-1.5 space-y-1">
            <a href="{{ route('admin.jenis-surat.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.jenis-surat.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="settings" :size="18" class="{{ request()->routeIs('admin.jenis-surat.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Jenis Surat</span>

              <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Jenis Surat
              </div>
            </a>

            <a href="{{ route('admin.program-studi.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.program-studi.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="users" :size="18" class="{{ request()->routeIs('admin.program-studi.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Program Studi</span>

              <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Program Studi
              </div>
            </a>
          </div>
        </div>

        {{-- Group 4: PENGATURAN --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500" x-show="!sidebarCollapsed" x-transition>
            Sistem &amp; Akun
          </p>
          <div class="mt-1.5 space-y-1">
            @if ($user && $user->isSuperAdmin())
              <a href="{{ route('admin.akun.index') }}"
                 class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.akun.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
                <x-icon name="shield" :size="18" class="{{ request()->routeIs('admin.akun.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
                <span class="truncate" x-show="!sidebarCollapsed" x-transition>Kelola Akun Admin</span>

                <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                  Kelola Akun Admin
                </div>
              </a>
            @endif

            <a href="{{ route('admin.pengaturan.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.pengaturan.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="lock" :size="18" class="{{ request()->routeIs('admin.pengaturan.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Pengaturan Sistem</span>

              <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Pengaturan Sistem
              </div>
            </a>

            <a href="{{ route('admin.profil') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.profil*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="user" :size="18" class="{{ request()->routeIs('admin.profil*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Profil Saya</span>

              <div x-show="sidebarCollapsed" class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Profil Saya
              </div>
            </a>
          </div>
        </div>

      </nav>

      {{-- Sidebar Toggle Collapse Button --}}
      <div class="p-3 border-t border-slate-800 shrink-0 hidden lg:flex items-center justify-between">
        <button type="button"
                @click="toggleAdminSidebar()"
                class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800/70 transition-all">
          <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': sidebarCollapsed }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
          </svg>
          <span x-show="!sidebarCollapsed" x-transition>Ciutkan Menu</span>
        </button>
      </div>

    </aside>

    {{-- 2. MAIN WORKSPACE AREA --}}
    <div class="flex-1 flex flex-col min-w-0 transition-all duration-300 ease-in-out w-full max-w-full overflow-x-hidden bg-[#eef2f6] dark:bg-[#020617]"
         :class="{
           'lg:pl-64': !sidebarCollapsed,
           'lg:pl-20': sidebarCollapsed
         }">

      {{-- Top Header Minimalis --}}
      <header class="sticky top-0 z-30 h-14 sm:h-16 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b-2 border-slate-200 dark:border-slate-800 px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-4 shadow-xs">
        
        <div class="flex items-center gap-3">
          <button @click="mobileSidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
            <x-icon name="menu" :size="20" />
          </button>

          {{-- Judul E-Surat FITK di Header Admin: WARNA TEGAS & GELAP (TIDAK PUTIH DI LATAR PUTIH) --}}
          <div class="flex items-center gap-2">
            <span class="text-base font-black text-slate-900 dark:text-white tracking-tight">E-Surat</span>
            <span class="text-base font-black text-emerald-700 dark:text-emerald-400 tracking-tight">FITK</span>
            <span class="hidden sm:inline-block px-2 py-0.5 rounded-full text-[10.5px] font-extrabold tracking-wider" style="{{ $roleBadgeStyle }}">
              {{ $roleBadge }}
            </span>
          </div>
        </div>

        <div class="flex items-center gap-2.5">
          {{-- Kalender Tanggal --}}
          <div class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold">
            <x-icon name="calendar" :size="13" class="text-emerald-600 dark:text-emerald-400" />
            <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
          </div>

          {{-- Dark Mode Toggle --}}
          <button type="button"
                  @click="toggleDark()"
                  class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 transition-all shadow-xs"
                  title="Ganti Tema">
            <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg class="w-4 h-4 block dark:hidden text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>

          {{-- Profile Dropdown --}}
          <div class="relative" x-data="{ open: false }" @click.outside="open = false">
            <button @click="open = !open"
                    class="flex items-center gap-2 pl-2 pr-3 py-1 rounded-xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 hover:border-emerald-300 dark:hover:border-emerald-700 shadow-xs transition-all text-left">
              <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white font-black text-xs flex items-center justify-center uppercase">
                {{ substr($namaAdmin, 0, 1) }}
              </div>
              <span class="text-xs font-bold text-slate-800 dark:text-slate-200 hidden sm:inline-block max-w-[120px] truncate">{{ $namaAdmin }}</span>
              <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
            </button>

            <div x-show="open" x-cloak class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 py-2 z-50 text-xs">
              <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                <p class="font-bold text-slate-900 dark:text-white">{{ $namaAdmin }}</p>
                <p class="text-[11px] text-slate-400">{{ $user->email }}</p>
              </div>
              <a href="{{ route('admin.profil') }}" class="flex items-center gap-2 px-4 py-2 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                <x-icon name="user" :size="14" />
                <span>Profil & Keamanan Akun</span>
              </a>
              <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-left font-semibold">
                  <x-icon name="logout" :size="14" />
                  <span>Keluar</span>
                </button>
              </form>
            </div>
          </div>
        </div>
      </header>

      {{-- Konten Utama Admin --}}
      <main class="flex-1 w-full max-w-full px-3 sm:px-6 lg:px-8 py-4 sm:py-6 overflow-x-hidden">
        @if (session('success'))
          <div class="mb-5 rounded-2xl p-4 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
            <x-icon name="check-circle" :size="17" class="text-emerald-600 shrink-0" />
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if (session('error'))
          <div class="mb-5 rounded-2xl p-4 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
            <x-icon name="x-circle" :size="17" class="text-rose-600 shrink-0" />
            <span>{{ session('error') }}</span>
          </div>
        @endif

        @yield('content')
      </main>

    </div>
  </div>

@else
  {{-- ========================================================================= --}}
  {{-- [TAMPILAN MAHASISWA] MODERN FLOATING PILL NAVBAR + MOBILE BOTTOM TAB BAR  --}}
  {{-- ========================================================================= --}}

  {{-- 1. DESKTOP / TABLET: FLOATING PILL NAVBAR MELAYANG --}}
  <header class="hidden md:block fixed top-4 inset-x-0 z-50 px-4 sm:px-6 pointer-events-none">
    <div class="max-w-5xl mx-auto bg-white/95 dark:bg-slate-900/95 backdrop-blur-md rounded-full border border-slate-200 dark:border-slate-800 shadow-lg shadow-slate-900/5 px-4 sm:px-5 py-2 flex items-center justify-between gap-4 pointer-events-auto">
      
      {{-- Brand Logo & Nama E-Surat FITK: WARNA TEGAS & GELAP (TIDAK PUTIH DI LATAR PUTIH) --}}
      <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2.5 group shrink-0">
        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 p-0.5 shadow-md shadow-emerald-600/20 group-hover:scale-105 transition-transform">
          <img src="{{ $logoUrl }}" alt="Logo FITK" class="w-full h-full object-contain rounded-full bg-white p-0.5">
        </div>
        <div class="leading-tight">
          <div class="flex items-center gap-1">
            <span class="text-sm font-black text-slate-900 dark:text-white tracking-tight">E-Surat</span>
            <span class="text-sm font-black text-emerald-700 dark:text-emerald-400 tracking-tight">FITK</span>
            <span class="ml-1 px-1.5 py-0.2 rounded-full text-[9.5px] font-extrabold bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/60">MHS</span>
          </div>
          <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block -mt-0.5">UIN Siber Syekh Nurjati</span>
        </div>
      </a>

      {{-- Nav Links Capsule --}}
      <nav class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-full border border-slate-200/90 dark:border-slate-700/80 text-xs font-semibold">
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="px-3.5 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-emerald-600 text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 hover:bg-white dark:hover:bg-slate-700 hover:shadow-xs' }}">
          <x-icon name="dashboard" :size="15" />
          <span>Beranda</span>
        </a>

        <a href="{{ route('mahasiswa.pengajuan.create') }}"
           class="px-3.5 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.pengajuan.create') ? 'bg-emerald-600 text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 hover:bg-white dark:hover:bg-slate-700 hover:shadow-xs' }}">
          <x-icon name="plus" :size="15" />
          <span>Ajukan Surat</span>
        </a>

        <a href="{{ route('mahasiswa.pengajuan.index') }}"
           class="px-3.5 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.pengajuan.index') || request()->routeIs('mahasiswa.pengajuan.show') ? 'bg-emerald-600 text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 hover:bg-white dark:hover:bg-slate-700 hover:shadow-xs' }}">
          <x-icon name="file" :size="15" />
          <span>Pengajuan Saya</span>
        </a>

        <a href="{{ route('mahasiswa.panduan') }}"
           class="px-3 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.panduan') ? 'bg-emerald-600 text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-emerald-700 dark:hover:text-emerald-400 hover:bg-white dark:hover:bg-slate-700 hover:shadow-xs' }}">
          <x-icon name="external-link" :size="14" />
          <span>Panduan</span>
        </a>
      </nav>

      {{-- Right: Theme Toggle & Profile Capsule --}}
      <div class="flex items-center gap-2">
        <button type="button"
                @click="toggleDark()"
                class="w-8 h-8 rounded-full flex items-center justify-center text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-emerald-500 transition-all shadow-xs"
                title="Ganti Tema">
          <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <svg class="w-4 h-4 block dark:hidden text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
          </svg>
        </button>

        {{-- Dropdown Profile Mahasiswa --}}
        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
          <button @click="open = !open"
                  class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-emerald-500 transition-all text-left">
            <div class="w-7 h-7 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0 uppercase shadow-xs">
              {{ substr($namaMhs, 0, 1) }}
            </div>
            <div class="max-w-[120px] truncate leading-tight hidden lg:block">
              <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block truncate">{{ $namaMhs }}</span>
              <span class="text-[10px] text-slate-500 dark:text-slate-400 block font-mono font-medium">{{ $nimMhs }}</span>
            </div>
            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          <div x-show="open" x-cloak class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 py-1.5 z-50 text-xs">
            <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-800">
              <p class="font-bold text-slate-900 dark:text-white truncate">{{ $namaMhs }}</p>
              <p class="text-[11px] text-slate-400 font-mono mt-0.5">NIM: {{ $nimMhs }}</p>
              <p class="text-[10.5px] text-emerald-600 dark:text-emerald-400 mt-0.5 truncate">{{ $prodiMhs }}</p>
            </div>
            <a href="{{ route('mahasiswa.profil') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-800/70 hover:text-emerald-700 dark:hover:text-emerald-400">
              <x-icon name="user" :size="15" />
              <span>Profil & Biodata Mahasiswa</span>
            </a>
            <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-left font-medium">
                <x-icon name="logout" :size="15" />
                <span>Keluar dari Akun</span>
              </button>
            </form>
          </div>
        </div>
      </div>

    </div>
  </header>

  {{-- 2. MOBILE TOP HEADER (JELAS, TEGAS & RAPI) --}}
  <header class="md:hidden fixed top-0 inset-x-0 h-14 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 z-40 px-4 flex items-center justify-between shadow-xs">
    <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2.5">
      <img src="{{ $logoUrl }}" alt="Logo" class="w-7 h-7 object-contain">
      <div>
        <div class="flex items-center gap-1 leading-none">
          <span class="text-sm font-black text-slate-900 dark:text-white">E-Surat</span>
          <span class="text-sm font-black text-emerald-600 dark:text-emerald-400">FITK</span>
        </div>
        <span class="text-[9.5px] text-slate-500 dark:text-slate-400 font-bold block mt-0.5">Portal Mahasiswa</span>
      </div>
    </a>

    <div class="flex items-center gap-2">
      <button type="button"
              @click="toggleDark()"
              class="w-8 h-8 rounded-full flex items-center justify-center text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xs"
              title="Ganti Tema">
        <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
        <svg class="w-4 h-4 block dark:hidden text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
      </button>

      {{-- Dropdown Profile Mahasiswa (Mobile - Persis Versi Web Sesuai Gambar) --}}
      <div class="relative" x-data="{ open: false }" @click.outside="open = false">
        <button @click="open = !open"
                class="flex items-center gap-1.5 pl-1.5 pr-2 py-1 rounded-full bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:border-emerald-500 transition-all text-left">
          <div class="w-7 h-7 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0 uppercase shadow-xs">
            {{ substr($namaMhs, 0, 1) }}
          </div>
          <div class="max-w-[75px] sm:max-w-[120px] truncate leading-tight">
            <span class="text-[11px] sm:text-xs font-bold text-slate-800 dark:text-slate-200 block truncate">{{ $namaMhs }}</span>
            <span class="text-[9.5px] sm:text-[10px] text-slate-500 dark:text-slate-400 block font-mono font-medium truncate">{{ $nimMhs }}</span>
          </div>
          <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 shrink-0" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </button>

        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 py-1.5 z-50 text-xs">
          <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-800">
            <p class="font-bold text-slate-900 dark:text-white truncate text-xs">{{ $namaMhs }}</p>
            <p class="text-[11px] text-slate-400 font-mono mt-0.5">NIM: {{ $nimMhs }}</p>
            <p class="text-[10.5px] text-emerald-600 dark:text-emerald-400 mt-0.5 truncate">{{ $prodiMhs }}</p>
          </div>
          <a href="{{ route('mahasiswa.profil') }}" @click="open = false" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-800/70 hover:text-emerald-700 dark:hover:text-emerald-400">
            <x-icon name="user" :size="15" />
            <span>Profil &amp; Biodata Mahasiswa</span>
          </a>
          <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-left font-semibold">
              <x-icon name="logout" :size="15" />
              <span>Keluar dari Akun</span>
            </button>
          </form>
        </div>
      </div>
    </div>
  </header>

  {{-- 3. AREA KONTEN MAHASISWA (RESPONSIF PADDING) --}}
  <main class="flex-1 w-full max-w-6xl mx-auto px-3 sm:px-6 pt-20 md:pt-28 pb-24 md:pb-12">
    @if (session('success'))
      <div class="mb-5 rounded-2xl p-4 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
        <x-icon name="check-circle" :size="17" class="text-emerald-600 shrink-0" />
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if (session('error'))
      <div class="mb-5 rounded-2xl p-4 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
        <x-icon name="x-circle" :size="17" class="text-rose-600 shrink-0" />
        <span>{{ session('error') }}</span>
      </div>
    @endif

    @yield('content')
  </main>

  {{-- 4. MOBILE BOTTOM TAB BAR (NATIVE APP FEEL) --}}
  <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-t border-slate-200 dark:border-slate-800 shadow-[0_-4px_20px_rgba(0,0,0,0.06)] px-2 py-1.5">
    <div class="grid grid-cols-4 items-center relative">
      {{-- Tab 1: Beranda --}}
      <a href="{{ route('mahasiswa.dashboard') }}"
         class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('mahasiswa.dashboard') ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800' }}">
        <x-icon name="dashboard" :size="20" />
        <span class="text-[10px] mt-1 font-semibold">Beranda</span>
      </a>

      {{-- Tab 2: Ajukan Surat (Elevated Floating Action Button) --}}
      <div class="relative flex justify-center">
        <a href="{{ route('mahasiswa.pengajuan.create') }}" class="absolute -top-7 flex flex-col items-center group">
          <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center shadow-lg shadow-emerald-600/40 border-4 border-slate-50 dark:border-slate-950 group-active:scale-95 transition-transform duration-200">
            <x-icon name="plus" :size="24" class="stroke-[2.5]" />
          </div>
          <span class="text-[10px] mt-7 font-bold text-emerald-600 dark:text-emerald-400">Ajukan</span>
        </a>
      </div>

      {{-- Tab 3: Pengajuan Saya --}}
      <a href="{{ route('mahasiswa.pengajuan.index') }}"
         class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('mahasiswa.pengajuan.index') || request()->routeIs('mahasiswa.pengajuan.show') ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800' }}">
        <x-icon name="file" :size="20" />
        <span class="text-[10px] mt-1 font-semibold">Pengajuan</span>
      </a>

      {{-- Tab 4: Profil Mahasiswa --}}
      <a href="{{ route('mahasiswa.profil') }}"
         class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('mahasiswa.profil') ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800' }}">
        <x-icon name="user" :size="20" />
        <span class="text-[10px] mt-1 font-semibold">Profil</span>
      </a>
    </div>
  </nav>

@endif

<script src="{{ asset('js/app.js') }}"></script>
{{-- Auto-logout & Prevent Back After Logout --}}
<script>
(function () {
  if (window.history && window.history.pushState) {
    window.history.pushState(null, document.title, window.location.href);
    window.addEventListener('popstate', function () {
      window.history.pushState(null, document.title, window.location.href);
    });
  }

  sessionStorage.setItem('auth_active', '1');

  var IDLE_TIMEOUT = 30 * 60 * 1000;
  var idleTimer;
  var logoutUrl = '{{ route("logout") }}';
  var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  function resetIdleTimer() {
    clearTimeout(idleTimer);
    idleTimer = setTimeout(function () {
      fetch(logoutUrl, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        credentials: 'same-origin',
      }).finally(function () {
        sessionStorage.removeItem('auth_active');
        window.location.href = '/';
      });
    }, IDLE_TIMEOUT);
  }

  ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(function (e) {
    document.addEventListener(e, resetIdleTimer, { passive: true });
  });

  resetIdleTimer();
})();
</script>

@stack('scripts')
</body>
</html>
