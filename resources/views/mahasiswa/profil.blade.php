@extends('layouts.app', ['pageTitle' => 'Profil Saya'])

@section('content')
<div class="max-w-xl mx-auto space-y-6">

  {{-- Header Halaman --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-2">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="user" :size="18" />
        </div>
        Profil Saya
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Informasi data diri mahasiswa yang terdaftar di pangkalan data akademik.</p>
    </div>
    <div class="flex items-center gap-2.5 flex-wrap">
      <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700">
        Read-Only
      </span>
      <a href="{{ route('profile.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
        <x-icon name="pencil" :size="14" /> Edit Profil & Avatar
      </a>
    </div>
  </div>

  {{-- Card Data Mahasiswa --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm overflow-hidden relative">
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>

    <div class="flex items-center justify-between pb-5 border-b border-slate-100 dark:border-slate-800/80 mb-5">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-emerald-500/30 dark:border-emerald-500/50 flex items-center justify-center bg-slate-100 dark:bg-slate-800">
          @if ($mahasiswa->avatar_url)
            <img src="{{ $mahasiswa->avatar_url }}" alt="Avatar" class="w-full h-full object-cover">
          @else
            <span class="text-base font-bold text-emerald-700 dark:text-emerald-400">{{ strtoupper(substr($mahasiswa->nama ?: 'M', 0, 1)) }}</span>
          @endif
        </div>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">{{ $mahasiswa->nama }}</h2>
          <span class="inline-flex items-center gap-1 font-mono text-xs text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded border border-emerald-200 dark:border-emerald-900">
            {{ $mahasiswa->nim }}
          </span>
        </div>
      </div>
    </div>

    <dl class="grid grid-cols-1 sm:grid-cols-[160px_1fr] gap-x-4 gap-y-3.5 text-sm">
      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">Nama Lengkap</dt>
      <dd class="font-semibold text-slate-900 dark:text-slate-100 m-0">{{ $mahasiswa->nama }}</dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">NIM</dt>
      <dd class="m-0"><code class="text-xs bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 px-2 py-0.5 rounded font-mono border border-slate-200 dark:border-slate-700">{{ $mahasiswa->nim }}</code></dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">Program Studi</dt>
      <dd class="m-0 text-slate-800 dark:text-slate-200 font-medium">{{ $mahasiswa->program_studi }}</dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">Semester</dt>
      <dd class="m-0 text-slate-800 dark:text-slate-200 font-medium">Semester {{ $mahasiswa->semester ?? '1' }} (Angkatan {{ $mahasiswa->tahun_masuk ?? '-' }})</dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">Fakultas</dt>
      <dd class="m-0 text-slate-800 dark:text-slate-200">{{ $mahasiswa->fakultas }}</dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">Email Akun</dt>
      <dd class="m-0 text-slate-800 dark:text-slate-200 font-mono text-xs">{{ auth()->user()->email }}</dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">No. HP / WhatsApp</dt>
      <dd class="m-0 text-slate-800 dark:text-slate-200">{{ $mahasiswa->no_whatsapp ?: '-' }}</dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">Alamat Domisili</dt>
      <dd class="m-0 text-slate-800 dark:text-slate-200">{{ $mahasiswa->alamat ?: '-' }}</dd>

      <dt class="text-slate-500 dark:text-slate-400 font-medium text-xs sm:text-sm">Dosen Pembimbing (PA)</dt>
      <dd class="m-0 text-slate-800 dark:text-slate-200">
        @if($mahasiswa->nama_dosen_pa)
          <span class="font-semibold block text-slate-900 dark:text-slate-100">{{ $mahasiswa->nama_dosen_pa }}</span>
          @if($mahasiswa->nip_dosen_pa)
            <span class="text-xs text-slate-500 dark:text-slate-400 font-mono">NIP. {{ $mahasiswa->nip_dosen_pa }}</span>
          @endif
        @else
          <span class="text-slate-400 dark:text-slate-500 italic text-xs">Belum tercatat — hubungi TU atau perbarui via portal akademik</span>
        @endif
      </dd>
    </dl>
  </div>

  {{-- Info Integrasi Akademik --}}
  <div class="rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 p-4 text-xs text-slate-600 dark:text-slate-400 flex items-start gap-3 shadow-sm">
    <div class="w-6 h-6 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0 mt-0.5">
      <x-icon name="check-circle" :size="14" />
    </div>
    <div class="space-y-1">
      <span class="font-bold text-slate-800 dark:text-slate-200 block">Data Terintegrasi Pangkalan Akademik</span>
      <p class="leading-relaxed">Biodata mahasiswa disinkronisasi langsung dari sistem informasi pangkalan data akademik kampus FITK UIN. Apabila terdapat ketidaksesuaian data diri, silakan hubungi bagian Tata Usaha / Bagian Akademik Fakultas.</p>
    </div>
  </div>

  {{-- Card Sesi & Logout (Sangat Memudahkan di Perangkat Mobile/HP) --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-3.5">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center border border-rose-200/80 dark:border-rose-900/60 shrink-0">
        <x-icon name="logout" :size="18" />
      </div>
      <div>
        <h3 class="text-sm font-bold text-slate-900 dark:text-slate-100">Sesi & Keluar Akun</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Selesaikan sesi jika Anda menggunakan perangkat bersama atau ponsel.</p>
      </div>
    </div>

    <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
      <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun E-Surat FITK?');">
        @csrf
        <button type="submit"
                class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-xs sm:text-sm font-bold text-rose-600 dark:text-rose-400 bg-rose-50/80 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 hover:bg-rose-100 dark:hover:bg-rose-900/50 hover:border-rose-300 transition-all active:scale-[0.98] cursor-pointer shadow-xs">
          <x-icon name="logout" :size="16" />
          <span>Keluar dari Akun (Logout)</span>
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
