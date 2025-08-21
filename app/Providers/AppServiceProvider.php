<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;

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
        if (app()->runningInConsole()) {
            try {
                DB::connection()->getPdo();

                if (rand(1, 10) <= 2) { // 20% intermittent
                    echo "Koneksi intermittent (tidak stabil)";
                } else {
                    echo "Koneksi sukses";
                }
            } catch (\Exception $e) {
                echo "Koneksi gagal: " . $e->getMessage();
            }
        }


    }
}
