<?php

namespace App\Providers;

use App\Support\FestiveSeason;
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
        // Shared with every view so layouts and pages (home, shop, product) can add festive touches.
        $festive = FestiveSeason::context();
        View::share('festive', $festive);
        View::share('isChristmasSeason', $festive !== null);
    }
}
