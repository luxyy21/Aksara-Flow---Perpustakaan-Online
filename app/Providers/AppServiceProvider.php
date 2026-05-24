<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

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
    // Cek apakah user lagi buka halaman admin
    if (str_contains(request()->url(), 'admin')) {
        config(['session.cookie' => 'admin_session']);
    } else {
        config(['session.cookie' => 'siswa_session']);
    }
}
}
