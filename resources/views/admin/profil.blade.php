@extends('layouts.app', ['pageTitle' => 'Profil Admin'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">

  {{-- Header Halaman --}}
  <div class="pb-2">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
      <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
        <x-icon name="user" :size="18" />
      </div>
      Profil Saya (Admin / Tata Usaha)
    </h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Kelola data diri, jabatan, serta keamanan kata sandi akun Anda.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
    
    {{-- Card Identitas & Status --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm overflow-hidden relative md:col-span-1">
      <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-600"></div>

      <div class="flex items-center gap-4 mb-5">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 dark:from-emerald-900 dark:to-slate-950 text-white flex items-center justify-center text-xl font-bold shadow-md shrink-0">
          {{ strtoupper(substr($admin->nama ?: 'A', 0, 1)) }}
        </div>
        <div class="min-w-0">
          <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 truncate">{{ $admin->nama }}</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400 truncate mb-1.5">{{ $admin->jabatan ?: 'Staf Tata Usaha' }}</p>
          <div>
            @if ($admin->is_super_admin)
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800">
                <x-icon name="crown" :size="11" /> SUPER ADMIN
              </span>
            @else
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200 dark:bg-sky-950/50 dark:text-sky-300 dark:border-sky-800">
                ADMIN / STAF TU
              </span>
            @endif
          </div>
        </div>
      </div>

      <div class="bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200/80 dark:border-slate-700/60 p-3.5 space-y-2.5 mb-5 text-xs">
        <div class="flex justify-between items-center py-1 border-b border-slate-200/50 dark:border-slate-700/40">
          <span class="text-slate-500 dark:text-slate-400">Email Login</span>
          <span class="font-semibold text-slate-900 dark:text-slate-100 font-mono text-[11px]">{{ $user->email }}</span>
        </div>
        <div class="flex justify-between items-center py-1 border-b border-slate-200/50 dark:border-slate-700/40">
          <span class="text-slate-500 dark:text-slate-400">Peran Sistem</span>
          <span class="font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider text-[11px]">{{ $user->role }}</span>
        </div>
        <div class="flex justify-between items-center py-1">
          <span class="text-slate-500 dark:text-slate-400">Bergabung</span>
          <span class="font-medium text-slate-800 dark:text-slate-200">{{ $admin->created_at ? $admin->created_at->translatedFormat('d F Y') : '-' }}</span>
        </div>
      </div>

      <div class="grid grid-cols-3 gap-2 text-center">
        <div class="bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-900/60 rounded-xl p-2.5">
          <div class="text-base font-extrabold text-emerald-700 dark:text-emerald-400">{{ $stats['total_pengajuan'] ?? 0 }}</div>
          <div class="text-[10px] text-emerald-800 dark:text-emerald-500 font-semibold uppercase mt-0.5">Pengajuan</div>
        </div>
        <div class="bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900/60 rounded-xl p-2.5">
          <div class="text-base font-extrabold text-amber-700 dark:text-amber-400">{{ $stats['perlu_revisi'] ?? 0 }}</div>
          <div class="text-[10px] text-amber-800 dark:text-amber-500 font-semibold uppercase mt-0.5">Revisi</div>
        </div>
        <div class="bg-sky-50 dark:bg-sky-950/40 border border-sky-200 dark:border-sky-900/60 rounded-xl p-2.5">
          <div class="text-base font-extrabold text-sky-700 dark:text-sky-400">{{ $stats['surat_terbit'] ?? 0 }}</div>
          <div class="text-[10px] text-sky-800 dark:text-sky-500 font-semibold uppercase mt-0.5">Terbit</div>
        </div>
      </div>
    </div>

    {{-- Forms Column --}}
    <div class="md:col-span-2 space-y-6">

      {{-- Form Edit Data Profil --}}
      <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="flex items-center gap-2 pb-4 border-b border-slate-100 dark:border-slate-800 mb-5">
          <x-icon name="user" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Edit Informasi Akun</h2>
        </div>

        <form method="POST" action="{{ route('admin.profil.update') }}" class="space-y-4">
          @csrf
          @method('PUT')
          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Nama Lengkap & Gelar <span class="text-rose-500">*</span>
            </label>
            <input type="text" name="nama" value="{{ old('nama', $admin->nama) }}" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
          </div>

          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Jabatan di Lembaga
            </label>
            <input type="text" name="jabatan" value="{{ old('jabatan', $admin->jabatan) }}" placeholder="mis. Staf Tata Usaha Akademik FITK" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
          </div>

          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Email Pengguna
            </label>
            <input type="email" value="{{ $user->email }}" disabled class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 px-3.5 py-2.5 text-slate-500 dark:text-slate-400 cursor-not-allowed">
            <span class="block text-[11px] text-slate-400 dark:text-slate-500 mt-1">Alamat email login dikelola oleh Super Admin pada menu Kelola Akun.</span>
          </div>

          <div class="pt-2">
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
              <x-icon name="check" :size="14" /> Simpan Perubahan Profil
            </button>
          </div>
        </form>
      </div>

      {{-- Form Ganti Kata Sandi --}}
      <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="flex items-center gap-2 pb-4 border-b border-slate-100 dark:border-slate-800 mb-5">
          <x-icon name="lock" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Perbarui Kata Sandi</h2>
        </div>

        <form method="POST" action="{{ route('admin.profil.password') }}" class="space-y-4">
          @csrf
          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Kata Sandi Saat Ini <span class="text-rose-500">*</span>
            </label>
            <input type="password" name="current_password" required placeholder="Masukkan kata sandi lama Anda" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1">
              <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                Kata Sandi Baru <span class="text-rose-500">*</span>
              </label>
              <input type="password" name="password" minlength="6" required placeholder="Minimal 6 karakter" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
            </div>
            <div class="space-y-1">
              <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
              </label>
              <input type="password" name="password_confirmation" minlength="6" required placeholder="Ulangi kata sandi baru" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
            </div>
          </div>

          <div class="pt-2">
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/60 shadow-sm transition duration-150 transform active:scale-[0.97]">
              <x-icon name="key" :size="14" /> Update Kata Sandi
            </button>
          </div>
        </form>
      </div>

    </div>

  </div>
</div>
@endsection
