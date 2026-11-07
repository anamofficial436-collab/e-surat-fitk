<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle ?? 'E-Surat FITK' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">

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
          }
        }
      }
    }
  </script>

  {{-- Alpine.js CDN --}}
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  <style>
    /* ===== SKELETON SHIMMER LOADER ===== */
    .skeleton {
      background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
      background-size: 200% 100%;
      animation: skeleton-shimmer 1.5s infinite;
      border-radius: 6px;
    }
    .dark .skeleton {
      background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
      background-size: 200% 100%;
    }
    @keyframes skeleton-shimmer {
      0%   { background-position: 200% 0; }
      100% { background-position: -200% 0; }
    }
    .skeleton-text   { height: 14px; margin-bottom: 8px; }
    .skeleton-title  { height: 20px; width: 60%; margin-bottom: 12px; }
    .skeleton-avatar { width: 38px; height: 38px; border-radius: 50%; }

    /* ===== ENTRANCE & DASHBOARD ANIMATIONS ===== */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }
    .animate-fade-in-up {
      animation: fadeInUp 0.45s cubic-bezier(0.16, 1, 0.3, 1) both;
    }
    .animate-fade-in {
      animation: fadeIn 0.35s ease-out both;
    }
    .delay-75  { animation-delay: 75ms; }
    .delay-100 { animation-delay: 100ms; }
    .delay-150 { animation-delay: 150ms; }
    .delay-200 { animation-delay: 200ms; }
    .delay-250 { animation-delay: 250ms; }
    .delay-300 { animation-delay: 300ms; }
    .delay-350 { animation-delay: 350ms; }

    /* Card & Table Interactive Micro-interactions */
    .dashboard-card-hover {
      transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .dashboard-card-hover:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px -5px rgba(5, 150, 105, 0.12), 0 8px 10px -6px rgba(5, 150, 105, 0.08);
    }
    .table-row-hover {
      transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .table-row-hover:hover {
      background-color: rgba(236, 253, 245, 0.65);
    }
    .dark .table-row-hover:hover {
      background-color: rgba(6, 78, 59, 0.25);
    }

    /* ===== GLOBAL RESET & BASE ===== */
    *, *::before, *::after { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;
      background-color: #f8fafc;
      color: #0f172a;
      -webkit-font-smoothing: antialiased;
      transition: background-color 0.25s ease, color 0.25s ease;
    }
    html.dark body {
      background-color: #020617;
      color: #f8fafc;
    }

    /* ===== APP SHELL LAYOUT ===== */
    .app-shell {
      display: flex;
      min-height: 100vh;
    }

    /* ===== SIDEBAR OVERLAY (mobile) ===== */
    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.45);
      backdrop-filter: blur(4px);
      z-index: 39;
      transition: opacity 0.3s ease;
    }
    .sidebar-overlay.active {
      display: block;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 264px;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-right: 1px solid #e2e8f0;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.04);
      display: flex;
      flex-direction: column;
      z-index: 40;
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.25s ease, border-color 0.25s ease;
      overflow: hidden;
    }
    html.dark .sidebar {
      background: rgba(15, 23, 42, 0.95);
      border-right-color: #1e293b;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.2);
    }

    /* ===== SIDEBAR HEADER ===== */
    .sidebar-header {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 18px 20px;
      border-bottom: 1px solid #e2e8f0;
      background: #ffffff;
      flex-shrink: 0;
      transition: background-color 0.25s ease, border-color 0.25s ease;
    }
    html.dark .sidebar-header {
      background: #0f172a;
      border-bottom-color: #1e293b;
    }
    .logo-badge {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, #ecfdf5, #d1fae5);
      border: 1.5px solid #a7f3d0;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      flex-shrink: 0;
      box-shadow: 0 2px 8px rgba(5, 150, 105, 0.15);
    }
    html.dark .logo-badge {
      background: linear-gradient(135deg, #064e3b, #022c22);
      border-color: #059669;
    }
    .logo-badge img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }
    .sidebar-header .title {
      font-size: 16px;
      font-weight: 800;
      color: #064e3b;
      letter-spacing: -0.3px;
      line-height: 1.2;
    }
    html.dark .sidebar-header .title {
      color: #34d399;
    }

    /* ===== SIDEBAR NAV ===== */
    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      padding: 14px 12px 24px;
      scrollbar-width: thin;
      scrollbar-color: #a7f3d0 transparent;
    }
    .sidebar-nav::-webkit-scrollbar { width: 4px; }
    .sidebar-nav::-webkit-scrollbar-thumb { background: #a7f3d0; border-radius: 4px; }
    .sidebar-nav::-webkit-scrollbar-track { background: transparent; }

    /* ===== NAV GROUP HEADINGS ===== */
    .sidebar-nav-heading {
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 0.08em;
      color: #94a3b8;
      text-transform: uppercase;
      padding: 16px 10px 6px;
      user-select: none;
    }
    html.dark .sidebar-nav-heading {
      color: #64748b;
    }
    .sidebar-nav-heading:first-child {
      padding-top: 6px;
    }

    /* ===== NAV LINKS ===== */
    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 13.5px;
      font-weight: 600;
      color: #475569;
      text-decoration: none;
      margin-bottom: 2px;
      border-left: 3.5px solid transparent;
      transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
    }
    html.dark .sidebar-link {
      color: #94a3b8;
    }
    .sidebar-link:hover {
      background-color: #f0fdf4;
      color: #059669;
      border-left-color: #6ee7b7;
      transform: translateX(2px);
    }
    html.dark .sidebar-link:hover {
      background-color: rgba(6, 95, 70, 0.2);
      color: #34d399;
      border-left-color: #10b981;
    }
    .sidebar-link.active {
      background-color: #ecfdf5;
      color: #047857;
      font-weight: 700;
      border-left-color: #059669;
      box-shadow: 0 1px 4px rgba(5, 150, 105, 0.12);
    }
    html.dark .sidebar-link.active {
      background-color: rgba(6, 95, 70, 0.35);
      color: #34d399;
      border-left-color: #10b981;
      box-shadow: 0 1px 8px rgba(16, 185, 129, 0.18);
    }

    /* ===== MAIN CONTENT ===== */
    .main-content {
      flex: 1;
      margin-left: 264px;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      background-color: #f8fafc;
      transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.25s ease;
    }
    html.dark .main-content {
      background-color: #020617;
    }

    /* ===== NAVBAR ===== */
    .navbar {
      position: sticky;
      top: 0;
      z-index: 30;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 24px;
      height: 64px;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border-bottom: 1px solid #e2e8f0;
      box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
      flex-shrink: 0;
      transition: background-color 0.25s ease, border-color 0.25s ease;
    }
    html.dark .navbar {
      background: rgba(15, 23, 42, 0.92);
      border-bottom-color: #1e293b;
      box-shadow: 0 1px 8px rgba(0, 0, 0, 0.2);
    }

    .navbar-menu-btn {
      display: none;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border-radius: 8px;
      background: transparent;
      border: 1px solid #e2e8f0;
      color: #475569;
      cursor: pointer;
    }
    html.dark .navbar-menu-btn {
      border-color: #334155;
      color: #cbd5e1;
    }

    .navbar-user-info {
      display: flex;
      flex-direction: column;
      gap: 1px;
    }
    .user-name {
      font-size: 13.5px;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.2;
    }
    html.dark .user-name {
      color: #f8fafc;
    }
    .user-sub {
      font-size: 11.5px;
      color: #64748b;
      line-height: 1.2;
    }
    html.dark .user-sub {
      color: #94a3b8;
    }

    .avatar-circle {
      border-radius: 50%;
      background: linear-gradient(135deg, #059669, #047857);
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .navbar-role-pill {
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 0.05em;
      padding: 1.5px 7px;
      border-radius: 999px;
      text-transform: uppercase;
    }
    .navbar-role-admin {
      background: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
    }
    html.dark .navbar-role-admin {
      background: rgba(6, 95, 70, 0.3);
      color: #34d399;
      border-color: #059669;
    }
    .navbar-role-mahasiswa {
      background: #eff6ff;
      color: #1d4ed8;
      border: 1px solid #bfdbfe;
    }
    html.dark .navbar-role-mahasiswa {
      background: rgba(29, 78, 216, 0.2);
      color: #93c5fd;
      border-color: #2563eb;
    }

    /* ===== PAGE ===== */
    .page {
      flex: 1;
      padding: 28px 24px 40px;
    }

    /* ===== GLOBAL DARK MODE ENHANCEMENTS ===== */
    html.dark {
      --surface: #020617;
      --surface-raised: #0f172a;
      --navy: #f8fafc;
    }
    html.dark .card,
    html.dark .wizard-card,
    html.dark .slot-card {
      background: #0f172a !important;
      border-color: #1e293b !important;
      color: #f1f5f9 !important;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.4), 0 2px 4px -2px rgba(0, 0, 0, 0.3) !important;
    }
    html.dark .card-header,
    html.dark .wizard-card-header {
      border-color: #1e293b !important;
      color: #f1f5f9 !important;
    }
    html.dark .wizard-step {
      color: #94a3b8 !important;
    }
    html.dark .wizard-step-dot {
      background: #1e293b !important;
      color: #94a3b8 !important;
      border-color: #334155 !important;
    }
    html.dark .wizard-step.active .wizard-step-dot {
      background: #059669 !important;
      color: #ffffff !important;
      border-color: #10b981 !important;
      box-shadow: 0 0 12px rgba(16, 185, 129, 0.4) !important;
    }
    html.dark .wizard-step.done .wizard-step-dot {
      background: #047857 !important;
      color: #ffffff !important;
      border-color: #059669 !important;
    }
    html.dark .wizard-step.active .wizard-step-label {
      color: #34d399 !important;
    }
    html.dark .wizard-step.done .wizard-step-label {
      color: #10b981 !important;
    }
    html.dark .wizard-step:not(:last-child)::after {
      background: #334155 !important;
    }
    html.dark .field label,
    html.dark label {
      color: #cbd5e1 !important;
    }
    html.dark .field input,
    html.dark .field select,
    html.dark .field textarea,
    html.dark input[type="text"],
    html.dark input[type="email"],
    html.dark input[type="password"],
    html.dark input[type="number"],
    html.dark select,
    html.dark textarea {
      background: #1e293b !important;
      border-color: #334155 !important;
      color: #f1f5f9 !important;
    }
    html.dark input:disabled,
    html.dark select:disabled,
    html.dark textarea:disabled {
      background: #0b1120 !important;
      color: #64748b !important;
      border-color: #1e293b !important;
    }
    html.dark input:focus,
    html.dark select:focus,
    html.dark textarea:focus {
      border-color: #10b981 !important;
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25) !important;
    }
    html.dark .table-responsive table th {
      background: #1e293b !important;
      color: #cbd5e1 !important;
      border-color: #334155 !important;
    }
    html.dark .table-responsive table td {
      border-color: #1e293b !important;
      color: #e2e8f0 !important;
    }
    html.dark .table-responsive table tr:hover td {
      background: rgba(30, 41, 59, 0.5) !important;
    }
    html.dark .list-row {
      border-color: #1e293b !important;
      color: #e2e8f0 !important;
    }
    html.dark .list-row:hover {
      background: #1e293b !important;
    }
    html.dark .text-muted {
      color: #94a3b8 !important;
    }
    html.dark .empty-state {
      color: #94a3b8 !important;
    }
    html.dark .empty-state .title {
      color: #f1f5f9 !important;
    }
    html.dark .btn-outline {
      border-color: #334155 !important;
      color: #cbd5e1 !important;
      background: transparent !important;
    }
    html.dark .btn-outline:hover {
      background: #1e293b !important;
      color: #ffffff !important;
      border-color: #475569 !important;
    }
    html.dark .pagination {
      border-color: #1e293b !important;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1023px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.sidebar-open {
        transform: translateX(0);
      }
      .main-content {
        margin-left: 0;
      }
      .navbar-menu-btn {
        display: flex;
      }
      .navbar-logout-label {
        display: none;
      }
    }

    @media print {
      .sidebar, .navbar { display: none; }
      .main-content { margin-left: 0; }
    }
  </style>

  @stack('styles')
