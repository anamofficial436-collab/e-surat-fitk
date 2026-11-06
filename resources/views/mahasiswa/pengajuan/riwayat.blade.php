@extends('layouts.app', ['pageTitle' => 'Riwayat Pengajuan'])

@section('content')
<h1 style="font-size:22px; margin-bottom:16px;">Riwayat Pengajuan</h1>

<div class="card {{ $list->isEmpty() ? '' : 'p-0' }}">
  @if ($list->isEmpty())
    <div class="empty-state">
      <div class="icon-wrap"><x-icon name="history" :size="22" /></div>
      <p class="title">Belum ada riwayat</p>
      <p class="desc">Riwayat seluruh pengajuan Anda—termasuk yang sudah selesai—akan tampil di sini.</p>
    </div>
  @else
    @foreach ($list as $p)
      <a href="{{ route('mahasiswa.pengajuan.show', $p->id) }}" class="list-row">
        <div style="min-width:0;">
          <p style="margin:0; font-weight:500;">{{ $p->jenisSurat->nama ?? '-' }}</p>
          <p class="text-muted" style="margin:2px 0 0; font-size:12px;">
            {{ $p->nomor_pengajuan }} · {{ $p->created_at->translatedFormat('j F Y') }}
          </p>
        </div>
        <span class="badge {{ $p->status_badge_class }}">{{ $p->status_label }}</span>
      </a>
    @endforeach
  @endif
</div>
@endsection
