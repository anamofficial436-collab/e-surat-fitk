<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $allowedLocales = ['id', 'en', 'ar'];

        // Cek query parameter ?lang=...
        if ($request->has('lang') && in_array($request->query('lang'), $allowedLocales, true)) {
            $locale = $request->query('lang');
            session(['locale' => $locale]);
            cookie()->queue(cookie('locale', $locale, 60 * 24 * 365));
        } else {
            $locale = session('locale', $request->cookie('locale', config('app.locale', 'id')));
        }

        if (!in_array($locale, $allowedLocales, true)) {
            $locale = 'id';
        }

        App::setLocale($locale);

        return $next($request);
    }
}

