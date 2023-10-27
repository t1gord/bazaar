<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserNotificationText;

use MoonShine\Fields\Date;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;
use Illuminate\Contracts\Database\Eloquent\Builder;

class UserNotificationTextResource extends Resource
{
    public static string $model = UserNotificationText::class;

    public static string $title = 'Шаблоны уведомлений';
    public static array $activeActions = ['create', 'show', 'edit'];

    public function query(): Builder
    {
        return parent::query()
            ->where('is_pattern', true);
    }
    public function fields(): array
    {
        return [
            ID::make()->sortable(),
/*            NoInput::make('')
                ->customView('admin.fields.notification_text_instruction'),*/

            Text::make('Заголовок', 'title')
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Заголовок', 'title', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/user-notification-text-resource/'
                    . $item->id . '/edit">' . $item->title . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),

            Textarea::make('Текст', 'text')
                ->hideOnIndex(),

            //или в таблице что бы было по умолчанию тру
            SwitchBoolean::make('шаблон', 'is_pattern')
                ->default(true)
                ->autoUpdate(false)
                ->hideOnIndex()
                ->hideOnCreate()
                ->hideOnDetail()
                ->hideOnUpdate(),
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
