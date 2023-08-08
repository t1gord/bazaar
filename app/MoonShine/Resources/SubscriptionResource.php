<?php

namespace App\MoonShine\Resources;

use App\MoonShine\Fields\BazaarImage;
use Illuminate\Database\Eloquent\Model;
use App\Models\Subscription;

use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Slug;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class SubscriptionResource extends Resource
{
	public static string $model = Subscription::class;

	public static string $title = 'Виды подписок';

    public string $titleField = 'name';

	public function fields(): array
	{
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Название', 'name')
                        ->required()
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
