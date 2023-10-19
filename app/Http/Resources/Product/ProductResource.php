<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Http\Resources\Attribute\ProductAttributeResource;
use App\Http\Resources\Category\ProductCategoryResource;
use App\Http\Resources\MediaResource;
use App\Models\Attribute;
use App\Models\Delivery;
use App\Models\ProductAttribute;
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
        $additional = $request->input('additional');
        $pick = $request->input('pick');
        $invertPick = $additional['invertPick'] ?? false;
        $userId = $additional['userId'] ?? ($additional['sessionId'] ?? false);

        $data = [
            'id' => $this->when(
                CheckPick::resource('id', $pick, $invertPick),
                $this->id
            ),
            'code' => $this->when(
                CheckPick::resource('code', $pick, $invertPick),
                $this->seo_url
            ),
            'category' => $this->when(
                CheckPick::resource('category', $pick, $invertPick),
                ProductCategoryResource::collection($this->categories)
            ),
            'title' => $this->when(
                CheckPick::resource('title', $pick, $invertPick),
                $this->name
            ),
            'description' => $this->when(
                CheckPick::resource('description', $pick, $invertPick),
                $this->description
            ),
            'isNew' => $this->when(
                CheckPick::resource('isNew', $pick, $invertPick),
                (bool)ProductAttribute::where('product_id', $this->id)
                    ->where('attribute_id', Attribute::where('name', 'Новинка')->where('active', true)->pluck('id')->first())
                    ->count()
            ),
            'isHit' => $this->when(
                CheckPick::resource('isHit', $pick, $invertPick),
                (bool)ProductAttribute::where('product_id', $this->id)
                    ->where('attribute_id', Attribute::where('name', 'Хит')->where('active', true)->pluck('id')->first())
                    ->count()
            ),
            'isFavorite' => $this->when(
                CheckPick::resource('isFavorite', $pick, $invertPick),
                fn() => $userId and $this->favoriteForUsers()->pluck('id')->contains($userId)
            ),
            'cartCount' => $this->when(
                CheckPick::resource('cartCount', $pick, $invertPick),
                CatalogHelper::countProductInCart($this->id, $userId)
            ),
            'color' => $this->when(
                CheckPick::resource('color', $pick, $invertPick),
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
                CheckPick::resource('colors', $pick, $invertPick),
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
            ),
            'article' => $this->when(
                CheckPick::resource('article', $pick, $invertPick),
                CatalogHelper::getProductArticle($this->id)
            ),
            'measure' => $this->when(
                CheckPick::resource('measure', $pick, $invertPick),
                CatalogHelper::getProductMeasure($this->id)
            ),
            'props' => $this->when(
                CheckPick::resource('props', $pick, $invertPick),
                ProductAttributeResource::collection($this->activeAttributes)
            ),
            'deliveryInfo' => $this->when(
                CheckPick::resource('deliveryInfo', $pick, $invertPick),
//                function () use ($city) {
//                    return City::find($city);
//                }
                Delivery::all()
            ), // TODO: receive delivery for selected region
            'basePrice' => $this->when(
                CheckPick::resource('basePrice', $pick, $invertPick),
                $this->base_price
            ),
            'optPrice' => $this->when(
                CheckPick::resource('optPrice', $pick, $invertPick),
                ['value' => optional($this->optPrice)->opt_price, 'condition' => optional($this->optPrice)->condition]
            ),
            'prices' => $this->when(
                CheckPick::resource('prices', $pick, $invertPick),
                $this->volume_discount_prices
            ),
            'salePrice' => $this->when(
                CheckPick::resource('salePrice', $pick, $invertPick),
                optional($this->salePrice)->discount
            ),
            'currency' => $this->when(
                CheckPick::resource('currency', $pick, $invertPick),
                config('constants.currency')
            ),
            'seoTitle' => $this->when(
                CheckPick::resource('seoTitle', $pick, $invertPick),
                $this->seo_title
            ),
            'seoDescription' => $this->when(
                CheckPick::resource('seoDescription', $pick, $invertPick),
                $this->seo_description
            ),
            'seoKeywords' => $this->when(
                CheckPick::resource('seoKeywords', $pick, $invertPick),
                $this->seo_keywords
            ),
            'images' => MediaResource::collection($this->whenLoaded('images')),
            'url' => $this->when(
                CheckPick::resource('url', $pick, $invertPick),
                optional($this->url)->url
            ),

        ];

        return $data;
    }
}
