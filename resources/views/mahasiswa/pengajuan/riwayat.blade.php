@extends('layouts.app', ['pageTitle' => 'Riwayat Pengajuan'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ loading: false }">

  {{-- Header Halaman --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-2">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="history" :size="18" />
        </div>
        Riwayat Pengajuan Surat
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Daftar arsip seluruh permohonan surat yang pernah Anda ajukan ke Fakultas.</p>
    </div>
    <a href="{{ route('mahasiswa.pengajuan.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
      <x-icon name="pencil" :size="14" /> Buat Pengajuan Baru
    </a>
  </div>

  {{-- Card Riwayat --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    @if ($list->isEmpty())
      <div class="p-12 text-center">
        <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mx-auto mb-3">
          <x-icon name="history" :size="24" />
        </div>
        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Belum Ada Riwayat Pengajuan</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
          Riwayat seluruh pengajuan surat Anda—baik yang sedang diproses maupun yang telah terbit—akan tersimpan rapi di sini.
        </p>
      </div>
    @else
      <div class="divide-y divide-slate-100 dark:divide-slate-800">
        @foreach ($list as $p)
          <a href="{{ route('mahasiswa.pengajuan.show', $p->id) }}" class="flex items-center justify-between p-4 sm:px-6 hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition duration-150 group">
            <div class="min-w-0 pr-4">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition truncate">
                  {{ $p->jenisSurat->nama ?? '-' }}
                </p>
              </div>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 ml-4 flex items-center gap-2 font-mono">
                <span>{{ $p->nomor_pengajuan }}</span>
                <span>·</span>
                <span>{{ $p->created_at->translatedFormat('j F Y') }}</span>
              </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
              <span class="badge {{ $p->status_badge_class }}">{{ $p->status_label }}</span>
              <x-icon name="arrow-right" :size="14" class="text-slate-300 dark:text-slate-600 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition transform group-hover:translate-x-0.5" />
            </div>
          </a>
        @endforeach
      </div>
    @endif
  </div>

</div>
@endsection
