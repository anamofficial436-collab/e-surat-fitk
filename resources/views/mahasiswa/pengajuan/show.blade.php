@extends('layouts.app', ['pageTitle' => 'Detail Pengajuan'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
  {{-- Header with Number & Status --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80">
    <div>
      <div class="flex items-center gap-3 flex-wrap">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
          {{ $pengajuan->nomor_pengajuan }}
        </h1>
        <span class="badge {{ $pengajuan->status_badge_class }} text-xs font-bold px-3 py-1 rounded-full">
          {{ $pengajuan->status_label }}
        </span>
      </div>
      <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
        {{ $pengajuan->jenisSurat->nama ?? '-' }} &bull; Diajukan pada {{ $pengajuan->created_at->translatedFormat('j F Y') }}
      </p>
    </div>

    <div class="flex items-center gap-2">
      <a href="{{ route('mahasiswa.pengajuan.index') }}" 
         class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-all active:scale-[0.97]">
        &larr; <span>Kembali ke Daftar</span>
      </a>
    </div>
  </div>

  {{-- Revisi Banner --}}
  @if ($pengajuan->status === 'PERLU_REVISI' && $revisiAktif)
    <div class="rounded-2xl p-5 bg-gradient-to-r from-amber-50 to-orange-50/80 border border-amber-200 text-amber-900 shadow-sm space-y-3">
      <div class="flex items-center justify-between flex-wrap gap-2">
        <div class="flex items-center gap-2 font-black text-amber-800 text-sm tracking-tight">
          <x-icon name="alert" :size="20" />
          <span>Pengajuan Memerlukan Perbaikan ({{ $revisiAktif->tipe_label }})</span>
        </div>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $revisiAktif->tipe_badge_class }}">
          {{ $revisiAktif->tipe_label }}
        </span>
      </div>
      <p class="text-xs sm:text-sm bg-white/80 p-3.5 rounded-xl border border-amber-200/70 text-slate-800 leading-relaxed">
        <strong>Catatan Admin / Verifikator:</strong> {{ $revisiAktif->catatan }}
      </p>
      <div class="pt-1">
        <a href="{{ route('mahasiswa.pengajuan.revisi', $pengajuan->id) }}" 
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md transition-all active:scale-[0.97]">
          <x-icon name="edit" :size="15" />
          <span>Perbaiki Pengajuan Sekarang</span>
        </a>
      </div>
    </div>
  @endif

  {{-- Surat Selesai Diterbitkan Banner --}}
  @if ($pengajuan->surat)
    <div class="rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50 to-emerald-50/80 border border-emerald-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
          <x-icon name="check-circle" :size="20" />
        </div>
        <div>
          <h3 class="font-bold text-slate-900 text-sm">Surat Resmi Telah Diterbitkan!</h3>
          <p class="text-xs text-slate-600 mt-0.5">
            Nomor: <strong class="text-emerald-800">{{ $pengajuan->surat->nomor_surat }}</strong> &bull; {{ $pengajuan->surat->tanggal_surat->translatedFormat('j F Y') }}
          </p>
        </div>
      </div>
      <a href="{{ route('surat.cetak', $pengajuan->id) }}" target="_blank" 
         class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md transition-all active:scale-[0.97]">
        <x-icon name="download" :size="15" />
        <span>Cetak / Unduh PDF</span>
      </a>
    </div>
  @endif

  {{-- 2 Columns Grid: Data Pengajuan & Timeline --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
      {{-- Data Pengajuan Card --}}
      <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 px-6 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
          <x-icon name="file" :size="17" />
          <h3 class="font-bold text-slate-800 text-sm">Informasi Permohonan</h3>
        </div>
        <div class="p-6">
          <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5 text-xs">
            <div>
              <dt class="text-slate-400 font-semibold uppercase tracking-wider text-[11px]">Nama Mahasiswa</dt>
              <dd class="text-slate-900 font-bold text-sm mt-0.5">{{ $pengajuan->mahasiswa->nama ?? '-' }}</dd>
            </div>
            <div>
              <dt class="text-slate-400 font-semibold uppercase tracking-wider text-[11px]">NIM</dt>
              <dd class="text-slate-900 font-bold text-sm mt-0.5">{{ $pengajuan->mahasiswa->nim ?? '-' }}</dd>
            </div>
            @if ($pengajuan->tujuan_surat)
              <div class="sm:col-span-2">
                <dt class="text-slate-400 font-semibold uppercase tracking-wider text-[11px]">Ditujukan Kepada</dt>
                <dd class="text-slate-900 font-bold mt-0.5">{{ $pengajuan->tujuan_surat }}</dd>
              </div>
            @endif
            @if ($pengajuan->keperluan)
              <div class="sm:col-span-2">
                <dt class="text-slate-400 font-semibold uppercase tracking-wider text-[11px]">Keperluan</dt>
                <dd class="text-slate-800 font-medium mt-0.5">{{ $pengajuan->keperluan }}</dd>
              </div>
            @endif
            @if ($pengajuan->keterangan)
              <div class="sm:col-span-2">
                <dt class="text-slate-400 font-semibold uppercase tracking-wider text-[11px]">Keterangan</dt>
                <dd class="text-slate-800 font-medium mt-0.5">{{ $pengajuan->keterangan }}</dd>
              </div>
            @endif
            @foreach ($pengajuan->field_tambahan_terisi as $label => $value)
              <div class="sm:col-span-2">
                <dt class="text-slate-400 font-semibold uppercase tracking-wider text-[11px]">{{ $label }}</dt>
                <dd class="text-slate-800 font-medium mt-0.5">{{ $value }}</dd>
              </div>
            @endforeach
          </dl>
        </div>
      </div>

      {{-- Anggota Kelompok --}}
      @if ($pengajuan->anggota->isNotEmpty())
        <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
          <div class="p-4 px-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div class="flex items-center gap-2">
              <x-icon name="users" :size="17" />
              <h3 class="font-bold text-slate-800 text-sm">Anggota Kelompok</h3>
            </div>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800">
              {{ $pengajuan->anggota->count() }} Anggota
            </span>
          </div>
          <div class="table-responsive">
            <table class="w-full text-left text-xs border-collapse">
              <thead>
                <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                  <th class="py-2.5 px-4 w-12 text-center">No</th>
                  <th class="py-2.5 px-4">Nama Mahasiswa</th>
                  <th class="py-2.5 px-4">NIM</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @foreach ($pengajuan->anggota as $i => $a)
                  <tr>
                    <td class="py-2.5 px-4 text-center text-slate-400 font-semibold">{{ $i + 1 }}</td>
                    <td class="py-2.5 px-4 font-bold text-slate-800">{{ $a->nama }}</td>
                    <td class="py-2.5 px-4 text-slate-600">{{ $a->nim }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif

      {{-- Berkas Card --}}
      <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 px-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <x-icon name="image" :size="17" />
            <h3 class="font-bold text-slate-800 text-sm">Berkas Lampiran</h3>
          </div>
          <span class="text-xs text-slate-500 font-medium">{{ $pengajuan->berkas->count() }} Berkas</span>
        </div>
        <div class="p-6">
          @if ($pengajuan->berkas->isEmpty())
            <p class="text-xs text-slate-400 italic">Belum ada berkas lampiran.</p>
          @else
            <div class="space-y-3">
              @foreach ($pengajuan->berkas as $b)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl border border-slate-200/80 hover:border-slate-300 transition-colors bg-white">
                  <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center flex-shrink-0">
                      <x-icon name="file" :size="18" />
                    </div>
                    <div class="min-w-0">
                      @if ($b->label)
                        <span class="text-[11px] font-bold text-emerald-700 block truncate">{{ $b->label }}</span>
                      @endif
                      <p class="text-xs font-bold text-slate-800 truncate">{{ $b->nama_file }}</p>
                      <p class="text-[11px] text-slate-400 mt-0.5">{{ $b->ukuran_formatted }}</p>
                    </div>
                  </div>

                  <a href="{{ route('berkas.show', $b->id) }}" target="_blank" 
                     class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-50 border border-slate-200 hover:bg-slate-100 transition-all active:scale-[0.97] self-start sm:self-center">
                    <x-icon name="eye" :size="13" />
                    <span>Lihat Berkas</span>
                  </a>
                </div>
              @endforeach
            </div>
          @endif

          @php
            $namaSurat = strtolower($pengajuan->jenisSurat->nama ?? '');
            $isPersetujuan = str_contains($namaSurat, 'cuti') || str_contains($namaSurat, 'aktif') || str_contains($namaSurat, 'mutasi');
          @endphp

          @if ($isPersetujuan && $pengajuan->status !== 'SELESAI')
            <div class="mt-5 p-4 rounded-xl bg-teal-50/70 border border-dashed border-teal-300 space-y-2.5">
              <div class="flex items-center gap-2 text-teal-800 font-bold text-xs">
                <x-icon name="check-circle" :size="16" />
                <span>Unggah Dokumen Otorisasi DocuSign UIN SSC</span>
              </div>
              <p class="text-xs text-teal-700 leading-relaxed">
                Sudah menyelesaikan otorisasi TTD digital di DocuSign UIN SSC? Unggah file PDF bertanda tangan di sini:
              </p>
              <form action="{{ route('letter-request.reupload', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2.5 items-stretch sm:items-center pt-1">
                @csrf
                <input type="file" name="berkas_docusign" accept="application/pdf" required 
                       class="text-xs flex-1 p-2 border border-slate-200 rounded-xl bg-white focus:outline-none focus:ring-1 focus:ring-teal-500">
                <button type="submit" 
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-teal-700 hover:bg-teal-800 shadow-sm transition-all active:scale-[0.97]">
                  <x-icon name="upload" :size="13" />
                  <span>Unggah Berkas PDF</span>
                </button>
              </form>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Right Sidebar: Timeline Card --}}
    <div class="space-y-6">
      <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm p-6">
        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
          <x-icon name="history" :size="17" />
          <h3 class="font-bold text-slate-800 text-sm">Linimasa Pengajuan</h3>
        </div>
        <x-timeline :status="$pengajuan->status" />
      </div>
    </div>
  </div>
</div>
@endsection
