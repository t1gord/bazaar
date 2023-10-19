<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;

class SubCategoryCategoryCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var LengthAwarePaginator|ResourceCollection $this */

        return array(
            'data' => SubCategoryCategoryResource::collection($this->collection),
            'meta' => array(
                'currentPage' => $this->currentPage(),
                'allPages' => $this->lastPage(),
                'totalItems' => $this->total()
            )
        );
    }
}
