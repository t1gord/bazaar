<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Resources\Category\ProductCategoryResource;
use App\Http\Resources\MediaResource;
use App\Models\Attribute;
use App\Models\ProductAttribute;
use Config;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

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
                CheckPick::resource($pick, 'id', $invertPick),
                $this->id
            ),
            'code' => $this->when(
                CheckPick::resource($pick, 'code', $invertPick),
                $this->seo_url
            ),
            'category' => $this->when(
                CheckPick::resource($pick, 'category', $invertPick),
                ProductCategoryResource::collection($this->categories()->withCount('productsWithColor')->get())
            ),
            'title' => $this->when(
                CheckPick::resource($pick, 'title', $invertPick),
                $this->name
            ),
            'isNew' => $this->when(
                CheckPick::resource($pick, 'isNew', $invertPick),
                (bool) ProductAttribute::where('product_id', $this->id)
                    ->where('attribute_id', Attribute::where('name', 'Новинка')->where('active', true)->pluck('id')->first())
                    ->count()
            ),
            'isHit' => $this->when(
                CheckPick::resource($pick, 'isHit', $invertPick),
                (bool) ProductAttribute::where('product_id', $this->id)
                    ->where('attribute_id', Attribute::where('name', 'Хит')->where('active', true)->pluck('id')->first())
                    ->count()
            ),
            'isFavorite' => $this->when(
                CheckPick::resource($pick, 'isFavorite', $invertPick),
                fn() => $userId and $this->favoriteForUsers()->pluck('id')->contains($userId)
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
            'measure' => $this->when(
                CheckPick::resource($pick, 'measure', $invertPick),
                CatalogHelper::getProductMeasure($this->id)
            ),
            'basePrice' => $this->when(
                CheckPick::resource($pick, 'basePrice', $invertPick),
                $this->base_price
            ),
            'prices' => $this->when(
                CheckPick::resource($pick, 'prices', $invertPick),
                $this->volume_discount_prices
            ),
            'salePrice' => optional($this->salePrice)->discount,
            'currency' => $this->when(
                CheckPick::resource($pick, 'currency', $invertPick),
                Config::get('constants.currency')
            ),
            'images' => MediaResource::collection($this->images),
        ];

        if($isSeoFilter) {
            $data['url'] = $this->when(
                CheckPick::resource($pick, 'url', $invertPick),
                optional($this->url)->url
            );
        }

        return $data;
    }
}
