<?php

namespace App\Helpers\Api;

use App\Enums\AttributeEnum;
use App\Helpers\Constants\FilterType;
use App\Http\Resources\Category\BreadcrumbsCategoryResource;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\SeoFilterCategory;
use App\Models\Url;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Вспомогательные методы для работы с Каталогом
 */
class CatalogHelper
{
    /**
     * Формирует окончательный построитель запроса для товаров категории на данных из запроса.
     * @param Category $category
     * @param array|null $pick
     * @param array $additional
     * @return Builder
     */
    static public function getCategoryProductsQuery(Category $category, array $pick = null, array $additional = []): Builder
    {
        $invertPick = $additional['invertPick'] ?? false;
        $productPick = $pick['products']['pick'] ?? null;

        $productCategoryIds = $category
            ->descendants()
            ->where('active', true)
            ->pluck('id')
            ->push($category->id)->unique();

//        return CheckPick::product(
//            Product::query()->where('active', true)
//                ->whereHas('categories', function ($query) use ($productCategoryIds) {
//                    $query->whereIn('id', $productCategoryIds);
//                }),
//            $productPick,
//            $invertPick
//        );

        return Product::query()->where('active', true)
            ->whereHas('categories', function ($query) use ($productCategoryIds) {
                $query->whereIn('id', $productCategoryIds);
            })
            ->with([
                'categories',
                'isNew',
                'isHit',
                'favoriteForUsers',
                'color',
                'color.attributeValue',
                'discountPrices',
                'salePrice',
                'images',
                'url'
            ]);
    }


    /**
     * Формирует хлебные крошки для сущностей каталога: категория, товар, страница фильтра
     * @param int $categoryId
     * @param string|null $url
     * @param bool $isFilter
     * @return AnonymousResourceCollection|array
     */
    public static function breadcrumbs(
        int    $categoryId,
        string $url = null,
        bool   $isFilter = false
    ): AnonymousResourceCollection|array
    {
        if ($url === null) {
            if ($isFilter) {
                $url = optional(SeoFilterCategory::find($categoryId)->url)->url;
            } else {
                $url = optional(Category::find($categoryId)->url)->url;
            }
        }

        if ($url === null)
            return [];


        $seoUrls = explode('/', $url);

        array_pop($seoUrls);

        $breadcrumbs = [];

        foreach ($seoUrls as $seoUrl) {
            $breadcrumbs[] = Category::where('seo_url', $seoUrl)->select(['id', 'name', 'seo_url'])->first();
        }

        return BreadcrumbsCategoryResource::collection($breadcrumbs);
    }


    /**
     * Устанавливает направление сортировки товаров в построителе запроса
     * @param $queryBuilder
     * @param string $orderBy
     * @return mixed
     */
    static public function setOrderBy($queryBuilder, string $orderBy): mixed
    {
        return match ($orderBy) {
            'new' => $queryBuilder
                ->leftJoin('product_attributes', function ($join) {
                    $join->on('product_attributes.product_id', '=', 'products_products.id')
                        ->where('product_attributes.attribute_id', '=', AttributeEnum::NEW->id());
                })
                ->orderBy('product_attributes.value_id'),

            'popular' => $queryBuilder
                ->leftJoin('product_attributes', function ($join) {
                    $join->on('product_attributes.product_id', '=', 'products_products.id')
                        ->where('product_attributes.attribute_id', '=', AttributeEnum::HIT->id());
                })
                ->orderBy('product_attributes.value_id'),

            'cheap' => $queryBuilder->orderBy('base_price'),

            'expensive' => $queryBuilder->orderByDesc('base_price'),

            default => $queryBuilder,
        };
    }


