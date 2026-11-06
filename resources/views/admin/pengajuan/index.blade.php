@extends('layouts.app', ['pageTitle' => 'Pengajuan Masuk'])

@section('content')
@php
  $statusLabels = config('surat.status_label', []);
@endphp

<div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:8px;">
  <div>
    <h1 style="font-size:22px; margin:0;">
      {{ $kategori === 'persetujuan' ? 'Arsip Lembar Persetujuan (DocuSign)' : 'Pengajuan Masuk' }}
    </h1>
    <p class="text-muted" style="font-size:13px; margin:4px 0 0;">
      {{ $kategori === 'persetujuan' ? 'Daftar permohonan lembar persetujuan mahasiswa sebagai syarat awal penerbitan SK' : 'Daftar seluruh permohonan surat masuk yang perlu diproses dan diverifikasi' }}
    </p>
  </div>
  <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
    <a href="{{ route('admin.pengajuan.index', array_merge(request()->except(['kategori', 'page']), [])) }}"
       class="btn btn-sm {{ $kategori !== 'persetujuan' ? 'btn-primary' : 'btn-outline' }}">
      Semua Pengajuan
    </a>
    <a href="{{ route('admin.pengajuan.index', array_merge(request()->except(['page']), ['kategori' => 'persetujuan'])) }}"
       class="btn btn-sm {{ $kategori === 'persetujuan' ? 'btn-primary' : 'btn-outline' }}"
       style="{{ $kategori === 'persetujuan' ? '' : 'color:#065f46; border-color:#a7f3d0; background:#f0fdf4;' }}">
      <x-icon name="file-text" :size="13" /> Lembar Persetujuan (Syarat SK)
    </a>
  </div>
</div>

<div class="card" style="margin-bottom:16px;">
  <form method="GET" action="{{ route('admin.pengajuan.index') }}" id="filterForm">
    <div class="filter-grid" style="display:grid; gap:12px; grid-template-columns:1fr;">
      <div style="position:relative;">
        <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); color:rgba(21,52,42,0.4); pointer-events:none;">
          <x-icon name="search" :size="16" />
        </span>
        <input type="text" name="q" placeholder="Cari nomor, nama, atau NIM..." value="{{ $q }}" style="padding-left:38px;">
      </div>

      <select name="status">
        <option value="">Semua Status</option>
        <option value="DIAJUKAN_DIPROSES" {{ in_array($status, ['DIAJUKAN_DIPROSES', 'DIAJUKAN', 'SEDANG_DIVERIFIKASI']) ? 'selected' : '' }}>Diajukan / Diproses</option>
        <option value="PERLU_REVISI" {{ $status === 'PERLU_REVISI' ? 'selected' : '' }}>Perlu Revisi</option>
        <option value="DISETUJUI" {{ $status === 'DISETUJUI' ? 'selected' : '' }}>Disetujui</option>
        <option value="SELESAI" {{ $status === 'SELESAI' ? 'selected' : '' }}>Selesai</option>
      </select>

      <select name="jenis">
        <option value="">Semua Jenis Surat</option>
        @foreach ($jenisSuratList as $j)
          <option value="{{ $j->id }}" {{ (string)$jenis === (string)$j->id ? 'selected' : '' }}>{{ $j->nama }}</option>
        @endforeach
      </select>

      <select name="jurusan">
        <option value="">Semua Jurusan</option>
        @foreach ($prodiList as $p)
          <option value="{{ $p->nama }}" {{ $jurusan === $p->nama ? 'selected' : '' }}>{{ $p->nama }}</option>
        @endforeach
      </select>

      <input type="hidden" name="periode" value="{{ $periode }}">
      @if ($kategori)
        <input type="hidden" name="kategori" value="{{ $kategori }}">
      @endif
      <button type="submit" class="btn btn-primary"><x-icon name="search" :size="15" /> Terapkan</button>
    </div>

    <div class="flex items-center gap-2" style="margin-top:14px; flex-wrap:wrap;">
      <span class="text-muted" style="font-size:12.5px; font-weight:600;">Periode:</span>
      <a href="{{ request()->fullUrlWithQuery(['periode' => '', 'page' => 1]) }}"
         class="btn btn-sm {{ $periode === '' ? 'btn-primary' : 'btn-outline' }}">Semua Waktu</a>
      <a href="{{ request()->fullUrlWithQuery(['periode' => 'hari_ini', 'page' => 1]) }}"
         class="btn btn-sm {{ $periode === 'hari_ini' ? 'btn-primary' : 'btn-outline' }}">
        <x-icon name="clock" :size="13" /> Hari Ini
      </a>
      <a href="{{ request()->fullUrlWithQuery(['periode' => 'bulan_ini', 'page' => 1]) }}"
         class="btn btn-sm {{ $periode === 'bulan_ini' ? 'btn-primary' : 'btn-outline' }}">
        <x-icon name="history" :size="13" /> Bulan Ini
      </a>
    </div>
  </form>
