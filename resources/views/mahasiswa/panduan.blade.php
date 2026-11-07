@extends('layouts.app', ['pageTitle' => 'Pedoman & Bantuan Persuratan'])

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
  
  {{-- Header & Back Button --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-2">
    <div>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="book" :size="18" />
        </div>
        Pedoman &amp; Bantuan Persuratan
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Panduan resmi alur pengajuan persuratan digital Fakultas Ilmu Tarbiyah dan Keguruan.</p>
    </div>
    <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 transition active:scale-[0.97] shadow-sm">
      <x-icon name="arrow-left" :size="13" />
      <span>Kembali ke Dashboard</span>
    </a>
  </div>

  {{-- 1. Alur 3 Langkah --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-600"></div>

    <div class="flex items-center gap-2 pb-4 border-b border-slate-100 dark:border-slate-800 mb-5">
      <x-icon name="check-circle" :size="16" class="text-emerald-600 dark:text-emerald-400" />
      <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Alur 3 Langkah Pengajuan Surat</h2>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      
      <div class="bg-slate-50 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-800 rounded-xl p-4 transition hover:border-emerald-300 dark:hover:border-emerald-700">
        <div class="flex items-center gap-3 mb-2">
          <span class="w-7 h-7 rounded-lg bg-slate-900 dark:bg-slate-800 text-white flex items-center justify-center font-bold text-xs">1</span>
          <span class="font-bold text-sm text-slate-900 dark:text-slate-100">Pengajuan Mandiri</span>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
          Pilih jenis surat, isi keperluan &amp; data yang dibutuhkan, dan unggah berkas persyaratan sesuai ketentuan dekanat.
        </p>
      </div>

      <div class="bg-slate-50 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-800 rounded-xl p-4 transition hover:border-emerald-300 dark:hover:border-emerald-700">
        <div class="flex items-center gap-3 mb-2">
          <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white flex items-center justify-center font-bold text-xs">2</span>
          <span class="font-bold text-sm text-slate-900 dark:text-slate-100">Verifikasi Staf TU</span>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
          Staf Tata Usaha FITK memeriksa keabsahan berkas. Jika ada kekurangan, berkas dikembalikan melalui status <span class="font-semibold text-amber-600 dark:text-amber-400">Perlu Revisi</span>.
        </p>
      </div>

      <div class="bg-slate-50 dark:bg-slate-800/40 border border-slate-200/80 dark:border-slate-800 rounded-xl p-4 transition hover:border-emerald-300 dark:hover:border-emerald-700">
        <div class="flex items-center gap-3 mb-2">
          <span class="w-7 h-7 rounded-lg bg-emerald-500 text-white flex items-center justify-center font-bold text-xs">3</span>
          <span class="font-bold text-sm text-slate-900 dark:text-slate-100">Penerbitan &amp; Unduh</span>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
          Surat disetujui pimpinan, diterbitkan nomor resmi ber-QR Code validasi, dan dapat langsung diunduh dalam format PDF.
        </p>
      </div>

    </div>
  </div>

  {{-- 2. Panduan DocuSign UIN SSC --}}
  <div class="bg-gradient-to-br from-emerald-50 to-teal-50/60 dark:from-emerald-950/40 dark:to-slate-900 rounded-2xl border border-emerald-200 dark:border-emerald-900/60 p-6 shadow-sm">
    <div class="flex items-center justify-between gap-3 flex-wrap pb-3 border-b border-emerald-200/60 dark:border-emerald-900/40 mb-4">
      <div class="flex items-center gap-2">
        <x-icon name="file-text" :size="18" class="text-emerald-700 dark:text-emerald-400" />
        <h2 class="text-sm font-bold text-emerald-900 dark:text-emerald-200">Integrasi DocuSign UIN SSC (Khusus Cuti, Aktif Kembali, Mutasi)</h2>
      </div>
      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 dark:bg-emerald-900/80 dark:text-emerald-300 dark:border-emerald-700">
        TTD Digital Resmi
      </span>
    </div>
    
    <p class="text-xs text-emerald-800 dark:text-emerald-300 leading-relaxed mb-4">
      Untuk pengajuan <strong>SK Cuti Kuliah</strong>, <strong>SK Aktif Kembali Setelah Cuti</strong>, dan <strong>Surat Pengantar Mutasi</strong>, Anda wajib menyertakan <em>Draf Prasyarat SK</em> yang telah ditandatangani secara elektronik melalui DocuSign UIN SSC.
    </p>

    <div class="bg-white dark:bg-slate-900/80 border border-emerald-200/80 dark:border-emerald-900/60 rounded-xl p-4 text-xs text-slate-700 dark:text-slate-300 space-y-2 mb-4">
      <strong class="text-slate-900 dark:text-slate-100 block">Langkah-langkah TTD DocuSign:</strong>
      <ol class="list-decimal pl-4 space-y-1.5 leading-relaxed">
        <li>Buka menu <a href="{{ route('mahasiswa.pengajuan.create') }}" class="text-emerald-600 dark:text-emerald-400 font-semibold underline">Buat Pengajuan</a> dan pilih jenis surat yang dikehendaki.</li>
        <li>Klik tombol <strong>Download Draf Prasyarat SK</strong> untuk mengunduh template yang sudah terisi otomatis data Anda.</li>
        <li>Buka portal <a href="https://ssc.uinssc.ac.id" target="_blank" rel="noopener noreferrer" class="text-emerald-600 dark:text-emerald-400 font-semibold underline">DocuSign UIN SSC</a>, buat permohonan tanda tangan kepada Dosen Penasihat Akademik (PA) dan Ketua Jurusan.</li>
        <li>Setelah dokumen selesai di-acc dan ditandatangani lengkap via DocuSign, unduh file PDF hasilnya.</li>
        <li>Unggah file PDF draf prasyarat SK yang telah di-acc beserta berkas persyaratan pada form pengajuan E-Surat FITK. <em>Jika belum di-acc atau berkas tidak lengkap, sistem akan otomatis menolak pengajuan.</em></li>
      </ol>
    </div>

    <div class="flex items-center gap-2.5 flex-wrap pt-1">
      <a href="{{ route('mahasiswa.pengajuan.create') }}" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition active:scale-[0.97]">
        <x-icon name="plus" :size="13" /> Ajukan Surat Sekarang
      </a>
      <a href="https://ssc.uinssc.ac.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-xl text-emerald-700 dark:text-emerald-300 bg-white dark:bg-slate-900 border border-emerald-300 dark:border-emerald-800 hover:bg-emerald-50 dark:hover:bg-slate-800 transition active:scale-[0.97]">
        <x-icon name="external-link" :size="13" /> Buka DocuSign UIN SSC
      </a>
    </div>
  </div>

  {{-- 3. FAQ & Bantuan Tata Usaha --}}
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
      <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
        <x-icon name="help-circle" :size="16" class="text-emerald-600 dark:text-emerald-400" />
        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Pertanyaan Sering Diajukan (FAQ)</h2>
      </div>
      <div class="space-y-3.5 text-xs">
        <div class="pb-3 border-b border-slate-100 dark:border-slate-800/80">
          <strong class="text-slate-900 dark:text-slate-100 block mb-1">Berapa lama surat diproses?</strong>
          <span class="text-slate-500 dark:text-slate-400 leading-relaxed">Proses verifikasi oleh Staf TU memerlukan waktu sesuai dengan jam kerja setelah seluruh berkas dinyatakan valid.</span>
        </div>
        <div class="pb-3 border-b border-slate-100 dark:border-slate-800/80">
          <strong class="text-slate-900 dark:text-slate-100 block mb-1">Bagaimana jika surat perlu revisi?</strong>
          <span class="text-slate-500 dark:text-slate-400 leading-relaxed">Anda akan menerima notifikasi catatan perbaikan. Buka menu <em>Pengajuan Saya</em> dan klik tombol perbaiki untuk mengunggah ulang berkas yang salah.</span>
        </div>
        <div>
          <strong class="text-slate-900 dark:text-slate-100 block mb-1">Apakah dokumen ber-QR Code sah secara hukum?</strong>
          <span class="text-slate-500 dark:text-slate-400 leading-relaxed">Ya, QR Code pada surat resmi terhubung langsung ke server sistem E-Surat FITK. Apabila dokumen diubah atau dipalsukan, sistem otomatis mendeteksi dan menyatakan status surat "Tidak Resmi / Tidak Valid".</span>
        </div>
      </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
      <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
        <x-icon name="info" :size="16" class="text-emerald-600 dark:text-emerald-400" />
        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Kontak Layanan TU FITK</h2>
      </div>
      <p class="text-xs text-slate-500 dark:text-slate-400 mb-3.5 leading-relaxed">
        Jika mengalami kendala teknis atau permohonan darurat, Anda dapat menghubungi Bagian Tata Usaha Fakultas:
      </p>
      <div class="bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-700/60 rounded-xl p-3.5 space-y-2 text-xs text-slate-700 dark:text-slate-300">
        <div><strong class="text-slate-900 dark:text-slate-100">Lokasi:</strong> Gedung FITK Lantai 1, Ruang Pelayanan Terpadu</div>
        <div><strong class="text-slate-900 dark:text-slate-100">Jam Layanan:</strong> Senin – Jumat, 08.00 – 16.00 WIB</div>
        <div><strong class="text-slate-900 dark:text-slate-100">Email Resmi:</strong> fitk@syekhnurjati.ac.id</div>
        <div><strong class="text-slate-900 dark:text-slate-100">WhatsApp Helpdesk:</strong> 0812-3456-7890</div>
      </div>
    </div>

  </div>

</div>
@endsection
