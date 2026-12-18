<?php

namespace App\Providers;

use App\Support\FestiveSeason;
use Illuminate\Database\Events\ConnectionEstablished;
use Illuminate\Support\Facades\Event;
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

        // Local SQLite databases lack MySQL's md5() and concat(), which the shop's daily shuffle uses.
        Event::listen(ConnectionEstablished::class, function (ConnectionEstablished $event) {
            if ($event->connection->getDriverName() !== 'sqlite') {
                return;
            }

            $pdo = $event->connection->getPdo();
            $pdo->sqliteCreateFunction('md5', fn ($value) => md5((string) $value), 1);
            $pdo->sqliteCreateFunction('concat', fn (...$parts) => implode('', $parts), -1);
        });
    }
}
