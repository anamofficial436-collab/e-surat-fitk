<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verifikasi Surat Resmi — FITK UIN Siber Cirebon</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
  
  {{-- Anti-Flicker Dark Mode Script --}}
  <script>
    (function() {
      const theme = localStorage.getItem('theme');
      if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
      } else {
        document.documentElement.classList.remove('dark');
      }
    })();
  </script>

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            mono: ['"JetBrains Mono"', 'monospace'],
          },
          colors: {
            emerald: {
              50: '#ecfdf5',
              100: '#d1fae5',
              200: '#a7f3d0',
              300: '#6ee7b7',
              400: '#34d399',
              500: '#10b981',
              600: '#059669',
              700: '#065f46',
              800: '#064e3b',
              900: '#022c22',
              950: '#011c16',
            }
          }
        }
      }
    }
  </script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 antialiased min-h-screen flex flex-col justify-between p-4 sm:p-6 transition-colors duration-200"
      x-data="{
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

  {{-- Top Action Bar --}}
  <div class="w-full max-w-md mx-auto flex justify-between items-center py-2">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 transition">
      <x-icon name="arrow-left" :size="13" />
      <span>E-Surat FITK</span>
    </a>

    {{-- Dark Mode Toggle --}}
    <button @click="toggleDark()"
            type="button"
            class="p-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-300 hover:border-emerald-500 transition active:scale-95 shadow-sm"
            title="Ganti Tema">
      <template x-if="!darkMode">
        <svg class="w-4 h-4 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>
      </template>
      <template x-if="darkMode">
        <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
      </template>
    </button>
  </div>

  {{-- Verification Card Container --}}
  <div class="w-full max-w-md mx-auto my-auto py-6">

    {{-- Header Lembaga --}}
    <div class="text-center mb-6">
      <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-2 shadow-md mx-auto mb-3 flex items-center justify-center overflow-hidden">
        <img src="{{ $logoUrl }}" alt="Logo" class="w-full h-full object-contain" onerror="this.style.display='none'; document.getElementById('shieldIcon').style.display='block';">
        <span id="shieldIcon" style="display:none;" class="text-emerald-700 dark:text-emerald-400">
          <x-icon name="shield" :size="26" />
        </span>
      </div>
      <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">
        Fakultas Ilmu Tarbiyah dan Keguruan
      </h2>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">UIN Siber Syekh Nurjati Cirebon</p>
    </div>

    {{-- Main Status Card --}}
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-7 shadow-xl shadow-slate-900/5 relative overflow-hidden">
      
      @if ($surat)
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-500 via-teal-400 to-emerald-600"></div>

        <div class="text-center pb-5 mb-5 border-b border-slate-100 dark:border-slate-800">
          <div class="w-16 h-16 rounded-full bg-emerald-50 dark:bg-emerald-950/60 border-2 border-emerald-500/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mx-auto mb-3 shadow-lg shadow-emerald-600/10">
            <x-icon name="check-circle" :size="36" />
          </div>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wide bg-emerald-100 dark:bg-emerald-950/80 text-emerald-800 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800 mb-2">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            Surat Terverifikasi Sah
          </span>
          <h1 class="text-base font-bold text-slate-900 dark:text-slate-100 mt-1">Dokumen Resmi Terdaftar</h1>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Tercatat secara valid di pangkalan data server E-Surat FITK</p>
        </div>

        <dl class="space-y-3 text-xs">
          <div class="flex justify-between items-start gap-3 py-1.5 border-b border-slate-100 dark:border-slate-800/80">
            <dt class="text-slate-500 dark:text-slate-400 font-medium">Nomor Surat</dt>
            <dd class="font-mono font-bold text-slate-900 dark:text-slate-100 text-right">{{ $surat->nomor_surat }}</dd>
          </div>

          <div class="flex justify-between items-start gap-3 py-1.5 border-b border-slate-100 dark:border-slate-800/80">
            <dt class="text-slate-500 dark:text-slate-400 font-medium">Nama Mahasiswa</dt>
            <dd class="font-bold text-slate-900 dark:text-slate-100 text-right">{{ $surat->pengajuan->mahasiswa->nama ?? '-' }}</dd>
          </div>

          <div class="flex justify-between items-start gap-3 py-1.5 border-b border-slate-100 dark:border-slate-800/80">
            <dt class="text-slate-500 dark:text-slate-400 font-medium">NIM</dt>
            <dd class="font-mono text-slate-700 dark:text-slate-300 text-right">{{ $surat->pengajuan->mahasiswa->nim ?? '-' }}</dd>
          </div>

          <div class="flex justify-between items-start gap-3 py-1.5 border-b border-slate-100 dark:border-slate-800/80">
            <dt class="text-slate-500 dark:text-slate-400 font-medium">Jenis Surat</dt>
            <dd class="font-semibold text-emerald-700 dark:text-emerald-400 text-right">{{ $surat->pengajuan->jenisSurat->nama ?? '-' }}</dd>
          </div>

          <div class="flex justify-between items-start gap-3 py-1.5 border-b border-slate-100 dark:border-slate-800/80">
            <dt class="text-slate-500 dark:text-slate-400 font-medium">Tanggal Terbit</dt>
            <dd class="text-slate-700 dark:text-slate-300 text-right">{{ $surat->tanggal_surat ? $surat->tanggal_surat->translatedFormat('j F Y') : '-' }}</dd>
          </div>

          @if (!empty($pejabatInfo))
            <div class="flex justify-between items-start gap-3 py-2 border-b border-slate-100 dark:border-slate-800/80">
              <dt class="text-slate-500 dark:text-slate-400 font-medium">Ditandatangani Digital Oleh</dt>
              <dd class="text-right">
                <div class="font-bold text-slate-900 dark:text-slate-100">{{ $pejabatInfo['jabatan'] }}</div>
                <div class="font-semibold text-emerald-700 dark:text-emerald-400 mt-0.5">{{ $pejabatInfo['nama'] }}</div>
                @if (!empty($pejabatInfo['nip']))
                  <div class="font-mono text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">NIP. {{ $pejabatInfo['nip'] }}</div>
                @endif
              </dd>
            </div>
          @endif

          <div class="flex justify-between items-center gap-3 pt-1">
            <dt class="text-slate-500 dark:text-slate-400 font-medium">Status Keabsahan</dt>
            <dd>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Selesai & Sah
              </span>
            </dd>
          </div>
        </dl>

        <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-center gap-2 text-[11px] text-slate-400 dark:text-slate-500">
          <x-icon name="shield" :size="13" class="text-emerald-600 dark:text-emerald-400" />
          <span>Verifikasi Kriptografi QR Code Terproteksi</span>
        </div>

      @else
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-rose-500"></div>

        <div class="text-center py-2">
          <div class="w-16 h-16 rounded-full bg-rose-50 dark:bg-rose-950/60 border-2 border-rose-500/40 text-rose-600 dark:text-rose-400 flex items-center justify-center mx-auto mb-3 shadow-lg shadow-rose-600/10">
            <x-icon name="x-circle" :size="36" />
          </div>

          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wide bg-rose-100 dark:bg-rose-950/80 text-rose-800 dark:text-rose-300 border border-rose-300 dark:border-rose-800 mb-2">
            Status: Tidak Valid / Tidak Resmi
          </span>

          <h1 class="text-base font-bold text-slate-900 dark:text-slate-100 mt-2">Kode Surat Tidak Ditemukan</h1>
          
          <div class="bg-rose-50/60 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/60 rounded-2xl p-4 mt-4 text-left">
            <p class="text-xs text-rose-900 dark:text-rose-300 leading-relaxed">
              Surat dengan kode ini <strong>tidak terdaftar</strong> pada pangkalan data server resmi E-Surat FITK, atau dokumen telah mengalami manipulasi data tanpa otorisasi Dekanat.
            </p>
          </div>

          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-4 leading-relaxed">
            QR Code resmi Dekanat FITK terhubung langsung ke database server sistem untuk mendeteksi integritas dan keaslian dokumen.
          </p>
        </div>
      @endif

    </div>

  </div>

  {{-- Footer --}}
  <div class="text-center text-[11px] text-slate-400 dark:text-slate-600 pb-2">
    &copy; {{ date('Y') }} FITK UIN Siber Syekh Nurjati Cirebon. All rights reserved.
  </div>

</body>
</html>
