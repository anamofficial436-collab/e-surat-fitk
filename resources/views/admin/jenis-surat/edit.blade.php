@extends('layouts.app', ['pageTitle' => 'Word Editor Naskah Surat — ' . $jenis->nama])

@section('content')
@php
  $layoutOptions = config('surat.layout_surat', [
    'UMUM'             => 'Layout Umum (Teks Bebas)',
    'BEASISWA'         => 'Surat Rekomendasi Beasiswa',
    'KETERANGAN_LULUS' => 'Surat Keterangan Lulus',
    'IZIN_OBSERVASI'   => 'Surat Permohonan Izin Observasi',
    'SK_PEMBIMBING'    => 'Surat Keputusan Pembimbing Skripsi',
    'SK_CUTI'          => 'SK Cuti Kuliah Mahasiswa S1',
    'SK_AKTIF'         => 'SK Aktif Kuliah Setelah Cuti',
    'SK_MUTASI'        => 'Surat Pengantar Mutasi Kuliah (Keluar)',
  ]);
  $fieldTambahanDef = config('surat.field_tambahan', []);
  $cekFields        = array_filter(array_map('trim', explode(',', (string)$jenis->field_relevan)));

  // Pastikan konten TIDAK BOLEH KOSONG — ambil dari DB atau gunakan default
  $rawFromDb = $jenis->content_template ?? '';
  $isEmpty   = empty(trim($rawFromDb)) || trim($rawFromDb) === '<p><br></p>';
  $currentContent = $isEmpty
      ? \App\Services\SuratService::getDefaultContentTemplateFor($jenis)
      : $rawFromDb;

  // Tangani konten lama (plain text era migrasi lama) — wrap jadi HTML jika belum ada tag
  if (!str_contains($currentContent, '<') && strlen($currentContent) > 10) {
      $currentContent = '<p>' . nl2br(e($currentContent)) . '</p>';
  }

  // Konversikan class-based .kop menjadi inline style agar Quill bisa render
  // (Quill strips external class styles, jadi harus full inline)
  $currentContent = str_replace(
      '<div class="kop">',
      '<div style="display:flex; align-items:flex-start; gap:14px; border-bottom:3px double #000; padding-bottom:10px; margin-bottom:14px;">',
      $currentContent
  );
  $currentContent = str_replace(
      '<img class="kop-logo"',
      '<img style="width:76px; height:auto; flex-shrink:0;"',
      $currentContent
  );
  $currentContent = str_replace(
      '<div class="kop-teks">',
      '<div style="flex:1; text-align:center; line-height:1.3;">',
      $currentContent
  );
  $currentContent = str_replace(
      '<div class="kop-nama kop-nama-1">',
      '<div style="font-weight:bold; font-size:12.5pt; line-height:1.25;">',
      $currentContent
  );
  $currentContent = str_replace(
      '<div class="kop-nama">',
      '<div style="font-weight:bold; font-size:11pt; line-height:1.25;">',
      $currentContent
  );
  $currentContent = str_replace(
      '<div class="kop-alamat">',
      '<div style="font-size:8.5pt; line-height:1.3; margin-top:3px;">',
      $currentContent
  );

  // Kondisional Lembar Persetujuan
  $isApprovalType = in_array($jenis->layout_surat, ['SK_CUTI', 'SK_AKTIF', 'SK_MUTASI'])
      || in_array($jenis->kode_jenis, ['SKCUTIKULI', 'SKAKTIFSET', 'SURATPENGA'])
      || str_contains(strtolower($jenis->nama), 'cuti')
      || str_contains(strtolower($jenis->nama), 'aktif setelah')
      || str_contains(strtolower($jenis->nama), 'mutasi');
@endphp

{{-- Native MS Word WYSIWYG Editor --}}

