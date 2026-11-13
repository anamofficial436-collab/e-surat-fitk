@extends('layouts.app', ['pageTitle' => 'Pengaturan'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">

  {{-- Top Header --}}
  <div class="pb-2">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
      <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
        <x-icon name="settings" :size="18" />
      </div>
      Pengaturan Sistem
    </h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
      Kelola logo resmi kop surat, kontrol buka/tutup periode layanan mandiri, dan data pejabat penandatangan resmi.
    </p>
  </div>

  {{-- === LOGO KOP SURAT === --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
    <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
      <x-icon name="image" :size="16" class="text-emerald-600 dark:text-emerald-400" />
      <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Logo Kop Surat &amp; Identitas Lembaga</h2>
    </div>
    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4 leading-relaxed">
      Logo ini tampil di bagian kop seluruh dokumen resmi surat dekanat dan di panel navigasi aplikasi.
      <span class="font-medium text-emerald-700 dark:text-emerald-400">{{ $logoCustom ? 'Saat ini memakai logo kustom institusi.' : 'Saat ini memakai logo bawaan kampus.' }}</span>
    </p>

    <div class="flex items-center gap-4 p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-800/40 mb-5">
      <div class="w-14 h-14 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-1.5 flex items-center justify-center shadow-xs shrink-0">
        <img src="{{ $logoUrl }}" alt="Logo saat ini" class="w-full h-full object-contain">
      </div>
      <div>
        <p class="text-xs font-bold text-slate-900 dark:text-slate-100">{{ $logoCustom ? 'Logo Kustom Terunggah' : 'Logo Bawaan Kampus' }}</p>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Unggah gambar baru di bawah untuk mengganti logo secara otomatis di seluruh sistem.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.pengaturan.logo') }}" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <div class="space-y-1.5">
        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
          Pilih File Logo Baru
        </label>
        <input type="file" name="logo" accept=".png,.jpg,.jpeg" required class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-950/60 dark:file:text-emerald-300 cursor-pointer">
        <span class="block text-[11px] text-slate-400 dark:text-slate-500">Format PNG atau JPG, ukuran maks. 2MB. Disarankan berlatar transparan atau putih.</span>
      </div>
      <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition active:scale-[0.97]">
        <x-icon name="upload" :size="13" /> Simpan Logo Baru
      </button>
    </form>
  </div>

  {{-- === KONTROL PERIODE 3 JENIS SURAT MANDIRI === --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-600"></div>

    <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
      <x-icon name="calendar" :size="16" class="text-emerald-600 dark:text-emerald-400" />
      <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Kontrol Periode Layanan Mandiri Mahasiswa (3 Jenis Surat)</h2>
    </div>
    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-5">
      Atur jadwal buka/tutup pengajuan mahasiswa secara independen. Jika periode suatu surat ditutup, mahasiswa <strong class="text-slate-700 dark:text-slate-300">tidak dapat mengajukan surat tersebut</strong> dan formulir tidak dapat diakses.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      
      {{-- 1. SK Cuti Kuliah --}}
      <div class="rounded-xl border p-4 flex flex-col justify-between transition {{ ($periodeCuti ?? '1') == '1' ? 'border-emerald-200 bg-emerald-50/30 dark:border-emerald-900/40 dark:bg-emerald-950/20' : 'border-rose-200 bg-rose-50/30 dark:border-rose-900/40 dark:bg-rose-950/20' }}">
        <div>
          <div class="flex items-center justify-between mb-2">
            <span class="font-bold text-xs text-slate-900 dark:text-slate-100">SK Cuti Kuliah</span>
            @if (($periodeCuti ?? '1') == '1')
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 dark:bg-emerald-900/60 dark:text-emerald-300 dark:border-emerald-700">DIBUKA</span>
            @else
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300 dark:bg-rose-900/60 dark:text-rose-300 dark:border-rose-700">DITUTUP</span>
            @endif
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed mb-4">
            Permohonan cuti akademik semester dan template draf prasyarat SK DocuSign.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="m-0">
          @csrf
          <input type="hidden" name="toggle_periode_cuti" value="1">
          @if (($periodeCuti ?? '1') == '1')
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold text-rose-700 dark:text-rose-300 bg-white dark:bg-slate-900 border border-rose-300 dark:border-rose-800 hover:bg-rose-50 transition active:scale-[0.97]">
              <x-icon name="lock" :size="12" /> Tutup Periode Cuti
            </button>
          @else
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]">
              <x-icon name="check-circle" :size="12" /> Buka Periode Cuti
            </button>
          @endif
        </form>
      </div>

      {{-- 2. SK Aktif Kembali Setelah Cuti --}}
      <div class="rounded-xl border p-4 flex flex-col justify-between transition {{ ($periodeAktif ?? '1') == '1' ? 'border-emerald-200 bg-emerald-50/30 dark:border-emerald-900/40 dark:bg-emerald-950/20' : 'border-rose-200 bg-rose-50/30 dark:border-rose-900/40 dark:bg-rose-950/20' }}">
        <div>
          <div class="flex items-center justify-between mb-2">
            <span class="font-bold text-xs text-slate-900 dark:text-slate-100">SK Aktif Setelah Cuti</span>
            @if (($periodeAktif ?? '1') == '1')
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 dark:bg-emerald-900/60 dark:text-emerald-300 dark:border-emerald-700">DIBUKA</span>
            @else
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300 dark:bg-rose-900/60 dark:text-rose-300 dark:border-rose-700">DITUTUP</span>
            @endif
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed mb-4">
            Permohonan aktif kuliah kembali setelah berakhirnya masa cuti akademik.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="m-0">
          @csrf
          <input type="hidden" name="toggle_periode_aktif" value="1">
          @if (($periodeAktif ?? '1') == '1')
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold text-rose-700 dark:text-rose-300 bg-white dark:bg-slate-900 border border-rose-300 dark:border-rose-800 hover:bg-rose-50 transition active:scale-[0.97]">
              <x-icon name="lock" :size="12" /> Tutup Periode Aktif
            </button>
          @else
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]">
              <x-icon name="check-circle" :size="12" /> Buka Periode Aktif
            </button>
          @endif
        </form>
      </div>

      {{-- 3. Surat Pengantar Mutasi / Keluar --}}
      <div class="rounded-xl border p-4 flex flex-col justify-between transition {{ ($periodeMutasi ?? '1') == '1' ? 'border-emerald-200 bg-emerald-50/30 dark:border-emerald-900/40 dark:bg-emerald-950/20' : 'border-rose-200 bg-rose-50/30 dark:border-rose-900/40 dark:bg-rose-950/20' }}">
        <div>
          <div class="flex items-center justify-between mb-2">
            <span class="font-bold text-xs text-slate-900 dark:text-slate-100">Mutasi / Keluar</span>
            @if (($periodeMutasi ?? '1') == '1')
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 dark:bg-emerald-900/60 dark:text-emerald-300 dark:border-emerald-700">DIBUKA</span>
            @else
              <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-300 dark:bg-rose-900/60 dark:text-rose-300 dark:border-rose-700">DITUTUP</span>
            @endif
          </div>
          <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed mb-4">
            Permohonan surat pengantar mutasi pindah kuliah ke kampus lain.
          </p>
        </div>
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="m-0">
          @csrf
          <input type="hidden" name="toggle_periode_mutasi" value="1">
          @if (($periodeMutasi ?? '1') == '1')
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold text-rose-700 dark:text-rose-300 bg-white dark:bg-slate-900 border border-rose-300 dark:border-rose-800 hover:bg-rose-50 transition active:scale-[0.97]">
              <x-icon name="lock" :size="12" /> Tutup Periode Mutasi
            </button>
          @else
            <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]">
              <x-icon name="check-circle" :size="12" /> Buka Periode Mutasi
            </button>
          @endif
        </form>
      </div>

    </div>
  </div>

  {{-- === PEJABAT PENANDATANGAN === --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between flex-wrap gap-3">
      <div>
        <span class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
          <x-icon name="user" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          Pejabat Penandatangan Resmi
        </span>
        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Nama pejabat yang tercetak pada berkas surat. Kode penandatangan dipilih di Jenis Surat.</p>
      </div>
      <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]" onclick="openModal('modalTambahPejabat')">
        <x-icon name="plus" :size="13" /> Tambah Pejabat
      </button>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-semibold border-b border-slate-200 dark:border-slate-800">
          <tr>
            <th class="py-3 px-4">Nama &amp; Jabatan</th>
            <th class="py-3 px-4">NIP</th>
            <th class="py-3 px-4">Pangkat/Gol</th>
            <th class="py-3 px-4">Kode</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-4 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
          @forelse ($pejabatList as $p)
            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
              <td class="py-3 px-4">
                <p class="font-bold text-slate-900 dark:text-slate-100 text-xs">{{ $p->nama }}</p>
                <p class="text-[11px] text-slate-500 dark:text-slate-400">{{ $p->jabatan }}</p>
              </td>
              <td class="py-3 px-4 font-mono text-slate-600 dark:text-slate-300 text-[11px]">{{ $p->nip ?: '-' }}</td>
              <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $p->pangkat ?: '-' }}</td>
              <td class="py-3 px-4">
                @if($p->kode)
                  <code class="text-[11px] font-mono font-bold bg-slate-100 dark:bg-slate-800 text-emerald-700 dark:text-emerald-400 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700">{{ $p->kode }}</code>
                @else
                  <span class="text-slate-400">-</span>
                @endif
              </td>
              <td class="py-3 px-4">
                <span class="badge {{ $p->aktif ? 'badge-disetujui' : 'badge-diajukan' }}">
                  {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td class="py-3 px-4 text-right">
                <div class="inline-flex items-center gap-1.5 justify-end">
                  <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]" onclick="openModal('modalEditPejabat{{ $p->id }}')">
                    <x-icon name="file" :size="11" /> Edit
                  </button>
                  <form method="POST" action="{{ route('admin.pejabat.toggle', $p->id) }}" class="inline m-0">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold transition active:scale-[0.97] {{ $p->aktif ? 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800' : 'text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/40' }}">
                      {{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                  </form>
                  <form method="POST" action="{{ route('admin.pejabat.destroy', $p->id) }}" onsubmit="return confirm('Hapus pejabat ini?')" class="inline m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 transition active:scale-[0.97]">
                      <x-icon name="trash" :size="11" /> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-slate-400 dark:text-slate-500 py-8 text-xs">Belum ada pejabat penandatangan yang ditambahkan.</td>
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
    <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
      <x-icon name="plus" :size="16" class="text-emerald-600 dark:text-emerald-400" />
      <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Tambah Pejabat Penandatangan</h2>
    </div>
    <form method="POST" action="{{ route('admin.pejabat.store') }}" class="space-y-4">
      @csrf
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
        <div class="sm:col-span-2 space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">Nama &amp; Gelar Lengkap <span class="text-rose-500">*</span></label>
          <input type="text" name="nama" placeholder="mis. Dr. H. Ahmad Fauzi, M.Ag" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
        </div>
        <div class="sm:col-span-2 space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">Jabatan <span class="text-rose-500">*</span></label>
          <input type="text" name="jabatan" placeholder="mis. Dekan Fakultas Ilmu Tarbiyah dan Keguruan" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
        </div>
        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">NIP</label>
          <input type="text" name="nip" placeholder="mis. 19720107 200312 1 001" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
        </div>
        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">Pangkat / Golongan</label>
          <input type="text" name="pangkat" placeholder="mis. Pembina Utama Muda (IV/c)" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
        </div>
        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">Kode Penandatangan</label>
          <input type="text" name="kode" placeholder="mis. DEKAN, WADEK1" style="text-transform:uppercase;" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition font-mono">
        </div>
        <div class="space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">Email Lembaga</label>
          <input type="email" name="email" placeholder="mis. fitk@syekhnurjati.ac.id" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
        </div>
        <div class="sm:col-span-2 space-y-1">
          <label class="block font-semibold text-slate-700 dark:text-slate-300">Alamat Lembaga</label>
          <input type="text" name="alamat" placeholder="mis. Jl. Perjuangan By Pass Sunyaragi Kota Cirebon" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
        </div>
      </div>
      <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100 dark:border-slate-800">
        <button type="button" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]" onclick="closeModal('modalTambahPejabat')">Batal</button>
        <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]">Simpan Pejabat</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL EDIT PEJABAT ===== --}}
@foreach ($pejabatList as $p)
  <div class="modal-overlay" id="modalEditPejabat{{ $p->id }}">
    <div class="modal-box" style="max-width:580px; max-height:88vh; overflow-y:auto;">
      <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
        <x-icon name="pencil" :size="16" class="text-emerald-600 dark:text-emerald-400" />
        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Edit Data — {{ $p->nama }}</h2>
      </div>
      <form method="POST" action="{{ route('admin.pejabat.update', $p->id) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs">
          <div class="sm:col-span-2 space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Nama &amp; Gelar Lengkap <span class="text-rose-500">*</span></label>
            <input type="text" name="nama" value="{{ $p->nama }}" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          </div>
          <div class="sm:col-span-2 space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Jabatan <span class="text-rose-500">*</span></label>
            <input type="text" name="jabatan" value="{{ $p->jabatan }}" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          </div>
          <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">NIP</label>
            <input type="text" name="nip" value="{{ $p->nip }}" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          </div>
          <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Pangkat / Golongan</label>
            <input type="text" name="pangkat" value="{{ $p->pangkat }}" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          </div>
          <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Kode Penandatangan</label>
            <input type="text" name="kode" value="{{ $p->kode }}" style="text-transform:uppercase;" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition font-mono">
          </div>
          <div class="space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Email Lembaga</label>
            <input type="email" name="email" value="{{ $p->email }}" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          </div>
          <div class="sm:col-span-2 space-y-1">
            <label class="block font-semibold text-slate-700 dark:text-slate-300">Alamat Lembaga</label>
            <input type="text" name="alamat" value="{{ $p->alamat }}" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          </div>
        </div>
        <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100 dark:border-slate-800">
          <button type="button" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]" onclick="closeModal('modalEditPejabat{{ $p->id }}')">Batal</button>
          <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endforeach

@endsection
