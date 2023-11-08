<?php

namespace App\Providers;

use App\Models\City;
use App\MoonShine\Resources\AttributeResource;
use App\MoonShine\Resources\BazaarMoonShineUserResource;
use App\MoonShine\Resources\CategoryResource;
use App\MoonShine\Resources\CityResource;
use App\MoonShine\Resources\ConditionReturnResource;
use App\MoonShine\Resources\ConfirmedOrderResource;
use App\MoonShine\Resources\DeliveredOrderResource;
use App\MoonShine\Resources\DeliveryResource;
use App\MoonShine\Resources\MainPromoBlockResource;
use App\MoonShine\Resources\MainSliderResource;
use App\MoonShine\Resources\MenuPromoBlockResource;
use App\MoonShine\Resources\MenuSeoFilterCategoryResource;
use App\MoonShine\Resources\MenuSliderResource;
use App\MoonShine\Resources\NewOrderResource;
use App\MoonShine\Resources\OrderMailPatternAdminResource;
use App\MoonShine\Resources\OrderResource;
use App\MoonShine\Resources\OrderStatusMailResource;
use App\MoonShine\Resources\PaymentMethodResource;
use App\MoonShine\Resources\PaymentTermResource;
use App\MoonShine\Resources\PickedOrderResource;
use App\MoonShine\Resources\ProductResource;
use App\MoonShine\Resources\RequisiteResource;
use App\MoonShine\Resources\ReviewMailPatternAdminResource;
use App\MoonShine\Resources\ReviewResource;
use App\MoonShine\Resources\SeoFilterCategoryResource;
use App\MoonShine\Resources\ShippedOrderResource;
use App\MoonShine\Resources\SiteSettingsResource;
use App\MoonShine\Resources\StaticBlockResource;
use App\MoonShine\Resources\StaticPageResource;
use App\MoonShine\Resources\SubscriptionResource;
use App\MoonShine\Resources\UserNotificationResource;
use App\MoonShine\Resources\UserNotificationTextResource;
use App\MoonShine\Resources\UserResource;
use Illuminate\Support\ServiceProvider;
use MoonShine\Menu\MenuGroup;
use MoonShine\Menu\MenuItem;
use MoonShine\MoonShine;
use MoonShine\Resources\MoonShineUserRoleResource;

class MoonShineServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        app(MoonShine::class)->menu([
            MenuGroup::make('moonshine::ui.resource.system', [
                MenuItem::make('moonshine::ui.resource.admins_title', new BazaarMoonShineUserResource())
                    ->translatable()
                    ->icon('users'),
//                MenuItem::make('moonshine::ui.resource.role_title', new MoonShineUserRoleResource())
//                    ->translatable()
//                    ->icon('bookmark'),
                MenuItem::make('Пользователи', new UserResource())
                    ->translatable()
                    ->icon('heroicons.users'),
                MenuItem::make('Настройки сайта', new SiteSettingsResource())
                    ->translatable()
                    ->icon('heroicons.cog-6-tooth'),
                MenuItem::make('Подписки', new SubscriptionResource())
                    ->translatable()
                    ->icon('heroicons.pencil-square'),
                MenuItem::make('Способы оплаты', new PaymentMethodResource())
                    ->translatable()
                    ->icon('heroicons.currency-dollar'),
                MenuItem::make('Уведомления', new UserNotificationResource())
                    ->translatable()
                    ->icon('heroicons.cog-6-tooth'),
                MenuItem::make('Шаблоны уведомлений', new UserNotificationTextResource())
                    ->translatable()
                    ->icon('heroicons.cog-6-tooth'),
                MenuItem::make('Отзывы', new ReviewResource())
                    ->translatable()
                    ->icon('heroicons.chat-bubble-left-ellipsis'),
            ])->translatable(),
            MenuGroup::make('Шаблоны писем', [
                MenuItem::make('Заказ принят', new NewOrderResource())
                    ->translatable()
                    ->icon('heroicons.at-symbol'),
                MenuItem::make('Заказ подтвержден', new ConfirmedOrderResource())
                    ->translatable()
                    ->icon('heroicons.at-symbol'),
                MenuItem::make('Заказ собран', new PickedOrderResource())
                    ->translatable()
                    ->icon('heroicons.at-symbol'),
                MenuItem::make('Заказ отгружен', new ShippedOrderResource())
                    ->translatable()
                    ->icon('heroicons.at-symbol'),
                MenuItem::make('Заказ доставлен', new DeliveredOrderResource())
                    ->translatable()
                    ->icon('heroicons.at-symbol'),
                MenuItem::make('Получение нового заказа', new OrderMailPatternAdminResource())
                    ->translatable()
                    ->icon('heroicons.at-symbol'),
                MenuItem::make('Получение отзыва', new ReviewMailPatternAdminResource())
                    ->translatable()
                    ->icon('heroicons.at-symbol'),
            ]),
            MenuGroup::make('Информационные блоки', [
                MenuItem::make('Статичные страницы', new StaticPageResource())
                    ->translatable()
                    ->icon('heroicons.document-check'),
                MenuItem::make('Статичные блоки', new StaticBlockResource())
                    ->translatable()
                    ->icon('heroicons.document'),
                MenuItem::make('Города', new CityResource())
                    ->translatable()
                    ->icon('heroicons.home')
                    ->badge(fn() => City::query()->count()),
                MenuItem::make('Промо-блоки для главной', new MainPromoBlockResource())
                    ->translatable()
                    ->icon('heroicons.cog-6-tooth'),
                MenuItem::make('Промо-блоки для меню', new MenuPromoBlockResource())
                    ->translatable()
                    ->icon('heroicons.cog-6-tooth'),
                MenuItem::make('Слайдеры для главной', new MainSliderResource())
                    ->translatable()
                    ->icon('heroicons.photo'),
                MenuItem::make('Слайдеры для меню', new MenuSliderResource())
                    ->translatable()
                    ->icon('heroicons.photo'),
                MenuItem::make('Реквизиты', new RequisiteResource())
                    ->translatable()
                    ->icon('heroicons.bars-4'),
            ]),

            MenuGroup::make('Интернет-магазин', [
                MenuItem::make('Категории', new CategoryResource())
                    ->translatable()
                    ->icon('heroicons.folder'),
                MenuItem::make('Товары', new ProductResource())
                    ->translatable()
                    ->icon('heroicons.document'),
                MenuItem::make('Заказы', new OrderResource())
                    ->translatable()
                    ->icon('heroicons.shopping-cart'),
                MenuItem::make('Условия оплаты', new PaymentTermResource())
                    ->translatable()
                    ->icon('heroicons.currency-dollar'),
                MenuItem::make('Условия возврата', new ConditionReturnResource())
                    ->translatable()
                    ->icon('heroicons.receipt-refund'),
                MenuItem::make('Типы доставки', new DeliveryResource())
                    ->translatable()
                    ->icon('heroicons.truck'),
                MenuItem::make('Seo фильтры', new SeoFilterCategoryResource())
                    ->translatable()
                    ->icon('heroicons.adjustments-horizontal'),
                MenuItem::make('Seo фильтры как категории в меню', new MenuSeoFilterCategoryResource())
                    ->translatable()
                    ->icon('heroicons.adjustments-horizontal'),
                MenuItem::make('Свойства товаров', new AttributeResource())
                    ->translatable()
                    ->icon('heroicons.list-bullet'),
            ]),

        ]);
    }
}
