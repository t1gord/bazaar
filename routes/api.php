<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CdekApiController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\DeliveryMethodApiController;
use App\Http\Controllers\Api\MainPageApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\SearchApiController;
use App\Http\Controllers\Api\SeoFilterCategoryApiController;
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
Route::get('refreshToken', [UserApiController::class, 'refreshToken']);


Route::post('cdek/countries', [CdekApiController::class, 'countries']);
Route::post('cdek/regions', [CdekApiController::class, 'regions']);
Route::post('cdek/cities', [CdekApiController::class, 'cities']);
Route::post('cdek/pvzs', [CdekApiController::class, 'pvzs']);
Route::post('cdek/status', [CdekApiController::class, 'orderStatus']);

Route::post('cdek/calculateProductShip', [CdekApiController::class, 'calculateProductShip']);


Route::post('user/favoriteProducts', [UserApiController::class, 'getFavoriteProducts']);
Route::middleware('jwt.user')->group(function () {

    Route::post('user/setFavoriteProduct', [UserApiController::class, 'setFavoriteProduct']);
    Route::post('user/unsetFavoriteProduct', [UserApiController::class, 'unsetFavoriteProduct']);

    Route::post('user', [UserApiController::class, 'show']);
    Route::post('userUpdate', [UserApiController::class, 'update']);

    Route::post('user/deliveryMethods', [DeliveryMethodApiController::class, 'index']);
    Route::post('user/deliveryMethod', [DeliveryMethodApiController::class, 'show']);
    Route::put('user/deliveryMethod', [DeliveryMethodApiController::class, 'store']);
    Route::patch('user/deliveryMethod', [DeliveryMethodApiController::class, 'update']);
    Route::post('user/deleteDeliveryMethod', [DeliveryMethodApiController::class, 'destroy']);

    Route::post('user/orders', [OrderApiController::class, 'index']); // get Orders by userId
    Route::post('order', [OrderApiController::class, 'show']); // get Order by id
    Route::put('order', [OrderApiController::class, 'store']); // add new Order from Carts
    Route::patch('order', [OrderApiController::class, 'update']); // update Order by id
});

Route::post('cart', [CartApiController::class, 'show']); // get Cart with items by id or session_id
Route::post('addCart', [CartApiController::class, 'store']); // add item to cart
Route::post('changeCart', [CartApiController::class, 'change']); // update item (quantity) into cart
Route::post('clearCart', [CartApiController::class, 'clear']); // update item (quantity) into cart

Route::post('search', [SearchApiController::class, 'search']);

Route::post('getCities', [CityApiController::class, 'getCities']);
