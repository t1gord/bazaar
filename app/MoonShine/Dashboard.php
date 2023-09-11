<?php

namespace App\MoonShine;

use App\Models\Order;
use App\Models\User;
use App\MoonShine\Resources\OrderResource;
use Config;
use MoonShine\Dashboard\DashboardBlock;
use MoonShine\Dashboard\DashboardScreen;
use MoonShine\Dashboard\ResourcePreview;
use MoonShine\Dashboard\TextBlock;
use MoonShine\Metrics\DonutChartMetric;
use MoonShine\Metrics\ValueMetric;

class Dashboard extends DashboardScreen
{
    public function blocks(): array
    {
        return [
            DashboardBlock::make([
                TextBlock::make(
                    'Добро пожаловать в ' . config('constants.MOONSHINE_TITLE') . '!',
                    'Это главная страница панели управления сайтом. Разделы панели управления находятся в меню слева.'
                )
            ]),

            DashboardBlock::make([
                ValueMetric::make('Зарегистрированных пользователей')
                    ->columnSpan(6)
                    ->value(User::query()->count())
            ]),

            DashboardBlock::make([
                DonutChartMetric::make('Типы пользователей')
                    ->columnSpan(6)
                    ->values(['Физ.лица' => User::where('type', 0)->count(), 'Юр.лица' => User::where('type', 1)->count()])
            ]),

            DashboardBlock::make([
                ResourcePreview::make(
                    new OrderResource(),
                    'Последние заказы',
                    Order::query()
                        ->latest()
                        ->limit(5)
                )
            ])
        ];
    }
}
