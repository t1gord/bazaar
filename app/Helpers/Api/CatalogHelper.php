<?php

namespace App\Helpers\Api;

use App\Models\Category;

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
        if($collection) {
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

}
