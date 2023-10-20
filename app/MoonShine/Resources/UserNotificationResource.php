<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserNotification;

use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\BelongsToMany;
use MoonShine\Fields\HasOne;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class UserNotificationResource extends Resource
{
    public static string $model = UserNotification::class;

    public static string $title = 'Уведомления для пользователей';

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Уведомление текст/шаблон', 'value', 'title'),
            BelongsTo::make('Пользователь', 'user', 'name')
                ->nullable(),
            SwitchBoolean::make('Всем', 'for_all')
                ->default(true)
                ->autoUpdate(false)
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
