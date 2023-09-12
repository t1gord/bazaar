<?php

namespace App\MoonShine\Resources;

use App\MoonShine\Fields\BazaarImage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Delivery;

use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Image;
use MoonShine\Fields\Slug;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class DeliveryResource extends Resource
{
	public static string $model = Delivery::class;

	public static string $title = 'Типы доставки';

    public string $titleField = 'name';

	public function fields(): array
	{
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Название', 'name')
                        ->required(),
                    Text::make('Информация', 'info')
                        ->nullable(),
                    Image::make('Логотип', 'logo')
                        ->dir('/images/logos')
                        ->disk('public')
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
