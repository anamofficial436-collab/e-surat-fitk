<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Portal Akademik (Pustikom) — Driver Pemilih CredentialChecker
    |--------------------------------------------------------------------------
    | Isi PORTAL_AKADEMIK_URL di .env untuk mengaktifkan integrasi API Pustikom.
    | Biarkan kosong (default) untuk menggunakan database lokal (fallback).
    */
    'portal_akademik' => [
        'driver' => env('PORTAL_AKADEMIK_DRIVER', 'stub'),
        'url'    => env('PORTAL_AKADEMIK_URL', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Bridge API Portal Akademik (Autentikasi SSO via NIM)
    |--------------------------------------------------------------------------
    | Konfigurasi endpoint dan token untuk integrasi SSO Bridge API Pustikom.
    |
    | BRIDGE_API_URL    : URL dasar endpoint API (cth: https://api.kampus.ac.id/v2)
    | BRIDGE_API_TOKEN  : Bearer token / API key yang diberikan oleh Pustikom
    | BRIDGE_API_ENABLED: Set ke 'true' untuk mengaktifkan live API call (default false/stub)
    |
    | PENTING: Jangan hardcode nilai di sini — selalu gunakan variabel .env.
    | Panduan pengisian .env terlampir di bagian bawah file .env.example
    */
    'bridge_api' => [
        'enabled'  => env('BRIDGE_API_ENABLED', false),
        'url'      => env('BRIDGE_API_URL', ''),
        'token'    => env('BRIDGE_API_TOKEN', ''),
        'timeout'  => (int) env('BRIDGE_API_TIMEOUT', 8),
    ],

    /*
    |--------------------------------------------------------------------------
    | API Ketua Jurusan (Kajur) — Struktur Penampung / Stub Kondisional
    |--------------------------------------------------------------------------
    | Saat ini API Kajur belum tersedia sehingga sistem berjalan dalam mode
    | stub/placeholder kondisional yang aman tanpa runtime error.
    */
    'kajur_api' => [
        'enabled'  => env('KAJUR_API_ENABLED', false),
        'url'      => env('KAJUR_API_URL', ''),
        'token'    => env('KAJUR_API_TOKEN', ''),
        'timeout'  => (int) env('KAJUR_API_TIMEOUT', 5),
    ],

];
