@extends('layouts.app', ['pageTitle' => 'Program Studi'])

@section('content')
<style>
  /* Shimmer Animation */
  @keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
  }
  .animate-shimmer {
    background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
  }
  .dark .animate-shimmer {
    background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
    background-size: 200% 100%;
  }
</style>

<div class="space-y-6 animate-fade-in w-full max-w-full">

  {{-- Top Header --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200/80 dark:border-slate-800">
    <div>
      <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-slate-100 flex items-center gap-2.5 font-['Plus_Jakarta_Sans',sans-serif]">
        <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
          <x-icon name="users" :size="18" />
        </div>
        Kelola Program Studi
      </h1>
      <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
        Daftar program studi fakultas untuk data mahasiswa. Gelar lulusan disisipkan secara otomatis pada Surat Keterangan Lulus.
      </p>
    </div>
    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 text-xs font-bold text-emerald-800 dark:text-emerald-300 shadow-sm self-start sm:self-auto">
      <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      Total: {{ $prodiList->count() }} Jurusan
    </div>
  </div>

  {{-- 1. Card Tambah Prodi (Bagian Atas) --}}
  <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm overflow-hidden relative">
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-400"></div>

    <div class="flex items-center gap-2 pb-4 border-b border-slate-100 dark:border-slate-800 mb-5">
      <div class="w-7 h-7 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center">
        <x-icon name="plus" :size="15" />
      </div>
      <div>
        <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Tambah Program Studi Baru</h2>
        <p class="text-[11px] text-slate-400 dark:text-slate-500">Masukkan nama jurusan dan gelar kelulusan yang sesuai untuk fakultas.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.program-studi.store') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
      @csrf
      <div class="space-y-1.5 md:col-span-6 lg:col-span-5">
        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
          Nama Program Studi / Jurusan <span class="text-rose-500">*</span>
        </label>
        <input type="text" name="nama" placeholder="Contoh: Pendidikan Bahasa Arab (PBA)" required
               class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition font-medium">
      </div>

      <div class="space-y-1.5 md:col-span-6 lg:col-span-4">
        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
          Gelar Lulusan Resmi
        </label>
        <input type="text" name="gelar" placeholder="Contoh: Sarjana Pendidikan (S.Pd)"
               class="w-full text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5 text-slate-900 dark:text-slate-100 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none transition">
      </div>

      <div class="md:col-span-12 lg:col-span-3">
        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs font-semibold rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 shadow-sm shadow-emerald-600/20 transition duration-150 transform active:scale-[0.97]">
          <x-icon name="plus" :size="14" /> Tambah Jurusan
        </button>
      </div>
    </form>
  </div>

  {{-- 2. Card Table Daftar Prodi with Shimmer Effect --}}
  <div x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 400)" 
       class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden w-full">
    
    {{-- Shimmer Loader --}}
    <div x-show="loading" class="p-6 space-y-4">
      <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded animate-shimmer w-1/4"></div>
      <div class="space-y-3 pt-2">
        @for ($i = 0; $i < 5; $i++)
          <div class="flex items-center justify-between gap-4 py-2 border-b border-slate-100 dark:border-slate-800">
            <div class="space-y-2 flex-1">
              <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded animate-shimmer w-1/3"></div>
              <div class="h-3 bg-slate-100 dark:bg-slate-800/60 rounded animate-shimmer w-1/4"></div>
            </div>
            <div class="h-8 w-24 bg-slate-200 dark:bg-slate-800 rounded-lg animate-shimmer"></div>
          </div>
        @endfor
      </div>
    </div>

    {{-- Content Table (Clean, Proportional, No Horizontal Scroll) --}}
    <div x-show="!loading" x-cloak>
      <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between flex-wrap gap-2">
        <div class="flex items-center gap-2.5">
          <div class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
            <x-icon name="inbox" :size="15" />
          </div>
          <div>
            <span class="text-sm font-bold text-slate-900 dark:text-slate-100 block">
              Daftar Program Studi &amp; Jurusan FITK
            </span>
            <span class="text-[11px] text-slate-400 dark:text-slate-500">
              Seluruh program studi aktif yang digunakan dalam layanan surat mahasiswa.
            </span>
          </div>
        </div>
      </div>

      <div class="w-full overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse min-w-[600px] md:min-w-0">
          <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200 dark:border-slate-800">
            <tr>
              <th class="py-3.5 px-4 w-12 text-center">No</th>
              <th class="py-3.5 px-4">Program Studi</th>
              <th class="py-3.5 px-4">Gelar Lulusan</th>
              <th class="py-3.5 px-4">Mahasiswa Terdaftar</th>
              <th class="py-3.5 px-4 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @foreach ($prodiList as $idx => $p)
              <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                <td class="py-3.5 px-4 text-center font-bold text-slate-400 font-mono">{{ $idx + 1 }}</td>
                <td class="py-3.5 px-4 font-semibold text-slate-900 dark:text-slate-100">
                  {{ $p->nama }}
                </td>
                <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                  {{ $p->gelar ?: '-' }}
                </td>
                <td class="py-3.5 px-4">
                  @if ($p->mahasiswa_count > 0)
                    <button type="button" onclick="openModal('modalMhs{{ $p->id }}')"
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800 transition active:scale-[0.97]"
                            title="Klik untuk melihat daftar mahasiswa di jurusan ini">
                      <x-icon name="user" :size="12" />
                      <span>{{ $p->mahasiswa_count }} Mahasiswa</span>
                      <span class="text-[10px] text-emerald-500 font-normal underline">Lihat</span>
                    </button>
                  @else
                    <span class="text-slate-400 dark:text-slate-500 text-xs italic">0 Mahasiswa</span>
                  @endif
                </td>
                <td class="py-3.5 px-4 text-right">
                  <button type="button" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 shadow-xs transition active:scale-[0.97]" onclick="openModal('modalGelar{{ $p->id }}')">
                    <x-icon name="pencil" :size="12" />
                    <span>Ubah Gelar</span>
                  </button>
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

  {{-- Modal Daftar Mahasiswa per Jurusan --}}
  @foreach ($prodiList as $p)
    @if ($p->mahasiswa_count > 0)
      <div class="modal-overlay" id="modalMhs{{ $p->id }}">
        <div class="modal-box max-w-2xl">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800 mb-4">
            <div class="flex items-center gap-2.5">
              <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 flex items-center justify-center shrink-0">
                <x-icon name="users" :size="16" />
              </div>
              <div>
                <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100">Daftar Mahasiswa — {{ $p->nama }}</h2>
                <p class="text-[11px] text-slate-400 dark:text-slate-500">
                  Total <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $p->mahasiswa_count }}</span> mahasiswa terdaftar (Diurutkan dari Semester 1 ke atas).
                </p>
              </div>
            </div>
            <button type="button" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-sm font-bold p-1 rounded-lg" onclick="closeModal('modalMhs{{ $p->id }}')">
              ✕
            </button>
          </div>

          {{-- Filter & Search Toolbar --}}
          <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 mb-3.5">
            <div class="sm:col-span-7">
              <input type="text" id="searchMhs{{ $p->id }}" placeholder="Cari nama atau NIM mahasiswa..."
                     onkeyup="filterMhsTable({{ $p->id }})"
                     class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 px-3 py-2 text-slate-800 dark:text-slate-200 placeholder-slate-400 outline-none focus:border-emerald-500 transition">
            </div>
            <div class="sm:col-span-5">
              <select id="filterSemester{{ $p->id }}" onchange="filterMhsTable({{ $p->id }})"
                      class="w-full text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 px-3 py-2 text-slate-800 dark:text-slate-200 outline-none focus:border-emerald-500 transition font-medium">
                <option value="">Semua Semester</option>
                @for ($s = 1; $s <= 14; $s++)
                  @php $rom = \App\Services\SuratService::angkaKeRomawi($s); @endphp
                  <option value="{{ $rom }}">Semester {{ $rom }}</option>
                @endfor
              </select>
            </div>
          </div>

          {{-- Tabel Mahasiswa --}}
          <div class="overflow-y-auto max-h-80 border border-slate-200 dark:border-slate-800 rounded-xl shadow-inner">
            <table class="w-full text-left text-xs" id="tableMhs{{ $p->id }}">
              <thead class="bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-semibold sticky top-0 border-b border-slate-200 dark:border-slate-700">
                <tr>
                  <th class="py-2.5 px-3 w-10 text-center">No</th>
                  <th class="py-2.5 px-3">NIM</th>
                  <th class="py-2.5 px-3">Nama Mahasiswa</th>
                  <th class="py-2.5 px-3 text-center">Semester</th>
                  <th class="py-2.5 px-3">No. HP / WA</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($p->mahasiswa as $idx => $mhs)
                  <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition mhs-row"
                      data-nim="{{ strtolower($mhs->nim) }}"
                      data-nama="{{ strtolower($mhs->nama_lengkap) }}"
                      data-semester="{{ trim($mhs->semester) }}">
                    <td class="py-2.5 px-3 text-center text-slate-400 font-mono row-num">{{ $idx + 1 }}</td>
                    <td class="py-2.5 px-3 font-mono font-medium text-emerald-700 dark:text-emerald-400">{{ $mhs->nim }}</td>
                    <td class="py-2.5 px-3 font-semibold text-slate-900 dark:text-slate-100">{{ $mhs->nama_lengkap }}</td>
                    <td class="py-2.5 px-3 text-center">
                      <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/60 font-mono">
                        Smt {{ $mhs->semester ?: '1' }}
                      </span>
                    </td>
                    <td class="py-2.5 px-3 text-slate-600 dark:text-slate-300 font-mono text-[11px]">{{ $mhs->nomor_hp ?: '-' }}</td>
                  </tr>
                @endforeach
                <tr id="emptyMhsRow{{ $p->id }}" style="display: none;">
                  <td colspan="5" class="py-8 text-center text-slate-400 dark:text-slate-500 italic">
                    Tidak ditemukan mahasiswa yang sesuai dengan pencarian / filter semester.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-800 mt-3 text-xs text-slate-400">
            <span id="counterMhs{{ $p->id }}">Menampilkan {{ $p->mahasiswa_count }} mahasiswa</span>
            <button type="button" class="px-4 py-2 text-xs font-semibold rounded-xl text-slate-700 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 transition" onclick="closeModal('modalMhs{{ $p->id }}')">
              Tutup
            </button>
          </div>
        </div>
      </div>
    @endif
  @endforeach

  {{-- Script Filter & Search Cepat Mahasiswa per Jurusan --}}
  <script>
    function filterMhsTable(prodiId) {
      const search = (document.getElementById('searchMhs' + prodiId)?.value || '').toLowerCase().trim();
      const semester = (document.getElementById('filterSemester' + prodiId)?.value || '').trim();
      const table = document.getElementById('tableMhs' + prodiId);
      if (!table) return;

      const rows = table.querySelectorAll('.mhs-row');
      let visibleCount = 0;

      rows.forEach(row => {
        const nim = row.getAttribute('data-nim') || '';
        const nama = row.getAttribute('data-nama') || '';
        const smt = row.getAttribute('data-semester') || '';

        const matchSearch = !search || nim.includes(search) || nama.includes(search);
        const matchSemester = !semester || smt === semester;

        if (matchSearch && matchSemester) {
          row.style.display = '';
          visibleCount++;
          const numCell = row.querySelector('.row-num');
          if (numCell) numCell.textContent = visibleCount;
        } else {
          row.style.display = 'none';
        }
      });

      const emptyRow = document.getElementById('emptyMhsRow' + prodiId);
      if (emptyRow) {
        emptyRow.style.display = (visibleCount === 0) ? '' : 'none';
      }

      const counter = document.getElementById('counterMhs' + prodiId);
      if (counter) {
        counter.textContent = 'Menampilkan ' + visibleCount + ' mahasiswa';
      }
    }
  </script>

</div>
@endsection
