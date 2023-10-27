<?php

namespace App\Services\MoySklad;

use App\Models\Category;
use Evgeek\Moysklad\Exceptions\RequestException;
use Illuminate\Support\Str;
use stdClass;

class MoySkladCategoryService
{
    /**
     * Выгружает категории
     * @param int|null $limit
     * @return stdClass
     * @throws RequestException
     */
    public static function categories(int $limit = null): stdClass
    {
        Category::query()->update(['active' => false]);

        $ms = new \Evgeek\Moysklad\MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new \Evgeek\Moysklad\Formatters\StdClassFormat(),
            requestSenderFactory: new \Evgeek\Moysklad\Http\GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        $limit = $limit ?? 1000;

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
                    'active' => true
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

        return $categories;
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
     * @param array $upsertData
     * @param bool $isSetParent
     * @return void
     */
    public static function updateCategories(array $upsertData, bool $isSetParent = false): void
    {
        $updatingColumns = ($isSetParent) ? ["parent_id"] : ["name", "seo_url", "active"];

        Category::upsert($upsertData, ["mysklad_uuid"], $updatingColumns);
    }
}
