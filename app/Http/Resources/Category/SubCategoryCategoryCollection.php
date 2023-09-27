<?php

namespace App\Http\Resources\Category;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Collection;

class SubCategoryCategoryCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array(
            'data' => SubCategoryCategoryResource::collection($this->collection),
            'meta' => array(
                'currentPage' => $this->currentPage(),
                'allPages' => $this->lastPage(),
                'totalItems' => $this->total()
            )
        );
    }

    public function toResponse($request): JsonResponse|AnonymousResourceCollection
    {
        return SubCategoryCategoryResource::collection($this->collection)->additional([
            'meta' => array(
                'currentPage' => $this->currentPage(),
                'allPages' => $this->lastPage(),
                'totalItems' => $this->total()
            )
        ]);

        $data = SubCategoryCategoryResource::collection($this->collection);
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
