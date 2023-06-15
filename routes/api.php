<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CdekApiController;
use App\Http\Controllers\Api\MainPageApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Api\MyskladController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\CategoryApiController;
use \App\Http\Controllers\Api\ProductApiController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('getCategories', [CategoryApiController::class, 'getCategories']);

// for test
//Route::get('getCategories/{id}', [CategoryApiController::class, 'children']);
//Route::get('getCategory/{id}', [CategoryApiController::class, 'show']);

Route::get('getProducts', [ProductApiController::class, 'getProducts']);
//Route::get('getProduct/{id}', [ProductApiController::class, 'show']);

Route::get('mysklad/dispatchSyncProducts', [MyskladController::class, 'dispatchSyncProducts']);
Route::get('mysklad/dispatchSyncCategories', [MyskladController::class, 'dispatchSyncCategories']);
//Route::get('mysklad/syncQuantity', [MyskladController::class, 'syncQuantity']);
Route::get('getCities', [CityApiController::class, 'getWithPagination']);
Route::get('getPromoblock', [MainPageApiController::class, 'getPromoblocks']);

Route::post('auth', [UserApiController::class, 'auth']);
Route::post('getUser', [UserApiController::class, 'show']);
Route::post('setUser', [UserApiController::class, 'update']);
Route::get('refreshToken', [UserApiController::class, 'refreshToken']);

Route::get('cdek/countries', [CdekApiController::class, 'countries']);
Route::get('cdek/regions', [CdekApiController::class, 'regions']);
Route::get('cdek/cities', [CdekApiController::class, 'cities']);
Route::get('cdek/pvzs', [CdekApiController::class, 'pvzs']);

Route::get('cdek/calculateProductShip', [CdekApiController::class, 'calculateProductShip']);

Route::middleware([
    'jwt.user'
])->get('user/favoriteProducts', [UserApiController::class, 'getFavoriteProducts']);

Route::middleware([
    'jwt.user'
])->post('user/setFavoriteProduct', [UserApiController::class, 'setFavoriteProduct']);

Route::middleware([
    'jwt.user'
])->post('user/unsetFavoriteProduct', [UserApiController::class, 'unsetFavoriteProduct']);

Route::get('order', [OrderApiController::class, 'show']); // get Order by id
Route::put('order', [OrderApiController::class, 'store']); // add new Order from Carts
Route::patch('order', [OrderApiController::class, 'update']); // update Order by id

Route::get('cart', [CartApiController::class, 'show']); // get Cart with items by id or session_id
Route::put('cart', [CartApiController::class, 'store']); // add item to cart
