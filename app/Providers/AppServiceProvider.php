<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
        $this->app->singleton(\Faker\Generator::class, function () {
            return \Faker\Factory::create('ru_RU');
        });

//        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

//        \DB::listen(function ($query) {
//            var_dump([$query->sql, $query->time / 1000 . ' ms']);
//        });
    }
}
