@extends('layouts.app', ['pageTitle' => 'Ajukan Surat'])

@push('styles')
<style>
  /* ════════════════════════════════════════════════════════════
     LIGHT & DARK MODE COMPREHENSIVE STYLES FOR AJUKAN SURAT
     ════════════════════════════════════════════════════════════ */

  /* Light mode defaults for custom classes */
  .docusign-card {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
  }
  .box-alasan {
    background: #ffffff;
    border: 1px solid #bbf7d0;
  }
  .box-alasan label {
    color: #15803d;
  }
  .box-alasan textarea {
    border: 1.5px solid #a7f3d0;
  }
  .box-alasan .hint {
    color: #166534;
  }
  .btn-docusign-ext {
    color: #0f766e;
    border-color: #99f6e4;
    background: #ffffff;
  }
  .badge-otomatis {
    background: #e0f2fe;
    color: #0369a1;
    border: 1px solid #bae6fd;
  }
  .select-semester-jenis {
    background: #f8fafc;
  }
  #groupAnggota {
    border-top: 1px solid #e2e8f0;
  }
  .anggota-ketua-box {
    background: #f8fafc;
    border: 1px solid #cbd5e1;
  }
  .badge-ketua-num {
    background: #0F172A;
    color: #ffffff;
  }
  .anggota-ketua-name {
    color: #0f172a;
  }
  .badge-ketua-label {
    background: #eff6ff;
    color: #1e40af;
    border: 1px solid #dbeafe;
  }
  .anggota-no-badge {
    background: #f1f5f9;
    color: #475569;
  }
  .slot-card-title {
    color: #0f172a;
  }
  .wizard-card-confirm {
    background: #F8FAFC;
  }
  .confirm-summary-box {
    background: #ffffff;
    border: 1px solid #E2E8F0;
  }
  .confirm-loading-text {
    color: #64748B;
  }
  .pernyataan-label {
    color: #334155;
  }
  .wizard-header-sub {
    color: #64748B;
  }
  .profile-update-link {
    color: #065f46;
  }

  /* ════════════════════════════════════════════════════════════
     DARK MODE OVERRIDES (Desktop & Mobile)
     ════════════════════════════════════════════════════════════ */
  html.dark .page-header-title {
    color: #f8fafc !important;
  }
  html.dark .wizard-header-sub,
  html.dark .text-muted {
    color: #94a3b8 !important;
  }
  html.dark .profile-update-link {
    color: #34d399 !important;
  }

  /* Wizard Steps */
  html.dark .wizard-step:not(:last-child)::after {
    background: #334155;
  }
  html.dark .wizard-step.done:not(:last-child)::after,
  html.dark .wizard-step.active:not(:last-child)::after {
    background: #065f46;
  }
  html.dark .wizard-step-dot {
    background: #1e293b;
    border-color: #334155;
    color: #94a3b8;
  }
  html.dark .wizard-step.active .wizard-step-dot {
    background: #059669;
    border-color: #10b981;
    color: #ffffff;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25);
  }
  html.dark .wizard-step.done .wizard-step-dot {
    background: #064e3b;
    border-color: #059669;
    color: #6ee7b7;
  }
  html.dark .wizard-step-label {
    color: #94a3b8;
  }
  html.dark .wizard-step.active .wizard-step-label {
    color: #34d399;
  }
  html.dark .wizard-step.done .wizard-step-label {
    color: #10b981;
  }

  /* Wizard Cards (Step 1, 2, 3, 4) */
  html.dark .wizard-card,
  html.dark .wizard-card-confirm {
    background: #0f172a !important;
    border-color: #1e293b !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
  }
  html.dark .wizard-card-header {
    border-bottom-color: #1e293b;
  }
  html.dark .wizard-card-icon {
    background: rgba(6, 95, 70, 0.3) !important;
    color: #34d399 !important;
  }
  html.dark .wizard-card-title {
    color: #f8fafc;
  }
  html.dark .wizard-btn-bar {
    border-top-color: #1e293b;
  }

  /* Form Labels & Hints */
  html.dark .field label {
    color: #f1f5f9;
  }
  html.dark .field .hint {
    color: #94a3b8;
  }

  /* Form Controls (Inputs, Selects, Textareas) */
  html.dark input[type=text],
  html.dark input[type=email],
  html.dark input[type=password],
  html.dark input[type=date],
  html.dark input[type=file],
  html.dark input[type=number],
  html.dark select,
  html.dark textarea {
    background: #1e293b !important;
    color: #f8fafc !important;
    border-color: #334155 !important;
  }

  html.dark input[type=text]::placeholder,
  html.dark input[type=date]::placeholder,
  html.dark textarea::placeholder {
    color: #64748b !important;
  }

  html.dark input:focus,
  html.dark select:focus,
  html.dark textarea:focus {
    border-color: #10b981 !important;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2) !important;
  }

  /* Disabled Inputs (Step 1 Mahasiswa data & Step 2 auto fields) */
  html.dark input:disabled,
  html.dark input[readonly],
  html.dark select:disabled,
  html.dark textarea:disabled,
  html.dark .select-semester-jenis {
    background: #090d16 !important;
    border-color: #1e293b !important;
    color: #94a3b8 !important;
    opacity: 0.9;
  }

  /* Select Options (Ensures dropdown options render dark in browser/OS) */
  html.dark select option {
    background-color: #1e293b !important;
    color: #f8fafc !important;
  }
  html.dark select option:checked {
    background-color: #065f46 !important;
    color: #ffffff !important;
  }

  /* Banners */
  html.dark .banner-error {
    background: rgba(220, 38, 38, 0.15) !important;
    color: #fca5a5 !important;
    border-color: rgba(239, 68, 68, 0.3) !important;
  }
  html.dark .banner-warning {
    background: rgba(217, 119, 6, 0.15) !important;
    color: #fcd34d !important;
    border-color: rgba(245, 158, 11, 0.3) !important;
  }
  html.dark .banner-warning a {
    color: #34d399 !important;
  }

  /* Step 2 DocuSign Card */
  html.dark .docusign-card {
    background: rgba(6, 78, 59, 0.25) !important;
    border-color: rgba(5, 150, 105, 0.4) !important;
  }
  html.dark .box-alasan {
    background: #1e293b !important;
    border-color: rgba(5, 150, 105, 0.35) !important;
  }
  html.dark .box-alasan label {
    color: #34d399 !important;
  }
  html.dark .box-alasan textarea {
    background: #0f172a !important;
    color: #f8fafc !important;
    border-color: #059669 !important;
  }
  html.dark .box-alasan .hint {
    color: #6ee7b7 !important;
  }
  html.dark .btn-docusign-ext {
    color: #2dd4bf !important;
    border-color: #0d9488 !important;
    background: #1e293b !important;
  }
  html.dark .btn-docusign-ext:hover {
    background: #134e4a !important;
    border-color: #14b8a6 !important;
  }

  /* Dynamic Fields */
  html.dark .badge-otomatis {
    background: #0c4a6e !important;
    color: #7dd3fc !important;
    border-color: #0369a1 !important;
  }

  /* Step 2: Anggota Kelompok */
  html.dark #groupAnggota {
    border-top-color: #1e293b !important;
  }
  html.dark #groupAnggota > label {
    color: #f8fafc !important;
  }
  html.dark .anggota-ketua-box {
    background: #1e293b !important;
    border-color: #334155 !important;
  }
  html.dark .badge-ketua-num {
    background: #334155 !important;
    color: #f8fafc !important;
  }
  html.dark .anggota-ketua-name {
    color: #f8fafc !important;
  }
  html.dark .badge-ketua-label {
    background: #1e3a8a !important;
    color: #93c5fd !important;
    border-color: #1d4ed8 !important;
  }
  html.dark .anggota-no-badge {
    background: #334155 !important;
    color: #cbd5e1 !important;
  }

  /* Step 3: Slot Cards & Zone */
  html.dark .slot-card {
    background: #1e293b !important;
    border-color: #334155 !important;
  }
  html.dark .slot-card.slot-ok {
    background: rgba(6, 78, 59, 0.25) !important;
    border-color: #059669 !important;
  }
  html.dark .slot-card.slot-error {
    background: rgba(127, 29, 29, 0.25) !important;
    border-color: #dc2626 !important;
  }
  html.dark .slot-card-title {
    color: #f8fafc !important;
  }
  html.dark .slot-zone {
    background: #0f172a !important;
    border-color: #334155 !important;
  }
  html.dark .slot-zone.dragover {
    background: #1e293b !important;
    border-color: #10b981 !important;
  }
  html.dark .slot-zone p.text-muted {
    color: #94a3b8 !important;
  }
  html.dark .badge-revisi {
    background: rgba(220, 38, 38, 0.2) !important;
    color: #fca5a5 !important;
    border-color: rgba(239, 68, 68, 0.4) !important;
  }
  html.dark .badge-diajukan {
    background: rgba(30, 58, 138, 0.3) !important;
    color: #93c5fd !important;
    border-color: rgba(59, 130, 246, 0.4) !important;
  }

  /* Generic Upload Box */
  html.dark .upload-box {
    background: #0f172a !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
  }
  html.dark .upload-box:hover,
  html.dark .upload-box.dragover {
    background: #1e293b !important;
    border-color: #10b981 !important;
  }
  html.dark .upload-box .hint {
    color: #94a3b8 !important;
  }
  html.dark .upload-file-item {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
  }
  html.dark .upload-file-item .file-icon {
    background: #064e3b !important;
    color: #6ee7b7 !important;
  }
  html.dark .upload-filename {
    color: #f8fafc !important;
  }
  html.dark .upload-filesize {
    color: #94a3b8 !important;
  }

  /* Step 4: Konfirmasi */
  html.dark .confirm-summary-box {
    background: #1e293b !important;
    border-color: #334155 !important;
  }
  html.dark .confirm-loading-text {
    color: #94a3b8 !important;
  }
  html.dark .confirm-summary-box dl.data-list dt {
    color: #94a3b8 !important;
  }
  html.dark .confirm-summary-box dl.data-list dd {
    color: #f8fafc !important;
  }
  html.dark .confirm-summary-box ul {
    color: #cbd5e1 !important;
  }
  html.dark .confirm-summary-box ul strong {
    color: #34d399 !important;
  }
  html.dark .pernyataan-label {
    color: #e2e8f0 !important;
  }

  /* Buttons */
  html.dark .btn-outline {
    background: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
  }
  html.dark .btn-outline:hover {
    background: #334155 !important;
    border-color: #475569 !important;
    color: #ffffff !important;
  }
