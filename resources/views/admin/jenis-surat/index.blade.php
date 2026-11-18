@extends('layouts.app', ['pageTitle' => 'Kelola Jenis Surat'])

@section('content')
@php
  $layoutOptions = config('surat.layout_surat_label', [
    'BEASISWA' => 'Surat Rekomendasi Beasiswa',
    'KETERANGAN_LULUS' => 'Surat Keterangan Lulus',
    'IZIN_OBSERVASI' => 'Surat Permohonan Izin Observasi',
    'SK_PEMBIMBING' => 'Surat Keputusan Pembimbing Skripsi',
    'SK_CUTI' => 'SK Cuti Kuliah Mahasiswa S1',
    'SK_AKTIF' => 'SK Aktif Kuliah Setelah Cuti',
    'SK_MUTASI' => 'Surat Pengantar Mutasi Kuliah (Keluar)',
    'UMUM' => 'Layout Umum (Teks Bebas)',
  ]);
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

<div class="space-y-6 animate-fade-in w-full max-w-full">

  {{-- Top Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="file" :size="18" />
        </div>
        Kelola Jenis Surat
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Atur naskah dokumen Word editor, berkas persyaratan, alur persetujuan, dan kontrol aktifasi layanan surat.
      </p>
    </div>
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs font-bold text-emerald-800 dark:text-emerald-300 shadow-sm self-start sm:self-auto">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      Total Jenis: {{ $jenisSuratList->count() }} Surat
    </div>
  </div>

  {{-- Card Table with Alpine Shimmer Loader --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 400)" 
       class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden w-full">
    
    {{-- Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4">
      <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded animate-shimmer w-1/4"></div>
      <div class="space-y-3 pt-2">
        @for ($i = 0; $i < 6; $i++)
          <div class="flex items-center justify-between gap-4 py-2 border-b border-slate-100 dark:border-slate-800">
            <div class="space-y-2 flex-1">
              <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded animate-shimmer w-2/5"></div>
              <div class="h-3 bg-slate-100 dark:bg-slate-800/60 rounded animate-shimmer w-1/3"></div>
            </div>
            <div class="h-8 w-28 bg-slate-200 dark:bg-slate-800 rounded-lg animate-shimmer"></div>
          </div>
        @endfor
      </div>
    </div>

    {{-- Content --}}
    <div x-show="!loading" x-cloak>
      {{-- Desktop Table (Compact & Non-Overflowing) --}}
      <div class="hidden md:block w-full">
        <table class="w-full text-left text-xs border-collapse">
          <thead>
            <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider text-[11px]">
              <th class="py-3.5 px-4 w-12 text-center">No</th>
              <th class="py-3.5 px-4">Jenis Surat &amp; Format Nomor</th>
              <th class="py-3.5 px-4">Alur / Kategori</th>
              <th class="py-3.5 px-4">Statistik</th>
              <th class="py-3.5 px-4 text-center">Status</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach ($jenisSuratList as $i => $j)
              <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors {{ !$j->aktif ? 'opacity-60 bg-slate-50/30' : '' }}">
                <td class="py-3.5 px-4 text-center font-bold text-slate-400 font-mono">{{ $i + 1 }}</td>
                
                {{-- Column 1: Nama & Format Nomor --}}
                <td class="py-3.5 px-4">
                  <span class="font-bold text-sm text-slate-900 dark:text-slate-100 block">{{ $j->nama }}</span>
                  <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $layoutOptions[$j->layout_surat] ?? $j->layout_surat }}</span>
                    <span class="text-slate-300 dark:text-slate-600">&bull;</span>
                    <code class="text-[10px] font-mono bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 px-1.5 py-0.2 rounded border border-slate-200 dark:border-slate-700">
                      {{ $j->format_nomor ?: config('surat.format_nomor_default') }}
                    </code>
                  </div>
                </td>

                {{-- Column 2: Alur & Kategori --}}
                <td class="py-3.5 px-4">
                  <div class="space-y-1">
                    @if ($j->requiresApproval())
                      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800">
                        <x-icon name="check-circle" :size="10" /> Draf Prasyarat SK (Validasi)
                      </span>
                    @else
                      <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                        Penerbitan Langsung
                      </span>
                    @endif
                    <span class="block text-[11px] text-slate-400 dark:text-slate-500">
                      Kategori: <strong class="text-slate-600 dark:text-slate-300">{{ $j->kategori === 'KELOMPOK' ? 'Kelompok' : 'Perorangan' }}</strong>
                    </span>
                  </div>
                </td>

                {{-- Column 3: Statistik --}}
                <td class="py-3.5 px-4 whitespace-nowrap">
                  <span class="font-medium text-slate-800 dark:text-slate-200 block">{{ $j->persyaratan_count }} Berkas Syarat</span>
                  <span class="text-[11px] text-slate-400 font-mono">{{ $j->pengajuan_count }} Diajukan</span>
                </td>

                {{-- Column 4: Status Aktif / Nonaktif --}}
                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $j->aktif ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400 border border-slate-200 dark:border-slate-700' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $j->aktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                    {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>

                {{-- Column 5: Aksi --}}
                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-1.5 justify-end">
                    <a href="{{ route('admin.jenis-surat.persyaratan', $j->id) }}" 
                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 shadow-xs transition active:scale-[0.97]" 
                       title="Kelola Berkas Persyaratan">
                      <x-icon name="image" :size="12" />
                      <span>Berkas</span>
                    </a>
                    <a href="{{ route('admin.jenis-surat.edit', $j->id) }}" 
                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition active:scale-[0.97]" 
                       title="Edit Redaksional Teks Surat Lengkap (Word Editor)">
                      <x-icon name="pencil" :size="12" />
                      <span>Editor</span>
                    </a>
                    <form method="POST" action="{{ route('admin.jenis-surat.toggle', $j->id) }}" class="inline m-0">
                      @csrf
                      <button type="submit" 
                              class="inline-flex items-center px-2.5 py-1.5 rounded-lg text-xs font-semibold transition active:scale-[0.97] {{ $j->aktif ? 'text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60' : 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800' }}" 
                              title="{{ $j->aktif ? 'Nonaktifkan surat (mahasiswa tidak bisa mengajukan)' : 'Aktifkan kembali layanan surat' }}">
                        {{ $j->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Mobile Cards --}}
      <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
        @foreach ($jenisSuratList as $j)
          <div class="p-4 space-y-2.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors {{ !$j->aktif ? 'opacity-60 bg-slate-50/30' : '' }}">
            <div class="flex items-center justify-between gap-2">
              <span class="font-bold text-xs text-slate-900 dark:text-slate-100">{{ $j->nama }}</span>
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $j->aktif ? 'bg-emerald-100 text-emerald-800 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800' : 'bg-slate-100 text-slate-600 border border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700' }}">
                {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
              </span>
            </div>
            <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $layoutOptions[$j->layout_surat] ?? $j->layout_surat }}</p>
            <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
              <span>{{ $j->persyaratan_count }} berkas syarat</span>
              <span>{{ $j->pengajuan_count }} pengajuan</span>
            </div>
            <div class="flex items-center gap-2 pt-1 border-t border-slate-100 dark:border-slate-800">
              <a href="{{ route('admin.jenis-surat.persyaratan', $j->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 text-xs font-semibold rounded-lg text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition active:scale-[0.97]">
                <x-icon name="image" :size="12" /> Berkas
              </a>
              <a href="{{ route('admin.jenis-surat.edit', $j->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 text-xs font-semibold rounded-lg text-white bg-emerald-600 hover:bg-emerald-500 transition active:scale-[0.97]">
                <x-icon name="pencil" :size="12" /> Editor
              </a>
              <form method="POST" action="{{ route('admin.jenis-surat.toggle', $j->id) }}" class="inline m-0">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border transition active:scale-[0.97] {{ $j->aktif ? 'text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/60 border-rose-200 dark:border-rose-900/60 hover:bg-rose-100 dark:hover:bg-rose-900' : 'text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100' }}">
                  {{ $j->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                </button>
              </form>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

</div>
@endsection
