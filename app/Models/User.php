<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User — pengelolaan akun, peran, dan relasi profil.
 * Kolom `role` di tabel: enum('admin','mahasiswa') — method helper melakukan strtoupper()
 * agar kompatibel dengan middleware EnsureUserRole yang membandingkan huruf kapital.
 */
#[Fillable(['name', 'email', 'password', 'role', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ------------------------------------------------------------------
    // Relasi
    // ------------------------------------------------------------------

    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'user_id');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id');
    }

    // ------------------------------------------------------------------
    // Helper Peran — perbandingan strtoupper agar aman untuk nilai 'admin'
    // maupun 'ADMIN' yang tersimpan di DB.
    // ------------------------------------------------------------------

    public function isMahasiswa(): bool
    {
        return strtoupper($this->role) === 'MAHASISWA';
    }

    public function isAdmin(): bool
    {
        $role = strtoupper($this->role);
        return in_array($role, ['ADMIN', 'SUPERADMIN', 'TU']);
    }

    /**
     * Super Admin: Admin dengan flag is_super_admin atau peran 'superadmin'.
     */
    public function isSuperAdmin(): bool
    {
        if (strtoupper($this->role) === 'SUPERADMIN') {
            return true;
        }

        if (!$this->isAdmin()) {
            return false;
        }

        return (bool) ($this->admin?->is_super_admin ?? false);
    }

    // ------------------------------------------------------------------
    // Accessor Nama — fallback ke email jika tidak ada relasi profil.
    // ------------------------------------------------------------------

    public function getNamaAttribute()
    {
        if (method_exists($this, 'isMahasiswa') && $this->isMahasiswa() && $this->mahasiswa) {
            return $this->mahasiswa->nama_lengkap ?? ($this->attributes['name'] ?? '');
        }

        return $this->attributes['name'] ?? ($this->attributes['nama'] ?? '');
    }

    /**
     * Alias 'nama' → 'name' untuk kompatibilitas accessor profil.
     */
    public function getNameAttribute(): string
    {
        return $this->nama;
    }

    // ------------------------------------------------------------------
    // Avatar URL
    // ------------------------------------------------------------------

    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar) {
            return asset('storage/avatars/' . $this->avatar);
        }

        return null;
    }
}
