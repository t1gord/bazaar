<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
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
        SearchRequest            $request,
        SearchProductRepository  $searchProductRepository,
        SearchCategoryRepository $searchCategoryRepository
    ): JsonResponse
    {
        $response = new \stdClass();
        $response->products = $searchProductRepository->getFoundProducts($request);
        $response->categories = $searchCategoryRepository->getFoundCategories($request);

        if ($request->input('query.detail', false)) {
            $response->filterBlock = $this->filterBlock($request, $searchProductRepository);
        }

        return $this->sendResponse($response);
    }


    /**
     * @param SearchRequest $request
     * @param SearchProductRepository $searchProductRepository
     * @return JsonResponse
     */
    public function filterBlock(SearchRequest $request, SearchProductRepository $searchProductRepository): JsonResponse
    {
        return $this->sendResponse(
            CatalogHelper::getCategoryFilters(
                $searchProductRepository->getFoundProductCollection($request),
                $request
            )
        );
    }
}
