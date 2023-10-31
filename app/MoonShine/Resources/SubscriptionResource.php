<?php

namespace App\MoonShine\Resources;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;

class SubscriptionResource extends Resource
{
    public static string $model = Subscription::class;

    public static string $title = 'Виды подписок';

    public string $titleField = 'name';

    public static array $activeActions = ['create', 'show', 'edit'];

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Название', 'name')
                        ->required()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('Название', 'name', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/subscription-resource/'
                            . $item->id . '/edit">' . $item->name . '</a>';
                    })
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnForm(),
                    SwitchBoolean::make('Активность', 'active')
                ])
            ])
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function search(): array
    {
        return ['id', 'name'];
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
