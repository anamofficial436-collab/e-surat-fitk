@extends('layouts.app', ['pageTitle' => 'Dashboard Mahasiswa'])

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
  {{-- Hero Welcome Section --}}
  <div class="animate-fade-in-up relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-800 dark:from-emerald-950 dark:via-emerald-900 dark:to-teal-950 p-6 md:p-8 text-white shadow-lg border border-emerald-600/30 dark:border-emerald-500/20">
    <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-emerald-500/20 rounded-full blur-2xl pointer-events-none"></div>
    <div class="absolute right-20 -top-10 w-36 h-36 bg-teal-400/10 rounded-full blur-xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div class="space-y-2">
        <div class="flex items-center gap-2.5 flex-wrap">
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-400/20 text-emerald-200 border border-emerald-300/30 backdrop-blur-sm">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            PORTAL MAHASISWA
          </span>
          <span class="text-xs text-emerald-100 font-medium">FITK UIN Siber Cirebon</span>
        </div>
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white font-['Plus_Jakarta_Sans',sans-serif]">
          Selamat Datang, {{ explode(' ', $mahasiswa->nama)[0] }}! 👋
        </h1>
        <p class="text-sm md:text-base text-emerald-100/90 font-normal">
          {{ $mahasiswa->nim }} &bull; {{ $mahasiswa->program_studi }}
        </p>
      </div>

      <div class="flex items-center gap-3 flex-wrap">
        <div class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-white/10 text-white backdrop-blur-md border border-white/20 text-xs font-semibold shadow-sm">
          <x-icon name="calendar" :size="15" />
          <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
        </div>
        <a href="{{ route('mahasiswa.pengajuan.create') }}" 
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-emerald-500 text-emerald-800 dark:text-white hover:bg-emerald-50 dark:hover:bg-emerald-600 text-sm font-bold shadow-md hover:shadow-xl transition-all duration-200 active:scale-[0.97]">
          <x-icon name="plus" :size="16" />
          <span>{{ __('Buat Pengajuan') }}</span>
        </a>
      </div>
    </div>
  </div>

  {{-- 4 KPI Metric Cards --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
    {{-- Total Pengajuan --}}
    <div class="animate-fade-in-up delay-75 dashboard-card-hover group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-4 sm:p-5 border-t-4 border-t-blue-500 border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300 hover:shadow-md">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">{{ __('Total Pengajuan') }}</p>
          <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100 mt-0.5 sm:mt-1 tracking-tight">{{ $stats['total'] }}</h3>
          <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 sm:mt-1 font-medium truncate">Seluruh berkas diajukan</p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center border border-blue-200/70 dark:border-blue-900/60 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="file" :size="20" />
        </div>
      </div>
      <div class="mt-3 sm:mt-3.5 h-1 sm:h-1.5 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(100, max(15, $stats['total'] * 10)) }}%"></div>
      </div>
    </div>

    {{-- Sedang Diproses --}}
    <div class="animate-fade-in-up delay-150 dashboard-card-hover group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-4 sm:p-5 border-t-4 border-t-purple-500 border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300 hover:shadow-md">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">{{ __('Sedang Diproses') }}</p>
          <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100 mt-0.5 sm:mt-1 tracking-tight">{{ $stats['sedang_diproses'] }}</h3>
          <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 sm:mt-1 font-medium truncate">Dalam verifikasi</p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-600 dark:text-purple-400 flex items-center justify-center border border-purple-200/70 dark:border-purple-900/60 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="clock" :size="20" />
        </div>
      </div>
      <div class="mt-3 sm:mt-3.5 h-1 sm:h-1.5 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-purple-500 rounded-full" style="width: {{ min(100, max(15, $stats['sedang_diproses'] * 20)) }}%"></div>
      </div>
    </div>

    {{-- Perlu Revisi --}}
    <div class="animate-fade-in-up delay-200 dashboard-card-hover group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-4 sm:p-5 border-t-4 border-t-amber-500 border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300 hover:shadow-md">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">{{ __('Perlu Revisi') }}</p>
          <h3 class="text-2xl sm:text-3xl font-black {{ ($stats['perlu_revisi'] ?? 0) > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-900 dark:text-slate-100' }} mt-0.5 sm:mt-1 tracking-tight">{{ $stats['perlu_revisi'] }}</h3>
          <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 sm:mt-1 font-medium truncate">Menunggu perbaikan</p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center border border-amber-200/70 dark:border-amber-900/60 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="alert" :size="20" />
        </div>
      </div>
      <div class="mt-3 sm:mt-3.5 h-1 sm:h-1.5 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-amber-500 rounded-full" style="width: {{ min(100, max(15, $stats['perlu_revisi'] * 30)) }}%"></div>
      </div>
    </div>

    {{-- Selesai --}}
    <div class="animate-fade-in-up delay-250 dashboard-card-hover group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-4 sm:p-5 border-t-4 border-t-emerald-500 border border-slate-200 dark:border-slate-800 shadow-sm transition-all duration-300 hover:shadow-md">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">{{ __('Selesai') }}</p>
          <h3 class="text-2xl sm:text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-0.5 sm:mt-1 tracking-tight">{{ $stats['selesai'] }}</h3>
          <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 sm:mt-1 font-medium truncate">Siap diunduh</p>
        </div>
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center border border-emerald-200/70 dark:border-emerald-900/60 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="check" :size="20" />
        </div>
      </div>
      <div class="mt-3 sm:mt-3.5 h-1 sm:h-1.5 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, max(15, $stats['selesai'] * 20)) }}%"></div>
      </div>
    </div>
  </div>

  {{-- Pengajuan Terbaru Section with Alpine.js Shimmer Loader --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)" class="animate-fade-in-up delay-300 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    {{-- Card Header --}}
    <div class="p-5 md:px-6 md:py-4.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between flex-wrap gap-4 bg-slate-50/80 dark:bg-slate-800/40">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center border border-emerald-200/70 dark:border-emerald-800">
          <x-icon name="file" :size="18" />
        </div>
        <div>
          <h2 class="text-base font-extrabold text-slate-900 dark:text-slate-100 tracking-tight">Pengajuan Terbaru</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Pantau progres pengajuan persuratan Anda</p>
        </div>
      </div>
      <a href="{{ route('mahasiswa.pengajuan.index') }}" 
         class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900 transition-all duration-150 active:scale-[0.97]">
        <span>Lihat Semua</span>
        <x-icon name="arrow-right" :size="12" />
      </a>
    </div>

    {{-- Skeleton Shimmer Loader (shows briefly while loading) --}}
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

    {{-- Actual Content List --}}
    <div x-show="!loading" x-cloak>
      @if ($pengajuanTerbaru->isEmpty())
        <div class="text-center py-12 px-6">
          <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center mx-auto text-slate-400 mb-3 shadow-inner">
            <x-icon name="file" :size="28" />
          </div>
          <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Belum ada pengajuan</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1">Ajukan surat rekomendasi pertama Anda untuk mulai melacak status dan persetujuan secara real-time.</p>
          <a href="{{ route('mahasiswa.pengajuan.create') }}" 
             class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm hover:shadow-md transition-all active:scale-[0.97]">
            <x-icon name="plus" :size="14" />
            <span>Ajukan Sekarang</span>
          </a>
        </div>
      @else
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
          @foreach ($pengajuanTerbaru as $p)
            <div class="table-row-hover p-4 md:px-6 md:py-4.5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-200">
              <div class="space-y-1 min-w-0 flex-1">
                <div class="flex items-center gap-2 flex-wrap">
                  <h4 class="text-sm font-bold text-slate-900 dark:text-slate-100 tracking-tight">{{ $p->jenisSurat->nama ?? '-' }}</h4>
                  @if ($p->isLembarPersetujuan())
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10.5px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                      Draf Prasyarat SK
                    </span>
                  @endif
                </div>
                <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 flex-wrap">
                  <span class="font-medium text-slate-600 dark:text-slate-300">{{ $p->nomor_pengajuan }}</span>
                  <span>&bull;</span>
                  <span>{{ $p->created_at->translatedFormat('j F Y') }}</span>
                  @if ($p->surat)
                    <span>&bull;</span>
                    <span class="text-emerald-700 dark:text-emerald-400 font-semibold">No: {{ $p->surat->nomor_surat }}</span>
                  @endif
                </div>
              </div>

              <div class="flex items-center gap-2.5 flex-wrap self-start sm:self-center">
                <span class="badge {{ $p->status_badge_class }} text-xs font-semibold px-2.5 py-1 rounded-full">
                  {{ $p->status_label }}
                </span>

                @if ($p->status === 'SELESAI' && $p->surat)
                  <a href="{{ route('surat.cetak', $p->id) }}" target="_blank" 
                     class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-700 hover:bg-emerald-800 shadow-sm transition-all duration-150 active:scale-[0.97]">
                    <x-icon name="download" :size="13" />
                    <span>Unduh Surat</span>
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
