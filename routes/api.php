<?php

use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CdekApiController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\ColorsController;
use App\Http\Controllers\Api\ConditionReturnController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\DeliveryMethodApiController;
use App\Http\Controllers\Api\EmailVerificationController;
use App\Http\Controllers\Api\FavoriteApiController;
use App\Http\Controllers\Api\LoginApiController;
use App\Http\Controllers\Api\MainPageApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\OrderStatusController;
use App\Http\Controllers\Api\PaymentMethodController;
use App\Http\Controllers\Api\PaymentTermController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\RegistrApiController;
use App\Http\Controllers\Api\RequisiteApiController;
use App\Http\Controllers\Api\ReviewApiController;
use App\Http\Controllers\Api\RussianPostController;
use App\Http\Controllers\Api\SearchApiController;
use App\Http\Controllers\Api\SeoFilterCategoryApiController;
use App\Http\Controllers\Api\SiteSettingsController;
use App\Http\Controllers\Api\StaticBlockApiController;
use App\Http\Controllers\Api\StaticPageApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\UserNotificationsApiController;
use App\Http\Controllers\Api\UserSubscriptionsApiController;
use App\Http\Controllers\MoySkladWebhookController;
use Illuminate\Support\Facades\Route;


// Каталог
// - Категории
Route::post('getCategories', [CategoryApiController::class, 'getCategories']); //doc
Route::post('allCategories', [CategoryApiController::class, 'index']); //doc
Route::post('subCategories', [CategoryApiController::class, 'getSubCategories']); //doc
Route::post('getCategoryFilters', [CategoryApiController::class, 'getFilters']); //doc

// - Товары
Route::post('getProduct', [ProductApiController::class, 'getProduct']); //doc
Route::post('getProductsList', [ProductApiController::class, 'getProductsList']); //doc
Route::post('getProductsUrl', [ProductApiController::class, 'getProductsUrl']); //doc
Route::post('getProductsCartCount', [ProductApiController::class, 'cartCount']); //doc
Route::post('getProductFilters', [ProductApiController::class, 'getFilters']); //doc
Route::get('allProductsCount', [ProductApiController::class, 'countAll']); //doc

// - Seo-фильтры
Route::post('getSeoFilters', [SeoFilterCategoryApiController::class, 'index']); //doc
Route::post('getSeoFilter', [SeoFilterCategoryApiController::class, 'show']); //doc
Route::post('getMenuFilters', [SeoFilterCategoryApiController::class, 'getMenuFilters']); //doc
Route::post('getSeoFiltersFilter', [SeoFilterCategoryApiController::class, 'getFilters']); //doc

// Статичные элементы
// Настройки сайта
Route::post('getSiteSettings', [SiteSettingsController::class, 'getSiteSettings']);
// - Промо-слайдеры на главной
Route::post('getPromoblock', [MainPageApiController::class, 'getPromoBlock']); //doc
// - Города
Route::post('getCities', [CityApiController::class, 'getCities']); //doc
// - Условия оплаты
Route::get('getPaymentTerms', [PaymentTermController::class, 'getTerms']); //doc
// - Условия возврата
Route::get('getConditionReturns', [ConditionReturnController::class, 'getReturns']); //doc
// - Статичные страницы
Route::post('getStaticPage', [StaticPageApiController::class, 'show']); //doc
Route::get('staticPages', [StaticPageApiController::class, 'index']);
// - Статичные блоки
Route::post('getStaticBlock', [StaticBlockApiController::class, 'show']); //doc
Route::get('staticBlocks', [StaticBlockApiController::class, 'index']); //doc
// - Реквизиты
Route::get('getRequisite', [RequisiteApiController::class, 'getRequisite']); //doc

// - Списки данных
Route::get('getOrderStatuses', [OrderStatusController::class, 'index']); // статусы заказа //doc
Route::get('getDeliveries', [DeliveryController::class, 'deliveries']); // доступные типы доставок //doc
Route::get('getPayments', [PaymentMethodController::class, 'index']); // доступные способы оплаты //doc
Route::get('colors', [ColorsController::class, 'index']);

// Авторизация / Регистрация
Route::post('auth', [LoginApiController::class, 'auth']); //doc
Route::post('reg', [RegistrApiController::class, 'registration']); //doc
// - восстановить пароль
Route::post('restorePass', [UserApiController::class, 'restorePass']); //doc

// CDEK
Route::get('cdek/getCountries', [CdekApiController::class, 'countries']); // doc
Route::post('cdek/getRegions', [CdekApiController::class, 'regions']); // doc
Route::post('cdek/getCities', [CdekApiController::class, 'cities']); // doc
Route::post('cdek/getPvzs', [CdekApiController::class, 'pvzs']); // doc
Route::post('cdek/getStatus', [CdekApiController::class, 'orderStatus']); // doc
Route::post('cdek/calculate', [CdekApiController::class, 'calculateProductShip']); // doc