</style>
@endpush

@section('content')
@php
  $fieldTambahanDef = config('surat.field_tambahan', []);
  $jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
@endphp

<div style="max-width:840px; margin:0 auto;">

  {{-- Header Halaman --}}
  <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
    <div>
      <h1 class="page-header-title text-slate-900 dark:text-slate-100" style="font-size:22px; margin:0 0 4px; display:flex; align-items:center; gap:8px;">
        <x-icon name="pencil" :size="20" style="color:#065F46;" /> Ajukan Surat
      </h1>
      <p class="text-muted" style="margin:0; font-size:13px;">Ikuti 4 langkah berikut untuk mengirim permohonan surat secara digital.</p>
    </div>
    <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline btn-sm" style="display:inline-flex; align-items:center; gap:6px;">
      <x-icon name="arrow-left" :size="13" /> Kembali
    </a>
  </div>

  {{-- Banner Error Global --}}
  <div class="banner banner-error" id="formError" style="display:none; margin-bottom:20px;">
    <x-icon name="x-circle" :size="18" />
    <span id="formErrorText" style="flex:1;"></span>
  </div>

  {{-- ── STEP WIZARD NAVIGATION ── --}}
  <div class="wizard-nav" role="tablist" aria-label="Langkah pengajuan">
    <div class="wizard-step active" id="wNav-1" data-step="1">
      <div class="wizard-step-dot">1</div>
      <span class="wizard-step-label">Data Mahasiswa</span>
    </div>
    <div class="wizard-step" id="wNav-2" data-step="2">
      <div class="wizard-step-dot">2</div>
      <span class="wizard-step-label">Data Surat</span>
    </div>
    <div class="wizard-step" id="wNav-3" data-step="3">
      <div class="wizard-step-dot">3</div>
      <span class="wizard-step-label">Upload Berkas</span>
    </div>
    <div class="wizard-step" id="wNav-4" data-step="4">
      <div class="wizard-step-dot">4</div>
      <span class="wizard-step-label">Konfirmasi</span>
    </div>
  </div>

  <form id="pengajuanForm" method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data" novalidate>
    @csrf

    {{-- ══════════════════════════════════════════════════════
         STEP 1 — DATA MAHASISWA
    ══════════════════════════════════════════════════════ --}}
    <div class="wizard-panel active" id="wPanel-1">
      <div class="wizard-card">
        <div class="wizard-card-header">
          <div class="wizard-card-icon"><x-icon name="user" :size="18" /></div>
          <div>
            <div class="wizard-card-title">Data Mahasiswa</div>
            <p class="wizard-header-sub" style="margin:0; font-size:12px;">Diambil otomatis dari profil Anda — pastikan sudah benar.</p>
          </div>
          <a href="{{ route('mahasiswa.profil') }}" class="profile-update-link" style="margin-left:auto; font-size:12px; font-weight:600; text-decoration:underline; white-space:nowrap;">
            Perbarui Profil
          </a>
        </div>

        <div class="grid-2">
          <div class="field"><label>Nama Lengkap</label><input type="text" value="{{ $mahasiswa->nama }}" disabled></div>
          <div class="field"><label>NIM</label><input type="text" value="{{ $mahasiswa->nim }}" disabled></div>
          <div class="field">
            <label>Tempat, Tanggal Lahir</label>
            <input type="text" value="{{ ($mahasiswa->tempat_lahir || $mahasiswa->tanggal_lahir) ? ($mahasiswa->tempat_lahir ?: '-') . ', ' . ($mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->translatedFormat('j F Y') : '-') : '-' }}" disabled>
          </div>
          <div class="field"><label>Program Studi</label><input type="text" value="{{ \App\Services\SuratService::prodiResmi($mahasiswa->program_studi) }}" disabled></div>
          <div class="field"><label>Semester / Angkatan</label><input type="text" value="Semester {{ $mahasiswa->semester ?? '1' }} (Angkatan {{ $mahasiswa->tahun_masuk ?? '-' }})" disabled></div>
          <div class="field"><label>Dosen Pembimbing (PA)</label><input type="text" value="{{ $mahasiswa->nama_dosen_pa ? $mahasiswa->nama_dosen_pa . ($mahasiswa->nip_dosen_pa ? ' (NIP. ' . $mahasiswa->nip_dosen_pa . ')' : '') : '-' }}" disabled></div>
          <div class="field"><label>Fakultas</label><input type="text" value="{{ $mahasiswa->fakultas }}" disabled></div>
          <div class="field"><label>No. HP / WhatsApp</label><input type="text" value="{{ $mahasiswa->no_whatsapp ?: '-' }}" disabled></div>
        </div>
        <div class="field" style="margin-top:4px;"><label>Alamat Tinggal</label><input type="text" value="{{ $mahasiswa->alamat ?: '-' }}" disabled></div>

        <div class="wizard-btn-bar">
          <div></div>
          <button type="button" class="btn btn-primary" onclick="goStep(2)">
            Lanjut ke Data Surat <x-icon name="arrow-right" :size="14" />
          </button>
        </div>
      </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         STEP 2 — DATA SURAT
    ══════════════════════════════════════════════════════ --}}
    <div class="wizard-panel" id="wPanel-2">
      <div class="wizard-card">
        <div class="wizard-card-header">
          <div class="wizard-card-icon"><x-icon name="file-text" :size="18" /></div>
          <div>
            <div class="wizard-card-title">Data Surat</div>
            <p class="wizard-header-sub" style="margin:0; font-size:12px;">Pilih jenis surat dan isi detail keperluan.</p>
          </div>
        </div>

        {{-- Pilih Jenis Surat --}}
        <div class="field">
          <label for="jenis_surat_id" style="font-weight:700;">Jenis Surat <span style="color:#DC2626;">*</span></label>
          <select name="jenis_surat_id" id="jenis_surat_id" style="font-weight:600; padding:10px 14px;">
            @foreach ($jenisSuratList as $j)
              <option value="{{ $j->id }}"
                data-nama="{{ $j->nama }}"
                data-kategori="{{ $j->kategori }}"
                data-fields="{{ $j->field_relevan ?? '' }}"
                data-tujuan="{{ $j->tampilkan_tujuan_surat ? 1 : 0 }}"
                data-label-tujuan="{{ $j->label_tujuan ?: 'Tujuan Surat' }}"
                data-keperluan="{{ $j->tampilkan_keperluan ? 1 : 0 }}"
                data-opsi="{{ json_encode($j->opsi_keperluan_list, $jsonFlags) }}"
                data-layout="{{ $j->layout_surat }}"
                data-biodata="{{ $j->butuhBiodataLengkap() ? 1 : 0 }}"
                data-instruksi="{{ $j->instruksi_berkas ?? '' }}">{{ $j->nama }}</option>
            @endforeach
          </select>
        </div>

        {{-- Banner Anti-Spam --}}
        <div class="banner banner-error" id="pendingPengajuanBanner" style="display:none; margin-top:12px;">
          <x-icon name="alert" :size="18" />
          <span id="pendingPengajuanText" style="flex:1;"></span>
        </div>

        {{-- Banner Periode Ditutup --}}
        <div class="banner banner-error" id="periodeClosedBanner" style="display:none; margin-top:12px;">
          <x-icon name="alert" :size="18" />
          <span id="periodeClosedText" style="flex:1;"></span>
        </div>

        {{-- Card Integrasi DocuSign & 3 Draf Prasyarat SK --}}
        <div id="docusignCard" class="docusign-card" style="display:none; margin-top:16px; padding:18px; border-radius:12px;">
          {{-- Kolom Input Alasan Wajib (Khusus Cuti) --}}
          <div id="boxAlasanPersetujuan" class="field box-alasan" style="margin-bottom:14px; padding:12px 14px; border-radius:10px;">
            <label for="alasan_persetujuan" style="font-weight:700; font-size:13px; display:block; margin-bottom:6px;">
              Alasan Pengajuan <span style="color:#DC2626;">* (Wajib Diisi)</span>
            </label>
            <textarea name="alasan" id="alasan_persetujuan" rows="3"
                      placeholder="Tuliskan alasan pengajuan secara jelas (misal: kondisi kesehatan / kendala ekonomi / urusan keluarga / keperluan studi)..."
                      style="width:100%; font-size:13px; line-height:1.5; padding:8px 10px; border-radius:8px;"></textarea>
            <span class="hint" style="font-size:11.5px; margin-top:4px; display:block;">
              Keterangan alasan ini wajib diisi untuk permohonan Cuti Akademik, serta otomatis terekam ke dalam draf prasyarat SK yang Anda unduh.
            </span>
          </div>

          <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <a id="btnDownloadTemplate" href="#" target="_blank" class="btn btn-sm btn-primary"
               style="background:#16a34a; border-color:#16a34a; display:inline-flex; align-items:center; gap:6px; opacity:0.5; pointer-events:none; transition:all 0.2s;">
              <x-icon name="download" :size="14" /> Unduh Draf Prasyarat SK (PDF)
            </a>
            <a href="https://ssc.uinssc.ac.id" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline btn-docusign-ext" style="display:inline-flex; align-items:center; gap:6px;">
              <x-icon name="external-link" :size="14" /> Buka DocuSign UIN SSC
            </a>
          </div>
        </div>

        {{-- Peringatan Biodata Kurang --}}
        <div class="banner banner-warning" id="biodataWarning" style="display:none; margin-top:14px;">
          <x-icon name="alert" :size="16" />
          <span>Surat ini mencetak biodata lengkap Anda. Harap lengkapi dulu <strong>{{ implode(', ', $biodataKosong) }}</strong> di halaman <a href="{{ route('mahasiswa.profil') }}" style="text-decoration:underline; font-weight:600;">Profil Saya</a>.</span>
        </div>

        {{-- Tujuan Surat --}}
        <div class="field" id="fieldGroup-tujuan_surat" style="margin-top:14px; display:none;">
          <label for="tujuan_surat" id="labelTujuan">Tujuan Surat</label>
          <input type="text" name="tujuan_surat" id="tujuan_surat" placeholder="mis. Kepala SDN 1 Cirebon" disabled>
          <span class="hint" id="hintTujuan" style="font-size:11.5px; margin-top:4px; display:block;"></span>
        </div>

        {{-- Keperluan --}}
        <div class="field" id="fieldGroup-keperluan" style="margin-top:14px;">
          <label for="keperluan">Keperluan Surat</label>
          <textarea name="keperluan" id="keperluan" rows="3" placeholder="Jelaskan keperluan permohonan surat ini"></textarea>
          <select name="keperluan" id="keperluan_select" disabled style="display:none;"></select>
        </div>

        {{-- Field Dinamis Tambahan --}}
        <div id="dynamicFieldsContainer" style="margin-top:14px;">
          @foreach ($fieldTambahanDef as $key => $def)
            <div class="field field-dinamis" id="fieldGroup-{{ $key }}" data-optional="{{ !empty($def['optional']) ? 1 : 0 }}" style="display:none; margin-bottom:14px;">
              <label for="{{ $key }}">
                {{ $def['label'] }}
                @if ($key === 'semester_jenis')
                  <span class="badge badge-otomatis" style="font-size:10.5px; font-weight:600; margin-left:4px;">Otomatis</span>
                @elseif (!empty($def['optional']))
                  <span class="text-muted" style="font-weight:400;">(opsional)</span>
                @endif
              </label>
              @if ($def['type'] === 'select')
                <select name="{{ $key }}" id="{{ $key }}" disabled
                  @if ($key === 'semester_jenis') class="select-semester-jenis" style="cursor:not-allowed;" title="Otomatis diisi berdasarkan semester yang dipilih" @endif>
                  <option value="">Pilih {{ $def['label'] }}</option>
                  @foreach ($def['options'] as $opt)
                    <option value="{{ $opt }}">{{ $opt }}</option>
                  @endforeach
                </select>
              @elseif ($def['type'] === 'textarea')
                <textarea name="{{ $key }}" id="{{ $key }}" rows="3" disabled placeholder="{{ $def['placeholder'] ?? '' }}"></textarea>
              @else
                <input type="{{ $def['type'] }}" name="{{ $key }}" id="{{ $key }}" disabled placeholder="{{ $def['placeholder'] ?? '' }}">
              @endif
              @if ($key === 'semester_jenis')
                <span class="hint" style="font-size:11.5px; margin-top:4px; display:block;">Otomatis terisi menyesuaikan dengan pilihan Semester (Ganjil untuk semester 1, 3, 5, ... / Genap untuk semester 2, 4, 6, ...).</span>
              @elseif (!empty($def['hint']))
                <span class="hint">{{ $def['hint'] }}</span>
              @endif
            </div>
          @endforeach
        </div>

        {{-- Anggota Kelompok --}}
        <div id="groupAnggota" style="display:none; margin-top:16px; padding-top:16px;">
          <label style="font-size:14px; font-weight:700; display:block; margin-bottom:6px;">Daftar Anggota Kelompok</label>
          <p class="text-muted" style="font-size:12.5px; margin:0 0 10px;">Pemohon utama otomatis tercantum sebagai ketua kelompok. Masukkan nama dan NIM anggota lainnya:</p>
          <div class="anggota-ketua-box" style="display:flex; align-items:center; justify-content:space-between; gap:12px; border-radius:8px; padding:10px 14px; margin-bottom:10px;">
            <div style="display:flex; align-items:center; gap:10px;">
              <span class="badge badge-ketua-num" style="font-size:11px; font-weight:700;">No. 1</span>
              <span class="anggota-ketua-name" style="font-weight:600; font-size:13.5px;">{{ $mahasiswa->nama }}</span>
              <span class="text-muted" style="font-size:12.5px;">(NIM: {{ $mahasiswa->nim }})</span>
            </div>
            <span class="badge badge-ketua-label" style="font-size:11px;">Ketua Pemohon</span>
          </div>
          <div id="anggotaRows"></div>
          <button type="button" class="btn btn-outline btn-sm" id="btnTambahAnggota" style="margin-top:8px;">
            <x-icon name="plus" :size="13" /> Tambah Anggota Kelompok
          </button>
        </div>

        {{-- Keterangan Tambahan --}}
        <div class="field" id="fieldGroup-keterangan" style="display:none; margin-top:14px;">
          <label for="keterangan">Keterangan Tambahan (opsional)</label>
          <textarea name="keterangan" id="keterangan" rows="3" placeholder="Informasi lain jika diperlukan"></textarea>
        </div>

        <div class="wizard-btn-bar">
          <button type="button" class="btn btn-outline" onclick="goStep(1)">
            <x-icon name="arrow-left" :size="14" /> Kembali
          </button>
          <button type="button" class="btn btn-primary" id="btnNextStep3" onclick="validateStep2ThenGo()">
            Lanjut ke Upload Berkas <x-icon name="arrow-right" :size="14" />
          </button>
        </div>
      </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         STEP 3 — UPLOAD BERKAS
    ══════════════════════════════════════════════════════ --}}
    <div class="wizard-panel" id="wPanel-3">
      <div class="wizard-card">
        <div class="wizard-card-header">
          <div class="wizard-card-icon"><x-icon name="upload" :size="18" /></div>
          <div>
            <div class="wizard-card-title">Upload Berkas Persyaratan</div>
            <p class="wizard-header-sub" style="margin:0; font-size:12px;" id="instruksiBerkas">
              Unggah berkas dokumen persyaratan sesuai jenis surat (format PDF, JPG, atau PNG, maks. 5MB).
            </p>
          </div>
        </div>

        {{-- Slot persyaratan dinamis --}}
        <div id="slotContainer"></div>

        {{-- Fallback berkas umum --}}
        <div id="genericUpload" style="display:none;">
          <div class="upload-box" id="uploadBox">
            <x-icon name="upload" :size="26" />
            <p style="margin:8px 0 0; font-weight:600;">Klik atau seret berkas ke sini</p>
            <span class="hint">Format PDF, JPG, PNG maks. 5MB</span>
            <input type="file" id="fileInput" name="berkas[]" multiple accept=".pdf,.jpg,.jpeg,.png" style="display:none;" disabled>
          </div>
          <div id="fileList"></div>
        </div>

        <div class="wizard-btn-bar">
          <button type="button" class="btn btn-outline" onclick="goStep(2)">
            <x-icon name="arrow-left" :size="14" /> Kembali
          </button>
          <button type="button" class="btn btn-primary" onclick="validateStep3ThenGo()">
            Lanjut ke Konfirmasi <x-icon name="arrow-right" :size="14" />
          </button>
        </div>
      </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         STEP 4 — KONFIRMASI & SUBMIT
    ══════════════════════════════════════════════════════ --}}
    <div class="wizard-panel" id="wPanel-4">
      <div class="wizard-card wizard-card-confirm">
        <div class="wizard-card-header">
          <div class="wizard-card-icon"><x-icon name="check-circle" :size="18" /></div>
          <div>
            <div class="wizard-card-title">Konfirmasi Pengajuan</div>
            <p class="wizard-header-sub" style="margin:0; font-size:12px;">Periksa kembali dan centang pernyataan kebenaran data.</p>
          </div>
        </div>

        {{-- Ringkasan --}}
        <div id="confirmSummary" class="confirm-summary-box" style="border-radius:10px; padding:16px; margin-bottom:16px;">
          <p class="confirm-loading-text" style="margin:0; font-size:13px;">Memuat ringkasan pengajuan...</p>
        </div>

        <div style="display:flex; align-items:flex-start; gap:10px; margin-bottom:16px;">
          <input type="checkbox" id="checkPernyataan" style="width:18px; height:18px; margin-top:2px; accent-color:#065F46; flex-shrink:0;" required>
          <label for="checkPernyataan" class="pernyataan-label" style="font-size:13px; line-height:1.55; cursor:pointer;">
            Saya menyatakan dengan sesungguhnya bahwa seluruh informasi dan berkas dokumen yang saya lampirkan adalah <strong>benar, sah, dan dapat dipertanggungjawabkan</strong> sesuai ketentuan akademik UIN Siber Cirebon.
          </label>
        </div>

        <div class="wizard-btn-bar">
          <button type="button" class="btn btn-outline" onclick="goStep(3)">
            <x-icon name="arrow-left" :size="14" /> Kembali
          </button>
          <button type="submit" class="btn btn-primary" id="btnSubmit"
                  style="background:#065F46; padding:0 28px; font-size:14px; font-weight:700;">
            <x-icon name="send" :size="16" /> Kirim Pengajuan Surat
          </button>
        </div>
      </div>
    </div>

  </form>
