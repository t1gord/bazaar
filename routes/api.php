<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Api\MyskladController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\CategoryApiController;
use \App\Http\Controllers\Api\ProductApiController;
 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('getCategories', [CategoryApiController::class, 'index']);
Route::get('getCategories/{id}', [CategoryApiController::class, 'children']);
Route::get('getCategory/{id}', [CategoryApiController::class, 'show']);

Route::get('getProducts', [ProductApiController::class, 'index']);
Route::get('getProduct/{id}', [ProductApiController::class, 'show']);

Route::get('mysklad/dispatchSyncProducts', [MyskladController::class, 'dispatchSyncProducts']);
Route::get('mysklad/dispatchSyncCategories', [MyskladController::class, 'dispatchSyncCategories']);
//Route::get('mysklad/syncQuantity', [MyskladController::class, 'syncQuantity']);
Route::get('getCities', [CityApiController::class, 'getWithPagination']);
 

// GET /getCategories/ - все категории
// GET /getCategories/{id}/ - дочерние категории
 