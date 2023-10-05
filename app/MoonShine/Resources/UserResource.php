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
                        Text::make('id', 'cart_id', function ($item) {
                            return $item->cart_id;
                        })
                            ->readonly()
                            ->hideOnForm()
                            ->hideOnIndex(),
                        BelongsTo::make('Товары', 'product', 'name')->readonly(),

                        Number::make('Кол-во', 'quantity')
                    ])->hideOnIndex()->removable()->customView('admin.fields.has_many_cart'),
                ]),
                Tab::make('Избранное', [
                    BelongsToMany::make('Избранное', 'favorite', function ($item) {
                        return "ID:" . $item->id . ") " . $item->name . " (art: " . $item->article . ")";
                    })
                        ->valuesQuery(
                            fn(Builder $query) => $query->whereHas(
                                'favoriteForUsers',
                                fn(Builder $query) => $query->where('id', $this->getItem()->id)
                            )
                        )
                        ->nullable()->hideOnIndex()
                ]),
                Tab::make('Заказы', [
                    HasMany::make('Заказы', 'orders')->fields([

                        Text::make('id', 'cart_id')
                            ->hideOnForm()
                            ->hideOnIndex()
                            ->readonly(),
                        Text::make('id', 'delivery_method_id')
                            ->hideOnForm()
                            ->hideOnIndex()
                            ->readonly(),

                        Noinput::make('Тип доставки', 'xyz', function ($item) {

                            if ($item->delivery_method_id) {
                                $dm = DeliveryMethod::find($item->delivery_method_id);
                                return $dm->delivery->name;
                            }
                            return null;

                        })
                            ->hideOnIndex()->readonly(),

                        Text::make('Адрес', 'city', function ($item) {
                            return
                                "г. " . optional($item->deliveryMethod)->city . "ул. "
                                . optional($item->deliveryMethod)->street
                                . " д. " . optional($item->deliveryMethod)->house;
                        })->hideOnIndex()->readonly(),


                        Text::make('Контактные данные', 'user_phone', function ($item) {
                            return
                                "тел. " . optional($item->deliveryMethod)->user_phone . " Email: "
                                . optional($item->deliveryMethod)->user_email
                                . " ИНН " . optional($item->deliveryMethod)->user_inn;
                        })->hideOnIndex()->readonly(),

                    ])
                        ->hideOnIndex()->removable()->customView('admin.fields.has_many_cart'),

                    NoInput::make('Список товаров', 'cart', function ($item) {
                        echo "<table>
<thead style='border-bottom: 1px solid'>
<td>id</td>
<td>Название</td>
<td>Цена, руб</td>
<td>Количество, м</td>
</thead>";
                        foreach ($item->carts as $cart) {

                            echo "<tr style='border-bottom:1px lightgray dotted'>
<td>{$cart->product->id}</td>
<td><a href='/admin/resource/product-resource/{$cart->product->id}'>{$cart->product->name}</a></td>
<td>{$cart->product->base_price}</td>
<td>{$cart->quantity}</td>
</tr>";
                        }
                        echo "</table>";
                    })->hideOnIndex(),
                ]),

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
