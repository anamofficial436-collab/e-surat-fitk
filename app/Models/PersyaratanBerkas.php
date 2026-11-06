<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersyaratanBerkas extends Model
{
    use HasFactory;

    protected $table = 'persyaratan_surat';

    protected $guarded = ['id'];

    protected $casts = [
        'wajib' => 'boolean',
        'is_wajib' => 'boolean',
        'urutan' => 'integer',
    ];

    public function getNamaAttribute($value): string
    {
        return $value ?: ($this->attributes['nama_persyaratan'] ?? '');
    }

    public function setNamaAttribute($value): void
    {
        $this->attributes['nama'] = $value;
        $this->attributes['nama_persyaratan'] = $value;
    }

    public function getWajibAttribute($value): bool
    {
        return $value !== null ? (bool)$value : (bool)($this->attributes['is_wajib'] ?? true);
    }

    public function setWajibAttribute($value): void
    {
        $this->attributes['wajib'] = (bool)$value;
        $this->attributes['is_wajib'] = (bool)$value;
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }
}
