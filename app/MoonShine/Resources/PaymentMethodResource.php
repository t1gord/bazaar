<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\PaymentMethod;

use MoonShine\Fields\Image;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class PaymentMethodResource extends Resource
{
    public static string $model = PaymentMethod::class;

    public static string $title = 'Способы оплаты';

    public string $titleField = 'name';

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Название', 'name')
                ->required(),
            Text::make('Подзаголовок', 'subtitle')
                ->hideOnIndex(),
            Textarea::make('Описание', 'description')
                ->hideOnIndex(),
            Image::make('Логотип', 'logo')
                ->dir('/images/logos')
                ->disk('public')
                ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg'])
                ->removable(),
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function search(): array
    {
        return ['id', 'name'];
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
