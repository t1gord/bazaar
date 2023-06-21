<?php

namespace App\MoonShine\Resources;

use App\MoonShine\Fields\BazaarImage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Order;

use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Date;
use MoonShine\Fields\Slug;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class OrderResource extends Resource
{
	public static string $model = Order::class;

	public static string $title = 'Orders';

	public function fields(): array
	{
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    BelongsTo::make('Пользователь', 'user_id', 'User'),
                    BelongsTo::make('Способ оплаты', 'payment_method_id', 'PaymentMethod'),
                    BelongsTo::make('Способ доставки', 'delivery_method_id', 'DeliveryMethod'),
                    SwitchBoolean::make('Статус', 'status_id')
                        ->onValue(1)
                        ->offValue(0),
                    Date::make('Создан', 'created_at')
                        ->withTime(),
                    Date::make('Обновлен', 'updated_at')
                        ->withTime(),
                    Date::make('Удален', 'deleted_at')
                        ->withTime()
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
        return ['id'];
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
