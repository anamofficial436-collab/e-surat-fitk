<?php

namespace App\Http\Requests;

use App\Models\JenisSurat;
use App\Models\Pengaturan;
use App\Services\BerkasUploadService;
use App\Services\SuratService;
use Illuminate\Foundation\Http\FormRequest;

class CreatePengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'jenis_surat_id' => ['required', 'integer', 'exists:jenis_surat,id'],
            'tujuan_surat' => ['nullable', 'string', 'max:255'],
            'keperluan' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
            'anggota_nama' => ['nullable', 'array'],
            'anggota_nama.*' => ['nullable', 'string', 'max:150'],
            'anggota_nim' => ['nullable', 'array'],
            'anggota_nim.*' => ['nullable', 'string', 'max:30'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $mahasiswa = auth()->user()->mahasiswa;
            if (!$mahasiswa) {
                $v->errors()->add('auth', 'Data mahasiswa tidak ditemukan.');
                return;
            }

            $jenis = JenisSurat::find($this->jenis_surat_id);
            if (!$jenis || (!$jenis->aktif && !$jenis->is_active)) {
                $v->errors()->add('jenis_surat_id', 'Jenis surat tidak ditemukan atau sudah tidak aktif.');
                return;
            }

            // 0. Cek Anti-Spam Pengajuan (Pengajuan sejenis masih dalam proses)
            $pendingPengajuan = \App\Models\Pengajuan::where('mahasiswa_id', $mahasiswa->id)
                ->where('jenis_surat_id', $jenis->id)
                ->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI', 'PERLU_REVISI', 'DISETUJUI', 'PENOMORAN'])
                ->latest()
                ->first();

            if ($pendingPengajuan) {
                $statusLabel = config('surat.status_label.' . $pendingPengajuan->status, $pendingPengajuan->status);
                $v->errors()->add('anti_spam', "Pengajuan ditolak: Anda masih memiliki pengajuan {$jenis->nama} yang sedang diproses ({$pendingPengajuan->nomor_pengajuan} - Status: {$statusLabel}). Mohon tunggu hingga pengajuan sebelumnya selesai sebelum mengajukan surat baru.");
                return;
            }

            // 0b. Cek periode akademik 3 jenis surat mandiri
            $namaLower = strtolower($jenis->nama);
            $isCuti = str_contains($namaLower, 'cuti') && !str_contains($namaLower, 'setelah cuti');
            $isAktif = str_contains($namaLower, 'aktif') || str_contains($namaLower, 'setelah cuti');
            $isMutasi = str_contains($namaLower, 'mutasi') || str_contains($namaLower, 'keluar');

            if ($isCuti && Pengaturan::get('periode_cuti_aktif', '1') === '0') {
                $v->errors()->add('periode', 'Layanan pengajuan SK Cuti Kuliah sedang DITUTUP sesuai Kalender Akademik Universitas.');
                return;
            }
            if ($isAktif && Pengaturan::get('periode_aktif_kembali', '1') === '0') {
                $v->errors()->add('periode', 'Layanan pengajuan SK Aktif Kembali Setelah Cuti sedang DITUTUP sesuai Kalender Akademik Universitas.');
                return;
            }
            if ($isMutasi && Pengaturan::get('periode_mutasi', '1') === '0') {
                $v->errors()->add('periode', 'Layanan pengajuan Surat Pengantar Mutasi / Keluar sedang DITUTUP sesuai Kalender Akademik Universitas.');
                return;
            }

            // 0c. Aturan kolom alasan:
            // Wajib untuk Cuti Akademik dan Mutasi Mahasiswa.
            // Khusus Aktif Kuliah (setelah magang/cuti), TIDAK memerlukan kolom alasan.
            $isWajibAlasan = $isCuti || $isMutasi;
            if ($isWajibAlasan) {
                $alasanVal = trim((string)($this->input('alasan') ?? $this->input('keperluan') ?? ''));
                if ($alasanVal === '') {
                    $v->errors()->add('alasan', 'Alasan pengajuan wajib diisi untuk permohonan lembar persetujuan.');
                }
            }

            // 1. Cek kelengkapan biodata mahasiswa jika layout butuh biodata
            if ($jenis->butuhBiodataLengkap()) {
                $kosong = SuratService::biodataBelumLengkap($mahasiswa);
                if (!empty($kosong)) {
                    $v->errors()->add('biodata', 'Lengkapi dulu biodata di halaman Profil (' . implode(', ', $kosong) . ') sebelum mengajukan surat ini.');
                }
            }

            // 2. Tujuan surat
            if ($jenis->tampilkan_tujuan_surat) {
                $tujuan = trim((string)$this->input('tujuan_surat', ''));
                if ($tujuan === '') {
                    $label = $jenis->label_tujuan ?: 'Tujuan surat';
                    $v->errors()->add('tujuan_surat', $label . ' wajib diisi.');
                }
            }

            // 3. Keperluan
            $keperluanVal = trim((string)$this->input('keperluan', ''));
            if ($jenis->tampilkan_keperluan) {
                $opsi = $jenis->opsi_keperluan_list;
                if (!empty($opsi)) {
                    if (!in_array($keperluanVal, $opsi, true)) {
                        $v->errors()->add('keperluan', 'Pilih keperluan surat terlebih dahulu.');
                    }
                } elseif ($keperluanVal === '') {
                    $v->errors()->add('keperluan', 'Keperluan wajib diisi.');
                }
            }

            // 4. Field tambahan dinamis
            $fieldDefs = config('surat.field_tambahan', []);
            $relevan = $jenis->field_relevan_list;

            foreach ($fieldDefs as $key => $def) {
                if (!in_array($key, $relevan, true)) {
                    continue;
                }

                $val = trim((string)$this->input($key, ''));
                if ($val === '') {
                    if (empty($def['optional'])) {
                        $v->errors()->add($key, $def['label'] . ' wajib diisi.');
                    }
                    continue;
                }

                if ($def['type'] === 'date') {
                    $d = \DateTime::createFromFormat('Y-m-d', $val);
                    if (!$d || $d->format('Y-m-d') !== $val) {
                        $v->errors()->add($key, $def['label'] . ' tidak valid.');
                    }
                } elseif ($def['type'] === 'select' && !in_array($val, $def['options'], true)) {
                    $v->errors()->add($key, $def['label'] . ' tidak valid.');
                }
            }

            // 5. Anggota kelompok
            if ($jenis->isKelompok()) {
                $namaArr = $this->input('anggota_nama', []);
                $nimArr = $this->input('anggota_nim', []);
                foreach ($namaArr as $i => $nama) {
                    $nama = trim((string)$nama);
                    $nim = trim((string)($nimArr[$i] ?? ''));
                    if ($nama === '' && $nim === '') {
                        continue;
                    }
                    if ($nama === '' || $nim === '') {
                        $v->errors()->add('anggota', 'Data anggota belum lengkap: isi nama dan NIM, atau kosongkan barisnya.');
                        break;
                    }
                }
            }

            // 6. Validasi berkas upload
            $uploadService = app(BerkasUploadService::class);
            $uploadedFiles = $this->file('berkas');
            $hasilBerkas = $uploadService->collectFiles($jenis, $keperluanVal ?: null, $uploadedFiles);

            if (!empty($hasilBerkas['errors'])) {
                foreach ($hasilBerkas['errors'] as $err) {
                    $v->errors()->add('berkas', $err);
                }
            }
        });
    }
}
