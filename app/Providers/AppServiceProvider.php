<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\MasterTahunAjaran;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { }

    public function boot(): void
    {
        // Berbagi data Tahun Ajaran Aktif ke SEMUA halaman view blade secara otomatis
        if (Schema::hasTable('master_tahun_ajarans')) {
            View::composer('*', function ($view) {
                $taAktif = MasterTahunAjaran::where('status_aktif', 'Aktif')->first();
                $view->with('taAktif', $taAktif);
            });
        }
        View::composer('*', function ($view) {
            $taAktif = MasterTahunAjaran::where('status_aktif', 1)->first();
            $view->with('taAktif', $taAktif);
        });
    }
}