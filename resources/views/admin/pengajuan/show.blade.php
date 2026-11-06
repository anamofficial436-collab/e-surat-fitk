@extends('layouts.app', ['pageTitle' => 'Detail Pengajuan'])

@section('content')
@php
  $jumlahTidakValid = $pengajuan->berkas->where('status', 'TIDAK_VALID')->count();
  $adaBerkasTidakValid = $jumlahTidakValid > 0;
@endphp
<div style="max-width:760px; margin:0 auto;">
  <div class="flex items-center justify-between mb-4" style="flex-wrap:wrap; gap:12px;">
    <div>
      <h1 style="font-size:19px; margin:0;">{{ $pengajuan->nomor_pengajuan }}</h1>
      <p class="text-muted" style="margin-top:4px; margin-bottom:0;">{{ $pengajuan->jenisSurat->nama ?? '-' }} · Diajukan {{ $pengajuan->created_at->translatedFormat('j F Y') }}</p>
    </div>
    <div class="flex items-center gap-2" style="flex-wrap:wrap;">
      <span class="badge {{ $pengajuan->status_badge_class }}">{{ $pengajuan->status_label }}</span>
      @if (in_array($pengajuan->status, ['DIAJUKAN', 'SEDANG_DIVERIFIKASI']))
        @if ($adaBerkasTidakValid)
          <button type="button" class="btn btn-outline" onclick="openModal('modalRevisi')">
            <x-icon name="alert" :size="15" /> Perlu Revisi
          </button>
        @elseif ($pengajuan->berkas->isEmpty())
          <button type="button" class="btn btn-outline" disabled title="Tidak ada berkas yang perlu direvisi pada jenis surat ini.">
            <x-icon name="alert" :size="15" /> Perlu Revisi
          </button>
        @elseif ($semuaBerkasValid)
          <button type="button" class="btn btn-outline" disabled title="Tidak bisa minta revisi karena semua berkas sudah Valid.">
            <x-icon name="alert" :size="15" /> Perlu Revisi
          </button>
        @else
          <button type="button" class="btn btn-outline" disabled title="Tandai minimal 1 berkas menjadi Tidak Valid terlebih dahulu sebelum meminta revisi.">
            <x-icon name="alert" :size="15" /> Perlu Revisi
          </button>
        @endif

        @if ($semuaBerkasValid)
          <button type="button" class="btn btn-primary" onclick="openModal('modalSetujui')">
            <x-icon name="check" :size="15" /> Setujui Pengajuan
          </button>
        @else
          <button type="button" class="btn btn-primary" disabled title="Tandai SEMUA berkas menjadi Valid terlebih dahulu untuk mengaktifkan tombol Setujui.">
            <x-icon name="check" :size="15" /> Setujui Pengajuan
          </button>
        @endif
      @endif
    </div>
  </div>

  @if ($semuaBerkasValid && in_array($pengajuan->status, ['DIAJUKAN', 'SEDANG_DIVERIFIKASI']))
    <div class="banner banner-success" style="margin-bottom:16px;">
      <x-icon name="check-circle" :size="16" />
      @if ($pengajuan->berkas->isNotEmpty())
        Semua berkas sudah ditandai Valid — pengajuan siap disetujui.
      @else
        Pengajuan ini tidak memerlukan berkas persyaratan — siap disetujui.
      @endif
    </div>
  @endif

  @if ($berkasBermasalah > 0 && in_array($pengajuan->status, ['DIAJUKAN', 'SEDANG_DIVERIFIKASI']))
    <div class="banner banner-warning" style="margin-bottom:16px;">
      <x-icon name="alert" :size="16" />
      Tandai SEMUA berkas menjadi Valid terlebih dahulu untuk mengaktifkan tombol Setujui.
    </div>
  @endif

  @if ($pengajuan->status === 'PERLU_REVISI' && $revisiTerbaru)
    <div class="card" style="border-color:#fdba74; background:#fff7ed; margin-bottom:16px;">
      <p style="margin:0; font-weight:600; display:flex; align-items:center; gap:8px; color:#c2410c;">
        <x-icon name="alert" :size="17" /> Catatan Revisi Terkirim
      </p>
      <p style="margin-top:6px; margin-bottom:0;">{{ $revisiTerbaru->catatan }}</p>
      <p class="text-muted" style="font-size:12px; margin-top:6px; margin-bottom:0;">
        oleh {{ $revisiTerbaru->admin->nama ?? 'Admin' }} · {{ $revisiTerbaru->created_at->translatedFormat('j F Y') }}
      </p>
    </div>
  @endif

  @if (!in_array($pengajuan->status, ['DISETUJUI', 'PENOMORAN', 'SELESAI']))
    <div class="card" style="background:#f8fafc; border:1.5px dashed #cbd5e1; margin-bottom:16px;">
      <div class="card-header" style="margin-bottom:8px;">
        <span class="card-title" style="color:#64748b;">
          <x-icon name="lock" :size="17" /> Penerbitan Surat (Terkunci)
        </span>
        <span class="badge" style="background:#f1f5f9; color:#64748b; border:1px solid #e2e8f0;">Menunggu Persetujuan</span>
      </div>
      <p style="margin:0 0 14px 0; font-size:13px; color:#64748b;">
        Form Penerbitan Surat akan terbuka setelah pengajuan disetujui.
      </p>
      <div class="grid-2" style="opacity:0.6; pointer-events:none;">
        <div class="field">
          <label style="color:#64748b;">Nomor Surat</label>
          <input type="text" placeholder="mis. B-001/Un.01/FST/PP.00.9/10/2026" disabled>
          <span class="hint">Akan terisi otomatis setelah pengajuan disetujui.</span>
        </div>
        <div class="field">
          <label style="color:#64748b;">Tanggal Surat</label>
          <input type="date" value="{{ date('Y-m-d') }}" disabled>
          <span class="hint">Dapat disesuaikan saat penerbitan surat.</span>
        </div>
      </div>
    </div>
  @endif

  @if ($pengajuan->status === 'DISETUJUI' || $pengajuan->status === 'PENOMORAN')
    <div class="card" style="background:var(--primary-50); margin-bottom:16px;">
      <div class="card-header"><span class="card-title"><x-icon name="file" :size="17" /> Penerbitan Surat</span></div>
      <p class="text-muted" style="margin-top:0;">Pengajuan sudah disetujui. Masukkan nomor surat resmi untuk menerbitkan PDF beserta QR Code verifikasi.</p>
      <form method="POST" action="{{ route('admin.surat.terbitkan', $pengajuan->id) }}">
        @csrf
        <div class="grid-2">
          <div class="field">
            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat" value="{{ old('nomor_surat', \App\Services\SuratService::generateNomorSuratOtomatis($pengajuan->jenisSurat->format_nomor ?? null, null, $pengajuan->jenis_surat_id)) }}" required>
            <span class="hint">Nomor otomatis terfilter untuk <strong>{{ $pengajuan->jenisSurat->nama }}</strong>. Admin bebas mengubah nomor di atas jika diperlukan.</span>
          </div>
          <div class="field">
            <label>Tanggal Surat</label>
            <!-- KOREKSI 2: Tanggal surat dapat dipilih oleh admin via input date, default ke hari ini -->
            <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
            <span class="hint">Tanggal surat resmi yang akan tercetak pada surat (default hari ini, bisa disesuaikan).</span>
          </div>
        </div>
        <button type="submit" class="btn btn-primary"><x-icon name="send" :size="15" /> Generate Surat</button>
      </form>
    </div>
  @endif

  @if ($pengajuan->surat)
    <div class="card" style="background:var(--primary-50); margin-bottom:16px;">
      <div class="flex items-center justify-between" style="flex-wrap:wrap; gap:12px;">
        <div>
          <p style="margin:0; font-weight:600; display:flex; align-items:center; gap:8px;">
            <x-icon name="check-circle" :size="17" /> Surat telah diterbitkan
          </p>
          <p class="text-muted" style="margin-top:4px; margin-bottom:0;">Nomor: {{ $pengajuan->surat->nomor_surat }} · {{ $pengajuan->surat->tanggal_surat ? $pengajuan->surat->tanggal_surat->translatedFormat('j F Y') : '-' }}</p>
        </div>
        <a href="{{ route('admin.surat.cetak', $pengajuan->id) }}" target="_blank" class="btn btn-outline"><x-icon name="download" :size="15" /> Lihat PDF</a>
      </div>
    </div>
  @endif

  <div class="detail-grid">
    <div>
      <div class="card" style="margin-bottom:16px;">
        <div class="card-header"><span class="card-title"><x-icon name="user" :size="17" /> Data Mahasiswa</span></div>
        <dl class="data-list">
          <dt>Nama</dt><dd>{{ $pengajuan->mahasiswa->nama ?? '-' }}</dd>
          <dt>NIM</dt><dd>{{ $pengajuan->mahasiswa->nim ?? '-' }}</dd>
          @if ($pengajuan->mahasiswa->tempat_lahir || $pengajuan->mahasiswa->tanggal_lahir)
            <dt>Tempat, Tgl Lahir</dt>
            <dd>{{ ($pengajuan->mahasiswa->tempat_lahir ?: '-') . ', ' . ($pengajuan->mahasiswa->tanggal_lahir ? $pengajuan->mahasiswa->tanggal_lahir->translatedFormat('j F Y') : '-') }}</dd>
          @endif
          <dt>Program Studi</dt><dd>{{ \App\Services\SuratService::prodiResmi($pengajuan->mahasiswa->program_studi ?? '') }}</dd>
          <dt>Fakultas</dt><dd>{{ $pengajuan->mahasiswa->fakultas ?? '-' }}</dd>
          @if ($pengajuan->mahasiswa->no_whatsapp)
            <dt>No. HP</dt><dd>{{ $pengajuan->mahasiswa->no_whatsapp }}</dd>
          @endif
          @if ($pengajuan->mahasiswa->alamat)
            <dt>Alamat</dt><dd>{{ $pengajuan->mahasiswa->alamat }}</dd>
          @endif
        </dl>
      </div>

      <div class="card" style="margin-bottom:16px;">
        <div class="card-header"><span class="card-title"><x-icon name="file" :size="17" /> Data Pengajuan</span></div>
        <dl class="data-list">
          @if ($pengajuan->tujuan_surat)
            <dt>Ditujukan Kepada</dt><dd>{{ $pengajuan->tujuan_surat }}</dd>
          @endif
          @if ($pengajuan->keperluan)
            <dt>Keperluan</dt><dd>{{ $pengajuan->keperluan }}</dd>
          @endif
          @if ($pengajuan->keterangan)
            <dt>Keterangan</dt><dd>{{ $pengajuan->keterangan }}</dd>
          @endif
          @foreach ($pengajuan->field_tambahan_terisi as $label => $val)
            <dt>{{ $label }}</dt><dd>{{ $val }}</dd>
          @endforeach
        </dl>
      </div>

      @if ($pengajuan->anggota && $pengajuan->anggota->isNotEmpty())
        <div class="card" style="margin-bottom:16px;">
          <div class="card-header"><span class="card-title"><x-icon name="users" :size="17" /> Mahasiswa yang Tercantum ({{ $pengajuan->anggota->count() + 1 }})</span></div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th style="width:40px;">No</th>
                  <th>Nama</th>
                  <th>NIM</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="text-muted">1</td>
                  <td>{{ $pengajuan->mahasiswa->nama ?? '-' }} <span class="text-muted">(pemohon)</span></td>
                  <td class="text-muted">{{ $pengajuan->mahasiswa->nim ?? '-' }}</td>
                </tr>
                @foreach ($pengajuan->anggota as $i => $a)
                  <tr>
                    <td class="text-muted">{{ $i + 2 }}</td>
                    <td>{{ $a->nama }}</td>
                    <td class="text-muted">{{ $a->nim }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      @endif

      <div class="card">
        <div class="card-header"><span class="card-title"><x-icon name="image" :size="17" /> Berkas Persyaratan</span></div>
        @if ($pengajuan->berkas->isEmpty())
          <p class="text-muted" style="font-size:13px; margin:0;">Belum ada berkas diunggah.</p>
        @else
          @foreach ($pengajuan->berkas as $b)
            <div class="upload-file-item" style="flex-wrap:wrap; display:flex; align-items:center; gap:12px; padding:12px; border:1px solid #e2e8f0; border-radius:10px; margin-bottom:10px;">
              <div class="file-icon"><x-icon name="file" :size="16" /></div>
              <div style="flex:1; min-width:120px;">
                @if ($b->label)
                  <p style="margin:0; font-size:11.5px; font-weight:600; color:var(--primary-700);">{{ $b->label }}</p>
                @endif
                <p style="margin:0; font-size:13px; font-weight:500;">{{ $b->nama_file }}</p>
                <p class="text-muted" style="margin:0; font-size:12px;">
                  {{ $b->ukuran_formatted }}
                  @if ($b->status === 'VALID')
                    · <span style="color:#065F46; font-weight:600;">Valid</span>
                  @elseif ($b->status === 'TIDAK_VALID')
                    · <span style="color:#dc2626; font-weight:600;">Tidak Valid</span>
                  @else
                    · <span style="color:#d97706; font-weight:600;">Menunggu</span>
                  @endif
                </p>
              </div>
              <div class="flex gap-2" style="flex-wrap:wrap;">
                <a href="{{ route('berkas.show', $b->id) }}" target="_blank" class="btn btn-outline btn-sm">
                  <x-icon name="eye" :size="14" /> Lihat Berkas
                </a>
                @if ($isBerkasLocked)
                  <!-- KOREKSI 1: Status berkas dikunci setelah pengajuan disetujui -->
                  <button type="button" class="btn btn-sm btn-outline" disabled title="Pengajuan sudah disetujui, status berkas dikunci" style="opacity:0.65; cursor:not-allowed; background:#f1f5f9; color:#64748b; border-color:#cbd5e1;">
                    <x-icon name="lock" :size="13" /> Valid
                  </button>
                  <button type="button" class="btn btn-sm btn-outline" disabled title="Pengajuan sudah disetujui, status berkas dikunci" style="opacity:0.65; cursor:not-allowed; background:#f1f5f9; color:#64748b; border-color:#cbd5e1;">
                    <x-icon name="lock" :size="13" /> Tidak Valid
                  </button>
                @else
                  <form method="POST" action="{{ route('admin.pengajuan.tandai-berkas', $pengajuan->id) }}" style="display:flex; gap:4px;">
                    @csrf
                    <input type="hidden" name="berkas_id" value="{{ $b->id }}">
                    <button type="submit" name="status" value="VALID" class="btn btn-sm {{ $b->status === 'VALID' ? 'btn-primary' : 'btn-outline' }}">
                      <x-icon name="check" :size="13" /> Valid
                    </button>
                    <button type="submit" name="status" value="TIDAK_VALID" class="btn btn-sm {{ $b->status === 'TIDAK_VALID' ? 'btn-danger' : 'btn-outline' }}">
                      <x-icon name="x" :size="13" /> Tidak Valid
                    </button>
                  </form>
                @endif
              </div>
            </div>
          @endforeach
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-header"><span class="card-title"><x-icon name="history" :size="17" /> Timeline</span></div>
      <x-timeline :status="$pengajuan->status" />
    </div>
  </div>
</div>

<!-- Modal Setujui -->
<div class="modal-overlay" id="modalSetujui">
  <div class="modal-box">
    <h2 style="font-size:17px; margin-bottom:12px;">Setujui Pengajuan?</h2>
    <p class="text-muted">Pengajuan ini akan ditandai <strong>Disetujui</strong> dan siap untuk penerbitan surat resmi.</p>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModal('modalSetujui')">Batal</button>
      <form method="POST" action="{{ route('admin.pengajuan.setujui', $pengajuan->id) }}">
        @csrf
        <button type="submit" class="btn btn-primary">Ya, Setujui</button>
      </form>
    </div>
  </div>
</div>

<!-- Modal Revisi -->
<div class="modal-overlay" id="modalRevisi">
  <div class="modal-box">
    <h2 style="font-size:17px; margin-bottom:12px;">Catatan Revisi</h2>
    <form method="POST" action="{{ route('admin.pengajuan.revisi', $pengajuan->id) }}">
      @csrf
      <div class="field">
        <label>Tulis alasan/perbaikan yang diperlukan</label>
        <textarea name="catatan" rows="4" required placeholder="mis. Berkas transkrip nilai belum dilegalisir, mohon unggah ulang."></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modalRevisi')">Batal</button>
        <button type="submit" class="btn btn-primary">Kirim Revisi</button>
      </div>
    </form>
  </div>
</div>
@endsection
