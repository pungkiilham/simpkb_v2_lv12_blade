<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use App\View\Composers\MenuComposer;
use App\Models\Kendaraan;
use App\Models\Pendaftaran;
use App\Models\Pengujian;
use App\Models\Queue;
use App\Observers\ActivityAuditObserver;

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
        // Digunakan di Blade: @menuPrivilege(15, 'export') ... @endmenuPrivilege
        // Contoh menu 15 adalah Rekom, sehingga tombol export/cetak hanya muncul
        // jika checkbox Export pada role pengguna aktif.
        Blade::if('menuPrivilege', function ($menuId, string $privilege) {
            return Auth::check() && Auth::user()->hasMenuPrivilege($menuId, $privilege);
        });

        // Register view composer untuk sidebar menu
        View::composer('layouts.sidebar', MenuComposer::class);

        // Audit log otomatis untuk operasi CRUD data utama.
        Kendaraan::observe(ActivityAuditObserver::class);
        Pendaftaran::observe(ActivityAuditObserver::class);
        Pengujian::observe(ActivityAuditObserver::class);
        Queue::observe(ActivityAuditObserver::class);
    }
}
