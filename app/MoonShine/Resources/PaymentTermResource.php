<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\PaymentTerm;

use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class PaymentTermResource extends Resource
{
	public static string $model = PaymentTerm::class;

	public static string $title = 'Условия Оплаты';

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            Text::make('Название', 'title')
                ->required()
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Название', 'title', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/payment-term-resource/'
                    . $item->id . '/edit">' . $item->title . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),
            Text::make('Подзаголовок', 'subtitle'),

            Textarea::make('Описание', 'text')
                ->hideOnIndex(),
            SwitchBoolean::make('Обратите внимание','attention')
                ->default(false)
                ->autoUpdate(false),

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
