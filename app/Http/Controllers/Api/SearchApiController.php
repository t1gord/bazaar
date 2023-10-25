<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\SearchRequest;
use App\Repositories\SearchCategoryRepository;
use App\Repositories\SearchProductRepository;
use Illuminate\Http\JsonResponse;

class SearchApiController extends ApiController
{
    /**
     * @param SearchRequest $request
     * @param SearchProductRepository $searchProductRepository
     * @param SearchCategoryRepository $searchCategoryRepository
     * @return JsonResponse
     */
    public function search(
        SearchRequest $request,
        SearchProductRepository $searchProductRepository,
        SearchCategoryRepository $searchCategoryRepository
    ): JsonResponse
    {
        $response = new \stdClass();
        $response->products = $searchProductRepository->getFoundProducts($request);
        $response->categories = $searchCategoryRepository->getFoundCategories($request->input('query.q'));

        return $this->sendResponse($response);
    }
}