    /**
     * Формирует блок с фильтрами для категории или страницы SEO фильтра
     * @param Collection $products
     * @param Request $request
     * @return array
     */
    public static function getCategoryFilters(Collection $products, Request $request): array
    {
        $returnData = [];

        $productsFilter = $request->input('query.productsFilter');

        // переключатель со скидкой
        $withSale = $productsFilter[FilterType::SWITCH][config('constants.filter.sale_name')] ?? false;
        $returnData[] = [
            'type' => FilterType::SWITCH,
            'title' => config('constants.filter.sale_title'),
            'name' => config('constants.filter.sale_name'),
            'values' => $withSale,
        ];


        // фильтр по цене
        $productPrices = $products->pluck('base_price')->toArray();

        if (!empty($productPrices)) {
            $basePriceValues = [
                'maxValue' => max($productPrices),
                'minValue' => min($productPrices),
            ];

            if (isset($productsFilter[FilterType::RANGE][config('constants.filter.price_name')])) {
                $basePriceValues['fromDefault'] = $productsFilter[FilterType::RANGE][config('constants.filter.price_name')][0] ?? null;

                if ($basePriceValues['fromDefault'] and $basePriceValues['fromDefault'] > $basePriceValues['maxValue']) {
                    $basePriceValues['fromDefault'] = $basePriceValues['maxValue'];
                }

                $basePriceValues['uptoDefault'] = $productsFilter[FilterType::RANGE][config('constants.filter.price_name')][1] ?? null;

                if ($basePriceValues['uptoDefault'] and $basePriceValues['uptoDefault'] > $basePriceValues['maxValue']) {
                    $basePriceValues['uptoDefault'] = $basePriceValues['maxValue'];
                }
            }

            $returnData[] = [
                'type' => FilterType::RANGE,
                'title' => config('constants.filter.price_title'),
                'name' => config('constants.filter.price_name'),
                'values' => $basePriceValues
            ];

            unset($basePriceValues);
        }


        // фильтр по свойствам
        $productIds = $products->pluck('mysklad_uuid')->toArray();

        if (!empty($productIds)) {
            $attributes = Attribute::whereHas('products', function ($prodQuery) use ($productIds) {
                $prodQuery->whereIn('mysklad_uuid', $productIds);
            })
                ->where('filterable', true)
                ->where('active', true)
                ->with('values')
                ->get();

            foreach ($attributes as $attribute) {
                $values = [];

                $attributeArr = AttributeValue::whereHas('filterAttributes', function ($query) use ($attribute) {
                    $query->where('mysklad_uuid', $attribute->mysklad_uuid);
                })->whereHas('products', function ($prodQuery) use ($productIds) {
                    $prodQuery->whereIn('mysklad_uuid', $productIds);
                })->pluck('value')->toArray();

                if ($attribute->filter_type === FilterType::CHECKBOX) {
                    if (isset($productsFilter[$attribute->filter_type])) {
                        if (isset($productsFilter[$attribute->filter_type][$attribute->name])) {
                            foreach ($attributeArr as $item) {
                                if (in_array($item, $productsFilter[$attribute->filter_type][$attribute->name])) {
                                    $values[] = ['value' => $item, 'checked' => true];
                                } else {
                                    $values[] = ['value' => $item, 'checked' => false];
                                }
                            }
                        }
                    } else {
                        foreach ($attributeArr as $item) {
                            $values[] = ['value' => $item, 'checked' => false];
                        }
                    }
                }

                if ($attribute->filter_type === FilterType::RADIO) {
                    if (isset($productsFilter[$attribute->filter_type])) {
                        if (isset($productsFilter[$attribute->filter_type][$attribute->name])) {
                            foreach ($attributeArr as $item) {
                                if ($item == $productsFilter[$attribute->filter_type][$attribute->name]) {
                                    $values[] = ['value' => $item, 'checked' => true];
                                } else {
                                    $values[] = ['value' => $item, 'checked' => false];
                                }
                            }
                        }
                    } else {
                        foreach ($attributeArr as $item) {
                            $values[] = ['value' => $item, 'checked' => false];
                        }
                    }
                }

                if ($attribute->filter_type === FilterType::RANGE) {
                    $values['maxValue'] = max($attributeArr);

                    if (isset($productsFilter[$attribute->filter_type][$attribute->name])) {
                        $values['fromDefault'] = $productsFilter[$attribute->filter_type][$attribute->name][0] ?? null;
                        $values['uptoDefault'] = $productsFilter[$attribute->filter_type][$attribute->name][1] ?? null;
                    }
                }

                if ($attribute->filter_type === FilterType::SWITCH) {
                    $values = $productsFilter[FilterType::SWITCH][$attribute->name] ?? false;
                }

                $returnData[] = [
                    'type' => $attribute->filter_type,
                    'title' => $attribute->name,
                    'values' => $values,
                ];
            }
        }

        return $returnData;
    }


    /**
     * Получить id категории, товара или seo-фильтра по его url
     * @param string $chainUrl
     * @return int|null
     */
    static public function getIdByUrl(string $chainUrl): ?int
    {
        $url = Url::where('url', $chainUrl)->first();
        if ($url)
            return optional($url->urlable)->id;

        return null;
    }


