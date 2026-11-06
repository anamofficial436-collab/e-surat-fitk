<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BerkasPengajuan extends Model
{
    use HasFactory;

    protected $table = 'berkas_pengajuan';

    protected $guarded = ['id'];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'ukuran_bytes' => 'integer',
        'is_valid' => 'boolean',
    ];

    public function getPengajuanIdAttribute($value)
    {
        return $value ?: ($this->attributes['pengajuan_surat_id'] ?? null);
    }

    public function setPengajuanIdAttribute($value): void
    {
        $this->attributes['pengajuan_id'] = $value;
        $this->attributes['pengajuan_surat_id'] = $value;
    }

    public function getNamaFileAttribute($value): string
    {
        return $value ?: ($this->attributes['file_nama_asli'] ?? '');
    }

    public function setNamaFileAttribute($value): void
    {
        $this->attributes['nama_file'] = $value;
        $this->attributes['file_nama_asli'] = $value;
    }

    public function getPathAttribute($value): string
    {
        return $value ?: ($this->attributes['file_path'] ?? '');
    }

    public function setPathAttribute($value): void
    {
        $this->attributes['path'] = $value;
        $this->attributes['file_path'] = $value;
    }

    public function getStatusAttribute($value): string
    {
        return strtoupper($value ?? 'MENUNGGU');
    }

    public function setStatusAttribute($value): void
    {
        $val = strtoupper($value);
        $this->attributes['status'] = $val;
        $this->attributes['is_valid'] = $val === 'VALID' ? 1 : ($val === 'TIDAK_VALID' ? 0 : null);
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id', 'id');
    }

    public function persyaratan()
    {
        return $this->belongsTo(PersyaratanBerkas::class, 'persyaratan_surat_id', 'id');
    }

    public function getUkuranFormattedAttribute(): string
    {
        $bytes = $this->ukuran_bytes;
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1024 * 1024) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / (1024 * 1024), 1) . ' MB';
    }
}
