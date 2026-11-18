@extends('layouts.app', ['pageTitle' => 'Dashboard Administrasi FITK'])

@section('content')
@php
  $user = auth()->user();
  $adminRoleBadge = $user && $user->isSuperAdmin() ? 'SUPER ADMIN' : 'ADMIN TATA USAHA';
  $badgeStyle = $user && $user->isSuperAdmin()
    ? 'background:#fef3c7; color:#92400e; border:1px solid #fde68a;'
    : 'background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;';
  $perluTindakan = $stats['perlu_tindakan'] ?? (($stats['baru'] ?? 0) + ($stats['verifikasi'] ?? 0));
@endphp

<style>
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
  .custom-scrollbar::-webkit-scrollbar { height: 5px; }
  .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
  .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
  .dark .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; }
</style>

<div class="space-y-6 animate-fade-in w-full max-w-full pb-8">

  {{-- 1. HEADER HALAMAN --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 pb-4 border-b border-slate-200/80 dark:border-slate-800 animate-fade-in-up">
    <div>
      <div class="flex items-center gap-2 sm:gap-2.5 flex-wrap">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
          Dashboard Administrasi
        </h1>
        <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold tracking-wider shadow-xs" style="{{ $badgeStyle }}">
          {{ $adminRoleBadge }}
        </span>
      </div>
      <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
        Pusat kendali persuratan mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan.
      </p>
    </div>
    <div class="flex items-center gap-2.5 flex-wrap self-start sm:self-auto">
      <div class="inline-flex items-center gap-2 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 text-xs font-semibold shadow-xs">
        <x-icon name="calendar" :size="14" class="text-emerald-600 dark:text-emerald-400" />
        <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
      </div>
    </div>
  </div>

  {{-- 2. 4 KPI CARDS (RESPONSIF 2 KOLOM DI MOBILE) --}}
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
    {{-- Total Pengajuan --}}
    <a href="{{ route('admin.pengajuan.index') }}"
       class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-3.5 sm:p-5 border border-slate-200 dark:border-slate-800 border-t-4 border-t-blue-500 shadow-sm hover:shadow-lg hover:border-blue-400 dark:hover:border-blue-600 hover:-translate-y-0.5 transition-all duration-200 block">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-[10.5px] sm:text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">Total Pengajuan</p>
          <h3 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-slate-100 mt-0.5 sm:mt-1 tracking-tight font-mono">{{ $stats['total'] }}</h3>
          <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 sm:mt-1 truncate">Akumulasi permohonan</p>
        </div>
        <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center border border-blue-200/80 dark:border-blue-800 group-hover:scale-110 transition-transform duration-200 shadow-xs shrink-0">
          <x-icon name="file" :size="18" class="sm:hidden" />
          <x-icon name="file" :size="22" class="hidden sm:block" />
        </div>
      </div>
      <div class="mt-3 sm:mt-4 h-1.5 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(100, max(10, $stats['total'] * 4)) }}%"></div>
      </div>
    </a>

    {{-- Pengajuan Masuk --}}
    <a href="{{ route('admin.pengajuan.index', ['status' => 'DIAJUKAN_DIPROSES']) }}"
       class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-3.5 sm:p-5 border border-slate-200 dark:border-slate-800 border-t-4 border-t-indigo-500 shadow-sm hover:shadow-lg hover:border-indigo-400 dark:hover:border-indigo-600 hover:-translate-y-0.5 transition-all duration-200 block">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <div class="flex items-center gap-1.5">
            <p class="text-[10.5px] sm:text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-400 truncate">Pengajuan Masuk</p>
            @if ($perluTindakan > 0)
              <span class="w-2 h-2 rounded-full bg-indigo-500 animate-ping shrink-0"></span>
            @endif
          </div>
          <h3 class="text-2xl sm:text-3xl font-black text-indigo-600 dark:text-indigo-400 mt-0.5 sm:mt-1 tracking-tight font-mono">{{ $perluTindakan }}</h3>
          <p class="text-[10px] sm:text-xs text-slate-500 dark:text-slate-400 mt-0.5 sm:mt-1 truncate">{{ $stats['baru'] }} baru &bull; {{ $stats['verifikasi'] }} verifikasi</p>
        </div>
        <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center border border-indigo-200/80 dark:border-indigo-800 group-hover:scale-110 transition-transform duration-200 shadow-xs shrink-0">
          <x-icon name="inbox" :size="18" class="sm:hidden" />
          <x-icon name="inbox" :size="22" class="hidden sm:block" />
        </div>
      </div>
      <div class="mt-3 sm:mt-4 h-1.5 w-full bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-indigo-500 rounded-full" style="width: {{ min(100, max(10, $perluTindakan * 15)) }}%"></div>
      </div>
    </a>

    {{-- Perlu Revisi --}}
    <a href="{{ route('admin.pengajuan.index', ['status' => 'PERLU_REVISI']) }}"
       class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-3.5 sm:p-5 border border-slate-200 dark:border-slate-800 border-t-4 border-t-amber-500 shadow-sm hover:shadow-lg hover:border-amber-400 dark:hover:border-amber-600 hover:-translate-y-0.5 transition-all duration-200 block">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-[10.5px] sm:text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 truncate">Perlu Revisi</p>
          <h3 class="text-2xl sm:text-3xl font-black text-amber-600 dark:text-amber-400 mt-0.5 sm:mt-1 tracking-tight font-mono">{{ $stats['revisi'] }}</h3>
          <p class="text-[10px] sm:text-xs text-amber-600/90 dark:text-amber-500 mt-0.5 sm:mt-1 truncate">Data/berkas perbaikan</p>
        </div>
        <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center border border-amber-200/80 dark:border-amber-800 group-hover:scale-110 transition-transform duration-200 shadow-xs shrink-0">
          <x-icon name="alert" :size="18" class="sm:hidden" />
          <x-icon name="alert" :size="22" class="hidden sm:block" />
        </div>
      </div>
      <div class="mt-3 sm:mt-4 h-1.5 w-full bg-amber-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-amber-500 rounded-full" style="width: {{ min(100, max(10, $stats['revisi'] * 20)) }}%"></div>
      </div>
    </a>

    {{-- Surat Diterbitkan --}}
    <a href="{{ route('admin.surat.index') }}"
       class="group relative overflow-hidden rounded-2xl bg-white dark:bg-slate-900 p-3.5 sm:p-5 border border-slate-200 dark:border-slate-800 border-t-4 border-t-emerald-500 shadow-sm hover:shadow-lg hover:border-emerald-400 dark:hover:border-emerald-600 hover:-translate-y-0.5 transition-all duration-200 block">
      <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
          <p class="text-[10.5px] sm:text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 truncate">Surat Diterbitkan</p>
          <h3 class="text-2xl sm:text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-0.5 sm:mt-1 tracking-tight font-mono">{{ $stats['selesai'] }}</h3>
          <p class="text-[10px] sm:text-xs text-emerald-600/90 dark:text-emerald-500 mt-0.5 sm:mt-1 truncate">Sah &amp; bernomor resmi</p>
        </div>
        <div class="w-9 h-9 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center border border-emerald-200/80 dark:border-emerald-800 group-hover:scale-110 transition-transform duration-200 shadow-xs shrink-0">
          <x-icon name="check-circle" :size="18" class="sm:hidden" />
          <x-icon name="check-circle" :size="22" class="hidden sm:block" />
        </div>
      </div>
      <div class="mt-3 sm:mt-4 h-1.5 w-full bg-emerald-100 dark:bg-slate-800 rounded-full overflow-hidden">
        <div class="h-full bg-emerald-600 rounded-full" style="width: {{ min(100, max(10, $stats['selesai'] * 10)) }}%"></div>
      </div>
    </a>
  </div>

  {{-- 3. TABEL PENGAJUAN MASUK TERBARU (Tanpa yang SELESAI) --}}
  @php
    // Bangun lookup prodi_id → kode untuk filter Alpine.js
    $prodiIdToKode = [];
    foreach ($prodiList as $p) {
      $prodiIdToKode[$p->id] = $p->kode;
    }
  @endphp

  <div x-data="{
         loading: true,
         selectedJurusan: 'ALL',
         searchQuery: '',
         filterRow(prodiKode, nama, nim) {
           const matchJurusan = (this.selectedJurusan === 'ALL' || prodiKode === this.selectedJurusan);
           const q = this.searchQuery.toLowerCase();
           const matchSearch = (!q || nama.toLowerCase().includes(q) || nim.toLowerCase().includes(q));
           return matchJurusan && matchSearch;
         }
       }"
       x-init="setTimeout(() => loading = false, 350)"
       class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden animate-fade-in-up delay-200">

    {{-- Header --}}
    <div class="p-5 md:px-6 md:py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-slate-50/60 dark:bg-slate-900/60">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center border border-emerald-200/60 dark:border-emerald-800">
          <x-icon name="history" :size="18" />
        </div>
        <div>
          <h2 class="text-base font-bold text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
            Antrean Pengajuan Masuk Terbaru
          </h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">
            Surat yang sudah selesai otomatis pindah ke menu Surat Diterbitkan.
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2.5 flex-wrap">
        <div class="relative">
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
            <x-icon name="search" :size="13" />
          </span>
          <input type="text"
                 x-model="searchQuery"
                 placeholder="Cari nama / NIM..."
                 class="h-9 pl-8 pr-3 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all w-36 sm:w-48">
        </div>
        <a href="{{ route('admin.pengajuan.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900 transition-all active:scale-[0.97]">
          <span>Semua Pengajuan</span>
          <x-icon name="arrow-right" :size="12" />
        </a>
      </div>
    </div>

    {{-- Filter Bar Tab Jurusan + Notifikasi Jumlah Pengajuan --}}
    <div class="px-5 py-2.5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-900/30 flex items-center gap-2 overflow-x-auto custom-scrollbar">
      <span class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider flex-shrink-0 mr-1 flex items-center gap-1">
        <x-icon name="filter" :size="12" />
        <span>Jurusan:</span>
      </span>

      <button type="button"
              @click="selectedJurusan = 'ALL'"
              :class="selectedJurusan === 'ALL' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700'"
              class="px-3 py-1 rounded-xl text-xs flex-shrink-0 transition-all active:scale-[0.96]">
        Semua
      </button>

      @foreach ($prodiList as $p)
        <button type="button"
                @click="selectedJurusan = '{{ $p->kode }}'"
                :class="selectedJurusan === '{{ $p->kode }}' ? 'bg-emerald-600 text-white font-bold shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700'"
                class="px-2.5 py-1 rounded-xl text-xs font-mono flex-shrink-0 transition-all active:scale-[0.96] relative">
          {{ $p->kode }}
          @if ($p->pengajuan_count > 0)
            <span class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] flex items-center justify-center rounded-full text-[10px] font-bold bg-red-500 text-white shadow-sm px-1 leading-none">
              {{ $p->pengajuan_count }}
            </span>
          @endif
        </button>
      @endforeach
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

    {{-- Tabel Pengajuan --}}
    <div x-show="!loading" x-cloak>
      @if ($terbaru->isEmpty())
        <div class="text-center py-12 px-6">
          <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center mx-auto text-slate-400 mb-3 shadow-inner">
            <x-icon name="inbox" :size="28" />
          </div>
          <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Tidak ada pengajuan aktif</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1">Semua pengajuan sudah selesai dan masuk ke menu Surat Diterbitkan, atau belum ada pengajuan baru.</p>
        </div>
      @else
        {{-- Desktop Table (Fit 100% Pas Tanpa Geser Horizontal) --}}
        <div class="w-full hidden md:block overflow-hidden">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-[11px]">
                <th class="py-3 px-4">Mahasiswa</th>
                <th class="py-3 px-3">Jurusan</th>
                <th class="py-3 px-3">Jenis Surat</th>
                <th class="py-3 px-3">Tanggal Masuk</th>
                <th class="py-3 px-3">Status</th>
                <th class="py-3 px-4 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              @foreach ($terbaru as $p)
                @php
                  $mhsNama = $p->mahasiswa->nama ?? '-';
                  $mhsNim = $p->mahasiswa->nim ?? '-';
                  $prodiNama = $p->mahasiswa->program_studi ?? ($p->mahasiswa->prodi->nama_prodi ?? '-');
                  $initial = strtoupper(substr($mhsNama, 0, 1));
                  $cleanProdi = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $prodiNama));
                  // Cari kode prodi berdasarkan prodi_id mahasiswa
                  $mhsProdiId = $p->mahasiswa->prodi_id ?? null;
                  $kodeProdi = $prodiIdToKode[$mhsProdiId] ?? (preg_match('/\(([^)]+)\)/', $prodiNama, $m) ? $m[1] : strtoupper(substr($cleanProdi, 0, 4)));
                @endphp
                <tr x-show="filterRow('{{ $kodeProdi }}', '{{ addslashes($mhsNama) }}', '{{ addslashes($mhsNim) }}')"
                    class="hover:bg-slate-50/80 dark:hover:bg-slate-800/50 transition-colors">
                  <td class="py-3 px-4">
                    <div class="flex items-center gap-2.5">
                      <div class="w-8 h-8 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 font-bold text-xs flex items-center justify-center border border-emerald-200/80 dark:border-emerald-800 shadow-xs flex-shrink-0">
                        {{ $initial }}
                      </div>
                      <div class="min-w-0">
                        <p class="font-bold text-slate-900 dark:text-slate-100 tracking-tight leading-snug">{{ $mhsNama }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ $mhsNim }}</p>
                      </div>
                    </div>
                  </td>

                  {{-- Kolom Jurusan — Hanya nama, tanpa kode singkatan --}}
                  <td class="py-3 px-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 truncate max-w-[150px]" title="{{ $cleanProdi }}">
                      {{ $cleanProdi }}
                    </span>
                  </td>

                  <td class="py-3 px-3">
                    <span class="font-semibold text-slate-800 dark:text-slate-200 block">{{ $p->jenisSurat->nama ?? '-' }}</span>
                    @if ($p->isLembarPersetujuan())
                      <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 w-max mt-0.5">
                        Draf Prasyarat SK
                      </span>
                    @endif
                    <span class="block text-[11px] text-slate-400 dark:text-slate-500 font-mono mt-0.5">{{ $p->nomor_pengajuan }}</span>
                  </td>

                  <td class="py-3 px-3 text-slate-600 dark:text-slate-400 whitespace-nowrap">
                    <span class="font-medium text-slate-700 dark:text-slate-300">{{ $p->created_at->translatedFormat('d M Y') }}</span>
                  </td>

                  <td class="py-3 px-3 whitespace-nowrap">
                    <span class="badge {{ $p->status_badge_class }} text-[11px] font-semibold px-2 py-0.5 rounded-full">
                      {{ $p->status_label }}
                    </span>
                  </td>

                  <td class="py-3 px-4 text-right whitespace-nowrap">
                    <a href="{{ route('admin.pengajuan.show', $p->id) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 shadow-xs transition-all active:scale-[0.97]"
                       title="Buka form verifikasi pengajuan">
                      <span>Verifikasi</span>
                      <x-icon name="arrow-right" :size="12" />
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="divide-y divide-slate-100 dark:divide-slate-800 md:hidden">
          @foreach ($terbaru as $p)
            @php
              $mhsNama = $p->mahasiswa->nama ?? '-';
              $mhsNim = $p->mahasiswa->nim ?? '-';
              $prodiNama = $p->mahasiswa->program_studi ?? ($p->mahasiswa->prodi->nama_prodi ?? '-');
              $cleanProdi = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $prodiNama));
              $mhsProdiId = $p->mahasiswa->prodi_id ?? null;
              $kodeProdi = $prodiIdToKode[$mhsProdiId] ?? (preg_match('/\(([^)]+)\)/', $prodiNama, $m) ? $m[1] : strtoupper(substr($cleanProdi, 0, 4)));
            @endphp
            <div x-show="filterRow('{{ $kodeProdi }}', '{{ addslashes($mhsNama) }}', '{{ addslashes($mhsNim) }}')"
                 class="p-4 flex flex-col gap-2 hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition-colors">
              <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-xs text-slate-700 dark:text-slate-300 font-mono">{{ $p->nomor_pengajuan }}</span>
                <span class="badge {{ $p->status_badge_class }} text-[11px] px-2 py-0.5 rounded-full">
                  {{ $p->status_label }}
                </span>
              </div>
              <div>
                <p class="font-bold text-sm text-slate-900 dark:text-slate-100">{{ $mhsNama }}</p>
                <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                  <span class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ $mhsNim }}</span>
                  <span class="text-slate-300">&bull;</span>
                  <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700">
                    {{ $cleanProdi }}
                  </span>
                </div>
              </div>
              <div class="flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400 pt-1 border-t border-slate-100 dark:border-slate-800">
                <span class="truncate font-medium">{{ $p->jenisSurat->nama ?? '-' }}</span>
                <span class="text-slate-400 flex-shrink-0">{{ $p->created_at->translatedFormat('d F Y') }}</span>
              </div>
              <div class="pt-1">
                <a href="{{ route('admin.pengajuan.show', $p->id) }}"
                   class="inline-flex items-center justify-center gap-1.5 w-full py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition active:scale-[0.97]">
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
