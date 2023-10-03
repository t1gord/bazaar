<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CdekApiController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\ConditionReturnController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\DeliveryMethodApiController;
use App\Http\Controllers\Api\MainPageApiController;
use App\Http\Controllers\Api\MyskladController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\PaymentTermController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\RequisiteApiController;
use App\Http\Controllers\Api\RussianPostController;
use App\Http\Controllers\Api\SearchApiController;
use App\Http\Controllers\Api\SeoFilterCategoryApiController;
use App\Http\Controllers\Api\StaticBlockApiController;
use App\Http\Controllers\Api\StaticPageApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;


// Каталог
// - Категории
Route::post('getCategories', [CategoryApiController::class, 'getCategories']);
Route::post('allCategories', [CategoryApiController::class, 'index']);
Route::post('subCategories', [CategoryApiController::class, 'getSubCategories']);

// - Товары
Route::post('getProduct', [ProductApiController::class, 'getProduct']);
Route::post('getProductsList', [ProductApiController::class, 'getProductsList']);
Route::post('getProductsUrl', [ProductApiController::class, 'getProductsUrl']);
Route::post('getProductsCartCount', [ProductApiController::class, 'cartCount']);

// - Seo-фильтры
Route::post('getSeoFilters', [SeoFilterCategoryApiController::class, 'index']);
Route::post('getSeoFilter', [SeoFilterCategoryApiController::class, 'show']);
Route::post('getMenuFilters', [SeoFilterCategoryApiController::class, 'getMenuFilters']);

// МойСклад
Route::get('mysklad/dispatchSyncProducts', [MyskladController::class, 'dispatchSyncProducts']);
Route::get('mysklad/dispatchSyncCategories', [MyskladController::class, 'dispatchSyncCategories']);
Route::get('mysklad/testProducts', [MyskladController::class, 'getProducts']);
Route::get('mysklad/testCategories', [MyskladController::class, 'getCategories']);
//Route::get('mysklad/syncQuantity', [MyskladController::class, 'syncQuantity']);

// Статичные элементы
// - Промо-слайдеры на главной
Route::post('getPromoblock', [MainPageApiController::class, 'getPromoBlock']);
// - Города
Route::post('getCities', [CityApiController::class, 'getCities']);
// - Условия оплаты
Route::post('getPaymentTerms', [PaymentTermController::class, 'getTerms']);
// - Условия возврата
Route::post('getConditionReturns', [ConditionReturnController::class, 'getReturns']);
// - Статичные страницы
Route::post('staticPage', [StaticPageApiController::class, 'show']);
// - Статичные блоки
Route::post('staticBlock', [StaticBlockApiController::class, 'show']);
// - Реквизиты
Route::post('getRequisite', [RequisiteApiController::class, 'getRequisite']);
// - Списки данных


Route::post('orderStatuses', [OrderApiController::class, 'statuses']); // статусы заказа

// Авторизация / Регистрация
Route::post('auth', [UserApiController::class, 'auth']);
Route::post('reg', [UserApiController::class, 'registration']);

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
    // - добавить/удалить из избранного
    Route::post('setFavoriteProduct', [UserApiController::class, 'changeFavoriteProduct']);
    Route::post('unsetFavoriteProduct', [UserApiController::class, 'changeFavoriteProduct']);
    // - импорт избранного из cookie в бд при регистрации/авторизации
    Route::post('importFavoriteProducts', [UserApiController::class, 'importFavoriteFromCookies']);

    // Личный кабинет
    // - Основные данные пользователя
    Route::post('user', [UserApiController::class, 'show']);
    // - обновление данных пользователя
    Route::post('userUpdate', [UserApiController::class, 'update']);
    // - удалить пользователя (soft delete)
    Route::post('userDelete', [UserApiController::class, 'delete']);

    // - Сохраненные способы доставки пользователя
    Route::post('userDeliveries', [DeliveryMethodApiController::class, 'index']);
    // - Способ доставки пользователя детально
    Route::post('userDelivery', [DeliveryMethodApiController::class, 'show']);
    // - добавить/изменить/удалить способ доставки
    Route::post('addUserDelivery', [DeliveryMethodApiController::class, 'action']);
    Route::post('updateUserDelivery', [DeliveryMethodApiController::class, 'action']);
    Route::post('deleteUserDelivery', [DeliveryMethodApiController::class, 'action']);
    // доступные типы доставок
    Route::post('deliveries', [DeliveryController::class, 'deliveries']);

    // - Подписки пользователя
    Route::post('userSubscriptions', [UserApiController::class, 'subscriptions']);

    // - Уведомления пользователя
    Route::post('userNotifications', [UserApiController::class, 'notifications']);
    // - Отметить уведомление как прочтенное
    Route::post('userNotification/read', [UserApiController::class, 'markReadNotification']);
    // - Снять с уведомления отметку прочтенное
    Route::post('userNotification/unread', [UserApiController::class, 'markUnreadNotification']);

    // - Заказы пользователя
    Route::post('orders', [OrderApiController::class, 'list']);
    // - Один заказ
    Route::post('order', [OrderApiController::class, 'show']);
    // - Добавить заказ
    Route::post('addOrder', [OrderApiController::class, 'store']);
    // - Обновить данные заказа
    Route::post('updateOrder', [OrderApiController::class, 'update']);
    // - доступные способы оплаты
    Route::post('payments', [OrderApiController::class, 'payments']);
});

// Корзина
Route::post('cart', [CartApiController::class, 'show']); // получить корзину
Route::post('addCart', [CartApiController::class, 'store']); // добавить товар в корзину
Route::post('changeCart', [CartApiController::class, 'change']); // изменить количество
Route::post('clearCart', [CartApiController::class, 'clear']); // удалить товар из корзины

// Оформления заказа с регистрацией
Route::post('newUserOrder', [OrderApiController::class, 'newUserStore']);

// Поиск
Route::post('search', [SearchApiController::class, 'search']);
