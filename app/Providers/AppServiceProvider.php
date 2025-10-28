<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// (Langkah ke-2) Tambahkan ini:
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function ($user, $ability) { // (Langkah ke-2) Tambahkan ini
            return $user->hasRole('Super Admin') ? true : null;
        });Paginator::useBootstrapFive();
    }
}
