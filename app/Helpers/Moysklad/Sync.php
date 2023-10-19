<?php

namespace App\Helpers\Moysklad;

use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductsCategory;
use App\Models\ProductsMedia;
use Evgeek\Moysklad\Exceptions\RequestException;
use Illuminate\Support\Facades\Storage;

/**
 * Вспомогательный класс для синхронизации товаров с МойСклад
 */
class Sync
{

    /**
     * Создает slug для seo_url из названия объекта
     * @param string $value
     * @return string
     */
    public static function toSeoUrl(string $value): string
    {
        $converter = array(
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
            'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
            'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
            'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
            'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch',
            'ш' => 'sh', 'щ' => 'sch', 'ь' => '', 'ы' => 'y', 'ъ' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
        );

        $value = mb_strtolower($value);
        $value = strtr($value, $converter);
        $value = mb_ereg_replace('[^-0-9a-z]', '-', $value);
        $value = mb_ereg_replace('[-]+', '-', $value);

        return trim($value, '-');
    }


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

                $result[self::toSeoUrl($category->name)] = array(
                    'id' => $category->id,
                    'name' => $category->name,
                    'parent' => $category->pathName,
                    'parentUuid' => $parentUuid
                );

                $upsert = array(
                    'mysklad_uuid' => $category->id,
                    'name' => $category->name,
                    'seo_url' => self::toSeoUrl($category->name),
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
                    'seo_url' => self::toSeoUrl($item['name']),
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


    // TODO: не выгружаются
    // Получать их отдельным запросом через ссылку href, а не через готовые ссылки downloadHref.
    // Дело в том что ссылки на картинки приходят в ответе при limit <= 100
    public static function productsImg(string $url): bool|string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Authorization: Basic ' . base64_encode(config('services.mysklad.login') . ':' . config('services.mysklad.password'))
            ));
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.11 (KHTML, like Gecko) Chrome/23.0.1271.1 Safari/537.11');
        $res = curl_exec($ch);
        $rescode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $explode = explode(PHP_EOL, $res);

        foreach ($explode as $item) {
            if (str_starts_with($item, 'location')) {
                $loc = explode("location:", $item);
                $ch = curl_init(trim($loc[1]));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_HEADER, false);
                $html = curl_exec($ch);
                curl_close($ch);
                return $html;

            }
        }

        return true;
    }


    /**
     * Выгрузка товаров
     * @param int $offset
     * @param int $limit
     * @return true
     * @throws RequestException
     */
    public static function products(int $offset = 0, int $limit = 1000): true
    {
        $ms = new \Evgeek\Moysklad\MoySklad(
            credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
            formatter: new \Evgeek\Moysklad\Formatters\StdClassFormat(),
            requestSenderFactory: new \Evgeek\Moysklad\Http\GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );


        $result = $ms->query()
            ->entity()
            ->assortment()
            ->filter([
                ['pathname', '!=', ''],
                ['type', '=', 'product'],
                ['https://api.moysklad.ru/api/remap/1.2/entity/product/metadata/attributes/68ddda36-8115-11ed-0a80-039900242d33', false]
            ])
            ->limit($limit)
            ->offset($offset)
            ->expand(['images'])
            ->get();

        foreach ($result->rows as $product) {
            // добавляем mysklad_uuid, name и seo_url в массив $upsert для обновления/создания
            $upsert = array(
                'mysklad_uuid' => $product->id,
                'name' => $product->name,
                'seo_url' => self::toSeoUrl($product->name),
            );

            // добавляем описание из свойств в массив $upsert для обновления/создания
            foreach ($product->attributes as $attribute) {
                if ($attribute->id == '52fc69fb-81d6-11ed-0a80-0140000b7b1e') {
                    $upsert['description'] = $attribute->value;
                    break;
                }
            }

            // добавляем базовую цену товара в массив $upsert для обновления/создания
            foreach ($product->salePrices as $price) {
                if ($price->priceType->id == 'a9c1c826-4127-11e8-9109-f8fc000b694c') {
                    $upsert['base_price'] = $price->value / 100;
                    break;
                }
            }

            // Обновляем поля или создаем новый товар с данными из $upsert
            foreach ($product->attributes as $attribute) {
                if ($attribute->id == '68ddda36-8115-11ed-0a80-039900242d33') {
                    if (!$attribute->value) {
                        self::upsertProduct($upsert);
                        break;
                    }
                }
            }

            // получаем модель товара
            $productModel = Product::where('mysklad_uuid', $product->id)->first();

            // получаем оптовую цену в массив $optPriceData
            $optPriceData = [];
            foreach ($product->salePrices as $price) {
                if ($price->priceType->id == '9381503e-828e-11ed-0a80-0140001ec2d5') {
                    $optPriceData['opt_price'] = intval($price->value / 100);
                    break;
                }
            }

            // назначаем товару категорию и получаем значение url
            $url = '';

            if (isset($product->productFolder)) {
                $category = explode("/", $product->productFolder->meta->href);
                $productCategory = Category::where('mysklad_uuid', end($category))->first();
                if ($productModel && $productCategory) {
                    self::productToCategory($productModel->id, $productCategory->id);

                    $url = optional($productCategory->url)->url . '/' . $productModel->seo_url;
                }
            } else {
                $url = $productModel->seo_url;
            }

            // записываем в базу url для товара
            $productModel->url()->updateOrCreate(
                [],
                ['url' => $url]
            );

            unset($url);


            /**
             * Свойства товара
             */
            // список свойств, которые не нужно добавлять в attributes
            $skipAttributes = [
                '68ddda36-8115-11ed-0a80-039900242d33',
                '52fc69fb-81d6-11ed-0a80-0140000b7b1e',
            ];

            foreach ($product->attributes as $attribute) {
                if (!empty($attribute->value) and !in_array($attribute->id, $skipAttributes)) {
                    if ($attribute->id == 'ddb10c6d-81d6-11ed-0a80-04de000a9b04') {
                        // получаем условие для оптовой цены в массив $optPriceData
                        $optPriceData['condition'] = $attribute->value;
                    } else {
                        $attr = array(
                            'id' => $attribute->id,
                            'name' => $attribute->name,
                            'value' => $attribute->value
                        );

                        if ($productModel) {
                            self::setAttribute($attr, $productModel->id);
                        }
                    }
                }
            }

            // добавляем артикул товара в attributes
            if (isset($product->article) and $productModel) {
                // проверяем наличие атрибута Артикул и если его нет, то создаем
                $articleAttribute = Attribute::where('name', 'Артикул')->first();
                if (!$articleAttribute) {
                    $articleAttribute = new Attribute();
                    $articleAttribute->name = 'Артикул';
                    $articleAttribute->save();
                }

                // проверяем наличие значения атрибута и если его нет, то создаем
                $attributeValue = AttributeValue::firstOrCreate(['value' => $product->article]);

                // проверяем есть ли у товара свойство Артикул и если нет, то добавляем
                $productModel->attributes()
                    ->updateOrCreate(['attribute_id' => $articleAttribute->id], ['value_id' => $attributeValue->id]);
            }

            // добавляем единицу измерения товара в attributes
            if (isset($product->uom) and $productModel) {
                if ($product->uom->meta->href) {
                    $array = explode('/', $product->uom->meta->href);

                    // проверяем наличие атрибута Единица измерения и если его нет, то создаем
                    $uomAttribute = Attribute::where('name', 'Единица измерения')
                        ->firstOrCreate([
                            'name' => 'Единица измерения',
                            'filterable' => false,
                            'active' => false,
                        ]);

                    // получаем значение Единицы измерения из Мой Склад
                    $uom = $ms->query()
                        ->entity()
                        ->method('uom')
                        ->byId(end($array))
                        ->get();

                    // проверяем наличие значения атрибута и если его нет, то создаем
                    $uomValue = AttributeValue::firstOrCreate(['value' => $uom->name]);

                    // проверяем есть ли у товара свойство Единицы измерения и если нет, то добавляем
                    $productModel->attributes()
                        ->updateOrCreate(['attribute_id' => $uomAttribute->id], ['value_id' => $uomValue->id]);

                }
            }


            /**
             * Изображения товара
             */
            if (isset($product->images->rows)) {

                foreach ($product->images->rows as $img) {
                    $contents = self::productsImg($img->meta->downloadHref);

                    if ($contents !== null) {
                        Storage::disk('public')->put('/images/product/' . $img->filename, $contents);
                        if ($file = Media::where('file_name', $img->filename)->first()) {
                            $file->path = 'images/product/';
                            $file->refresh();
                            $media_id = $file->id;
                        } else {
                            $model = new Media;
                            $model->file_name = $img->filename;
                            $model->path = 'images/product/';
                            $model->save();
                            $media_id = $model->id;
                        }
                        if ($productModel) {
                            ProductsMedia::firstOrCreate(['media_id' => $media_id, 'product_id' => $productModel->id]);
                        }
                    }
                }
            }

            self::setOptPrice($optPriceData, $product->id); // устанавливаем оптовую цену товару
        }
//        return $result;
        return true;
    }


    /**
     * Записывает свойства товара в БД
     * @param array $attributes
     * @param int $product_id
     * @return void
     */
    public static function setAttribute(array $attributes, int $product_id): void
    {
        if ($attr = Attribute::where('mysklad_uuid', $attributes['id'])->first()) {
            $attr_id = $attr->id;
        } else {
            $model = new Attribute;
            $model->name = $attributes['name'];
            $model->mysklad_uuid = $attributes['id'];
            $model->save();
            $attr_id = $model->id;
        }
        if (isset($attributes['value']->name)) {
            $valueName = $attributes['value']->name;
        } else {
            $valueName = $attributes['value'];
        }
        if ($valueName && mb_strlen($valueName) < 255) {
            $value = AttributeValue::where('value', $valueName)->first();
            if ($value) {
                $valueId = $value->id;
            } else {
                $model = new AttributeValue;
                $model->value = $valueName;
                $model->save();
                $valueId = $model->id;
            }

            if ($prodValue = ProductAttribute::where(['product_id' => $product_id, 'attribute_id' => $attr_id])->first()) {
                $prodValue->value_id = $valueId;
                $prodValue->refresh();
            } else {
                $model = new ProductAttribute;
                $model->product_id = $product_id;
                $model->attribute_id = $attr_id;
                $model->value_id = $valueId;
                $model->save();
            }
        }

    }


    /**
     * Выгружает оптовую цену товара в БД
     * @param array $data
     * @param int $productUuid
     * @return void
     */
    public static function setOptPrice(array $data, int $productUuid): void
    {
        $product = Product::where('mysklad_uuid', $productUuid)->first();

        $product?->optPrice()->updateOrCreate($data, $data);
    }


    /** Обновляет существующий товар или создает новый
     * @param array $upsert
     * @return void
     */
    public static function upsertProduct(array $upsert): void
    {
        Product::upsert($upsert, ['mysklad_uuid'], array_keys($upsert));
    }


    /**
     * Устанавливает родительскую категорию для товара
     * @param int $product_id
     * @param int $category_id
     * @return void
     */
    public static function productToCategory(int $product_id, int $category_id): void
    {
        if ($relations = ProductsCategory::where('product_id', $product_id)->first()) {
            $relations->category_id = $category_id;
            $relations->save();
        } else {
            $model = new ProductsCategory;
            $model->product_id = $product_id;
            $model->category_id = $category_id;
            $model->save();
        }
    }

}
