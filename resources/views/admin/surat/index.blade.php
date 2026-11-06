@extends('layouts.app', ['pageTitle' => 'Surat Diterbitkan'])

@section('content')
<div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:12px;">
  <div>
    <h1 style="font-size:22px; margin:0 0 4px; display:flex; align-items:center; gap:8px;">
      <x-icon name="file-text" :size="20" /> Surat Diterbitkan
    </h1>
    <p class="text-muted" style="margin:0; font-size:13px;">Daftar seluruh surat resmi yang telah disetujui, bernomor, dan siap cetak.</p>
  </div>
  <div style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:8px; padding:6px 14px; font-size:13px; font-weight:600; color:#065f46;">
    Total Terbit: {{ $totalCount }} Surat
  </div>
</div>

{{-- Filter Card --}}
<div class="card" style="margin-bottom:18px;">
  <form method="GET" action="{{ route('admin.surat.index') }}">
    <div class="filter-grid-surat" style="display:grid; gap:12px; grid-template-columns:1fr;">
      <div style="position:relative;">
        <span style="position:absolute; left:13px; top:50%; transform:translateY(-50%); color:rgba(21,52,42,0.4); pointer-events:none;">
          <x-icon name="search" :size="16" />
        </span>
        <input type="text" name="q" placeholder="Cari nomor surat, nama mahasiswa, atau NIM..." value="{{ $q }}" style="padding-left:38px;">
      </div>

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
      <button type="submit" class="btn btn-primary" style="display:inline-flex; align-items:center; justify-content:center; gap:6px;">
        <x-icon name="search" :size="15" /> Terapkan
      </button>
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
  @media (min-width: 900px) { 
    .filter-grid-surat { grid-template-columns: 1.4fr 1fr 1fr auto; } 
  }
</style>

{{-- Table Card --}}
<div class="card p-0">
  @if ($rows->isEmpty())
    <div class="empty-state">
      <div class="icon-wrap"><x-icon name="file" :size="24" /></div>
      <p class="title">Belum Ada Surat Diterbitkan</p>
      <p class="desc">Coba sesuaikan kata kunci atau filter pencarian. Surat yang disetujui akan otomatis muncul di sini.</p>
    </div>
  @else
    <div class="table-responsive has-mobile-cards">
      <table>
        <thead>
          <tr>
            <th style="width:50px;">No</th>
            <th>Nomor Surat Resmi</th>
            <th>Nama Mahasiswa</th>
            <th>NIM</th>
            <th>Program Studi</th>
            <th>Jenis Surat</th>
            <th>Tanggal Terbit</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($rows as $i => $s)
            <tr>
              <td class="text-muted">{{ $rows->firstItem() + $i }}</td>
              <td>
                <span style="font-weight:600; color:#0f172a; display:inline-flex; align-items:center; gap:6px;">
                  <x-icon name="file-text" :size="14" style="color:#065f46;" />
                  {{ $s->nomor_surat }}
                </span>
              </td>
              <td>
                <div style="font-weight:500;">{{ $s->pengajuan->mahasiswa->nama ?? '-' }}</div>
              </td>
              <td class="text-muted" style="font-size:12.5px;">{{ $s->pengajuan->mahasiswa->nim ?? '-' }}</td>
              <td class="text-muted" style="font-size:12.5px;">{{ $s->pengajuan->mahasiswa->program_studi ?? '-' }}</td>
              <td>
                <span class="badge" style="background:#f1f5f9; color:#334155; border:1px solid #e2e8f0; font-size:11.5px;">
                  {{ $s->pengajuan->jenisSurat->nama ?? '-' }}
                </span>
              </td>
              <td class="text-muted" style="font-size:12.5px;">
                {{ $s->tanggal_surat ? $s->tanggal_surat->translatedFormat('d M Y') : ($s->created_at ? $s->created_at->translatedFormat('d M Y') : '-') }}
              </td>
              <td style="text-align:right;">
                <div style="display:flex; justify-content:flex-end; gap:6px;">
                  <a href="{{ route('admin.pengajuan.show', $s->pengajuan_id) }}" class="btn btn-outline btn-sm" title="Lihat detail permohonan">
                    <x-icon name="eye" :size="13" /> Detail
                  </a>
                  <a href="{{ route('admin.surat.cetak', $s->pengajuan_id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm" style="background:#065f46; border-color:#065f46;" title="Cetak / Unduh PDF Surat">
                    <x-icon name="download" :size="13" /> Cetak PDF
                  </a>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    {{-- Mobile Cards --}}
    <div class="mobile-cards">
      @foreach ($rows as $s)
        <div class="list-row" style="display:flex; flex-direction:column; align-items:stretch; gap:6px; padding:14px 16px; border-bottom:1px solid #f1f5f9;">
          <div class="flex items-center justify-between">
            <span style="font-weight:700; font-size:13px; color:#0f172a;">{{ $s->nomor_surat }}</span>
            <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; font-size:11px;">TERBIT</span>
          </div>
          <p style="margin:0; font-size:13px; font-weight:500;">{{ $s->pengajuan->mahasiswa->nama ?? '-' }} · <span class="text-muted">{{ $s->pengajuan->mahasiswa->nim ?? '-' }}</span></p>
          <p class="text-muted" style="margin:0; font-size:12px;">{{ $s->pengajuan->mahasiswa->program_studi ?? '-' }}</p>
          <p class="text-muted" style="margin:0; font-size:12px;">{{ $s->pengajuan->jenisSurat->nama ?? '-' }} · {{ $s->tanggal_surat ? $s->tanggal_surat->translatedFormat('d M Y') : '-' }}</p>
          <div style="display:flex; gap:8px; margin-top:8px;">
            <a href="{{ route('admin.pengajuan.show', $s->pengajuan_id) }}" class="btn btn-outline btn-sm" style="flex:1; justify-content:center;">
              <x-icon name="eye" :size="13" /> Detail
            </a>
            <a href="{{ route('admin.surat.cetak', $s->pengajuan_id) }}" target="_blank" class="btn btn-primary btn-sm" style="flex:1; justify-content:center; background:#065f46;">
              <x-icon name="download" :size="13" /> Unduh PDF
            </a>
          </div>
        </div>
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
