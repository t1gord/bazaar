<?php

namespace App\Services\MoySklad;

use App\Enums\AttributeEnum;
use App\Helpers\Constants\CoreValue;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductsMedia;
use Evgeek\Moysklad\Exceptions\RequestException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use stdClass;


class MoySkladProductService extends MoySkladService
{
    /**
     * Выгрузка товаров
     * @param int $offset
     * @param int $limit
     * @return null
     * @throws RequestException
     */
    public function products(int $offset = 0, int $limit = 1000): null
    {
        $result = $this->moySklad->query()
            ->entity()
            ->assortment()
            ->filter([
                ['pathname', '!=', ''],
                ['type', '=', 'product'],
                ['archived', false],
                ['https://api.moysklad.ru/api/remap/1.2/entity/product/metadata/attributes/68ddda36-8115-11ed-0a80-039900242d33', false]
            ])
            ->expand(['images'])
            ->limit($limit)
            ->offset($offset)
            ->get();


        foreach ($result->rows as $product) {
            $this->syncProduct(product: $product);
        }

        return null;

    }


    /**
     * @param int $offset
     * @param int $limit
     * @param bool $calculate
     * @return mixed
     * @throws RequestException
     */
    public function productsWithoutImages(int $offset = 0, int $limit = 1000, bool $calculate = false): mixed
    {
        $result = $this->moySklad->query()
            ->entity()
            ->assortment()
            ->filter([
                ['pathname', '!=', ''],
                ['type', '=', 'product'],
                ['archived', false],
                ['https://api.moysklad.ru/api/remap/1.2/entity/product/metadata/attributes/68ddda36-8115-11ed-0a80-039900242d33', false]
            ])
            ->limit($limit)
            ->offset($offset)
            ->get();

        if (!$calculate) {
            foreach ($result->rows as $product) {
                $this->syncProduct(product: $product, withImages: false);
            }

            return null;
        }

        // Возврат необработанного результата запроса от МойСклад.
        // Для формирования очереди задач на выгрузку
        return $result;
    }


