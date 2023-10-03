<?php

namespace App\MoonShine\Resources;

use App\Models\DeliveryMethod;
use App\Models\User;
use App\MoonShine\Fields\BazaarImage;
use App\MoonShine\Fields\BazaarSwitchBoolean;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\BelongsToMany;
use MoonShine\Fields\Date;
use MoonShine\Fields\Email;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Number;
use MoonShine\Fields\Password;
use MoonShine\Fields\PasswordRepeat;
use MoonShine\Fields\Phone;
use MoonShine\Fields\Text;
use MoonShine\QueryTags\QueryTag;
use MoonShine\Resources\Resource;

class UserResource extends Resource
{
    public static string $model = User::class;

    public static string $title = 'Пользователи';

    public string $titleField = 'name';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Email::make('Почта (логин)', 'email')
                        ->required(),
                    Text::make('Имя', 'name')
                        ->required(),
                    Phone::make('Номер телефона', 'phone_number'),
                    Password::make('Пароль', 'password')
                        ->hideOnIndex(),
                    PasswordRepeat::make('Повторите пароль', 'password_repeat')
                        ->hideOnIndex(),
                    BazaarImage::make('Аватар', 'avatar')
                        ->dir('/images/user')
                        ->disk('public')
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp'])
                        ->removable(),
                    Date::make('Создан', 'created_at')
                        ->withTime()
                        ->hideOnIndex(),
                    Date::make('Обновлен', 'updated_at')
                        ->withTime()
                        ->hideOnIndex(),
                    Date::make('Удален', 'deleted_at')
                        ->withTime()
                        ->nullable()
                        ->hideOnIndex(),
                    BazaarSwitchBoolean::make('Юр. лицо', 'type')
                        ->autoUpdate(false)
                        ->onValue(1)
                        ->offValue(0)
                ]),
                Tab::make('Корзина', [
                    HasMany::make('Корзина', 'carts')->fields([
                        NoInput::make('id', 'cart_id')
                            ->readonly()
                            ->hideOnUpdate()
                            ->hideOnDetail()
                            ->hideOnCreate()
                            ->hideOnIndex(),
                        BelongsTo::make('Продукты', 'product')
                            ->readonly(),
                        Number::make('Кол-во', 'quantity')
                    ])->hideOnIndex()->removable(),
                ]),
                Tab::make('Избранное', [
                    BelongsToMany::make('Избранное', 'favorite', 'name')->fields([
                    ])
                        ->nullable()->hideOnIndex()->select()
                ]),
                Tab::make('Заказы', [
                    HasMany::make('Заказы', 'orders')
                        ->fields([
                            ID::make(),
                            NoInput::make('Способы Получения', 'xyz', function ($item) {
                                if ($item->delivery_method_id) {
                                    $dm = DeliveryMethod::find($item->delivery_method_id);
                                    return $dm->delivery->name;
                                }
                                return null;
                            })
                        ])
                        ->hideOnIndex()

                ]),
                Tab::make('Данные заказа', [
                    HasMany::make('Способы доставки', 'orders', 'delivery_method_id')->fields([
                        Text::make('id', 'cart_id', 'cart_id')->readonly(),
                        BelongsTo::make('Статус', 'status', 'name'),
                        BelongsTo::make('Способ доставки', 'deliveryMethod', function ($item) {
                            return optional($item->delivery)->name;
                        }),
                        Text::make('Город', 'city', function ($item) {
                            return optional($item->deliveryMethod)->city;
                        }),
                        Text::make('Улица', 'street', function ($item) {
                            return optional($item->deliveryMethod)->street;
                        }),
                        Text::make('Дом', 'house', function ($item) {
                            return optional($item->deliveryMethod)->house;
                        }),
                        Text::make('Квартира', 'flat', function ($item) {
                            return optional($item->deliveryMethod)->flat;
                        }),
                        Text::make('Коментарий', 'comment', function ($item) {
                            return optional($item->deliveryMethod)->comment;
                        }),
                        Text::make('Имя пользователя', 'user_name', function ($item) {
                            return optional($item->deliveryMethod)->user_name;
                        }),
                        Text::make('Телефон пользователя', 'user_phone', function ($item) {
                            return optional($item->deliveryMethod)->user_phone;
                        }),

                    ])->hideOnIndex()

                ])
            ])
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function search(): array
    {
        return ['id', 'name', 'surname', 'email', 'phone_number'];
    }

    public function filters(): array
    {
        return [];
    }

    public function actions(): array
    {
        return [
            FiltersAction::make(trans('moonshine::ui.filters')),
        ];
    }

    public function queryTags(): array
    {
        return [
            QueryTag::make(
                'Удаленные',
                fn(Builder $query) => $query->onlyTrashed()
            ),
        ];
    }
}