</div>

@push('scripts')
<script>
/* ──────────────────────────────────────────────────────────────
   Konstanta dari PHP
────────────────────────────────────────────────────────────── */
const PERSYARATAN    = {!! json_encode($persyaratanMap, $jsonFlags) !!};
const BIODATA_KOSONG = {!! json_encode($biodataKosong, $jsonFlags) !!};
const PERIODE_CUTI   = {!! json_encode($periodeCuti ?? '1', $jsonFlags) !!};
const PERIODE_AKTIF  = {!! json_encode($periodeAktif ?? '1', $jsonFlags) !!};
const PERIODE_MUTASI = {!! json_encode($periodeMutasi ?? '1', $jsonFlags) !!};
const ACTIVE_PENGAJUAN = {!! json_encode($activePengajuanJenisIds ?? [], $jsonFlags) !!};
const MAX_SIZE = 5 * 1024 * 1024;
const EXT_BOLEH = ['pdf', 'jpg', 'jpeg', 'png'];

let lastSlotKey = null;
let genericDt   = new DataTransfer();
let currentStep = 1;

const $ = (id) => document.getElementById(id);

/* ──────────────────────────────────────────────────────────────
   Utilitas DOM
────────────────────────────────────────────────────────────── */
function el(tag, attrs, children) {
  const node = document.createElement(tag);
  Object.keys(attrs || {}).forEach((k) => {
    if (k === 'text') node.textContent = attrs[k];
    else if (k === 'class') node.className = attrs[k];
    else node.setAttribute(k, attrs[k]);
  });
  (children || []).forEach((c) => node.appendChild(c));
  return node;
}

