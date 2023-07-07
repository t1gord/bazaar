<?php

namespace App\MoonShine\Resources;

use App\Models\MainSlider;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Image;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class MainSliderResource extends Resource
{
    public static string $model = MainSlider::class;

    public static string $title = 'Слайдеры на главной';

    public string $titleField = 'header';

    public static string $orderType = 'ASC';

    protected string $routeAfterSave = 'index';

    public function fields(): array
    {
        return [
            ID::make()
                ->sortable(),
            Text::make('Заголовок', 'header')
                ->required(),
            Text::make('Подзаголовок', 'subheader'),
            Image::make('Слайд', 'image')
                ->dir('/images/catalog')
                ->disk('public')
                ->allowedExtensions(['jpg', 'gif', 'png', 'webp'])
                ->removable(),
            Text::make('Ссылка', 'link'),
            BelongsTo::make('Промо-блок', 'promoBlock', 'title')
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
