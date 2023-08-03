<?php

namespace App\Http\Resources\Product;

use App\Helpers\Api\CheckPick;
use App\Http\Resources\Category\ProductCategoryResource;
use App\Http\Resources\MediaResource;
use App\Models\Attribute;
use App\Models\ProductAttribute;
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
        $additional = $request->input('additional', false);

        $pick = $request->input('pick', false);
        $invertPick = $additional['invertPick'] ?? false;

        if(isset($pick['products'])) {
            $pick = $pick['products'];

            if ($pick === true)
                $invertPick = false;
        }


        $userId = $additional['user_id'] ?? ($additional['session_id'] ?? false);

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
            'inStock' => $this->when(
                CheckPick::resource($pick, 'inStock', $invertPick),
                true
            ),
            'isFavorite' => $this->when(
                CheckPick::resource($pick, 'isFavorite', $invertPick),
                fn() => $userId and $this->favoriteForUsers()->pluck('id')->contains($userId)
            ),
            'cartCount' => $this->when(
                CheckPick::resource($pick, 'cartCount', $invertPick),
                0
//                (Cart::where('product_id', $this->id)
//                    ->where('session_id', $additional['session_id']) //TODO: получать реальную сессию
//                    ->pluck('quantity')->first()) ?: 0
            ),
            'colors' => $this->when(
                CheckPick::resource($pick, 'colors', $invertPick),
                []
            ),
            'colorCount' => $this->when(
                CheckPick::resource($pick, 'colorCount', $invertPick),
                0
            ),
            'basePrice' => $this->when(
                CheckPick::resource($pick, 'basePrice', $invertPick),
                $this->base_price
            ),
            'discountPrice' => $this->when(
                CheckPick::resource($pick, 'discountPrice', $invertPick),
                $this->personal_discount_price
            ),
            'valueType' => $this->when(
                CheckPick::resource($pick, 'valueType', $invertPick),
                '₽'
            ),
//            'images' => MediaResource::collection($this->whenLoaded('images')),
            'images' => MediaResource::collection($this->images),
        ];

        return $data;
    }
}
