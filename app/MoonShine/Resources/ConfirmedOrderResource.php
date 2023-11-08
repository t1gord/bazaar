<?php

namespace App\MoonShine\Resources;

use App\Enums\OrderStatus as EnumStatus;
use App\Models\OrderStatus;

use App\MoonShine\Fields\BazaarUserNotificationsHasOne;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\SingletonResource;
use MoonShine\Fields\ID;

class ConfirmedOrderResource extends SingletonResource
{
    public static string $model = OrderStatus::class;

    public static string $title = 'Заказ подтвержден';

    public function getId(): int|string
    {
        return EnumStatus::CONFIRMED->id();
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            NoInput::make('')
                ->customView('admin.fields.order_status_instruction'),
            NoInput::make('Статус заказа', 'name')->badge('red'),
            BazaarUserNotificationsHasOne::make('Шаблон', 'notificationText')->fields([
                Text::make('Заголовок', 'title'),
                TextArea::make('Текст', 'text'),
            ])->fullPage()->hideOnIndex()
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }
}
