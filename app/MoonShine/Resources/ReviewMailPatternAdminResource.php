<?php

namespace App\MoonShine\Resources;

use App\Enums\NotificationPatternAdminEnum;
use App\Models\UserNotificationText;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\SingletonResource;


class ReviewMailPatternAdminResource extends SingletonResource
{
	public static string $model = UserNotificationText::class;

	public static string $title = 'Шаблон письма о получении сообщения из формы с сайта администратору';

    public function getId(): int|string
    {
        return NotificationPatternAdminEnum::REVIEW_PATTERN->id();
    }

    public function fields(): array
	{
		return [
            ID::make()->sortable(),
            NoInput::make('')
                ->customView('admin.fields.review_instruction'),
            Text::make('Заголовок', 'title')
                ->hideOnIndex()
                ->hideOnDetail(),
            Textarea::make('Текст', 'text')
                ->hideOnIndex(),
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
