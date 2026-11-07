@extends('layouts.app', ['pageTitle' => 'Jenis Surat'])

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

<div class="space-y-6" x-data="{ loading: false }">

  {{-- Top Header --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-2">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="file" :size="18" />
        </div>
        Kelola Jenis Surat &amp; Draf Prasyarat SK
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Atur naskah surat (Word editor), alur draf prasyarat SK/validasi, persyaratan berkas, dan format cetak dokumen resmi Dekanat FITK.
      </p>
    </div>
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs font-bold text-emerald-800 dark:text-emerald-300 shadow-sm">
      <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
      Total Jenis: {{ $jenisSuratList->count() }} Surat
    </div>
  </div>

  {{-- Card Table --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
      <span class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
        <x-icon name="inbox" :size="16" class="text-emerald-600 dark:text-emerald-400" />
        Daftar Jenis Surat
      </span>
    </div>

    <div class="hidden md:block overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-semibold border-b border-slate-200 dark:border-slate-800">
          <tr>
            <th class="py-3 px-4">Nama Surat</th>
            <th class="py-3 px-4">Layout</th>
            <th class="py-3 px-4">Format Nomor Surat</th>
            <th class="py-3 px-4">Draf Prasyarat SK</th>
            <th class="py-3 px-4">Kategori</th>
            <th class="py-3 px-4">Persyaratan</th>
            <th class="py-3 px-4">Pengajuan</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @foreach ($jenisSuratList as $j)
            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
              <td class="py-3 px-4 font-semibold text-slate-900 dark:text-slate-100">
                {{ $j->nama }}
              </td>
              <td class="py-3 px-4 text-slate-500 dark:text-slate-400">
                {{ $layoutOptions[$j->layout_surat] ?? $j->layout_surat }}
              </td>
              <td class="py-3 px-4">
                <code class="text-[11px] bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 px-2 py-0.5 rounded font-mono border border-slate-200 dark:border-slate-700">
                  {{ $j->format_nomor ?: config('surat.format_nomor_default') }}
                </code>
              </td>
              <td class="py-3 px-4">
                @if ($j->requiresApproval())
                  <div class="inline-flex flex-col gap-1">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800">
                      <x-icon name="check-circle" :size="10" /> Terintegrasi
                    </span>
                    <span class="text-[10px] text-slate-400 dark:text-slate-500">
                      PA &rarr; Kajur <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Stub API</span> &rarr; Dekan
                    </span>
                  </div>
                @else
                  <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700">
                    Penerbitan Langsung
                  </span>
                @endif
              </td>
              <td class="py-3 px-4 text-slate-500 dark:text-slate-400">
                {{ $j->kategori === 'KELOMPOK' ? 'Kelompok' : 'Perorangan' }}
              </td>
              <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
                {{ $j->persyaratan_count }} berkas
              </td>
              <td class="py-3 px-4 text-slate-600 dark:text-slate-300 font-mono">
                {{ $j->pengajuan_count }}
              </td>
              <td class="py-3 px-4">
                <span class="badge {{ $j->aktif ? 'badge-disetujui' : 'badge-diajukan' }}">
                  {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="py-3 px-4 text-right">
                <div class="inline-flex items-center gap-1.5 justify-end">
                  <a href="{{ route('admin.jenis-surat.persyaratan', $j->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition active:scale-[0.97]" title="Kelola Berkas Persyaratan">
                    <x-icon name="image" :size="12" /> Persyaratan
                  </a>
                  <a href="{{ route('admin.jenis-surat.edit', $j->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition active:scale-[0.97]" title="Edit Redaksional Teks Surat Lengkap (Word Editor)">
                    <x-icon name="pencil" :size="12" /> Word Editor
                  </a>
                  <form method="POST" action="{{ route('admin.jenis-surat.toggle', $j->id) }}" class="inline m-0">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-2 py-1.5 rounded-lg text-xs font-semibold transition active:scale-[0.97] {{ $j->aktif ? 'text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60' : 'text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800' }}" title="{{ $j->aktif ? 'Nonaktifkan' : 'Aktifkan kembali' }}">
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
        <div class="p-4 space-y-2.5">
          <div class="flex items-center justify-between gap-2">
            <span class="font-bold text-xs text-slate-900 dark:text-slate-100">{{ $j->nama }}</span>
            <span class="badge {{ $j->aktif ? 'badge-disetujui' : 'badge-diajukan' }}">
              {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
            </span>
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $layoutOptions[$j->layout_surat] ?? $j->layout_surat }}</p>
          <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <span>{{ $j->persyaratan_count }} berkas persyaratan</span>
            <span>{{ $j->pengajuan_count }} pengajuan</span>
          </div>
          <div class="flex items-center gap-2 pt-1">
            <a href="{{ route('admin.jenis-surat.persyaratan', $j->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 text-xs font-semibold rounded-lg text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]">
              <x-icon name="image" :size="12" /> Berkas
            </a>
            <a href="{{ route('admin.jenis-surat.edit', $j->id) }}" class="flex-1 inline-flex items-center justify-center gap-1 py-1.5 text-xs font-semibold rounded-lg text-white bg-emerald-600 hover:bg-emerald-500 transition active:scale-[0.97]">
              <x-icon name="pencil" :size="12" /> Editor
            </a>
          </div>
        </div>
      @endforeach
    </div>

  </div>

</div>
@endsection
