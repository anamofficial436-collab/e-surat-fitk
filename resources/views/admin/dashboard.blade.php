@extends('layouts.app', ['pageTitle' => 'Dashboard Admin'])

@section('content')
@php
  $user = auth()->user();
  $adminRoleBadge = $user && $user->isSuperAdmin() ? 'SUPER ADMIN' : 'ADMIN / TU';
  $badgeStyle = $user && $user->isSuperAdmin()
    ? 'background:#fef3c7; color:#92400e; border:1px solid #fde68a;'
    : 'background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;';
  $perluTindakan = $stats['perlu_tindakan'] ?? (($stats['baru'] ?? 0) + ($stats['verifikasi'] ?? 0));
@endphp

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

<div class="space-y-6 animate-fade-in">
  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 animate-fade-in-up">
    <div>
      <div class="flex items-center gap-2.5 flex-wrap">
        <h1 class="text-2xl font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
          Dashboard Administrasi
        </h1>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold tracking-wider shadow-xs" style="{{ $badgeStyle }}">
          {{ $adminRoleBadge }}
        </span>
      </div>
      <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
        Ringkasan aktivitas dan pemantauan permohonan surat masuk secara real-time.
      </p>
    </div>

    <div class="flex items-center gap-3">
      <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs font-semibold shadow-xs">
        <x-icon name="calendar" :size="14" />
        <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
      </div>
      <a href="{{ route('admin.pengajuan.index') }}" 
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm hover:shadow-md transition-all duration-150 transform active:scale-[0.97]">
        <x-icon name="inbox" :size="15" />
        <span>Kelola Surat</span>
      </a>
    </div>
  </div>

  {{-- 4 KPI Metric Cards --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    {{-- 1. Total Pengajuan --}}
    <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs dashboard-card-hover animate-fade-in-up delay-75 hover:border-blue-300 dark:hover:border-blue-800">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Total Pengajuan') }}</p>
          <h3 class="text-3xl font-black text-slate-900 dark:text-slate-100 mt-1 tracking-tight">{{ $stats['total'] }}</h3>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Akumulasi permohonan</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-900/60 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="file" :size="24" />
        </div>
      </div>
      <div class="mt-3 h-1 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(100, max(15, $stats['total'] * 5)) }}%"></div>
      </div>
    </div>

    {{-- 2. Perlu Tindakan --}}
    <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs dashboard-card-hover animate-fade-in-up delay-150 hover:border-indigo-300 dark:hover:border-indigo-800">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Perlu Tindakan') }}</p>
          <h3 class="text-3xl font-black text-slate-900 dark:text-slate-100 mt-1 tracking-tight">{{ $perluTindakan }}</h3>
          <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">{{ $stats['baru'] }} baru &bull; {{ $stats['verifikasi'] }} verifikasi</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center border border-indigo-100 dark:border-indigo-900/60 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="inbox" :size="24" />
        </div>
      </div>
      <div class="mt-3 h-1 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-indigo-500 rounded-full" style="width: {{ min(100, max(15, $perluTindakan * 15)) }}%"></div>
      </div>
    </div>

    {{-- 3. Perlu Revisi --}}
    <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs dashboard-card-hover animate-fade-in-up delay-200 hover:border-amber-300 dark:hover:border-amber-800">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-amber-700 dark:text-amber-400 font-bold">{{ __('Perlu Revisi') }}</p>
          <h3 class="text-3xl font-black text-amber-600 dark:text-amber-400 mt-1 tracking-tight">{{ $stats['revisi'] }}</h3>
          <p class="text-xs text-amber-600/80 dark:text-amber-500 mt-1">Menunggu perbaikan</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center border border-amber-200 dark:border-amber-800 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="alert" :size="24" />
        </div>
      </div>
      <div class="mt-3 h-1 w-full bg-amber-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-amber-500 rounded-full" style="width: {{ min(100, max(15, $stats['revisi'] * 20)) }}%"></div>
      </div>
    </div>

    {{-- 4. Surat Diterbitkan / Selesai --}}
    <div class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-5 border border-slate-200/80 dark:border-slate-800 shadow-xs dashboard-card-hover animate-fade-in-up delay-250 hover:border-emerald-300 dark:hover:border-emerald-800">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400 font-bold">{{ __('Surat Diterbitkan') }}</p>
          <h3 class="text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-1 tracking-tight">{{ $stats['selesai'] }}</h3>
          <p class="text-xs text-emerald-600/80 dark:text-emerald-500 mt-1">Telah diterbitkan & sah</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center border border-emerald-200 dark:border-emerald-800 group-hover:scale-110 transition-transform duration-300">
          <x-icon name="check-circle" :size="24" />
        </div>
      </div>
      <div class="mt-3 h-1 w-full bg-emerald-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-emerald-600 rounded-full" style="width: {{ min(100, max(15, $stats['selesai'] * 10)) }}%"></div>
      </div>
    </div>
  </div>

  {{-- Tabel Pengajuan Terbaru with Alpine.js Shimmer Loader --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden animate-fade-in-up delay-300">
    {{-- Card Header --}}
    <div class="p-5 md:px-6 md:py-5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between flex-wrap gap-4 bg-slate-50/60 dark:bg-slate-900/60">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center border border-emerald-200/60 dark:border-emerald-800">
          <x-icon name="history" :size="18" />
        </div>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 tracking-tight">Pengajuan Terbaru (Recent Activity)</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">Permohonan surat yang baru saja masuk dan memerlukan verifikasi</p>
        </div>
      </div>
      <a href="{{ route('admin.pengajuan.index') }}" 
         class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900 transition-all duration-150 active:scale-[0.97]">
        <span>Lihat Semua Pengajuan</span>
        <x-icon name="arrow-right" :size="12" />
      </a>
    </div>

    {{-- Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4">
      <div class="grid grid-cols-5 gap-4 py-3 border-b border-slate-100 dark:border-slate-800">
        <div class="h-4 rounded animate-shimmer col-span-2"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
      </div>
      <div class="grid grid-cols-5 gap-4 py-3 border-b border-slate-100 dark:border-slate-800">
        <div class="h-4 rounded animate-shimmer col-span-2"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
      </div>
    </div>

    {{-- Actual Table Content --}}
    <div x-show="!loading" x-cloak>
      @if ($terbaru->isEmpty())
        <div class="text-center py-12 px-6">
          <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center mx-auto text-slate-400 mb-3 shadow-inner">
            <x-icon name="inbox" :size="28" />
          </div>
          <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Belum ada pengajuan masuk</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1">Pengajuan surat baru dari mahasiswa akan muncul di sini.</p>
        </div>
      @else
        <div class="table-responsive has-mobile-cards overflow-x-auto w-full">
          <table class="w-full text-left border-collapse" style="min-width:640px;">
            <thead>
              <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-800/40 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                <th class="py-3.5 px-6">Mahasiswa</th>
                <th class="py-3.5 px-5">Jenis Surat</th>
                <th class="py-3.5 px-5">Tanggal Pengajuan</th>
                <th class="py-3.5 px-5">Status</th>
                <th class="py-3.5 px-6 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-sm">
              @foreach ($terbaru as $p)
                @php
                  $mhsNama = $p->mahasiswa->nama ?? '-';
                  $mhsNim = $p->mahasiswa->nim ?? '-';
                  $initial = strtoupper(substr($mhsNama, 0, 1));
                @endphp
                <tr class="table-row-hover transition-colors duration-150">
                  <td class="py-4 px-6">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 font-bold text-xs flex items-center justify-center border border-emerald-200/80 dark:border-emerald-800 shadow-xs flex-shrink-0">
                        {{ $initial }}
                      </div>
                      <div class="min-w-0">
                        <p class="font-bold text-slate-900 dark:text-slate-100 tracking-tight leading-snug">{{ $mhsNama }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ $mhsNim }}</p>
                      </div>
                    </div>
                  </td>
                  <td class="py-4 px-5">
                    <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $p->jenisSurat->nama ?? '-' }}</span>
                    @if ($p->isLembarPersetujuan())
                      <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 block w-max mt-1">
                        Draf Prasyarat SK (Syarat SK)
                      </span>
                    @endif
                    <span class="block text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $p->nomor_pengajuan }}</span>
                  </td>
                  <td class="py-4 px-5 text-slate-600 dark:text-slate-400 text-xs">
                    <span class="font-medium text-slate-700 dark:text-slate-300">{{ $p->created_at->translatedFormat('d M Y') }}</span>
                    <span class="block text-[11px] text-slate-400 dark:text-slate-500">{{ $p->created_at->format('H:i') }} WIB</span>
                  </td>
                  <td class="py-4 px-5">
                    <span class="badge {{ $p->status_badge_class }} text-xs font-semibold px-2.5 py-1 rounded-full">
                      {{ $p->status_label }}
                    </span>
                  </td>
                  <td class="py-4 px-6 text-right">
                    <a href="{{ route('admin.pengajuan.show', $p->id) }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 shadow-xs transition-all duration-150 active:scale-[0.97]">
                      <span>Detail</span>
                      <x-icon name="arrow-right" :size="12" />
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="mobile-cards divide-y divide-slate-100 dark:divide-slate-800 md:hidden">
          @foreach ($terbaru as $p)
            <div class="p-4 flex flex-col gap-2.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition-colors">
              <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-xs text-slate-700 dark:text-slate-300">{{ $p->nomor_pengajuan }}</span>
                <span class="badge {{ $p->status_badge_class }} text-[11px] px-2 py-0.5 rounded-full">
                  {{ $p->status_label }}
                </span>
              </div>
              <div>
                <p class="font-bold text-sm text-slate-900 dark:text-slate-100">{{ $p->mahasiswa->nama ?? '-' }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $p->mahasiswa->nim ?? '-' }} &bull; {{ $p->mahasiswa->program_studi ?? '-' }}</p>
              </div>
              <div class="flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-800">
                <span class="truncate">{{ $p->jenisSurat->nama ?? '-' }}</span>
                <span class="text-slate-400 flex-shrink-0">{{ $p->created_at->translatedFormat('d M Y') }}</span>
              </div>
              <div class="pt-2">
                <a href="{{ route('admin.pengajuan.show', $p->id) }}" 
                   class="inline-flex items-center justify-center gap-1.5 w-full py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all active:scale-[0.97]">
                  <span>Lihat Detail &amp; Verifikasi</span>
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
