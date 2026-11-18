@extends('layouts.app', ['pageTitle' => 'Kelola Akun'])

@section('content')
<style>
  /* Shimmer Animation */
  @keyframes shimmer {
    0% { background-position: -200% 0; }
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
</style>

<div class="space-y-6 animate-fade-in w-full max-w-full">

  {{-- Top Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="users" :size="18" />
        </div>
        Kelola Akun Admin / Tata Usaha
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Hanya Super Admin yang berwenang menambah akun staf baru, mereset kata sandi, atau mengubah hak akses Super Admin.
      </p>
    </div>
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs font-bold text-emerald-800 dark:text-emerald-300 shadow-sm self-start sm:self-auto">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      Total: {{ $adminList->count() }} Pengguna
    </div>
  </div>

  {{-- Card Form Tambah Admin Baru --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm overflow-hidden relative">
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>

    <div class="flex items-center gap-2 pb-4 border-b border-slate-100 dark:border-slate-800 mb-5">
      <div class="w-7 h-7 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
        <x-icon name="plus" :size="15" />
      </div>
      <div>
        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Tambah Akun Admin Baru</h2>
        <p class="text-[11px] text-slate-400 dark:text-slate-500">Buat akun untuk staf atau verifikator tata usaha fakultas.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.akun.store') }}" class="space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
            Nama Lengkap <span class="text-rose-500">*</span>
          </label>
          <input type="text" name="nama" value="{{ old('nama') }}" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        <div class="space-y-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
            Jabatan di Lembaga
          </label>
          <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="mis. Staf Tata Usaha Akademik" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        <div class="space-y-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
            Alamat Email Login <span class="text-rose-500">*</span>
          </label>
          <input type="email" name="email" value="{{ old('email') }}" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        <div class="space-y-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
            Kata Sandi Awal <span class="text-rose-500">*</span>
          </label>
          <input type="password" name="password" minlength="6" required placeholder="Minimal 6 karakter" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>
      </div>

      <div class="pt-2">
        <label class="inline-flex items-center gap-2.5 text-xs text-slate-700 dark:text-slate-300 font-medium cursor-pointer">
          <input type="checkbox" name="is_super_admin" value="1" class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 dark:border-slate-700 dark:bg-slate-800">
          <span>Jadikan sebagai <strong>Super Admin</strong> (memiliki hak penuh mengelola akun staf lain)</span>
        </label>
      </div>

      <div class="pt-2">
        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
          <x-icon name="plus" :size="14" /> Tambah Admin Baru
        </button>
      </div>
    </form>
  </div>

  {{-- Card Table Daftar Admin/TU with Shimmer Loader --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 400)" 
       class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden w-full">
    
    {{-- Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4">
      <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded animate-shimmer w-1/4"></div>
      <div class="space-y-3 pt-2">
        @for ($i = 0; $i < 4; $i++)
          <div class="flex items-center justify-between gap-4 py-2 border-b border-slate-100 dark:border-slate-800">
            <div class="space-y-2 flex-1">
              <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded animate-shimmer w-1/3"></div>
              <div class="h-3 bg-slate-100 dark:bg-slate-800/60 rounded animate-shimmer w-1/4"></div>
            </div>
            <div class="h-8 w-24 bg-slate-200 dark:bg-slate-800 rounded-lg animate-shimmer"></div>
          </div>
        @endfor
      </div>
    </div>

    {{-- Content --}}
    <div x-show="!loading" x-cloak>
      <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <span class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
          <x-icon name="shield" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          Daftar Staf Admin &amp; Tata Usaha
        </span>
      </div>

      <div class="w-full overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse min-w-[620px] md:min-w-0">
          <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200 dark:border-slate-800">
            <tr>
              <th class="py-3.5 px-4">Nama Lengkap</th>
              <th class="py-3.5 px-4">Email Login</th>
              <th class="py-3.5 px-4">Jabatan</th>
              <th class="py-3.5 px-4">Status Peran</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach ($adminList as $a)
              <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-slate-100">
                  <div class="flex items-center gap-2.5">
                    <div class="w-7 h-7 rounded-full bg-slate-900 dark:bg-emerald-900 text-white flex items-center justify-center font-bold text-[11px] shrink-0">
                      {{ strtoupper(substr($a->nama ?: 'A', 0, 1)) }}
                    </div>
                    <span>{{ $a->nama }}</span>
                  </div>
                </td>
                <td class="py-3.5 px-4 font-mono text-slate-500 dark:text-slate-400">
                  {{ $a->user->email ?? '-' }}
                </td>
                <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                  {{ $a->jabatan ?: '-' }}
                </td>
                <td class="py-3.5 px-4">
                  @if ($a->is_super_admin)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800">
                      <x-icon name="crown" :size="11" /> Super Admin
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700">
                      Admin TU
                    </span>
                  @endif
                </td>
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-1.5 justify-end flex-wrap">
                    <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 shadow-xs transition active:scale-[0.97]" onclick="openModal('modalReset{{ $a->id }}')">
                      <x-icon name="key" :size="12" /> Reset Sandi
                    </button>

                    @if (!($a->is_super_admin && $jumlahSuperAdmin <= 1))
                      <form method="POST" action="{{ route('admin.akun.toggle-super', $a->id) }}" onsubmit="return confirm('Yakin ubah status Super Admin untuk {{ addslashes($a->nama) }}?')" class="inline m-0">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition active:scale-[0.97]">
                          {{ $a->is_super_admin ? 'Cabut Super' : 'Set Super' }}
                        </button>
                      </form>
                    @endif

                    @if ($a->user_id !== auth()->id() && !($a->is_super_admin && $jumlahSuperAdmin <= 1))
                      <form method="POST" action="{{ route('admin.akun.destroy', $a->id) }}" onsubmit="return confirm('Hapus akun admin {{ addslashes($a->nama) }}?')" class="inline m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 transition active:scale-[0.97]">
                          <x-icon name="x" :size="12" /> Hapus
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Modal Reset Password --}}
  @foreach ($adminList as $a)
    <div class="modal-overlay" id="modalReset{{ $a->id }}">
      <div class="modal-box">
        <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
          <x-icon name="key" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Reset Sandi — {{ $a->nama }}</h2>
        </div>
        <form method="POST" action="{{ route('admin.akun.reset-password', $a->id) }}" class="space-y-4">
          @csrf
          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Kata Sandi Baru <span class="text-rose-500">*</span>
            </label>
            <input type="password" name="password_baru" minlength="6" required placeholder="Minimal 6 karakter" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
          </div>
          <div class="flex items-center justify-end gap-2.5 pt-2">
            <button type="button" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]" onclick="closeModal('modalReset{{ $a->id }}')">
              Batal
            </button>
            <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]">
              Simpan Sandi Baru
            </button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

</div>
@endsection
