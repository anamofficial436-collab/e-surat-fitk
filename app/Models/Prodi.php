<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $table = 'prodi';

    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
        'jurusan',
        'nama_kaprodi',
        'nip_kaprodi',
    ];

    /**
     * Accessor untuk nama Ketua Program Studi / Ketua Jurusan.
     * Otomatis memformat, merapikan tanda baca, dan melengkapi gelar resmi akademik.
     */
    public function getNamaKaprodiAttribute(?string $value): ?string
    {
        if (empty($value) && empty($this->nip_kaprodi)) {
            return null;
        }
        return \App\Services\DosenService::formatNamaGelar($value, $this->nip_kaprodi);
    }

    /**
     * Alias accessor nama Kaprodi bergelar
     */
    public function getNamaKaprodiFormattedAttribute(): ?string
    {
        return $this->nama_kaprodi;
    }
}