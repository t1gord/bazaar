<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\PaymentTerm;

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
                ->required(),
            Text::make('Подзаголовок', 'subtitle'),

            Textarea::make('Описание', 'text')
                ->hideOnIndex(),
            SwitchBoolean::make('attention')
                ->hideOnIndex(),

        ];
	}
//    public function trClass(Model $item, int $index): string
//    {
//        if($item->attention === true) {
//            return 'red';
//        }
//
//        return parent::trClass($item, $index);
//    }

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
