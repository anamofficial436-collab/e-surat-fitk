<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle ?? 'E-Surat FITK' }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lora:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('styles')
</head>
<body>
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
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

  {{-- ===== SIDEBAR — Slate Navy ===== --}}
  <aside class="sidebar" id="sidebar">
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
          <a href="{{ $item['url'] }}" class="sidebar-link{{ $item['active'] ? ' active' : '' }}" {{ !empty($item['external']) ? 'target="_blank" rel="noopener"' : '' }}>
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
        <button class="navbar-menu-btn" onclick="toggleSidebar()" aria-label="Buka menu">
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

      {{-- Kanan: Bahasa + Tanggal + Logout --}}
      <div class="flex items-center gap-3">
        <x-language-switcher />

        <div class="date-widget" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#64748B;font-weight:500;background:#F8FAFC;border:1px solid #E2E8F0;padding:6px 12px;border-radius:8px;">
          <x-icon name="calendar" :size="13" />
          <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;" id="logoutForm">
          @csrf
          <button type="submit" class="btn btn-outline btn-sm" title="{{ __('Keluar') }}"
                  style="gap:6px;border-color:#E2E8F0;color:#475569;font-size:12.5px;">
            <x-icon name="logout" :size="14" />
            <span class="navbar-logout-label">{{ __('Keluar') }}</span>
          </button>
        </form>
      </div>
    </header>

    {{-- Konten halaman --}}
    <main class="page">
      @if (session('success'))
        <div class="banner banner-success">
          <x-icon name="check-circle" :size="17" />
          {{ session('success') }}
        </div>
      @endif

      @if (session('error'))
        <div class="banner banner-error">
          <x-icon name="x-circle" :size="17" />
          {{ session('error') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="banner banner-error">
          <x-icon name="x-circle" :size="17" />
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
      // Kirim POST logout lalu redirect ke landing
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
