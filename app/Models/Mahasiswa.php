<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function getNamaAttribute(): string
    {
        return $this->nama_lengkap ?? '';
    }

    public function setNamaAttribute($value): void
    {
        $this->attributes['nama_lengkap'] = $value;
    }

    public function getNoWhatsappAttribute(): ?string
    {
        return $this->nomor_hp;
    }

    public function setNoWhatsappAttribute($value): void
    {
        $this->attributes['nomor_hp'] = $value;
    }

    public function getSemesterAttribute($value): string
    {
        if (empty($value)) return 'I';
        return \App\Services\SuratService::formatSemesterRomawi($value);
    }

    public function getSemesterRomawiAttribute(): string
    {
        return $this->semester;
    }

    public function getProgramStudiAttribute(): string
    {
        return $this->prodi?->nama_prodi ?? 'Pendidikan Agama Islam';
    }

    public function getFakultasAttribute(): string
    {
        return 'Fakultas Ilmu Tarbiyah dan Keguruan';
    }

    public function getAvatarUrlAttribute(): ?string
    {
        $file = $this->avatar ?: $this->user?->avatar;
        if ($file) {
            return asset('storage/avatars/' . $file);
        }
        return null;
    }

    /**
     * Accessor untuk nama Dosen Pembimbing Akademik (PA).
     * Otomatis memformat, merapikan tanda baca, dan melengkapi gelar akademik resmi.
     */
    public function getNamaDosenPaAttribute(?string $value): ?string
    {
        if (empty($value) && empty($this->nip_dosen_pa)) {
            return null;
        }
        return \App\Services\DosenService::formatNamaGelar($value, $this->nip_dosen_pa);
    }

    /**
     * Alias accessor nama Dosen PA bergelar
     */
    public function getNamaDosenPaFormattedAttribute(): ?string
    {
        return $this->nama_dosen_pa;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function prodi(): BelongsTo
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    public function pengajuan(): HasMany
    {
        return $this->hasMany(Pengajuan::class, 'mahasiswa_id');
    }
}
