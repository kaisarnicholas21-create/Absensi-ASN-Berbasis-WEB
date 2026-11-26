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
        // Tampilan pagination bawaan Laravel pake class Tailwind yang gak
        // ikut ke-compile di proyek ini, jadi ikon panahnya jadi
        // gede/berantakan. Makanya pake tampilan sendiri yang sesuai desain
        // aplikasi (lihat resources/views/vendor/pagination/custom.blade.php).
        Paginator::defaultView('vendor.pagination.custom');
        Paginator::defaultSimpleView('vendor.pagination.custom');
    }
}
