<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserNotification;

use MoonShine\Fields\BelongsTo;
use Illuminate\Contracts\Database\Eloquent\Builder;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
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
            BelongsTo::make('Уведомление текст/шаблон', 'value', 'title')
                ->hideOnIndex()
                ->hideOnDetail()
                ->asyncSearch(
                    'title',
                    asyncSearchQuery: function (Builder $query) {
                        return $query->where('is_pattern', true);
                    }
                ),

            NoInput::make('Уведомление текст/шаблон', 'value', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/user-notification-resource/'
                    . $item->id . '">' . $item->value->title . '</a>';
            })->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),

            BelongsTo::make('Пользователь', 'user', 'name')
                ->nullable()
                ->hideOnIndex()
                ->hideOnDetail(),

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
