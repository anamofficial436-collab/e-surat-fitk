@extends('layouts.app', ['pageTitle' => 'Pengajuan Saya'])

@section('content')
<div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:12px;">
  <div>
    <h1 style="font-size:22px; margin:0; color:#0F172A; font-weight:700;">Pengajuan Saya</h1>
    <p class="text-muted" style="margin:4px 0 0; font-size:13px;">
      Daftar permohonan surat aktif dan riwayat surat yang telah diajukan.
    </p>
  </div>
  <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-primary" style="box-shadow:0 4px 14px rgba(6,95,70,0.35);">
    <x-icon name="plus" :size="16" /> Ajukan Surat Baru
  </a>
</div>

<!-- Tab Filter Status -->
<div class="card" style="padding:10px 14px; margin-bottom:18px; background:#ffffff;">
  <div style="display:flex; gap:8px; overflow-x:auto; padding-bottom:2px;">
    <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'semua']) }}"
       class="btn btn-sm {{ ($tab ?? 'semua') === 'semua' ? 'btn-primary' : 'btn-outline' }}"
       style="border-radius:20px; font-weight:500;">
      Semua <span class="badge" style="margin-left:4px; padding:2px 7px; font-size:10.5px; background:rgba(0,0,0,0.08); color:inherit;">{{ $counts['semua'] ?? 0 }}</span>
    </a>
    <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'persetujuan']) }}"
       class="btn btn-sm {{ ($tab ?? '') === 'persetujuan' ? 'btn-primary' : 'btn-outline' }}"
       style="border-radius:20px; font-weight:500; {{ ($tab ?? '') === 'persetujuan' ? '' : 'color:#065f46; border-color:#a7f3d0; background:#f0fdf4;' }}">
      <x-icon name="file-text" :size="13" /> Lembar Persetujuan <span class="badge" style="margin-left:4px; padding:2px 7px; font-size:10.5px; background:{{ ($tab ?? '') === 'persetujuan' ? 'rgba(0,0,0,0.08)' : '#dcfce7; color:#15803d;' }}">{{ $counts['persetujuan'] ?? 0 }}</span>
    </a>
    <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'diproses']) }}"
       class="btn btn-sm {{ ($tab ?? '') === 'diproses' ? 'btn-primary' : 'btn-outline' }}"
       style="border-radius:20px; font-weight:500;">
      <x-icon name="clock" :size="13" /> Sedang Diproses <span class="badge" style="margin-left:4px; padding:2px 7px; font-size:10.5px; background:rgba(0,0,0,0.08); color:inherit;">{{ $counts['diproses'] ?? 0 }}</span>
    </a>
    <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'revisi']) }}"
       class="btn btn-sm {{ ($tab ?? '') === 'revisi' ? 'btn-primary' : 'btn-outline' }}"
       style="border-radius:20px; font-weight:500; {{ ($counts['revisi'] ?? 0) > 0 && ($tab ?? '') !== 'revisi' ? 'color:#c2410c; border-color:#fed7aa;' : '' }}">
      <x-icon name="alert" :size="13" /> Perlu Revisi <span class="badge" style="margin-left:4px; padding:2px 7px; font-size:10.5px; background:{{ ($counts['revisi'] ?? 0) > 0 ? '#ffedd5; color:#9a3412;' : 'rgba(0,0,0,0.08); color:inherit;' }}">{{ $counts['revisi'] ?? 0 }}</span>
    </a>
    <a href="{{ route('mahasiswa.pengajuan.index', ['tab' => 'selesai']) }}"
       class="btn btn-sm {{ ($tab ?? '') === 'selesai' ? 'btn-primary' : 'btn-outline' }}"
       style="border-radius:20px; font-weight:500;">
      <x-icon name="check" :size="13" /> Selesai / Terbit <span class="badge" style="margin-left:4px; padding:2px 7px; font-size:10.5px; background:rgba(0,0,0,0.08); color:inherit;">{{ $counts['selesai'] ?? 0 }}</span>
    </a>
  </div>
</div>

<div class="card {{ $list->isEmpty() ? '' : 'p-0' }}">
  @if ($list->isEmpty())
    <div class="empty-state" style="text-align:center; padding:40px 20px;">
      <div class="icon-wrap" style="width:48px; height:48px; border-radius:50%; background:#f1f5f9; display:flex; align-items:center; justify-content:center; margin:0 auto 12px; color:#64748b;">
        <x-icon name="file" :size="24" />
      </div>
      <p class="title" style="font-weight:600; font-size:15px; margin:0 0 4px; color:#1e293b;">Tidak ada pengajuan pada tab ini</p>
      <p class="desc" style="font-size:13px; color:#64748b; margin:0 0 16px;">
        @if (($tab ?? 'semua') === 'semua')
          Anda belum pernah mengajukan surat. Klik tombol di bawah untuk membuat pengajuan baru.
        @else
          Tidak ada pengajuan surat dengan status ini saat ini.
        @endif
      </p>
      <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-outline">Ajukan Surat Baru</a>
    </div>
  @else
    @foreach ($list as $p)
      <div class="list-row" style="padding:16px 20px; display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; border-bottom:1px solid #f1f5f9;">
        <div style="display:flex; align-items:center; gap:12px; min-width:240px; flex:1;">
          <div style="width:40px; height:40px; border-radius:10px; background:{{ $p->status === 'SELESAI' ? '#ecfdf5; color:#059669;' : ($p->status === 'PERLU_REVISI' ? '#fff7ed; color:#ea580c;' : '#f0fdf4; color:#065F46;') }} display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <x-icon :name="$p->status === 'SELESAI' ? 'check-circle' : ($p->status === 'PERLU_REVISI' ? 'alert' : 'file')" :size="19" />
          </div>
          <div style="min-width:0;">
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
              <p style="margin:0; font-weight:600; font-size:14px; color:#0f172a;">{{ $p->jenisSurat->nama ?? '-' }}</p>
              @if ($p->isLembarPersetujuan())
                <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; font-size:10.5px; font-weight:600; padding:2px 8px;">
                  Lembar Persetujuan
                </span>
              @endif
            </div>
            <p class="text-muted" style="margin:2px 0 0; font-size:12px;">
              {{ $p->nomor_pengajuan }} &bull; Diajukan {{ $p->created_at ? $p->created_at->translatedFormat('j F Y') : '-' }}
              @if ($p->surat)
                &bull; <span style="color:#065F46; font-weight:500;">No: {{ $p->surat->nomor_surat }}</span>
              @endif
            </p>
          </div>
        </div>

        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
          <span class="badge {{ $p->status_badge_class }}">{{ $p->status_label }}</span>

          @if ($p->status === 'SELESAI' && $p->surat)
            <a href="{{ route('surat.cetak', $p->surat->id) }}" target="_blank" class="btn btn-sm btn-primary" style="background:#065F46; border-color:#065F46; color:#fff; display:inline-flex; align-items:center; gap:6px; font-weight:600;">
              <x-icon name="download" :size="13" /> Unduh Surat
            </a>
          @endif

          @if ($p->status === 'PERLU_REVISI')
            <a href="{{ route('mahasiswa.pengajuan.revisi', $p->id) }}" class="btn btn-sm btn-outline" style="color:#ea580c; border-color:#fdba74; background:#fff7ed;">
              <x-icon name="alert" :size="13" /> Perbaiki Berkas
            </a>
          @endif

          <a href="{{ route('mahasiswa.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline">
            Detail <x-icon name="arrow-right" :size="13" />
          </a>
        </div>
      </div>
    @endforeach
  @endif
</div>
@endsection
