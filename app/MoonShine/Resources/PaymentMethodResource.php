<?php

namespace App\MoonShine\Resources;

use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\ID;
use MoonShine\Fields\Image;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;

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
                ->required()
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Название', 'name', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/payment-method-resource/'
                    . $item->id . '/edit">' . $item->name . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),
            Text::make('Подзаголовок', 'subtitle')
                ->hideOnIndex(),
            Textarea::make('Описание', 'description')
                ->hideOnIndex(),
            Image::make('Логотип', 'logo')
                ->dir('/images/logos')
                ->disk(config('app.imagesDisk'))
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