    /**
     * @param string $url
     * @return array|string
     */
    private function productsImg(string $url): array|string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            array(
                'Authorization: Basic ' . base64_encode(config('services.mysklad.login') . ':' . config('services.mysklad.password'))
            ));
        curl_setopt($ch, CURLOPT_ENCODING, 'gzip,deflate');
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

        return ['done' => true];
    }


    /**
     * Записывает свойства товара в БД
     * @param array $attributes
     * @param int $product_id
     * @return int|mixed
     */
    private function setAttribute(array $attributes, int $product_id): mixed
    {
        $attr = Attribute::firstOrCreate([
            'mysklad_uuid' => $attributes['id'],
            'name' => $attributes['name'],
        ]);

        $valueName = $attributes['value']->name ?? $attributes['value'];

        if ($valueName && mb_strlen($valueName) < 255) {
            $value = AttributeValue::firstOrCreate([
                'value' => $valueName,
            ]);

            ProductAttribute::updateOrCreate(
                ['product_id' => $product_id, 'attribute_id' => $attr->id],
                ['value_id' => $value->id]
            );
        }

        return $attr->id;
    }


    /**
     * Удаляет из базы неактуальные свойства товара
     * @param array $updatedAttributes
     * @param Product $product
     * @return void
     */
    private function syncProductAttributes(array $updatedAttributes, Product $product): void
    {
        $requiredAttributes = [AttributeEnum::ARTICLE->id(), AttributeEnum::MEASURE->id(), AttributeEnum::SALE->id()];

        $productAttributes = $product->attributes()->get()->pluck('id')->toArray();

        $excludedAttributes = array_diff($productAttributes, $updatedAttributes, $requiredAttributes);

        if (!empty($excludedAttributes))
            $product->productAttributes()->whereIn('attribute_id', $excludedAttributes)->delete();
    }


    /**
     * Выгружает оптовую цену товара в БД
     * @param Product $product
     * @param array $data
     * @return void
     */
    private function setOptPrice(Product $product, array $data = []): void
    {
        if (empty($data)) {
            $product->optPrice()->delete();
        } else {
            $product->optPrice()->updateOrCreate($data, $data);
        }
    }


    /** Обновляет существующий товар или создает новый
     * @param array $upsert
     * @return void
     */
    private function upsertProduct(array $upsert): void
    {
        Product::upsert($upsert, ['mysklad_uuid'], array_keys($upsert));
    }


    /** Удаляет существующий товар
     * @param array $upsert
     * @return void
     */
    private function deleteProduct(array $upsert): void
    {
        $product = Product::where('mysklad_uuid', $upsert['mysklad_uuid'])->first();
        $product->attributes()->detach();
        $product->delete();
    }


    /**
     * @param string|null $href
     * @param stdClass|null $product
     * @param bool $withImages
     * @return bool
     * @throws RequestException
     */
    public function syncProduct(string $href = null, stdClass $product = null, bool $withImages = true): bool
    {
        if ($product === null && $href !== null) {
            $explodedHref = explode('/', $href);
            $uuid = array_pop($explodedHref);

            $productQuery = $this->moySklad->query()
                ->entity()
                ->product()
                ->byId($uuid);

            if ($withImages)
                $productQuery = $productQuery->expand(['images']);

            $product = $productQuery->get();
        }


        // добавляем mysklad_uuid, name и seo_url в массив $upsert для обновления/создания
        $upsert = array(
            'mysklad_uuid' => $product->id,
            'name' => $product->name,
            'seo_url' => Str::slug($product->name, '-', 'ru'),
            'active' => true,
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
                if ($attribute->value === false) {
                    $this->upsertProduct($upsert);
                    break;
                } else {
                    $this->deleteProduct($upsert);
                    return true;
                }
            }
        }

        // получаем модель товара
        $productModel = Product::where('mysklad_uuid', $product->id)->first();

        if ($productModel !== null) {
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
                if ($productCategory !== null) {
                    $productModel->categories()->sync([$productCategory->id]);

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

            $attributeList = [];

            foreach ($product->attributes as $attribute) {
                if (!empty($attribute->value) and !in_array($attribute->id, $skipAttributes)) {
                    if ($attribute->id == 'ddb10c6d-81d6-11ed-0a80-04de000a9b04') {
                        // получаем условие для оптовой цены в массив $optPriceData
                        $optPriceData['condition'] = $attribute->value;
                    } else {
                        $value = $attribute->value;

                        if (($attribute->id == '0c6afdfd-81e5-11ed-0a80-06c7000d6dd8' or $attribute->id == '2997d938-81e5-11ed-0a80-0dbe000dfb31') && $attribute->value == 1)
                            $value = CoreValue::Yes;

                        $attr = array(
                            'id' => $attribute->id,
                            'name' => $attribute->name,
                            'value' => $value,
                        );

                        $attributeList[] = $this->setAttribute($attr, $productModel->id);
                    }
                }
            }

            $this->syncProductAttributes($attributeList, $productModel);

            // добавляем артикул товара в attributes
            if (isset($product->article)) {
                // проверяем наличие атрибута Артикул и если его нет, то создаем
                $articleAttribute = Attribute::firstOrCreate(['name' => AttributeEnum::ARTICLE->name()]);

                // проверяем наличие значения атрибута и если его нет, то создаем
                $attributeValue = AttributeValue::firstOrCreate(['value' => $product->article]);

                // проверяем есть ли у товара свойство Артикул и если нет, то добавляем
                $productModel->productAttributes()
                    ->updateOrCreate(['attribute_id' => $articleAttribute->id], ['value_id' => $attributeValue->id]);
            }

            // добавляем единицу измерения товара в attributes
            if (isset($product->uom)) {
                if ($product->uom->meta->href) {
                    $array = explode('/', $product->uom->meta->href);

                    // проверяем наличие атрибута Единица измерения и если его нет, то создаем
                    $uomAttribute = Attribute::firstOrCreate([
                        'name' => AttributeEnum::MEASURE->name(),
                        'filterable' => false,
                        'active' => false,
                    ]);

                    // получаем значение Единицы измерения из Мой Склад
                    $uom = $this->moySklad->query()
                        ->entity()
                        ->method('uom')
                        ->byId(end($array))
                        ->get();

                    // проверяем наличие значения атрибута и если его нет, то создаем
                    $uomValue = AttributeValue::firstOrCreate(['value' => $uom->name]);

                    // проверяем есть ли у товара свойство Единицы измерения и если нет, то добавляем
                    $productModel->productAttributes()
                        ->updateOrCreate(['attribute_id' => $uomAttribute->id], ['value_id' => $uomValue->id]);
                }
            }


            /**
             * Изображения товара
             */
            if ($withImages && isset($product->images->rows)) {
                foreach ($product->images->rows as $img) {
                    $contents = $this->productsImg($img->meta->downloadHref);
                    if (!isset($contents['done'])) {
                        Storage::disk(config('app.imagesDisk'))->put('/' . config('services.mysklad.productImgPath') . $img->filename, $contents);

                        $image = Media::firstOrCreate([
                            'file_name' => $img->filename,
                            'path' => config('services.mysklad.productImgPath'),
                        ]);

                        ProductsMedia::firstOrCreate([
                            'media_id' => $image->id,
                            'product_id' => $productModel->id
                        ]);
                    }
                }
            }

            // устанавливаем оптовую цену товару
            $this->setOptPrice($productModel, $optPriceData);

            return true;
        }

        return false;
    }
}
