<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $table = 'program_studi';

    protected $fillable = [
        'nama',
        'gelar',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function getNamaResmiAttribute(): string
    {
        return trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $this->nama ?? ''));
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'prodi_id', 'id');
    }
}
