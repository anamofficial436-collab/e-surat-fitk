@extends('layouts.app', ['pageTitle' => 'Dashboard Admin'])

@section('content')
@php
  $user = auth()->user();
  $adminRoleBadge = $user && $user->isSuperAdmin() ? 'SUPER ADMIN' : 'ADMIN / TU';
  $badgeStyle = $user && $user->isSuperAdmin()
    ? 'background:#fef3c7; color:#92400e; border:1px solid #fde68a;'
    : 'background:#eff6ff; color:#1e40af; border:1px solid #dbeafe;';
  $perluTindakan = $stats['perlu_tindakan'] ?? (($stats['baru'] ?? 0) + ($stats['verifikasi'] ?? 0));
@endphp

<div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:16px;">
  <div>
    <div class="flex items-center gap-2" style="margin-bottom:4px;">
      <h1 style="font-size:22px; margin:0;">Dashboard Admin</h1>
      <span class="badge" style="{{ $badgeStyle }} font-weight:700; font-size:11px; letter-spacing:0.04em;">{{ $adminRoleBadge }}</span>
    </div>
    <p class="text-muted" style="margin:0; font-size:13.5px;">Ringkasan aktivitas dan pemantauan permohonan surat masuk.</p>
  </div>
</div>

<!-- 4 KPI Metric Cards Utama -->
<div class="stat-grid admin" style="margin-bottom:24px;">
  <!-- 1. Total Pengajuan -->
  <div class="card stat-card" style="padding:20px; border-radius:14px; background:#ffffff; border:1px solid #e2e8f0;">
    <div class="stat-icon info" style="width:48px; height:48px; border-radius:12px; background:#eff6ff; color:#2563eb;">
      <x-icon name="file" :size="22" />
    </div>
    <div style="min-width:0; flex:1;">
      <p class="stat-value" style="font-size:26px; font-weight:700; color:#0f172a; margin:0; line-height:1.2;">{{ $stats['total'] }}</p>
      <p class="stat-label" style="font-size:13px; font-weight:600; color:#334155; margin:3px 0 0;">{{ __('Total Pengajuan') }}</p>
      <p style="font-size:11.5px; color:#64748b; margin:2px 0 0;">Akumulasi permohonan surat</p>
    </div>
  </div>

  <!-- 2. Perlu Tindakan (Baru + Sedang Diverifikasi) -->
  <div class="card stat-card" style="padding:20px; border-radius:14px; background:#ffffff; border:1px solid #e2e8f0;">
    <div class="stat-icon purple" style="width:48px; height:48px; border-radius:12px; background:#eef2ff; color:#4f46e5;">
      <x-icon name="inbox" :size="22" />
    </div>
    <div style="min-width:0; flex:1;">
      <p class="stat-value" style="font-size:26px; font-weight:700; color:#0f172a; margin:0; line-height:1.2;">{{ $perluTindakan }}</p>
      <p class="stat-label" style="font-size:13px; font-weight:600; color:#334155; margin:3px 0 0;">{{ __('Perlu Tindakan') }}</p>
      <p style="font-size:11.5px; color:#64748b; margin:2px 0 0;">{{ $stats['baru'] }} baru · {{ $stats['verifikasi'] }} verifikasi</p>
    </div>
  </div>

  <!-- 3. Perlu Revisi (Amber Indicator) -->
  <div class="card stat-card" style="padding:20px; border-radius:14px; background:#ffffff; border:1px solid #fed7aa;">
    <div class="stat-icon warning" style="width:48px; height:48px; border-radius:12px; background:#fff7ed; color:#ea580c;">
      <x-icon name="alert" :size="22" />
    </div>
    <div style="min-width:0; flex:1;">
      <p class="stat-value" style="font-size:26px; font-weight:700; color:#9a3412; margin:0; line-height:1.2;">{{ $stats['revisi'] }}</p>
      <p class="stat-label" style="font-size:13px; font-weight:600; color:#9a3412; margin:3px 0 0;">{{ __('Perlu Revisi') }}</p>
      <p style="font-size:11.5px; color:#c2410c; margin:2px 0 0;">Menunggu perbaikan berkas</p>
    </div>
  </div>

  <!-- 4. Surat Diterbitkan / Selesai (Emerald Indicator) -->
  <div class="card stat-card" style="padding:20px; border-radius:14px; background:#ffffff; border:1px solid #bbf7d0;">
    <div class="stat-icon success" style="width:48px; height:48px; border-radius:12px; background:#ecfdf5; color:#059669;">
      <x-icon name="check-circle" :size="22" />
    </div>
    <div style="min-width:0; flex:1;">
      <p class="stat-value" style="font-size:26px; font-weight:700; color:#065f46; margin:0; line-height:1.2;">{{ $stats['selesai'] }}</p>
      <p class="stat-label" style="font-size:13px; font-weight:600; color:#065f46; margin:3px 0 0;">{{ __('Surat Diterbitkan') }} / {{ __('Selesai') }}</p>
      <p style="font-size:11.5px; color:#047857; margin:2px 0 0;">Surat resmi siap diunduh</p>
    </div>
  </div>
</div>

