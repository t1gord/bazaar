<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CdekApiController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\ConditionReturnController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\DeliveryMethodApiController;
use App\Http\Controllers\Api\FavoriteApiController;
use App\Http\Controllers\Api\LoginApiController;
use App\Http\Controllers\Api\MainPageApiController;
use App\Http\Controllers\Api\MyskladController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\PaymentTermController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\RegistrApiController;
use App\Http\Controllers\Api\RequisiteApiController;
use App\Http\Controllers\Api\RussianPostController;
use App\Http\Controllers\Api\SearchApiController;
use App\Http\Controllers\Api\SeoFilterCategoryApiController;
use App\Http\Controllers\Api\StaticBlockApiController;
use App\Http\Controllers\Api\StaticPageApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\UserNotificationsApiController;
use App\Http\Controllers\Api\UserSubscriptionsApiController;
use Illuminate\Support\Facades\Route;


// Каталог
// - Категории
Route::post('getCategories', [CategoryApiController::class, 'getCategories']);
Route::post('allCategories', [CategoryApiController::class, 'index']);
Route::post('subCategories', [CategoryApiController::class, 'getSubCategories']);
Route::post('getCategoryFilters', [CategoryApiController::class, 'getFilters']);

// - Товары
Route::post('getProduct', [ProductApiController::class, 'getProduct']);
Route::post('getProductsList', [ProductApiController::class, 'getProductsList']);
Route::post('getProductsUrl', [ProductApiController::class, 'getProductsUrl']);
Route::post('getProductsCartCount', [ProductApiController::class, 'cartCount']);

// - Seo-фильтры
Route::post('getSeoFilters', [SeoFilterCategoryApiController::class, 'index']);
Route::post('getSeoFilter', [SeoFilterCategoryApiController::class, 'show']);
Route::post('getMenuFilters', [SeoFilterCategoryApiController::class, 'getMenuFilters']);
Route::post('getSeoFiltersFilter', [SeoFilterCategoryApiController::class, 'getFilters']);

// Статичные элементы
// - Промо-слайдеры на главной
Route::post('getPromoblock', [MainPageApiController::class, 'getPromoBlock']);
// - Города
Route::post('getCities', [CityApiController::class, 'getCities']);
// - Условия оплаты
Route::get('getPaymentTerms', [PaymentTermController::class, 'getTerms']);
// - Условия возврата
Route::get('getConditionReturns', [ConditionReturnController::class, 'getReturns']);
// - Статичные страницы
Route::post('getStaticPage', [StaticPageApiController::class, 'show']);
// - Статичные блоки
Route::post('getStaticBlock', [StaticBlockApiController::class, 'show']);
// - Реквизиты
Route::get('getRequisite', [RequisiteApiController::class, 'getRequisite']);

// - Списки данных
Route::get('getOrderStatuses', [OrderApiController::class, 'statuses']); // статусы заказа
Route::get('getDeliveries', [DeliveryController::class, 'deliveries']); // доступные типы доставок
Route::get('getPayments', [OrderApiController::class, 'payments']); // доступные способы оплаты

// Авторизация / Регистрация
Route::post('auth', [LoginApiController::class, 'auth']);
Route::post('reg', [RegistrApiController::class, 'registration']);

// CDEK
Route::get('cdek/getCountries', [CdekApiController::class, 'countries']);
Route::post('cdek/getRegions', [CdekApiController::class, 'regions']);
Route::post('cdek/getCities', [CdekApiController::class, 'cities']);
Route::post('cdek/getPvzs', [CdekApiController::class, 'pvzs']);
Route::post('cdek/getStatus', [CdekApiController::class, 'orderStatus']);
Route::post('cdek/calculate', [CdekApiController::class, 'calculateProductShip']);

// Почта России
Route::post('post/getOffices', [RussianPostController::class, 'getPostOffices']);
Route::post('post/getStatus', [RussianPostController::class, 'getStatus']);
Route::post('post/getCost', [RussianPostController::class, 'getCost']);
Route::post('post/getPeriod', [RussianPostController::class, 'getPeriod']);

