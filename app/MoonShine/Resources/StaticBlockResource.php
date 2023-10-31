<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\StaticBlock;

use MoonShine\Fields\NoInput;
use MoonShine\Fields\Slug;
use MoonShine\Fields\Text;
use MoonShine\Fields\TinyMce;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class StaticBlockResource extends Resource
{
	public static string $model = StaticBlock::class;

	public static string $title = 'Статичные контентные блоки';

	public function fields(): array
	{
		return [
		    ID::make()
                ->sortable(),
            Text::make('Заголовок', 'title')
                ->required()
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Заголовок', 'title', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/static-block-resource/'
                    . $item->id . '/edit">' . $item->title . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),
            Slug::make('Код', 'code')
                ->from('title')
                ->separator('_')
                ->unique(),
            TinyMce::make('Контент', 'data')
                ->required()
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
