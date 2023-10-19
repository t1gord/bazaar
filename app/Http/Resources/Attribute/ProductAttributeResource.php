<?php

namespace App\Http\Resources\Attribute;

use App\Models\ProductAttribute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductAttributeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var ProductAttribute $this */
        return [
            'title' => $this->attribute->name,
            'value' => $this->attributeValue->value,
        ];
    }
}
