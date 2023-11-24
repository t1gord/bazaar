<?php

namespace App\MoonShine\Resources;

use App\Models\DeliveryMethod;
use App\Models\Product;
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
use MoonShine\ItemActions\ItemAction;
use MoonShine\QueryTags\QueryTag;
use MoonShine\Resources\Resource;

class UserResource extends Resource
{
    public static string $model = User::class;

    public static string $title = 'Пользователи';

    public string $titleField = 'name';

    public static array $activeActions = ['create', 'show', 'edit'];

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Email::make('Почта (логин)', 'email')
                        ->required(),
                    Text::make('Имя', 'name')
                        ->required()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('Имя', 'name', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/user-resource/'
                            . $item->id . '/edit">' . $item->name . '</a>';
                    })
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnForm(),
                    Phone::make('Номер телефона', 'phone_number'),
                    Password::make('Пароль', 'password')
                        ->hideOnIndex(),
                    PasswordRepeat::make('Повторите пароль', 'password_repeat')
                        ->hideOnIndex(),
                    BazaarImage::make('Аватар', 'avatar')
                        ->dir('/images/user')
                        ->disk(config('app.imagesDisk'))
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
                        ->offValue(0),
                    BelongsToMany::make('Избранное', 'favorite', 'name')
                        ->hideOnForm()
                        ->hideOnIndex()
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnExport(),
                ]),
                Tab::make('Корзина', [
                    HasMany::make('Корзина', 'carts')->fields([
                        Text::make('id', 'cart_id')
                            ->readonly()
                            ->hideOnIndex(),

                        NoInput::make('Товары', 'product', function ($item) {
                            return optional($item->product)->name;
                        }),

                        NoInput::make('Кол-во', 'quantity')
                    ])
                        ->hideOnIndex()
                        ->removable()
                        ->customView('admin.fields.has_many_cart')
                        ->canSave(false),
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
                        ->nullable()->hideOnIndex()->hideOnDetail()->canSave(false)
                ]),
                Tab::make('Заказы', [
                    HasMany::make('Заказы', 'orders')->fields([
                        NoInput::make('Статус', 'status', function ($item) {
                            $itemId = optional($item)->id;
                            $status = optional($item->status);
                            $prefix = config('moonshine.route.prefix');

                            return "<a href='/{$prefix}/resource/order-resource/
{$itemId}'>{$status->name}</a>";

                        }),

                        NoInput::make('Тип доставки', 'xyz', function ($item) {

                            if ($item->delivery_method_id) {
                                $dm = DeliveryMethod::find($item->delivery_method_id);
                                return $dm->delivery->name;
                            }
                            return null;

                        })
                            ->hideOnIndex()
                            ->readonly(),

                        NoInput::make('Адрес', 'city', function ($item) {
                            return
                                optional($item->deliveryMethod)->city . "<br>"
                                . optional($item->deliveryMethod)->street . "<br>" .
                                optional($item->deliveryMethod)->house;
                        })
                            ->hideOnIndex()
                            ->readonly(),

                        NoInput::make('Контактные данные', 'user_phone', function ($item) {
                            return
                                "тел. " . optional($item->deliveryMethod)->user_phone . "<br>" . " Email: "
                                . optional($item->deliveryMethod)->user_email . "<br>"
                                . " ИНН " . optional($item->deliveryMethod)->user_inn;
                        })
                            ->hideOnIndex()
                            ->readonly(),

                        NoInput::make('Товары', 'orders', function ($item) {
                            $prefix = config('moonshine.route.prefix');
                            $products = $item->carts->map(function ($cart) use ($prefix) {
                                $product = $cart->product;
                                $quantity = $cart->quantity;
                                return "<a href='/{$prefix}/resource/product-resource/{$product->id}'>
{$product->name} x {$quantity}</a>";
                            });
                            return $products->implode(' <br> ');
                        })->hideOnDetail(),
                    ])
                        ->hideOnIndex()
                        ->removable()
                        ->hideOnDetail()
                        ->customView('admin.fields.has_many_cart')
                        ->canSave(false),

                    NoInput::make('Заказы', 'orders', function ($item) {
                        echo "<table>
<thead style='border-bottom: 1px solid'>
<td>id заказа</td>
<td>статус</td>
<td>способ доставки</td>
<td>тоавары</td>
</thead>";
                        foreach ($item->orders as $order) {
                            $prefix = config('moonshine.route.prefix');
                            $deliveryName = "Не выбран способ доставки";
                            if ($order->deliveryMethod !== null && $order->deliveryMethod->delivery !== null) {
                                $deliveryName = $order->deliveryMethod->delivery->name;
                            }

                            echo "<tr style='border-bottom:1px lightgray dotted'>
<td>{$order->id}</td>
<td>{$order->status->name}</td>
<td>{$deliveryName}</td>
<td>{$order->products()->map(fn(Product $product) => "<a href='/{$prefix}/resource/product-resource/{$product->id}'>{$product->name}</a>")->implode( ' | ')}</td>
</tr>";
                        }
                        echo "</table>";
                    })
                        ->hideOnIndex()
                        ->hideOnCreate()
                        ->hideOnUpdate(),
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

    public function itemActions(): array
    {
        return [
            ItemAction::make('Восстановить', function (Model $item) {
                $item->restore();
            }, 'Пользователь восстановлен')
                ->icon('app')
                ->canSee(fn(Model $item) => $item->trashed())
                ->withConfirm('Восстановить', 'Восстановить пользователя?')
                ->showInLine(),

            ItemAction::make('Удалить навсегда', function (Model $item) {
                $item->forceDelete();
            }, 'Удален навсегда')
                ->icon('delete')
                ->canSee(fn(Model $item) => $item->trashed())
                ->withConfirm()
                ->showInLine(),

            ItemAction::make('', function (Model $item) {
                $item->delete();
            }, 'Пользователь перемещен в удаленные')
                ->icon('delete')
                ->canSee(fn(Model $item) => !$item->trashed())
                ->withConfirm()
                ->showInLine(),
        ];
    }
}