function showError(msg, focusEl) {
  const box = $('formError'), txt = $('formErrorText');
  if (txt) txt.textContent = msg;
  box.style.display = 'flex';
  box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  if (focusEl && typeof focusEl.focus === 'function') focusEl.focus();
  return false;
}
function clearError() { $('formError').style.display = 'none'; }

function formatSize(bytes) {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

function cekFile(file) {
  const ext = file.name.split('.').pop().toLowerCase();
  if (EXT_BOLEH.indexOf(ext) === -1) return 'Format harus PDF, JPG, atau PNG';
  if (file.size > MAX_SIZE) return 'Ukuran melebihi batas 5MB';
  return null;
}

/* ──────────────────────────────────────────────────────────────
   Wizard Navigation
────────────────────────────────────────────────────────────── */
function goStep(target) {
  clearError();

  // Sembunyikan panel lama, tampilkan baru
  document.querySelectorAll('.wizard-panel').forEach((p) => p.classList.remove('active'));
  document.querySelectorAll('.wizard-step').forEach((s) => {
    const n = parseInt(s.dataset.step);
    s.classList.remove('active', 'done');
    if (n < target)  s.classList.add('done');
    if (n === target) s.classList.add('active');
  });

  const panel = $('wPanel-' + target);
  if (panel) {
    panel.classList.add('active');
    panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
  currentStep = target;

  // Populate ringkasan di Step 4
  if (target === 4) buildConfirmSummary();
}

function validateStep2ThenGo() {
  clearError();
  const j = jenisTerpilih();

  // Cek Anti-Spam
  if (ACTIVE_PENGAJUAN && ACTIVE_PENGAJUAN[j.id]) {
    return showError('Pengajuan ditolak: Anda masih memiliki permohonan surat ' + j.nama + ' yang sedang diproses. Mohon tunggu sampai selesai.');
  }

  // Cek Periode
  const namaLower = (j.nama || '').toLowerCase();
  const isCuti   = namaLower.includes('cuti') && !namaLower.includes('setelah');
  const isAktif  = namaLower.includes('aktif') || (namaLower.includes('cuti') && namaLower.includes('setelah'));
  const isMutasi = namaLower.includes('mutasi') || namaLower.includes('keluar');

  if (isCuti   && PERIODE_CUTI   === '0') return showError('Layanan Draf Prasyarat SK Cuti Kuliah sedang DITUTUP / bukan periode cuti sesuai Kalender Akademik Universitas.');
  if (isAktif  && PERIODE_AKTIF  === '0') return showError('Layanan Draf Prasyarat SK Aktif Kembali sedang DITUTUP / bukan periode aktif kembali sesuai Kalender Akademik Universitas.');
  if (isMutasi && PERIODE_MUTASI === '0') return showError('Layanan Draf Prasyarat SK Mutasi / Pindah Kuliah sedang DITUTUP sesuai Kalender Akademik Universitas.');

  // Cek Alasan untuk Draf Prasyarat SK (Wajib untuk Cuti & Mutasi, Aktif Kuliah TIDAK butuh alasan)
  if (isCuti) {
    const alasanInp = $('alasan_persetujuan');
    if (!alasanInp || !alasanInp.value.trim()) {
      return showError('Alasan pengajuan wajib diisi untuk permohonan draf prasyarat SK Cuti ini.', alasanInp);
    }
  }
  if (isMutasi) {
    const ptInp = $('tujuan_surat');
    if (!ptInp || !ptInp.value.trim()) {
      return showError('Nama Perguruan Tinggi Tujuan wajib diisi untuk permohonan mutasi ini.', ptInp);
    }
    const alasanInp = ($('keperluan') && $('keperluan').value.trim()) ? $('keperluan') : $('alasan_persetujuan');
    if (!alasanInp || !alasanInp.value.trim()) {
      return showError('Alasan pengajuan wajib diisi untuk permohonan mutasi ini.', $('keperluan'));
    }
  }
  if (isAktif) {
    const semInp = $('semester');
    if (!semInp || !semInp.value.trim()) {
      return showError('Keterangan Semester Cuti wajib dipilih terlebih dahulu.', semInp);
    }
  }

  // Cek Biodata
  if (j.biodata && BIODATA_KOSONG.length) return showError('Lengkapi dulu biodata di halaman Profil: ' + BIODATA_KOSONG.join(', ') + '.');

  // Cek Tujuan
  if (j.tujuan && !$('tujuan_surat').value.trim()) return showError('Tujuan Surat wajib diisi.', $('tujuan_surat'));

  // Cek Keperluan
  if (j.keperluan) {
    if (j.opsi.length && !$('keperluan_select').value) return showError('Pilih keperluan surat terlebih dahulu.', $('keperluan_select'));
    if (!j.opsi.length && !$('keperluan').value.trim()) return showError('Keperluan surat wajib diisi.', $('keperluan'));
  }

  // Cek Field Dinamis
  const grupKosong = Array.from(document.querySelectorAll('.field-dinamis')).find((w) => {
    if (w.style.display === 'none' || w.dataset.optional === '1') return false;
    const inp = w.querySelector('input, select, textarea');
    return inp && !inp.value.trim();
  });
  if (grupKosong) {
    const nama = grupKosong.querySelector('label').childNodes[0].textContent.trim();
    return showError(nama + ' wajib diisi.', grupKosong.querySelector('input, select, textarea'));
  }

  // Cek Kelompok
  if (j.kategori === 'KELOMPOK') {
    const setengah = daftarAnggota().find((a) => (a.nama && !a.nim) || (!a.nama && a.nim));
    if (setengah) return showError('Data anggota kelompok belum lengkap: isi nama dan NIM, atau hapus baris yang kosong.');
  }

  goStep(3);
}

function validateStep3ThenGo() {
  clearError();

  // Cek berkas wajib
  const kartu = Array.from(document.querySelectorAll('.slot-card'));
  const belumAda = kartu.filter((k) => {
    if (k.dataset.wajib !== '1') return false;
    const inp = k.querySelector('input[type="file"]');
    return !inp || !inp.files || !inp.files.length;
  });
  if (belumAda.length) {
    const nama = belumAda[0].dataset.nama || 'Berkas wajib';
    belumAda[0].classList.add('slot-error');
    belumAda[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    return showError(nama + ' wajib diunggah sebelum melanjutkan.');
  }

  goStep(4);
}

function buildConfirmSummary() {
  const j = jenisTerpilih();
  const summary = $('confirmSummary');
  if (!summary) return;

  const berkasList = Array.from(document.querySelectorAll('.slot-card')).map((k) => {
    const inp = k.querySelector('input[type="file"]');
    const file = inp && inp.files && inp.files[0];
    return '<li>' + k.dataset.nama + ': ' + (file ? '<strong>' + file.name + '</strong>' : '<em class="text-muted">Kosong</em>') + '</li>';
  }).join('');

  summary.innerHTML = `
    <dl class="data-list" style="font-size:13px;">
      <dt>Jenis Surat</dt><dd>${j.nama}</dd>
      <dt>Mahasiswa</dt><dd>{{ $mahasiswa->nama }} ({{ $mahasiswa->nim }})</dd>
      <dt>Program Studi</dt><dd>{{ \App\Services\SuratService::prodiResmi($mahasiswa->program_studi) }}</dd>
    </dl>
    ${berkasList ? '<ul style="margin:10px 0 0 16px; font-size:12.5px; line-height:1.7;">' + berkasList + '</ul>' : ''}
  `;
}

/* ──────────────────────────────────────────────────────────────
   Jenis Surat Helpers
────────────────────────────────────────────────────────────── */
function jenisTerpilih() {
  const sel = $('jenis_surat_id');
  const opt = sel.options[sel.selectedIndex];
  let opsi = [];
  try { opsi = JSON.parse(opt.dataset.opsi || '[]'); } catch (e) { opsi = []; }
  return {
    id: parseInt(sel.value, 10),
    nama: opt.dataset.nama || opt.text,
    kategori: opt.dataset.kategori,
    fields: (opt.dataset.fields || '').split(',').map((s) => s.trim()).filter(Boolean),
    tujuan: opt.dataset.tujuan === '1',
    labelTujuan: opt.dataset.labelTujuan || 'Tujuan Surat',
    keperluan: opt.dataset.keperluan === '1',
    opsi: opsi,
    layout: opt.dataset.layout,
    biodata: opt.dataset.biodata === '1',
    instruksi: opt.dataset.instruksi || '',
  };
}

function setAktif(wrapper, aktif) {
  wrapper.style.display = aktif ? 'block' : 'none';
  wrapper.querySelectorAll('input, select, textarea').forEach((c) => {
    c.disabled = !aktif;
    if (!aktif) c.value = '';
  });
}

function updateJenisSurat() {
  const j = jenisTerpilih();
  const namaLower = (j.nama || '').toLowerCase();

  // Tujuan surat — label & placeholder dinamis berdasarkan jenis
  const fgTujuan = $('fieldGroup-tujuan_surat');
  const inTujuan = $('tujuan_surat');
  const lbTujuan = $('labelTujuan');
  const htTujuan = $('hintTujuan');
  fgTujuan.style.display = j.tujuan ? 'block' : 'none';
  inTujuan.disabled = !j.tujuan;
  if (!j.tujuan) inTujuan.value = '';

  // Tentukan label & placeholder berdasarkan jenis surat
  if (j.tujuan) {
    const isMutasiOrPindah = namaLower.includes('mutasi') || namaLower.includes('pindah') || namaLower.includes('keluar');
    const isObservasiMagang = namaLower.includes('observ') || namaLower.includes('penelitian') || namaLower.includes('magang') || namaLower.includes('praktik');

    if (isMutasiOrPindah) {
      lbTujuan.textContent = j.labelTujuan !== 'Tujuan Surat' ? j.labelTujuan : 'Nama Universitas / Perguruan Tinggi Tujuan';
      inTujuan.placeholder = 'mis. Universitas Padjadjaran, Bandung';
      if (htTujuan) { htTujuan.textContent = 'Isi dengan nama perguruan tinggi tujuan pindah kuliah.'; htTujuan.style.display = 'block'; }
    } else if (isObservasiMagang) {
      lbTujuan.textContent = j.labelTujuan !== 'Tujuan Surat' ? j.labelTujuan : 'Nama Instansi / Sekolah / Lembaga Tujuan';
      inTujuan.placeholder = 'mis. Kepala Sekolah SDN 1 Cirebon / Direktur PT Djarum';
      if (htTujuan) { htTujuan.textContent = 'Isi dengan nama instansi, sekolah, atau lembaga tempat observasi/magang/penelitian.'; htTujuan.style.display = 'block'; }
    } else {
      lbTujuan.textContent = j.labelTujuan || 'Tujuan Surat';
      inTujuan.placeholder = 'mis. Kepala Dinas Pendidikan Kota Cirebon';
      if (htTujuan) { htTujuan.textContent = ''; htTujuan.style.display = 'none'; }
    }
  }

  // Keperluan
  const grup = $('fieldGroup-keperluan');
  const ta = $('keperluan'), sl = $('keperluan_select');
  grup.style.display = j.keperluan ? 'block' : 'none';
  if (j.keperluan && j.opsi.length) {
    const lama = sl.value;
    sl.innerHTML = '<option value="">Pilih Keperluan</option>';
    j.opsi.forEach((o) => sl.appendChild(el('option', { value: o, text: o })));
    if (j.opsi.indexOf(lama) !== -1) sl.value = lama;
    sl.disabled = false; sl.style.display = 'block';
    ta.disabled = true; ta.style.display = 'none'; ta.value = '';
  } else {
    sl.disabled = true; sl.style.display = 'none';
    ta.disabled = !j.keperluan; ta.style.display = 'block';
    if (!j.keperluan) ta.value = '';
  }

  // Field dinamis
  document.querySelectorAll('.field-dinamis').forEach((w) => {
    setAktif(w, j.fields.indexOf(w.id.replace('fieldGroup-', '')) !== -1);
  });

  // ── Auto-detect Ganjil/Genap dari pilihan Semester ──────────
  const semesterSel   = $('semester');
  const semesterJenis = $('semester_jenis');
  const defaultSemester = '{{ $mahasiswa->semester ?? "" }}';

  if (semesterSel && semesterJenis) {
    // Jika semester aktif dan belum dipilih, isi otomatis dari profil mahasiswa jika ada
    if (!semesterSel.value && defaultSemester && !semesterSel.disabled) {
      semesterSel.value = defaultSemester;
    }

    const syncGanjilGenap = function () {
      const val = parseInt(semesterSel.value, 10);
      if (!isNaN(val) && val > 0) {
        semesterJenis.value = val % 2 === 1 ? 'Ganjil' : 'Genap';
      } else {
        semesterJenis.value = '';
      }
    };

    if (!semesterSel.dataset.autoGanjilGenap) {
      semesterSel.dataset.autoGanjilGenap = '1';
      semesterSel.addEventListener('change', syncGanjilGenap);
      semesterSel.addEventListener('input', syncGanjilGenap);

      // Kunci semester_jenis agar tidak bisa diubah salah secara manual
      semesterJenis.addEventListener('mousedown', function(e) {
        e.preventDefault();
      });
      semesterJenis.addEventListener('keydown', function(e) {
        if (e.key !== 'Tab') { e.preventDefault(); }
      });
    }

    syncGanjilGenap();
  }
  // ────────────────────────────────────────────────────────────
  const judul = $('judul_kegiatan');
  if (judul) {
    judul.classList.toggle('uc', j.layout === 'SK_PEMBIMBING');
    if (j.layout === 'SK_PEMBIMBING') judul.value = judul.value.toUpperCase();
  }

  // Anggota kelompok
  $('groupAnggota').style.display = j.kategori === 'KELOMPOK' ? 'block' : 'none';
  if (j.kategori === 'KELOMPOK' && $('anggotaRows').children.length === 0) tambahAnggota();

  $('fieldGroup-keterangan').style.display = j.layout === 'UMUM' ? 'block' : 'none';
  $('biodataWarning').style.display = (j.biodata && BIODATA_KOSONG.length) ? 'flex' : 'none';

  // DocuSign & Periode (gunakan namaLower yang sudah dideklarasikan di atas)
  const isCuti   = namaLower.includes('cuti') && !namaLower.includes('setelah');
  const isAktif  = namaLower.includes('aktif') || (namaLower.includes('cuti') && namaLower.includes('setelah'));
  const isMutasi = namaLower.includes('mutasi') || namaLower.includes('keluar');
  const isDocuSign = isCuti || isAktif || isMutasi;

  const docCard   = $('docusignCard');
  const perBanner = $('periodeClosedBanner');
  const perText   = $('periodeClosedText');
  const pendBanner = $('pendingPengajuanBanner');
  const pendText   = $('pendingPengajuanText');
  const btnDl     = $('btnDownloadTemplate');

  // Anti-Spam check
  if (ACTIVE_PENGAJUAN && ACTIVE_PENGAJUAN[j.id]) {
    pendBanner.style.display = 'flex';
    pendText.innerHTML = '<strong>Pengajuan Sedang Berjalan:</strong> Anda memiliki pengajuan <u>' + j.nama + '</u> yang masih diproses (Status: ' + ACTIVE_PENGAJUAN[j.id] + '). Sistem membatasi pengajuan ganda; mohon tunggu hingga selesai.';
  } else {
    pendBanner.style.display = 'none';
  }

  let isClosed = false, closedMsg = '', tmplType = 'cuti';
  if (isCuti)   { tmplType = 'cuti';   if (PERIODE_CUTI   === '0') { isClosed = true; closedMsg = 'Layanan Draf Prasyarat SK Cuti Kuliah sedang DITUTUP / bukan periode cuti sesuai Kalender Akademik Universitas.'; } }
  if (isAktif)  { tmplType = 'aktif';  if (PERIODE_AKTIF  === '0') { isClosed = true; closedMsg = 'Layanan Draf Prasyarat SK Aktif Kembali sedang DITUTUP / bukan periode aktif kembali sesuai Kalender Akademik Universitas.'; } }
  if (isMutasi) { tmplType = 'mutasi'; if (PERIODE_MUTASI === '0') { isClosed = true; closedMsg = 'Layanan Draf Prasyarat SK Mutasi / Pindah Kuliah sedang DITUTUP sesuai Kalender Akademik Universitas.'; } }

  if (isDocuSign) {
    docCard.style.display = 'block';

    const boxAlasan = $('boxAlasanPersetujuan');
    const promptEl = $('alasanPrompt');
    const petunjukAlasan = $('petunjukAlasan');
    const butuhAlasan = isCuti;

    if (boxAlasan) {
      boxAlasan.style.display = butuhAlasan ? 'block' : 'none';
    }
    if (petunjukAlasan) {
      petunjukAlasan.style.display = butuhAlasan ? 'list-item' : 'none';
    }

    const draftUrls = {
      cuti: '{{ route("letter-request.draft", "cuti") }}',
      mutasi: '{{ route("letter-request.draft", "mutasi") }}',
      aktif: '{{ route("letter-request.draft", "aktif") }}'
    };

    const updateDraftLink = function () {
      if (isClosed) {
        btnDl.style.opacity = '0.5';
        btnDl.style.pointerEvents = 'none';
        btnDl.removeAttribute('href');
        if (promptEl) promptEl.style.display = 'none';
        return;
      }

      const baseUrl = draftUrls[tmplType] || '{{ url("/persetujuan/draf") }}/' + tmplType;

      // Khusus Aktif Kuliah: gunakan field semester asli di bagian bawah
      if (isAktif) {
        const semEl = $('semester');
        const semVal = semEl ? semEl.value.trim() : '';
        if (semVal.length > 0) {
          btnDl.style.opacity = '1';
          btnDl.style.pointerEvents = 'auto';
          btnDl.href = baseUrl + '?semester_cuti=' + encodeURIComponent(semVal);
          if (promptEl) promptEl.style.display = 'none';
        } else {
          btnDl.style.opacity = '0.5';
          btnDl.style.pointerEvents = 'none';
          btnDl.removeAttribute('href');
          if (promptEl) promptEl.style.display = 'flex';
        }
        return;
      }

      // Mutasi: gunakan field asli di bagian bawah (Nama PT Tujuan & Alasan Pengajuan)
      if (isMutasi) {
        const ptEl = $('tujuan_surat');
        const alasanEl = ($('keperluan') && $('keperluan').value.trim()) ? $('keperluan') : $('alasan_persetujuan');
        const ptVal = ptEl ? ptEl.value.trim() : '';
        const alasanVal = alasanEl ? alasanEl.value.trim() : '';

        if (ptVal.length > 0 && alasanVal.length > 0) {
          btnDl.style.opacity = '1';
          btnDl.style.pointerEvents = 'auto';
          btnDl.href = baseUrl + '?alasan=' + encodeURIComponent(alasanVal) + '&nama_pt=' + encodeURIComponent(ptVal);
          if (promptEl) promptEl.style.display = 'none';
        } else {
          btnDl.style.opacity = '0.5';
          btnDl.style.pointerEvents = 'none';
          btnDl.removeAttribute('href');
          if (promptEl) promptEl.style.display = 'flex';
        }
        return;
      }

      // Cuti: wajib alasan dari alasan_persetujuan atau keperluan
      const inAlasan = ($('alasan_persetujuan') && $('alasan_persetujuan').value.trim()) ? $('alasan_persetujuan') : $('keperluan');
      const val = inAlasan ? inAlasan.value.trim() : '';
      if (val.length > 0) {
        btnDl.style.opacity = '1';
        btnDl.style.pointerEvents = 'auto';
        btnDl.href = baseUrl + '?alasan=' + encodeURIComponent(val);
        if (promptEl) promptEl.style.display = 'none';
      } else {
        btnDl.style.opacity = '0.5';
        btnDl.style.pointerEvents = 'none';
        btnDl.removeAttribute('href');
        if (promptEl) promptEl.style.display = 'flex';
      }
    };

    const alasanInp = $('alasan_persetujuan');
    if (alasanInp) alasanInp.oninput = updateDraftLink;
    const tujuanInp = $('tujuan_surat');
    if (tujuanInp) tujuanInp.oninput = updateDraftLink;
    const keperluanInp = $('keperluan');
    if (keperluanInp) keperluanInp.oninput = updateDraftLink;
    const semesterInp = $('semester');
    if (semesterInp) {
      semesterInp.onchange = updateDraftLink;
      semesterInp.oninput = updateDraftLink;
    }
    updateDraftLink();

    if (isClosed) {
      perBanner.style.display = 'flex';
      perText.innerHTML = '<strong>Pemberitahuan Kalender Akademik:</strong> ' + closedMsg;
    } else {
      perBanner.style.display = 'none';
    }
  } else {
    docCard.style.display = 'none';
    perBanner.style.display = 'none';
  }

  rebuildSlots();
}

/* ──────────────────────────────────────────────────────────────
   Anggota Kelompok
────────────────────────────────────────────────────────────── */
function renumberAnggota() {
  document.querySelectorAll('#anggotaRows > div').forEach((baris, i) => {
    const idx = i + 2;
    const badge = baris.querySelector('.no-badge');
    if (badge) badge.textContent = 'No. ' + idx;
    const inNama = baris.querySelector('input[name="anggota_nama[]"]');
    if (inNama) inNama.placeholder = 'Nama anggota ' + idx;
    const inNim = baris.querySelector('input[name="anggota_nim[]"]');
    if (inNim) inNim.placeholder = 'NIM anggota ' + idx;
  });
}

function tambahAnggota() {
  const idx = $('anggotaRows').children.length + 2;
  const baris = el('div', { class: 'grid-2 anggota-row', style: 'margin-bottom:8px; align-items:center;' }, [
    el('div', { style: 'display:flex; align-items:center; gap:8px;' }, [
      el('span', { class: 'badge no-badge anggota-no-badge', style: 'font-size:11px; padding:3px 8px; font-weight:600; flex-shrink:0;', text: 'No. ' + idx }),
      el('input', { type: 'text', name: 'anggota_nama[]', placeholder: 'Nama anggota ' + idx, style: 'flex:1;' }),
    ]),
    el('div', { style: 'display:flex; gap:6px;' }, [
      el('input', { type: 'text', name: 'anggota_nim[]', placeholder: 'NIM anggota ' + idx, style: 'flex:1;' }),
      el('button', { type: 'button', class: 'btn btn-outline btn-sm', text: 'Hapus' }),
    ]),
  ]);
  baris.querySelector('button').addEventListener('click', () => { baris.remove(); renumberAnggota(); });
  $('anggotaRows').appendChild(baris);
}

function daftarAnggota() {
  const hasil = [];
  document.querySelectorAll('#anggotaRows > div').forEach((row) => {
    hasil.push({
      nama: row.querySelector('input[name="anggota_nama[]"]').value.trim(),
      nim: row.querySelector('input[name="anggota_nim[]"]').value.trim(),
    });
  });
  return hasil;
}

/* ──────────────────────────────────────────────────────────────
   Upload Berkas
────────────────────────────────────────────────────────────── */
function persyaratanAktif() {
  const j = jenisTerpilih();
  const varian = j.opsi.length ? $('keperluan_select').value : null;
  return (PERSYARATAN[j.id] || []).filter((p) => p.varian === null || (varian !== null && p.varian === varian));
}

function rebuildSlots() {
  const j = jenisTerpilih();
  const varian = j.opsi.length ? $('keperluan_select').value : '';
  const key = j.id + '|' + varian;
  if (key === lastSlotKey) return;
  lastSlotKey = key;

  const daftar = persyaratanAktif();
  const wadah = $('slotContainer');
  wadah.innerHTML = '';

  const generik = daftar.length === 0;
  $('genericUpload').style.display = generik ? 'block' : 'none';
  $('fileInput').disabled = !generik;

  if (j.instruksi) {
    $('instruksiBerkas').textContent = j.instruksi;
  } else if (!generik) {
    $('instruksiBerkas').textContent = 'Unggah berkas persyaratan berikut (format PDF, JPG, atau PNG, maks. 5MB per berkas).';
  } else {
    $('instruksiBerkas').textContent = 'Jenis surat ini tidak memerlukan berkas persyaratan wajib. Anda dapat melampirkan berkas pendukung opsional jika diperlukan.';
  }

  daftar.forEach((p) => {
    const input = el('input', { type: 'file', name: 'berkas[' + p.id + ']', accept: '.pdf,.jpg,.jpeg,.png', style: 'display:none;' });
    const info = el('p', { class: 'text-muted', style: 'margin:0; font-size:12px;', text: 'Belum ada berkas dipilih' });
    const tombolPilih = el('button', { type: 'button', class: 'btn btn-outline btn-sm', text: 'Pilih Berkas' });
    const tombolHapus = el('button', { type: 'button', class: 'btn btn-outline btn-sm', text: 'Hapus', style: 'display:none;' });
    const badge = el('span', { class: 'badge ' + (p.wajib ? 'badge-revisi' : 'badge-diajukan'), text: p.wajib ? 'Wajib' : 'Opsional' });

    const kartu = el('div', { class: 'slot-card', 'data-id': String(p.id), 'data-wajib': p.wajib ? '1' : '0', 'data-nama': p.nama }, [
      el('div', { style: 'display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; margin-bottom:8px;' }, [
        el('span', { class: 'slot-card-title', text: p.nama, style: 'font-weight:600; font-size:13.5px;' }), badge,
      ]),
      el('div', { class: 'slot-zone' }, [
        el('div', { style: 'min-width:0; flex:1;' }, [info]),
        el('div', { style: 'display:flex; gap:6px;' }, [tombolPilih, tombolHapus]),
      ]),
      input,
    ]);

    input.addEventListener('change', () => {
      const file = input.files[0];
      if (!file) return;
      const err = cekFile(file);
      if (err) { showError(err); input.value = ''; return; }
      info.textContent = file.name + ' (' + formatSize(file.size) + ')';
      tombolHapus.style.display = '';
      kartu.classList.remove('slot-error');
      kartu.classList.add('slot-ok');
    });
    tombolPilih.addEventListener('click', () => input.click());
    tombolHapus.addEventListener('click', () => {
      input.value = '';
      info.textContent = 'Belum ada berkas dipilih';
      tombolHapus.style.display = 'none';
      kartu.classList.remove('slot-ok');
    });

    kartu.addEventListener('dragover', (e) => { e.preventDefault(); kartu.querySelector('.slot-zone').classList.add('dragover'); });
    kartu.addEventListener('dragleave', () => kartu.querySelector('.slot-zone').classList.remove('dragover'));
    kartu.addEventListener('drop', (e) => {
      e.preventDefault();
      kartu.querySelector('.slot-zone').classList.remove('dragover');
      if (e.dataTransfer.files.length) {
        const dt = new DataTransfer();
        dt.items.add(e.dataTransfer.files[0]);
        input.files = dt.files;
        input.dispatchEvent(new Event('change'));
      }
    });

    wadah.appendChild(kartu);
  });
}

/* ──────────────────────────────────────────────────────────────
   Generic Upload
────────────────────────────────────────────────────────────── */
function renderGenericList() {
  const ul = $('fileList');
  ul.innerHTML = '';
  Array.from(genericDt.files).forEach((f, idx) => {
    const item = el('div', { class: 'upload-file-item' }, [
      el('div', { class: 'file-icon' }, [el('span', { text: f.name.split('.').pop().toUpperCase(), style: 'font-size:10px; font-weight:700;' })]),
      el('div', { style: 'flex:1; min-width:0;' }, [
        el('p', { class: 'upload-filename', style: 'margin:0; font-weight:600; font-size:13px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;', text: f.name }),
        el('p', { class: 'upload-filesize text-muted', style: 'margin:0; font-size:12px;', text: formatSize(f.size) }),
      ]),
      Object.assign(el('button', { type: 'button', class: 'btn btn-outline btn-sm', text: 'Hapus' }), {
        onclick: () => {
          const dt2 = new DataTransfer();
          Array.from(genericDt.files).forEach((ff, i) => { if (i !== idx) dt2.items.add(ff); });
          genericDt = dt2;
          $('fileInput').files = genericDt.files;
          renderGenericList();
        },
      }),
    ]);
    ul.appendChild(item);
  });
}

function tambahFileGenerik(files) {
  Array.from(files).forEach((f) => genericDt.items.add(f));
  $('fileInput').files = genericDt.files;
  renderGenericList();
}

/* ──────────────────────────────────────────────────────────────
   Form Submit Final Validation
────────────────────────────────────────────────────────────── */
$('pengajuanForm').addEventListener('submit', function (e) {
  clearError();
  const j = jenisTerpilih();

  if (ACTIVE_PENGAJUAN && ACTIVE_PENGAJUAN[j.id]) {
    e.preventDefault();
    return showError('Pengajuan ditolak: Anda masih memiliki permohonan surat ' + j.nama + ' yang sedang diproses. Mohon tunggu sampai selesai.');
  }

  const namaLower = (j.nama || '').toLowerCase();
  if (namaLower.includes('cuti') && !namaLower.includes('setelah') && PERIODE_CUTI   === '0') { e.preventDefault(); return showError('Layanan Draf Prasyarat SK Cuti Kuliah sedang DITUTUP sesuai Kalender Akademik Universitas.'); }
  if ((namaLower.includes('aktif') || (namaLower.includes('cuti') && namaLower.includes('setelah'))) && PERIODE_AKTIF === '0') { e.preventDefault(); return showError('Layanan Draf Prasyarat SK Aktif Kembali sedang DITUTUP sesuai Kalender Akademik Universitas.'); }
  if ((namaLower.includes('mutasi') || namaLower.includes('keluar')) && PERIODE_MUTASI === '0') { e.preventDefault(); return showError('Layanan Draf Prasyarat SK Mutasi / Pindah Kuliah sedang DITUTUP sesuai Kalender Akademik Universitas.'); }

  if (!$('checkPernyataan').checked) {
    e.preventDefault();
    return showError('Harap beri centang pada pernyataan kebenaran data sebelum mengirim.');
  }

  $('btnSubmit').disabled = true;
  $('btnSubmit').textContent = 'Mengirim Permohonan...';
});

/* ──────────────────────────────────────────────────────────────
   Event Listeners & Init
────────────────────────────────────────────────────────────── */
$('jenis_surat_id').addEventListener('change', updateJenisSurat);
$('keperluan_select').addEventListener('change', rebuildSlots);
$('btnTambahAnggota').addEventListener('click', tambahAnggota);

const upBox = $('uploadBox');
if (upBox) {
  upBox.addEventListener('click', () => $('fileInput').click());
  $('fileInput').addEventListener('change', (e) => tambahFileGenerik(e.target.files));
  upBox.addEventListener('dragover', (e) => { e.preventDefault(); upBox.classList.add('dragover'); });
  upBox.addEventListener('dragleave', () => upBox.classList.remove('dragover'));
  upBox.addEventListener('drop', (e) => {
    e.preventDefault(); upBox.classList.remove('dragover');
    if (e.dataTransfer.files.length) tambahFileGenerik(e.dataTransfer.files);
  });
}

// Navigasi interaktif indikator langkah wizard
document.querySelectorAll('.wizard-step').forEach((s) => {
  s.style.cursor = 'pointer';
  s.addEventListener('click', () => {
    const target = parseInt(s.dataset.step, 10);
    if (target === currentStep) return;
    if (target < currentStep) {
      goStep(target);
    } else if (currentStep === 1 && target === 2) {
      goStep(2);
    } else if (currentStep === 2 && target === 3) {
      validateStep2ThenGo();
    } else if (currentStep === 3 && target === 4) {
      validateStep3ThenGo();
    }
  });
});

updateJenisSurat();
</script>
@endpush
@endsection