</head>
<body x-data="{
        sidebarOpen: false,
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

@php
  $user    = auth()->user();
  $isAdmin = $user && $user->isAdmin();
  $role    = $user ? strtoupper($user->role) : null;
  $initial = $user ? strtoupper(substr($user->nama, 0, 1)) : '?';

  $menuMahasiswa = [
      'MENU UTAMA' => [
          ['label' => 'Dashboard',       'url' => route('mahasiswa.dashboard'), 'active' => request()->routeIs('mahasiswa.dashboard'), 'icon' => 'dashboard'],
          ['label' => 'Buat Pengajuan',  'url' => route('mahasiswa.pengajuan.create'), 'active' => request()->routeIs('mahasiswa.pengajuan.create'), 'icon' => 'pencil'],
          ['label' => 'Pengajuan Saya',  'url' => route('mahasiswa.pengajuan.index'), 'active' => request()->routeIs('mahasiswa.pengajuan.*') && !request()->routeIs('mahasiswa.pengajuan.create'), 'icon' => 'file'],
          ['label' => 'Profil Saya',     'url' => route('mahasiswa.profil'), 'active' => request()->routeIs('mahasiswa.profil*') || request()->routeIs('profile.*'), 'icon' => 'user'],
      ],
      'PANDUAN & BANTUAN' => [
          ['label' => 'Pedoman Surat',   'url' => route('mahasiswa.panduan'), 'active' => request()->routeIs('mahasiswa.panduan'), 'icon' => 'alert'],
          ['label' => 'DocuSign UIN SSC','url' => 'https://docusign.uinssc.ac.id', 'active' => false, 'icon' => 'check-circle', 'external' => true],
      ],
  ];

  $menuAdmin = [
      'UTAMA' => [
          ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard'],
      ],
      'KELOLA SURAT' => [
          ['label' => 'Pengajuan Masuk',   'url' => route('admin.pengajuan.index'), 'active' => request()->routeIs('admin.pengajuan.*'), 'icon' => 'inbox'],
          ['label' => 'Surat Diterbitkan', 'url' => route('admin.surat.index'), 'active' => request()->routeIs('admin.surat.*'), 'icon' => 'file'],
          ['label' => 'Jenis Surat',       'url' => route('admin.jenis-surat.index'), 'active' => request()->routeIs('admin.jenis-surat.*'), 'icon' => 'file'],
      ],
      'DATA MASTER' => [
          ['label' => 'Program Studi',     'url' => route('admin.program-studi.index'), 'active' => request()->routeIs('admin.program-studi.*'), 'icon' => 'users'],
      ],
      'PENGATURAN' => [
          ['label' => 'Pengaturan Sistem', 'url' => route('admin.pengaturan.index'), 'active' => request()->routeIs('admin.pengaturan.*'), 'icon' => 'settings'],
          ['label' => 'Profil Saya',       'url' => route('admin.profil'), 'active' => request()->routeIs('admin.profil*'), 'icon' => 'user'],
      ],
  ];

  if ($user && $user->isSuperAdmin()) {
      $menuAdmin['DATA MASTER'][] = [
          'label'  => 'Kelola Akun Admin',
          'url'    => route('admin.akun.index'),
          'active' => request()->routeIs('admin.akun.*'),
          'icon'   => 'users',
      ];
  }

  $menuGroups = $isAdmin ? $menuAdmin : $menuMahasiswa;
  $logoUrl    = asset('img/logo-uinssc.png');
  if (!file_exists(public_path('img/logo-uinssc.png'))) {
      $logoUrl = asset('img/logo-default.png');
  }
