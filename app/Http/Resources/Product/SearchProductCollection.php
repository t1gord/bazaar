<?php

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * @mixin LengthAwarePaginator
 */
class SearchProductCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        $searchResultPage = $request->input('query.detail', false);

        $data = [
            'items' => ($searchResultPage) ? CategoryProductResource::collection($this->collection) : SearchProductResource::collection($this->collection),
        ];

        if (method_exists($this->resource, 'currentPage')) {
            $data['meta'] = [
                'currentPage' => $this->currentPage(),
                'allPages' => $this->lastPage(),
                'totalItems' => $this->total()
            ];
        }

        return $data;
    }
}
