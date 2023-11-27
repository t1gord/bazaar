<?php

namespace App\Console;

use App\Actions\DeleteAloneMediasAction;
use App\Actions\DeleteNotActiveProductsAction;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{

    protected $commands = [

        Commands\SyncFullMoysklad::class,
        Commands\DeactivateProducts::class,
        Commands\ImportCities::class,
        Commands\SyncMoysklad::class,

    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Полная синхронизация с МойСклад (с картинками)
        $schedule->call(function () {

            \Artisan::call('products:deactivate');
            \Artisan::call('moysklad:sync-full');
        })
            ->dailyAt('1:00');


        // удаление неактивных товаров и бесхозных картинок
        $schedule->call(function () {
            DeleteNotActiveProductsAction::handle();
            DeleteAloneMediasAction::handle();
        })
            ->dailyAt('3:00');


        // Пересоздание индекса для поиска
        $schedule->call(function () {
            \Artisan::call('scout:import "App\Models\Product"');
            \Artisan::call('scout:import "App\Models\Category"');
        })
            ->weekly()
            ->mondays();
    }


    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
