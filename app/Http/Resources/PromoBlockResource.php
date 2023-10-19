<?php

namespace App\Http\Resources;

use App\Models\MainPromoBlock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin MainPromoBlock
 */
class PromoBlockResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(
            parent::toArray($request),
            [
                'sliders' => SliderResource::collection($this->sliders)
            ]
        );
    }
}
