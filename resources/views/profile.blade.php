@extends('layouts.app', ['pageTitle' => 'Profil Saya'])

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

  {{-- Header Halaman --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-2">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="user" :size="18" />
        </div>
        Edit Profil &amp; Foto Avatar
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Kelola informasi kontak dan foto avatar profil akun Anda.
      </p>
    </div>
    @if ($mahasiswa)
      <a href="{{ route('mahasiswa.profil') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 transition active:scale-[0.97] shadow-sm">
        <x-icon name="arrow-left" :size="13" /> Kembali ke Profil
      </a>
    @endif
  </div>

  @if (session('success'))
    <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/80 p-4 text-xs font-medium text-emerald-800 dark:text-emerald-300 flex items-center gap-2.5 shadow-sm">
      <x-icon name="check-circle" :size="16" class="text-emerald-600 dark:text-emerald-400 shrink-0" />
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if ($errors->any())
    <div class="rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800/80 p-4 text-xs font-medium text-rose-800 dark:text-rose-300 space-y-1 shadow-sm">
      <div class="font-bold flex items-center gap-1.5 mb-1 text-rose-900 dark:text-rose-200">
        <x-icon name="alert" :size="14" /> Mohon periksa kembali isian formulir:
      </div>
      <ul class="list-disc pl-5 space-y-0.5">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm overflow-hidden relative">
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
      @csrf
      @method('PUT')

      <!-- AVATAR UPLOAD SECTION -->
      <div class="flex items-center gap-5 pb-5 border-b border-slate-100 dark:border-slate-800 flex-wrap sm:flex-nowrap">
        <div class="relative shrink-0">
          @if ($user->avatar_url)
            <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="Avatar"
                 class="w-20 h-20 rounded-2xl object-cover border-2 border-emerald-500/40 shadow-md">
          @else
            <div id="avatarFallback"
                 class="w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-700 to-teal-900 text-white text-2xl font-bold flex items-center justify-center shadow-md">
              {{ strtoupper(substr($user->nama ?? $user->email, 0, 2)) }}
            </div>
            <img id="avatarPreview" src="" alt="Avatar"
                 class="w-20 h-20 rounded-2xl object-cover border-2 border-emerald-500/40 shadow-md" style="display:none;">
          @endif
        </div>

        <div class="flex-1 min-w-[200px] space-y-1">
          <label class="block font-bold text-xs text-slate-800 dark:text-slate-200">
            Foto Avatar Profil
          </label>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-2">
            Unggah foto resmi terbaru. Format: JPG, JPEG, PNG (Maksimal 2MB).
          </p>
          <input type="file" name="avatar" id="avatarInput" accept="image/jpeg,image/png,image/jpg"
                 class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-950/60 dark:file:text-emerald-300 cursor-pointer"
                 onchange="previewImage(this)">
        </div>
      </div>

      <!-- FORM FIELDS -->
      <div class="space-y-4 text-xs">
        <div class="space-y-1">
          <div class="flex items-center justify-between">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">
              Nama Lengkap
            </label>
            <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded border border-emerald-200/60 dark:border-emerald-900/60">
              <x-icon name="lock" :size="11" /> Sinkron Portal Akademik
            </span>
          </div>
          <input type="text" value="{{ $mahasiswa ? $mahasiswa->nama : $user->nama }}"
                 class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 px-3.5 py-2.5 text-slate-500 dark:text-slate-400 cursor-not-allowed font-medium" readonly>
          <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
            Nama resmi terdaftar di pangkalan data portal kampus (read-only).
          </p>
        </div>

        @if ($mahasiswa)
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="space-y-1">
              <label class="block font-semibold text-slate-700 dark:text-slate-300">
                NIM
              </label>
              <input type="text" value="{{ $mahasiswa->nim }}" class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 px-3.5 py-2.5 text-slate-500 dark:text-slate-400 cursor-not-allowed font-mono" readonly>
            </div>
            <div class="space-y-1">
              <label class="block font-semibold text-slate-700 dark:text-slate-300">
                Program Studi
              </label>
              <input type="text" value="{{ $mahasiswa->program_studi }}" class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 px-3.5 py-2.5 text-slate-500 dark:text-slate-400 cursor-not-allowed font-medium" readonly>
            </div>
            <div class="space-y-1">
              <label class="block font-semibold text-slate-700 dark:text-slate-300">
                Semester / Angkatan
              </label>
              <input type="text" value="Semester {{ $mahasiswa->semester ?? '1' }} (Angkatan {{ $mahasiswa->tahun_masuk ?? '-' }})" class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 px-3.5 py-2.5 text-slate-500 dark:text-slate-400 cursor-not-allowed font-medium" readonly>
            </div>
            <div class="space-y-1">
              <label class="block font-semibold text-slate-700 dark:text-slate-300">
                Dosen Pembimbing Akademik (PA)
              </label>
              <input type="text" value="{{ $mahasiswa->nama_dosen_pa ? $mahasiswa->nama_dosen_pa . ($mahasiswa->nip_dosen_pa ? ' (NIP. ' . $mahasiswa->nip_dosen_pa . ')' : '') : '-' }}" class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 px-3.5 py-2.5 text-slate-500 dark:text-slate-400 cursor-not-allowed font-medium" readonly>
            </div>
          </div>
        @endif

        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">
            Email Akun
          </label>
          <input type="email" value="{{ $user->email }}" class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800/60 px-3.5 py-2.5 text-slate-500 dark:text-slate-400 cursor-not-allowed font-mono" readonly>
        </div>

        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">
            Nomor WhatsApp / HP
          </label>
          <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $mahasiswa ? $mahasiswa->no_whatsapp : '') }}"
                 placeholder="Contoh: 08123456789" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
          <span class="block text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
            Digunakan untuk konfirmasi dan notifikasi status pengajuan surat.
          </span>
        </div>

        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">
            Alamat Domisili
          </label>
          <textarea name="alamat" rows="3"
                    placeholder="Alamat tempat tinggal saat ini..."
                    class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition resize-y">{{ old('alamat', $mahasiswa ? $mahasiswa->alamat : '') }}</textarea>
        </div>
      </div>

      <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex justify-end">
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
          <x-icon name="check" :size="15" /> Simpan Foto &amp; Kontak
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function previewImage(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('avatarPreview');
        const fallback = document.getElementById('avatarFallback');
        if (preview) {
          preview.src = e.target.result;
          preview.style.display = 'block';
        }
        if (fallback) {
          fallback.style.display = 'none';
        }
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
@endsection
