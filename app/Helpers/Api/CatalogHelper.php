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

        while($category = $category->parent) {
            $breadcrumbs[] = [
                'title' => $category->name,
                'code' => $category->seo_url,
            ];
        }

        return $breadcrumbs;
    }

}
