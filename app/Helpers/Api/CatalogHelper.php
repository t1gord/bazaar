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
use Illuminate\Support\Arr;

class CatalogHelper
{
    static public function setCategoryProductsQuery($category, $query, $pick, $additional)
    {
        $productsFilter = $query['productsFilter'] ?? false;
        $orderBy = $additional['orderBy'] ?? false;
        $invertPick = $additional['invertPick'] ?? false;

        $productCategoryIds = $category->descendants()->pluck('id')->push($category->id);

        $productsQuery = CheckPick::product(
            Product::whereHas('categories', function ($query) use ($productCategoryIds) {
                $query->whereIn('id', $productCategoryIds);
            }),
            $pick['products']['pick'] ?? false,
            $invertPick
        );

        // TODO: check and setting filter for new request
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


    static public function getCategoryFilters($products): array
    {
        $returnData = [];

        $attributes = Attribute::whereHas('products', function ($prodQuery) use ($products) {
            $prodQuery->whereIn('mysklad_uuid', $products->toArray());
        })->where('filterable', true)->get();

        foreach ($attributes as $attribute) {
            $returnData[] = [
                'type' => optional($attribute->filterType)->type,
                'title' => $attribute->name,
                'values' => AttributeValue::whereHas('filterAttributes', function ($query) use ($attribute) {
                    $query->where('mysklad_uuid', $attribute->mysklad_uuid);
                })->pluck('value')->toArray()
            ];
        }

        /*if ($products) {
            $data = [];
            // проходим циклом по всем продуктам
            foreach ($products as $product) {
                // проходим циклом по всем свойствам продукта
                foreach ($product->attributes as $attribute) {
                    $attrName = $attribute->attribute->name; // имя свойства
                    $attrValue = $attribute->attributeValue->value; // значение свойства
                    $filterType = ($attribute->filterType->type) ?? 'checkbox'; //получаем тип свойства

                    if (!Arr::exists($data, $attrName)) {
                        $data[$attrName]['type'] = $filterType;
                        $data[$attrName]['list'][] = [
                            'value' => $attrValue,
                            'checked' => false
                        ];
                    } elseif (!in_array($attrValue, array_column($data[$attrName]['list'], 'value'))) {
                        $data[$attrName]['list'][] = [
                            'value' => $attrValue,
                            'checked' => false
                        ];
                    }

                }
            }

            if (!empty($data)) {
                foreach ($data as $propertyName => $valuesList) {
                    $returnData[] = Arr::prepend($valuesList, $propertyName, 'title');
                }
            }
        }*/

        return $returnData;
    }


    static public function getColors(Category $category, $thisProductId): array
    {

        $products = $category->products;

        $colors = [];
//        foreach ($products as $product) {
//            if ($product->id !== $thisProductId) {
//                $colorAttr = $product->attributes()
//                    ->where('attribute_id', Attribute::where('mysklad_uuid', '21c6dfb4-81f0-11ed-0a80-04de0010c6ac')->pluck('id'))
//                    ->first();
//
//                $color = ($colorAttr) ? $colorAttr->attributeValue->value : null;
//
//                if ($color) {
//                    $colors[] = [
//                        'title' => $product->name,
//                        'code' => $product->seo_url,
//                        'image' => optional($product->images()->first())->image_path,
//                        'color' => $color
//                    ];
//                }
//            }
//        }

        return $colors;
    }


//    static public function getCategoryIdByUrl($chainUrl)
//    {
//        $category = false;
//
//        if (is_array($chainUrl) and !empty($chainUrl)) {
//            foreach ($chainUrl as $id => $url) {
//                if ($id == 0) {
//                    $category = Category::where('seo_url', $url)
//                        ->select('id', 'parent_id')
//                        ->first();
//                } else {
//                    $category = Category::where('seo_url', $url)
//                        ->where('parent_id', $category->id)
//                        ->select('id', 'parent_id')
//                        ->first();
//                }
//            }
//        }
//
//        if ($category) {
//            return $category->id;
//        }
//
//        return false;
//    }


    static public function getIdByUrl($chainUrl)
    {
        $url = Url::where('url', $chainUrl)->first();
        if ($url)
            return optional($url->urlable)->id;

//        if (is_array($chainUrl) and !empty($chainUrl)) {
//            $productCode = array_pop($chainUrl);
//            $categoryId = self::getCategoryIdByUrl($chainUrl);
//
//            if ($categoryId) {
//                foreach (Product::where('seo_url', $productCode)->select('id')->get() as $prod) {
//                    if ((int)$prod->categories()->first()->id === (int)$categoryId) {
//                        return $prod->id;
//                    }
//                }
//            }
//        }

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
