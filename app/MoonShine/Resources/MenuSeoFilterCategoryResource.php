<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\MenuSeoFilterCategory;

use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Image;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class MenuSeoFilterCategoryResource extends Resource
{
	public static string $model = MenuSeoFilterCategory::class;

	public static string $title = 'Seo фильтры как категории в меню';

    public string $titleField = 'header';

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            BelongsTo::make('Seo фильтр', 'seoFilter', 'name'),
            Image::make('Иконка', 'menu_icon')
                ->dir('/images/catalog')
                ->disk('public')
                ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg'])
                ->nullable()
                ->removable(),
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
