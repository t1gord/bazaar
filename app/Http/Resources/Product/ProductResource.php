<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\Attribute\ProductAttributeResource;
use App\Http\Resources\Category\ProductCategoryResource;
use App\Http\Resources\MediaResource;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Delivery;
use App\Models\ProductAttribute;
use Config;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Helpers\Api\CheckPick;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $additional = $request->input('additional', false);
        $pick = $request->input('pick', false);
        $invertPick = $additional['invertPick'] ?? false;
        $userId = $additional['userId'] ?? ($additional['sessionId'] ?? false);

        $data = [
            'id' => $this->when(
                CheckPick::resource($pick, 'id', $invertPick),
                $this->id
            ),
            'code' => $this->when(
                CheckPick::resource($pick, 'code', $invertPick),
                $this->seo_url
            ),
            'category' => $this->when(
                CheckPick::resource($pick, 'category', $invertPick),
                ProductCategoryResource::collection($this->categories)
            ),
            'title' => $this->when(
                CheckPick::resource($pick, 'title', $invertPick),
                $this->name
            ),
            'description' => $this->when(
                CheckPick::resource($pick, 'description', $invertPick),
                $this->description
            ),
            'isNew' => $this->when(
                CheckPick::resource($pick, 'isNew', $invertPick),
                (bool)ProductAttribute::where('product_id', $this->id)
                    ->where('attribute_id', Attribute::where('name', 'Новинка')->where('active', true)->pluck('id')->first())
                    ->count()
            ),
            'isHit' => $this->when(
                CheckPick::resource($pick, 'isHit', $invertPick),
                (bool)ProductAttribute::where('product_id', $this->id)
                    ->where('attribute_id', Attribute::where('name', 'Хит')->where('active', true)->pluck('id')->first())
                    ->count()
            ),
            'isFavorite' => $this->when(
                CheckPick::resource($pick, 'isFavorite', $invertPick),
                fn() => $userId and $this->favoriteForUsers()->pluck('id')->contains($userId)
            ),
//            'inStock' => $this->when(
//                CheckPick::resource($pick, 'inStock', $invertPick),
//                CatalogHelper::countProductInStock($this->resource)
//            ),
            'cartCount' => $this->when(
                CheckPick::resource($pick, 'cartCount', $invertPick),
                CatalogHelper::countProductInCart($this->id, $userId)
            ),
            'color' => $this->when(
                CheckPick::resource($pick, 'color', $invertPick),
                function () {
                    $attribute = ProductAttribute::where('product_id', $this->id)
                        ->where('attribute_id', Attribute::where('name', 'Цвет')
                            ->where('active', true)
                            ->pluck('id')
                            ->first()
                        )
                        ->with('attributeValue')
                        ->first();
                    if ($attribute)
                        return $attribute->attributeValue->value;

                    return '';
                }
            ),
            'colors' => $this->when(
                CheckPick::resource($pick, 'colors', $invertPick),
                function () {
                    $prods = optional($this->categories()->with(['productsWithColor', 'productsWithColor.color', 'productsWithColor.images'])->first())->productsWithColor;
                    $colors = [];
                    foreach ($prods as $prod) {
                        $colors[] = [
                            'title' => $prod->name,
                            'color' => $prod->color,
                            'code' => $prod->seo_url,
                            'image' => optional($prod->images()->first())->image_path
                        ];
                    }

                    return $colors;
                }
/*                function () {
                    if ($this->categories()->first() !== null)
                        return CatalogHelper::getColors($this->categories()->first(), $this->id);

                    return [];
                }*/
            ),
//            'colorCount' => $this->when(
//                CheckPick::resource($pick, 'colorCount', $invertPick),
//                function () {
//                    if ($this->categories()->first() !== null)
//                        return count(CatalogHelper::getColors($this->categories()->first(), $this->id)) + 1;
//
//                    return 0;
//                }
//            ),
            'article' => $this->when(
                CheckPick::resource($pick, 'article', $invertPick),
                CatalogHelper::getProductArticle($this->id)
            ),
            'measure' => $this->when(
                CheckPick::resource($pick, 'measure', $invertPick),
                CatalogHelper::getProductMeasure($this->id)
            ),
            'props' => $this->when(
                CheckPick::resource($pick, 'props', $invertPick),
                ProductAttributeResource::collection($this->activeAttributes)
            ),
            'deliveryInfo' => $this->when(
                CheckPick::resource($pick, 'deliveryInfo', $invertPick),
                Delivery::all()
            ), // TODO: receive delivery for selected region
            'basePrice' => $this->when(
                CheckPick::resource($pick, 'basePrice', $invertPick),
                $this->base_price
            ),
            'optPrice' => $this->when(
                CheckPick::resource($pick, 'optPrice', $invertPick),
                ['value' => optional($this->optPrice)->opt_price, 'condition' => optional($this->optPrice)->condition]
            ),
            'prices' => $this->when(
                CheckPick::resource($pick, 'prices', $invertPick),
                $this->volume_discount_prices
            ),
            'salePrice' => $this->when(
                CheckPick::resource($pick, 'salePrice', $invertPick),
                optional($this->salePrice)->discount
            ),
            'currency' => $this->when(
                CheckPick::resource($pick, 'currency', $invertPick),
                Config::get('constants.currency')
            ),
            'seoTitle' => $this->when(
                CheckPick::resource($pick, 'seoTitle', $invertPick),
                $this->seo_title
            ),
            'seoDescription' => $this->when(
                CheckPick::resource($pick, 'seoDescription', $invertPick),
                $this->seo_description
            ),
            'seoKeywords' => $this->when(
                CheckPick::resource($pick, 'seoKeywords', $invertPick),
                $this->seo_keywords
            ),
            'images' => MediaResource::collection($this->whenLoaded('images')),
//            'breadcrumbs' => $this->when(
//                CheckPick::resource($pick, 'breadcrumbs', $invertPick),
//                CatalogHelper::breadcrumbs(optional($this->categories->first())->id, product: true)
//            ),
            'url' => $this->when(
                CheckPick::resource($pick, 'url', $invertPick),
                optional($this->url)->url
            ),

        ];

        return $data;
    }
}
