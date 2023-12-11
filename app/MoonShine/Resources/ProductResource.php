<?php

namespace App\MoonShine\Resources;

use App\Helpers\Constants\CoreValue;
use App\Models\Product;
use App\MoonShine\Fields\Attributes;
use App\MoonShine\Fields\BazaarImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsToMany;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\HasOne;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Number;
use MoonShine\Fields\Slug;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Filters\BelongsToManyFilter;
use MoonShine\QueryTags\QueryTag;
use MoonShine\Resources\Resource;

class ProductResource extends Resource
{
    public static string $model = Product::class;

    public static string $title = 'Товары';

    public string $titleField = 'name';

    public static string $orderType = 'ASC';

    protected string $routeAfterSave = 'edit';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()
                        ->sortable(),
                    Text::make('Название', 'name')
                        ->required()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('Название', 'name', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/product-resource/'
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
                    BazaarImage::make('Картинка', 'images')
                        ->dir('/images/product')
                        ->disk(config('app.imagesDisk'))
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp'])
                        ->removable()
                        ->multiple(),
                    Text::make('Цена', 'base_price')
                        ->required(),
                    HasOne::make('Оптовая цена', 'optPrice', 'opt_price')
                        ->fields([
                            ID::make(),
                            Text::make('Значение', 'opt_price'),
                            Text::make('Условие', 'condition')
                        ])
                        ->hideOnIndex()
                        ->nullable(),
                    SwitchBoolean::make('Распродажа', 'isSale')
                        ->onValue(CoreValue::Yes)
                        ->nullable(),
                    HasOne::make('Цена для распродажи', 'salePrice')->fields([
                        ID::make(),
                        Number::make('Значение', 'discount'),
                    ])
                        ->removable()
                        ->hideOnIndex(),
                    HasMany::make('Скидки за объем', 'discountPrices')->fields([
                        ID::make(),
                        Text::make('Размер скидки', 'discount')->nullable(),
                        SwitchBoolean::make('Проценты', 'percents')
                            ->default(true)->nullable(),
                        Number::make('Условие', 'condition')->nullable()
                    ])->hideOnIndex(),
                    Textarea::make('Описание', 'description')
                        ->hideOnIndex(),
                    NoInput::make('Свойства товара', 'activeAttributes', function ($item) {
                        echo "<table>
<thead style='border: 1px lightgray dotted'>
<td><b> Свойство</b></td>
<td><b> Значение</b></td>";

                        foreach ($item->activeAttributes as $attribute) {

                            echo "<tr style='border:1px lightgray dotted'>
<td> {$attribute->attribute->name}</td>
<td> {$attribute->attributeValue->value}</td>";
                        }
                        echo "</table>";
                    })
                        ->hideOnIndex(),
                ]),
                Tab::make('Категория', [
                    BelongsToMany::make('Категория', 'categories', 'name')
                        ->tree('parent_id')
                        ->fieldContainer(false)
                        ->inLine(separator: '/', badge: true)
                        ->addLink('link', ''),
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


    public function queryTags(): array
    {
        return[
            QueryTag::make(
                'Со скидкой',
                Product::query()->whereHas('salePrice'),
            )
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
        return [
            BelongsToManyFilter::make('Категории', 'categories', 'name')
                ->customQuery(function (Builder $query, $values) {
                    if (count($values) == 1 && $values[0] == null) {
                        return $query
                            ->leftJoin('products_categories', 'products_products.id', '=', 'products_categories.product_id')
                            ->whereNull('product_id');
                    } else {
                        if (in_array(null, $values)) {
                            return $query
                                ->leftJoin('products_categories', 'products_products.id', '=', 'products_categories.product_id')
                                ->whereIn('category_id', $values)
                                ->orWhereNull('product_id');
                        }
                        return $query
                            ->rightJoin('products_categories', 'products_products.id', '=', 'products_categories.product_id')
                            ->whereIn('category_id', $values);
                    }
                })
                ->nullable()
                ->select()
        ];
    }

    public function actions(): array
    {
        return [
            FiltersAction::make(trans('moonshine::ui.filters')),
        ];
    }
}
