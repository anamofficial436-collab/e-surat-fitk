@extends('layouts.app', ['pageTitle' => 'Kelola Akun'])

@section('content')
<h1 style="font-size:22px; margin-bottom:4px; display:flex; align-items:center; gap:8px;">
  <x-icon name="users" :size="20" /> Kelola Akun Admin/TU
</h1>
<p class="text-muted" style="margin-bottom:20px;">
  Hanya Super Admin yang bisa menambah akun baru atau mengubah status Super Admin.
</p>

<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title"><x-icon name="plus" :size="17" /> Tambah Admin Baru</span></div>
  <form method="POST" action="{{ route('admin.akun.store') }}">
    @csrf
    <div class="grid-2">
      <div class="field">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama') }}" required>
      </div>
      <div class="field">
        <label>Jabatan</label>
        <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="mis. Staf TU Akademik">
      </div>
      <div class="field">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
      </div>
      <div class="field">
        <label>Kata Sandi</label>
        <input type="password" name="password" minlength="6" required>
      </div>
    </div>
    <label style="display:flex; align-items:center; gap:8px; font-size:13px; margin-bottom:16px; cursor:pointer;">
      <input type="checkbox" name="is_super_admin" value="1" style="width:16px; height:16px;">
      Jadikan Super Admin (bisa mengelola akun admin lain)
    </label>
    <button type="submit" class="btn btn-primary"><x-icon name="plus" :size="15" /> Tambah Admin</button>
  </form>
</div>

<div class="card p-0">
  <div style="padding:20px 20px 0;"><span class="card-title"><x-icon name="shield" :size="17" /> Daftar Admin/TU</span></div>
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Email</th>
          <th>Jabatan</th>
          <th>Status</th>
          <th style="text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($adminList as $a)
          <tr>
            <td style="font-weight:500;">{{ $a->nama }}</td>
            <td class="text-muted">{{ $a->user->email ?? '-' }}</td>
            <td class="text-muted">{{ $a->jabatan ?: '-' }}</td>
            <td>
              @if ($a->is_super_admin)
                <span class="badge badge-super"><x-icon name="crown" :size="12" /> Super Admin</span>
              @else
                <span class="badge badge-diajukan">Admin</span>
              @endif
            </td>
            <td style="text-align:right;">
              <div class="flex gap-2" style="justify-content:flex-end; flex-wrap:wrap;">
                <button type="button" class="btn btn-outline btn-sm" onclick="openModal('modalReset{{ $a->id }}')">
                  <x-icon name="key" :size="13" /> Reset Sandi
                </button>

                @if (!($a->is_super_admin && $jumlahSuperAdmin <= 1))
                  <form method="POST" action="{{ route('admin.akun.toggle-super', $a->id) }}" onsubmit="return confirm('Yakin ubah status Super Admin untuk {{ addslashes($a->nama) }}?')">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                      {{ $a->is_super_admin ? 'Cabut Super Admin' : 'Jadikan Super Admin' }}
                    </button>
                  </form>
                @endif

                @if ($a->user_id !== auth()->id() && !($a->is_super_admin && $jumlahSuperAdmin <= 1))
                  <form method="POST" action="{{ route('admin.akun.destroy', $a->id) }}" onsubmit="return confirm('Hapus akun admin {{ addslashes($a->nama) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm" style="color:var(--status-error);">
                      <x-icon name="x" :size="13" /> Hapus
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>

          <div class="modal-overlay" id="modalReset{{ $a->id }}">
            <div class="modal-box">
              <h2 style="font-size:17px; margin-bottom:12px;">Reset Sandi — {{ $a->nama }}</h2>
              <form method="POST" action="{{ route('admin.akun.reset-password', $a->id) }}">
                @csrf
                <div class="field">
                  <label>Sandi Baru</label>
                  <input type="password" name="password_baru" minlength="6" required>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline" onclick="closeModal('modalReset{{ $a->id }}')">Batal</button>
                  <button type="submit" class="btn btn-primary">Simpan Sandi Baru</button>
                </div>
              </form>
            </div>
          </div>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
