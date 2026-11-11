@extends('layouts.app', ['pageTitle' => 'Detail Pengajuan'])

@section('content')
@php
  $jumlahTidakValid = $pengajuan->berkas->where('status', 'TIDAK_VALID')->count();
  $adaBerkasTidakValid = $jumlahTidakValid > 0;
@endphp

<style>
  /* Modal Pop-up with Scale-Up Animation */
  .modal-overlay-custom {
    position: fixed;
    inset: 0;
    z-index: 100;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    opacity: 0;
    transition: opacity 0.2s ease-in-out;
  }
  .modal-overlay-custom.active,
  .modal-overlay-custom.open {
    display: flex;
    opacity: 1;
  }
  .modal-box-custom {
    background: #ffffff;
    border-radius: 20px;
    padding: 28px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
    border: 1px solid #e2e8f0;
    transform: scale(0.94) translateY(8px);
    transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .dark .modal-box-custom {
    background: #0f172a;
    border-color: #1e293b;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    color: #f8fafc;
  }
  .modal-overlay-custom.active .modal-box-custom,
  .modal-overlay-custom.open .modal-box-custom {
    transform: scale(1) translateY(0);
  }
</style>

<div class="max-w-4xl mx-auto space-y-6">
  {{-- Header with Number & Action Buttons --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <div class="flex items-center gap-3 flex-wrap">
        <h1 class="text-2xl font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
          {{ $pengajuan->nomor_pengajuan }}
        </h1>
        <span class="badge {{ $pengajuan->status_badge_class }} text-xs font-bold px-3 py-1 rounded-full">
          {{ $pengajuan->status_label }}
        </span>
      </div>
      <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 font-medium">
        {{ $pengajuan->jenisSurat->nama ?? '-' }} &bull; Diajukan {{ $pengajuan->created_at->translatedFormat('j F Y') }}
      </p>
    </div>

    <div class="flex items-center gap-2.5 flex-wrap">
      @if (in_array($pengajuan->status, ['DIAJUKAN', 'SEDANG_DIVERIFIKASI']))
        @if ($adaBerkasTidakValid)
          <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 hover:bg-amber-100 transition-all duration-150 active:scale-[0.97]" onclick="openModal('modalRevisi')">
            <x-icon name="alert" :size="15" />
            <span>Perlu Revisi</span>
          </button>
        @elseif ($pengajuan->berkas->isEmpty())
          <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 cursor-not-allowed opacity-75" disabled title="Tidak ada berkas yang perlu direvisi pada jenis surat ini.">
            <x-icon name="alert" :size="15" />
            <span>Perlu Revisi</span>
          </button>
        @elseif ($semuaBerkasValid)
          <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 cursor-not-allowed opacity-75" disabled title="Tidak bisa minta revisi karena semua berkas sudah Valid.">
            <x-icon name="alert" :size="15" />
            <span>Perlu Revisi</span>
          </button>
        @else
          <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 cursor-not-allowed opacity-75" disabled title="Tandai minimal 1 berkas menjadi Tidak Valid terlebih dahulu sebelum meminta revisi.">
            <x-icon name="alert" :size="15" />
            <span>Perlu Revisi</span>
          </button>
        @endif

        @if ($semuaBerkasValid)
          <button type="button" class="inline-flex items-center gap-2 px-5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm hover:shadow-md transition-all duration-150 active:scale-[0.97]" onclick="openModal('modalSetujui')">
            <x-icon name="check" :size="15" />
            <span>Setujui Pengajuan</span>
          </button>
        @else
          <button type="button" class="inline-flex items-center gap-2 px-5 py-2 rounded-xl text-xs font-bold text-slate-400 dark:text-slate-600 bg-slate-200 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 cursor-not-allowed opacity-75" disabled title="Tandai SEMUA berkas menjadi Valid terlebih dahulu untuk mengaktifkan tombol Setujui.">
            <x-icon name="check" :size="15" />
            <span>Setujui Pengajuan</span>
          </button>
        @endif
      @endif
    </div>
  </div>

  {{-- Notification Banners --}}
  @if ($semuaBerkasValid && in_array($pengajuan->status, ['DIAJUKAN', 'SEDANG_DIVERIFIKASI']))
    <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 text-sm font-medium shadow-xs">
      <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-300 flex items-center justify-center flex-shrink-0">
        <x-icon name="check-circle" :size="18" />
      </div>
      <div>
        @if ($pengajuan->berkas->isNotEmpty())
          Semua berkas persyaratan sudah ditandai <strong class="text-emerald-900 dark:text-emerald-100">Valid</strong> — pengajuan siap disetujui.
        @else
          Pengajuan ini tidak memerlukan berkas persyaratan fisik — siap langsung disetujui.
        @endif
      </div>
    </div>
  @endif

  @if ($berkasBermasalah > 0 && in_array($pengajuan->status, ['DIAJUKAN', 'SEDANG_DIVERIFIKASI']))
    <div class="flex items-center gap-3 p-4 rounded-xl bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-200 text-sm font-medium shadow-xs">
      <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300 flex items-center justify-center flex-shrink-0">
        <x-icon name="alert" :size="18" />
      </div>
      <div>
        Tandai <strong class="text-amber-900 dark:text-amber-100">SEMUA berkas</strong> menjadi Valid terlebih dahulu untuk mengaktifkan tombol persetujuan.
      </div>
    </div>
  @endif

  @if ($pengajuan->status === 'PERLU_REVISI' && $revisiTerbaru)
    <div class="rounded-2xl p-5 bg-amber-50/80 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 space-y-2 shadow-sm">
      <div class="flex items-center gap-2 font-bold text-amber-800 dark:text-amber-300 text-sm">
        <x-icon name="alert" :size="18" />
        <span>Catatan Revisi Terkirim kepada Mahasiswa</span>
      </div>
      <p class="text-sm bg-white/80 dark:bg-slate-900/80 p-3.5 rounded-xl border border-amber-200/60 dark:border-amber-800 text-slate-800 dark:text-slate-200">
        {{ $revisiTerbaru->catatan }}
      </p>
      <p class="text-xs text-amber-700 dark:text-amber-400 font-medium">
        Dikirim oleh {{ $revisiTerbaru->admin->nama ?? 'Admin' }} &bull; {{ $revisiTerbaru->created_at->translatedFormat('j F Y, H:i') }} WIB
      </p>
    </div>
  @endif

  {{-- Penerbitan Surat (Terkunci) --}}
  @if (!in_array($pengajuan->status, ['DISETUJUI', 'PENOMORAN', 'SELESAI']))
    <div class="rounded-2xl bg-slate-50/70 dark:bg-slate-900/50 border-2 border-dashed border-slate-200 dark:border-slate-800 p-6 space-y-4">
      <div class="flex items-center justify-between flex-wrap gap-2">
        <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400 font-bold text-sm">
          <x-icon name="lock" :size="18" />
          <span>Penerbitan Surat Resmi (Terkunci)</span>
        </div>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
          Menunggu Persetujuan
        </span>
      </div>
      <p class="text-xs text-slate-500 dark:text-slate-400">
        Form pembuatan nomor surat dan tanggal surat akan otomatis terbuka setelah status pengajuan disetujui.
      </p>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 opacity-50 pointer-events-none">
        <div class="field">
          <label class="text-xs font-bold text-slate-600 dark:text-slate-400">Nomor Surat</label>
          <input type="text" placeholder="mis. B-001/Un.01/FST/PP.00.9/10/2026" disabled class="h-10 text-xs dark:bg-slate-800 dark:border-slate-700">
          <span class="hint text-[11px] text-slate-400">Akan digenerate otomatis</span>
        </div>
        <div class="field">
          <label class="text-xs font-bold text-slate-600 dark:text-slate-400">Tanggal Surat</label>
          <input type="date" value="{{ date('Y-m-d') }}" disabled class="h-10 text-xs dark:bg-slate-800 dark:border-slate-700">
          <span class="hint text-[11px] text-slate-400">Disesuaikan saat terbit</span>
        </div>
      </div>
    </div>
  @endif

  {{-- Form Penerbitan Surat (Aktif ketika DISETUJUI / PENOMORAN) --}}
  @if ($pengajuan->status === 'DISETUJUI' || $pengajuan->status === 'PENOMORAN')
    <div class="rounded-2xl bg-gradient-to-br from-emerald-50/80 to-teal-50/50 dark:from-emerald-950/40 dark:to-teal-950/30 border border-emerald-200 dark:border-emerald-800 p-6 shadow-sm space-y-4">
      <div class="flex items-center gap-2 text-emerald-900 dark:text-emerald-200 font-bold text-base">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-300 flex items-center justify-center">
          <x-icon name="file" :size="18" />
        </div>
        <span>Penerbitan Surat Resmi &amp; QR Code Dekanat</span>
      </div>
      <p class="text-xs text-emerald-800 dark:text-emerald-300">
        Pengajuan telah disetujui. Masukkan atau konfirmasi nomor surat resmi untuk menerbitkan dokumen PDF bertanda tangan QR Code.
      </p>

      <form method="POST" action="{{ route('admin.surat.terbitkan', $pengajuan->id) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="field">
            <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Nomor Surat</label>
            <input type="text" name="nomor_surat" 
                   value="{{ old('nomor_surat', \App\Services\SuratService::generateNomorSuratOtomatis($pengajuan->jenisSurat->format_nomor ?? null, null, $pengajuan->jenis_surat_id)) }}" 
                   required class="h-11 rounded-xl text-sm font-medium border-emerald-200 dark:border-emerald-800 dark:bg-slate-900 dark:text-slate-100 focus:ring-emerald-500">
            <span class="hint text-[11px] text-slate-500 dark:text-slate-400">Format otomatis untuk <strong>{{ $pengajuan->jenisSurat->nama }}</strong>.</span>
          </div>
          <div class="field">
            <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Tanggal Surat</label>
            <input type="date" name="tanggal_surat" 
                   value="{{ old('tanggal_surat', date('Y-m-d')) }}" 
                   required class="h-11 rounded-xl text-sm font-medium border-emerald-200 dark:border-emerald-800 dark:bg-slate-900 dark:text-slate-100 focus:ring-emerald-500">
            <span class="hint text-[11px] text-slate-500 dark:text-slate-400">Tanggal resmi tercetak pada dokumen sah.</span>
          </div>
        </div>
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md hover:shadow-lg transition-all active:scale-[0.97]">
          <x-icon name="send" :size="15" />
          <span>Generate &amp; Terbitkan Surat</span>
        </button>
      </form>
    </div>
  @endif

  {{-- Surat Sudah Terbit --}}
  @if ($pengajuan->surat)
    <div class="rounded-2xl bg-emerald-50/90 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 shadow-sm">
          <x-icon name="check-circle" :size="20" />
        </div>
        <div>
          <h3 class="font-bold text-slate-900 dark:text-slate-100 text-sm">Surat Resmi Telah Diterbitkan</h3>
          <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
            Nomor: <strong class="text-emerald-800 dark:text-emerald-300">{{ $pengajuan->surat->nomor_surat }}</strong> &bull; {{ $pengajuan->surat->tanggal_surat ? $pengajuan->surat->tanggal_surat->translatedFormat('j F Y') : '-' }}
          </p>
        </div>
      </div>
      <a href="{{ route('admin.surat.cetak', $pengajuan->id) }}" target="_blank" 
         class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-emerald-800 dark:text-emerald-300 bg-white dark:bg-slate-800 border border-emerald-300 dark:border-emerald-700 hover:bg-emerald-100 dark:hover:bg-slate-700 shadow-xs transition-all active:scale-[0.97]">
        <x-icon name="download" :size="15" />
        <span>Lihat &amp; Cetak PDF</span>
      </a>
    </div>
  @endif

  {{-- Detail Grid: Data Mahasiswa, Pengajuan, Berkas, and Timeline --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-6">
      {{-- Data Mahasiswa Card --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="p-4 px-6 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 flex items-center gap-2">
          <x-icon name="user" :size="17" />
          <h3 class="font-bold text-slate-800 dark:text-slate-200 text-sm">Data Mahasiswa Pemohon</h3>
        </div>
        <div class="p-6">
          <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3.5 text-xs">
            <div>
              <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Nama Lengkap</dt>
              <dd class="text-slate-900 dark:text-slate-100 font-bold text-sm mt-0.5">{{ $pengajuan->mahasiswa->nama ?? '-' }}</dd>
            </div>
            <div>
              <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">NIM</dt>
              <dd class="text-slate-900 dark:text-slate-100 font-bold text-sm mt-0.5">{{ $pengajuan->mahasiswa->nim ?? '-' }}</dd>
            </div>
            @if ($pengajuan->mahasiswa->tempat_lahir || $pengajuan->mahasiswa->tanggal_lahir)
              <div>
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Tempat, Tgl Lahir</dt>
                <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">
                  {{ ($pengajuan->mahasiswa->tempat_lahir ?: '-') . ', ' . ($pengajuan->mahasiswa->tanggal_lahir ? $pengajuan->mahasiswa->tanggal_lahir->translatedFormat('j F Y') : '-') }}
                </dd>
              </div>
            @endif
            <div>
              <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Program Studi</dt>
              <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">{{ \App\Services\SuratService::prodiResmi($pengajuan->mahasiswa->program_studi ?? '') }}</dd>
            </div>
            <div>
              <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Semester / Angkatan</dt>
              <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">Semester {{ $pengajuan->mahasiswa->semester ?? '1' }} (Angkatan {{ $pengajuan->mahasiswa->tahun_masuk ?? '-' }})</dd>
            </div>
            @if ($pengajuan->mahasiswa->nama_dosen_pa)
              <div>
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Dosen Pembimbing (PA)</dt>
                <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">
                  {{ $pengajuan->mahasiswa->nama_dosen_pa }}
                  @if($pengajuan->mahasiswa->nip_dosen_pa)
                    <span class="text-[11px] text-slate-500 font-mono">(NIP. {{ $pengajuan->mahasiswa->nip_dosen_pa }})</span>
                  @endif
                </dd>
              </div>
            @endif
            <div>
              <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Fakultas</dt>
              <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">{{ $pengajuan->mahasiswa->fakultas ?? '-' }}</dd>
            </div>
            @if ($pengajuan->mahasiswa->no_whatsapp)
              <div>
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">No. WhatsApp / HP</dt>
                <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">{{ $pengajuan->mahasiswa->no_whatsapp }}</dd>
              </div>
            @endif
            @if ($pengajuan->mahasiswa->alamat)
              <div class="sm:col-span-2">
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Alamat</dt>
                <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">{{ $pengajuan->mahasiswa->alamat }}</dd>
              </div>
            @endif
          </dl>
        </div>
      </div>

      {{-- Data Pengajuan Card --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="p-4 px-6 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 flex items-center gap-2">
          <x-icon name="file" :size="17" />
          <h3 class="font-bold text-slate-800 dark:text-slate-200 text-sm">Detail Pengajuan Surat</h3>
        </div>
        <div class="p-6">
          <dl class="grid grid-cols-1 gap-y-3.5 text-xs">
            @if ($pengajuan->tujuan_surat)
              <div>
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Ditujukan Kepada</dt>
                <dd class="text-slate-900 dark:text-slate-100 font-bold mt-0.5">{{ $pengajuan->tujuan_surat }}</dd>
              </div>
            @endif
            @if ($pengajuan->keperluan)
              <div>
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Keperluan</dt>
                <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">{{ $pengajuan->keperluan }}</dd>
              </div>
            @endif
            @if ($pengajuan->keterangan)
              <div>
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">Keterangan Tambahan</dt>
                <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">{{ $pengajuan->keterangan }}</dd>
              </div>
            @endif
            @foreach ($pengajuan->field_tambahan_terisi as $label => $val)
              <div>
                <dt class="text-slate-400 dark:text-slate-500 font-semibold uppercase tracking-wider text-[11px]">{{ $label }}</dt>
                <dd class="text-slate-800 dark:text-slate-200 font-medium mt-0.5">{{ $val }}</dd>
              </div>
            @endforeach
          </dl>
        </div>
      </div>

      {{-- Mahasiswa yang Tercantum (Anggota Kelompok) --}}
      @if ($pengajuan->anggota && $pengajuan->anggota->isNotEmpty())
        <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
          <div class="p-4 px-6 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 flex items-center justify-between">
            <div class="flex items-center gap-2">
              <x-icon name="users" :size="17" />
              <h3 class="font-bold text-slate-800 dark:text-slate-200 text-sm">Daftar Mahasiswa yang Tercantum</h3>
            </div>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300">
              {{ $pengajuan->anggota->count() + 1 }} Mahasiswa
            </span>
          </div>
          <div class="table-responsive">
            <table class="w-full text-left text-xs border-collapse">
              <thead>
                <tr class="bg-slate-50/50 dark:bg-slate-800/50 border-b border-slate-100 dark:border-slate-800 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">
                  <th class="py-2.5 px-4 w-12 text-center">No</th>
                  <th class="py-2.5 px-4">Nama Mahasiswa</th>
                  <th class="py-2.5 px-4">NIM</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                <tr>
                  <td class="py-2.5 px-4 text-center font-bold text-slate-400">1</td>
                  <td class="py-2.5 px-4 font-bold text-slate-900 dark:text-slate-100">{{ $pengajuan->mahasiswa->nama ?? '-' }} <span class="text-emerald-700 dark:text-emerald-400 font-medium">(Pemohon)</span></td>
                  <td class="py-2.5 px-4 text-slate-600 dark:text-slate-400 font-medium">{{ $pengajuan->mahasiswa->nim ?? '-' }}</td>
                </tr>
                @foreach ($pengajuan->anggota as $i => $a)
                  <tr>
                    <td class="py-2.5 px-4 text-center text-slate-400 font-semibold">{{ $i + 2 }}</td>
                    <td class="py-2.5 px-4 font-semibold text-slate-800 dark:text-slate-200">{{ $a->nama }}</td>
                    <td class="py-2.5 px-4 text-slate-600 dark:text-slate-400">{{ $a->nim }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif

      {{-- Berkas Persyaratan Card --}}
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="p-4 px-6 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <x-icon name="image" :size="17" />
            <h3 class="font-bold text-slate-800 dark:text-slate-200 text-sm">Berkas Persyaratan Fisik / Digital</h3>
          </div>
          <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ $pengajuan->berkas->count() }} Berkas</span>
        </div>
        <div class="p-6">
          @if ($pengajuan->berkas->isEmpty())
            <p class="text-xs text-slate-400 italic">Belum ada berkas persyaratan yang diunggah.</p>
          @else
            <div class="space-y-3">
              @foreach ($pengajuan->berkas as $b)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700 transition-colors bg-white dark:bg-slate-900">
                  <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 flex items-center justify-center flex-shrink-0">
                      <x-icon name="file" :size="18" />
                    </div>
                    <div class="min-w-0">
                      @if ($b->label)
                        <span class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400 block truncate">{{ $b->label }}</span>
                      @endif
                      <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ $b->nama_file }}</p>
                      <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">
                        {{ $b->ukuran_formatted }} &bull;
                        @if ($b->status === 'VALID')
                          <span class="text-emerald-700 dark:text-emerald-400 font-bold">Valid &bull; Diterima</span>
                        @elseif ($b->status === 'TIDAK_VALID')
                          <span class="text-red-600 dark:text-red-400 font-bold">Tidak Valid &bull; Ditolak</span>
                        @else
                          <span class="text-amber-600 dark:text-amber-400 font-bold">Menunggu Verifikasi</span>
                        @endif
                      </p>
                    </div>
                  </div>

                  <div class="flex items-center gap-2 flex-wrap self-start sm:self-center">
                    <a href="{{ route('berkas.show', $b->id) }}" target="_blank" 
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all active:scale-[0.97]">
                      <x-icon name="eye" :size="13" />
                      <span>Lihat</span>
                    </a>

                    @if ($isBerkasLocked)
                      <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 cursor-not-allowed opacity-60" disabled title="Pengajuan sudah disetujui, status berkas dikunci">
                        <x-icon name="lock" :size="12" /> Valid
                      </button>
                      <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 cursor-not-allowed opacity-60" disabled title="Pengajuan sudah disetujui, status berkas dikunci">
                        <x-icon name="lock" :size="12" /> Tidak Valid
                      </button>
                    @else
                      <form method="POST" action="{{ route('admin.pengajuan.tandai-berkas', $pengajuan->id) }}" class="inline-flex items-center gap-1.5 m-0">
                        @csrf
                        <input type="hidden" name="berkas_id" value="{{ $b->id }}">
                        <button type="submit" name="status" value="VALID" 
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all active:scale-[0.97] {{ $b->status === 'VALID' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-emerald-700 dark:text-emerald-400 border border-emerald-300 dark:border-emerald-700 hover:bg-emerald-50 dark:hover:bg-slate-700' }}">
                          <x-icon name="check" :size="12" />
                          <span>Valid</span>
                        </button>
                        <button type="submit" name="status" value="TIDAK_VALID" 
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all active:scale-[0.97] {{ $b->status === 'TIDAK_VALID' ? 'bg-red-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 text-red-600 dark:text-red-400 border border-red-300 dark:border-red-700 hover:bg-red-50 dark:hover:bg-slate-700' }}">
                          <x-icon name="x" :size="12" />
                          <span>Tidak Valid</span>
                        </button>
                      </form>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- Right Sidebar: Timeline Card --}}
    <div class="space-y-6">
      <div class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm p-6">
        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100 dark:border-slate-800">
          <x-icon name="history" :size="17" />
          <h3 class="font-bold text-slate-800 dark:text-slate-200 text-sm">Linimasa Pelacakan</h3>
        </div>
        <x-timeline :status="$pengajuan->status" />
      </div>
    </div>
  </div>
</div>

{{-- Modal Setujui Pop-up with Scale-Up Animation --}}
<div class="modal-overlay-custom" id="modalSetujui">
  <div class="modal-box-custom">
    <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4 border border-emerald-200 dark:border-emerald-800 shadow-inner">
      <x-icon name="check" :size="24" />
    </div>
    <h2 class="text-lg font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
      Setujui Pengajuan Surat?
    </h2>
    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-2 leading-relaxed">
      Pengajuan ini akan ditandai <strong class="text-emerald-700 dark:text-emerald-400 font-bold">Disetujui</strong>. Form penerbitan nomor surat resmi akan dibuka setelah disetujui.
    </p>

    <div class="mt-6 flex items-center justify-end gap-3">
      <button type="button" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all active:scale-[0.97]" onclick="closeModal('modalSetujui')">
        Batal
      </button>
      <form method="POST" action="{{ route('admin.pengajuan.setujui', $pengajuan->id) }}" class="m-0">
        @csrf
        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md transition-all active:scale-[0.97]">
          Ya, Setujui Sekarang
        </button>
      </form>
    </div>
  </div>
</div>

{{-- Modal Revisi Pop-up with Scale-Up Animation --}}
<div class="modal-overlay-custom" id="modalRevisi">
  <div class="modal-box-custom">
    <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center mb-4 border border-amber-200 dark:border-amber-800 shadow-inner">
      <x-icon name="alert" :size="24" />
    </div>
    <h2 class="text-lg font-black text-slate-900 dark:text-slate-100 tracking-tight font-['Plus_Jakarta_Sans',sans-serif]">
      Catatan Perbaikan (Revisi)
    </h2>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 mb-4">
      Mahasiswa akan menerima notifikasi untuk memperbaiki berkas atau data yang kurang.
    </p>

    <form method="POST" action="{{ route('admin.pengajuan.revisi', $pengajuan->id) }}" class="space-y-4">
      @csrf
      <div class="field">
        <label class="text-xs font-bold text-slate-700 dark:text-slate-300">Tulis instruksi alasan / perbaikan</label>
        <textarea name="catatan" rows="4" required 
                  placeholder="mis. Berkas Kartu Tanda Mahasiswa (KTM) buram dan belum dilegalisir prodi, mohon scan ulang dengan jelas." 
                  class="rounded-xl text-xs p-3 border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 focus:ring-emerald-500"></textarea>
      </div>

      <div class="flex items-center justify-end gap-3 pt-2">
        <button type="button" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-all active:scale-[0.97]" onclick="closeModal('modalRevisi')">
          Batal
        </button>
        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 shadow-md transition-all active:scale-[0.97]">
          Kirim Catatan Revisi
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function openModal(id) {
    const el = document.getElementById(id);
    if (el) {
      el.classList.add('active');
      el.classList.add('open');
    }
  }

  function closeModal(id) {
    const el = document.getElementById(id);
    if (el) {
      el.classList.remove('active');
      el.classList.remove('open');
    }
  }
</script>
@endsection
