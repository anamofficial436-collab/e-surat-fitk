@extends('layouts.app', ['pageTitle' => 'Persyaratan Berkas'])

@section('content')
<a href="{{ route('admin.jenis-surat.index') }}" class="text-muted" style="font-size:13px; display:inline-flex; align-items:center; gap:4px; margin-bottom:8px;">
  <x-icon name="arrow-left" :size="13" /> Kembali ke Jenis Surat
</a>
<h1 style="font-size:22px; margin:0 0 4px;">Persyaratan Berkas</h1>
<p class="text-muted" style="margin-bottom:20px;">
  <strong>{{ $jenis->nama }}</strong> — tiap persyaratan menjadi satu kolom unggah tersendiri di form mahasiswa.
</p>

<div class="card" style="margin-bottom:20px; max-width:560px;">
  <div class="card-header"><span class="card-title"><x-icon name="plus" :size="17" /> Tambah Persyaratan</span></div>
  <form method="POST" action="{{ route('admin.jenis-surat.persyaratan.store', $jenis->id) }}">
    @csrf
    <div class="field">
      <label>Nama Berkas</label>
      <input type="text" name="nama" placeholder="mis. Scan KTM Asli" required>
    </div>

    @if (!empty($opsi))
      <div class="field">
        <label>Berlaku untuk Keperluan</label>
        <select name="varian">
          <option value="">Semua pilihan keperluan</option>
          @foreach ($opsi as $o)
            <option value="{{ $o }}">{{ $o }}</option>
          @endforeach
        </select>
      </div>
    @endif

    <div class="grid-2">
      <div class="field">
        <label>Urutan Tampil</label>
        <input type="number" name="urutan" value="{{ $daftar->count() + 1 }}" min="1">
      </div>
      <div class="field" style="justify-content:flex-end;">
        <label style="display:flex; align-items:center; gap:8px; font-weight:400; cursor:pointer; height:42px;">
          <input type="checkbox" name="wajib" value="1" checked style="width:16px; height:16px;">
          Wajib diunggah
        </label>
      </div>
    </div>
    <button type="submit" class="btn btn-primary"><x-icon name="plus" :size="15" /> Tambah</button>
  </form>
</div>

<div class="card p-0">
  <div style="padding:20px 20px 0;">
    <span class="card-title"><x-icon name="image" :size="17" /> Daftar Persyaratan ({{ $daftar->count() }})</span>
  </div>

  @if ($daftar->isEmpty())
    <div style="padding:20px;">
      <div class="empty-state">
        <div class="icon-wrap"><x-icon name="image" :size="22" /></div>
        <p class="title">Belum ada persyaratan</p>
        <p class="desc">Tanpa persyaratan, mahasiswa melihat kotak unggah berkas umum (minimal 1 berkas).</p>
      </div>
    </div>
  @else
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th style="width:50px;">Urutan</th>
            <th>Nama Berkas</th>
            <th>Berlaku untuk</th>
            <th>Sifat</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($daftar as $p)
            <tr>
              <td class="text-muted">{{ $p->urutan }}</td>
              <td style="font-weight:500;">{{ $p->nama }}</td>
              <td class="text-muted">{{ $p->varian ?: 'Semua' }}</td>
              <td>
                <span class="badge {{ $p->wajib ? 'badge-revisi' : 'badge-diajukan' }}">
                  {{ $p->wajib ? 'Wajib' : 'Opsional' }}
                </span>
              </td>
              <td style="text-align:right;">
                <form method="POST" action="{{ route('admin.persyaratan.destroy', $p->id) }}" style="display:inline;" onsubmit="return confirm('Hapus persyaratan ini? Berkas yang sudah pernah diunggah mahasiswa tidak ikut terhapus.')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-outline btn-sm">
                    <x-icon name="x" :size="13" /> Hapus
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
