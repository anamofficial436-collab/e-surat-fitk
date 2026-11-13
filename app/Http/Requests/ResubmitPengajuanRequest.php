<?php

namespace App\Http\Requests;

use App\Models\Pengajuan;
use App\Services\BerkasUploadService;
use Illuminate\Foundation\Http\FormRequest;

class ResubmitPengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isMahasiswa();
    }

    public function rules(): array
    {
        return [
            'keperluan'          => ['nullable', 'string', 'max:2000'],
            'tujuan_surat'       => ['nullable', 'string', 'max:255'],
            'keterangan'         => ['nullable', 'string', 'max:2000'],
            'mata_kuliah'        => ['nullable', 'string', 'max:150'],
            'kelas'              => ['nullable', 'string', 'max:50'],
            'dosen_pengampu'     => ['nullable', 'string', 'max:150'],
            'lokasi_kegiatan'    => ['nullable', 'string', 'max:255'],
            'alamat_kegiatan'    => ['nullable', 'string', 'max:255'],
            'tanggal_mulai'      => ['nullable', 'date'],
            'tanggal_selesai'    => ['nullable', 'date'],
            'judul_skripsi'      => ['nullable', 'string', 'max:1000'],
            'judul_kegiatan'     => ['nullable', 'string', 'max:1000'],
            'pembimbing_1'       => ['nullable', 'string', 'max:150'],
            'pembimbing_2'       => ['nullable', 'string', 'max:150'],
            'nama_beasiswa'      => ['nullable', 'string', 'max:150'],
            'semester'           => ['nullable', 'string', 'max:10'],
            'semester_jenis'     => ['nullable', 'string', 'max:10'],
            'tanggal_munaqosah'  => ['nullable', 'date'],
            'tanggal_yudisium'   => ['nullable', 'date'],
            'anggota'            => ['nullable', 'array'],
            'anggota.*.nama'     => ['nullable', 'string', 'max:150'],
            'anggota.*.nim'      => ['nullable', 'string', 'max:30'],
            'anggota.*.prodi'    => ['nullable', 'string', 'max:100'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $mahasiswa = auth()->user()->mahasiswa;
            $pengajuanId = (int)$this->route('id', $this->input('pengajuan_id'));

            $pengajuan = Pengajuan::where('id', $pengajuanId)
                ->where('mahasiswa_id', $mahasiswa->id)
                ->first();

            if (!$pengajuan || $pengajuan->status !== 'PERLU_REVISI') {
                $v->errors()->add('status', 'Pengajuan ini tidak dalam status perlu revisi.');
                return;
            }

            $uploadService = app(BerkasUploadService::class);
            $uploadedFiles = $this->file('berkas');

            if ($uploadedFiles) {
                $hasil = $uploadService->collectFiles($pengajuan->jenisSurat, $pengajuan->keperluan, $uploadedFiles, true);

                if (!empty($hasil['errors'])) {
                    foreach ($hasil['errors'] as $err) {
                        $v->errors()->add('berkas', $err);
                    }
                }
            }
        });
    }
}
