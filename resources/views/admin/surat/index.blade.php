@extends('layouts.app', ['pageTitle' => 'Surat Diterbitkan'])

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

  {{-- Top Header & Counter --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="file-text" :size="18" />
        </div>
        Arsip Surat Diterbitkan
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Daftar seluruh surat resmi yang telah disetujui, bernomor resmi, dan siap cetak.</p>
    </div>
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs font-bold text-emerald-800 dark:text-emerald-300 shadow-sm self-start sm:self-auto">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      Total Terbit: {{ $totalCount }} Surat
    </div>
  </div>

  {{-- Filter Toolbar --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-4">
    <form method="GET" action="{{ route('admin.surat.index') }}">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="relative lg:col-span-1">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 pointer-events-none">
            <x-icon name="search" :size="15" />
          </span>
          <input type="text" name="q" placeholder="Cari nomor, nama, NIM..." value="{{ $q }}" class="w-full h-11 pl-9 pr-3 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        <div>
          <select name="jenis" onchange="this.form.submit()" class="w-full h-11 px-3 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
            <option value="">Semua Kategori &amp; Jenis Surat</option>
            <optgroup label="Kategori Khusus SK &amp; Mutasi">
              <option value="sk_cuti" {{ (string)$jenis === 'sk_cuti' ? 'selected' : '' }}>SK Cuti Kuliah</option>
              <option value="mutasi" {{ (string)$jenis === 'mutasi' ? 'selected' : '' }}>Surat Pengantar Mutasi</option>
              <option value="sk_aktif" {{ in_array((string)$jenis, ['sk_aktif', 'aktif']) ? 'selected' : '' }}>Aktif Setelah Cuti</option>
            </optgroup>
            <optgroup label="Seluruh Jenis Surat Resmi">
              @foreach ($jenisSuratList as $j)
                <option value="{{ $j->id }}" {{ (string)$jenis === (string)$j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
              @endforeach
            </optgroup>
          </select>
        </div>

        <div>
          <select name="jurusan" onchange="this.form.submit()" class="w-full h-11 px-3 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
            <option value="">Semua Jurusan</option>
            @foreach ($prodiList as $p)
              <option value="{{ $p->nama }}" {{ $jurusan === $p->nama ? 'selected' : '' }}>{{ $p->nama }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <input type="hidden" name="periode" value="{{ $periode }}">
          <button type="submit" class="w-full h-11 inline-flex items-center justify-center gap-2 px-4 text-xs font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
            <x-icon name="search" :size="14" /> Terapkan Filter
          </button>
        </div>
      </div>

      {{-- Periode Shortcuts --}}
      <div class="flex items-center gap-2 pt-3 border-t border-slate-100 dark:border-slate-800/80 mt-4 flex-wrap text-xs">
        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[11px] mr-1">Filter Periode:</span>
        <a href="{{ request()->fullUrlWithQuery(['periode' => '', 'page' => 1]) }}"
           class="px-3 py-1.5 rounded-lg font-semibold transition-all active:scale-[0.97] {{ $periode === '' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          Semua Waktu
        </a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'hari_ini', 'page' => 1]) }}"
           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold transition-all active:scale-[0.97] {{ $periode === 'hari_ini' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          <x-icon name="clock" :size="12" /> Hari Ini
        </a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'bulan_ini', 'page' => 1]) }}"
           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold transition-all active:scale-[0.97] {{ $periode === 'bulan_ini' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          <x-icon name="history" :size="12" /> Bulan Ini
        </a>
      </div>
    </form>
  </div>

  {{-- Table Card with Shimmer Effect --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 400)" 
       class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden w-full">
    
    {{-- Skeleton Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4">
      @for ($i = 0; $i < 5; $i++)
        <div class="flex items-center justify-between gap-4 py-2 border-b border-slate-100 dark:border-slate-800">
          <div class="space-y-2 flex-1">
            <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded animate-shimmer w-1/3"></div>
            <div class="h-3 bg-slate-100 dark:bg-slate-800/60 rounded animate-shimmer w-1/2"></div>
          </div>
          <div class="h-8 w-28 bg-slate-200 dark:bg-slate-800 rounded-lg animate-shimmer"></div>
        </div>
      @endfor
    </div>

    <div x-show="!loading" x-cloak>
      @if ($rows->isEmpty())
        <div class="p-12 text-center">
          <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mx-auto mb-3">
            <x-icon name="file" :size="24" />
          </div>
          <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Belum Ada Surat Diterbitkan</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
            Coba sesuaikan kata kunci atau filter pencarian. Surat yang telah disetujui akan otomatis muncul di sini.
          </p>
        </div>
      @else
        {{-- Desktop Table (Fit 100% Pas Tanpa Geser Horizontal) --}}
        <div class="hidden md:block w-full overflow-hidden">
          <table class="w-full text-left text-xs border-collapse">
            <thead>
              <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                <th class="py-3 px-3 w-10 text-center">No</th>
                <th class="py-3 px-3">Nomor Surat Resmi</th>
                <th class="py-3 px-3">Penerima (Mahasiswa)</th>
                <th class="py-3 px-3">Jenis Surat</th>
                <th class="py-3 px-3">Tanggal Terbit</th>
                <th class="py-3 px-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              @foreach ($rows as $i => $s)
                <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">
                  <td class="py-3 px-3 text-center font-bold text-slate-400 font-mono">{{ $rows->firstItem() + $i }}</td>
                  
                  {{-- Nomor Surat --}}
                  <td class="py-3 px-3 font-mono font-bold text-slate-900 dark:text-slate-100 whitespace-nowrap">
                    <span class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-400">
                      <x-icon name="file-text" :size="13" />
                      {{ $s->nomor_surat }}
                    </span>
                    <span class="block text-[10px] text-slate-400 font-normal font-sans mt-0.5">Sah &bull; QR Code Aktif</span>
                  </td>

                  {{-- Mahasiswa --}}
                  <td class="py-3 px-3">
                    <span class="font-bold text-slate-900 dark:text-slate-100 block">{{ $s->pengajuan->mahasiswa->nama ?? '-' }}</span>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400 font-mono block">
                      {{ $s->pengajuan->mahasiswa->nim ?? '-' }} &bull; {{ trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $s->pengajuan->mahasiswa->program_studi ?? '-')) }}
                    </span>
                  </td>

                  {{-- Jenis Surat --}}
                  <td class="py-3 px-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                      {{ $s->pengajuan->jenisSurat->nama ?? '-' }}
                    </span>
                  </td>

                  {{-- Tanggal Terbit --}}
                  <td class="py-3 px-3 text-slate-600 dark:text-slate-300 whitespace-nowrap font-medium">
                    {{ $s->tanggal_surat ? $s->tanggal_surat->translatedFormat('d M Y') : ($s->created_at ? $s->created_at->translatedFormat('d M Y') : '-') }}
                  </td>

                  {{-- Aksi --}}
                  <td class="py-3 px-3 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5">
                      <a href="{{ route('admin.surat.show', $s->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 shadow-xs transition active:scale-[0.97]" title="Lihat detail arsip surat keluar">
                        <x-icon name="eye" :size="12" />
                        <span>Detail</span>
                      </a>
                      <a href="{{ route('admin.surat.cetak', $s->pengajuan_id) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition active:scale-[0.97]" title="Cetak / Unduh PDF Surat">
                        <x-icon name="download" :size="12" />
                        <span>Cetak PDF</span>
                      </a>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden divide-y divide-slate-100 dark:divide-slate-800">
          @foreach ($rows as $s)
            <div class="p-4 space-y-2.5">
              <div class="flex items-center justify-between gap-2">
                <span class="font-mono font-bold text-xs text-slate-900 dark:text-slate-100 flex items-center gap-1.5">
                  <x-icon name="file-text" :size="12" class="text-emerald-600" />
                  {{ $s->nomor_surat }}
                </span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800">
                  TERBIT
                </span>
              </div>
              <div>
                <p class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ $s->pengajuan->mahasiswa->nama ?? '-' }}</p>
                <p class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ $s->pengajuan->mahasiswa->nim ?? '-' }} · {{ $s->pengajuan->mahasiswa->program_studi ?? '-' }}</p>
              </div>
              <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                <span>{{ $s->pengajuan->jenisSurat->nama ?? '-' }}</span>
                <span class="font-medium">{{ $s->tanggal_surat ? $s->tanggal_surat->translatedFormat('d F Y') : '-' }}</span>
              </div>
              <div class="flex items-center gap-2 pt-1 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('admin.surat.show', $s->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 text-xs font-semibold rounded-lg text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition active:scale-[0.97]">
                  <x-icon name="eye" :size="12" /> Detail
                </a>
                <a href="{{ route('admin.surat.cetak', $s->pengajuan_id) }}" target="_blank" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 text-xs font-semibold rounded-lg text-white bg-emerald-600 hover:bg-emerald-500 transition active:scale-[0.97]">
                  <x-icon name="download" :size="12" /> Unduh PDF
                </a>
              </div>
            </div>
          @endforeach
        </div>

        {{-- Pagination --}}
        @if ($rows->hasPages())
          <div class="p-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between flex-wrap gap-3 bg-slate-50/40 dark:bg-slate-800/30">
            <div>
              @if ($rows->onFirstPage())
                <span class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-800 cursor-not-allowed">&larr; Sebelumnya</span>
              @else
                <a href="{{ $rows->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all active:scale-[0.97]">&larr; Sebelumnya</a>
              @endif
            </div>

            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }}</span>

            <div>
              @if ($rows->hasMorePages())
                <a href="{{ $rows->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all active:scale-[0.97]">Selanjutnya &rarr;</a>
              @else
                <span class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-800 cursor-not-allowed">Selanjutnya &rarr;</span>
              @endif
            </div>
          </div>
        @endif
      @endif
    </div>
  </div>

</div>
@endsection