<div style="max-width:1200px; margin:0 auto; padding-bottom:50px;">

  {{-- ===== HEADER NAVIGASI & INFO ===== --}}
  <div class="mb-3">
    <a href="{{ route('admin.jenis-surat.index') }}" class="text-muted"
       style="font-size:13px; display:inline-flex; align-items:center; gap:5px; margin-bottom:10px; text-decoration:none; font-weight:600;">
      ← Kembali ke Daftar Jenis Surat
    </a>
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
      <div>
        <div style="display:flex; align-items:center; gap:10px;">
          <span style="background:#2B579A; color:white; font-size:12px; font-weight:800; padding:4px 8px; border-radius:6px; letter-spacing:0.05em;">
            📄 WORD EDITOR
          </span>
          <h1 style="font-size:22px; margin:0; color:#0f172a; font-weight:800;">{{ $jenis->nama }}</h1>
        </div>
        <p class="text-muted" style="margin:4px 0 0; font-size:13px;">
          Lembar kerja naskah surat lengkap (KOP surat, isi redaksional, penandatangan, hingga tembusan).
        </p>
      </div>
      <div style="display:flex; align-items:center; gap:8px;">
        <a href="{{ route('admin.jenis-surat.persyaratan', $jenis->id) }}"
           class="btn btn-outline btn-sm" style="border-radius:8px; font-weight:600;">
          🗂 Berkas Persyaratan ({{ $jenis->persyaratan_count }})
        </a>
        <button type="button" onclick="previewDoc()" class="btn btn-outline btn-sm"
                style="border-radius:8px; font-weight:600; background:#fff;">
          👁 Preview Dokumen
        </button>
        <button type="button" onclick="submitWordForm()" class="btn btn-primary btn-sm"
                style="background:#065F46; border-color:#065F46; border-radius:8px; font-weight:700; padding:8px 20px;">
          ✓ Simpan Perubahan
        </button>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ route('admin.jenis-surat.update', $jenis->id) }}" id="formEditSurat">
    @csrf
    @method('PUT')
    {{-- Hidden input yang menampung seluruh HTML dokumen --}}
    <input type="hidden" name="content_template" id="content_template_input">

    {{-- ===== WORD DESKTOP APPLICATION WORKSPACE ===== --}}
    <div class="word-app-container"
         style="background:#F1F5F9; border:1.5px solid #CBD5E1; border-radius:14px; overflow:hidden; box-shadow:0 12px 36px rgba(15,23,42,0.12); margin-bottom:24px;">

      {{-- MS Word Title Bar --}}
      <div style="background:#2B579A; color:#FFF; padding:10px 18px; display:flex; align-items:center; justify-content:space-between; user-select:none;">
        <div style="display:flex; align-items:center; gap:12px;">
          <div style="width:26px; height:26px; background:#FFF; border-radius:5px; display:flex; align-items:center; justify-content:center; color:#2B579A; font-weight:900; font-size:16px;">W</div>
          <div>
            <span style="font-size:13.5px; font-weight:700;">Document — {{ $jenis->nama }}</span>
            <span style="font-size:11px; opacity:0.8; margin-left:8px;">[Format Resmi SK / PDF Dekanat FITK]</span>
          </div>
        </div>
        <div style="display:flex; align-items:center; gap:12px; font-size:12px;">
          <span style="display:inline-flex; align-items:center; gap:5px; background:rgba(255,255,255,0.15); padding:3px 10px; border-radius:999px;">
            <span style="width:7px; height:7px; border-radius:50%; background:#4ADE80;"></span>
            Full-Content Editor Aktif
          </span>
          <span style="opacity:0.85;">Ukuran: <strong>A4 (210 × 297 mm)</strong></span>
        </div>
      </div>

      {{-- Ribbon Toolbar Area (Quill toolbar akan dipindah ke sini) --}}
      <div style="background:#FFF; border-bottom:1px solid #CBD5E1; padding:8px 16px;">

        {{-- Tombol Sisipkan Variabel --}}
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
          <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <span style="font-size:11px; font-weight:700; color:#334155; text-transform:uppercase; letter-spacing:0.04em;">
              SISIPKAN VARIABEL:
            </span>
            @php
              $quickVars = [
                '{nomor_surat}'       => 'Nomor Surat Resmi',
                '{tanggal_surat}'     => 'Tanggal Surat (Cirebon, ...)',
                '{nama}'              => 'Nama Lengkap Mahasiswa',
                '{nim}'               => 'NIM Mahasiswa',
                '{program_studi}'     => 'Program Studi Resmi',
                '{semester_romawi}'   => 'Semester Angka Romawi',
                '{tahun_akademik}'    => 'Tahun Akademik',
                '{tujuan_surat}'      => 'Tujuan / Instansi Surat',
                '{mata_kuliah}'       => 'Mata Kuliah',
                '{nama_beasiswa}'     => 'Nama Beasiswa',
                '{pembimbing_1}'      => 'Pembimbing I',
                '{pembimbing_2}'      => 'Pembimbing II',
                '{judul_skripsi}'     => 'Judul Skripsi',
                '{nama_pejabat}'      => 'Nama Pejabat Penandatangan',
                '{nip_pejabat}'       => 'NIP Pejabat',
                '{qr_code}'           => 'Kode QR Verifikasi',
                '{token}'             => 'Token Dokumen',
                '{logo_url}'          => 'Logo Instansi',
              ];
            @endphp
            @foreach ($quickVars as $qVar => $qLbl)
              <button type="button" onclick="insertToEditor('{{ $qVar }}')"
                style="background:#F8FAFC; border:1px solid #CBD5E1; color:#0F172A; font-family:monospace; font-size:11px; padding:3px 7px; border-radius:5px; cursor:pointer; font-weight:600;"
                title="{{ $qLbl }}">{{ $qVar }}</button>
            @endforeach
          </div>
          <div style="display:flex; align-items:center; gap:6px;">
            @if ($isApprovalType)
              <button type="button" onclick="insertApprovalSection()"
                style="font-size:11.5px; padding:4px 10px; background:#ECFDF5; border:1px solid #A7F3D0; color:#065F46; font-weight:700; border-radius:6px; cursor:pointer;"
                title="Sisipkan blok Draf Prasyarat SK di bawah naskah">
                ✓ + Draf Prasyarat SK
              </button>
            @endif
            <button type="button" onclick="resetToOfficialDefault()"
              style="font-size:11.5px; padding:4px 10px; background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; font-weight:600; border-radius:6px; cursor:pointer;">
              Pulihkan Format Asli
            </button>
          </div>
        </div>

        {{-- MS Word Ribbon Toolbar --}}
        <div class="word-ribbon-bar" style="display:flex; align-items:center; flex-wrap:wrap; gap:5px; padding:6px 0 2px; border-top:1px solid #E2E8F0;">
          {{-- Undo / Redo --}}
          <div style="display:inline-flex; border:1px solid #CBD5E1; border-radius:6px; overflow:hidden;">
            <button type="button" onclick="formatDoc('undo')" class="ribbon-btn" title="Undo (Batal Perubahan)">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13"/></svg>
            </button>
            <button type="button" onclick="formatDoc('redo')" class="ribbon-btn" title="Redo (Ulangi)">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 7v6h-6"/><path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7"/></svg>
            </button>
          </div>
          <span class="ribbon-sep"></span>

          {{-- Font Family --}}
          <select onchange="formatDoc('fontName', this.value)" class="ribbon-sel" title="Jenis Huruf">
            <option value="'Times New Roman', Times, serif" selected>Times New Roman</option>
            <option value="Arial, Helvetica, sans-serif">Arial</option>
            <option value="Georgia, serif">Georgia</option>
            <option value="'Courier New', Courier, monospace">Courier New</option>
          </select>

          {{-- Font Size --}}
          <select onchange="formatDoc('fontSize', this.value)" class="ribbon-sel" title="Ukuran Huruf">
            <option value="2">10 pt</option>
            <option value="3" selected>11 pt (Standar Surat)</option>
            <option value="4">12 pt (Sub-Judul)</option>
            <option value="5">14 pt (Judul Surat)</option>
            <option value="6">18 pt (KOP)</option>
          </select>
          <span class="ribbon-sep"></span>

          {{-- B / I / U / S --}}
          <button type="button" onclick="formatDoc('bold')" class="ribbon-btn" title="Tebal (Ctrl+B)"><strong>B</strong></button>
          <button type="button" onclick="formatDoc('italic')" class="ribbon-btn" title="Miring (Ctrl+I)"><em>I</em></button>
          <button type="button" onclick="formatDoc('underline')" class="ribbon-btn" title="Garis Bawah (Ctrl+U)"><u>U</u></button>
          <button type="button" onclick="formatDoc('strikeThrough')" class="ribbon-btn" title="Coret"><s>S</s></button>
          <span class="ribbon-sep"></span>

          {{-- Color Pickers --}}
          <label class="ribbon-color-btn" title="Warna Teks">
            <span style="font-weight:900; border-bottom:3px solid #1E293B; line-height:1; font-size:12px;">A</span>
            <input type="color" onchange="formatDoc('foreColor', this.value)" style="opacity:0; width:1px; height:1px; position:absolute; pointer-events:none;">
          </label>
          <label class="ribbon-color-btn" title="Sorotan Teks (Highlight)">
            <span style="background:#FEF08A; padding:1px 3px; font-weight:800; border-radius:2px; font-size:11px;">ab</span>
            <input type="color" onchange="formatDoc('hiliteColor', this.value)" value="#ffff00" style="opacity:0; width:1px; height:1px; position:absolute; pointer-events:none;">
          </label>
          <span class="ribbon-sep"></span>

          {{-- Alignment --}}
          <button type="button" onclick="formatDoc('justifyLeft')" class="ribbon-btn" title="Rata Kiri">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="17" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="17" y1="18" x2="3" y2="18"/></svg>
          </button>
          <button type="button" onclick="formatDoc('justifyCenter')" class="ribbon-btn" title="Rata Tengah">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="10" x2="6" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="18" y1="18" x2="6" y2="18"/></svg>
          </button>
          <button type="button" onclick="formatDoc('justifyRight')" class="ribbon-btn" title="Rata Kanan">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="21" y1="10" x2="7" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="21" y1="18" x2="7" y2="18"/></svg>
          </button>
          <button type="button" onclick="formatDoc('justifyFull')" class="ribbon-btn" title="Rata Kanan-Kiri (Justify)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="21" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
          </button>
          <span class="ribbon-sep"></span>

          {{-- Lists & Indent --}}
          <button type="button" onclick="formatDoc('insertOrderedList')" class="ribbon-btn" title="Penomoran (1, 2, 3)">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="10" y1="6" x2="21" y2="6"/><line x1="10" y1="12" x2="21" y2="12"/><line x1="10" y1="18" x2="21" y2="18"/><path d="M4 6h1v4"/><path d="M4 10h2"/><path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1"/></svg>
          </button>
          <button type="button" onclick="formatDoc('insertUnorderedList')" class="ribbon-btn" title="Bullet List">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="9" y1="6" x2="20" y2="6"/><line x1="9" y1="12" x2="20" y2="12"/><line x1="9" y1="18" x2="20" y2="18"/><circle cx="4" cy="6" r="1.8" fill="currentColor"/><circle cx="4" cy="12" r="1.8" fill="currentColor"/><circle cx="4" cy="18" r="1.8" fill="currentColor"/></svg>
          </button>
          <button type="button" onclick="formatDoc('outdent')" class="ribbon-btn" title="Kurangi Indentasi">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="7 8 3 12 7 16"/><line x1="21" y1="12" x2="3" y2="12"/><line x1="21" y1="6" x2="11" y2="6"/><line x1="21" y1="18" x2="11" y2="18"/></svg>
          </button>
          <button type="button" onclick="formatDoc('indent')" class="ribbon-btn" title="Tambah Indentasi">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="17 8 21 12 17 16"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="13" y2="6"/><line x1="3" y1="18" x2="13" y2="18"/></svg>
          </button>
          <span class="ribbon-sep"></span>

          {{-- Table Row Actions --}}
          <button type="button" onclick="insertTableRow()" class="ribbon-btn" style="font-size:11px; font-weight:700; padding:4px 8px;" title="Tambah Baris Baru pada Tabel Terpilih">
            + Baris Tabel
          </button>
          <button type="button" onclick="deleteTableRow()" class="ribbon-btn" style="font-size:11px; font-weight:700; padding:4px 8px; color:#DC2626;" title="Hapus Baris Tabel Terpilih">
            - Hapus Baris
          </button>
          <span class="ribbon-sep"></span>

          <button type="button" onclick="formatDoc('removeFormat')" class="ribbon-btn" title="Hapus Format Teks">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
          </button>
        </div>
      </div>

      {{-- MS Word Desk Workspace (grey canvas + white A4 paper) --}}
      <div style="background:#E2E8F0; padding:28px 16px; min-height:850px; display:flex; justify-content:center; overflow-x:auto;">

        {{-- A4 Paper Sheet --}}
        <div class="word-paper-sheet" style="
          width:100%; max-width:820px; min-height:1050px;
          background:#FFF;
          box-shadow: 0 10px 30px rgba(0,0,0,0.18), 0 2px 6px rgba(0,0,0,0.08);
          border-radius:3px; position:relative; display:flex; flex-direction:column;
        ">
          {{-- Margin guide bar --}}
          <div style="height:14px; background:#FAFAFA; border-bottom:1px dashed #E2E8F0; display:flex; align-items:center; justify-content:space-between; padding:0 20px; font-size:9px; color:#94A3B8; user-select:none; flex-shrink:0;">
            <span>← Batas Margin Kiri (2.5 cm)</span>
            <span>Naskah Resmi A4 (Times New Roman 11pt) — WYSIWYG Asli</span>
            <span>Batas Margin Kanan (2.5 cm) →</span>
          </div>

          {{-- ===== NATIVE MS WORD WYSIWYG EDITOR ===== --}}
          {{-- contenteditable="true" menjamin 100% KOP, Tabel, dan Format Utuh Tanpa Di-strip --}}
          <div id="word-editor"
               contenteditable="true"
               spellcheck="false"
               style="
                 border: none !important;
                 outline: none !important;
                 padding: 36px 48px 48px !important;
                 flex: 1;
                 font-family: 'Times New Roman', Times, serif !important;
                 font-size: 11pt !important;
                 line-height: 1.45 !important;
                 color: #000 !important;
                 min-height: 980px;
                 background: #fff;
               "></div>
        </div>
      </div>

      {{-- Status Bar --}}
      <div style="background:#2B579A; color:white; padding:6px 18px; font-size:11.5px; display:flex; align-items:center; justify-content:space-between; border-top:1px solid #1E3A8A; user-select:none;">
        <div style="display:flex; align-items:center; gap:16px;">
          <span>Halaman: <strong>A4 (Kemendikbud & Kemenag)</strong></span>
          <span>Font: <strong>Times New Roman (11pt)</strong></span>
          <span id="word-count-badge">Jumlah Kata: 0</span>
        </div>
        <div style="display:flex; align-items:center; gap:14px;">
          <span>Status: <strong>Siap Simpan & Cetak PDF</strong></span>
          <span>100% Zoom</span>
        </div>
      </div>

    </div>{{-- .word-app-container --}}

    @if ($isApprovalType)
    {{-- ===== KARTU DRAF PRASYARAT SK (hanya untuk SK Cuti, SK Aktif, Mutasi) ===== --}}
    <div class="card" style="padding:22px 24px; border:1.5px solid #065F46; border-radius:14px; margin-bottom:20px; background:#F0FDF4;">
      <div style="display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
        <div>
          <h2 style="font-size:16px; margin:0; font-weight:800; color:#064E3B;">
            ✓ Pengaturan Draf Prasyarat SK &amp; Alur Portal TTD
          </h2>
          <p style="font-size:12.5px; color:#047857; margin:3px 0 0;">
            Atur apakah permohonan surat ini memerlukan draf prasyarat SK dan tentukan pejabat yang memvalidasi.
          </p>
        </div>
        <span class="badge" style="background:#DCFCE7; color:#166534; border:1px solid #86EFAC; font-weight:700; padding:4px 10px;">
          Modul Persetujuan Terintegrasi
        </span>
      </div>

      <div style="background:#FFF; border:1px solid #A7F3D0; border-radius:10px; padding:16px; margin-bottom:14px;">
        <label style="display:flex; align-items:center; gap:10px; font-weight:700; font-size:14px; color:#064E3B; cursor:pointer;">
          <input type="checkbox" name="butuh_persetujuan" id="chk_butuh_persetujuan" value="1"
                 {{ old('butuh_persetujuan', $jenis->requiresApproval()) ? 'checked' : '' }}
                 style="width:18px; height:18px;" onchange="toggleApprovalFlow(this.checked)">
          Aktifkan Draf Prasyarat SK / Validasi Bertingkat Sebelum SK Terbit
        </label>
        <p style="font-size:12px; color:#475569; margin:4px 0 0 28px;">
          Wajib untuk <strong>SK Cuti Kuliah, SK Aktif Kuliah, dan Surat Pengantar Mutasi</strong>.
        </p>

        <div id="box-approval-flow" style="margin-top:14px; padding-top:14px; border-top:1px solid #E2E8F0; display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:12px;">
          <div style="background:#F8FAFC; border:1px solid #CBD5E1; border-radius:8px; padding:12px;">
            <label style="display:flex; align-items:center; gap:8px; font-weight:700; font-size:13px; color:#1E293B; cursor:pointer;">
              <input type="checkbox" name="approval_dosen_pa" value="1"
                     {{ old('approval_dosen_pa', $jenis->approval_dosen_pa ?? true) ? 'checked' : '' }}
                     style="width:16px; height:16px;">
              1. Dosen Pembimbing Akademik (Dosen PA)
            </label>
            <div style="margin-top:6px; font-size:11.5px; color:#059669; font-weight:600;">
              🟢 Terhubung ke Akun Portal / Profil Mahasiswa
            </div>
          </div>
          <div style="background:#F8FAFC; border:1px solid #CBD5E1; border-radius:8px; padding:12px;">
            <label style="display:flex; align-items:center; gap:8px; font-weight:700; font-size:13px; color:#1E293B; cursor:pointer;">
              <input type="checkbox" name="approval_kajur" value="1"
                     {{ old('approval_kajur', $jenis->approval_kajur ?? true) ? 'checked' : '' }}
                     style="width:16px; height:16px;">
              2. Ketua Jurusan / Kaprodi (Kajur)
            </label>
            <div style="margin-top:6px; font-size:11.5px; color:#D97706; font-weight:600;">
              🟡 Struktur Penampung Stub (Siap API)
            </div>
          </div>
          <div style="background:#F8FAFC; border:1px solid #CBD5E1; border-radius:8px; padding:12px;">
            <label style="display:flex; align-items:center; gap:8px; font-weight:700; font-size:13px; color:#1E293B; cursor:pointer;">
              <input type="checkbox" name="approval_dekan" value="1"
                     {{ old('approval_dekan', $jenis->approval_dekan ?? true) ? 'checked' : '' }}
                     style="width:16px; height:16px;">
              3. Dekan Fakultas (Pimpinan Dekanat)
            </label>
            <div style="margin-top:6px; font-size:11.5px; color:#059669; font-weight:600;">
              🟢 Terhubung ke Akun Portal Dekanat
            </div>
          </div>
        </div>

        <div style="margin-top:12px;">
          <label style="font-size:12.5px; font-weight:600; color:#334155; display:block; margin-bottom:4px;">
            Catatan Petunjuk Persetujuan (ditampilkan kepada mahasiswa):
          </label>
          <input type="text" name="keterangan_persetujuan"
                 value="{{ old('keterangan_persetujuan', $jenis->keterangan_persetujuan ?: 'Wajib diverifikasi Dosen PA, Ketua Jurusan (Kajur API Stub), dan Dekan Fakultas.') }}"
                 style="width:100%; padding:8px 12px; font-size:12.5px; border:1px solid #CBD5E1; border-radius:6px;">
        </div>
      </div>
    </div>
    @endif

    {{-- ===== ACCORDION PARAMETER TEKNIS ===== --}}
    <details style="background:#FFF; border:1px solid #E2E8F0; border-radius:12px; padding:14px 18px; margin-bottom:24px;">
      <summary style="font-weight:700; font-size:13.5px; color:#475569; cursor:pointer; user-select:none;">
        ⚙ Pengaturan Tambahan (Nama Jenis Surat, Format Nomor, &amp; Input Mahasiswa)
      </summary>
      <div style="margin-top:16px; display:flex; flex-direction:column; gap:16px; border-top:1px solid #F1F5F9; padding-top:16px;">
        <div class="grid-2">
          <div class="field">
            <label>Nama Jenis Surat <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', $jenis->nama) }}" required>
          </div>
          <div class="field">
            <label>Format Penomoran Surat</label>
            <input type="text" name="format_nomor" value="{{ old('format_nomor', $jenis->format_nomor) }}"
                   placeholder="B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}">
          </div>
        </div>
        <div class="grid-2">
          <div class="field">
            <label>Tampilan Format Dokumen (Layout) <span class="text-danger">*</span></label>
            <select name="layout_surat" required>
              @foreach ($layoutOptions as $kode => $label)
                <option value="{{ $kode }}" {{ old('layout_surat', $jenis->layout_surat) === $kode ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="field">
            <label>Pejabat Penandatangan Resmi <span class="text-danger">*</span></label>
            <select name="penandatangan" required>
              <option value="DEKAN"  {{ old('penandatangan', $jenis->penandatangan) === 'DEKAN'  ? 'selected' : '' }}>Dekan</option>
              <option value="WADEK1" {{ old('penandatangan', $jenis->penandatangan) === 'WADEK1' ? 'selected' : '' }}>Wakil Dekan I (a.n. Dekan)</option>
            </select>
          </div>
        </div>
        <div class="grid-2">
          <div class="field">
            <label>Kategori Pemohon <span class="text-danger">*</span></label>
            <select name="kategori" required>
              <option value="PERORANGAN" {{ old('kategori', $jenis->kategori) !== 'KELOMPOK' ? 'selected' : '' }}>Perorangan (1 Mahasiswa)</option>
              <option value="KELOMPOK"   {{ old('kategori', $jenis->kategori) === 'KELOMPOK'  ? 'selected' : '' }}>Kelompok (Banyak Mahasiswa)</option>
            </select>
          </div>
          <div class="field">
            <label>Deskripsi Singkat (opsional)</label>
            <input type="text" name="deskripsi" value="{{ old('deskripsi', $jenis->deskripsi) }}">
          </div>
        </div>
        <div class="field">
          <label>Field Data Tambahan yang Wajib Diisi Mahasiswa</label>
          <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:8px; margin-top:6px;">
            @foreach ($fieldTambahanDef as $key => $def)
              <label style="display:flex; align-items:center; gap:8px; font-size:12.5px; padding:6px 10px; border:1px solid #E2E8F0; border-radius:6px; cursor:pointer; background:#F8FAFC;">
                <input type="checkbox" name="field_relevan[]" value="{{ $key }}"
                       {{ in_array($key, old('field_relevan', $cekFields)) ? 'checked' : '' }}
                       style="width:15px; height:15px;">
                <span>{{ $def['label'] }}</span>
              </label>
            @endforeach
          </div>
        </div>
        <div class="grid-2">
          <div class="field">
            <label style="display:flex; align-items:center; gap:8px; font-weight:500; cursor:pointer;">
              <input type="checkbox" name="tampilkan_tujuan_surat" value="1"
                     {{ old('tampilkan_tujuan_surat', $jenis->tampilkan_tujuan_surat) ? 'checked' : '' }}
                     style="width:16px; height:16px;">
              Tampilkan Kolom "Tujuan Surat"
            </label>
            <input type="text" name="label_tujuan" value="{{ old('label_tujuan', $jenis->label_tujuan) }}"
                   placeholder="mis. Nama Instansi / Perguruan Tinggi Tujuan">
          </div>
          <div class="field">
            <label style="display:flex; align-items:center; gap:8px; font-weight:500; cursor:pointer;">
              <input type="checkbox" name="tampilkan_keperluan" value="1"
                     {{ old('tampilkan_keperluan', $jenis->tampilkan_keperluan) ? 'checked' : '' }}
                     style="width:16px; height:16px;">
              Tampilkan Kolom "Keperluan"
            </label>
            <textarea name="opsi_keperluan" rows="2"
                      placeholder="Opsi pilihan keperluan (satu per baris)">{{ old('opsi_keperluan', $jenis->opsi_keperluan) }}</textarea>
          </div>
        </div>
      </div>
    </details>

    {{-- Action Footer --}}
    <div class="flex gap-2" style="justify-content:flex-end; align-items:center; margin-top:10px;">
      <a href="{{ route('admin.jenis-surat.index') }}" class="btn btn-outline" style="min-width:120px; justify-content:center;">Batal</a>
      <button type="button" onclick="submitWordForm()" class="btn btn-primary"
              style="background:#065F46; border-color:#065F46; min-width:200px; justify-content:center; font-weight:700; padding:12px 24px; font-size:14px; border-radius:10px;">
        ✓ Simpan Perubahan Naskah
      </button>
    </div>
  </form>
</div>

{{-- Modal Preview --}}
<div id="modalPreviewDoc"
     style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.7); backdrop-filter:blur(4px); z-index:9999; align-items:center; justify-content:center; padding:20px;">
  <div style="background:#fff; width:100%; max-width:860px; max-height:90vh; border-radius:14px; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 20px 50px rgba(0,0,0,0.3);">
    <div style="background:#065F46; color:#fff; padding:14px 20px; display:flex; align-items:center; justify-content:space-between;">
      <strong style="font-size:15px;">👁 Pratinjau Dokumen Naskah (Cetak PDF)</strong>
      <button type="button" onclick="closePreviewDoc()" style="background:none; border:none; color:#fff; font-size:22px; cursor:pointer; line-height:1;">&times;</button>
    </div>
    <div id="previewDocContent"
         style="padding:30px 40px; overflow-y:auto; flex:1; font-family:'Times New Roman',Times,serif; font-size:11pt; line-height:1.5; background:#fff;">
    </div>
    <div style="background:#F8FAFC; padding:12px 20px; border-top:1px solid #E2E8F0; display:flex; justify-content:flex-end;">
      <button type="button" onclick="closePreviewDoc()" class="btn btn-outline btn-sm">Tutup Pratinjau</button>
    </div>
  </div>
</div>

{{-- ===== SCRIPT NATIVE MS WORD WYSIWYG ===== --}}
<script>
(function () {
  var INITIAL_HTML = {!! json_encode($currentContent) !!};
  var DEFAULT_HTML = {!! json_encode(\App\Services\SuratService::getDefaultContentTemplateFor($jenis)) !!};
  var editor = document.getElementById('word-editor');

  // Format Dokumen dengan execCommand
  window.formatDoc = function (cmd, val) {
    editor.focus();
    document.execCommand(cmd, false, val || null);
    updateWordCount();
  };

  // Tambah Baris Tabel Baru
  window.insertTableRow = function () {
    editor.focus();
    var sel = window.getSelection();
    if (!sel.rangeCount) return;
    var node = sel.anchorNode;
    var tr = node ? (node.nodeType === 1 ? node.closest('tr') : (node.parentElement ? node.parentElement.closest('tr') : null)) : null;
    if (tr) {
      var newTr = tr.cloneNode(true);
      newTr.querySelectorAll('td, th').forEach(function (cell) {
        cell.innerHTML = '&nbsp;';
      });
      tr.parentNode.insertBefore(newTr, tr.nextSibling);
    } else {
      alert('Arahkan kursor Anda ke dalam salah satu baris tabel yang ingin ditambahkan baris barunya.');
    }
    updateWordCount();
  };

  // Hapus Baris Tabel
  window.deleteTableRow = function () {
    editor.focus();
    var sel = window.getSelection();
    if (!sel.rangeCount) return;
    var node = sel.anchorNode;
    var tr = node ? (node.nodeType === 1 ? node.closest('tr') : (node.parentElement ? node.parentElement.closest('tr') : null)) : null;
    if (tr) {
      if (confirm('Hapus baris tabel ini?')) {
        tr.remove();
        updateWordCount();
      }
    } else {
      alert('Arahkan kursor Anda ke dalam salah satu baris tabel yang ingin dihapus.');
    }
  };

  // Sisipkan Variabel ke posisi kursor
  window.insertToEditor = function (placeholder) {
    editor.focus();
    var sel = window.getSelection();
    if (sel.rangeCount) {
      var range = sel.getRangeAt(0);
      if (!editor.contains(range.commonAncestorContainer)) {
        range = document.createRange();
        range.selectNodeContents(editor);
        range.collapse(false);
        sel.removeAllRanges();
        sel.addRange(range);
      }
      range.deleteContents();
      var node = document.createTextNode(placeholder);
      range.insertNode(node);
      range.setStartAfter(node);
      range.setEndAfter(node);
      sel.removeAllRanges();
      sel.addRange(range);
    } else {
      editor.appendChild(document.createTextNode(placeholder));
    }
    updateWordCount();
  };

  // Muat konten HTML ke dalam editor
  function loadContent(html) {
    if (!html || html.trim() === '' || html === '<p><br></p>') {
      html = DEFAULT_HTML;
    }
    editor.innerHTML = html;
    updateWordCount();
  }

  // Muat konten awal setelah DOM siap
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { loadContent(INITIAL_HTML); });
  } else {
    loadContent(INITIAL_HTML);
  }

  // Live word count
  function updateWordCount() {
    var text  = editor.innerText.trim();
    var count = text.length > 0 ? text.split(/\s+/).filter(Boolean).length : 0;
    var badge = document.getElementById('word-count-badge');
    if (badge) badge.innerText = 'Jumlah Kata: ' + count;
  }
  editor.addEventListener('input', updateWordCount);

  // Sisipkan blok Draf Prasyarat SK
  window.insertApprovalSection = function () {
    if (editor.innerHTML.includes('DRAF PRASYARAT SK') || editor.innerHTML.includes('LEMBAR PERSETUJUAN')) {
      alert('Draf Prasyarat SK sudah ada di dalam naskah surat.');
      return;
    }
    var approvalHtml = `
<div style="page-break-before:always; margin-top:35px; padding-top:25px; border-top:2px dashed #94A3B8;">
  <div style="text-align:center; margin-bottom:12px;">
    <h3 style="margin:0; font-size:12pt; text-transform:uppercase; text-decoration:underline; font-weight:bold;">
      DRAF PRASYARAT SK / PERSETUJUAN AWAL
    </h3>
  </div>
  <p style="font-size:10.5pt; margin:6px 0;">Yang bertanda tangan di bawah ini menerangkan permohonan mahasiswa:</p>
  <table style="width:100%; border-collapse:collapse; margin-bottom:12px; font-size:10.5pt;">
    <tr><td style="width:25%; padding:3px 0;">Nama Mahasiswa</td><td style="width:2%;">:</td><td><strong>{nama}</strong></td></tr>
    <tr><td style="padding:3px 0;">NIM</td><td>:</td><td>{nim}</td></tr>
    <tr><td style="padding:3px 0;">Program Studi</td><td>:</td><td>{program_studi}</td></tr>
    <tr><td style="padding:3px 0;">Semester / Tahun Akad.</td><td>:</td><td>{semester_romawi} / {tahun_akademik}</td></tr>
  </table>
  <table style="width:100%; border-collapse:collapse; margin-top:14px; font-size:10.5pt;">
    <tr>
      <td style="width:50%; vertical-align:top; padding:4px 8px;">
        Menyetujui,<br><strong>Dosen Pembimbing Akademik</strong>
        <div style="height:55px;"></div>
        ( <strong>{dosen_pa_nama}</strong> )<br>NIP. {dosen_pa_nip}
      </td>
      <td style="width:50%; vertical-align:top; text-align:right; padding:4px 8px;">
        Cirebon, {tanggal_surat}<br>Menyetujui,<br><strong>Ketua Jurusan / Program Studi</strong>
        <div style="height:55px;"></div>
        ( <strong>{kajur_nama}</strong> )<br>NIP. {kajur_nip}
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; vertical-align:top; padding-top:18px;">
        Mengetahui,<br><strong>Dekan Fakultas Ilmu Tarbiyah dan Keguruan</strong>
        <div style="height:55px;"></div>
        ( <strong>{nama_pejabat}</strong> )<br>NIP. {nip_pejabat}
      </td>
    </tr>
  </table>
</div>`;
    editor.innerHTML = editor.innerHTML + approvalHtml;
    var chk = document.getElementById('chk_butuh_persetujuan');
    if (chk) { chk.checked = true; toggleApprovalFlow(true); }
    updateWordCount();
  };

  // Pulihkan ke format resmi default
  window.resetToOfficialDefault = function () {
    if (confirm('Yakin ingin memulihkan naskah surat ke format baku default resmi instansi (lengkap dari KOP, Nomor, Tabel, hingga TTD)?')) {
      loadContent(DEFAULT_HTML);
    }
  };

  // Toggle visibility alur persetujuan
  window.toggleApprovalFlow = function (active) {
    var box = document.getElementById('box-approval-flow');
    if (box) {
      box.style.opacity       = active ? '1' : '0.4';
      box.style.pointerEvents = active ? 'auto' : 'none';
    }
  };

  // Preview Dokumen
  window.previewDoc = function () {
    document.getElementById('previewDocContent').innerHTML = editor.innerHTML;
    document.getElementById('modalPreviewDoc').style.display = 'flex';
  };
  window.closePreviewDoc = function () {
    document.getElementById('modalPreviewDoc').style.display = 'none';
  };

  // Submit form
  window.submitWordForm = function () {
    var html = editor.innerHTML;
    if (!html || html.trim() === '' || html === '<p><br></p>') {
      alert('Naskah surat tidak boleh kosong! Gunakan tombol "Pulihkan Format Asli" untuk memulihkan konten default.');
      return false;
    }
    document.getElementById('content_template_input').value = html;
    document.getElementById('formEditSurat').submit();
  };

  document.getElementById('formEditSurat').addEventListener('submit', function (e) {
    var html = editor.innerHTML;
    if (!html || html.trim() === '' || html === '<p><br></p>') {
      e.preventDefault();
      alert('Naskah surat tidak boleh kosong!');
      return false;
    }
    document.getElementById('content_template_input').value = html;
  });

})();
</script>

