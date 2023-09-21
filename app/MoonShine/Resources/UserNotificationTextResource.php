<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\UserNotificationText;

use MoonShine\Fields\Date;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class UserNotificationTextResource extends Resource
{
	public static string $model = UserNotificationText::class;

	public static string $title = 'Тексты и шаблоны уведомлений';

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            Text::make('Заголовок', 'title'),
            Textarea::make('Текст', 'text')
                ->hideOnIndex(),
            SwitchBoolean::make('шаблон', 'is_pattern')
                ->default(false)
                ->autoUpdate(false),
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
