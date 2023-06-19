<?php
//app/Helpers/Envato/User.php
namespace App\Helpers\Moysklad;

use App\Jobs\SyncProducts;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\ProductsAttribute;
use App\Models\ProductsCategory;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use mysql_xdevapi\Exception;

class Sync {

    public static function toSeoUrl($string): string
    {
        $cyr = ['а','б','в','г','д','е','ё','ж','з','и','й','к','л','м','н','о','п', 'р','с','т','у','ф','х','ц','ч','ш','щ','ъ','ы','ь','э','ю','я', 'А','Б','В','Г','Д','Е','Ё','Ж','З','И','Й','К','Л','М','Н','О','П', 'Р','С','Т','У','Ф','Х','Ц','Ч','Ш','Щ','Ъ','Ы','Ь','Э','Ю','Я'
        ];
        $lat = ['a','b','v','g','d','e','io','zh','z','i','y','k','l','m','n','o','p', 'r','s','t','u','f','h','ts','ch','sh','sht','a','i','y','e','yu','ya', 'A','B','V','G','D','E','Io','Zh','Z','I','Y','K','L','M','N','O','P', 'R','S','T','U','F','H','Ts','Ch','Sh','Sht','A','I','Y','e','Yu','Ya'
        ];
        $string = str_replace($cyr, $lat, $string);
        $string = strtolower($string);
        $toRemove = ["'", '"'];
        $string = str_replace($toRemove, "", $string);
        $string = str_replace("-", " ", $string);
        $string = str_replace("  ", " ", $string);
        $string = str_replace(" ", "-", $string);
        return str_replace($cyr, $lat, $string);
    }

