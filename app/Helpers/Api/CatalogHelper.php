<?php

namespace App\Helpers\Api;

use App\Models\Category;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

class CatalogHelper
{

    static public function breadcrumbs($category_id, $product = false): array
    {
        $category = Category::find($category_id);

        $breadcrumbs = [];

        if ($product) {

            $breadcrumbs[] = [
                'title' => $category->name,
                'code' => $category->seo_url,
            ];
        }

        while ($category = $category->parent) {
            $breadcrumbs[] = [
                'title' => $category->name,
                'code' => $category->seo_url,
            ];
        }

        return $breadcrumbs;
    }


    static public function setOrderBy($queryBuilder, $orderBy)
    {
        if($queryBuilder) {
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
        if($collection->collection !== null) {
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


    static public function getCategoryFilters($products)
    {
        $data = [];

        if ($products->collection !== null) {
            foreach ($products as $product) {
                foreach ($product->attributes as $attribute) {
                    $attrName = $attribute->attribute->name;
                    $attrValue = $attribute->attributeValue->value;
                    $filterType = ($attribute->filterType->type) ?? 'checkbox';

                    if (!Arr::exists($data, $attrName)) {
                        $data[$attrName]['filterType'] = $filterType;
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
        }

        return $data;
    }
}
