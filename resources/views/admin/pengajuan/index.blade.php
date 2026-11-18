@extends('layouts.app', ['pageTitle' => 'Pengajuan Masuk'])

@section('content')
@php
  $statusLabels = config('surat.status_label', []);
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

<div class="space-y-6">
  {{-- Header & Sub-Category Tabs --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <h1 class="text-2xl font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
        {{ $kategori === 'persetujuan' ? 'Arsip Draf Prasyarat SK (DocuSign)' : 'Daftar Pengajuan Masuk' }}
      </h1>
      <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
        {{ $kategori === 'persetujuan' ? 'Daftar permohonan draf prasyarat SK mahasiswa sebagai syarat awal penerbitan SK' : 'Daftar seluruh permohonan surat masuk yang perlu diproses, diverifikasi, dan diterbitkan' }}
      </p>
    </div>

    <div class="flex items-center gap-2 self-start sm:self-center">
      <a href="{{ route('admin.pengajuan.index', array_merge(request()->except(['kategori', 'page']), [])) }}"
         class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold transition-all active:scale-[0.97] {{ $kategori !== 'persetujuan' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
        Semua Pengajuan
      </a>
      <a href="{{ route('admin.pengajuan.index', array_merge(request()->except(['page']), ['kategori' => 'persetujuan'])) }}"
         class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition-all active:scale-[0.97] {{ $kategori === 'persetujuan' ? 'bg-emerald-600 text-white shadow-sm' : 'text-emerald-800 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100 dark:hover:bg-emerald-900' }}">
        <x-icon name="file-text" :size="13" />
        <span>Draf Prasyarat SK (Syarat SK)</span>
      </a>
    </div>
  </div>

  {{-- Filter Toolbar Card --}}
  <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 shadow-sm space-y-4">
    <form method="GET" action="{{ route('admin.pengajuan.index') }}" id="filterForm">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        {{-- Search Input --}}
        <div class="relative lg:col-span-2">
          <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
            <x-icon name="search" :size="16" />
          </span>
          <input type="text" name="q" placeholder="Cari nomor, nama, atau NIM..." value="{{ $q }}" 
                 class="w-full h-11 pl-10 pr-4 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
        </div>

        {{-- Status Filter --}}
        <div>
          <select name="status" class="w-full h-11 px-3 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
            <option value="">Semua Status</option>
            <option value="DIAJUKAN_DIPROSES" {{ in_array($status, ['DIAJUKAN_DIPROSES', 'DIAJUKAN', 'SEDANG_DIVERIFIKASI']) ? 'selected' : '' }}>Diajukan / Diproses</option>
            <option value="PERLU_REVISI" {{ $status === 'PERLU_REVISI' ? 'selected' : '' }}>Perlu Revisi</option>
            <option value="DISETUJUI" {{ $status === 'DISETUJUI' ? 'selected' : '' }}>Disetujui</option>
          </select>
        </div>

        {{-- Jenis Surat Filter --}}
        <div>
          <select name="jenis" class="w-full h-11 px-3 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
            <option value="">Semua Jenis Surat</option>
            @foreach ($jenisSuratList as $j)
              <option value="{{ $j->id }}" {{ (string)$jenis === (string)$j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
            @endforeach
          </select>
        </div>

        {{-- Jurusan Filter --}}
        <div class="flex gap-2">
          <select name="jurusan" class="flex-1 h-11 px-3 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 transition-all">
            <option value="">Semua Jurusan</option>
            @foreach ($prodiList as $p)
              <option value="{{ $p->nama }}" {{ $jurusan === $p->nama ? 'selected' : '' }}>{{ $p->nama }}</option>
            @endforeach
          </select>
          <button type="submit" class="h-11 px-4 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition-all active:scale-[0.97] flex items-center gap-1.5 flex-shrink-0">
            <x-icon name="search" :size="14" />
            <span class="hidden sm:inline">Cari</span>
          </button>
        </div>

        <input type="hidden" name="periode" value="{{ $periode }}">
        @if ($kategori)
          <input type="hidden" name="kategori" value="{{ $kategori }}">
        @endif
      </div>

      {{-- Periode Shortcuts --}}
      <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex-wrap text-xs">
        <span class="text-slate-400 dark:text-slate-500 font-bold uppercase tracking-wider text-[11px] mr-1">Filter Periode:</span>
        <a href="{{ request()->fullUrlWithQuery(['periode' => '', 'page' => 1]) }}"
           class="px-3 py-1.5 rounded-lg font-semibold transition-all active:scale-[0.97] {{ $periode === '' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          Semua Waktu
        </a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'hari_ini', 'page' => 1]) }}"
           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold transition-all active:scale-[0.97] {{ $periode === 'hari_ini' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          <x-icon name="clock" :size="12" />
          <span>Hari Ini</span>
        </a>
        <a href="{{ request()->fullUrlWithQuery(['periode' => 'bulan_ini', 'page' => 1]) }}"
           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg font-semibold transition-all active:scale-[0.97] {{ $periode === 'bulan_ini' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
          <x-icon name="history" :size="12" />
          <span>Bulan Ini</span>
        </a>
      </div>
    </form>
  </div>

  {{-- Table Card with Alpine.js Shimmer Loader --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 500)" class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    {{-- Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4">
      <div class="grid grid-cols-6 gap-4 py-3 border-b border-slate-100 dark:border-slate-800">
        <div class="h-4 rounded animate-shimmer col-span-2"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
      </div>
      <div class="grid grid-cols-6 gap-4 py-3 border-b border-slate-100 dark:border-slate-800">
        <div class="h-4 rounded animate-shimmer col-span-2"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
        <div class="h-4 rounded animate-shimmer"></div>
      </div>
    </div>

    {{-- Content --}}
    <div x-show="!loading" x-cloak>
      @if ($rows->isEmpty())
        <div class="text-center py-16 px-6">
          <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-center mx-auto text-slate-400 mb-3 shadow-inner">
            <x-icon name="inbox" :size="28" />
          </div>
          <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">Tidak ada pengajuan ditemukan</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1">Coba sesuaikan kata kunci pencarian atau ubah filter status di atas.</p>
        </div>
      @else
        {{-- Desktop Table (Fit 100% Pas Tanpa Geser Horizontal) --}}
        <div class="hidden md:block w-full overflow-hidden">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                <th class="py-3 px-3 w-10 text-center">No</th>
                <th class="py-3 px-3">No. Pengajuan</th>
                <th class="py-3 px-3">Mahasiswa</th>
                <th class="py-3 px-3">Jurusan</th>
                <th class="py-3 px-3">Jenis Surat</th>
                <th class="py-3 px-3">Tanggal</th>
                <th class="py-3 px-3">Status</th>
                <th class="py-3 px-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              @foreach ($rows as $i => $p)
                @php
                  $cleanProdi = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $p->mahasiswa->program_studi ?? '-'));
                @endphp
                <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition-colors">
                  <td class="py-3 px-3 text-center font-bold text-slate-400">{{ $rows->firstItem() + $i }}</td>
                  <td class="py-3 px-3 font-bold text-slate-900 dark:text-slate-100 font-mono text-[11px] whitespace-nowrap">{{ $p->nomor_pengajuan }}</td>
                  <td class="py-3 px-3">
                    <span class="font-bold text-slate-900 dark:text-slate-100 block">{{ $p->mahasiswa->nama ?? '-' }}</span>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400 font-mono block">{{ $p->mahasiswa->nim ?? '-' }}</span>
                  </td>
                  <td class="py-3 px-3">
                    <span class="text-slate-600 dark:text-slate-400 block truncate max-w-[140px]" title="{{ $p->mahasiswa->program_studi ?? '-' }}">{{ $cleanProdi }}</span>
                  </td>
                  <td class="py-3 px-3">
                    <span class="font-semibold text-slate-800 dark:text-slate-200 block">{{ $p->jenisSurat->nama ?? '-' }}</span>
                    @if ($p->isLembarPersetujuan())
                      <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 mt-0.5">
                        Draf Prasyarat SK
                      </span>
                    @endif
                  </td>
                  <td class="py-3 px-3 text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                  <td class="py-3 px-3 whitespace-nowrap">
                    <span class="badge {{ $p->status_badge_class }} text-[11px] font-semibold px-2 py-0.5 rounded-full">
                      {{ $p->status_label }}
                    </span>
                  </td>
                  <td class="py-3 px-3 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1.5">
                      <a href="{{ route('admin.pengajuan.show', $p->id) }}" 
                         class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 shadow-xs transition-all active:scale-[0.97]"
                         title="Buka form verifikasi pengajuan">
                        <span>Detail</span>
                        <x-icon name="arrow-right" :size="12" />
                      </a>
                      @if (!in_array($p->status, ['DISETUJUI', 'PENOMORAN', 'SELESAI']))
                        <button type="button" 
                                onclick="confirmHapusPengajuan('{{ route('admin.pengajuan.destroy', $p->id) }}', '{{ $p->nomor_pengajuan }}', '{{ addslashes($p->mahasiswa->nama ?? 'Mahasiswa') }}')"
                                class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-800 hover:bg-rose-100 dark:hover:bg-rose-900 transition-all active:scale-[0.97]"
                                title="Hapus pengajuan yang salah / keliru">
                          <x-icon name="trash" :size="12" />
                          <span>Hapus</span>
                        </button>
                      @endif
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="divide-y divide-slate-100 dark:divide-slate-800 md:hidden">
          @foreach ($rows as $p)
            <div class="p-4 flex flex-col gap-2 hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition-colors">
              <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-xs font-mono text-slate-800 dark:text-slate-200">{{ $p->nomor_pengajuan }}</span>
                <span class="badge {{ $p->status_badge_class }} text-[11px] px-2 py-0.5 rounded-full">{{ $p->status_label }}</span>
              </div>
              <p class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ $p->mahasiswa->nama ?? '-' }} &bull; {{ $p->mahasiswa->nim ?? '-' }}</p>
              <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $p->mahasiswa->program_studi ?? '-' }}</p>
              <p class="text-[11px] text-slate-500 dark:text-slate-400">
                {{ $p->jenisSurat->nama ?? '-' }} &bull; {{ $p->created_at->translatedFormat('j F Y') }}
                @if ($p->isLembarPersetujuan())
                  <span class="text-emerald-700 dark:text-emerald-400 font-bold">(Draf Prasyarat SK)</span>
                @endif
              </p>
              <div class="flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-800">
                <a href="{{ route('admin.pengajuan.show', $p->id) }}" 
                   class="flex-1 inline-flex items-center justify-center gap-1.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition active:scale-[0.97]">
                  <x-icon name="eye" :size="12" />
                  <span>Detail &amp; Verifikasi</span>
                </a>
                @if (!in_array($p->status, ['DISETUJUI', 'PENOMORAN', 'SELESAI']))
                  <button type="button" 
                          onclick="confirmHapusPengajuan('{{ route('admin.pengajuan.destroy', $p->id) }}', '{{ $p->nomor_pengajuan }}', '{{ addslashes($p->mahasiswa->nama ?? 'Mahasiswa') }}')"
                          class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-950/60 border border-rose-200 dark:border-rose-900/60 hover:bg-rose-100 dark:hover:bg-rose-900 transition active:scale-[0.97]">
                    <x-icon name="trash" :size="12" />
                    <span>Hapus</span>
                  </button>
                @endif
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

{{-- Modal Konfirmasi Hapus Pengajuan --}}
<div class="modal-overlay-custom" id="modalHapusPengajuan" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px); align-items:center; justify-content:center; padding:16px;">
  <div class="modal-box-custom" style="background:#fff; border-radius:18px; max-width:440px; width:100%; padding:24px; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
    <div class="w-12 h-12 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4 border border-rose-200 dark:border-rose-800">
      <x-icon name="trash" :size="22" />
    </div>
    <h3 class="text-base font-bold text-slate-900 dark:text-slate-100">Hapus Pengajuan Surat?</h3>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
      Apakah Anda yakin ingin menghapus berkas pengajuan <strong id="hapusNomorPengajuan" class="text-slate-800 dark:text-slate-200"></strong> atas nama <strong id="hapusNamaMahasiswa" class="text-slate-800 dark:text-slate-200"></strong>?
    </p>
    <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-2 bg-rose-50 dark:bg-rose-950/40 p-2.5 rounded-xl border border-rose-200/60">
      Tindakan ini permanen. Seluruh data berkas dan riwayat log pengajuan ini akan dihapus dari sistem. Mahasiswa dapat mengajukan ulang jika diperlukan.
    </p>

    <form method="POST" id="formHapusPengajuan" action="" class="mt-5 flex items-center justify-end gap-2.5">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeModalHapusPengajuan()" 
              class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 transition active:scale-[0.97]">
        Batal
      </button>
      <button type="submit" 
              class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition active:scale-[0.97]">
        Ya, Hapus Pengajuan
      </button>
    </form>
  </div>
</div>

<script>
  function confirmHapusPengajuan(actionUrl, nomor, nama) {
    document.getElementById('formHapusPengajuan').action = actionUrl;
    document.getElementById('hapusNomorPengajuan').textContent = nomor;
    document.getElementById('hapusNamaMahasiswa').textContent = nama;
    const modal = document.getElementById('modalHapusPengajuan');
    modal.style.display = 'flex';
  }

  function closeModalHapusPengajuan() {
    document.getElementById('modalHapusPengajuan').style.display = 'none';
  }
</script>
@endsection
