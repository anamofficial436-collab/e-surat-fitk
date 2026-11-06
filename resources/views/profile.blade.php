@extends('layouts.app', ['pageTitle' => 'Profil Saya'])

@section('content')
<div style="max-width: 680px; margin: 0 auto;">
  <div class="flex items-center justify-between mb-4" style="flex-wrap: wrap; gap: 12px;">
    <div>
      <h1 style="font-size: 22px; margin: 0; display: flex; align-items: center; gap: 8px;">
        <x-icon name="user" :size="22" /> Edit Profil & Foto Avatar
      </h1>
      <p class="text-muted" style="margin: 4px 0 0; font-size: 13px;">
        Kelola informasi kontak dan foto avatar profil akun Anda.
      </p>
    </div>
  </div>

  @if (session('success'))
    <div class="banner banner-success mb-4" style="margin-bottom: 16px; padding: 12px 16px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 8px; color: #065F46; font-size: 13.5px; display: flex; align-items: center; gap: 8px;">
      <x-icon name="check-circle" :size="18" /> {{ session('success') }}
    </div>
  @endif

  @if ($errors->any())
    <div class="banner banner-danger mb-4" style="margin-bottom: 16px; padding: 12px 16px; background: #FEF2F2; border: 1px solid #FECACA; border-radius: 8px; color: #991B1B;">
      <ul style="margin: 0; padding-left: 18px; font-size: 13px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card" style="margin-bottom: 20px;">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <!-- AVATAR UPLOAD SECTION -->
      <div style="display: flex; align-items: center; gap: 20px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9; margin-bottom: 20px; flex-wrap: wrap;">
        <div style="position: relative;">
          @if ($user->avatar_url)
            <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="Avatar"
                 style="width: 88px; height: 88px; border-radius: 50%; object-fit: cover; border: 3px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
          @else
            <div id="avatarFallback"
                 style="width: 88px; height: 88px; border-radius: 50%; background: #065F46; color: #fff; font-size: 28px; font-weight: bold; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
              {{ strtoupper(substr($user->nama ?? $user->email, 0, 2)) }}
            </div>
            <img id="avatarPreview" src="" alt="Avatar"
                 style="display: none; width: 88px; height: 88px; border-radius: 50%; object-fit: cover; border: 3px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
          @endif
        </div>

        <div style="flex: 1; min-width: 220px;">
          <label style="display: block; font-weight: 600; font-size: 13.5px; margin-bottom: 4px; color: #1e293b;">
            Foto Avatar Profil
          </label>
          <p style="margin: 0 0 10px; font-size: 12px; color: #64748b;">
            Unggah foto resmi terbaru. Format: JPG, JPEG, PNG (Maksimal 2MB).
          </p>
          <input type="file" name="avatar" id="avatarInput" accept="image/jpeg,image/png,image/jpg"
                 style="font-size: 12.5px; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px 10px; width: 100%; background: #f8fafc;"
                 onchange="previewImage(this)">
        </div>
      </div>

      <!-- FORM FIELDS -->
      <div style="display: grid; gap: 16px;">
        <div>
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155;">
            Nama Lengkap
          </label>
          <input type="text" name="nama" value="{{ old('nama', $mahasiswa ? $mahasiswa->nama : $user->nama) }}"
                 class="input" style="width: 100%;" required>
        </div>

        @if ($mahasiswa)
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
            <div>
              <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155;">
                NIM
              </label>
              <input type="text" value="{{ $mahasiswa->nim }}" class="input" style="width: 100%; background: #f1f5f9; color: #64748b;" readonly>
            </div>
            <div>
              <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155;">
                Program Studi
              </label>
              <input type="text" value="{{ $mahasiswa->program_studi }}" class="input" style="width: 100%; background: #f1f5f9; color: #64748b;" readonly>
            </div>
          </div>
        @endif

        <div>
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155;">
            Email Akun
          </label>
          <input type="email" value="{{ $user->email }}" class="input" style="width: 100%; background: #f1f5f9; color: #64748b;" readonly>
        </div>

        <div>
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155;">
            Nomor WhatsApp / HP
          </label>
          <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $mahasiswa ? $mahasiswa->no_whatsapp : '') }}"
                 placeholder="Contoh: 08123456789" class="input" style="width: 100%;">
          <span style="font-size: 11.5px; color: #64748b; margin-top: 3px; display: block;">
            Digunakan untuk konfirmasi dan notifikasi status pengajuan surat.
          </span>
        </div>

        <div>
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; color: #334155;">
            Alamat Domisili
          </label>
          <textarea name="alamat" rows="3" class="input" style="width: 100%; resize: vertical;"
                    placeholder="Alamat tempat tinggal saat ini...">{{ old('alamat', $mahasiswa ? $mahasiswa->alamat : '') }}</textarea>
        </div>
      </div>

      <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; gap: 12px;">
        <button type="submit" class="btn btn-primary" style="padding: 10px 24px; font-weight: 600;">
          <x-icon name="check" :size="16" /> Simpan Perubahan Profil
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function previewImage(input) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function(e) {
        const preview = document.getElementById('avatarPreview');
        const fallback = document.getElementById('avatarFallback');
        if (preview) {
          preview.src = e.target.result;
          preview.style.display = 'block';
        }
        if (fallback) {
          fallback.style.display = 'none';
        }
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
</script>
@endsection