@endphp

<div class="app-shell">
  {{-- Overlay (tutup drawer saat klik luar di ponsel) --}}
  <div
    class="sidebar-overlay"
    id="sidebarOverlay"
    :class="{ 'active': sidebarOpen }"
    @click="sidebarOpen = false"
    x-cloak
  ></div>

  {{-- ===== SIDEBAR — Clean Corporate Light / Dark ===== --}}
  <aside
    class="sidebar"
    id="sidebar"
    :class="{ 'sidebar-open': sidebarOpen }"
  >
    <div class="sidebar-header">
      <div class="logo-badge">
        <img src="{{ $logoUrl }}" alt="Logo FITK" onerror="this.src='{{ asset('img/logo-default.png') }}'">
      </div>
      <span class="title">E-Surat FITK</span>
    </div>

    <nav class="sidebar-nav">
      @foreach ($menuGroups as $groupLabel => $items)
        <div class="sidebar-nav-heading">{{ __($groupLabel) }}</div>
        @foreach ($items as $item)
          <a
            href="{{ $item['url'] }}"
            class="sidebar-link{{ $item['active'] ? ' active' : '' }}"
            {{ !empty($item['external']) ? 'target="_blank" rel="noopener"' : '' }}
          >
            <x-icon :name="$item['icon']" :size="17" />
            <span>{{ __($item['label']) }}</span>
          </a>
        @endforeach
      @endforeach
    </nav>
  </aside>

  {{-- ===== KONTEN UTAMA ===== --}}
  <div class="main-content">

    {{-- Navbar Enhanced --}}
    <header class="navbar">
      {{-- Kiri: Hamburger + Identitas Pengguna --}}
      <div class="flex items-center gap-3">
        <button
          class="navbar-menu-btn"
          @click="sidebarOpen = !sidebarOpen"
          aria-label="Buka menu"
        >
          <x-icon name="menu" :size="20" />
        </button>

        <div class="flex items-center" style="gap:10px;">
          {{-- Avatar --}}
          @if ($user && $user->avatar_url)
            <img src="{{ $user->avatar_url }}" alt="Avatar"
                 style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid #A7F3D0;flex-shrink:0;box-shadow:0 2px 6px rgba(6,95,70,0.18);">
          @else
            <div class="avatar-circle" style="width:38px;height:38px;font-size:14px;font-weight:800;box-shadow:0 2px 6px rgba(6,95,70,0.18);">{{ $initial }}</div>
          @endif

          {{-- Info --}}
          <div class="navbar-user-info">
            <div style="display:flex;align-items:center;gap:7px;">
              <span class="user-name">{{ $user ? $user->nama : '' }}</span>
              <span class="navbar-role-pill {{ $isAdmin ? 'navbar-role-admin' : 'navbar-role-mahasiswa' }}">
                @if ($user && $user->isSuperAdmin())
                  SUPER ADMIN
                @elseif ($isAdmin)
                  ADMIN / TU
                @else
                  MAHASISWA
                @endif
              </span>
            </div>
            <span class="user-sub">{{ $user ? $user->email : '' }}</span>
          </div>
        </div>
      </div>

      {{-- Kanan: Theme Toggle + Bahasa + Tanggal + Logout --}}
      <div class="flex items-center gap-2.5">
        {{-- Dual Mode Light / Dark Toggle Switch --}}
        <button type="button"
                @click="toggleDark()"
                class="inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all duration-150 active:scale-[0.97] shadow-xs"
                :title="darkMode ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap'">
          {{-- Sun Icon (shown in dark mode) --}}
          <svg x-show="darkMode" x-cloak class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="5"></circle>
            <line x1="12" y1="1" x2="12" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="23"></line>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
            <line x1="1" y1="12" x2="3" y2="12"></line>
            <line x1="21" y1="12" x2="23" y2="12"></line>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
          </svg>
          {{-- Moon Icon (shown in light mode) --}}
          <svg x-show="!darkMode" class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
          </svg>
        </button>

        {{-- Flag Language Switcher --}}
        <x-language-switcher />

        {{-- Date Widget --}}
        <div class="hidden sm:inline-flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 font-semibold bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 px-3 py-1.5 rounded-xl">
          <x-icon name="calendar" :size="13" />
          <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
        </div>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST" style="margin:0;" id="logoutForm">
          @csrf
          <button type="submit" 
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-red-50 dark:hover:bg-red-950/40 hover:text-red-600 dark:hover:text-red-400 hover:border-red-200 dark:hover:border-red-800 text-xs font-bold transition-all duration-150 active:scale-[0.97]" 
                  title="{{ __('Keluar') }}">
            <x-icon name="logout" :size="14" />
            <span class="navbar-logout-label hidden md:inline">{{ __('Keluar') }}</span>
          </button>
        </form>
      </div>
    </header>

    {{-- Konten halaman --}}
    <main class="page">
      @if (session('success'))
        <div class="p-4 mb-5 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
          <x-icon name="check-circle" :size="17" />
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if (session('error'))
        <div class="p-4 mb-5 rounded-2xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
          <x-icon name="x-circle" :size="17" />
          <span>{{ session('error') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="p-4 mb-5 rounded-2xl bg-red-50 dark:bg-red-950/50 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 text-xs font-semibold flex items-start gap-2.5 shadow-xs">
          <x-icon name="x-circle" :size="17" class="mt-0.5" />
          <ul style="margin:0;padding-left:16px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
{{-- Auto-logout & Prevent Back After Logout --}}
<script>
(function () {
  // Cegah akses kembali via tombol Back setelah logout
  if (window.history && window.history.pushState) {
    window.history.pushState(null, document.title, window.location.href);
    window.addEventListener('popstate', function () {
      window.history.pushState(null, document.title, window.location.href);
    });
  }

  // Tandai halaman sebagai authenticated
  sessionStorage.setItem('auth_active', '1');

  // Auto-logout setelah 30 menit idle (1.800.000ms)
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
