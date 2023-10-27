<?php

namespace App\Services\MoySklad;

use App\Models\Category;
use Evgeek\Moysklad\Exceptions\RequestException;
use Illuminate\Support\Str;

class MoySkladCategoryService
{
    /**
     * Выгружает категории
     * @return true
     * @throws RequestException
     */
    public static function categories(): true
    {
        Category::where('id', '!=', 0)
            ->update(['active' => 0]);

        $ms = new \Evgeek\Moysklad\MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new \Evgeek\Moysklad\Formatters\StdClassFormat(),
            requestSenderFactory: new \Evgeek\Moysklad\Http\GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        $limit = 1000;
        $categories = $ms->query()
            ->entity()
            ->method('productfolder')
            ->limit($limit)
            ->get();


        $result = [];

        // Получаем и записываем в базу все категории
        foreach ($categories->rows as $category) {
            if ($category->externalCode !== 'xmeN8jQwha1QNrvEn48nX1') {
                $parentUuid = '';
                if ($category->pathName) {
                    $parentUuid = $category->productFolder->meta->uuidHref;
                }

                if ($parentUuid) {
                    $parentUuid = explode('id=', $parentUuid);
                    $parentUuid = array_pop($parentUuid);
                }

                $result[Str::slug($category->name, '-', 'ru')] = array(
                    'id' => $category->id,
                    'name' => $category->name,
                    'parent' => $category->pathName,
                    'parentUuid' => $parentUuid
                );

                $upsert = array(
                    'mysklad_uuid' => $category->id,
                    'name' => $category->name,
                    'seo_url' => Str::slug($category->name, '-', 'ru'),
                    'active' => 1
                );

                self::updateCategories($upsert);
            }
        }

        // Распределяем "детей" по "родителям"
        foreach ($result as &$item) {

            if ($item['parent']) {
                $parent = Category::where('mysklad_uuid', $item['parentUuid'])->first();

                $upsert = array(
                    'mysklad_uuid' => $item['id'],
                    'name' => $item['name'],
                    'seo_url' => Str::slug($item['name'], '-', 'ru'),
                    'active' => 1,
                    'parent_id' => $parent->id
                );

                self::updateCategories($upsert, true);
            }
        }

        Category::fixTree(); // генерируем правильное дерево категорий

        self::setCategoryUrls(); // генерируем и записываем в базу url для категорий

        return true;
    }


    /**
     * Создает url строку для выгруженных категорий
     * @return void
     */
    public static function setCategoryUrls(): void
    {
        $categories = Category::all();

        foreach ($categories as $category) {
            $url = [];
            $thisCategoryModel = $category;
            $categorySeoUrl = $category->seo_url;

            while ($category = $category->parent) {
                $url[] = $category->seo_url;
            }

            if ($url) {
                $url = array_reverse($url);
                $url = implode('/', $url);
                $url .= '/' . $categorySeoUrl;
            } else {
                $url = $categorySeoUrl;
            }

            $thisCategoryModel->url()->updateOrCreate(
                [],
                ['url' => $url]
            );
        }
    }


    /** Обновляет категории
     * @param $array
     * @param $parent
     * @return void
     */
    // TODO: отдебажить и доделать
    public static function updateCategories($array, $parent = false)
    {
        $upsert = array_values($array);
        if ($parent) {
            Category::upsert($array, ["mysklad_uuid"], ["parent_id"]);
        } else {
            Category::upsert($array, ["mysklad_uuid"], ["name", "seo_url", "active"]);
        }
    }
}
