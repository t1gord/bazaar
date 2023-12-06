<?php

namespace App\MoonShine\Resources;

use App\Models\MenuSeoFilterCategory;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\Image;
use MoonShine\Fields\NoInput;
use MoonShine\Resources\Resource;

class MenuSeoFilterCategoryResource extends Resource
{
    public static string $model = MenuSeoFilterCategory::class;

    public static string $title = 'Seo фильтры как категории в меню';

    public string $titleField = 'id';

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Seo фильтр', 'seoFilter', 'name')
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Seo фильтр', 'seoFilter', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/menu-seo-filter-category-resource/'
                    . $item->id . '/edit">' . optional($item->seoFilter)->name . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),
            Image::make('Иконка', 'menu_icon')
                ->dir('/images/catalog')
                ->disk(config('app.imagesDisk'))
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
