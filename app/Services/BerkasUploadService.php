<?php

namespace App\Services;

use App\Models\BerkasPengajuan;
use App\Models\JenisSurat;
use App\Models\PersyaratanBerkas;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BerkasUploadService
{
    public const ALLOWED_MIMES = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
    public const MAX_BYTES = 5 * 1024 * 1024; // 5MB

    /**
     * Memeriksa satu file yang diunggah
     */
    public function checkFile(UploadedFile $file): ?string
    {
        if (!$file->isValid()) {
            return 'gagal diunggah: ' . $file->getErrorMessage();
        }

        if ($file->getSize() > self::MAX_BYTES) {
            return 'ukuran melebihi 5MB';
        }

        $mime = $file->getMimeType();
        if (!in_array($mime, self::ALLOWED_MIMES, true)) {
            return 'format harus PDF, JPG, atau PNG';
        }

        return null;
    }

    /**
     * Mengumpulkan dan memvalidasi berkas yang diunggah
     */
    public function collectFiles(JenisSurat $jenis, ?string $varian, $uploadedFiles, bool $allOptional = false): array
    {
        $persyaratan = PersyaratanBerkas::where('jenis_surat_id', $jenis->id)
            ->where(function ($q) use ($varian) {
                $q->whereNull('varian')->orWhere('varian', $varian);
            })
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $valid = [];
        $errors = [];

        if ($persyaratan->isNotEmpty()) {
            foreach ($persyaratan as $p) {
                /** @var UploadedFile|null $file */
                $file = is_array($uploadedFiles) ? ($uploadedFiles[$p->id] ?? null) : null;

                if (!$file) {
                    if ($p->wajib && !$allOptional) {
                        $errors[] = 'Berkas wajib belum diunggah: ' . $p->nama . '.';
                    }
                    continue;
                }

                $errorMsg = $this->checkFile($file);
                if ($errorMsg) {
                    $errors[] = $p->nama . ': ' . $errorMsg . '.';
                    continue;
                }

                $valid[] = [
                    'persyaratan_id' => $p->id,
                    'label' => $p->nama,
                    'file' => $file,
                ];
            }
        } else {
            // Mode generic upload (tanpa persyaratan khusus)
            $list = is_array($uploadedFiles) ? $uploadedFiles : [];
            foreach ($list as $file) {
                if (!$file instanceof UploadedFile) {
                    continue;
                }

                $errorMsg = $this->checkFile($file);
                if ($errorMsg) {
                    $errors[] = $file->getClientOriginalName() . ': ' . $errorMsg . '.';
                    continue;
                }

                $valid[] = [
                    'persyaratan_id' => null,
                    'label' => null,
                    'file' => $file,
                ];
            }
        }

        return ['valid' => $valid, 'errors' => $errors];
    }

    /**
     * Menyimpan berkas ke private storage (storage/app/private/berkas)
     */
    public function saveFiles(int $pengajuanId, array $valid): array
    {
        $dir = storage_path('app/private/berkas');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0775, true);
        }

        $records = [];
        $moved = [];

        try {
            foreach ($valid as $item) {
                /** @var UploadedFile $file */
                $file = $item['file'];
                $detectedExt = strtolower($file->extension() ?: $file->getClientOriginalExtension());
                $ext = in_array($detectedExt, ['pdf', 'jpg', 'jpeg', 'png'], true) ? $detectedExt : 'pdf';
                $fileName = 'berkas_' . $pengajuanId . '_' . Str::random(16) . '.' . $ext;
                $targetPath = $dir . DIRECTORY_SEPARATOR . $fileName;

                $file->move($dir, $fileName);
                $moved[] = $targetPath;

                $relativePath = 'private/berkas/' . $fileName;
                $mime = mime_content_type($targetPath) ?: ($file->getClientMimeType() ?: 'application/octet-stream');
                $cleanOriginalName = strip_tags(basename($file->getClientOriginalName()));

                $berkas = BerkasPengajuan::create([
                    'pengajuan_id' => $pengajuanId,
                    'persyaratan_surat_id' => $item['persyaratan_id'] ?? null,
                    'nama_file' => $cleanOriginalName,
                    'path' => $relativePath,
                    'label' => $item['label'] ?? null,
                    'tipe_file' => $mime,
                    'ukuran_bytes' => filesize($targetPath),
                    'status' => 'MENUNGGU',
                    'uploaded_at' => now(),
                ]);

                $records[] = [
                    'id' => $berkas->id,
                    'path' => $targetPath,
                ];
            }
        } catch (\Throwable $e) {
            foreach ($moved as $p) {
                if (File::exists($p)) {
                    File::delete($p);
                }
            }
            throw $e;
        }

        return $records;
    }

    /**
     * Mengganti berkas lama dengan label yang sama saat revisi
     */
    public function replaceFilesByLabel(int $pengajuanId, array $valid): array
    {
        $labels = array_filter(array_column($valid, 'label'));

        if (!empty($labels)) {
            $oldFiles = BerkasPengajuan::where('pengajuan_id', $pengajuanId)
                ->whereIn('label', $labels)
                ->get();

            foreach ($oldFiles as $old) {
                $fullPath = storage_path('app/' . $old->path);
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                }
                $old->delete();
            }
        }

        return $this->saveFiles($pengajuanId, $valid);
    }

    public function replaceRevisiFiles(int $pengajuanId, array $valid): array
    {
        return $this->replaceFilesByLabel($pengajuanId, $valid);
    }
}
