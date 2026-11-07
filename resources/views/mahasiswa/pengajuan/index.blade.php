@extends('layouts.app', ['pageTitle' => 'Pengajuan Saya'])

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

<div class="space-y-6">
  {{-- Header --}}
  <div class="animate-fade-in-up flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <h1 class="text-2xl font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
        Daftar Pengajuan Saya
      </h1>
      <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
        Kelola dan pantau seluruh permohonan surat aktif serta riwayat penerbitan surat.
      </p>
    </div>

    <a href="{{ route('mahasiswa.pengajuan.create') }}" 
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm hover:shadow-md transition-all duration-150 active:scale-[0.97] self-start sm:self-center">
      <x-icon name="plus" :size="15" />
      <span>Ajukan Surat Baru</span>
    </a>
  </div>

  {{-- Tab Filter Status --}}
  <div class="animate-fade-in-up delay-75 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-2 shadow-xs">
    <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 scrollbar-none text-xs font-semibold">
      <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'semua']) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 active:scale-[0.97] whitespace-nowrap {{ ($tab ?? 'semua') === 'semua' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <span>Semua</span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] {{ ($tab ?? 'semua') === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
          {{ $counts['semua'] ?? 0 }}
        </span>
      </a>

      <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'persetujuan']) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 active:scale-[0.97] whitespace-nowrap {{ ($tab ?? '') === 'persetujuan' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-emerald-800 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900' }}">
        <x-icon name="file-text" :size="13" />
        <span>Draf Prasyarat SK</span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] {{ ($tab ?? '') === 'persetujuan' ? 'bg-white/20 text-white' : 'bg-emerald-100 dark:bg-emerald-900 text-emerald-800 dark:text-emerald-200' }}">
          {{ $counts['persetujuan'] ?? 0 }}
        </span>
      </a>

      <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'diproses']) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 active:scale-[0.97] whitespace-nowrap {{ ($tab ?? '') === 'diproses' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <x-icon name="clock" :size="13" />
        <span>Sedang Diproses</span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] {{ ($tab ?? '') === 'diproses' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
          {{ $counts['diproses'] ?? 0 }}
        </span>
      </a>

      <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'revisi']) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 active:scale-[0.97] whitespace-nowrap {{ ($tab ?? '') === 'revisi' ? 'bg-amber-600 text-white font-bold shadow-xs' : (($counts['revisi'] ?? 0) > 0 ? 'text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 hover:bg-amber-100' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800') }}">
        <x-icon name="alert" :size="13" />
        <span>Perlu Revisi</span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] {{ ($tab ?? '') === 'revisi' ? 'bg-white/20 text-white' : (($counts['revisi'] ?? 0) > 0 ? 'bg-amber-200 dark:bg-amber-900 text-amber-900 dark:text-amber-200 font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400') }}">
          {{ $counts['revisi'] ?? 0 }}
        </span>
      </a>

      <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'selesai']) }}"
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl transition-all duration-150 active:scale-[0.97] whitespace-nowrap {{ ($tab ?? '') === 'selesai' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
        <x-icon name="check" :size="13" />
        <span>Selesai / Terbit</span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] {{ ($tab ?? '') === 'selesai' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400' }}">
          {{ $counts['selesai'] ?? 0 }}
        </span>
      </a>
    </div>
  </div>

  {{-- List Card with Alpine.js Shimmer Loader --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)" class="animate-fade-in-up delay-150 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
    {{-- Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4">
      <div class="flex items-center justify-between p-4 rounded-xl border border-slate-100 dark:border-slate-800">
        <div class="space-y-2 w-2/3">
          <div class="h-4 w-48 rounded-md animate-shimmer"></div>
          <div class="h-3 w-32 rounded-md animate-shimmer"></div>
        </div>
        <div class="h-8 w-24 rounded-lg animate-shimmer"></div>
      </div>
      <div class="flex items-center justify-between p-4 rounded-xl border border-slate-100 dark:border-slate-800">
        <div class="space-y-2 w-2/3">
          <div class="h-4 w-56 rounded-md animate-shimmer"></div>
          <div class="h-3 w-40 rounded-md animate-shimmer"></div>
        </div>
        <div class="h-8 w-24 rounded-lg animate-shimmer"></div>
      </div>
    </div>

    {{-- Content --}}
    <div x-show="!loading" x-cloak>
      @if ($list->isEmpty())
        <div class="text-center py-16 px-6">
          <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center mx-auto text-slate-400 mb-3 shadow-inner">
            <x-icon name="file" :size="28" />
          </div>
          <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Tidak ada pengajuan pada tab ini</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1">
            @if (($tab ?? 'semua') === 'semua')
              Anda belum pernah mengajukan surat. Klik tombol di bawah untuk membuat permohonan baru.
            @else
              Saat ini tidak ada permohonan surat dengan kriteria status ini.
            @endif
          </p>
          <a href="{{ route('mahasiswa.pengajuan.create') }}" 
             class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition-all active:scale-[0.97]">
            <x-icon name="plus" :size="14" />
            <span>Ajukan Surat Baru</span>
          </a>
        </div>
      @else
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
          @foreach ($list as $p)
            <div class="table-row-hover p-4 md:px-6 md:py-4.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/80 dark:hover:bg-slate-800/60 transition-all duration-200">
              <div class="flex items-center gap-3.5 min-w-0 flex-1">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 {{ $p->status === 'SELESAI' ? 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800' : ($p->status === 'PERLU_REVISI' ? 'bg-amber-50 dark:bg-amber-950/60 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border border-slate-200 dark:border-slate-700') }}">
                  <x-icon :name="$p->status === 'SELESAI' ? 'check-circle' : ($p->status === 'PERLU_REVISI' ? 'alert' : 'file')" :size="20" />
                </div>
                <div class="min-w-0">
                  <div class="flex items-center gap-2 flex-wrap">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100 tracking-tight">{{ $p->jenisSurat->nama ?? '-' }}</h4>
                    @if ($p->isLembarPersetujuan())
                      <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                        Draf Prasyarat SK
                      </span>
                    @endif
                  </div>
                  <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-medium">
                    <span class="text-slate-600 dark:text-slate-300">{{ $p->nomor_pengajuan }}</span> &bull; Diajukan {{ $p->created_at ? $p->created_at->translatedFormat('j F Y') : '-' }}
                    @if ($p->surat)
                      &bull; <span class="text-emerald-700 dark:text-emerald-400 font-bold">No: {{ $p->surat->nomor_surat }}</span>
                    @endif
                  </p>
                </div>
              </div>

              <div class="flex items-center gap-2.5 flex-wrap self-start sm:self-center">
                <span class="badge {{ $p->status_badge_class }} text-xs font-semibold px-2.5 py-1 rounded-full">
                  {{ $p->status_label }}
                </span>

                @if ($p->status === 'SELESAI' && $p->surat)
                  <a href="{{ route('surat.cetak', $p->id) }}" target="_blank" 
                     class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition-all duration-150 active:scale-[0.97]">
                    <x-icon name="download" :size="13" />
                    <span>Unduh Surat</span>
                  </a>
                @endif

                @if ($p->status === 'PERLU_REVISI')
                  <a href="{{ route('mahasiswa.pengajuan.revisi', $p->id) }}" 
                     class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 hover:bg-amber-100 transition-all duration-150 active:scale-[0.97]">
                    <x-icon name="alert" :size="13" />
                    <span>Perbaiki Berkas</span>
                  </a>
                @endif

                <a href="{{ route('mahasiswa.pengajuan.show', $p->id) }}" 
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all duration-150 active:scale-[0.97]">
                  <span>Detail</span>
                  <x-icon name="arrow-right" :size="12" />
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
