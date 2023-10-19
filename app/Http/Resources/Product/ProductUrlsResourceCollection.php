<?php

namespace App\Http\Resources\Product;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ProductUrlsResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var LengthAwarePaginator|ResourceCollection $this */
        
        return [
            'data' => ProductUrlsResource::collection($this->collection),
            'meta' => [
                'currentPage' => $this->currentPage(),
                'allPages' => $this->lastPage(),
                'totalItems' => $this->total()
            ]
        ];
    }

    public function toResponse($request)
    {
        $data = ProductUrlsResource::collection($this->collection);
        if ($data instanceof Collection) {
            $data = $data->all();
        }

        $paginated = $this->resource->toArray();

        $json = array_merge_recursive(
            [
                self::$wrap => $data
            ],
            [
                'meta' => [
                    'currentPage' => $paginated['current_page'] ?? null,
                    'allPages' => $paginated['last_page'] ?? null,
                    'totalItems' => $paginated['total'] ?? null,
                ]
            ],
            $this->with($request),
            $this->additional
        );

        $status = $this->resource instanceof Model && $this->resource->wasRecentlyCreated ? 201 : 200;

        return response()->json($json, $status);
    }
}
