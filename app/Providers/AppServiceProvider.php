<?php

namespace App\Providers;

use App\Models\Jenazah;
use App\Models\LahanMakam;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        Paginator::defaultView('vendor.pagination.simakam');
        Paginator::defaultSimpleView('vendor.pagination.simakam');

        View::composer('layouts.app', function ($view): void {
            $totalLahan = LahanMakam::count();
            $terisi = LahanMakam::where('status', LahanMakam::STATUS_TERISI)->count();
            $dipesan = LahanMakam::where('status', LahanMakam::STATUS_DIPESAN)->count();
            $kosong = max(0, $totalLahan - $terisi - $dipesan);
            $persenTerisi = $totalLahan > 0 ? (int) round($terisi / $totalLahan * 100) : 0;
            $jmlMenunggu = Jenazah::where('status_pendaftaran', Jenazah::MENUNGGU)->count();

            $view->with([
                'sidebarTotalLahan' => $totalLahan,
                'sidebarTerisi' => $terisi,
                'sidebarKosong' => $kosong,
                'sidebarPersenTerisi' => $persenTerisi,
                'sidebarMenunggu' => $jmlMenunggu,
            ]);
        });
    }
}
