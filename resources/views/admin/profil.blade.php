@extends('layouts.app', ['pageTitle' => 'Profil Admin'])

@section('content')
<div style="max-width:960px; margin:0 auto;">
  <div style="margin-bottom:20px;">
    <h1 style="font-size:22px; margin:0 0 4px; display:flex; align-items:center; gap:8px;">
      <x-icon name="user" :size="20" /> Profil Saya (Admin / Tata Usaha)
    </h1>
    <p class="text-muted" style="margin:0; font-size:13px;">Kelola data diri, jabatan, serta keamanan kata sandi akun Anda.</p>
  </div>

  <div style="display:grid; grid-template-columns:1fr; gap:20px;">
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:20px; align-items:start;">
      
      {{-- Card Identitas & Status --}}
      <div class="card" style="border-top:4px solid #065F46;">
        <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
          <div style="width:64px; height:64px; border-radius:50%; background:#0F172A; color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:24px; font-weight:700; flex-shrink:0;">
            {{ strtoupper(substr($admin->nama ?: 'A', 0, 1)) }}
          </div>
          <div style="min-width:0;">
            <h2 style="font-size:17px; margin:0 0 4px; color:#0f172a; font-weight:700;">{{ $admin->nama }}</h2>
            <p class="text-muted" style="margin:0 0 6px; font-size:12.5px;">{{ $admin->jabatan ?: 'Staf Tata Usaha' }}</p>
            <div>
              @if ($admin->is_super_admin)
                <span class="badge" style="background:#fef3c7; color:#92400e; border:1px solid #fde68a; font-weight:700; font-size:11px;">
                  <x-icon name="crown" :size="12" /> SUPER ADMIN
                </span>
              @else
                <span class="badge" style="background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; font-weight:700; font-size:11px;">
                  ADMIN / STAF TU
                </span>
              @endif
            </div>
          </div>
        </div>

        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 16px; margin-bottom:16px;">
          <div style="display:flex; justify-content:space-between; padding:6px 0; border-bottom:1px solid #f1f5f9; font-size:12.5px;">
            <span class="text-muted">Email Login</span>
            <span style="font-weight:600; color:#0f172a;">{{ $user->email }}</span>
          </div>
          <div style="display:flex; justify-content:space-between; padding:6px 0; border-bottom:1px solid #f1f5f9; font-size:12.5px;">
            <span class="text-muted">Peran Sistem</span>
            <span style="font-weight:600; color:#0f172a;">{{ strtoupper($user->role) }}</span>
          </div>
          <div style="display:flex; justify-content:space-between; padding:6px 0; font-size:12.5px;">
            <span class="text-muted">Bergabung Pada</span>
            <span style="font-weight:600; color:#0f172a;">{{ $admin->created_at ? $admin->created_at->translatedFormat('d F Y') : '-' }}</span>
          </div>
        </div>

        <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:8px; text-align:center;">
          <div style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:8px; padding:10px 4px;">
            <div style="font-size:18px; font-weight:700; color:#065f46;">{{ $stats['total_pengajuan'] ?? 0 }}</div>
            <div style="font-size:10.5px; color:#065f46; font-weight:500;">Pengajuan</div>
          </div>
          <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:8px; padding:10px 4px;">
            <div style="font-size:18px; font-weight:700; color:#b45309;">{{ $stats['perlu_revisi'] ?? 0 }}</div>
            <div style="font-size:10.5px; color:#b45309; font-weight:500;">Revisi</div>
          </div>
          <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:10px 4px;">
            <div style="font-size:18px; font-weight:700; color:#1d4ed8;">{{ $stats['surat_terbit'] ?? 0 }}</div>
            <div style="font-size:10.5px; color:#1d4ed8; font-weight:500;">Terbit</div>
          </div>
        </div>
      </div>

      {{-- Form Edit Data Profil --}}
      <div style="display:flex; flex-direction:column; gap:20px;">
        <div class="card">
          <div class="card-header" style="margin-bottom:14px;">
            <span class="card-title" style="display:flex; align-items:center; gap:8px; font-size:15px;">
              <x-icon name="user" :size="16" /> Edit Informasi Akun
            </span>
          </div>
          <form method="POST" action="{{ route('admin.profil.update') }}">
            @csrf
            @method('PUT')
            <div class="field">
              <label>Nama Lengkap & Gelar <span class="text-danger">*</span></label>
              <input type="text" name="nama" value="{{ old('nama', $admin->nama) }}" required>
            </div>
            <div class="field">
              <label>Jabatan di Lembaga</label>
              <input type="text" name="jabatan" value="{{ old('jabatan', $admin->jabatan) }}" placeholder="mis. Staf Tata Usaha Akademik FITK">
            </div>
            <div class="field">
              <label>Email Pengguna</label>
              <input type="email" value="{{ $user->email }}" disabled style="background:#f1f5f9; cursor:not-allowed;">
              <span class="hint">Alamat email login dikelola oleh Super Admin pada menu Kelola Akun.</span>
            </div>
            <button type="submit" class="btn btn-primary" style="display:inline-flex; align-items:center; gap:6px;">
              <x-icon name="check" :size="14" /> Simpan Perubahan Profil
            </button>
          </form>
        </div>

        {{-- Form Ganti Kata Sandi --}}
        <div class="card">
          <div class="card-header" style="margin-bottom:14px;">
            <span class="card-title" style="display:flex; align-items:center; gap:8px; font-size:15px;">
              <x-icon name="lock" :size="16" /> Perbarui Kata Sandi
            </span>
          </div>
          <form method="POST" action="{{ route('admin.profil.password') }}">
            @csrf
            <div class="field">
              <label>Kata Sandi Saat Ini <span class="text-danger">*</span></label>
              <input type="password" name="current_password" required placeholder="Masukkan kata sandi lama Anda">
            </div>
            <div class="grid-2">
              <div class="field">
                <label>Kata Sandi Baru <span class="text-danger">*</span></label>
                <input type="password" name="password" minlength="6" required placeholder="Minimal 6 karakter">
              </div>
              <div class="field">
                <label>Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                <input type="password" name="password_confirmation" minlength="6" required placeholder="Ulangi kata sandi baru">
              </div>
            </div>
            <button type="submit" class="btn btn-outline" style="display:inline-flex; align-items:center; gap:6px;">
              <x-icon name="key" :size="14" /> Update Kata Sandi
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
