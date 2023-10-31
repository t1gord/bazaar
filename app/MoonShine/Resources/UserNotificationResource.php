<?php

namespace App\MoonShine\Resources;

use App\Models\UserNotification;
use App\MoonShine\Fields\BazaarUserNotificationsHasOne;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\Date;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use Illuminate\Contracts\Database\Eloquent\Builder;


class UserNotificationResource extends Resource
{
    public static string $model = UserNotification::class;

    public static string $title = 'Уведомления для пользователей';

    public static array $activeActions = ['create', 'show', 'delete'];

    public function query(): Builder
    {
        return parent::query()
            ->where('for_all', true);
    }
    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            NoInput::make('Уведомление', 'value', function ($item) {
                $prefix = config('moonshine.route.prefix');
                echo '<a href="/' . $prefix . '/resource/user-notification-resource/'
                    . $item->id . '">' . $item->value->title . '</a>';
            })->hideOnCreate()
                ->hideOnForm(),
            NoInput::make('Текст', 'value', function ($item) {
                return optional($item->value)->text;
            })->hideOnCreate()
                ->hideOnIndex(),
            BazaarUserNotificationsHasOne::make('Уведомление', 'value')->fields([
                ID::make()->sortable(),
                Text::make('Заголовок', 'title'),
                TextArea::make('Текст', 'text'),
            ])->fullPage()->hideOnIndex()->hideOnDetail(),
            Date::make('Дата', 'created_at')
                ->readonly()
                ->withTime()
            ->hideOnForm(),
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
