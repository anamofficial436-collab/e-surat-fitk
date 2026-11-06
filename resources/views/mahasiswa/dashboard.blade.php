@extends('layouts.app', ['pageTitle' => 'Dashboard Mahasiswa'])

@section('content')
<div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:16px;">
  <div>
    <div class="flex items-center gap-2" style="margin-bottom:4px;">
      <h1 style="font-size:22px; margin:0;">Halo, {{ explode(' ', $mahasiswa->nama)[0] }}</h1>
      <span class="badge" style="background:#D1FAE5; color:#065F46; border:1px solid #A7F3D0; font-weight:700; font-size:11px; letter-spacing:0.04em;">MAHASISWA</span>
    </div>
    <p class="text-muted" style="margin:0;">{{ $mahasiswa->nim }} · {{ $mahasiswa->program_studi }}</p>
  </div>
  <div class="flex items-center gap-3" style="flex-wrap:wrap;">
    <div class="date-widget" style="display:inline-flex; align-items:center; gap:6px; padding:8px 14px; background:#ffffff; border:1px solid #e2e8f0; border-radius:10px; font-size:12.5px; font-weight:500; color:#475569; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
      <x-icon name="calendar" :size="14" />
      <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</span>
    </div>
    <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-primary" style="box-shadow:0 4px 14px rgba(6,95,70,0.3); font-weight:600;">
      <x-icon name="plus" :size="16" /> {{ __('Buat Pengajuan') }}
    </a>
  </div>
</div>

<div class="stat-grid" style="margin-bottom:24px;">
  <div class="card stat-card">
    <div class="stat-icon info"><x-icon name="file" /></div>
    <div>
      <p class="stat-value">{{ $stats['total'] }}</p>
      <p class="stat-label">{{ __('Total Pengajuan') }}</p>
    </div>
  </div>
  <div class="card stat-card">
    <div class="stat-icon purple"><x-icon name="clock" /></div>
    <div>
      <p class="stat-value">{{ $stats['sedang_diproses'] }}</p>
      <p class="stat-label">{{ __('Sedang Diproses') }}</p>
    </div>
  </div>
  <div class="card stat-card">
    <div class="stat-icon warning"><x-icon name="alert" /></div>
    <div>
      <p class="stat-value">{{ $stats['perlu_revisi'] }}</p>
      <p class="stat-label">{{ __('Perlu Revisi') }}</p>
    </div>
  </div>
  <div class="card stat-card">
    <div class="stat-icon success"><x-icon name="check" /></div>
    <div>
      <p class="stat-value">{{ $stats['selesai'] }}</p>
      <p class="stat-label">{{ __('Selesai') }}</p>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <span class="card-title"><x-icon name="file" :size="17" /> Pengajuan Terbaru</span>
    <a href="{{ route('mahasiswa.pengajuan.index') }}" class="btn btn-outline btn-sm">Lihat semua</a>
  </div>

  @if ($pengajuanTerbaru->isEmpty())
    <div class="empty-state">
      <div class="icon-wrap"><x-icon name="file" :size="22" /></div>
      <p class="title">Belum ada pengajuan</p>
      <p class="desc">Ajukan surat rekomendasi pertama Anda untuk mulai melacak statusnya di sini.</p>
      <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-outline" style="margin-top:12px;">Ajukan Sekarang</a>
    </div>
  @else
    @foreach ($pengajuanTerbaru as $p)
      <div class="list-row" style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 16px; border-bottom:1px solid #f1f5f9;">
        <div style="min-width:0; flex:1;">
          <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <p style="margin:0; font-weight:600; font-size:14px; color:#0f172a;">{{ $p->jenisSurat->nama ?? '-' }}</p>
            @if ($p->isLembarPersetujuan())
              <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; font-size:10.5px; font-weight:600; padding:2px 7px;">
                Lembar Persetujuan
              </span>
            @endif
          </div>
          <p class="text-muted" style="margin:2px 0 0; font-size:12px;">
            {{ $p->nomor_pengajuan }} &bull; {{ $p->created_at->translatedFormat('j F Y') }}
            @if ($p->surat)
              &bull; <span style="color:#065F46; font-weight:500;">No: {{ $p->surat->nomor_surat }}</span>
            @endif
          </p>
        </div>
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
          <span class="badge {{ $p->status_badge_class }}">{{ $p->status_label }}</span>
          @if ($p->status === 'SELESAI' && $p->surat)
            <a href="{{ route('surat.cetak', $p->surat->id) }}" target="_blank" class="btn btn-sm btn-primary" style="background:#065F46; border-color:#065F46; color:#fff; display:inline-flex; align-items:center; gap:5px; font-weight:600; padding:6px 12px; font-size:12px;">
              <x-icon name="download" :size="13" /> Unduh Surat
            </a>
          @endif
          <a href="{{ route('mahasiswa.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline" style="padding:6px 12px; font-size:12px;">
            Detail
          </a>
        </div>
      </div>
    @endforeach
  @endif
</div>
@endsection
