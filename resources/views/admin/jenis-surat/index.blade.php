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
  $fieldTambahanDef = config('surat.field_tambahan', []);
@endphp

<div style="display:flex; align-items:flex-start; justify-content:space-between; flex-wrap:wrap; gap:14px; margin-bottom:20px;">
  <div>
    <h1 style="font-size:22px; margin:0 0 4px; display:flex; align-items:center; gap:8px;">
      <x-icon name="file" :size="20" /> Kelola Jenis Surat &amp; Lembar Persetujuan
    </h1>
    <p class="text-muted" style="margin:0;">
      Atur naskah surat (Word editor), alur lembar persetujuan/validasi, persyaratan berkas, dan format cetak dokumen resmi Dekanat FITK.
    </p>
  </div>
</div>

{{-- === DAFTAR JENIS SURAT === --}}
<div class="card p-0">
  <div style="padding:20px 20px 0;"><span class="card-title"><x-icon name="inbox" :size="17" /> Daftar Jenis Surat</span></div>
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Nama Surat</th>
          <th>Layout</th>
          <th>Format Nomor Surat</th>
          <th>Lembar Persetujuan (Approval)</th>
          <th>Kategori</th>
          <th>Persyaratan</th>
          <th>Pengajuan</th>
          <th>Status</th>
          <th style="text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($jenisSuratList as $j)
          <tr>
            <td style="font-weight:600; color:#0F172A;">{{ $j->nama }}</td>
            <td class="text-muted">{{ $layoutOptions[$j->layout_surat] ?? $j->layout_surat }}</td>
            <td>
              <code style="font-size:11.5px; background:#f8fafc; color:#0f172a; padding:3px 7px; border-radius:5px; border:1px solid #e2e8f0; display:inline-block;">
                {{ $j->format_nomor ?: config('surat.format_nomor_default') }}
              </code>
            </td>
            <td>
              @if ($j->requiresApproval())
                <div style="display:inline-flex; flex-direction:column; gap:3px;">
                  <span class="badge" style="background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; font-size:11.5px; padding:3px 8px; border-radius:6px; display:inline-flex; align-items:center; gap:5px; font-weight:700;">
                    <x-icon name="check-circle" :size="12" /> Terintegrasi
                  </span>
                  <span style="font-size:10.5px; color:#475569; font-weight:500;">
                    PA &rarr; Kajur <span style="font-size:9.5px; color:#059669; background:#D1FAE5; padding:1px 4px; border-radius:3px;">Stub API</span> &rarr; Dekan
                  </span>
                </div>
              @else
                <span class="badge" style="background:#F1F5F9; color:#64748B; border:1px solid #E2E8F0; font-size:11.5px; padding:3px 8px; border-radius:6px;">
                  Penerbitan Langsung
                </span>
              @endif
            </td>
            <td class="text-muted">{{ $j->kategori === 'KELOMPOK' ? 'Kelompok' : 'Perorangan' }}</td>
            <td class="text-muted">{{ $j->persyaratan_count }} berkas</td>
            <td class="text-muted">{{ $j->pengajuan_count }}</td>
            <td>
              <span class="badge {{ $j->aktif ? 'badge-disetujui' : 'badge-diajukan' }}">
                {{ $j->aktif ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td style="text-align:right;">
              <div style="display:inline-flex; align-items:center; gap:6px; justify-content:flex-end;">
                <a href="{{ route('admin.jenis-surat.persyaratan', $j->id) }}" class="btn btn-outline btn-sm" style="padding:5px 10px; font-size:12px; font-weight:600; border-color:#CBD5E1; color:#334155; display:inline-flex; align-items:center; gap:5px; border-radius:7px;" title="Kelola Berkas Persyaratan">
                  <x-icon name="image" :size="13" /> Persyaratan
                </a>
                <a href="{{ route('admin.jenis-surat.edit', $j->id) }}" class="btn btn-primary btn-sm" style="padding:5px 12px; font-size:12px; font-weight:600; background:#065F46; border-color:#065F46; color:#fff; display:inline-flex; align-items:center; gap:5px; border-radius:7px; box-shadow:0 1px 3px rgba(6,95,70,0.2);" title="Edit Redaksional Teks Surat Lengkap (Word Editor)">
                  <x-icon name="pencil" :size="13" /> Word Editor
                </a>
                <form method="POST" action="{{ route('admin.jenis-surat.toggle', $j->id) }}" style="display:inline; margin:0;">
                  @csrf
                  <button type="submit" class="btn btn-outline btn-sm" style="padding:5px 10px; font-size:12px; font-weight:600; border-radius:7px; {{ $j->aktif ? 'color:#DC2626; border-color:#FECACA;' : 'color:#059669; border-color:#A7F3D0;' }}" title="{{ $j->aktif ? 'Nonaktifkan agar tidak muncul di form mahasiswa' : 'Aktifkan kembali' }}">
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
</div>

@endsection
