<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle ?? 'Panel Administrasi — E-Surat FITK' }}</title>

  {{-- Fonts: Plus Jakarta Sans (Modern UI) & Mono --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

  {{-- Anti-flicker Dark Mode detection --}}
  <script>
    if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark');
    }
  </script>

  {{-- Tailwind CSS CDN & Institutional Config --}}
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
    
    /* Custom Modern Slim Scrollbar */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    .dark ::-webkit-scrollbar-thumb { background: #334155; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    .dark ::-webkit-scrollbar-thumb:hover { background: #475569; }

    /* Glass Effect for Top Header */
    .glass-header {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
    }
    .dark .glass-header {
      background: rgba(15, 23, 42, 0.88);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
    }

    /* ===== ENTRANCE ANIMATIONS ===== */
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(14px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }
    .animate-fade-in-up { animation: fadeInUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) both; }
    .animate-fade-in    { animation: fadeIn  0.35s ease-out both; }
    .delay-50  { animation-delay: 50ms; }
    .delay-100 { animation-delay: 100ms; }
    .delay-150 { animation-delay: 150ms; }
    .delay-200 { animation-delay: 200ms; }
    .delay-300 { animation-delay: 300ms; }

    /* Shimmer / Skeleton */
    @keyframes shimmer {
      0%   { background-position: -200% 0; }
      100% { background-position: 200% 0; }
    }
    .animate-shimmer {
      background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
      background-size: 200% 100%;
      animation: shimmer 1.5s infinite;
    }
    .dark .animate-shimmer {
      background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
      background-size: 200% 100%;
    }
    .custom-scrollbar::-webkit-scrollbar { height: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
  </style>

  @stack('styles')
</head>
<body class="bg-slate-100/70 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen font-sans antialiased selection:bg-emerald-500 selection:text-white"
      x-data="{
        sidebarCollapsed: localStorage.getItem('admin_sidebar_collapsed') === 'true',
        mobileSidebarOpen: false,
        toggleSidebar() {
          this.sidebarCollapsed = !this.sidebarCollapsed;
          localStorage.setItem('admin_sidebar_collapsed', this.sidebarCollapsed);
        }
      }">

  @php
    $user = auth()->user();
    $admin = $user?->admin;
    $namaAdmin = $admin?->nama ?? $user?->name ?? 'Administrator';
    $roleName = $user && $user->isSuperAdmin() ? 'SUPER ADMIN' : 'ADMIN TATA USAHA';
    $badgeStyle = $user && $user->isSuperAdmin()
      ? 'background:#fef3c7; color:#92400e; border:1px solid #fde68a;'
      : 'background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;';
    
    // Hitung Pengajuan Baru & Perlu Tindakan untuk Badge Sidebar
    $pendingPengajuanCount = \App\Models\Pengajuan::whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI'])->count();
  @endphp

  <div class="flex min-h-screen overflow-x-hidden">

    {{-- ============================================================== --}}
    {{-- 1. MOBILE BACKDROP OVERLAY                                     --}}
    {{-- ============================================================== --}}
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

    {{-- ============================================================== --}}
    {{-- 2. COLLAPSIBLE INSTITUTIONAL SIDEBAR                           --}}
    {{-- ============================================================== --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex flex-col bg-slate-900 text-slate-300 border-r border-slate-800/90 shadow-2xl transition-all duration-300 ease-in-out"
           :class="{
             'w-64': !sidebarCollapsed,
             'w-20': sidebarCollapsed,
             '-translate-x-full lg:translate-x-0': !mobileSidebarOpen,
             'translate-x-0': mobileSidebarOpen
           }">

      {{-- Sidebar Brand Header --}}
      <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800/80 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 p-0.5 shadow-md shadow-emerald-500/20 shrink-0 flex items-center justify-center">
            <img src="{{ \App\Services\SuratService::logoUrl() }}" alt="Logo FITK" class="w-full h-full object-contain rounded-[10px] bg-white p-0.5">
          </div>
          <div class="leading-tight transition-opacity duration-200" x-show="!sidebarCollapsed" x-transition>
            <span class="text-sm font-black text-white tracking-tight font-sans block truncate">E-Surat FITK</span>
            <span class="text-[10px] font-bold text-emerald-400 tracking-wider block">PANEL TATA USAHA</span>
          </div>
        </a>

        {{-- Mobile Close Button --}}
        <button @click="mobileSidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1 rounded-lg">
          <x-icon name="x" :size="20" />
        </button>
      </div>

      {{-- Sidebar Navigation List --}}
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
        
        {{-- Section 1: UTAMA --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500 transition-all duration-200"
             x-show="!sidebarCollapsed" x-transition>
            Menu Utama
          </p>
          <div class="mt-2 space-y-1">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="dashboard" :size="18" class="{{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Dashboard</span>

              {{-- Tooltip when collapsed --}}
              <div x-show="sidebarCollapsed"
                   class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Dashboard
              </div>
            </a>
          </div>
        </div>

        {{-- Section 2: PERSURATAN --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500 transition-all duration-200"
             x-show="!sidebarCollapsed" x-transition>
            Layanan Persuratan
          </p>
          <div class="mt-2 space-y-1">
            {{-- Pengajuan Masuk --}}
            <a href="{{ route('admin.pengajuan.index') }}"
               class="group relative flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.pengajuan.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <div class="flex items-center gap-3 min-w-0">
                <x-icon name="inbox" :size="18" class="{{ request()->routeIs('admin.pengajuan.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
                <span class="truncate" x-show="!sidebarCollapsed" x-transition>Pengajuan Masuk</span>
              </div>

              {{-- Badge Notifikasi Antrean --}}
              @if ($pendingPengajuanCount > 0)
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-amber-400 text-slate-950 shadow-xs shrink-0"
                      x-show="!sidebarCollapsed" x-transition>
                  {{ $pendingPengajuanCount }}
                </span>
              @endif

              {{-- Tooltip when collapsed --}}
              <div x-show="sidebarCollapsed"
                   class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Pengajuan Masuk ({{ $pendingPengajuanCount }})
              </div>
            </a>

            {{-- Surat Diterbitkan --}}
            <a href="{{ route('admin.surat.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.surat.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="file" :size="18" class="{{ request()->routeIs('admin.surat.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Surat Diterbitkan</span>

              {{-- Tooltip when collapsed --}}
              <div x-show="sidebarCollapsed"
                   class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Surat Diterbitkan
              </div>
            </a>
          </div>
        </div>

        {{-- Section 3: MASTER DATA --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500 transition-all duration-200"
             x-show="!sidebarCollapsed" x-transition>
            Master Dokumen
          </p>
          <div class="mt-2 space-y-1">
            {{-- Jenis Surat --}}
            <a href="{{ route('admin.jenis-surat.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.jenis-surat.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="settings" :size="18" class="{{ request()->routeIs('admin.jenis-surat.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Jenis Surat</span>

              <div x-show="sidebarCollapsed"
                   class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Jenis Surat
              </div>
            </a>

            {{-- Program Studi --}}
            <a href="{{ route('admin.program-studi.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.program-studi.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="users" :size="18" class="{{ request()->routeIs('admin.program-studi.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Program Studi</span>

              <div x-show="sidebarCollapsed"
                   class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Program Studi
              </div>
            </a>

            {{-- Pejabat Penandatangan --}}
            <a href="{{ route('admin.pejabat.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.pejabat.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="crown" :size="18" class="{{ request()->routeIs('admin.pejabat.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Pejabat Penandatangan</span>

              <div x-show="sidebarCollapsed"
                   class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Pejabat Penandatangan
              </div>
            </a>
          </div>
        </div>

        {{-- Section 4: PENGATURAN & AKUN --}}
        <div>
          <p class="px-3 text-[10px] font-black uppercase tracking-wider text-slate-500 transition-all duration-200"
             x-show="!sidebarCollapsed" x-transition>
            Sistem
          </p>
          <div class="mt-2 space-y-1">
            @if ($user && $user->isSuperAdmin())
              {{-- Kelola Akun Admin (Khusus Super Admin) --}}
              <a href="{{ route('admin.akun.index') }}"
                 class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.akun.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
                <x-icon name="shield" :size="18" class="{{ request()->routeIs('admin.akun.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
                <span class="truncate" x-show="!sidebarCollapsed" x-transition>Kelola Akun Admin</span>

                <div x-show="sidebarCollapsed"
                     class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                  Kelola Akun Admin
                </div>
              </a>
            @endif

            {{-- Pengaturan Sistem --}}
            <a href="{{ route('admin.pengaturan.index') }}"
               class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition-all duration-200 {{ request()->routeIs('admin.pengaturan.*') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/70' }}">
              <x-icon name="lock" :size="18" class="{{ request()->routeIs('admin.pengaturan.*') ? 'text-white' : 'text-slate-400 group-hover:text-emerald-400' }} shrink-0" />
              <span class="truncate" x-show="!sidebarCollapsed" x-transition>Pengaturan Sistem</span>

              <div x-show="sidebarCollapsed"
                   class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-950 text-white text-[11px] font-medium rounded-lg shadow-xl border border-slate-800 whitespace-nowrap z-50 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity">
                Pengaturan Sistem
              </div>
            </a>
          </div>
        </div>

      </nav>

      {{-- Sidebar Footer: Collapse Toggle Button (Desktop) --}}
      <div class="p-3 border-t border-slate-800/80 shrink-0 hidden lg:flex items-center justify-between">
        <button type="button"
                @click="toggleSidebar()"
                class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800/70 transition-all">
          <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': sidebarCollapsed }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
          </svg>
          <span x-show="!sidebarCollapsed" x-transition>Ciutkan Menu</span>
        </button>
      </div>

    </aside>

    {{-- ============================================================== --}}
    {{-- 3. MAIN WORKSPACE WRAPPER (DYNAMIC PADDING ACCORDING TO SIDEBAR) --}}
    {{-- ============================================================== --}}
    <div class="flex-1 flex flex-col min-w-0 transition-all duration-300 ease-in-out"
         :class="{
           'lg:pl-64': !sidebarCollapsed,
           'lg:pl-20': sidebarCollapsed
         }">

      {{-- Top Header Minimalis & Fungsional --}}
      <header class="sticky top-0 z-30 h-16 glass-header border-b border-slate-200/80 dark:border-slate-800 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
        
        {{-- Left: Mobile Toggle & Quick Search --}}
        <div class="flex items-center gap-3">
          {{-- Mobile Menu Trigger --}}
          <button @click="mobileSidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800">
            <x-icon name="menu" :size="20" />
          </button>

          {{-- Quick Search Bar / Shortcut --}}
          <div class="relative hidden sm:block w-64 lg:w-80">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
              <x-icon name="search" :size="15" />
            </span>
            <input type="text"
                   placeholder="Cari NIM, Mahasiswa, No. Surat... (Ctrl+K)"
                   class="w-full pl-9 pr-4 py-1.5 text-xs rounded-xl bg-slate-100/80 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-800 dark:text-slate-200 placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all">
          </div>
        </div>

        {{-- Right: Date Pill, Theme Switcher & Admin Profile --}}
        <div class="flex items-center gap-3">
          
          {{-- Academic Calendar Pill --}}
          <div class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 text-xs font-semibold">
            <x-icon name="calendar" :size="13" class="text-emerald-600 dark:text-emerald-400" />
            <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
          </div>

          {{-- Dark Mode Toggle --}}
          <button type="button"
                  onclick="document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');"
                  class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 transition-all"
                  title="Ganti Tema">
            <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <svg class="w-4 h-4 block dark:hidden text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
          </button>

          {{-- Admin Profile Dropdown Capsule --}}
          <div class="relative" x-data="{ open: false }" @click.outside="open = false">
            <button @click="open = !open"
                    class="flex items-center gap-2.5 pl-2 pr-3 py-1 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 hover:border-emerald-300 dark:hover:border-emerald-700 shadow-xs transition-all text-left">
              <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 text-white font-black text-xs flex items-center justify-center uppercase shadow-xs">
                {{ substr($namaAdmin, 0, 1) }}
              </div>
              <div class="hidden sm:block leading-tight text-left">
                <span class="text-xs font-bold text-slate-900 dark:text-white block truncate max-w-[130px]">{{ $namaAdmin }}</span>
                <span class="inline-flex items-center px-1.5 py-0.2 rounded-full text-[9.5px] font-extrabold tracking-wider" style="{{ $badgeStyle }}">
                  {{ $roleName }}
                </span>
              </div>
              <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            {{-- Dropdown Body --}}
            <div x-show="open"
                 x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="absolute right-0 mt-2 w-60 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 py-2 z-50 text-xs">
              
              <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800">
                <p class="font-bold text-slate-900 dark:text-white">{{ $namaAdmin }}</p>
                <p class="text-[11px] text-slate-400 truncate">{{ $user->email }}</p>
              </div>

              <a href="{{ route('admin.profil') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-800/70 hover:text-emerald-700 dark:hover:text-emerald-400">
                <x-icon name="user" :size="15" />
                <span>Profil & Keamanan Akun</span>
              </a>

              <div class="border-t border-slate-100 dark:border-slate-800 my-1"></div>

              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 text-left font-medium">
                  <x-icon name="logout" :size="15" />
                  <span>Keluar dari Sistem</span>
                </button>
              </form>
            </div>
          </div>

        </div>
      </header>

      {{-- ============================================================== --}}
      {{-- 4. KONTEN UTAMA (WORKSPACE LUAS UNTUK TABEL & MONITORING)     --}}
      {{-- ============================================================== --}}
      <main class="flex-1 w-full max-w-full px-4 sm:px-6 lg:px-8 py-6">
        
        {{-- Flash Alerts --}}
        @if (session('success'))
          <div class="mb-5 rounded-2xl p-4 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm flex items-start gap-3 shadow-xs animate-fade-in">
            <x-icon name="check-circle" :size="20" class="text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" />
            <div class="flex-1 font-medium">{{ session('success') }}</div>
          </div>
        @endif

        @if (session('error'))
          <div class="mb-5 rounded-2xl p-4 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm flex items-start gap-3 shadow-xs animate-fade-in">
            <x-icon name="alert" :size="20" class="text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" />
            <div class="flex-1 font-medium">{{ session('error') }}</div>
          </div>
        @endif

        {{-- Area Konten Halaman --}}
        @yield('content')
      </main>

      {{-- Clean Institutional Footer --}}
      <footer class="mt-auto border-t border-slate-200/80 dark:border-slate-800/80 bg-white/50 dark:bg-slate-900/40 px-4 sm:px-6 lg:px-8 py-4 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 dark:text-slate-400 gap-2">
        <div>
          &copy; {{ date('Y') }} <strong>E-Surat FITK</strong> &mdash; Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon.
        </div>
        <div class="text-[11px] font-mono text-slate-400">
          v2.4 &bull; Production Ready
        </div>
      </footer>

    </div>

  </div>

  @stack('scripts')
</body>
</html>
