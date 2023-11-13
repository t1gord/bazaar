<?php

namespace App\Console;

use App\Actions\DeleteAloneMedias;
use App\Actions\DeleteNotActiveProducts;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Полная синхронизация с МойСклад (с картинками)
        $schedule->call(function () {

            \Artisan::call('products:deactivate');
            \Artisan::call('moysklad:sync-full');

            DeleteNotActiveProducts::handle();
            DeleteAloneMedias::handle();

        })->dailyAt('1:00');

        // Не полная синхронизация с МойСклад (без картинок)
        $schedule->command('moysklad:sync')->everySixHours();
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
