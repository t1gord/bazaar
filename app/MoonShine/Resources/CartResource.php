<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cart;

use MoonShine\Fields\HasOne;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class CartResource extends Resource
{
	public static string $model = Cart::class;

	public static string $title = 'Корзины';

    public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            HasOne::make('Товар', 'product', new ProductResource()),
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
