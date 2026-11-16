<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat';

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_disetujui' => 'datetime',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'tanggal_munaqosah' => 'date',
        'tanggal_yudisium' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->tanggal_pengajuan)) {
                $model->tanggal_pengajuan = now();
            }
        });
    }

    public function getStatusAttribute($value): string
    {
        return strtoupper($value ?? 'DIAJUKAN');
    }

    public function setStatusAttribute($value): void
    {
        $this->attributes['status'] = strtoupper($value);
    }

    public function getJudulSkripsiAttribute($value)
    {
        return $value ?: ($this->attributes['judul_kegiatan'] ?? null);
    }

    public function setJudulSkripsiAttribute($value): void
    {
        $this->attributes['judul_skripsi'] = $value;
        if (empty($this->attributes['judul_kegiatan'])) {
            $this->attributes['judul_kegiatan'] = $value;
        }
    }

    public function setJudulKegiatanAttribute($value): void
    {
        $this->attributes['judul_kegiatan'] = $value;
        if (empty($this->attributes['judul_skripsi'])) {
            $this->attributes['judul_skripsi'] = $value;
        }
    }

    public function getSemesterAttribute($value)
    {
        $val = $value ?: ($this->mahasiswa?->semester ?? null);
        return $val ? \App\Services\SuratService::formatSemesterRomawi($val) : 'I';
    }

    public function getSemesterRomawiAttribute(): string
    {
        return (string) ($this->semester ?? 'I');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    public function anggota()
    {
        return $this->hasMany(PengajuanAnggota::class, 'pengajuan_id')->orderBy('urutan');
    }

    public function berkas()
    {
        return $this->hasMany(BerkasPengajuan::class, 'pengajuan_id');
    }

    public function revisi()
    {
        return $this->hasMany(Revisi::class, 'pengajuan_id')->orderBy('id', 'desc');
    }

    public function statusLogs()
    {
        return $this->hasMany(StatusLog::class, 'pengajuan_id')->orderBy('id', 'desc');
    }

    public function surat()
    {
        return $this->hasOne(SuratDiterbitkan::class, 'pengajuan_surat_id');
    }

    public function getStatusLabelAttribute(): string
    {
        $map = config('surat.status_label', []);
        return $map[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        $map = config('surat.status_badge_class', []);
        return $map[$this->status] ?? 'badge-secondary';
    }

    /**
     * KOREKSI 1: Berkas terkunci jika status DISETUJUI, PENOMORAN, atau SELESAI.
     */
    public function isBerkasLocked(): bool
    {
        return in_array($this->status, ['DISETUJUI', 'PENOMORAN', 'SELESAI']);
    }

    public function areAllBerkasValid(): bool
    {
        if ($this->berkas->isEmpty()) {
            return false;
        }
        return $this->berkas->every(fn($b) => strtoupper($b->status ?? '') === 'VALID');
    }

    /**
     * Cek apakah pengajuan ini termasuk kategori Lembar Persetujuan (Cuti / Aktif / Mutasi)
     */
    public function isLembarPersetujuan(): bool
    {
        $nama = strtolower($this->jenisSurat->nama ?? '');
        return str_contains($nama, 'cuti') || str_contains($nama, 'aktif') || str_contains($nama, 'mutasi') || str_contains($nama, 'keluar');
    }

    /**
     * Dapatkan key jenis template persetujuan ('cuti', 'aktif', 'mutasi')
     */
    public function getJenisPersetujuanKeyAttribute(): ?string
    {
        $nama = strtolower($this->jenisSurat->nama ?? '');
        if (str_contains($nama, 'cuti') && !str_contains($nama, 'setelah')) {
            return 'cuti';
        }
        if (str_contains($nama, 'aktif') || str_contains($nama, 'setelah')) {
            return 'aktif';
        }
        if (str_contains($nama, 'mutasi') || str_contains($nama, 'keluar')) {
            return 'mutasi';
        }
        return null;
    }

    /**
     * URL draf dokumen lembar persetujuan terisi data pengajuan
     */
    public function getDraftPersetujuanUrlAttribute(): ?string
    {
        $key = $this->jenis_persetujuan_key;
        if (!$key) {
            return null;
        }
        $url = route('letter-request.draft', $key);
        $alasan = $this->keperluan ?: $this->keterangan;
        if ($alasan) {
            $url .= '?alasan=' . urlencode($alasan);
        }
        return $url;
    }

    public function getFieldTambahanTerisiAttribute(): array
    {
        $fields = config('surat.field_tambahan', []);
        $terisi = [];
        foreach ($fields as $key => $def) {
            $val = $this->$key;
            if (!empty($val)) {
                if ($def['type'] === 'date' && $val instanceof Carbon) {
                    $terisi[$def['label']] = $val->translatedFormat('j F Y');
                } else {
                    $terisi[$def['label']] = $val;
                }
            }
        }
        return $terisi;
    }
}