    public static function categories()
    {
        Category::where('id', '!=', 0)
            ->update(['active' => 0]);

        $ms = new \Evgeek\Moysklad\MoySklad(
            credentials: [env('MYSKLAD_LOGIN'), env('MYSKLAD_PASS')],
            formatter: new \Evgeek\Moysklad\Formatters\StdClassFormat(),
            requestSenderFactory: new \Evgeek\Moysklad\Http\GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        $limit = 1000;
        $result = $ms->query()
            ->entity()
            ->method('productfolder')
            ->filter('pathName', '=', "")
            ->limit($limit)
            ->get();
        // sync only parents
        if (isset($result->meta->size) && $result->meta->size > 0) {
            $count = $result->meta->size;
            $isEnd = false;
            $allCategories = [];
            $allParentsName = [];
            foreach ($result->rows as $item) {
                $pathName = (string)$item->pathName;
                $uuid = (string)$item->id;
                $allParentsName[$uuid] = $item->name;
                $name = (string)$item->name;
                $allCategories[$uuid] = [
                    "mysklad_uuid" => $uuid,
                    "name" => $name,
                    "seo_url" => self::toSeoUrl($name),
                    "active" => 1
                ];
            }
            $upsert = array_values($allCategories);
            Category::upsert($upsert, ["mysklad_uuid"], ["name", "seo_url", "active"]);
            foreach ($allParentsName as $uuid2 => $parentName) {
                $parentCategoryCategory = Category::where(['mysklad_uuid' => $uuid2])->first();
                if ($parentCategoryCategory) {
                    $firstChildrens = $ms->query()
                        ->entity()
                        ->method('productfolder')
                        ->filter('pathName', '=', $parentName)
                        ->limit(1000)
                        ->get();
                    if (isset($firstChildrens->meta->size) && $firstChildrens->meta->size > 0) {
                        $pathForYungChildrens = [];
                        $allTopChildrenCategories = [];
                        foreach ($firstChildrens->rows as $item) {
                            $allTopChildrenCategories[(string)$item->id] = [
                                "mysklad_uuid" => (string)$item->id,
                                "name" => (string)$item->name,
                                "parent_id" => $parentCategoryCategory->id,
                                "seo_url" => self::toSeoUrl($item->name),
                                "active" => 1
                            ];
                            $pathForYungChildrens[(string)$item->id] = $parentName . "/" . $item->name;
                        }
                        self::updateCategories($allTopChildrenCategories, true);
                        self::updateAllChildrensCategories($pathForYungChildrens);
                    }
                }
            }
        }
    }

    public static function updateCategories($array, $parent = false)
    {
        $upsert = array_values($array);
        if ($parent) {
            Category::upsert($upsert, ["mysklad_uuid"], ["name", "seo_url", "parent_id", "active"]);
        } else {
            Category::upsert($upsert, ["mysklad_uuid"], ["name", "seo_url", "active"]);
        }
    }

    public static function updateAllChildrensCategories($array)
    {
        $ms = new \Evgeek\Moysklad\MoySklad(
            credentials: [env('MYSKLAD_LOGIN'), env('MYSKLAD_PASS')],
            formatter: new \Evgeek\Moysklad\Formatters\StdClassFormat(),
            requestSenderFactory: new \Evgeek\Moysklad\Http\GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        foreach ($array as $uuid => $pathName) {
            $result = $ms->query()
                ->entity()
                ->method('productfolder')
                ->filter('pathName', '=', $pathName)
                ->limit(1000)
                ->get();
            if (isset($result->meta->size) && $result->meta->size > 0) {
                foreach ($result->rows as $item) {
                    $parentCategory = Category::where(['mysklad_uuid' => $uuid])->first();
                    if ($parentCategory) {
                        Category::upsert([
                            ["mysklad_uuid" => (string)$item->id, "name" => $item->name, "seo_url" => self::toSeoUrl($item->name), "parent_id" => $parentCategory->id, "active" => 1]
                        ], ["mysklad_uuid"], ["name", "seo_url", "parent_id", "active"]);
                        self::updateAllChildrensCategories([$uuid => $item->pathName . "/" . $item->name]);
                    }
                }
            }
        }
    }

    public static function products()
    {
        $ms = new \Evgeek\Moysklad\MoySklad(
            credentials: [env('MYSKLAD_LOGIN'), env('MYSKLAD_PASS')],
            formatter: new \Evgeek\Moysklad\Formatters\StdClassFormat(),
            requestSenderFactory: new \Evgeek\Moysklad\Http\GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
        );

        $limit = 100;
        $offset = $limit;
        $result = $ms->query()
            ->entity()
            ->product()
            ->limit($limit)
            ->get();

//        dd($result->rows[0]);
//        return 1;

//        dd($result->rows[1]);
//        return 1;

        if (isset($result->meta->size) && $result->meta->size > 0) {
            $count = $result->meta->size;
            $isEnd = false;
            while (!$isEnd) {
                $upsert = [];
                $allProducts = [];
                $productCategory = [];
                $productAttributes = [];
                foreach ($result->rows as $item) {
                    $uuid = (string)$item->id;
                    $name = (string)$item->name;
                    $price = round($item->salePrices[0]->value / 100, 2);
                    $allProducts[$uuid] = [
                        "mysklad_uuid" => $uuid,
                        "name" => $name,
                        "base_price" => $price,
                        "seo_url" => self::toSeoUrl($name)
                    ];
                    $productCategory[$uuid] = $item->pathName;
                    $productAttributes[$uuid] = $item->attributes;
                }
                // upsert products
                $upsert = array_values($allProducts);
                try {
                    Product::upsert($upsert, ["mysklad_uuid"], ["name", "base_price", "seo_url"]);
                } catch (\Exception $e) {
                    throw new Exception($e);
                }
                // upsert product categories
                foreach ($productCategory as $productUuid => $pathName) {
                    if (!empty($pathName)) {
                        $product = Product::where(["mysklad_uuid" => $productUuid])->first();
                        if ($product) {
                            $categoryName = $pathName;
                            if (str_contains($pathName, "/")) {
                                $categories = explode("/", $pathName);
                                $categoryName = $categories[count($categories) - 1];
                            }
                            $category = Category::where(['name' => $categoryName])
                                ->where('mysklad_uuid', '<>', NULL)
                                ->first();
                            if ($category) {
                                $product_category = ProductsCategory::create([
                                    "product_id" => $product->id,
                                    "category_id" => $category->id,
                                ])->first();
                                if (!$product_category) {
//                                ProductsCategory::where(['product_id' => $product->id])->delete();
                                    ProductsCategory::create([
                                        "product_id" => $product->id,
                                        "category_id" => $category->id,
                                    ]);
                                }
                            }
                        }
                    }
                }
                // upsert product attributes
                $importantAttributesNames = [
                    'weight_g',
                    'length_cm',
                    'width_cm',
                    'height_cm'
                ];
                $importantAttributesIds = Attribute::whereIn('name', $importantAttributesNames)->pluck('id')->toArray();
                $attributesToDeleteIds = Attribute::where('mysklad_uuid', '!=', NULL)->pluck('id')->toArray();
                foreach ($productAttributes as $product_uuid => $attributes) {
                    $product = Product::where(["mysklad_uuid" => $product_uuid])->first();
                    if ($product) {
                        ProductsAttribute::where(['product_id' => $product->id])
                            ->whereNotIn('attribute_id', $importantAttributesIds)
                            ->whereIn('attribute_id', $attributesToDeleteIds)
                            ->delete();
                        foreach ($attributes as $attribute) {
                            $name = $attribute->name;
                            if (is_object($attribute->value)) {
                                $value = $attribute->value->name;
                            } elseif ($attribute->type == "boolean") {
                                $value = $attribute->value ? "да" : "нет";
                            } elseif ($attribute->type == "text") {
                                $value = $attribute->value;
                            } else {
                                continue;
                            }
                            if ($name == "Описание" && $product->description != $value) {
                                $product->description = $value;
//                                $product->seo_description = self::toSeoUrl($value);
                                $product->save();
                            } else if ($name == "Не отображать на сайте") {
                                //TODO smth maybe
                            } elseif (!in_array($name, $importantAttributesNames)) {
                                $attributeAttributeAttribute = Attribute::where(['mysklad_uuid' => $attribute->id, "value" => $value])->first();
//                                $attribute = Attribute::where(['name' => $name, "value" => $value])->first();
                                if (!$attributeAttributeAttribute) {
                                    $attributeAttributeAttribute = new Attribute();
                                    $attributeAttributeAttribute->mysklad_uuid = $attribute->id;
                                    $attributeAttributeAttribute->name = $name;
                                    $attributeAttributeAttribute->value = $value;
                                    $attributeAttributeAttribute->save();
                                }
                                $productAttribute = new ProductsAttribute();
                                $productAttribute->product_id = $product->id;
                                $productAttribute->attribute_id = $attributeAttributeAttribute->id;
                                $productAttribute->save();
                            }
                        }
                    }
                }

                if ($count < $offset + $limit) {
                    $isEnd = true;
                } else {
                    $offset += $limit;
                    $result = $ms->query()
                        ->entity()
                        ->product()
                        ->limit($limit)
                        ->offset($offset)
                        ->get();
                }
            }
        }
        // name -> seo_title
        // attributes -> attributes_attributes && products_attributes
        // salePrices -> products_prices

//        $result = $ms->query()
//            ->report()
//            ->method('stock')
//            ->method('bystore')
////            ->byId('00001c03-5227-11e8-9ff4-315000132d57')
////            ->positions()
//            ->limit(3)
//            ->get();
//
//        foreach ($result->rows as $item) {
//            dd($item->stockByStore[0]);
//        }
//
//        dd($result);
        // stock -> hz
    }
}
