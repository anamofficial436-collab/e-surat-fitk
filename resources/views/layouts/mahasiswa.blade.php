<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle ?? 'Portal Mahasiswa — E-Surat FITK' }}</title>

  {{-- Fonts: Plus Jakarta Sans (Modern UI) & Lora (Akademik) --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Lora:ital,wght@0,600;1,600&display=swap" rel="stylesheet">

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
            serif: ['Lora', 'Georgia', 'serif'],
          }
        }
      }
    }
  </script>

  {{-- Alpine.js CDN --}}
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    [x-cloak] { display: none !important; }
    
    /* Smooth color transitions only (jangan override animation) */
    *, *::before, *::after { box-sizing: border-box; }

    /* Floating Pill Navbar Blur Effect */
    .glass-pill {
      background: rgba(255, 255, 255, 0.82);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }
    .dark .glass-pill {
      background: rgba(15, 23, 42, 0.85);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }

    /* Bottom Nav Bar Blur */
    .glass-bottom-bar {
      background: rgba(255, 255, 255, 0.90);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
    }
    .dark .glass-bottom-bar {
      background: rgba(15, 23, 42, 0.92);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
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

    /* Reset anti horizontal scroll */
    html, body { overflow-x: hidden; max-width: 100vw; }
  </style>

  @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen flex flex-col font-sans antialiased selection:bg-emerald-500 selection:text-white">

  @php
    $user = auth()->user();
    $mahasiswa = $user?->mahasiswa;
    $namaMhs = $mahasiswa?->nama_lengkap ?? $user?->name ?? 'Mahasiswa';
    $nimMhs = $mahasiswa?->nim ?? '-';
    $prodiMhs = $mahasiswa?->program_studi ?? $mahasiswa?->prodi?->nama_prodi ?? 'FITK';
  @endphp

  {{-- ============================================================== --}}
  {{-- 1. DESKTOP / TABLET: FLOATING PILL NAVBAR                     --}}
  {{-- ============================================================== --}}
  <header class="hidden md:block fixed top-4 inset-x-0 z-50 px-4 sm:px-6">
    <div class="max-w-5xl mx-auto glass-pill rounded-full border border-slate-200/80 dark:border-slate-800/80 shadow-lg shadow-slate-900/5 px-4 sm:px-5 py-2.5 flex items-center justify-between gap-4">
      
      {{-- Brand Logo & Kampus Title --}}
      <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2.5 group shrink-0">
        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 p-0.5 shadow-md shadow-emerald-600/20 group-hover:scale-105 transition-transform duration-200">
          <img src="{{ \App\Services\SuratService::logoUrl() }}" alt="Logo FITK" class="w-full h-full object-contain rounded-full bg-white p-0.5">
        </div>
        <div class="leading-tight">
          <div class="flex items-center gap-1.5">
            <span class="text-sm font-extrabold tracking-tight text-slate-900 dark:text-white">E-Surat FITK</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-950/80 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/50">MHS</span>
          </div>
          <span class="text-[10.5px] font-medium text-slate-500 dark:text-slate-400 block -mt-0.5">UIN Siber Cirebon</span>
        </div>
      </a>

      {{-- Nav Links Capsule Items --}}
      <nav class="flex items-center gap-1 bg-slate-100/70 dark:bg-slate-800/60 p-1 rounded-full border border-slate-200/60 dark:border-slate-700/60 text-xs font-semibold">
        {{-- Beranda --}}
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="px-3.5 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-white dark:bg-slate-900 text-emerald-700 dark:text-emerald-400 shadow-sm font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
          <x-icon name="dashboard" :size="15" />
          <span>Beranda</span>
        </a>

        {{-- Ajukan Surat --}}
        <a href="{{ route('mahasiswa.pengajuan.create') }}"
           class="px-3.5 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.pengajuan.create') ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-sm font-bold shadow-emerald-600/30' : 'text-slate-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
          <x-icon name="plus" :size="15" />
          <span>Ajukan Surat</span>
        </a>

        {{-- Pengajuan Saya --}}
        <a href="{{ route('mahasiswa.pengajuan.index') }}"
           class="px-3.5 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.pengajuan.index') || request()->routeIs('mahasiswa.pengajuan.show') ? 'bg-white dark:bg-slate-900 text-emerald-700 dark:text-emerald-400 shadow-sm font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
          <x-icon name="file" :size="15" />
          <span>Pengajuan Saya</span>
        </a>

        {{-- Panduan Layanan --}}
        <a href="{{ route('mahasiswa.panduan') }}"
           class="px-3 py-1.5 rounded-full flex items-center gap-1.5 transition-all duration-200 {{ request()->routeIs('mahasiswa.panduan') ? 'bg-white dark:bg-slate-900 text-emerald-700 dark:text-emerald-400 shadow-sm font-bold' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
          <x-icon name="external-link" :size="14" />
          <span>Panduan</span>
        </a>
      </nav>

      {{-- Right: Dark Mode Toggle & Profile Capsule --}}
      <div class="flex items-center gap-2">
        {{-- Dark Mode Toggle --}}
        <button type="button"
                onclick="document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');"
                class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white bg-slate-100/80 dark:bg-slate-800/80 border border-slate-200/70 dark:border-slate-700/60 hover:scale-105 transition-all"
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
                  class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-slate-100/80 dark:bg-slate-800/80 border border-slate-200/80 dark:border-slate-700/70 hover:border-emerald-300 dark:hover:border-emerald-700 transition-all text-left">
            <div class="w-7 h-7 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center shrink-0 uppercase shadow-xs">
              {{ substr($namaMhs, 0, 1) }}
            </div>
            <div class="max-w-[120px] truncate leading-tight hidden lg:block">
              <span class="text-xs font-bold text-slate-800 dark:text-slate-200 block truncate">{{ $namaMhs }}</span>
              <span class="text-[10px] text-slate-400 block font-mono">{{ $nimMhs }}</span>
            </div>
            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </button>

          {{-- Dropdown Menu --}}
          <div x-show="open"
               x-cloak
               x-transition:enter="transition ease-out duration-150"
               x-transition:enter-start="opacity-0 scale-95 translate-y-2"
               x-transition:enter-end="opacity-100 scale-100 translate-y-0"
               x-transition:leave="transition ease-in duration-100"
               x-transition:leave-start="opacity-100 scale-100 translate-y-0"
               x-transition:leave-end="opacity-0 scale-95 translate-y-2"
               class="absolute right-0 mt-2 w-56 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 py-1.5 z-50 text-xs">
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

  {{-- ============================================================== --}}
  {{-- 2. MOBILE TOP BAR (MINIMALIS)                                  --}}
  {{-- ============================================================== --}}
  <header class="md:hidden fixed top-0 inset-x-0 h-14 glass-pill border-b border-slate-200/80 dark:border-slate-800/80 z-40 px-4 flex items-center justify-between">
    <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2">
      <img src="{{ \App\Services\SuratService::logoUrl() }}" alt="Logo" class="w-7 h-7 object-contain">
      <div>
        <span class="text-sm font-black text-slate-900 dark:text-white">E-Surat FITK</span>
        <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-bold block -mt-1">Mahasiswa</span>
      </div>
    </a>

    <div class="flex items-center gap-2">
      <button type="button"
              onclick="document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');"
              class="w-8 h-8 rounded-full flex items-center justify-center text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800">
        <svg class="w-4 h-4 hidden dark:block text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 9H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
        <svg class="w-4 h-4 block dark:hidden text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
      </button>

      <a href="{{ route('mahasiswa.profil') }}" class="w-8 h-8 rounded-full bg-emerald-600 text-white font-bold text-xs flex items-center justify-center uppercase shadow-xs">
        {{ substr($namaMhs, 0, 1) }}
      </a>
    </div>
  </header>

  {{-- ============================================================== --}}
  {{-- 3. AREA KONTEN UTAMA DENGAN PADDING RESPONSIF                 --}}
  {{-- ============================================================== --}}
  <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 pt-20 md:pt-28 pb-24 md:pb-12">
    {{-- Flash Notifications --}}
    @if (session('success'))
      <div class="mb-5 rounded-2xl p-4 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm flex items-start gap-3 shadow-sm animate-fade-in">
        <x-icon name="check-circle" :size="20" class="text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" />
        <div class="flex-1 font-medium">{{ session('success') }}</div>
      </div>
    @endif

    @if (session('error'))
      <div class="mb-5 rounded-2xl p-4 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 text-sm flex items-start gap-3 shadow-sm animate-fade-in">
        <x-icon name="alert" :size="20" class="text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" />
        <div class="flex-1 font-medium">{{ session('error') }}</div>
      </div>
    @endif

    {{-- Content Slot --}}
    @yield('content')
  </main>

  {{-- ============================================================== --}}
  {{-- 4. MOBILE BOTTOM TAB BAR (NATIVE APP FEEL)                     --}}
  {{-- ============================================================== --}}
  <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 glass-bottom-bar border-t border-slate-200/90 dark:border-slate-800 shadow-[0_-8px_25px_rgba(0,0,0,0.08)] px-2 py-1.5">
    <div class="grid grid-cols-4 items-center relative">
      
      {{-- Tab 1: Beranda --}}
      <a href="{{ route('mahasiswa.dashboard') }}"
         class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('mahasiswa.dashboard') ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-slate-400 dark:text-slate-500 hover:text-slate-700' }}">
        <x-icon name="dashboard" :size="20" />
        <span class="text-[10px] mt-1">Beranda</span>
      </a>

      {{-- Tab 2: Ajukan Surat (Floating Center Action Button) --}}
      <div class="relative flex justify-center">
        <a href="{{ route('mahasiswa.pengajuan.create') }}"
           class="absolute -top-7 flex flex-col items-center group">
          <div class="w-13 h-13 w-12 h-12 rounded-full bg-gradient-to-tr from-emerald-600 to-teal-500 text-white flex items-center justify-center shadow-lg shadow-emerald-600/40 border-4 border-slate-50 dark:border-slate-950 group-active:scale-95 transition-transform duration-200">
            <x-icon name="plus" :size="24" class="stroke-[2.5]" />
          </div>
          <span class="text-[10px] mt-7 font-bold text-emerald-600 dark:text-emerald-400">Ajukan</span>
        </a>
      </div>

      {{-- Tab 3: Pengajuan Saya / Riwayat --}}
      <a href="{{ route('mahasiswa.pengajuan.index') }}"
         class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('mahasiswa.pengajuan.index') || request()->routeIs('mahasiswa.pengajuan.show') ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-slate-400 dark:text-slate-500 hover:text-slate-700' }}">
        <x-icon name="file" :size="20" />
        <span class="text-[10px] mt-1">Pengajuan</span>
      </a>

      {{-- Tab 4: Profil Mahasiswa --}}
      <a href="{{ route('mahasiswa.profil') }}"
         class="flex flex-col items-center justify-center py-1 rounded-xl transition-all {{ request()->routeIs('mahasiswa.profil') ? 'text-emerald-600 dark:text-emerald-400 font-bold' : 'text-slate-400 dark:text-slate-500 hover:text-slate-700' }}">
        <x-icon name="user" :size="20" />
        <span class="text-[10px] mt-1">Profil</span>
      </a>

    </div>
  </nav>

  @stack('scripts')
</body>
</html>
