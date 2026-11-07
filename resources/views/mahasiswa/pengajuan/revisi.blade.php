@extends('layouts.app', ['pageTitle' => 'Perbaiki Pengajuan'])

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

  {{-- Header Halaman --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-4 border-b border-slate-200 dark:border-slate-800">
    <div>
      <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800/60 mb-2">
        <x-icon name="alert" :size="13" /> Revisi Diperlukan
      </div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2">
        Perbaiki Pengajuan
      </h1>
      <p class="text-xs font-mono text-slate-500 dark:text-slate-400 mt-1">
        Nomor Berkas: <span class="font-bold text-slate-700 dark:text-slate-300">{{ $pengajuan->nomor_pengajuan }}</span>
      </p>
    </div>
    <a href="{{ route('mahasiswa.pengajuan.show', $pengajuan->id) }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 transition active:scale-[0.97] shadow-sm">
      <x-icon name="arrow-left" :size="13" /> Kembali ke Detail
    </a>
  </div>

  {{-- Catatan dari Admin --}}
  <div class="relative overflow-hidden rounded-2xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-900/60 p-5 shadow-sm">
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-amber-500 dark:bg-amber-400"></div>
    <div class="flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-300 flex items-center justify-center shrink-0">
        <x-icon name="alert" :size="20" />
      </div>
      <div class="flex-1 min-w-0">
        <h3 class="text-sm font-bold text-amber-900 dark:text-amber-200">Catatan Perbaikan dari Tim Verifikator</h3>
        <p class="mt-1 text-sm text-amber-800/90 dark:text-amber-300/90 leading-relaxed whitespace-pre-line">
          {{ $revisiAktif->catatan ?? 'Silakan periksa kembali berkas yang ditandai tidak valid dan unggah dokumen pengganti yang sesuai.' }}
        </p>
      </div>
    </div>
  </div>

  {{-- Banner Error Global --}}
  <div class="banner banner-error rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-900/60 p-4 text-sm text-rose-700 dark:text-rose-300 font-medium" id="formError" style="display:none;"></div>

  {{-- Form Kirim Ulang --}}
  <form method="POST" action="{{ route('mahasiswa.pengajuan.resubmit', $pengajuan->id) }}" enctype="multipart/form-data" id="revisiForm" novalidate class="space-y-6">
    @csrf

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm space-y-4">
      @if ($persyaratan->isNotEmpty())
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">Ganti Berkas yang Perlu Diperbaiki</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
            Cukup unggah ulang berkas yang bermasalah. Berkas yang sudah berstatus <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Valid</span> tidak perlu diunggah lagi.
          </p>
        </div>

        <div class="space-y-3 pt-2">
          @foreach ($persyaratan as $p)
            @php
              $ada = $berkasPerLabel[$p->nama] ?? [];
              $status = $ada ? $ada[0]->status : null;
            @endphp

            <div class="slot-card rounded-xl border p-4 transition duration-200 {{ $status === 'TIDAK_VALID' ? 'border-rose-300 bg-rose-50/40 dark:border-rose-900/60 dark:bg-rose-950/20' : ($status === 'VALID' ? 'border-emerald-200 bg-emerald-50/30 dark:border-emerald-900/40 dark:bg-emerald-950/20' : 'border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40') }}" data-nama="{{ $p->nama }}">
              <div class="flex items-center justify-between gap-3 flex-wrap mb-2">
                <span class="font-semibold text-sm text-slate-900 dark:text-slate-100 flex items-center gap-2">
                  <x-icon name="file-text" :size="15" class="text-slate-400 dark:text-slate-500" />
                  {{ $p->nama }}
                </span>
                @if ($status === 'TIDAK_VALID')
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200 dark:bg-rose-950/50 dark:text-rose-300 dark:border-rose-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                    Tidak Valid — Perlu Diganti
                  </span>
                @elseif ($status === 'VALID')
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Valid
                  </span>
                @elseif ($status === 'MENUNGGU')
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-200 dark:bg-amber-950/50 dark:text-amber-300 dark:border-amber-800">
                    Menunggu Dicek
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700">
                    Belum Diunggah
                  </span>
                @endif
              </div>

              @if ($ada)
                <div class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400 mb-2.5 font-mono">
                  <span>Berkas tersimpan:</span>
                  <span class="font-medium text-slate-700 dark:text-slate-300 truncate max-w-xs">{{ $ada[0]->nama_file }}</span>
                </div>
              @endif

              <div class="mt-2">
                <input type="file" name="berkas[{{ $p->id }}]" accept=".pdf,.jpg,.jpeg,.png" class="berkas-input block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-950/60 dark:file:text-emerald-300 dark:hover:file:bg-emerald-900/60 cursor-pointer">
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">Unggah Berkas Perbaikan</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Pilih satu atau beberapa berkas dokumen pendukung yang telah direvisi.</p>
        </div>
        <div class="pt-2">
          <input type="file" name="berkas[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="berkas-input block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-950/60 dark:file:text-emerald-300 dark:hover:file:bg-emerald-900/60 cursor-pointer">
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-2">Format: PDF, JPG, atau PNG · Maksimal 5MB per berkas.</p>
        </div>
      @endif
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex items-center justify-end gap-3 pt-2">
      <a href="{{ route('mahasiswa.pengajuan.show', $pengajuan->id) }}" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 transition active:scale-[0.97]">
        Batal
      </a>
      <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 dark:bg-emerald-600 dark:hover:bg-emerald-500 shadow-md shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
        <x-icon name="send" :size="16" /> Kirim Ulang Pengajuan
      </button>
    </div>
  </form>
</div>

@push('scripts')
<script>
document.getElementById('revisiForm').addEventListener('submit', function (e) {
  const box = document.getElementById('formError');
  const tampil = (msg) => {
    e.preventDefault();
    box.textContent = msg;
    box.style.display = 'flex';
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  };
  const ext = ['pdf', 'jpg', 'jpeg', 'png'];
  let adaFile = false;
  for (const input of document.querySelectorAll('.berkas-input')) {
    for (const f of input.files) {
      adaFile = true;
      if (ext.indexOf(f.name.split('.').pop().toLowerCase()) === -1) {
        return tampil(f.name + ': format harus PDF, JPG, atau PNG.');
      }
      if (f.size > 5 * 1024 * 1024) {
        return tampil(f.name + ': ukuran melebihi 5MB.');
      }
    }
  }
  if (!adaFile) {
    return tampil('Lengkapi dulu — unggah minimal 1 berkas perbaikan sebelum mengirim ulang.');
  }
});
</script>
@endpush
@endsection
