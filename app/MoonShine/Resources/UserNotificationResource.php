<?php

namespace App\MoonShine\Resources;

use App\Models\UserNotification;
use App\MoonShine\Fields\BazaarUserNotificationsHasOne;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\ID;
use MoonShine\Resources\Resource;

class UserNotificationResource extends Resource
{
    public static string $model = UserNotification::class;

    public static string $title = 'Уведомления для пользователей';

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            BazaarUserNotificationsHasOne::make('Уведомление', 'value', new UserNotificationTextResource())
                ->fullPage(),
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
