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

<div style="max-width:760px; margin:0 auto;">
  <div class="mb-4">
    <a href="{{ route('admin.jenis-surat.index') }}" class="text-muted" style="font-size:13px; display:inline-flex; align-items:center; gap:4px; margin-bottom:8px;">
      <x-icon name="arrow-right" :size="13" style="transform:rotate(180deg);" /> Kembali ke Daftar Jenis Surat
    </a>
    <h1 style="font-size:22px; margin:0; display:flex; align-items:center; gap:8px;">
      <x-icon name="plus" :size="20" /> Tambah Jenis Surat Baru
    </h1>
    <p class="text-muted" style="margin:4px 0 0; font-size:13px;">Konfigurasi jenis surat, tata letak, persyaratan berkas, dan format penomoran.</p>
  </div>

  <div class="card" style="padding:24px;">
    <form method="POST" action="{{ route('admin.jenis-surat.store') }}">
      @csrf
      <div class="field">
        <label>Nama Jenis Surat <span class="text-danger">*</span></label>
        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="mis. Surat Keterangan Aktif Kuliah" required>
      </div>

      <div class="field">
        <label>Deskripsi (opsional)</label>
        <textarea name="deskripsi" rows="2" placeholder="Keterangan singkat tentang peruntukan surat ini">{{ old('deskripsi') }}</textarea>
      </div>

      <div class="grid-2">
        <div class="field">
          <label>Tampilan Surat (Layout) <span class="text-danger">*</span></label>
          <select name="layout_surat" required>
            @foreach ($layoutOptions as $kode => $label)
              <option value="{{ $kode }}" {{ old('layout_surat') === $kode ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label>Ditandatangani Oleh <span class="text-danger">*</span></label>
          <select name="penandatangan" required>
            <option value="DEKAN" {{ old('penandatangan') === 'DEKAN' ? 'selected' : '' }}>Dekan</option>
            <option value="WADEK1" {{ old('penandatangan') === 'WADEK1' ? 'selected' : '' }}>Wakil Dekan I (a.n. Dekan)</option>
          </select>
        </div>
      </div>

      <div class="field">
        <label>Kategori Surat <span class="text-danger">*</span></label>
        <select name="kategori" required>
          <option value="PERORANGAN" {{ old('kategori') === 'PERORANGAN' ? 'selected' : '' }}>Perorangan (1 mahasiswa)</option>
          <option value="KELOMPOK" {{ old('kategori') === 'KELOMPOK' ? 'selected' : '' }}>Kelompok (banyak mahasiswa, ada daftar nama &amp; NIM)</option>
        </select>
      </div>

      <div class="field">
        <label>Field Data Surat yang Harus Diisi Mahasiswa</label>
        @foreach ($fieldTambahanDef as $key => $def)
          <label style="display:flex; align-items:center; gap:6px; font-size:13px; font-weight:400; margin-bottom:6px; cursor:pointer;">
            <input type="checkbox" name="field_relevan[]" value="{{ $key }}" {{ is_array(old('field_relevan')) && in_array($key, old('field_relevan')) ? 'checked' : '' }} style="width:15px; height:15px;">
            {{ $def['label'] }}
          </label>
        @endforeach
      </div>

      <div class="field">
        <label style="display:flex; align-items:center; gap:8px; font-weight:400; cursor:pointer;">
          <input type="checkbox" name="tampilkan_tujuan_surat" value="1" {{ old('tampilkan_tujuan_surat', '1') ? 'checked' : '' }} style="width:16px; height:16px;">
          Tampilkan kolom "Tujuan Surat"
        </label>
        <input type="text" name="label_tujuan" value="{{ old('label_tujuan') }}" placeholder="Label kolom (opsional), mis. Surat Ditujukan Kepada Siapa">
      </div>

      <div class="field">
        <label style="display:flex; align-items:center; gap:8px; font-weight:400; cursor:pointer;">
          <input type="checkbox" name="tampilkan_keperluan" value="1" {{ old('tampilkan_keperluan', '1') ? 'checked' : '' }} style="width:16px; height:16px;">
          Tampilkan kolom "Keperluan"
        </label>
        <textarea name="opsi_keperluan" rows="3" placeholder="Pilihan keperluan, satu per baris (opsional). Contoh:&#10;Membuat SK Baru&#10;Perpanjang SK Lama">{{ old('opsi_keperluan') }}</textarea>
        <span class="hint">Jika diisi, Keperluan menjadi dropdown dan berkas persyaratan dapat dibedakan per opsi.</span>
      </div>

      <div class="field">
        <label>Format Nomor Surat Khusus (opsional)</label>
        <input type="text" name="format_nomor" value="{{ old('format_nomor') }}" placeholder="mis. B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}">
        <span class="hint">Format penomoran dikelola langsung per jenis surat. Placeholder: <code>{nomor}</code>, <code>{bulan}</code>, <code>{bulan_romawi}</code>, <code>{tahun}</code>.</span>
      </div>

      <div class="field">
        <label>Catatan Tambahan di Atas Kolom Unggah Berkas (opsional)</label>
        <textarea name="instruksi_berkas" rows="2" placeholder="Petunjuk khusus bagi mahasiswa saat mengunggah berkas">{{ old('instruksi_berkas') }}</textarea>
      </div>

      <div class="field">
        <label>Isi Surat (khusus layout "Umum")</label>
        <textarea name="template_isi" rows="4" placeholder="Template isi teks surat umum">{{ old('template_isi') }}</textarea>
        <span class="hint">Layout selain "Umum" menggunakan tata letak baku resmi FITK, sehingga kolom ini tidak digunakan.</span>
      </div>

      <div class="flex gap-2" style="justify-content:flex-end; margin-top:24px;">
        <a href="{{ route('admin.jenis-surat.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary">
          <x-icon name="plus" :size="15" /> Simpan Jenis Surat
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
