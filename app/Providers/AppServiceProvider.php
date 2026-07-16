<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        // Project ini memakai Bootstrap 5 di seluruh halaman, sedangkan paginator
        // bawaan Laravel default memakai style Tailwind. Tanpa baris ini, tombol
        // pagination akan tampil tidak konsisten/rusak secara visual.
        Paginator::useBootstrapFive();
    }
}
