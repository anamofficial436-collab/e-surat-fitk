@extends('layouts.app', ['pageTitle' => 'Detail Pengajuan'])

@section('content')
<div style="max-width:760px; margin:0 auto;">
  <div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:12px;">
    <div>
      <h1 style="font-size:19px;">{{ $pengajuan->nomor_pengajuan }}</h1>
      <p class="text-muted" style="margin-top:4px;">
        {{ $pengajuan->jenisSurat->nama ?? '-' }} · Diajukan {{ $pengajuan->created_at->translatedFormat('j F Y') }}
      </p>
    </div>
    <span class="badge {{ $pengajuan->status_badge_class }}">{{ $pengajuan->status_label }}</span>
  </div>

  @if ($pengajuan->status === 'PERLU_REVISI' && $revisiAktif)
    <div class="card" style="border-color:#fdba74; background:#fff7ed; margin-bottom:16px;">
      <p style="margin:0; font-weight:600; color:#c2410c;">
        <x-icon name="alert" :size="18" /> Pengajuan Memerlukan Perbaikan
      </p>
      <p style="margin-top:8px;"><strong>Catatan Admin:</strong> {{ $revisiAktif->catatan }}</p>
      <a href="{{ route('mahasiswa.pengajuan.revisi', $pengajuan->id) }}" class="btn btn-secondary" style="margin-top:8px;">
        <x-icon name="upload" :size="15" /> Perbaiki Pengajuan
      </a>
    </div>
  @endif

  @if ($pengajuan->surat)
    <div class="card" style="background:var(--primary-50); margin-bottom:16px;">
      <div class="flex items-center justify-between" style="flex-wrap:wrap; gap:12px;">
        <div>
          <p style="margin:0; font-weight:600; display:flex; align-items:center; gap:8px;">
            <x-icon name="check-circle" :size="17" /> Surat telah diterbitkan
          </p>
          <p class="text-muted" style="margin-top:4px;">
            Nomor Surat: {{ $pengajuan->surat->nomor_surat }} · {{ $pengajuan->surat->tanggal_surat->translatedFormat('j F Y') }}
          </p>
        </div>
        <a href="{{ url('/surat/' . $pengajuan->id . '/cetak') }}" target="_blank" class="btn btn-outline">
          <x-icon name="download" :size="15" /> Cetak / Unduh PDF
        </a>
      </div>
    </div>
  @endif

  <div class="detail-grid">
    <div>
      <div class="card" style="margin-bottom:16px;">
        <div class="card-header"><span class="card-title"><x-icon name="file" :size="17" /> Data Pengajuan</span></div>
        <dl class="data-list">
          <dt>Nama Mahasiswa</dt>
          <dd>{{ $pengajuan->mahasiswa->nama ?? '-' }}</dd>
          <dt>NIM</dt>
          <dd>{{ $pengajuan->mahasiswa->nim ?? '-' }}</dd>
          @if ($pengajuan->tujuan_surat)
            <dt>Ditujukan Kepada</dt>
            <dd>{{ $pengajuan->tujuan_surat }}</dd>
          @endif
          @if ($pengajuan->keperluan)
            <dt>Keperluan</dt>
            <dd>{{ $pengajuan->keperluan }}</dd>
          @endif
          @if ($pengajuan->keterangan)
            <dt>Keterangan</dt>
            <dd>{{ $pengajuan->keterangan }}</dd>
          @endif
          @foreach ($pengajuan->field_tambahan_terisi as $label => $value)
            <dt>{{ $label }}</dt>
            <dd>{{ $value }}</dd>
          @endforeach
        </dl>
      </div>

      @if ($pengajuan->anggota->isNotEmpty())
        <div class="card" style="margin-bottom:16px;">
          <div class="card-header">
            <span class="card-title"><x-icon name="users" :size="17" /> Anggota Kelompok ({{ $pengajuan->anggota->count() }})</span>
          </div>
          <div class="table-responsive">
            <table>
              <thead><tr><th style="width:40px;">No</th><th>Nama</th><th>NIM</th></tr></thead>
              <tbody>
                @foreach ($pengajuan->anggota as $i => $a)
                  <tr>
                    <td class="text-muted">{{ $i + 1 }}</td>
                    <td>{{ $a->nama }}</td>
                    <td class="text-muted">{{ $a->nim }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif

      <div class="card">
        <div class="card-header"><span class="card-title"><x-icon name="image" :size="17" /> Berkas</span></div>
        @if ($pengajuan->berkas->isEmpty())
          <p class="text-muted" style="font-size:13px;">Belum ada berkas.</p>
        @else
          @foreach ($pengajuan->berkas as $b)
            <div class="upload-file-item">
              <div class="file-icon"><x-icon name="file" :size="16" /></div>
              <div style="flex:1; min-width:0;">
                @if ($b->label)
                  <p style="margin:0; font-size:11.5px; font-weight:600; color:var(--primary-700);">{{ $b->label }}</p>
                @endif
                <p style="margin:0; font-size:13px; font-weight:500;">{{ $b->nama_file }}</p>
                <p class="text-muted" style="margin:0; font-size:12px;">{{ $b->ukuran_formatted }}</p>
              </div>
              <a href="{{ route('berkas.show', $b->id) }}" target="_blank" class="btn btn-outline btn-sm">
                <x-icon name="eye" :size="14" /> Lihat
              </a>
            </div>
          @endforeach
        @endif

        @php
          $namaSurat = strtolower($pengajuan->jenisSurat->nama ?? '');
          $isPersetujuan = str_contains($namaSurat, 'cuti') || str_contains($namaSurat, 'aktif') || str_contains($namaSurat, 'mutasi');
        @endphp

        @if ($isPersetujuan && $pengajuan->status !== 'SELESAI')
          <div style="margin-top:16px; padding:14px; background:#f0fdfa; border:1px dashed #0d9488; border-radius:10px;">
            <p style="margin:0 0 6px; font-weight:700; font-size:13px; color:#0f766e;">
              Unggah Dokumen Otorisasi DocuSign UIN SSC
            </p>
            <p style="margin:0 0 10px; font-size:12px; color:#475569;">
              Sudah menyelesaikan otorisasi TTD digital di DocuSign UIN SSC? Unggah file PDF bertanda tangan di sini:
            </p>
            <form action="{{ route('letter-request.reupload', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
              @csrf
              <input type="file" name="berkas_docusign" accept="application/pdf" required style="font-size:12px; flex:1; min-width:200px; padding:4px; border:1px solid #cbd5e1; border-radius:6px; background:#fff;">
              <button type="submit" class="btn btn-sm btn-primary" style="background:#0f766e; border-color:#0f766e;">
                Unggah Berkas PDF
              </button>
            </form>
          </div>
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title"><x-icon name="history" :size="17" /> Timeline</span></div>
      <x-timeline :status="$pengajuan->status" />
    </div>
  </div>
</div>
@endsection
