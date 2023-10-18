<?php

namespace App\Helpers\Api;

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
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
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
     * @param array|null $additional
     * @return Builder
     */
    static public function getCategoryProductsQuery(Category $category, array $pick = null, array $additional = null): Builder
    {
        $invertPick = $additional['invertPick'] ?? false;
        $productPick = $pick['products']['pick'] ?? false;

        $productCategoryIds = $category
            ->descendants()
            ->where('active', true)
            ->pluck('id')
            ->push($category->id);

        return CheckPick::product(
            Product::whereHas('categories', function ($query) use ($productCategoryIds) {
                $query->whereIn('id', $productCategoryIds);
            }),
            $productPick,
            $invertPick
        );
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
     * @param Builder $queryBuilder
     * @param string $orderBy
     * @return Builder
     */
    static public function setOrderBy(Builder $queryBuilder, string $orderBy): Builder
    {
        return match ($orderBy) {
            'new' => $queryBuilder->orderByDesc('new'), //TODO: с лейблом новинка вначале
            'popular' => $queryBuilder->orderByDesc('popular'), //TODO: с лейблом хит вначале
            'cheap' => $queryBuilder->orderBy('base_price'),
            'expensive' => $queryBuilder->orderByDesc('base_price'),
        };
    }


    /**
     * @param $products
     * @param $request
     * @return array
     */
    public static function getCategoryFilters($products, $request): array
    {
        $returnData = [];

        $productsFilter = $request->input('query.productsFilter');

        // переключатель со скидкой
        $withSale = $productsFilter['switch']['salePrice'] ?? false;
        $returnData[] = [
            'type' => 'switch',
            'title' => config('constants.sale_filter_title'),
            'name' => 'salePrice',
            'values' => $withSale,
        ];


        // фильтр по цене
        $productPrices = $products->pluck('base_price')->toArray();

        if (!empty($productPrices)) {
            $basePriceValues = [
                'maxValue' => max($productPrices)
            ];

            if (isset($productsFilter['range']['basePrice'])) {
                $basePriceValues['fromDefault'] = $productsFilter['range']['basePrice'][0] ?? null;

                if ($basePriceValues['fromDefault'] and $basePriceValues['fromDefault'] > $basePriceValues['maxValue']) {
                    $basePriceValues['fromDefault'] = $basePriceValues['maxValue'];
                }

                $basePriceValues['uptoDefault'] = $productsFilter['range']['basePrice'][1] ?? null;

                if ($basePriceValues['uptoDefault'] and $basePriceValues['uptoDefault'] > $basePriceValues['maxValue']) {
                    $basePriceValues['uptoDefault'] = $basePriceValues['maxValue'];
                }
            }

            $returnData[] = [
                'type' => 'range',
                'title' => config('constants.price_filter_title'),
                'name' => 'basePrice',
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

                if ($attribute->filter_type == 'checkbox') {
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

                if ($attribute->filter_type == 'radio') {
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

                if ($attribute->filter_type == 'range') {
                    $values['maxValue'] = max($attributeArr);

                    if (isset($productsFilter[$attribute->filter_type][$attribute->name])) {
                        $values['fromDefault'] = $productsFilter[$attribute->filter_type][$attribute->name][0] ?? null;
                        $values['uptoDefault'] = $productsFilter[$attribute->filter_type][$attribute->name][1] ?? null;
                    }
                }

                if ($attribute->filter_type == 'switch') {
                    $values = $productsFilter['switch'][$attribute->name] ?? false;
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
     * @param $chainUrl
     * @return int|null
     */
    static public function getIdByUrl($chainUrl): ?int
    {
        $url = Url::where('url', $chainUrl)->first();
        if ($url)
            return optional($url->urlable)->id;

        return null;
    }


    static public function filter($query, $filter = false)
    {
        if (!$filter)
            return $query;

        $productsQuery = $query;

        foreach ($filter as $filterType => $filterItem) {
            switch ($filterType) {
                case 'radio':
                    foreach ($filterItem as $propertyName => $propertyValue) {
                        $productsQuery = $productsQuery->where(function ($query) use ($propertyName, $propertyValue) {
                            $query
                                ->whereRelation('attributes.attribute', 'name', $propertyName)
                                ->whereRelation('attributes.attributeValue', 'value', $propertyValue);
                        });
                    }
                    break;
                case 'checkbox':
                    foreach ($filterItem as $propertyName => $propertyValues) {
                        $productsQuery = $productsQuery->where(function ($query) use ($propertyName, $propertyValues) {
                            foreach ($propertyValues as $propertyValue) {
                                $query
                                    ->orWhere(function ($query) use ($propertyName, $propertyValue) {
                                        $query
                                            ->whereRelation('attributes.attribute', 'name', $propertyName)
                                            ->whereRelation('attributes.attributeValue', 'value', $propertyValue);
                                    }
                                    );
                            }
                        });
                    }
                    break;
                case 'range':
                    foreach ($filterItem as $propertyName => $propertyValues) {
                        if ($propertyName == 'basePrice') {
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
                                        ->whereRelation('attributes.attribute', 'name', $propertyName)
                                        ->whereRelation('attributes.attributeValue', 'value', '>', $propertyValues[0])
                                        ->whereRelation('attributes.attributeValue', 'value', '<', $propertyValues[1]);
                                });
                        }
                    }
                    break;
                case 'switch':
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


    public static function countProductInCart($productId, $userId)
    {
        return (optional(
            Cart::where('product_id', $productId)
                ->where('user_id', $userId)
                ->where('ordered', false)
                ->first()
        )->quantity) ?? 0;
    }


    public static function countProductInStock($product)
    {
        $quantity = 0;

        foreach ($product->warehouses as $warehouse) {
            $quantity += $warehouse->quantity;
        }

        return $quantity;
    }


    public static function getProductArticle($productId)
    {
        $attribute = ProductAttribute::where('product_id', $productId)
            ->where('attribute_id', Attribute::where('name', 'Артикул')
                ->where('active', true)
                ->pluck('id')
                ->first()
            )
            ->with('attributeValue')
            ->first();

        return $attribute?->attributeValue->value;
    }

    public static function getProductMeasure($productId)
    {
        $attribute = ProductAttribute::where('product_id', $productId)
            ->where('attribute_id', Attribute::where('name', 'Единица измерения')
                ->pluck('id')
                ->first()
            )
            ->with('attributeValue')
            ->first();

        return $attribute?->attributeValue->value;
    }


    public static function getProductsCount($category)
    {
        $productsCount = $category->products_count;

        $descendants = $category->descendants()->withCount('products')->get();

        foreach ($descendants as $category) {
            $productsCount += $category->products_count;
        }

        return $productsCount;
    }
}
