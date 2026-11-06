@extends('layouts.app', ['pageTitle' => 'Pedoman & Bantuan Persuratan'])

@section('content')
<div style="max-width:960px; margin:0 auto;">
  
  {{-- Header & Back Button --}}
  <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
      <h1 style="font-size:22px; margin:0 0 4px; display:flex; align-items:center; gap:8px;">
        <x-icon name="book" :size="20" /> Pedoman &amp; Bantuan Persuratan Mahasiswa
      </h1>
      <p class="text-muted" style="margin:0; font-size:13px;">Panduan resmi alur pengajuan persuratan digital Fakultas Ilmu Tarbiyah dan Keguruan.</p>
    </div>
    <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline" style="display:inline-flex; align-items:center; gap:8px;">
      <x-icon name="arrow-left" :size="15" />
      <span>Kembali ke Dashboard</span>
    </a>
  </div>

  {{-- 1. Alur 3 Langkah --}}
  <div class="card" style="margin-bottom:20px; border-top:4px solid #065F46;">
    <div class="card-header" style="margin-bottom:14px;">
      <span class="card-title" style="font-size:16px; display:flex; align-items:center; gap:8px;">
        <x-icon name="check-circle" :size="18" /> Alur 3 Langkah Pengajuan Surat
      </span>
    </div>
    
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:16px;">
      
      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px;">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
          <span style="width:28px; height:28px; border-radius:50%; background:#0F172A; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px;">1</span>
          <span style="font-weight:700; font-size:14px; color:#0f172a;">Pengajuan Mandiri</span>
        </div>
        <p class="text-muted" style="font-size:12.5px; margin:0; line-height:1.5;">
          Pilih jenis surat, isi keperluan &amp; data yang dibutuhkan, dan unggah berkas persyaratan sesuai ketentuan.
        </p>
      </div>

      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px;">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
          <span style="width:28px; height:28px; border-radius:50%; background:#065F46; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px;">2</span>
          <span style="font-weight:700; font-size:14px; color:#0f172a;">Verifikasi Staf TU</span>
        </div>
        <p class="text-muted" style="font-size:12.5px; margin:0; line-height:1.5;">
          Staf Tata Usaha FITK memeriksa keabsahan berkas. Jika ada kekurangan, berkas dikembalikan melalui status <em>Perlu Revisi</em>.
        </p>
      </div>

      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:16px;">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
          <span style="width:28px; height:28px; border-radius:50%; background:#10B981; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px;">3</span>
          <span style="font-weight:700; font-size:14px; color:#0f172a;">Penerbitan &amp; Unduh</span>
        </div>
        <p class="text-muted" style="font-size:12.5px; margin:0; line-height:1.5;">
          Surat disetujui pimpinan, diterbitkan nomor resmi ber-QR Code validasi, dan dapat langsung diunduh dalam format PDF.
        </p>
      </div>

    </div>
  </div>

  {{-- 2. Panduan DocuSign UIN SSC --}}
  <div class="card" style="margin-bottom:20px; background:#f0fdf4; border:1px solid #bbf7d0;">
    <div class="card-header" style="margin-bottom:12px;">
      <span class="card-title" style="color:#166534; font-size:16px; display:flex; align-items:center; gap:8px;">
        <x-icon name="file-text" :size="18" /> Integrasi DocuSign UIN SSC (Khusus Cuti, Aktif Kembali, Mutasi)
      </span>
      <span class="badge" style="background:#dcfce7; color:#15803d; border:1px solid #86efac; font-weight:700; font-size:11px;">TTD Digital Resmi</span>
    </div>
    
    <p style="font-size:13px; color:#166534; margin:0 0 12px; line-height:1.5;">
      Untuk pengajuan <strong>SK Cuti Kuliah</strong>, <strong>SK Aktif Kembali Setelah Cuti</strong>, dan <strong>Surat Pengantar Mutasi</strong>, Anda wajib menyertakan <em>Lembar Persetujuan</em> yang telah ditandatangani secara elektronik melalui DocuSign UIN SSC.
    </p>

    <div style="background:#ffffff; border:1px solid #bbf7d0; border-radius:8px; padding:14px; margin-bottom:14px; font-size:13px; color:#374151;">
      <strong>Langkah-langkah TTD DocuSign:</strong>
      <ol style="margin:8px 0 0 20px; padding:0; line-height:1.6;">
        <li>Buka menu <a href="{{ route('mahasiswa.pengajuan.create') }}" style="color:#065f46; font-weight:600; text-decoration:underline;">Buat Pengajuan</a> dan pilih jenis surat yang dikehendaki.</li>
        <li>Klik tombol <strong>Download Lembar Persetujuan</strong> untuk mengunduh template yang sudah terisi otomatis data Anda.</li>
        <li>Buka portal <a href="https://ssc.uinssc.ac.id" target="_blank" rel="noopener noreferrer" style="color:#065f46; font-weight:600; text-decoration:underline;">DocuSign UIN SSC</a>, buat permohonan tanda tangan kepada Dosen Penasihat Akademik (PA) dan Ketua Jurusan.</li>
        <li>Setelah dokumen selesai di-acc dan ditandatangani lengkap via DocuSign, unduh file PDF hasilnya.</li>
        <li>Unggah file PDF lembar persetujuan yang telah di-acc beserta berkas persyaratan pada form pengajuan E-Surat FITK. <em>Jika belum di-acc atau berkas tidak lengkap, sistem akan otomatis menolak pengajuan.</em></li>
      </ol>
    </div>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn btn-primary btn-sm" style="background:#065F46; border-color:#065F46;">
        <x-icon name="plus" :size="14" /> Ajukan Surat Sekarang
      </a>
      <a href="https://ssc.uinssc.ac.id" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" style="background:#fff; color:#065f46; border-color:#86efac;">
        <x-icon name="external-link" :size="14" /> Buka DocuSign UIN SSC
      </a>
    </div>
  </div>

  {{-- 3. FAQ & Bantuan Tata Usaha --}}
  <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:20px;">
    
    <div class="card">
      <div class="card-header" style="margin-bottom:12px;">
        <span class="card-title" style="font-size:15px; display:flex; align-items:center; gap:8px;">
          <x-icon name="help-circle" :size="17" /> Pertanyaan Sering Diajukan (FAQ)
        </span>
      </div>
      <div style="display:flex; flex-direction:column; gap:12px; font-size:13px;">
        <div style="padding-bottom:10px; border-bottom:1px solid #f1f5f9;">
          <strong style="color:#0f172a; display:block; margin-bottom:4px;">Berapa lama surat diproses?</strong>
          <span class="text-muted">Proses verifikasi oleh Staf TU memerlukan waktu sesuai dengan jam kerja setelah seluruh berkas dinyatakan valid.</span>
        </div>
        <div style="padding-bottom:10px; border-bottom:1px solid #f1f5f9;">
          <strong style="color:#0f172a; display:block; margin-bottom:4px;">Bagaimana jika surat perlu revisi?</strong>
          <span class="text-muted">Anda akan menerima notifikasi catatan perbaikan. Buka menu <em>Pengajuan Saya</em> dan klik tombol perbaiki untuk mengunggah ulang berkas yang salah.</span>
        </div>
        <div>
          <strong style="color:#0f172a; display:block; margin-bottom:4px;">Apakah dokumen ber-QR Code sah secara hukum?</strong>
          <span class="text-muted">Ya, QR Code pada surat resmi terhubung langsung ke server sistem E-Surat FITK. Apabila dokumen diubah atau dipalsukan secara ilegal, sistem otomatis mendeteksi dan menyatakan status surat "Tidak Resmi / Tidak Valid".</span>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header" style="margin-bottom:12px;">
        <span class="card-title" style="font-size:15px; display:flex; align-items:center; gap:8px;">
          <x-icon name="info" :size="17" /> Kontak Layanan TU FITK
        </span>
      </div>
      <p class="text-muted" style="font-size:13px; margin:0 0 14px; line-height:1.5;">
        Jika mengalami kendala teknis atau permohonan darurat, Anda dapat menghubungi Bagian Tata Usaha Fakultas:
      </p>
      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px 14px; font-size:12.5px; display:flex; flex-direction:column; gap:6px;">
        <div><strong>Lokasi:</strong> Gedung FITK Lantai 1, Ruang Pelayanan Terpadu</div>
        <div><strong>Jam Layanan:</strong> Senin – Jumat, 08.00 – 16.00 WIB</div>
        <div><strong>Email Resmi:</strong> fitk@syekhnurjati.ac.id</div>
        <div><strong>WhatsApp Helpdesk:</strong> 0812-3456-7890</div>
      </div>
    </div>

  </div>

</div>
@endsection

