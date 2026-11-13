<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    use HasFactory;

    protected $table = 'jenis_surat';

    protected $guarded = ['id'];

    protected $casts = [
        'urutan' => 'integer',
        'tampilkan_tujuan_surat' => 'boolean',
        'tampilkan_keperluan' => 'boolean',
        'aktif' => 'boolean',
        'is_active' => 'boolean',
        'butuh_persetujuan' => 'boolean',
        'approval_dosen_pa' => 'boolean',
        'approval_kajur' => 'boolean',
        'approval_dekan' => 'boolean',
    ];

    public function requiresApproval(): bool
    {
        return (bool) ($this->butuh_persetujuan || in_array($this->layout_surat, ['SK_CUTI', 'SK_AKTIF', 'SK_MUTASI']));
    }

    public function setAktifAttribute($value): void
    {
        $bool = (bool) $value;
        $this->attributes['aktif'] = $bool;
        $this->attributes['is_active'] = $bool;
    }

    public function setIsActiveAttribute($value): void
    {
        $bool = (bool) $value;
        $this->attributes['aktif'] = $bool;
        $this->attributes['is_active'] = $bool;
    }

    public function getApprovalStepsListAttribute(): array
    {
        if (!empty($this->alur_persetujuan)) {
            $decoded = json_decode($this->alur_persetujuan, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        $steps = [];
        if ($this->approval_dosen_pa) $steps[] = 'dosen_pa';
        if ($this->approval_kajur)    $steps[] = 'kajur';
        if ($this->approval_dekan)    $steps[] = 'dekan';
        return $steps ?: ['dosen_pa', 'kajur', 'dekan'];
    }

    public function getNamaAttribute($value): string
    {
        return $value ?: ($this->attributes['nama_jenis'] ?? '');
    }

    public function setNamaAttribute($value): void
    {
        $this->attributes['nama'] = $value;
        $this->attributes['nama_jenis'] = $value;
        if (empty($this->attributes['kode_jenis'])) {
            $this->attributes['kode_jenis'] = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $value), 0, 10));
        }
    }

    public function persyaratanBerkas()
    {
        return $this->hasMany(PersyaratanBerkas::class, 'jenis_surat_id')->orderBy('urutan');
    }

    public function persyaratan()
    {
        return $this->persyaratanBerkas();
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'jenis_surat_id');
    }

    public function getFieldRelevanListAttribute(): array
    {
        if (!$this->field_relevan) {
            return [];
        }
        $fields = config('surat.field_tambahan', []);
        return array_values(array_filter(
            array_map('trim', explode(',', $this->field_relevan)),
            fn($k) => isset($fields[$k])
        ));
    }

    public function getOpsiKeperluanListAttribute(): array
    {
        if (!$this->opsi_keperluan) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $this->opsi_keperluan))));
    }

    public function isKelompok(): bool
    {
        return strtoupper($this->kategori ?? 'PERORANGAN') === 'KELOMPOK';
    }

    public function butuhBiodataLengkap(): bool
    {
        return in_array($this->layout_surat, config('surat.layout_butuh_biodata', ['BEASISWA', 'KETERANGAN_LULUS']));
    }

    public function getKopNamaLinesAttribute(): array
    {
        $val = $this->kop_nama ?: (Pengaturan::get('kop_nama_kampus') ?: config('surat.kop_default.nama'));
        return array_values(array_filter(array_map('trim', explode("\n", (string)$val))));
    }

    public function getKopAlamatLinesAttribute(): array
    {
        $val = $this->kop_alamat ?: (Pengaturan::get('kop_alamat_kampus') ?: config('surat.kop_default.alamat'));
        return array_values(array_filter(array_map('trim', explode("\n", (string)$val))));
    }

    public function getTembusanLinesAttribute(): array
    {
        if (empty($this->tembusan)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode("\n", (string)$this->tembusan))));
    }
}