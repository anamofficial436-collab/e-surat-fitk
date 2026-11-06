<?php

namespace App\Providers;

use App\Contracts\Auth\CredentialCheckerContract;
use App\Services\Auth\CredentialChecker;
use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     * Mengikat kontrak CredentialCheckerContract ke implementasi CredentialChecker.
     */
    public function register(): void
    {
        $this->app->bind(CredentialCheckerContract::class, CredentialChecker::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');
    }
}
