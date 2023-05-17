<?php

namespace App\Providers;

use App\MoonShine\Resources\CategoryResource;
use App\MoonShine\Resources\CityResource;
use App\MoonShine\Resources\ProductResource;
use App\MoonShine\Resources\SliderMainResource;
use Illuminate\Support\ServiceProvider;
use MoonShine\MoonShine;
use MoonShine\Menu\MenuGroup;
use MoonShine\Menu\MenuItem;
use MoonShine\Resources\MoonShineUserResource;
use MoonShine\Resources\MoonShineUserRoleResource;

class MoonShineServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        app(MoonShine::class)->menu([
            MenuGroup::make('moonshine::ui.resource.system', [
                MenuItem::make('moonshine::ui.resource.admins_title', new MoonShineUserResource())
                    ->translatable()
                    ->icon('users'),
                MenuItem::make('moonshine::ui.resource.role_title', new MoonShineUserRoleResource())
                    ->translatable()
                    ->icon('bookmark'),
                MenuItem::make('Категории', new CategoryResource())
                    ->translatable()
                    ->icon('heroicons.folder'),
                MenuItem::make('Товары', new ProductResource())
                    ->translatable()
                    ->icon('heroicons.shopping-cart'),
                MenuItem::make('Города', new CityResource())
                    ->translatable()
                    ->icon('heroicons.map-pin'),
                MenuItem::make('Слайдеры на главной', new SliderMainResource())
                    ->translatable()
                    ->icon('heroicons.map-pin'),
            ])->translatable(),

            MenuItem::make('Documentation', 'https://laravel.com')
                ->badge(fn() => 'Check'),
        ]);
    }
}
