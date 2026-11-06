@extends('layouts.app', ['pageTitle' => 'Perbaiki Pengajuan'])

@section('content')
<div style="max-width:640px; margin:0 auto;">
  <h1 style="font-size:22px;">Perbaiki Pengajuan</h1>
  <p class="text-muted" style="margin-top:4px; margin-bottom:20px;">{{ $pengajuan->nomor_pengajuan }}</p>

  <div class="card" style="border-color:#fdba74; background:#fff7ed; margin-bottom:16px;">
    <p style="margin:0; font-weight:600; display:flex; align-items:center; gap:8px; color:#c2410c;">
      <x-icon name="alert" :size="18" /> Catatan dari Admin
    </p>
    <p style="margin-top:8px;">{{ $revisiAktif->catatan ?? '' }}</p>
  </div>

  <div class="banner banner-error" id="formError" style="display:none;"></div>

  <form method="POST" action="{{ route('mahasiswa.pengajuan.resubmit', $pengajuan->id) }}" enctype="multipart/form-data" id="revisiForm" novalidate>
    @csrf

    <div class="card" style="margin-bottom:16px;">
      @if ($persyaratan->isNotEmpty())
        <p style="margin-top:0; font-weight:600;">Ganti berkas yang perlu diperbaiki</p>
        <p class="text-muted" style="margin-top:0; font-size:13px;">
          Cukup unggah ulang berkas yang bermasalah. Berkas lain yang sudah Valid tidak perlu diunggah lagi.
        </p>

        @foreach ($persyaratan as $p)
          @php
            $ada = $berkasPerLabel[$p->nama] ?? [];
            $status = $ada ? $ada[0]->status : null;
          @endphp

          <div class="slot-card {{ $status === 'TIDAK_VALID' ? 'slot-error' : ($status === 'VALID' ? 'slot-ok' : '') }}" data-nama="{{ $p->nama }}">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; margin-bottom:8px;">
              <span style="font-weight:600; font-size:13.5px;">{{ $p->nama }}</span>
              @if ($status === 'TIDAK_VALID')
                <span class="badge badge-revisi">Tidak Valid — perlu diganti</span>
              @elseif ($status === 'VALID')
                <span class="badge badge-selesai">Valid</span>
              @elseif ($status === 'MENUNGGU')
                <span class="badge badge-diajukan">Menunggu dicek</span>
              @else
                <span class="badge badge-diajukan">Belum diunggah</span>
              @endif
            </div>

            @if ($ada)
              <p class="text-muted" style="margin:0 0 8px; font-size:12px;">Saat ini: {{ $ada[0]->nama_file }}</p>
            @endif

            <input type="file" name="berkas[{{ $p->id }}]" accept=".pdf,.jpg,.jpeg,.png" class="berkas-input">
          </div>
        @endforeach
      @else
        <p style="margin-top:0; font-weight:600;">Unggah Berkas Perbaikan</p>
        <input type="file" name="berkas[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="berkas-input">
        <p class="text-muted" style="font-size:12px; margin:6px 0 0;">PDF, JPG, atau PNG · maks. 5MB per berkas</p>
      @endif
    </div>

    <button type="submit" class="btn btn-primary">
      <x-icon name="send" :size="15" /> Kirim Ulang Pengajuan
    </button>
  </form>
</div>

@push('scripts')
<script>
document.getElementById('revisiForm').addEventListener('submit', function (e) {
  const box = document.getElementById('formError');
  const tampil = (msg) => {
    e.preventDefault();
    box.textContent = msg;
    box.style.display = 'flex';
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  };
  const ext = ['pdf', 'jpg', 'jpeg', 'png'];
  let adaFile = false;
  for (const input of document.querySelectorAll('.berkas-input')) {
    for (const f of input.files) {
      adaFile = true;
      if (ext.indexOf(f.name.split('.').pop().toLowerCase()) === -1) {
        return tampil(f.name + ': format harus PDF, JPG, atau PNG.');
      }
      if (f.size > 5 * 1024 * 1024) {
        return tampil(f.name + ': ukuran melebihi 5MB.');
      }
    }
  }
  if (!adaFile) {
    return tampil('Lengkapi dulu — unggah minimal 1 berkas perbaikan sebelum mengirim ulang.');
  }
});
</script>
@endpush
@endsection
