<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ProductCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => CategoryProductResource::collection($this->collection),
            'meta' => [
                'currentPage' => $this->currentPage(),
                'allPages' => $this->lastPage(),
                'totalItems' => $this->total()
            ]
        ];
    }
}