</div>

<style>
  @media (min-width: 900px) { .filter-grid { grid-template-columns: 1.4fr 1fr 1fr 1fr auto; } }
</style>

<div class="card p-0">
  @if ($rows->isEmpty())
    <div class="empty-state">
      <div class="icon-wrap"><x-icon name="inbox" :size="22" /></div>
      <p class="title">Tidak ada pengajuan</p>
      <p class="desc">Coba ubah kata kunci atau filter pencarian Anda.</p>
    </div>
  @else
    <div class="table-responsive has-mobile-cards">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nomor Pengajuan</th>
            <th>Nama Mahasiswa</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Jenis Surat</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach ($rows as $i => $p)
            <tr>
              <td class="text-muted">{{ $rows->firstItem() + $i }}</td>
              <td style="font-weight:500;">{{ $p->nomor_pengajuan }}</td>
              <td>{{ $p->mahasiswa->nama ?? '-' }}</td>
              <td class="text-muted">{{ $p->mahasiswa->nim ?? '-' }}</td>
              <td class="text-muted">{{ $p->mahasiswa->program_studi ?? '-' }}</td>
              <td>
                <div style="font-weight:500;">{{ $p->jenisSurat->nama ?? '-' }}</div>
                @if ($p->isLembarPersetujuan())
                  <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; font-size:10px; font-weight:600; margin-top:2px; display:inline-block;">
                    Lembar Persetujuan (Syarat SK)
                  </span>
                @endif
              </td>
              <td class="text-muted">{{ $p->created_at->translatedFormat('j F Y') }}</td>
              <td><span class="badge {{ $p->status_badge_class }}">{{ $p->status_label }}</span></td>
              <td style="text-align:right;">
                <a href="{{ route('admin.pengajuan.show', $p->id) }}" class="btn btn-outline btn-sm" style="display:inline-flex; align-items:center; gap:6px;">
                  <span>Detail</span>
                  <x-icon name="arrow-right" :size="13" />
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mobile-cards">
      @foreach ($rows as $p)
        <a href="{{ route('admin.pengajuan.show', $p->id) }}" class="list-row" style="display:flex; flex-direction:column; align-items:stretch; gap:4px; padding:14px 16px;">
          <div class="flex items-center justify-between">
            <span style="font-weight:500; font-size:13px;">{{ $p->nomor_pengajuan }}</span>
            <span class="badge {{ $p->status_badge_class }}">{{ $p->status_label }}</span>
          </div>
          <p style="margin:0; font-size:13px;">{{ $p->mahasiswa->nama ?? '-' }} · {{ $p->mahasiswa->nim ?? '-' }}</p>
          <p class="text-muted" style="margin:0; font-size:12px;">{{ $p->mahasiswa->program_studi ?? '-' }}</p>
          <p class="text-muted" style="margin:0; font-size:12px;">
            {{ $p->jenisSurat->nama ?? '-' }} · {{ $p->created_at->translatedFormat('j F Y') }}
            @if ($p->isLembarPersetujuan())
              · <span style="color:#065f46; font-weight:600;">(Lembar Persetujuan)</span>
            @endif
          </p>
        </a>
      @endforeach
    </div>

    @if ($rows->hasPages())
      <div class="pagination">
        @if ($rows->onFirstPage())
          <span class="btn btn-outline btn-sm" style="pointer-events:none; opacity:.4;">&larr; Sebelumnya</span>
        @else
          <a href="{{ $rows->previousPageUrl() }}" class="btn btn-outline btn-sm">&larr; Sebelumnya</a>
        @endif

        <span class="text-muted">Halaman {{ $rows->currentPage() }} dari {{ $rows->lastPage() }}</span>

        @if ($rows->hasMorePages())
          <a href="{{ $rows->nextPageUrl() }}" class="btn btn-outline btn-sm">Selanjutnya &rarr;</a>
        @else
          <span class="btn btn-outline btn-sm" style="pointer-events:none; opacity:.4;">Selanjutnya &rarr;</span>
        @endif
      </div>
    @endif
  @endif
</div>
@endsection
