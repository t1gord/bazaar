<?php

namespace App\MoonShine\Resources;

use App\Models\SliderMain;
use Illuminate\Database\Eloquent\Model;

use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class SliderMainResource extends Resource
{
    public static string $model = SliderMain::class;

    public static string $title = 'Слайдеры на главной';

    public string $titleField = 'header';

    public static string $orderType = 'ASC';

    protected string $routeAfterSave = 'show';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()
                        ->sortable(),
                    Text::make('Заголовок', 'header')
                        ->required()
                ])
            ]),
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function search(): array
    {
        return ['id'];
    }

    public function filters(): array
    {
        return [];
    }

    public function actions(): array
    {
        return [
            FiltersAction::make(trans('moonshine::ui.filters')),
        ];
    }
}
