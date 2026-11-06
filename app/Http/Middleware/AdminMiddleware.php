<?php

namespace App\Http\Middleware;

/**
 * AdminMiddleware — Alias untuk EnsureUserRole agar kompatibel dengan otorisasi staf / admin.
 */
class AdminMiddleware extends EnsureUserRole
{
}

