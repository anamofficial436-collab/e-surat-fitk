<?php

namespace App\Contracts\Auth;

use App\Models\User;

/**
 * Kontrak (Interface) untuk layanan pemeriksaan kredensial login.
 * Mendukung identifier berupa NIM, NIP, atau Email.
 */
interface CredentialCheckerContract
{
    /**
     * Periksa kredensial pengguna dan kembalikan User jika valid.
     *
     * @param  string  $identifier  NIM
     * @param  string  $password
     * @return User|null
     */
    public function check(string $identifier, string $password): ?User;

    /**
     * Periksa via Portal Akademik eksternal (API Stub).
     *
     * @param  string  $identifier
     * @param  string  $password
     * @return User|null
     */
    public function checkPortalAkademik(string $identifier, string $password): ?User;

    /**
     * Periksa via database lokal (fallback).
     *
     * @param  string  $identifier
     * @param  string  $password
     * @return User|null
     */
    public function checkLocalDatabase(string $identifier, string $password): ?User;
}
