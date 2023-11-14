<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\SeoFilterCategoryMenuRequest;
use App\Http\Requests\SeoFilterCategoryRequest;
use App\Http\Requests\SeoFilterCategoryShowRequest;
use App\Http\Resources\Category\FilterLinksCategoryResource;
use App\Http\Resources\Category\SeoFilterCategoryResource;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Models\Category;
use App\Models\Product;
use App\Models\SeoFilterCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use stdClass;

class SeoFilterCategoryApiController extends ApiController
{
    /**
     * SEO-фильтры для категории
     *
     * @param SeoFilterCategoryRequest $request
     * @return JsonResponse
     */
    public function index(SeoFilterCategoryRequest $request): JsonResponse
    {
        return $this->sendResponse(
            FilterLinksCategoryResource::collection(
                Category::find($request->input('query.categoryId'))->seoFilters
            )
        );
    }


    /**
     * Данные SEO-фильтра с товарами
     *
     * @param SeoFilterCategoryShowRequest $request
     * @param null $filterBlock
     * @return Builder|Product|JsonResponse|stdClass|null
     */
    public function show(SeoFilterCategoryShowRequest $request, $filterBlock = null): Builder|Product|JsonResponse|stdClass|null
    {
        $categoryId = $request->input('query.categoryId');
        $seoFilter = $request->input('query.seoFilter');
        $url = $request->input('query.url');
        $productsFilter = $request->input('query.productsFilter');
        $orderBy = $request->input('additional.orderBy');

        $additional = $request->input('additional');

        // получаем настройки фильтра
        if ($url) {
            $seoFilterCategory = SeoFilterCategory::whereRelation('url', 'url', '=', $url)->first();

            if (!$seoFilterCategory) {
                return $this->sendError('SeoFilter with this url was not found', ErrorCode::Exists, 404);
            }

        } else {
            $seoFilterCategory = SeoFilterCategory::where('seo_url', $seoFilter)->where('category_id', $categoryId)->first();

            if (!$seoFilterCategory) {
                return $this->sendError('SeoFilter with this seoFilter and categoryId was not found', ErrorCode::Exists, 404);
            }
        }


        $filter = $seoFilterCategory->filter;

        if ($filter) {
            $categoryId = $categoryId ?? $seoFilterCategory->category_id;

            if (!$categoryId) {
                $productsQuery = Product::query();
            } else {
                $productCategoryIds = Category::find($categoryId)->descendants()->pluck('id')->push($categoryId);

                $productsQuery = Product::whereHas('categories', function ($query) use ($productCategoryIds) {
                    $query->whereIn('category_id', $productCategoryIds);
                });
            }

            foreach ($filter as $attribute => $value) {
                $productsQuery->whereHas('attributes', function ($query) use ($attribute, $value) {
                    if (is_array($value)) {
                        $minValue = $value[0];
                        $maxValue = $value[1];
                        $query->whereHas('attributeValue', function ($q) use ($attribute, $minValue, $maxValue) {
                            $q->where('attribute_id', $attribute)
                                ->where(function ($q) use ($minValue, $maxValue) {
                                    $q->whereRaw('value BETWEEN ? AND ?', [$minValue, $maxValue]);
                                });
                        });
                    } else {
                        $query->where('attribute_id', $attribute)->where('value_id', $value);
                    }
                });
            }
        }


        if ($filterBlock)
            return $productsQuery ?? null;

        $response = new stdClass();

        $response->ok = true;
        $response->data = new SeoFilterCategoryResource($seoFilterCategory);


        if ($filter) {
            if ($productsFilter)
                $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

            if ($orderBy) {
                $productsQuery = CatalogHelper::setOrderBy($productsQuery, $orderBy);
            } else {
                $productsQuery = $productsQuery->orderBy('id');
            }


            $response->data->productsCount = $productsQuery->count();

            if (isset($additional['limit'])) {
                $perPage = $additional['limit'];
                $currentPage = $additional['page'] ?? 1;

                $response->products = new ProductCollection($productsQuery->paginate(perPage: $perPage, page: $currentPage));
            } else {
                $response->products = CategoryProductResource::collection($productsQuery->get());
            }
        }


        return $response;
    }


    /**
     * Получить блок фильтра для страницы Seo-фильтра
     *
     * @param SeoFilterCategoryShowRequest $request
     * @return JsonResponse
     */
    public function getFilters(SeoFilterCategoryShowRequest $request): JsonResponse
    {
        $productsQuery = $this->show($request, true);

        if ($productsQuery) {
            $productsIds = $productsQuery
                ->with(['activeAttributes', 'activeAttributes.attributeValue', 'activeAttributes.attribute'])
                ->select(['id', 'mysklad_uuid', 'base_price'])
                ->get();

            return $this->sendResponse(
                CatalogHelper::getCategoryFilters($productsIds, $request)
            );
        }

        return $this->sendResponse([]);
    }


    /**
     * Список SEO фильтров по типу (свойству) для показа в меню
     *
     * @param SeoFilterCategoryMenuRequest $request
     * @return JsonResponse
     */
    public function getMenuFilters(SeoFilterCategoryMenuRequest $request): JsonResponse
    {
        return $this->sendResponse(
            FilterLinksCategoryResource::collection(
                SeoFilterCategory::where('filter_type', $request->input('query.filterType'))->get()
            ));
    }
}
