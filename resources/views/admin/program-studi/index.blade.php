@extends('layouts.app', ['pageTitle' => 'Program Studi'])

@section('content')
<div class="space-y-6">

  {{-- Top Header --}}
  <div class="pb-2">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5">
      <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
        <x-icon name="users" :size="18" />
      </div>
      Kelola Program Studi
    </h1>
    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
      Daftar program studi fakultas untuk data mahasiswa. Gelar lulusan disisipkan secara otomatis pada Surat Keterangan Lulus.
    </p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
    
    {{-- Card Tambah Prodi --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
      <div class="flex items-center gap-2 pb-4 border-b border-slate-100 dark:border-slate-800 mb-5">
        <x-icon name="plus" :size="16" class="text-emerald-600 dark:text-emerald-400" />
        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Tambah Program Studi</h2>
      </div>

      <form method="POST" action="{{ route('admin.program-studi.store') }}" class="space-y-4">
        @csrf
        <div class="space-y-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
            Nama Program Studi <span class="text-rose-500">*</span>
          </label>
          <input type="text" name="nama" placeholder="mis. Pendidikan Bahasa Arab" required class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        <div class="space-y-1">
          <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
            Gelar Lulusan
          </label>
          <input type="text" name="gelar" placeholder="mis. Sarjana Pendidikan (S.Pd)" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
        </div>

        <div class="pt-2">
          <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
            <x-icon name="plus" :size="14" /> Tambah Program Studi
          </button>
        </div>
      </form>
    </div>

    {{-- Card Table Prodi --}}
    <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
        <span class="text-sm font-bold text-slate-900 dark:text-slate-100 flex items-center gap-2">
          <x-icon name="inbox" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          Daftar Program Studi FITK
        </span>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">
          Total: {{ $prodiList->count() }} Jurusan
        </span>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-semibold border-b border-slate-200 dark:border-slate-800">
            <tr>
              <th class="py-3 px-4">Program Studi</th>
              <th class="py-3 px-4">Gelar Lulusan</th>
              <th class="py-3 px-4">Mahasiswa</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach ($prodiList as $p)
              <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                <td class="py-3 px-4 font-semibold text-slate-900 dark:text-slate-100">
                  {{ $p->nama }}
                </td>
                <td class="py-3 px-4 text-slate-500 dark:text-slate-400">
                  {{ $p->gelar ?: '-' }}
                </td>
                <td class="py-3 px-4 text-slate-600 dark:text-slate-300 font-mono font-medium">
                  {{ $p->mahasiswa_count }} Mahasiswa
                </td>
                <td class="py-3 px-4">
                  <span class="badge {{ $p->aktif ? 'badge-disetujui' : 'badge-diajukan' }}">
                    {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>
                <td class="py-3 px-4 text-right">
                  <div class="inline-flex items-center gap-1.5 justify-end">
                    <button type="button" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition active:scale-[0.97]" onclick="openModal('modalGelar{{ $p->id }}')">
                      Ubah Gelar
                    </button>
                    <form method="POST" action="{{ route('admin.program-studi.toggle', $p->id) }}" class="inline m-0">
                      @csrf
                      <button type="submit" class="inline-flex items-center px-2 py-1.5 rounded-lg text-xs font-semibold transition active:scale-[0.97] {{ $p->aktif ? 'text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 border border-rose-200 dark:border-rose-900/60' : 'text-emerald-600 hover:bg-emerald-50 dark:hover:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800' }}">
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

  </div>

  {{-- Modal Ubah Gelar --}}
  @foreach ($prodiList as $p)
    <div class="modal-overlay" id="modalGelar{{ $p->id }}">
      <div class="modal-box">
        <div class="flex items-center gap-2 pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
          <x-icon name="pencil" :size="16" class="text-emerald-600 dark:text-emerald-400" />
          <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Gelar — {{ \App\Services\SuratService::prodiResmi($p->nama) }}</h2>
        </div>
        <form method="POST" action="{{ route('admin.program-studi.update', $p->id) }}" class="space-y-4">
          @csrf
          @method('PUT')
          <div class="space-y-1">
            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
              Gelar Lulusan Resmi
            </label>
            <input type="text" name="gelar" value="{{ $p->gelar }}" placeholder="mis. Sarjana Pendidikan (S.Pd)" class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
          </div>
          <div class="flex items-center justify-end gap-2.5 pt-2">
            <button type="button" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:bg-slate-50 transition active:scale-[0.97]" onclick="closeModal('modalGelar{{ $p->id }}')">
              Batal
            </button>
            <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm transition active:scale-[0.97]">
              Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </div>
  @endforeach

</div>
@endsection
