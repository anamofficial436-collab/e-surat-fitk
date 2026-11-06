@extends('layouts.app', ['pageTitle' => 'Pengaturan'])

@section('content')
<h1 style="font-size:22px; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
  <x-icon name="settings" :size="20" /> Pengaturan
</h1>

<div style="max-width:900px; display:flex; flex-direction:column; gap:20px;">

  {{-- === LOGO KOP === --}}
  <div class="card">
    <div class="card-header"><span class="card-title"><x-icon name="image" :size="17" /> Logo Kop Surat</span></div>
    <p class="text-muted" style="margin-top:0;">Logo muncul di kop surat dan di sidebar aplikasi. {{ $logoCustom ? 'Saat ini memakai logo kustom.' : 'Saat ini memakai logo bawaan kampus.' }}</p>
    <div style="display:flex; align-items:center; gap:14px; margin-bottom:16px; padding:14px; border:1px solid rgba(21,52,42,0.1); border-radius:var(--radius-sm);">
      <img src="{{ $logoUrl }}" alt="Logo saat ini" style="width:56px; height:56px; object-fit:contain; border-radius:8px; background:var(--surface);">
      <div>
        <p style="margin:0; font-weight:500; font-size:13px;">{{ $logoCustom ? 'Logo yang Anda unggah' : 'Logo bawaan' }}</p>
        <p class="text-muted" style="margin:0; font-size:12px;">Unggah gambar baru di bawah untuk menggantinya.</p>
      </div>
    </div>
    <form method="POST" action="{{ route('admin.pengaturan.logo') }}" enctype="multipart/form-data">
      @csrf
      <div class="field">
        <label>Pilih File Logo</label>
        <input type="file" name="logo" accept=".png,.jpg,.jpeg" required>
        <span class="hint">PNG atau JPG, maks. 2MB. Disarankan gambar dengan latar transparan/putih.</span>
      </div>
      <button type="submit" class="btn btn-primary"><x-icon name="upload" :size="15" /> Simpan Logo</button>
    </form>
  </div>



  {{-- === KONTROL PERIODE 3 JENIS SURAT MANDIRI === --}}
  <div class="card" style="border-top:4px solid #065F46;">
    <div class="card-header" style="margin-bottom:12px;">
      <span class="card-title" style="display:flex; align-items:center; gap:8px; font-size:16px;">
        <x-icon name="calendar" :size="18" /> Kontrol Periode Layanan Akademik (3 Surat Mandiri)
      </span>
    </div>
    <p class="text-muted" style="margin-top:0; font-size:13px; line-height:1.5;">
      Atur jadwal buka/tutup pengajuan mahasiswa secara mandiri untuk masing-masing dari 3 jenis layanan akademik. 
      Jika periode suatu surat ditutup, mahasiswa <strong>tidak dapat mengajukan surat tersebut</strong> dan <strong>tidak dapat mengunduh lembar persetujuannya</strong>.
    </p>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(250px, 1fr)); gap:16px; margin-top:16px;">
      
      {{-- 1. SK Cuti Kuliah --}}
      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-top:3px solid {{ ($periodeCuti ?? '1') == '1' ? '#16a34a' : '#dc2626' }}; border-radius:10px; padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <span style="font-weight:700; font-size:14px; color:#0f172a;">SK Cuti Kuliah</span>
            @if (($periodeCuti ?? '1') == '1')
              <span class="badge" style="background:#dcfce7; color:#15803d; border:1px solid #86efac; font-weight:700; font-size:10.5px; padding:2px 8px;">DIBUKA</span>
            @else
              <span class="badge" style="background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; font-weight:700; font-size:10.5px; padding:2px 8px;">DITUTUP</span>
            @endif
          </div>
          <p class="text-muted" style="font-size:12px; margin:0 0 14px; line-height:1.4;">
            Permohonan cuti akademik semester dan pengunduhan Lembar Persetujuan Cuti DocuSign.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" style="margin:0;">
          @csrf
          <input type="hidden" name="toggle_periode_cuti" value="1">
          @if (($periodeCuti ?? '1') == '1')
            <button type="submit" class="btn btn-outline btn-sm w-full" style="color:#b91c1c; border-color:#fca5a5; font-weight:600; width:100%; justify-content:center;">
              <x-icon name="lock" :size="13" /> Tutup Periode Cuti
            </button>
          @else
            <button type="submit" class="btn btn-primary btn-sm w-full" style="background:#16a34a; border-color:#16a34a; font-weight:600; width:100%; justify-content:center;">
              <x-icon name="check-circle" :size="13" /> Buka Periode Cuti
            </button>
          @endif
        </form>
      </div>

      {{-- 2. SK Aktif Kembali Setelah Cuti --}}
      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-top:3px solid {{ ($periodeAktif ?? '1') == '1' ? '#16a34a' : '#dc2626' }}; border-radius:10px; padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <span style="font-weight:700; font-size:14px; color:#0f172a;">SK Aktif Setelah Cuti</span>
            @if (($periodeAktif ?? '1') == '1')
              <span class="badge" style="background:#dcfce7; color:#15803d; border:1px solid #86efac; font-weight:700; font-size:10.5px; padding:2px 8px;">DIBUKA</span>
            @else
              <span class="badge" style="background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; font-weight:700; font-size:10.5px; padding:2px 8px;">DITUTUP</span>
            @endif
          </div>
          <p class="text-muted" style="font-size:12px; margin:0 0 14px; line-height:1.4;">
            Permohonan aktif kembali kuliah setelah masa cuti berakhir dan lembar persetujuan aktif.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" style="margin:0;">
          @csrf
          <input type="hidden" name="toggle_periode_aktif" value="1">
          @if (($periodeAktif ?? '1') == '1')
            <button type="submit" class="btn btn-outline btn-sm w-full" style="color:#b91c1c; border-color:#fca5a5; font-weight:600; width:100%; justify-content:center;">
              <x-icon name="lock" :size="13" /> Tutup Periode Aktif
            </button>
          @else
            <button type="submit" class="btn btn-primary btn-sm w-full" style="background:#16a34a; border-color:#16a34a; font-weight:600; width:100%; justify-content:center;">
              <x-icon name="check-circle" :size="13" /> Buka Periode Aktif
            </button>
          @endif
        </form>
      </div>

      {{-- 3. Surat Pengantar Mutasi / Keluar --}}
      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-top:3px solid {{ ($periodeMutasi ?? '1') == '1' ? '#16a34a' : '#dc2626' }}; border-radius:10px; padding:16px; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
            <span style="font-weight:700; font-size:14px; color:#0f172a;">Mutasi / Keluar</span>
            @if (($periodeMutasi ?? '1') == '1')
              <span class="badge" style="background:#dcfce7; color:#15803d; border:1px solid #86efac; font-weight:700; font-size:10.5px; padding:2px 8px;">DIBUKA</span>
            @else
              <span class="badge" style="background:#fee2e2; color:#b91c1c; border:1px solid #fca5a5; font-weight:700; font-size:10.5px; padding:2px 8px;">DITUTUP</span>
            @endif
          </div>
          <p class="text-muted" style="font-size:12px; margin:0 0 14px; line-height:1.4;">
            Permohonan rekomendasi / pengantar mutasi pindah kuliah ke perguruan tinggi lain.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" style="margin:0;">
          @csrf
          <input type="hidden" name="toggle_periode_mutasi" value="1">
          @if (($periodeMutasi ?? '1') == '1')
            <button type="submit" class="btn btn-outline btn-sm w-full" style="color:#b91c1c; border-color:#fca5a5; font-weight:600; width:100%; justify-content:center;">
              <x-icon name="lock" :size="13" /> Tutup Periode Mutasi
            </button>
          @else
            <button type="submit" class="btn btn-primary btn-sm w-full" style="background:#16a34a; border-color:#16a34a; font-weight:600; width:100%; justify-content:center;">
              <x-icon name="check-circle" :size="13" /> Buka Periode Mutasi
            </button>
          @endif
        </form>
      </div>

    </div>
  </div>

  {{-- === PEJABAT PENANDATANGAN === --}}
  <div class="card p-0">
    <div style="padding:20px 20px 0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
      <div>
        <span class="card-title" style="display:flex; align-items:center; gap:7px; font-size:15px; font-weight:600;">
          <x-icon name="user" :size="17" /> Pejabat Penandatangan
        </span>
        <p class="text-muted" style="margin:4px 0 0; font-size:12.5px;">Nama pejabat yang tercetak di surat. Kode digunakan saat memilih penandatangan di Jenis Surat.</p>
      </div>
      <button type="button" class="btn btn-primary btn-sm" onclick="openModal('modalTambahPejabat')" style="flex-shrink:0;">
        <x-icon name="plus" :size="14" /> Tambah Pejabat
      </button>
    </div>

    <div class="table-responsive" style="margin-top:16px;">
      <table>
        <thead>
          <tr>
            <th style="min-width:220px;">Nama &amp; Jabatan</th>
            <th style="min-width:140px;">NIP</th>
            <th style="min-width:130px;">Pangkat/Gol</th>
            <th style="min-width:90px;">Kode</th>
            <th style="min-width:90px;">Status</th>
            <th style="text-align:right; min-width:200px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pejabatList as $p)
            <tr>
              <td>
                <p class="pejabat-title">{{ $p->nama }}</p>
                <p class="pejabat-subtitle">{{ $p->jabatan }}</p>
              </td>
              <td style="font-size:12.5px; color:#475569; font-variant-numeric:tabular-nums;">{{ $p->nip ?: '-' }}</td>
              <td style="font-size:12.5px; color:#475569;">{{ $p->pangkat ?: '-' }}</td>
              <td>
                @if($p->kode)
                  <code class="pejabat-code">{{ $p->kode }}</code>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td>
                <span class="badge {{ $p->aktif ? 'badge-disetujui' : 'badge-diajukan' }}" style="font-size:11px; font-weight:700; padding:4px 9px;">
                  {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td style="text-align:right;">
                <div class="table-actions">
                  <button type="button" class="btn-table-action btn-table-action-edit" onclick="openModal('modalEditPejabat{{ $p->id }}')" title="Edit Data Pejabat">
                    <x-icon name="file" :size="12" /> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.pejabat.toggle', $p->id) }}">
                    @csrf
                    <button type="submit" class="btn-table-action {{ $p->aktif ? 'btn-table-action-toggle-off' : 'btn-table-action-toggle' }}" title="{{ $p->aktif ? 'Nonaktifkan Pejabat' : 'Aktifkan Pejabat' }}">
                      {{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                  </form>
                  <form method="POST" action="{{ route('admin.pejabat.destroy', $p->id) }}" onsubmit="return confirm('Hapus pejabat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-table-action btn-table-action-delete" title="Hapus Pejabat">
                      <x-icon name="trash" :size="12" /> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align:center; color:#94a3b8; padding:32px;">Belum ada pejabat penandatangan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>

{{-- ===== MODAL TAMBAH PEJABAT ===== --}}
<div class="modal-overlay" id="modalTambahPejabat">
  <div class="modal-box" style="max-width:580px;">
    <h2 style="font-size:17px; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
      <x-icon name="plus" :size="16" /> Tambah Pejabat Penandatangan
    </h2>
    <form method="POST" action="{{ route('admin.pejabat.store') }}">
      @csrf
      <div class="grid-2">
        <div class="field" style="grid-column:1/-1;">
          <label>Nama & Gelar <span class="text-danger">*</span></label>
          <input type="text" name="nama" placeholder="mis. Dr. H. Ahmad Fauzi, M.Ag" required>
        </div>
        <div class="field" style="grid-column:1/-1;">
          <label>Jabatan <span class="text-danger">*</span></label>
          <input type="text" name="jabatan" placeholder="mis. Dekan Fakultas Ilmu Tarbiyah dan Keguruan" required>
        </div>
        <div class="field">
          <label>NIP</label>
          <input type="text" name="nip" placeholder="mis. 19720107 200312 1 001">
        </div>
        <div class="field">
          <label>Pangkat / Golongan</label>
          <input type="text" name="pangkat" placeholder="mis. Lektor Kepala (IV/b)">
        </div>
        <div class="field">
          <label>Kode Penandatangan</label>
          <input type="text" name="kode" placeholder="mis. DEKAN, WADEK1, WADEK2" style="text-transform:uppercase;">
          <span class="hint">Kode unik yang dipilih di menu Jenis Surat. Contoh: DEKAN, WADEK1.</span>
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" placeholder="mis. fitk@syekhnurjati.ac.id">
        </div>
        <div class="field" style="grid-column:1/-1;">
          <label>Alamat Lembaga</label>
          <input type="text" name="alamat" placeholder="mis. Jl. Perjuangan By Pass Sunyaragi Kota Cirebon">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalTambahPejabat')">Batal</button>
        <button type="submit" class="btn btn-primary"><x-icon name="check" :size="14" /> Simpan Pejabat</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL EDIT PEJABAT ===== --}}
@foreach ($pejabatList as $p)
  <div class="modal-overlay" id="modalEditPejabat{{ $p->id }}">
    <div class="modal-box" style="max-width:580px; max-height:88vh; overflow-y:auto;">
      <h2 style="font-size:17px; margin-bottom:16px;">Edit — {{ $p->nama }}</h2>
      <form method="POST" action="{{ route('admin.pejabat.update', $p->id) }}">
        @csrf
        @method('PUT')
        <div class="grid-2">
          <div class="field" style="grid-column:1/-1;">
            <label>Nama & Gelar <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ $p->nama }}" required>
          </div>
          <div class="field" style="grid-column:1/-1;">
            <label>Jabatan <span class="text-danger">*</span></label>
            <input type="text" name="jabatan" value="{{ $p->jabatan }}" required>
          </div>
          <div class="field">
            <label>NIP</label>
            <input type="text" name="nip" value="{{ $p->nip }}">
          </div>
          <div class="field">
            <label>Pangkat / Golongan</label>
            <input type="text" name="pangkat" value="{{ $p->pangkat }}">
          </div>
          <div class="field">
            <label>Kode Penandatangan</label>
            <input type="text" name="kode" value="{{ $p->kode }}" style="text-transform:uppercase;">
            <span class="hint">Kode unik. Contoh: DEKAN, WADEK1.</span>
          </div>
          <div class="field">
            <label>Email</label>
            <input type="email" name="email" value="{{ $p->email }}">
          </div>
          <div class="field" style="grid-column:1/-1;">
            <label>Alamat Lembaga</label>
            <input type="text" name="alamat" value="{{ $p->alamat }}">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeModal('modalEditPejabat{{ $p->id }}')">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endforeach

@endsection
