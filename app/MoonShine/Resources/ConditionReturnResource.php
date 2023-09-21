<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\ConditionReturn;

use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class ConditionReturnResource extends Resource
{
	public static string $model = ConditionReturn::class;

	public static string $title = 'Условия возврата';

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            Textarea::make('Первый блок ', 'first'),
            Text::make('Ссылка', 'link'),
            Textarea::make('Второй блок', 'second'),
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
