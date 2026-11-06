<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admin';

    protected $fillable = [
        'user_id',
        'nama',
        'jabatan',
        'is_super_admin',
    ];

    protected $casts = [
        'is_super_admin' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function revisi()
    {
        return $this->hasMany(Revisi::class, 'admin_id');
    }

    public function surat()
    {
        return $this->hasMany(Surat::class, 'pejabat_id');
    }
}
