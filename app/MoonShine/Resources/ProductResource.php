<?php

namespace App\MoonShine\Resources;

use App\Models\AttributeValue;
use App\MoonShine\Fields\BazaarImage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

use Illuminate\Database\Eloquent\Builder;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsToMany;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\HasOne;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Slug;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Filters\BelongsToManyFilter;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class ProductResource extends Resource
{
    public static string $model = Product::class;

    public static string $title = 'Товары';

    public string $titleField = 'name';

    public static string $orderType = 'ASC';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()
                        ->sortable(),
                    Text::make('Название', 'name')
                        ->required(),
                    Slug::make('Псевдоним для URL', 'seo_url')
                        ->from('name')
                        ->separator('-')
                        ->unique(),
                    BazaarImage::make('Картинка', 'images')
                        ->dir('/images/product')
                        ->disk('public')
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
//                    SwitchBoolean::make('Распродажа', 'isSale', fn($item) => optional(AttributeValue::where('id', optional($item->isSale)->value_id)->first())->value)
//                        ->onValue('Да')
//                        ->hideOnIndex()
//                        ->nullable(),
                    SwitchBoolean::make('Распродажа', 'isSale')
                        ->onValue('Да')
                        ->hideOnIndex()
                        ->nullable(),
                    HasOne::make('Цена для Распродажи', 'salePrice', 'discount')
                        ->fields([
                            ID::make(),
                            Text::make('Значение', 'discount'),
                        ])
                        ->hideOnIndex()
                        ->nullable(),
                    Textarea::make('Описание', 'description')
                        ->hideOnIndex(),

                    NoInput::make('Свойства товара', 'attributes', function ($item) {
                        foreach ($item->attributes as $productAttribute) {
                            echo "<p><strong>{$productAttribute->attribute->name}:</strong> {$productAttribute->attributeValue->value}</p>";
                        }
                    }
                    )
                        ->hideOnIndex(),
                ]),

                Tab::make('Категория', [
                    BelongsToMany::make('Категория', 'categories')
                        ->tree('parent_id')
                        ->fieldContainer(false),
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
