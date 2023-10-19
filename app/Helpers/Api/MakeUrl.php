<?php

namespace App\Helpers\Api;

use App\Models\Category;
use App\Models\SeoFilterCategory;

/**
 * Вспомогательный класс для формирования url строки
 */
class MakeUrl
{
    /**
     * Создает url страницы SEO-фильтра
     * @param SeoFilterCategory $model
     * @return void
     */
    public static function seoFilter(SeoFilterCategory $model): void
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
    }
}
