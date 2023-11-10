<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\MailTemplate;

use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class MailTemplateResource extends Resource
{
	public static string $model = MailTemplate::class;

	public static string $title = 'Шаблоны писем';

    public static array $activeActions = ['show', 'edit'];

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            Text::make('Заголовок', 'title'),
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
