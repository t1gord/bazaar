<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CdekApiController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\ConditionReturnController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\DeliveryMethodApiController;
use App\Http\Controllers\Api\MainPageApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\PaymentTermController;
use App\Http\Controllers\Api\RequisiteApiController;
use App\Http\Controllers\Api\RussianPostController;
use App\Http\Controllers\Api\SearchApiController;
use App\Http\Controllers\Api\SeoFilterCategoryApiController;
use App\Http\Controllers\Api\StaticBlockApiController;
use App\Http\Controllers\Api\StaticPageApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MyskladController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('getCategories', [CategoryApiController::class, 'getCategories']);
Route::post('subCategories', [CategoryApiController::class, 'getSubCategories']);

Route::post('getProducts', [ProductApiController::class, 'getProducts']);
Route::post('getProductsUrl', [ProductApiController::class, 'getProductsUrl']);
Route::post('getProductsCartCount', [ProductApiController::class, 'cartCount']);

Route::post('getSeoFilters', [SeoFilterCategoryApiController::class, 'index']);
Route::post('getSeoFilter', [SeoFilterCategoryApiController::class, 'show']);
Route::post('getMenuFilters', [SeoFilterCategoryApiController::class, 'getMenuFilters']);

Route::get('mysklad/dispatchSyncProducts', [MyskladController::class, 'dispatchSyncProducts']);
Route::get('mysklad/dispatchSyncCategories', [MyskladController::class, 'dispatchSyncCategories']);
Route::get('mysklad/testProducts', [MyskladController::class, 'getProducts']);
Route::get('mysklad/testCategories', [MyskladController::class, 'getCategories']);
//Route::get('mysklad/syncQuantity', [MyskladController::class, 'syncQuantity']);

Route::post('getPromoblock', [MainPageApiController::class, 'getPromoBlock']);

Route::post('auth', [UserApiController::class, 'auth']);
Route::post('reg', [UserApiController::class, 'registration']);
Route::get('refreshToken', [UserApiController::class, 'refreshToken']);

// CDEK
Route::post('cdekCountries', [CdekApiController::class, 'countries']);
Route::post('cdekRegions', [CdekApiController::class, 'regions']);
Route::post('cdekCities', [CdekApiController::class, 'cities']);
Route::post('cdekPvzs', [CdekApiController::class, 'pvzs']);
Route::post('cdekStatus', [CdekApiController::class, 'orderStatus']);
Route::post('cdekCalculateShip', [CdekApiController::class, 'calculateProductShip']);

// Почта России
Route::post('post/offices', [RussianPostController::class, 'getPostOffices']);
Route::post('post/status', [RussianPostController::class, 'getStatus']);
Route::post('post/cost', [RussianPostController::class, 'getCost']);
Route::post('post/period', [RussianPostController::class, 'getPeriod']);

Route::middleware('jwt.user')->group(function () {
    // проверка аутентификации по jwt
    Route::post('authenticate', [UserApiController::class, 'checkAuth']);

    // Избранное
    Route::post('favoriteProducts', [UserApiController::class, 'getFavoriteProducts']);
    // добавить/удалить из избранного
    Route::post('setFavoriteProduct', [UserApiController::class, 'changeFavoriteProduct']);
    Route::post('unsetFavoriteProduct', [UserApiController::class, 'changeFavoriteProduct']);
    // импорт избранных из cookie в бд при регистрации/авторизации
    Route::post('importFavoriteProducts', [UserApiController::class, 'importFavoriteFromCookies']);

    // страница пользователя
    Route::post('user', [UserApiController::class, 'show']);
    // обновление данных пользователя
    Route::post('userUpdate', [UserApiController::class, 'update']);
    // удалить пользователя (soft delete)
    Route::post('userDelete', [UserApiController::class, 'delete']);

    // Сохраненные способы доставки пользователя
    Route::post('userDeliveries', [DeliveryMethodApiController::class, 'index']);
    // Способ доставки детально
    Route::post('userDelivery', [DeliveryMethodApiController::class, 'show']);
    // добавить/изменить/удалить способ доставки
    Route::post('addUserDelivery', [DeliveryMethodApiController::class, 'action']);
    Route::post('updateUserDelivery', [DeliveryMethodApiController::class, 'action']);
    Route::post('deleteUserDelivery', [DeliveryMethodApiController::class, 'action']);
    // Подписки пользователя
    Route::post('userSubscriptions', [UserApiController::class, 'subscriptions']);

    // Уведомления пользователя
    Route::post('userNotifications', [UserApiController::class, 'notifications']);
    // Отметить уведомление как прочтенное
    Route::post('userNotification/read', [UserApiController::class, 'markReadNotification']);
    // Снять с уведомления отметку прочтенное
    Route::post('userNotification/unread', [UserApiController::class, 'markUnreadNotification']);

    Route::post('orders', [OrderApiController::class, 'list']); // get Orders by userId
    Route::post('order', [OrderApiController::class, 'show']); // get Order by id
    Route::post('addOrder', [OrderApiController::class, 'store']); // add new Order from Carts
    Route::post('updateOrder', [OrderApiController::class, 'update']); // update Order by id
});

Route::post('cart', [CartApiController::class, 'show']); // get Cart with items by id or session_id
Route::post('addCart', [CartApiController::class, 'store']); // add item to cart
Route::post('changeCart', [CartApiController::class, 'change']); // update item (quantity) into cart
Route::post('clearCart', [CartApiController::class, 'clear']); // update item (quantity) into cart

Route::post('deliveries', [DeliveryController::class, 'deliveries']);
Route::post('payments', [OrderApiController::class, 'payments']);
Route::post('orderStatuses', [OrderApiController::class, 'statuses']);

Route::post('newUserOrder', [OrderApiController::class, 'newUserStore']);

Route::post('search', [SearchApiController::class, 'search']);

Route::post('getCities', [CityApiController::class, 'getCities']);

Route::post('getPaymentTerms', [PaymentTermController::class, 'getTerms']);

Route::post('getConditionReturns', [ConditionReturnController::class, 'getReturns']);

Route::post('staticPage', [StaticPageApiController::class, 'show']);

Route::post('staticBlock', [StaticBlockApiController::class, 'show']);

Route::post('getRequisite', [RequisiteApiController::class, 'getRequisite']);
