<?php

namespace App\MoonShine\Resources;

use App\Models\MainSlider;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Image;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class MainSliderResource extends Resource
{
    public static string $model = MainSlider::class;

    public static string $title = 'Слайдеры для главной';

    public string $titleField = 'header';

    public static string $orderType = 'ASC';

    protected string $routeAfterSave = 'index';

    public function fields(): array
    {
        return [
            ID::make()
                ->sortable(),
            Text::make('Заголовок', 'header')
                ->required()
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Заголовок', 'header', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/main-slider-resource/'
                    . $item->id . '/edit">' . $item->header . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),
            Text::make('Тег', 'subheader'),
            Image::make('Слайд для десктопа', 'image')
                ->dir('/images/slider')
                ->disk(config('app.imagesDisk'))
                ->allowedExtensions(['jpg', 'gif', 'png', 'webp'])
                ->removable(),
            Image::make('Слайд для мобильной версии', 'image_mobile')
                ->dir('/images/slider')
                ->disk(config('app.imagesDisk'))
                ->allowedExtensions(['jpg', 'gif', 'png', 'webp'])
                ->removable(),
            Text::make('Ссылка', 'link'),
            BelongsTo::make('Промо-блок', 'promoBlock', 'title')
                ->nullable()
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function search(): array
    {
        return ['id', 'header'];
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
