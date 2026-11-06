@extends('layouts.app', ['pageTitle' => 'Program Studi'])

@section('content')
<h1 style="font-size:22px; margin-bottom:4px; display:flex; align-items:center; gap:8px;">
  <x-icon name="users" :size="20" /> Kelola Program Studi
</h1>
<p class="text-muted" style="margin-bottom:20px;">
  Daftar program studi untuk akun mahasiswa. Gelar lulusan dipakai otomatis di Surat Keterangan Lulus.
</p>

<div class="card" style="margin-bottom:20px; max-width:520px;">
  <div class="card-header"><span class="card-title"><x-icon name="plus" :size="17" /> Tambah Program Studi</span></div>
  <form method="POST" action="{{ route('admin.program-studi.store') }}">
    @csrf
    <div class="field">
      <label>Nama Program Studi</label>
      <input type="text" name="nama" placeholder="mis. Pendidikan Bahasa Inggris" required>
    </div>
    <div class="field">
      <label>Gelar Lulusan</label>
      <input type="text" name="gelar" placeholder="mis. Sarjana Pendidikan (S.Pd)">
    </div>
    <button type="submit" class="btn btn-primary"><x-icon name="plus" :size="15" /> Tambah</button>
  </form>
</div>

<div class="card p-0">
  <div style="padding:20px 20px 0;"><span class="card-title"><x-icon name="inbox" :size="17" /> Daftar Program Studi</span></div>
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Nama Program Studi</th>
          <th>Gelar Lulusan</th>
          <th>Jumlah Mahasiswa</th>
          <th>Status</th>
          <th style="text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($prodiList as $p)
          <tr>
            <td style="font-weight:500;">{{ $p->nama }}</td>
            <td class="text-muted">{{ $p->gelar ?: '-' }}</td>
            <td class="text-muted" style="font-weight:600;">{{ $p->mahasiswa_count }} Mahasiswa</td>
            <td>
              <span class="badge {{ $p->aktif ? 'badge-disetujui' : 'badge-diajukan' }}">
                {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
              </span>
            </td>
            <td style="text-align:right;">
              <div class="flex gap-2" style="justify-content:flex-end;">
                <button type="button" class="btn btn-outline btn-sm" onclick="openModal('modalGelar{{ $p->id }}')">
                  Ubah Gelar
                </button>
                <form method="POST" action="{{ route('admin.program-studi.toggle', $p->id) }}" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn btn-outline btn-sm">
                    {{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach ($prodiList as $p)
  <div class="modal-overlay" id="modalGelar{{ $p->id }}">
    <div class="modal-box">
      <h2 style="font-size:17px; margin-bottom:12px;">Gelar — {{ \App\Services\SuratService::prodiResmi($p->nama) }}</h2>
      <form method="POST" action="{{ route('admin.program-studi.update', $p->id) }}">
        @csrf
        @method('PUT')
        <div class="field">
          <label>Gelar Lulusan</label>
          <input type="text" name="gelar" value="{{ $p->gelar }}" placeholder="mis. Sarjana Pendidikan (S.Pd)">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeModal('modalGelar{{ $p->id }}')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
@endforeach
@endsection
