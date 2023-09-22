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
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class CatalogHelper
{
    static public function getCategoryProductsQuery($category, $query, $pick, $additional)
    {
        $productsFilter = $query['productsFilter'] ?? false;
        $orderBy = $additional['orderBy'] ?? false;
        $invertPick = $additional['invertPick'] ?? false;

        $productCategoryIds = $category
            ->descendants()
            ->where('active', true)
            ->pluck('id')
            ->push($category->id);

        $productsQuery = CheckPick::product(
            Product::whereHas('categories', function ($query) use ($productCategoryIds) {
                $query->whereIn('id', $productCategoryIds);
            }),
            $pick['products']['pick'] ?? false,
            $invertPick
        );

        if ($productsFilter)
            $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

        // TODO: check and setting sorting for new request
        if (isset($additional['orderBy'])) {
            $productsQuery = CatalogHelper::setOrderBy($productsQuery, $orderBy);
        }

        return $productsQuery;
    }


    static public function breadcrumbs($url, $categoryId, $isFilter = false): AnonymousResourceCollection|array
    {
        if (!$url) {
            if ($categoryId) {
                if ($isFilter) {
                    $url = optional(SeoFilterCategory::find($categoryId)->url)->url;
                } else {
                    $url = optional(Category::find($categoryId)->url)->url;
                }
            }
        }

        if (!$url)
            return [];

        $seoUrls = explode('/', $url);

        array_pop($seoUrls);

        $breadcrumbs = [];
        foreach ($seoUrls as $seoUrl) {
            $breadcrumbs[] = Category::where('seo_url', $seoUrl)->select(['id', 'name', 'seo_url'])->first();
        }

        return BreadcrumbsCategoryResource::collection($breadcrumbs);
    }


    static public function setOrderBy($queryBuilder, $orderBy)
    {
        if ($queryBuilder) {
            switch ($orderBy) {
                case 'new':
                    $queryBuilder = $queryBuilder->orderBy('name', 'desc');
                    break;
                case 'popular':
                    $queryBuilder = $queryBuilder->orderBy('popular', 'desc');
                    break;
                case 'cheap':
                    $queryBuilder = $queryBuilder->orderBy('base_price', 'asc');
                    break;
                case 'expensive':
                    $queryBuilder = $queryBuilder->orderBy('base_price', 'desc');
                    break;
            }
        }

        return $queryBuilder;
    }


    static public function setSortBy($collection, $orderBy)
    {
        if ($collection->collection !== null) {
            switch ($orderBy) {
                case 'new':
                    return $collection->sortByDesc('name');
                case 'popular':
                    return $collection->sortByDesc('popular');
                case 'cheap':
                    return $collection->sortBy('base_price');
                case 'expensive':
                    return $collection->sortByDesc('base_price');
            }
        }

        return $collection;
    }


    static public function getCategoryFilters($products, $request): array
    {
        $returnData = [];

        $productsFilter = $request['query.productsFilter'] ?? false;

        $attributes = Attribute::whereHas('products', function ($prodQuery) use ($products) {
            $prodQuery->whereIn('mysklad_uuid', $products->toArray());
        })->where('filterable', true)->get();

        foreach ($attributes as $attribute) {
            $values = [];

            $attributeArr = AttributeValue::whereHas('filterAttributes', function ($query) use ($attribute) {
                $query->where('mysklad_uuid', $attribute->mysklad_uuid);
            })->pluck('value')->toArray();

            if(isset($productsFilter[$attribute->filter_type])) {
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


            $returnData[] = [
                'type' => $attribute->filter_type,
                'title' => $attribute->name,
                'values' => $values,
            ];
        }

        return $returnData;
    }


    static public function getIdByUrl($chainUrl)
    {
        $url = Url::where('url', $chainUrl)->first();
        if ($url)
            return optional($url->urlable)->id;

        return false;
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
                        if ($propertyName == 'discountPrice')
                            $propertyName = 'personalDiscount';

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


    public static function getProductsCount($categoryId)
    {
        $category = Category::withCount('products')->find($categoryId);

        $productsCount = $category->products_count;

        $descendants = $category->descendants()->withCount('products')->get();

        foreach ($descendants as $category) {
            $productsCount += $category->products_count;
        }

        return $productsCount;
    }
}
