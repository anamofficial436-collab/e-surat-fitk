@extends('layouts.app', ['pageTitle' => 'Surat Diterbitkan'])

@section('content')
<div class="space-y-6" x-data="{ loading: false }">

  {{-- Top Header & Counter --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-2">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="file-text" :size="18" />
        </div>
        Surat Diterbitkan
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Daftar seluruh surat resmi yang telah disetujui, bernomor resmi, dan siap cetak.</p>
    </div>
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs font-bold text-emerald-800 dark:text-emerald-300 shadow-sm">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      Total Terbit: {{ $totalCount }} Surat
    </div>
  </div>

  {{-- Filter Toolbar --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-4">
    <form method="GET" action="{{ route('admin.surat.index') }}" @submit="loading = true">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="relative lg:col-span-1">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 dark:text-slate-500 pointer-events-none">
            <x-icon name="search" :size="15" />
          </span>
          <input type="text" name="q" placeholder="Cari nomor, nama, NIM..." value="{{ $q }}" class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        <div>
          <select name="jenis" onchange="this.form.submit()" class="w-full py-2 px-3 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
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
          <select name="jurusan" onchange="this.form.submit()" class="w-full py-2 px-3 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
            <option value="">Semua Jurusan</option>
            @foreach ($prodiList as $p)
              <option value="{{ $p->nama }}" {{ $jurusan === $p->nama ? 'selected' : '' }}>{{ $p->nama }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <input type="hidden" name="periode" value="{{ $periode }}">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 py-2 px-4 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
            <x-icon name="search" :size="14" /> Terapkan Filter
          </button>
        </div>
      </div>

      {{-- Periode Shortcuts --}}
      <div class="flex items-center gap-2 pt-3 border-t border-slate-100 dark:border-slate-800/80 mt-4 flex-wrap text-xs">
        <span class="text-slate-500 dark:text-slate-400 font-semibold mr-1">Filter Periode:</span>
        <a href="{{ request()->fullUrlWithQuery(['periode' => '', 'page' => 1]) }}"
           class="px-2.5 py-1 rounded-lg font-medium transition {{ $periode === '' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          Semua Waktu
        </a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'hari_ini', 'page' => 1]) }}"
           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg font-medium transition {{ $periode === 'hari_ini' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          <x-icon name="clock" :size="12" /> Hari Ini
        </a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'bulan_ini', 'page' => 1]) }}"
           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg font-medium transition {{ $periode === 'bulan_ini' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          <x-icon name="history" :size="12" /> Bulan Ini
        </a>
      </div>
    </form>
  </div>

  {{-- Table Card --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    
    {{-- Skeleton Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4" style="display:none;">
      @for ($i = 0; $i < 5; $i++)
        <div class="flex items-center justify-between gap-4">
          <div class="space-y-2 flex-1">
            <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded-md animate-pulse w-1/3"></div>
            <div class="h-3 bg-slate-100 dark:bg-slate-800/60 rounded-md animate-pulse w-1/2"></div>
          </div>
          <div class="h-7 w-20 bg-slate-200 dark:bg-slate-800 rounded-lg animate-pulse"></div>
        </div>
      @endfor
    </div>

    <div x-show="!loading">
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
        <div class="hidden md:block overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-semibold border-b border-slate-200 dark:border-slate-800">
              <tr>
                <th class="py-3 px-4 w-12 text-center">No</th>
                <th class="py-3 px-4">Nomor Surat Resmi</th>
                <th class="py-3 px-4">Nama Mahasiswa</th>
                <th class="py-3 px-4">NIM</th>
                <th class="py-3 px-4">Program Studi</th>
                <th class="py-3 px-4">Jenis Surat</th>
                <th class="py-3 px-4">Tanggal Terbit</th>
                <th class="py-3 px-4 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              @foreach ($rows as $i => $s)
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                  <td class="py-3 px-4 text-center text-slate-400 font-mono">{{ $rows->firstItem() + $i }}</td>
                  <td class="py-3 px-4 font-mono font-semibold text-slate-900 dark:text-slate-100">
                    <span class="inline-flex items-center gap-1.5">
                      <x-icon name="file-text" :size="13" class="text-emerald-600 dark:text-emerald-400" />
                      {{ $s->nomor_surat }}
                    </span>
                  </td>
                  <td class="py-3 px-4 font-medium text-slate-900 dark:text-slate-100">
                    {{ $s->pengajuan->mahasiswa->nama ?? '-' }}
                  </td>
                  <td class="py-3 px-4 font-mono text-slate-500 dark:text-slate-400">
                    {{ $s->pengajuan->mahasiswa->nim ?? '-' }}
                  </td>
                  <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
                    {{ $s->pengajuan->mahasiswa->program_studi ?? '-' }}
                  </td>
                  <td class="py-3 px-4">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                      {{ $s->pengajuan->jenisSurat->nama ?? '-' }}
                    </span>
                  </td>
                  <td class="py-3 px-4 text-slate-500 dark:text-slate-400 whitespace-nowrap">
                    {{ $s->tanggal_surat ? $s->tanggal_surat->translatedFormat('d M Y') : ($s->created_at ? $s->created_at->translatedFormat('d M Y') : '-') }}
                  </td>
                  <td class="py-3 px-4 text-right">
                    <div class="inline-flex items-center gap-1.5">
                      <a href="{{ route('admin.pengajuan.show', $s->pengajuan_id) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition active:scale-[0.97]" title="Lihat detail permohonan">
                        <x-icon name="eye" :size="12" /> Detail
                      </a>
                      <a href="{{ route('admin.surat.cetak', $s->pengajuan_id) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition active:scale-[0.97]" title="Cetak / Unduh PDF Surat">
                        <x-icon name="download" :size="12" /> Cetak PDF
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
                <span class="font-mono font-bold text-xs text-slate-900 dark:text-slate-100">{{ $s->nomor_surat }}</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/50 dark:text-emerald-300 dark:border-emerald-800">
                  TERBIT
                </span>
              </div>
              <div>
                <p class="text-xs font-semibold text-slate-900 dark:text-slate-100">{{ $s->pengajuan->mahasiswa->nama ?? '-' }}</p>
                <p class="text-[11px] font-mono text-slate-500 dark:text-slate-400">{{ $s->pengajuan->mahasiswa->nim ?? '-' }} · {{ $s->pengajuan->mahasiswa->program_studi ?? '-' }}</p>
              </div>
              <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                <span>{{ $s->pengajuan->jenisSurat->nama ?? '-' }}</span>
                <span>{{ $s->tanggal_surat ? $s->tanggal_surat->translatedFormat('d M Y') : '-' }}</span>
              </div>
              <div class="flex items-center gap-2 pt-1">
                <a href="{{ route('admin.pengajuan.show', $s->pengajuan_id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 text-xs font-semibold rounded-lg text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]">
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
          <div class="p-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
            @if ($rows->onFirstPage())
              <span class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 text-slate-400 opacity-50 cursor-not-allowed">&larr; Sebelumnya</span>
            @else
              <a href="{{ $rows->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">&larr; Sebelumnya</a>
            @endif

            <span class="text-slate-500 dark:text-slate-400 font-medium">Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }}</span>

            @if ($rows->hasMorePages())
              <a href="{{ $rows->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">Selanjutnya &rarr;</a>
            @else
              <span class="px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 text-slate-400 opacity-50 cursor-not-allowed">Selanjutnya &rarr;</span>
            @endif
          </div>
        @endif
      @endif
    </div>
  </div>

</div>
@endsection