<style>
/* ===== WORD RIBBON TOOLBAR STYLING ===== */
.word-ribbon-bar {
  user-select: none;
}
.ribbon-btn {
  background: #F8FAFC;
  border: 1px solid #CBD5E1;
  border-radius: 5px;
  padding: 4px 7px;
  color: #1E293B;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  transition: all 0.15s ease;
}
.ribbon-btn:hover {
  background: #E2E8F0;
  border-color: #94A3B8;
  color: #0F172A;
}
.ribbon-btn:active {
  background: #CBD5E1;
  transform: translateY(1px);
}
.ribbon-sel {
  background: #F8FAFC;
  border: 1px solid #CBD5E1;
  border-radius: 5px;
  padding: 3px 6px;
  font-size: 11.5px;
  color: #1E293B;
  cursor: pointer;
  font-weight: 500;
}
.ribbon-sel:focus {
  outline: none;
  border-color: #2B579A;
}
.ribbon-sep {
  width: 1px;
  height: 20px;
  background: #CBD5E1;
  margin: 0 4px;
  display: inline-block;
}
.ribbon-color-btn {
  background: #F8FAFC;
  border: 1px solid #CBD5E1;
  border-radius: 5px;
  padding: 3px 7px;
  color: #1E293B;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  position: relative;
  transition: all 0.15s ease;
}
.ribbon-color-btn:hover {
  background: #E2E8F0;
}

/* ===== PAPER & EDITOR STYLING ===== */
#word-editor {
  line-height: 1.45;
  color: #000;
}
#word-editor p {
  margin: 0 0 6px 0;
}
#word-editor table {
  border-collapse: collapse;
  width: 100%;
  margin: 6px 0;
}
#word-editor table td,
#word-editor table th {
  padding: 3px 6px;
  vertical-align: top;
}
#word-editor img {
  max-width: 100%;
  height: auto;
  display: inline-block;
}

/* Preview Modal Styling */
#previewDocContent table {
  border-collapse: collapse;
  width: 100%;
  margin: 6px 0;
}
#previewDocContent table td,
#previewDocContent table th {
  padding: 3px 6px;
  vertical-align: top;
}
#previewDocContent img {
  max-width: 100%;
  height: auto;
}

/* Responsive */
@media (max-width: 768px) {
  .word-paper-sheet {
    max-width: 100% !important;
  }
  #word-editor {
    padding: 20px 22px 28px !important;
    font-size: 10pt !important;
  }
}
</style>
@endsection
