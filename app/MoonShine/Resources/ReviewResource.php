<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Review;

use MoonShine\Fields\Text;
use MoonShine\Fields\TinyMce;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class ReviewResource extends Resource
{
	public static string $model = Review::class;

	public static string $title = 'Отзывы';

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            TinyMce::make('Отзыв', 'review')->hideOnIndex(),
            TinyMce::make('Предложение', 'offer')->hideOnIndex(),
            Text::make('Имя пользователя', 'user_name'),
            Text::make('Телефон', 'phone'),
            Text::make('Email', 'email'),
        ];
	}

	public function rules(Model $item): array
	{
	    return [];
    }

    public function search(): array
    {
        return ['id', 'user_name', 'phone', 'email'];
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
