@extends('layouts.app', ['pageTitle' => 'Persyaratan Berkas'])

@section('content')
<div class="space-y-6">

  {{-- Header Halaman --}}
  <div class="flex items-center justify-between flex-wrap gap-4 pb-2">
    <div>
      <a href="{{ route('admin.jenis-surat.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-emerald-600 dark:hover:text-emerald-400 transition mb-2">
        <x-icon name="arrow-left" :size="13" /> Kembali ke Jenis Surat
      </a>
      <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="image" :size="18" />
        </div>
        Persyaratan Berkas — {{ $jenis->nama }}
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Tiap persyaratan berkas menjadi satu kolom unggahan mandiri yang diverifikasi staf TU pada form pengajuan mahasiswa.
      </p>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    
    {{-- Card Tambah Persyaratan --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
      <div class="flex items-center gap-2 pb-4 border-b border-slate-100 dark:border-slate-800 mb-5">
        <x-icon name="plus" :size="16" class="text-emerald-600 dark:text-emerald-400" />
        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Tambah Persyaratan</h2>
      </div>

      <form method="POST" action="{{ route('admin.jenis-surat.persyaratan.store', $jenis->id) }}" class="space-y-4">
        @csrf
        <div class="space-y-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
            Nama Berkas Dokumen <span class="text-rose-500">*</span>
          </label>
          <input type="text" name="nama" placeholder="mis. Scan KTM Asli" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        @if (!empty($opsi))
          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Berlaku untuk Keperluan Tertentu
            </label>
            <select name="varian" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
              <option value="">Semua pilihan keperluan</option>
              @foreach ($opsi as $o)
                <option value="{{ $o }}">{{ $o }}</option>
              @endforeach
            </select>
          </div>
        @endif

        <div class="grid grid-cols-2 gap-3 items-center pt-1">
          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Urutan Tampil
            </label>
            <input type="number" name="urutan" value="{{ $daftar->count() + 1 }}" min="1" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-2 text-slate-900 dark:text-slate-100 focus:border-emerald-500 outline-none transition">
          </div>
          <div class="pt-5">
            <label class="inline-flex items-center gap-2 text-xs text-slate-700 dark:text-slate-300 font-medium cursor-pointer">
              <input type="checkbox" name="wajib" value="1" checked class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500 border-slate-300 dark:border-slate-700 dark:bg-slate-800">
              <span>Wajib Diunggah</span>
            </label>
          </div>
        </div>

        <div class="pt-2">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
            <x-icon name="plus" :size="14" /> Tambah Berkas
          </button>
        </div>
      </form>
    </div>

    {{-- Card Table Persyaratan --}}
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <span class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
          <x-icon name="image" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          Daftar Persyaratan ({{ $daftar->count() }})
        </span>
      </div>

      @if ($daftar->isEmpty())
        <div class="p-12 text-center">
          <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mx-auto mb-3">
            <x-icon name="image" :size="24" />
          </div>
          <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Belum Ada Persyaratan Berkas Khusus</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
            Tanpa persyaratan tersendiri, mahasiswa akan melihat kotak unggah berkas pendukung umum (minimal 1 berkas permohonan).
          </p>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-semibold border-b border-slate-200 dark:border-slate-800">
              <tr>
                <th class="py-3 px-4 w-16 text-center">Urutan</th>
                <th class="py-3 px-4">Nama Berkas</th>
                <th class="py-3 px-4">Keperluan Varian</th>
                <th class="py-3 px-4">Sifat Berkas</th>
                <th class="py-3 px-4 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
              @foreach ($daftar as $p)
                <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                  <td class="py-3 px-4 text-center font-mono text-slate-400">{{ $p->urutan }}</td>
                  <td class="py-3 px-4 font-semibold text-slate-900 dark:text-slate-100">{{ $p->nama }}</td>
                  <td class="py-3 px-4 text-slate-500 dark:text-slate-400">{{ $p->varian ?: 'Semua Keperluan' }}</td>
                  <td class="py-3 px-4">
                    <span class="badge {{ $p->wajib ? 'badge-revisi' : 'badge-diajukan' }}">
                      {{ $p->wajib ? 'Wajib' : 'Opsional' }}
                    </span>
                  </td>
                  <td class="py-3 px-4 text-right">
                    <form method="POST" action="{{ route('admin.persyaratan.destroy', $p->id) }}" class="inline m-0" onsubmit="return confirm('Hapus persyaratan ini? Berkas yang sudah pernah diunggah mahasiswa tidak ikut terhapus.')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60 transition active:scale-[0.97]">
                        <x-icon name="trash" :size="12" /> Hapus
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

  </div>

</div>
@endsection
