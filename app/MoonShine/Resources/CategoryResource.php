<?php

namespace App\MoonShine\Resources;

use Illuminate\Contracts\Database\Eloquent\Builder;
use App\MoonShine\Fields\BazaarImage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use MoonShine\Decorations\Tabs;
use MoonShine\Decorations\Tab;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\BelongsToMany;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\Image;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Number;
use MoonShine\Fields\Slug;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\QueryTags\QueryTag;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class CategoryResource extends Resource
{
    public static string $model = Category::class;

    public static string $title = 'Категории';

    public string $titleField = 'name';

    public static string $subTitle = 'Управление категориями';

    public static string $orderType = 'ASC';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Название', 'name')
                        ->required()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('Название', 'name', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/category-resource/'
                            . $item->id . '/edit">' . $item->name . '</a>';
                    })
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnForm(),
                    Slug::make('Псевдоним для URL', 'seo_url')
                        ->from('name')
                        ->separator('-')
                        ->unique(),
                    SwitchBoolean::make('Активность', 'active')
                        ->default(true)
                        ->sortable(),
                    Number::make('Сортировка', 'sort'),
                    BazaarImage::make('Картинка', 'images')
                        ->dir('/images/catalog')
                        ->disk(config('app.imagesDisk'))
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp'])
                        ->removable()
                        ->multiple()
                        ->hideOnIndex(),
                    Textarea::make('Описание', 'description')
                        ->hideOnIndex(),
                    BelongsTo::make(
                        'Родительская категория',
                        'parent_id',
                        fn($item) => ($item and optional($item)->active) ? "{$item->id}. {$item->name} ({$item->seo_url})" : "-"
                    )
                        ->nullable()
                        ->searchable(),
                    Image::make('Иконка в меню', 'menu_icon')
                        ->dir('/images/catalog/')
                        ->disk(config('app.imagesDisk'))
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg'])
                        ->nullable()
                        ->removable(),
                    SwitchBoolean::make('Показывать в Популярном Поиска', 'popular'),
                    SwitchBoolean::make('Показывать на Главной', 'show_on_main'),
                ]),

                Tab::make('Свойства категории', [
                    BelongsToMany::make('Свойства категории', 'attributes', 'name')
                        ->valuesQuery(fn(Builder $query) => $query->where('active', true))
                        ->hideOnIndex(),
                ]),

                Tab::make('Скидка категории', [
                    HasMany::make('Скидки за объем', 'discounts')->fields([

                        Text::make('Размер скидки', 'discount')->required(),
                        SwitchBoolean::make('Проценты', 'percents')
                            ->default(true)->nullable(),
                        Number::make('Условие', 'condition')->required()
                    ])->hideOnIndex()->removable()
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

            BelongsToMany::make('Товары', 'products', 'name')
                ->addLink('link', '#')
                ->inLine(separator: "<br>", badge: true)
                ->hideOnIndex()
                ->hideOnCreate()
                ->hideOnUpdate(),
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function search(): array
    {
        return ['id', 'name', 'description', 'seo_title'];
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


    public function queryTags(): array
    {
        return [
            QueryTag::make(
                'Популярные в поиске',
                fn(Builder $query) => $query->where('popular', true)
            ),

            QueryTag::make(
                'Показывать на главной',
                fn(Builder $query) => $query->where('show_on_main', true)
            ),
        ];
    }
}