Route::middleware('jwt.user')->group(function () {
    // проверка аутентификации по jwt
    Route::post('authenticate', [LoginApiController::class, 'checkAuth']);


    // Избранное
    Route::post('user/getFavorite', [FavoriteApiController::class, 'getFavoriteProducts']);
    // - добавить/удалить из избранного
    Route::post('user/addFavorite', [FavoriteApiController::class, 'addFavorite']);
    Route::post('user/deleteFavorite', [FavoriteApiController::class, 'deleteFavorite']);
    // - импорт избранного из cookie в бд при регистрации/авторизации
    Route::post('user/importFavorite', [FavoriteApiController::class, 'importFavoriteFromCookies']);

    // Личный кабинет
    // - Основные данные пользователя
    Route::post('user', [UserApiController::class, 'show']);
    // - обновление данных пользователя
    Route::post('updateUser', [UserApiController::class, 'update']);
    // - удалить пользователя (soft delete)
    Route::post('deleteUser', [UserApiController::class, 'delete']);

    // - Сохраненные способы доставки пользователя
    Route::post('user/getDeliveries', [DeliveryMethodApiController::class, 'index']);
    // - Способ доставки пользователя детально
    Route::post('user/getDelivery', [DeliveryMethodApiController::class, 'show']);
    // - добавить/изменить/удалить способ доставки
    Route::post('user/addDelivery', [DeliveryMethodApiController::class, 'action']);
    Route::post('user/updateDelivery', [DeliveryMethodApiController::class, 'action']);
    Route::post('user/deleteDelivery', [DeliveryMethodApiController::class, 'action']);

    // - Подписки пользователя
    Route::post('user/getSubscriptions', [UserSubscriptionsApiController::class, 'subscriptions']);
    Route::post('user/setSubscriptions', [UserSubscriptionsApiController::class, 'setSubscriptions']);

    // - Уведомления пользователя
    Route::post('user/getNotifications', [UserNotificationsApiController::class, 'notifications']);
    // - Отметить уведомление как прочтенное
    Route::post('user/readNotification', [UserNotificationsApiController::class, 'markReadNotification']);
    // - Снять с уведомления отметку прочтенное
    Route::post('user/unreadNotification', [UserNotificationsApiController::class, 'markUnreadNotification']);


    // - Корзина пользователя
    Route::post('user/getCart', [CartApiController::class, 'show']); // получить корзину
    Route::post('user/addCart', [CartApiController::class, 'store']); // добавить товар в корзину
    Route::post('user/changeCart', [CartApiController::class, 'change']); // изменить количество
    Route::post('user/clearCart', [CartApiController::class, 'clear']); // очистить корзину


    // - Заказы пользователя
    Route::post('user/getOrders', [OrderApiController::class, 'list']);
    // - Один заказ
    Route::post('user/getOrder', [OrderApiController::class, 'show']);
    // - Добавить заказ
    Route::post('user/addOrder', [OrderApiController::class, 'store']);
    // - Обновить данные заказа
    Route::post('user/updateOrder', [OrderApiController::class, 'update']);
});

// Оформления заказа с регистрацией
Route::post('newUserOrder', [OrderApiController::class, 'newUserStore']);

// Поиск
Route::post('search', [SearchApiController::class, 'search']);


// МойСклад
Route::get('mysklad/dispatchSyncProducts', [MyskladController::class, 'dispatchSyncProducts']);
Route::get('mysklad/dispatchSyncCategories', [MyskladController::class, 'dispatchSyncCategories']);
Route::get('mysklad/testProducts', [MyskladController::class, 'getProducts']);
Route::get('mysklad/testCategories', [MyskladController::class, 'getCategories']);
//Route::get('mysklad/syncQuantity', [MyskladController::class, 'syncQuantity']);
