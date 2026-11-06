<?php

use App\Http\Middleware\EnsureUserRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Kecualikan endpoint API dari proteksi CSRF
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);

        // Middleware multi-bahasa global untuk rute web
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // Daftarkan alias middleware pemeriksaan peran pengguna
        $middleware->alias([
            'role'            => EnsureUserRole::class,
            'admin'           => EnsureUserRole::class,
            'role.auth'       => EnsureUserRole::class,
            'RoleMiddleware'  => \App\Http\Middleware\RoleMiddleware::class,
            'AdminMiddleware' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