<!-- Tabel Pengajuan Terbaru (Recent Activity) -->
<div class="card p-0" style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; overflow:hidden;">
  <div class="card-header" style="padding:20px 24px; margin-bottom:0; border-bottom:1px solid #f1f5f9;">
    <div>
      <span class="card-title" style="font-size:16px; font-weight:600; color:#0f172a; display:flex; align-items:center; gap:8px;">
        <x-icon name="history" :size="18" /> Pengajuan Terbaru (Recent Activity)
      </span>
      <p class="text-muted" style="margin:4px 0 0; font-size:12.5px;">Permohonan surat yang baru saja masuk dan membutuhkan pemrosesan.</p>
    </div>
    <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline btn-sm" style="border-radius:8px; font-weight:500;">
      Lihat Semua Pengajuan <x-icon name="arrow-right" :size="13" />
    </a>
  </div>

  @if ($terbaru->isEmpty())
    <div class="empty-state" style="padding:48px 20px;">
      <div class="icon-wrap"><x-icon name="inbox" :size="24" /></div>
      <p class="title" style="font-weight:600;">Belum ada pengajuan masuk</p>
      <p class="desc" style="font-size:13px; color:#64748b;">Pengajuan surat baru dari mahasiswa akan muncul di sini.</p>
    </div>
  @else
    <div class="table-responsive has-mobile-cards overflow-x-auto" style="overflow-x:auto; -webkit-overflow-scrolling:touch; width:100%;">
      <table style="min-width:620px;">
        <thead>
          <tr>
            <th style="padding:14px 24px;">Mahasiswa</th>
            <th style="padding:14px 20px;">Jenis Surat</th>
            <th style="padding:14px 20px;">Tanggal Pengajuan</th>
            <th style="padding:14px 20px;">Status</th>
            <th style="padding:14px 24px; text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($terbaru as $p)
            @php
              $mhsNama = $p->mahasiswa->nama ?? '-';
              $mhsNim = $p->mahasiswa->nim ?? '-';
              $initial = strtoupper(substr($mhsNama, 0, 1));
            @endphp
            <tr>
              <td style="padding:14px 24px;">
                <div style="display:flex; align-items:center; gap:12px;">
                  <div style="width:36px; height:36px; border-radius:999px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; flex-shrink:0; border:1px solid #dbeafe;">
                    {{ $initial }}
                  </div>
                  <div style="min-width:0;">
                    <p style="margin:0; font-weight:600; font-size:13.5px; color:#0f172a;">{{ $mhsNama }}</p>
                    <p style="margin:2px 0 0; font-size:12px; color:#64748b;">{{ $mhsNim }}</p>
                  </div>
                </div>
              </td>
              <td style="padding:14px 20px;">
                <span style="font-weight:500; color:#1e293b; font-size:13px;">{{ $p->jenisSurat->nama ?? '-' }}</span>
                @if ($p->isLembarPersetujuan())
                  <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; font-size:10px; font-weight:600; margin-top:2px; display:inline-block;">
                    Lembar Persetujuan (Syarat SK)
                  </span>
                @endif
                <span style="display:block; font-size:11.5px; color:#94a3b8; margin-top:2px;">{{ $p->nomor_pengajuan }}</span>
              </td>
              <td style="padding:14px 20px; color:#64748b; font-size:13px;">
                {{ $p->created_at->translatedFormat('d M Y') }}
                <span style="display:block; font-size:11.5px; color:#94a3b8;">{{ $p->created_at->format('H:i') }} WIB</span>
              </td>
              <td style="padding:14px 20px;">
                <span class="badge {{ $p->status_badge_class }}" style="font-size:11.5px; padding:4px 10px;">
                  {{ $p->status_label }}
                </span>
              </td>
              <td style="padding:14px 24px; text-align:right;">
                <a href="{{ route('admin.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline" style="border-radius:6px; font-weight:500;">
                  Detail <x-icon name="arrow-right" :size="13" />
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Tampilan Alternatif Mobile Cards (Layar Ponsel / HP) -->
    <div class="mobile-cards">
      @foreach ($terbaru as $p)
        <div class="list-row" style="display:flex; flex-direction:column; align-items:stretch; gap:8px; padding:14px 16px; border-bottom:1px solid #f1f5f9;">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
            <span style="font-weight:600; font-size:13px; color:#0f172a;">{{ $p->nomor_pengajuan }}</span>
            <span class="badge {{ $p->status_badge_class }}" style="font-size:11px;">{{ $p->status_label }}</span>
          </div>
          <div>
            <p style="margin:0; font-weight:600; font-size:13.5px; color:#0f172a;">{{ $p->mahasiswa->nama ?? '-' }}</p>
            <p class="text-muted" style="margin:2px 0 0; font-size:12px;">{{ $p->mahasiswa->nim ?? '-' }} · {{ $p->mahasiswa->program_studi ?? '-' }}</p>
          </div>
          <div style="display:flex; align-items:center; justify-content:space-between; gap:6px; margin-top:2px;">
            <p class="text-muted" style="margin:0; font-size:12px;">
              {{ $p->jenisSurat->nama ?? '-' }}
            </p>
            <span style="font-size:11px; color:#94a3b8; flex-shrink:0;">{{ $p->created_at->translatedFormat('d M Y') }}</span>
          </div>
          <div style="margin-top:6px;">
            <a href="{{ route('admin.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline" style="width:100%; justify-content:center; border-radius:6px;">
              Lihat Detail & Verifikasi <x-icon name="arrow-right" :size="13" />
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