    /**
     * Применяет настройки фильтра к построителю запроса Eloquent\Builder.
     * Возвращает модель Eloquent\Builder с примененными настройками фильтра
     * @param $query
     * @param array|null $filter
     * @return mixed
     */
    static public function filter($query, array $filter = null): mixed
    {
        if ($filter === null)
            return $query;

        $productsQuery = $query;

        foreach ($filter as $filterType => $filterItem) {
            switch ($filterType) {
                case FilterType::RADIO:
                    foreach ($filterItem as $propertyName => $propertyValue) {
                        $productsQuery = $productsQuery->where(function ($query) use ($propertyName, $propertyValue) {
                            $query
                                ->whereRelation('productAttributes.attribute', 'name', $propertyName)
                                ->whereRelation('productAttributes.attributeValue', 'value', $propertyValue);
                        });
                    }
                    break;
                case FilterType::CHECKBOX:
                    foreach ($filterItem as $propertyName => $propertyValues) {
                        $productsQuery = $productsQuery->where(function ($query) use ($propertyName, $propertyValues) {
                            foreach ($propertyValues as $propertyValue) {
                                $query
                                    ->orWhere(function ($query) use ($propertyName, $propertyValue) {
                                        $query
                                            ->whereRelation('productAttributes.attribute', 'name', $propertyName)
                                            ->whereRelation('productAttributes.attributeValue', 'value', $propertyValue);
                                    }
                                    );
                            }
                        });
                    }
                    break;
                case FilterType::RANGE:
                    foreach ($filterItem as $propertyName => $propertyValues) {
                        if ($propertyName === config('constants.filter.price_name')) {
                            $productsQuery = $productsQuery
                                ->where(function ($query) use ($propertyValues) {
                                    $query
                                        ->where('base_price', '>=', $propertyValues[0])
                                        ->where('base_price', '<=', $propertyValues[1]);
                                });
                        } else {
                            $productsQuery = $productsQuery
                                ->where(function ($query) use ($propertyName, $propertyValues) {
                                    $query
                                        ->whereRelation('productAttributes.attribute', 'name', $propertyName)
                                        ->whereRelation('productAttributes.attributeValue', 'value', '>', $propertyValues[0])
                                        ->whereRelation('productAttributes.attributeValue', 'value', '<', $propertyValues[1]);
                                });
                        }
                    }
                    break;
                case FilterType::SWITCH:
                    foreach ($filterItem as $propertyName => $propertyValue) {
                        if ($propertyValue === true) {
                            $productsQuery = $productsQuery->has($propertyName);
                        } else {
                            $productsQuery = $productsQuery->doesntHave($propertyName);
                        }
                    }
                    break;
            }
        }

        return $productsQuery;
    }


    /**
     * Получает количество товара в корзине
     * @param int $productId
     * @param int $userId
     * @return int
     */
    public static function countProductInCart(int $productId, int $userId): int
    {
        return (optional(
            Cart::where('product_id', $productId)
                ->where('user_id', $userId)
                ->where('ordered', false)
                ->first()
        )->quantity) ?? 0;
    }


    /**
     * Получает для товара значение атрибута Артикул
     * @param int $productId
     * @return string|null
     */
    public static function getProductArticle(int $productId): ?string
    {
        $attribute = ProductAttribute::where('product_id', $productId)
            ->where('attribute_id', AttributeEnum::ARTICLE->id())
            ->with('attributeValue')
            ->first();

        return $attribute?->attributeValue->value;
    }


    /**
     * Получает для товара значение атрибута Единица измерения
     * @param $productId
     * @return string|null
     */
    public static function getProductMeasure($productId): ?string
    {
        $attribute = ProductAttribute::where('product_id', $productId)
            ->where('attribute_id', AttributeEnum::MEASURE->id())
            ->with('attributeValue')
            ->first();

        return $attribute?->attributeValue->value;
    }


    /**
     * Подсчитывает количество товаров в категории с учетом дочерних категорий
     * @param Category $category
     * @return int
     */
    public static function getProductsCount(Category $category): int
    {
        $productsCount = $category->products_count;

        $descendants = $category->descendants()->withCount('products')->get();

        foreach ($descendants as $category) {
            $productsCount += $category->products_count;
        }

        return $productsCount ?? 0;
    }
}
