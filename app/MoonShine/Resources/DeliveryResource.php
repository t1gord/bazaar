<?php

namespace App\MoonShine\Resources;

use App\Models\Delivery;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\ID;
use MoonShine\Fields\Image;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;

class DeliveryResource extends Resource
{
	public static string $model = Delivery::class;

	public static string $title = 'Типы доставки';

    public string $titleField = 'name';

    public static array $activeActions = ['show', 'edit'];

	public function fields(): array
	{
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Название', 'name')
                        ->required()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('Название', 'title', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/delivery-resource/'
                            . $item->id . '/edit">' . $item->title . '</a>';
                    })
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnForm(),

                    Text::make('Информация', 'info')
                        ->nullable(),
                    Image::make('Логотип', 'logo')
                        ->dir('/images/logos')
                        ->disk(config('app.imagesDisk'))
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg'])
                        ->removable(),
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
        return ['id', 'title'];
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
