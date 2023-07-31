<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\SeoFilterCategory;

use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\HasOne;
use MoonShine\Fields\Image;
use MoonShine\Fields\Json;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class SeoFilterCategoryResource extends Resource
{
    public static string $model = SeoFilterCategory::class;

    public static string $title = 'Seo фильтры';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Заголовок', 'name')
                        ->nullable()
                        ->sortable(),
                    Text::make('Псевдоним для url', 'seo_url')
                        ->sortable(),
                    BelongsTo::make('Категория', 'category', fn($item) => (($item->id) ?? '') . ". " . (($item->name) ?? ''))
                        ->nullable()
                        ->hideOnIndex(),
                    Json::make('Настройки фильтра', 'filter')
                        ->keyValue('Свойство', 'Значение')
                        ->hideOnIndex(),
                    SwitchBoolean::make('Активность', 'active')
                        ->default(true)
                        ->sortable(),
                    Text::make('Описание для страницы фильтра', 'description')
                        ->hideOnIndex(),
                ]),

                Tab::make('Настройки меню', [
                    SwitchBoolean::make('Показывать в меню', 'show_in_menu')
                        ->default(false)
                        ->sortable(),
                    BelongsTo::make('Тип свойства', 'menuAttribute', fn($item) => ($item->name) ?? '-')
                        ->hideOnIndex()
                        ->nullable(),
                    Image::make('Иконка в меню', 'menu_icon')
                        ->dir('/images/catalog')
                        ->disk('public')
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg'])
                        ->removable()
                        ->hideOnIndex(),
                ]),

                Tab::make('SEO', [
                    Text::make('Title', 'seo_title')
                        ->hideOnIndex(),
                    Text::make('Description', 'seo_description')
                        ->hideOnIndex(),
                    Text::make('Keywords', 'seo_keywords')
                        ->hideOnIndex(),
                ]),
            ]),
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
