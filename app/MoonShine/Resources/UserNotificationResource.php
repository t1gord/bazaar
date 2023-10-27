<?php

namespace App\MoonShine\Resources;

use App\Models\UserNotification;
use App\MoonShine\Fields\BazaarUserNotificationsHasOne;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Resources\Resource;

class UserNotificationResource extends Resource
{
    public static string $model = UserNotification::class;

    public static string $title = 'Уведомления для пользователей';

    public static array $activeActions = ['create', 'show', 'delete'];

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            NoInput::make('Уведомление', 'value', function ($item) {
                return optional($item->value)->title;
            })->hideOnCreate()
                ->hideOnForm(),
            NoInput::make('Уведомление', 'value', function ($item) {
                return optional($item->value)->text;
            })->hideOnCreate()
                ->hideOnIndex(),
            BazaarUserNotificationsHasOne::make('Уведомление', 'text', new UserNotificationTextResource())
                ->fullPage()
                ->hideOnIndex()
                ->hideOnDetail()
                ->hideOnUpdate()
                ->nullable(),

            NoInput::make('Кому', 'for_all',
                function ($item) {
                    if ($item->for_all) {
                        return 'Всем';
                    }
                    $prefix = config('moonshine.route.prefix');
                    return '<a href="/' . $prefix . '/resource/user-resource/' . optional($item->user)->id . '">'
                        . optional($item->user)->name . '</a>';

                })
                ->hideOnCreate()
                ->hideOnUpdate()
                ->badge(fn($item) => $item->for_all ? 'green' : 'red'),

            SwitchBoolean::make('Всем', 'for_all')
                ->default(true)
                ->autoUpdate(false)
                ->hideOnIndex()
                ->hideOnDetail()
                ->hideOnCreate()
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
