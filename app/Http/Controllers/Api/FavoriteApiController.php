<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Api\CatalogHelper;
use App\Helpers\Api\Favorite;
use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\FavoriteGetRequest;
use App\Http\Requests\FavoriteRequest;
use App\Http\Requests\ImportFavoriteRequest;
use App\Http\Resources\Product\CategoryProductResource;
use App\Models\User;
use App\Models\UserFavoriteProduct;
use Illuminate\Http\JsonResponse;

class FavoriteApiController extends ApiController
{
    /**
     * Получить избранные товары пользователя
     *
     * @param FavoriteGetRequest $request
     * @return JsonResponse
     */
    public function get(FavoriteGetRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $productsFilter = $request->input('query.productsFilter');
        $orderBy = $request->input('additional.orderBy');

        $productsQuery = $user->favorite()->with([
            'images',
            'url',
            'categories',
            'isNew',
            'isHit',
            'favoriteForUsers',
            'color',
            'salePrice',
        ]);

        if ($productsFilter)
            $productsQuery = CatalogHelper::filter($productsQuery, $productsFilter);

        if ($orderBy)
            $productsQuery = CatalogHelper::setOrderBy($productsQuery, $orderBy);

        return $this->sendResponse(
            CategoryProductResource::collection(
                $productsQuery->get()
            )
        );
    }


    /**
     * Добавить товар в избранное
     *
     * @param FavoriteRequest $request
     * @return JsonResponse
     */
    public function add(FavoriteRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        try {
            UserFavoriteProduct::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'product_id' => $request->input('query.productId')
                ]
            );

            return $this->sendResponse("Product ID:{$request->input('query.productId')} added to favorites");
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }

    }


    /**
     * Удалить товар из избранного
     *
     * @param FavoriteRequest $request
     * @return JsonResponse
     */
    public function delete(FavoriteRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        try {
            UserFavoriteProduct::where([
                'user_id' => $user->id,
                'product_id' => $request->input('query.productId')
            ])->delete();

            return $this->sendResponse("Product ID:{$request->input('query.productId')} deleted from favorites");
        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(), code: $e->getCode());
        }

    }


    /**
     * Импортировать избранные товары из cookies в БД
     *
     * @param ImportFavoriteRequest $request
     * @return JsonResponse
     */
    public function importFavoriteFromCookies(ImportFavoriteRequest $request): JsonResponse
    {
        $user = User::find($request->input('query.userId'));

        if (!$this->checkAccess($request, $user))
            return $this->sendError('Access denied', ErrorCode::Access, 403);


        $return = Favorite::importFromCookie($request->input('query'), $user->id);

        if ($return !== true) {
            return $this->sendError($return->getMessage(), $return->getCode());
        }

        return $this->sendResponse('import was successful');
    }


    /**
     * Импортировать избранные товары из cookies в БД при оформлении заказа новым пользователем
     *
     * @param $request
     * @param $userId
     * @return JsonResponse
     */
    public function importFavoriteFromCookiesNewUserOrder($request, $userId = null): JsonResponse
    {
        if (!$userId)
            return $this->sendError('The user was not created');

        $return = Favorite::importFromCookie($request->input('query'));

        if ($return !== true) {
            return $this->sendError($return->getMessage(), $return->getCode());
        }

        return $this->sendResponse('import was successful');
    }
}
