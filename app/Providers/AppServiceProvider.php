<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Tautan halaman mengikuti gaya Bootstrap 5 yang dipakai layout.
        Paginator::useBootstrapFive();
    }
}
