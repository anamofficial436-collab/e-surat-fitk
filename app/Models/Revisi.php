<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revisi extends Model
{
    use HasFactory;

    protected $table = 'revisi';

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function isDataOnly(): bool
    {
        return strtoupper($this->tipe_revisi ?? '') === 'DATA';
    }

    public function isBerkasOnly(): bool
    {
        return strtoupper($this->tipe_revisi ?? '') === 'BERKAS';
    }

    public function isSemua(): bool
    {
        return in_array(strtoupper($this->tipe_revisi ?? 'SEMUA'), ['SEMUA', '']);
    }

    public function getTipeLabelAttribute(): string
    {
        $tipe = strtoupper($this->tipe_revisi ?? 'SEMUA');
        return match ($tipe) {
            'DATA' => 'Revisi Data Surat',
            'BERKAS' => 'Revisi Berkas Dokumen',
            default => 'Revisi Data & Berkas',
        };
    }

    public function getTipeBadgeClassAttribute(): string
    {
        $tipe = strtoupper($this->tipe_revisi ?? 'SEMUA');
        return match ($tipe) {
            'DATA' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800',
            'BERKAS' => 'bg-amber-100 text-amber-800 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800',
            default => 'bg-purple-100 text-purple-800 border-purple-200 dark:bg-purple-950/60 dark:text-purple-300 dark:border-purple-800',
        };
    }
}
