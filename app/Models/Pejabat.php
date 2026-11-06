<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pejabat extends Model
{
    use HasFactory;

    protected $table = 'pejabat';

    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'pangkat',
        'alamat',
        'email',
        'kode',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function getPangkatGolonganAttribute(): ?string
    {
        return $this->pangkat;
    }

    public function getIsActiveAttribute(): bool
    {
        return (bool)$this->aktif;
    }
}
