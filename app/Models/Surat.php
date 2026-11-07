<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $table = 'surat_diterbitkan';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (!empty($model->pengajuan_id) && empty($model->pengajuan_surat_id)) {
                $model->pengajuan_surat_id = $model->pengajuan_id;
            }
            if (!empty($model->pengajuan_surat_id) && empty($model->pengajuan_id)) {
                $model->pengajuan_id = $model->pengajuan_surat_id;
            }
            if (!empty($model->qr_kode) && empty($model->qr_code_hash)) {
                $model->qr_code_hash = $model->qr_kode;
            }
            if (!empty($model->qr_code_hash) && empty($model->qr_kode)) {
                $model->qr_kode = $model->qr_code_hash;
            }
        });
    }

    public function getTokenAttribute()
    {
        return $this->attributes['token'] ?? $this->qr_kode ?? $this->qr_code_hash ?? null;
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'pengajuan_id');
    }

    public function pejabat()
    {
        return $this->belongsTo(Admin::class, 'pejabat_id');
    }

    public function penandatangan()
    {
        return $this->belongsTo(Penandatangan::class, 'penandatangan_id');
    }
}
