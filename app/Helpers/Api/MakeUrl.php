<?php

namespace App\Helpers\Api;

use App\Models\Category;

class MakeUrl
{
    public static function seoFilter($model)
    {
        $url = '';

        if ($model->category_id) {
            $filterCategory = Category::where('id', $model->category_id)->first();
            if ($filterCategory) {
                $categoryUrl = optional($filterCategory->url)->url;

                if ($categoryUrl) {
                    $url .= $categoryUrl . '/';
                }
            }
        }

        $url .= $model->seo_url;

        $model->url()->updateOrCreate(
            [],
            ['url' => $url]
        );

        return $model->url;
    }
}
