<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\CheckPick;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\Category\BreadcrumbsCategoryResource;
use App\Http\Resources\Category\CategoryCategoryCollection;
use App\Http\Resources\Category\CategoryCategoryResource;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Category\SubCategoryCategoryResource;
use App\Http\Resources\PopularCategoryResource;
use App\Http\Resources\Product\CategoryProductResource;
use App\Http\Resources\Product\ProductCollection;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $pick = $request->input('pick');

        $query = Category::query()
            ->whereNull('parent_id')
            ->where('active', '=', true)
            ->with('children');

        $invertPick = (bool)$request->input('additional.invertPick', false);

        $query = CheckPick::category($query, $pick, $invertPick);

        return $this->sendResponse(new CategoryCategoryCollection($query->orderBy('sort')->get()));
    }


    /**
     * Дочерние категории (первые потомки)
     *
     * @param CategoryRequest $request
     * @return JsonResponse
     */
    public function getSubCategories(CategoryRequest $request): JsonResponse
    {
        $parentId = $request->input('query.id') ?? CatalogHelper::getIdByUrl($request->input('query.chainUrl'));

        $parent = Category::where('id', $parentId)
            ->where('active', true)
            ->with([
                'url',
                'children',
                'children.url',
            ])
            ->withCount('products')
            ->first();

        $subcategories = $parent->children()
            ->where('active', true)
            ->with('descendants')
            ->withCount([
                'products',
                'productsWithColor'
            ]);

        $perPage = $request->input('additional.limit');

        $currentPage = $request->input('additional.page', 1);

        if ($perPage) {
            $return = $subcategories->paginate(perPage: $perPage, page: $currentPage);
        } else {
            $return = $subcategories->get();
        }

        return $this->sendResponse(SubCategoryCategoryResource::collection($return));
    }


    /**
     * Получить категорию с товарами
     *
     * @param CategoryRequest $request
     * @return AnonymousResourceCollection
     */
    public function getCategories(CategoryRequest $request): AnonymousResourceCollection
    {
        $categoryId = $request->input('query.id') ?? CatalogHelper::getIdByUrl($request->input('query.chainUrl'));
        $productsFilter = $request->input('query.productsFilter');

        $orderBy = $request->input('additional.orderBy');
        $invertPick = $request->input('additional.invertPick', false);

        $pick = $request->input('pick');

        $additionalToResource = ['ok' => true];

        // Начало построения запроса получения этой категории
        if ($productsFilter) {
            $categoryQuery = Category::where('id', $categoryId)
                ->where('active', true)
                ->with(['products', 'productsWithColor'])
                ->withCount('products');

            $category = $categoryQuery->get();

            $response = BreadcrumbsCategoryResource::collection($category);
        } else {
            $categoryQuery = Category::where('id', $categoryId)
                ->where('active', true)
                ->with([
                    'images',
                    'url',
                    'productsWithColor',
                    'products',
                ])
                ->withCount('products');

            $category = $categoryQuery->get();

            $response = CategoryResource::collection($category);
        }


        if (CheckPick::resource('products', $pick, $invertPick)) {
            $productsQuery = CatalogHelper::getCategoryProductsQuery($category->first(), $request->input('additional', []));

            if ($productsFilter)
                $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

            if ($orderBy)
                $productsQuery = CatalogHelper::setOrderBy($productsQuery, $orderBy);



            $perPage = $request->input('additional.limit');

            if ($perPage) {
                $currentPage = $request->input('additional.page', 1);

                $products = new ProductCollection($productsQuery->orderBy('id')->paginate(perPage: $perPage, page: $currentPage));
            } else {
                $products = CategoryProductResource::collection($productsQuery->orderBy('id')->get());
            }

            $additionalToResource['products'] = $products;
        }


        if ($additionalToResource)
            $response->additional($additionalToResource);


        return $response;
    }


    /**
     * Получить блок фильтра категории
     *
     * @param CategoryRequest $request
     * @return JsonResponse
     */
    public function getFilters(CategoryRequest $request): JsonResponse
    {
        $categoryId = $request->input('query.id') ?? CatalogHelper::getIdByUrl($request->input('query.chainUrl'));

        $productsQuery = CatalogHelper::getCategoryProductsQuery(
            category: Category::where('id', $categoryId)->where('active', true)->first(),
            pick: $request->input('pick'),
            additional: $request->input('additional', [])
        );

        $productsIds = $productsQuery
            ->with(['activeAttributes', 'activeAttributes.attributeValue', 'activeAttributes.attribute'])
            ->select(['id', 'mysklad_uuid', 'base_price'])
            ->get();

        return $this->sendResponse(
            CatalogHelper::getCategoryFilters($productsIds, $request)
        );
    }


    /**
     * @param CategoryRepository $categoryRepository
     * @return JsonResponse
     */
    public function getPopular(CategoryRepository $categoryRepository): JsonResponse
    {
        return $this->sendResponse(
            PopularCategoryResource::collection($categoryRepository->listForPopularInSearch())
        );
    }
}
