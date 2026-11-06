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
        return [];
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

            $hasil = $uploadService->collectFiles($pengajuan->jenisSurat, $pengajuan->keperluan, $uploadedFiles, true);

            if (!empty($hasil['errors'])) {
                foreach ($hasil['errors'] as $err) {
                    $v->errors()->add('berkas', $err);
                }
            }

            if (empty($hasil['valid'])) {
                $v->errors()->add('berkas', 'Lengkapi dulu — unggah minimal 1 berkas perbaikan (PDF/JPG/PNG, maks 5MB) sebelum mengirim ulang.');
            }
        });
    }
}
