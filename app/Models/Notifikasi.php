<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasi';

    protected $guarded = ['id'];

    protected $casts = [
        'is_dibaca' => 'boolean',
    ];

    public function getIsReadAttribute()
    {
        return $this->is_dibaca;
    }

    public function setIsReadAttribute($value)
    {
        $this->attributes['is_dibaca'] = (bool) $value;
    }
}
