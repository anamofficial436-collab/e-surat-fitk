@extends('layouts.app', ['pageTitle' => 'Detail Surat Diterbitkan — ' . $surat->nomor_surat])

@section('content')
@php
  $mhs = $pengajuan->mahasiswa;
  $token = $surat->token ?: $surat->qr_code_hash ?: $surat->qr_kode;
  $pejabatNama = $pejabatConfig['nama'] ?? ($surat->pejabat->nama ?? 'Dr. H. Saifuddin, M.Ag');
  $pejabatNip  = $pejabatConfig['nip']  ?? ($surat->pejabat->nip ?? '197201072003121001');
  $pejabatJabatan = $pejabatConfig['jabatan'] ?? 'Dekan';
@endphp

<div class="space-y-6 animate-fade-in">

  {{-- Breadcrumb & Back --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <a href="{{ route('admin.surat.index') }}" 
         class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:text-emerald-800 dark:hover:text-emerald-300 transition-colors mb-2">
        <x-icon name="arrow-left" :size="13" />
        <span>Kembali ke Daftar Surat Diterbitkan</span>
      </a>
      <div class="flex items-center gap-2.5 flex-wrap">
        <h1 class="text-2xl font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
          {{ $surat->nomor_surat }}
        </h1>
        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800">
          <x-icon name="check-circle" :size="12" />
          <span>TERBIT &amp; RESMI</span>
        </span>
      </div>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Arsip Surat Keluar Resmi Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon.
      </p>
    </div>

    {{-- Action Buttons --}}
    <div class="flex items-center gap-2.5 flex-wrap">
      <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}" 
         class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition shadow-xs active:scale-[0.97]"
         title="Buka form verifikasi pengajuan awal">
        <x-icon name="file-text" :size="14" />
        <span>Lihat Berkas Pengajuan</span>
      </a>
      <a href="{{ route('admin.surat.cetak', $pengajuan->id) }}" target="_blank" rel="noopener noreferrer"
         class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm hover:shadow-md transition active:scale-[0.97]">
        <x-icon name="download" :size="14" />
        <span>Cetak / Unduh PDF</span>
      </a>
    </div>
  </div>

  {{-- Main Layout Grid --}}
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Left 2 Columns: Document & Applicant Details --}}
    <div class="lg:col-span-2 space-y-6">

      {{-- Card 1: Data Resmi Surat Keluar --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
          <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center border border-emerald-200/80 dark:border-emerald-800">
            <x-icon name="file-text" :size="20" />
          </div>
          <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">Informasi Dokumen Resmi</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Atribut penomoran dan pengesahan surat keluar</p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-1">Nomor Surat Resmi</span>
            <span class="text-sm font-bold font-mono text-slate-900 dark:text-slate-100">{{ $surat->nomor_surat }}</span>
          </div>

          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-1">Jenis Surat</span>
            <span class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $pengajuan->jenisSurat->nama ?? '-' }}</span>
          </div>

          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-1">Tanggal Penetapan / Terbit</span>
            <span class="text-sm font-semibold text-slate-900 dark:text-slate-100">
              {{ $surat->tanggal_surat ? $surat->tanggal_surat->translatedFormat('d F Y') : '-' }}
            </span>
          </div>

          <div class="p-3.5 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-1">Pejabat Penandatangan</span>
            <span class="text-sm font-bold text-slate-900 dark:text-slate-100">{{ $pejabatNama }}</span>
            <span class="text-[11px] text-slate-500 dark:text-slate-400 block font-mono">NIP. {{ $pejabatNip }} ({{ $pejabatJabatan }})</span>
          </div>
        </div>
      </div>

      {{-- Card 2: Data Mahasiswa & Surat --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
          <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-400 flex items-center justify-center border border-blue-200/80 dark:border-blue-800">
            <x-icon name="user" :size="20" />
          </div>
          <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">Data Pemohon (Mahasiswa)</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Identitas mahasiswa yang tercantum pada surat resmi</p>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
          <div>
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Nama Lengkap</span>
            <span class="font-bold text-slate-900 dark:text-slate-100 text-sm">{{ $mhs->nama_lengkap ?? $mhs->nama ?? '-' }}</span>
          </div>

          <div>
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Nomor Induk Mahasiswa (NIM)</span>
            <span class="font-mono font-bold text-slate-900 dark:text-slate-100 text-sm">{{ $mhs->nim ?? '-' }}</span>
          </div>

          <div>
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Program Studi</span>
            <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $mhs->prodi->nama_prodi ?? $mhs->program_studi ?? '-' }}</span>
          </div>

          <div>
            <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Semester / Tahun Akademik</span>
            <span class="font-semibold text-slate-800 dark:text-slate-200">
              Semester {{ $pengajuan->semester ?? $mhs->semester ?? '-' }}
            </span>
          </div>

          @if ($pengajuan->keperluan)
            <div class="sm:col-span-2 pt-2 border-t border-slate-100 dark:border-slate-800">
              <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Keperluan / Keterangan</span>
              <p class="text-slate-800 dark:text-slate-200 text-xs bg-slate-50 dark:bg-slate-800/40 p-3 rounded-xl border border-slate-200/60 dark:border-slate-800">
                {{ $pengajuan->keperluan }}
              </p>
            </div>
          @endif

          @if ($pengajuan->tujuan_surat)
            <div class="sm:col-span-2">
              <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Instansi / Lembaga Tujuan</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $pengajuan->tujuan_surat }}</span>
            </div>
          @endif

          @if ($pengajuan->mata_kuliah)
            <div>
              <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Mata Kuliah</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $pengajuan->mata_kuliah }}</span>
            </div>
          @endif

          @if ($pengajuan->lokasi_kegiatan)
            <div>
              <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Lokasi Kegiatan</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $pengajuan->lokasi_kegiatan }}</span>
            </div>
          @endif

          @if ($pengajuan->judul_skripsi || $pengajuan->judul_kegiatan)
            <div class="sm:col-span-2">
              <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Judul Skripsi / Kegiatan</span>
              <p class="font-semibold text-slate-800 dark:text-slate-200 italic">"{{ $pengajuan->judul_skripsi ?: $pengajuan->judul_kegiatan }}"</p>
            </div>
          @endif

          @if ($pengajuan->pembimbing_1 || $pengajuan->pembimbing_2)
            <div>
              <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Pembimbing I</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $pengajuan->pembimbing_1 ?: '-' }}</span>
            </div>
            <div>
              <span class="text-slate-400 dark:text-slate-500 font-medium block mb-0.5">Pembimbing II</span>
              <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $pengajuan->pembimbing_2 ?: '-' }}</span>
            </div>
          @endif
        </div>

        {{-- Anggota Kelompok jika ada --}}
        @if ($pengajuan->anggota && $pengajuan->anggota->isNotEmpty())
          <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
            <h3 class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">Daftar Anggota Kelompok (Observasi)</h3>
            <div class="rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden">
              <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-semibold">
                  <tr>
                    <th class="py-2 px-3 w-8 text-center">No</th>
                    <th class="py-2 px-3">Nama</th>
                    <th class="py-2 px-3">NIM</th>
                    <th class="py-2 px-3">Jurusan</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                  @foreach ($pengajuan->anggota as $idx => $ang)
                    <tr>
                      <td class="py-2 px-3 text-center text-slate-400 font-mono">{{ $idx + 1 }}</td>
                      <td class="py-2 px-3 font-medium text-slate-900 dark:text-slate-100">{{ $ang->nama }}</td>
                      <td class="py-2 px-3 font-mono text-slate-600 dark:text-slate-400">{{ $ang->nim }}</td>
                      <td class="py-2 px-3 text-slate-600 dark:text-slate-400">{{ $ang->prodi }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        @endif
      </div>

      {{-- Card 3: Timeline & Audit Trail --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs space-y-4">
        <div class="flex items-center gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
          <div class="w-10 h-10 rounded-xl bg-purple-50 dark:bg-purple-950/60 text-purple-700 dark:text-purple-400 flex items-center justify-center border border-purple-200/80 dark:border-purple-800">
            <x-icon name="history" :size="20" />
          </div>
          <div>
            <h2 class="text-base font-bold text-slate-900 dark:text-slate-100">Riwayat Pengajuan &amp; Penerbitan</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Jejak audit alur proses persuratan</p>
          </div>
        </div>

        <div class="space-y-3">
          @forelse ($pengajuan->statusLogs as $log)
            <div class="flex items-start gap-3 text-xs">
              <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 flex-shrink-0"></span>
              <div class="flex-1">
                <span class="font-bold text-slate-800 dark:text-slate-200">{{ $log->catatan }}</span>
                <span class="text-slate-400 dark:text-slate-500 block text-[11px] mt-0.5">
                  {{ $log->created_at->translatedFormat('d F Y') }}
                </span>
              </div>
            </div>
          @empty
            <p class="text-xs text-slate-400">Belum ada catatan log.</p>
          @endforelse
        </div>
      </div>

    </div>

    {{-- Right 1 Column: QR Code, Verifikasi & Berkas --}}
    <div class="space-y-6">

      {{-- Card QR Code Keaslian Dokumen --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs text-center space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
          QR Code Keaslian Dokumen
        </h3>

        <div class="p-4 bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 inline-block shadow-inner mx-auto">
          @if ($token)
            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(150)->generate(url('/verifikasi/' . $token)) !!}
          @else
            <div class="w-36 h-36 bg-slate-100 flex items-center justify-center text-slate-400 text-xs">
              QR Tidak Tersedia
            </div>
          @endif
        </div>

        <div class="space-y-1">
          <span class="text-[11px] text-slate-400 dark:text-slate-500 block font-medium">Token Keabsahan Dokumen:</span>
          <span class="font-mono text-xs font-bold text-emerald-700 dark:text-emerald-400 break-all select-all bg-emerald-50 dark:bg-emerald-950/60 px-2 py-1 rounded border border-emerald-200 dark:border-emerald-800 inline-block">
            {{ $token }}
          </span>
        </div>

        <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
          <a href="{{ url('/verifikasi/' . $token) }}" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:underline">
            <x-icon name="check-circle" :size="13" />
            <span>Uji Halaman Verifikasi Publik</span>
          </a>
        </div>
      </div>

      {{-- Card Berkas Dokumen Pendukung --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
          <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
            Berkas Persyaratan
          </h3>
          <span class="text-xs font-bold text-slate-600 dark:text-slate-300">
            {{ $pengajuan->berkas->count() }} Dokumen
          </span>
        </div>

        <div class="space-y-2.5">
          @forelse ($pengajuan->berkas as $b)
            <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-200/60 dark:border-slate-800 text-xs flex items-center justify-between gap-2">
              <div class="min-w-0">
                <span class="font-semibold text-slate-800 dark:text-slate-200 block truncate">{{ $b->label }}</span>
                <span class="text-[11px] text-slate-400 truncate block">{{ $b->nama_file }}</span>
              </div>
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800 flex-shrink-0">
                VALID
              </span>
            </div>
          @empty
            <p class="text-xs text-slate-400">Tidak ada berkas persyaratan khusus.</p>
          @endforelse
        </div>
      </div>

      {{-- Card Aksi Cepat Cetak --}}
      <div class="rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-5 shadow-xs space-y-3">
        <h4 class="text-xs font-bold text-emerald-900 dark:text-emerald-200 flex items-center gap-2">
          <x-icon name="download" :size="15" />
          <span>Pengunduhan Dokumen Resmi</span>
        </h4>
        <p class="text-[11px] text-emerald-800/80 dark:text-emerald-300/80 leading-relaxed">
          Dokumen PDF telah ditandatangani secara digital dengan QR Code resmi. Siap dicetak langsung atau diunduh sebagai arsip.
        </p>
        <a href="{{ route('admin.surat.cetak', $pengajuan->id) }}" target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center justify-center gap-2 w-full py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition active:scale-[0.97]">
          <x-icon name="download" :size="14" />
          <span>Buka / Cetak PDF Surat Keluar</span>
        </a>
      </div>

    </div>

  </div>

</div>
@endsection

