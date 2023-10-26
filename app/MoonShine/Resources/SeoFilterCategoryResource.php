<?php

namespace App\MoonShine\Resources;

use App\Models\SeoFilterCategory;
use App\MoonShine\Fields\SeoFilter;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Slug;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use Illuminate\Contracts\Database\Eloquent\Builder;


class SeoFilterCategoryResource extends Resource
{
    public static string $model = SeoFilterCategory::class;

    public static string $title = 'Seo фильтры';

    public string $titleField = 'name';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Заголовок', 'name')
                        ->required()
                        ->sortable()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('Заголовок', 'name', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/seo-filter-category-resource/'
                            . $item->id . '/edit">' . $item->name . '</a>';
                    })
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnForm(),
                    Slug::make('Псевдоним для url', 'seo_url')
                        ->from('name')
                        ->unique()
                        ->sortable(),
                    SwitchBoolean::make('Активность', 'active')
                        ->default(true)
                        ->sortable(),
                    Textarea::make('Описание для страницы фильтра', 'description')
                        ->hideOnIndex(),
                ]),
                Tab::make('Настройки фильтра', [
                    NoInput::make('')
                    ->customView('admin.fields.seo_filter_instruction'),
                    BelongsTo::make('Категория', 'category', fn($item) => (($item->id) ?? '') . ". " . (($item->name) ?? ''))
                        ->nullable()
                        ->searchable(),
                    SeoFilter::make('Настройки фильтра', 'filter')
                        ->keyValue('Свойство', 'Значение')
                        ->hideOnIndex()
                        ->removable(),
                ]),
                Tab::make('Настройки меню', [
                    SwitchBoolean::make('Показывать в меню', 'show_in_menu')
                        ->default(false)
                        ->sortable(),
                    BelongsTo::make('Тип свойства', 'menuAttribute', fn($item) => ($item->name) ?? '-')
                        ->nullable()
                        ->valuesQuery(fn(Builder $query) => $query->where('filterable', true)),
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
        return ['id', 'name', 'seo_url'];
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
