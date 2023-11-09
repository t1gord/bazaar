<?php

namespace App\MoonShine\Resources;

use App\Enums\OrderStatus as Status;
use App\Models\UserNotificationText;

use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\SingletonResource;
use MoonShine\Fields\ID;

class ShippedOrderResource extends SingletonResource
{
    public static string $model = UserNotificationText::class;

    public static string $title = 'Заказ отгружен';

    public function getId(): int|string
    {
        return Status::SHIPPED->id();
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            NoInput::make('')
                ->customView('admin.fields.order_status_instruction'),
            NoInput::make('Статус заказа', 'orderStatus', fn($item) => $item->orderStatus->name)->badge('red'),
            Text::make('Заголовок', 'title'),
            Textarea::make('Текст', 'text'),
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }
}
