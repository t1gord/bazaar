<?php

namespace App\MoonShine\Resources;

use App\Models\UserNotification;
use App\MoonShine\Fields\BazaarUserNotificationsHasOne;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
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
            BazaarUserNotificationsHasOne::make('Уведомление', 'value')->fields([
                    ID::make()->sortable(),
                    Text::make('Заголовок', 'title'),
                    TextArea::make('Текст', 'text'),
                ])->fullPage()->hideOnIndex()->hideOnDetail(),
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