// Почта России
Route::post('post/getOffices', [RussianPostController::class, 'getPostOffices']);
Route::post('post/getStatus', [RussianPostController::class, 'getStatus']);
Route::post('post/getCost', [RussianPostController::class, 'getCost']);
Route::post('post/getPeriod', [RussianPostController::class, 'getPeriod']);
Route::post('post/getPostalCode', [RussianPostController::class, 'postalCodeByCityName']);

// подтверждение почты
Route::post('emailVerification/send', [EmailVerificationController::class, 'createCode']);
Route::post('emailVerification/check', [EmailVerificationController::class, 'checkCode']);

Route::middleware('jwt.user')->group(function () {
    // проверка аутентификации по jwt
    Route::post('authenticate', [LoginApiController::class, 'checkAuth']); //doc

    // Избранное
    Route::post('user/getFavorite', [FavoriteApiController::class, 'get']); //doc
    // - добавить/удалить из избранного
    Route::post('user/addFavorite', [FavoriteApiController::class, 'add']); //doc
    Route::post('user/deleteFavorite', [FavoriteApiController::class, 'delete']); //doc
    // - импорт избранного из cookie в бд при регистрации/авторизации
    Route::post('user/importFavorite', [FavoriteApiController::class, 'importFavoriteFromCookies']); //doc

    // Личный кабинет
    // - Основные данные пользователя
    Route::post('user', [UserApiController::class, 'show']); //doc
    // - обновление данных пользователя
    Route::post('updateUser', [UserApiController::class, 'update']); //doc
    // - удалить пользователя (soft delete)
    Route::post('deleteUser', [UserApiController::class, 'delete']); //doc
    // - сменить пароль
    Route::post('user/changePass', [UserApiController::class, 'changePass']); //doc
    // - поменять аватарку
    Route::post('user/changeAvatar', [UserApiController::class, 'changeAvatar']); //doc

    // - Сохраненные способы получения пользователя
    Route::post('user/getDeliveries', [DeliveryMethodApiController::class, 'index']); //doc
    // - Способ получения пользователя детально
    Route::post('user/getDelivery', [DeliveryMethodApiController::class, 'show']); //doc
    // - добавить/изменить/удалить способ получения
    Route::post('user/addDelivery', [DeliveryMethodApiController::class, 'new']); //doc
    Route::post('user/updateDelivery', [DeliveryMethodApiController::class, 'update']); //doc
    Route::post('user/deleteDelivery', [DeliveryMethodApiController::class, 'delete']); //doc

    // - Подписки пользователя
    Route::post('user/getSubscriptions', [UserSubscriptionsApiController::class, 'subscriptions']); // получить //doc
    Route::post('user/setSubscriptions', [UserSubscriptionsApiController::class, 'setSubscriptions']); // настроить //doc

    // - Уведомления пользователя
    Route::post('user/getNotifications', [UserNotificationsApiController::class, 'notifications']); //doc
    // - Отметить уведомление как прочтенное
    Route::post('user/readNotification', [UserNotificationsApiController::class, 'markReadNotification']); //doc
    // - Снять с уведомления отметку прочтенное
    Route::post('user/unreadNotification', [UserNotificationsApiController::class, 'markUnreadNotification']); //doc


    // - Корзина пользователя
    Route::post('user/getCart', [CartApiController::class, 'show']); // получить корзину //doc
    Route::post('user/addCart', [CartApiController::class, 'store']); // добавить товар в корзину //doc
    Route::post('user/changeCart', [CartApiController::class, 'change']); // изменить количество //doc
    Route::post('user/clearCart', [CartApiController::class, 'clear']); // очистить корзину //doc


    // - Заказы пользователя
    Route::post('user/getOrders', [OrderApiController::class, 'list']); //doc
    // - Один заказ
    Route::post('user/getOrder', [OrderApiController::class, 'show']); //doc
    // - Добавить заказ
    Route::post('user/addOrder', [OrderApiController::class, 'store']); //doc
});

// Оформления заказа с регистрацией
Route::post('newUserOrder', [OrderApiController::class, 'newUserStore']); //doc

// Поиск
Route::post('search', [SearchApiController::class, 'search']);
Route::post('getSearchFilters', [SearchApiController::class, 'filterBlock']);
Route::get('popularCategories', [CategoryApiController::class, 'getPopular']);

// Отзывы
Route::post('sendReview', [ReviewApiController::class, 'store']);

// Обработчик вебхуков
Route::post('moysklad/webhook', [MoySkladWebhookController::class, 'handle']);
