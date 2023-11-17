<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Resources\Category\ProductCategoryResource;
use App\Http\Resources\MediaResource;
use App\Models\Attribute;
use App\Models\Product;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class CategoryProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $query = $request->input('query');
        $additional = $request->input('additional');
        $pick = $request->input('pick');
        $invertPick = $additional['invertPick'] ?? false;
        $showBreadcrumbs = $additional['breadcrumbs'] ?? true;

        $isSeoFilter = (isset($query['seoFilter']) or $showBreadcrumbs);

        if(isset($pick['products'])) {
            $pick = $pick['products'];

            if ($pick === true)
                $invertPick = false;
        }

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
                ProductCategoryResource::collection($this->categories()->withCount('productsWithColor')->get())
            ),
            'title' => $this->when(
                CheckPick::resource('title', $pick, $invertPick),
                $this->name
            ),
            'isNew' => $this->when(
                CheckPick::resource('isNew', $pick, $invertPick),
//                (bool) ProductAttribute::where('product_id', $this->id)
//                    ->where('attribute_id', Attribute::where('name', 'Новинка')->where('active', true)->pluck('id')->first())
//                    ->count()
                (bool) $this->isNew?->count()
            ),
            'isHit' => $this->when(
                CheckPick::resource('isHit', $pick, $invertPick),
//                (bool) ProductAttribute::where('product_id', $this->id)
//                    ->where('attribute_id', Attribute::where('name', 'Хит')->where('active', true)->pluck('id')->first())
//                    ->count()
                (bool) $this->isHit?->count()
            ),
            'isFavorite' => $this->when(
                CheckPick::resource('isFavorite', $pick, $invertPick),
                fn() => $userId and $this->favoriteForUsers()->pluck('id')->contains($userId)
            ),
            'color' => $this->when(
                CheckPick::resource('color', $pick, $invertPick),
                $this->color
//                function () {
//                    $attribute = ProductAttribute::where('product_id', $this->id)
//                        ->where('attribute_id', Attribute::where('name', 'Цвет')
//                            ->where('active', true)
//                            ->pluck('id')
//                            ->first()
//                        )
//                        ->with('attributeValue')
//                        ->first();
//                    if ($attribute)
//                        return $attribute->attributeValue->value;
//
//                    return '';
//                }
            ),
            'measure' => $this->when(
                CheckPick::resource('measure', $pick, $invertPick),
                CatalogHelper::getProductMeasure($this->id)
            ),
            'basePrice' => $this->when(
                CheckPick::resource('basePrice', $pick, $invertPick),
                $this->base_price
            ),
            'prices' => $this->when(
                CheckPick::resource('prices', $pick, $invertPick),
                $this->volume_discount_prices
            ),
            'salePrice' => $this->salePrice?->discount,
            'currency' => $this->when(
                CheckPick::resource('currency', $pick, $invertPick),
                config('constants.currency')
            ),
            'images' => MediaResource::collection($this->images),
        ];

        if($isSeoFilter) {
            $data['url'] = $this->when(
                CheckPick::resource('url', $pick, $invertPick),
                optional($this->url)->url
            );
        }

        return $data;
    }
}
