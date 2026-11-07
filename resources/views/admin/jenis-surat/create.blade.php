@extends('layouts.app', ['pageTitle' => 'Tambah Jenis Surat'])

@section('content')
@php
  $layoutOptions = config('surat.layout_surat_label', [
    'BEASISWA' => 'Surat Rekomendasi Beasiswa',
    'KETERANGAN_LULUS' => 'Surat Keterangan Lulus',
    'IZIN_OBSERVASI' => 'Surat Permohonan Izin Observasi',
    'SK_PEMBIMBING' => 'Surat Keputusan Pembimbing Skripsi',
    'UMUM' => 'Layout Umum (Teks Bebas)',
  ]);
  $fieldTambahanDef = config('surat.field_tambahan', []);
@endphp

<div class="max-w-3xl mx-auto space-y-6">

  {{-- Header Halaman --}}
  <div class="pb-2">
    <a href="{{ route('admin.jenis-surat.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 transition mb-2">
      <x-icon name="arrow-left" :size="13" /> Kembali ke Daftar Jenis Surat
    </a>
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
      <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
        <x-icon name="plus" :size="18" />
      </div>
      Tambah Jenis Surat Baru
    </h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
      Konfigurasi jenis surat, tata letak, persyaratan berkas, dan format penomoran resmi Dekanat FITK.
    </p>
  </div>

  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 sm:p-7 shadow-sm">
    <form method="POST" action="{{ route('admin.jenis-surat.store') }}" class="space-y-5 text-xs">
      @csrf

      <div class="space-y-1">
        <label class="block font-semibold text-slate-700 dark:text-slate-300">
          Nama Jenis Surat <span class="text-rose-500">*</span>
        </label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="mis. Surat Keterangan Aktif Kuliah" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
      </div>

      <div class="space-y-1">
        <label class="block font-semibold text-slate-700 dark:text-slate-300">Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="2" placeholder="Keterangan singkat tentang peruntukan surat ini..." class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">{{ old('deskripsi') }}</textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">
            Tampilan Surat (Layout) <span class="text-rose-500">*</span>
          </label>
          <select name="layout_surat" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
            @foreach ($layoutOptions as $kode => $label)
              <option value="{{ $kode }}" {{ old('layout_surat') === $kode ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">
            Ditandatangani Oleh <span class="text-rose-500">*</span>
          </label>
          <select name="penandatangan" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
            <option value="DEKAN" {{ old('penandatangan') === 'DEKAN' ? 'selected' : '' }}>Dekan</option>
            <option value="WADEK1" {{ old('penandatangan') === 'WADEK1' ? 'selected' : '' }}>Wakil Dekan I (a.n. Dekan)</option>
          </select>
        </div>
      </div>

      <div class="space-y-1">
        <label class="block font-semibold text-slate-700 dark:text-slate-300">
          Kategori Surat <span class="text-rose-500">*</span>
        </label>
        <select name="kategori" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          <option value="PERORANGAN" {{ old('kategori') === 'PERORANGAN' ? 'selected' : '' }}>Perorangan (1 mahasiswa pemohon)</option>
          <option value="KELOMPOK" {{ old('kategori') === 'KELOMPOK' ? 'selected' : '' }}>Kelompok (banyak mahasiswa, ada daftar anggota &amp; NIM)</option>
        </select>
      </div>

      <div class="space-y-2 p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40">
        <label class="block font-bold text-slate-800 dark:text-slate-200">Field Data Surat yang Wajib Diisi Mahasiswa</label>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1">
          @foreach ($fieldTambahanDef as $key => $def)
            <label class="inline-flex items-center gap-2 font-medium text-slate-700 dark:text-slate-300 cursor-pointer">
              <input type="checkbox" name="field_relevan[]" value="{{ $key }}" {{ is_array(old('field_relevan')) && in_array($key, old('field_relevan')) ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 dark:border-slate-700 dark:bg-slate-800">
              <span>{{ $def['label'] }}</span>
            </label>
          @endforeach
        </div>
      </div>

      <div class="space-y-2">
        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
          <input type="checkbox" name="tampilkan_tujuan_surat" value="1" {{ old('tampilkan_tujuan_surat', '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 dark:border-slate-700 dark:bg-slate-800">
          <span>Tampilkan kolom "Tujuan Surat"</span>
        </label>
        <input type="text" name="label_tujuan" value="{{ old('label_tujuan') }}" placeholder="Label kolom kustom (opsional), mis. Surat Ditujukan Kepada Lembaga / Instansi" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
      </div>

      <div class="space-y-2">
        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
          <input type="checkbox" name="tampilkan_keperluan" value="1" {{ old('tampilkan_keperluan', '1') ? 'checked' : '' }} class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 dark:border-slate-700 dark:bg-slate-800">
          <span>Tampilkan kolom "Keperluan"</span>
        </label>
        <textarea name="opsi_keperluan" rows="3" placeholder="Pilihan keperluan, satu per baris (opsional). Contoh:&#10;Membuat SK Baru&#10;Perpanjang SK Lama" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition font-mono">{{ old('opsi_keperluan') }}</textarea>
        <span class="block text-[11px] text-slate-400 dark:text-slate-500">Jika diisi, opsi keperluan menjadi pilihan dropdown dan berkas persyaratan dapat disesuaikan per varian.</span>
      </div>

      <div class="space-y-1">
        <label class="block font-semibold text-slate-700 dark:text-slate-300">Format Nomor Surat Khusus (opsional)</label>
        <input type="text" name="format_nomor" value="{{ old('format_nomor') }}" placeholder="mis. B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition font-mono">
        <span class="block text-[11px] text-slate-400 dark:text-slate-500">Format nomor dikelola per jenis surat. Placeholder: <code>{nomor}</code>, <code>{bulan}</code>, <code>{bulan_romawi}</code>, <code>{tahun}</code>.</span>
      </div>

      <div class="space-y-1">
        <label class="block font-semibold text-slate-700 dark:text-slate-300">Catatan Tambahan di Atas Kolom Unggah Berkas (opsional)</label>
        <textarea name="instruksi_berkas" rows="2" placeholder="Petunjuk khusus bagi mahasiswa saat mengunggah berkas persyaratan..." class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">{{ old('instruksi_berkas') }}</textarea>
      </div>

      <div class="space-y-1">
        <label class="block font-semibold text-slate-700 dark:text-slate-300">Isi Surat (khusus layout "Umum")</label>
        <textarea name="template_isi" rows="4" placeholder="Template isi teks surat umum..." class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition font-mono">{{ old('template_isi') }}</textarea>
        <span class="block text-[11px] text-slate-400 dark:text-slate-500">Layout selain "Umum" menggunakan tata letak baku dekanat, sehingga kolom ini tidak digunakan.</span>
      </div>

      <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
        <a href="{{ route('admin.jenis-surat.index') }}" class="px-5 py-2.5 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]">
          Batal
        </a>
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
          <x-icon name="plus" :size="14" /> Simpan Jenis Surat
        </button>
      </div>
    </form>
  </div>

</div>
@endsection
