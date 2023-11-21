<?php

namespace App\MoonShine\Resources;

use App\Models\Order;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Block;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Resources\Resource;
use Illuminate\Contracts\Database\Eloquent\Builder;


class OrderResource extends Resource
{
    public static string $model = Order::class;

    public static string $title = 'Заказы';

    public function query(): Builder
    {
        return parent::query()
            ->with(['user' => function ($query) {
                $query->withTrashed();
            }]);

    }

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные данные', [
                    ID::make()->sortable()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('ID', 'id', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/order-resource/'
                            . $item->id . '">' . $item->id . '</a>';
                    })
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnForm()
                        ->sortable()
                        ->badge('purple'),
                    NoInput::make('Перейти к заказу')->link(function ($item) {
                        if (!$item->id) {
                            return null;
                        }
                        $resourceItem = $item->id;
                        return $this->route('show', $resourceItem);
                    })
                        ->hideOnIndex(fn() => $_SERVER['REQUEST_URI'] === '/panel')
                        ->hideOnDetail()
                        ->hideOnCreate(),
                    BelongsTo::make(
                        'Пользователь',
                        'user_id',
                        function ($item) {
                            if (!$item) {
                                return "Пользователь перемещен в удаленные";
                            }
                            $message = "";
                            if ($item->trashed()) {
                                $message = "Удален";
                            }
                            return $item->id . ". " . $item->name
                                . "<br>" .  $item->last_name . "<br>" . $item->surname
                                . "<br><span style='color:red'>{$message}</span><br>" ;
                        }
                    )
                        ->disabled(),
                    Block::make('', [
                        NoInput::make('Способ доставки', 'delivery_method_id',
                            function ($item) {
                                if ($item->deliveryMethod !== null) {
                                    echo "&laquo;{$item->deliveryMethod->delivery->name}&raquo;<br><br>
 Адрес: <br>г. {$item->deliveryMethod->city}, ул. {$item->deliveryMethod->street}, д. {$item->deliveryMethod->house}, кв. {$item->deliveryMethod->flat} <br><br>
 Комментарий: <br>{$item->deliveryMethod->comment} <br><br>
Имя: {$item->deliveryMethod->user_name}, <br>Телефон: {$item->deliveryMethod->user_phone}, <br>Email: {$item->deliveryMethod->user_email}, <br>ИНН: {$item->deliveryMethod->user_inn} <br><br>
Пункт выдачи: {$item->deliveryMethod->issuing_point_id}";
                                } else {
                                    echo "Способ доставки не выбран";
                                }
                            }
                        )
                            ->hideOnIndex(),
                    ]),
                    BelongsTo::make('Статус', 'status', 'name'),
                    BelongsTo::make('Способ доставки', 'delivery_method_id',
                        fn($item) => ($item !== null) ? "{$item->delivery->name}" : "Не выбран"
                    )
                        ->hideOnCreate()
                        ->hideOnDetail()
                        ->hideOnForm()
                        ->hideOnUpdate(),
                    NoInput::make('Создан', 'created_at'),
                    NoInput::make('Обновлен', 'updated_at'),
                    NoInput::make('Удален', 'deleted_at')
                        ->nullable(),
                ]),

                Tab::make('Товары', [
                    NoInput::make('Список товаров', 'cart_id', function ($item) {
                        echo "<table>
<thead style='border-bottom: 1px solid'>
<td>id</td>
<td>Название</td>
<td>Изображение</td>
<td>Цена, руб</td>
<td>Количество, м</td>
</thead>";
                        foreach ($item->carts as $cart) {

                            $images = $cart->product->images->first();
                            if ($images) {
                                $productImg = '<img src="/storage' . $images->image_path . '" style="padding: 4px;width:70px;margin: 0 auto;" />';
                            } else {
                                $productImg = '';
                            }

                            echo "<tr style='border-bottom:1px lightgray dotted'>
<td>{$cart->product->id}</td>
<td>{$cart->product->name}</td>
<td>{$productImg}</td>
<td>{$cart->product->base_price}</td>
<td>{$cart->quantity}</td>
</tr>";
                        }
                        echo "</table>";
                    })
                        ->hideOnIndex(),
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
        return ['id', 'user_id'];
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
}
