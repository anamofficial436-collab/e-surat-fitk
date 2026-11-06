@extends('layouts.app', ['pageTitle' => 'Profil Saya'])

@section('content')
<div style="max-width:540px; margin:0 auto;">
  <div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:12px;">
    <div>
      <h1 style="font-size:22px; margin:0; display:flex; align-items:center; gap:8px;">
        <x-icon name="user" :size="20" /> Profil Saya
      </h1>
      <p class="text-muted" style="margin:4px 0 0; font-size:13px;">Informasi data diri mahasiswa yang terdaftar di pangkalan data.</p>
    </div>
    <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
      <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; font-size:11.5px; padding:4px 10px; font-weight:600;">
        Read-Only
      </span>
      <a href="{{ route('profile.index') }}" class="btn btn-primary btn-sm" style="display:inline-flex; align-items:center; gap:6px;">
        <x-icon name="pencil" :size="15" /> Edit Profil & Avatar
      </a>
    </div>
  </div>

  <div class="card" style="margin-bottom:16px;">
    <div class="card-header" style="border-bottom:1px solid #f1f5f9; padding-bottom:12px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between;">
      <span class="card-title" style="font-size:15px; font-weight:600; display:flex; align-items:center; gap:6px;">
        <x-icon name="user" :size="17" /> Data Mahasiswa
      </span>
      @if ($mahasiswa->avatar_url)
        <img src="{{ $mahasiswa->avatar_url }}" alt="Avatar" style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:2px solid #e2e8f0;">
      @endif
    </div>
    <dl class="data-list" style="display:grid; grid-template-columns: 140px 1fr; gap: 10px 16px; margin:0; font-size:13.5px;">
      <dt style="color:#64748b; font-weight:500;">Nama Lengkap</dt>
      <dd style="font-weight:600; color:#0f172a; margin:0;">{{ $mahasiswa->nama }}</dd>

      <dt style="color:#64748b; font-weight:500;">NIM</dt>
      <dd style="margin:0;"><code style="font-size:12.5px; background:#f1f5f9; padding:2px 8px; border-radius:6px; color:#1e293b;">{{ $mahasiswa->nim }}</code></dd>

      <dt style="color:#64748b; font-weight:500;">Program Studi</dt>
      <dd style="margin:0; color:#1e293b;">{{ $mahasiswa->program_studi }}</dd>

      <dt style="color:#64748b; font-weight:500;">Fakultas</dt>
      <dd style="margin:0; color:#1e293b;">{{ $mahasiswa->fakultas }}</dd>

      <dt style="color:#64748b; font-weight:500;">Email Akun</dt>
      <dd style="margin:0; color:#1e293b;">{{ auth()->user()->email }}</dd>

      <dt style="color:#64748b; font-weight:500;">No. HP / WhatsApp</dt>
      <dd style="margin:0; color:#1e293b;">{{ $mahasiswa->no_whatsapp ?: '-' }}</dd>

      <dt style="color:#64748b; font-weight:500;">Alamat Domisili</dt>
      <dd style="margin:0; color:#1e293b;">{{ $mahasiswa->alamat ?: '-' }}</dd>

      <dt style="color:#64748b; font-weight:500;">Dosen Pembimbing Akademik (PA)</dt>
      <dd style="margin:0; color:#1e293b;">
        @if($mahasiswa->nama_dosen_pa)
          <span style="font-weight:600;">{{ $mahasiswa->nama_dosen_pa }}</span>
          @if($mahasiswa->nip_dosen_pa)
            <br><span style="font-size:12px; color:#64748b;">NIP. {{ $mahasiswa->nip_dosen_pa }}</span>
          @endif
        @else
          <span style="color:#94a3b8; font-style:italic;">Belum tercatat — hubungi TU atau perbarui via portal akademik</span>
        @endif
      </dd>
    </dl>
  </div>

  <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:14px 16px; font-size:12.5px; color:#64748b; display:flex; align-items:flex-start; gap:10px; line-height:1.5;">
    <x-icon name="check-circle" :size="16" style="color:#065F46; flex-shrink:0; margin-top:2px;" />
    <div>
      <span style="font-weight:600; color:#334155; display:block; margin-bottom:2px;">Data Terintegrasi Akademik</span>
      Biodata mahasiswa disinkronisasi langsung dari sistem pangkalan data akademik kampus. Apabila terdapat ketidaksesuaian data diri, silakan hubungi bagian Tata Usaha / Akademik Fakultas.
    </div>
  </div>
</div>
@endsection
