<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\MenuPromoBlock;

use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Select;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class MenuPromoBlockResource extends Resource
{
	public static string $model = MenuPromoBlock::class;

	public static string $title = 'Промо-блоки для меню';

    public string $titleField = 'title';

    public static string $orderType = 'ASC';

    protected string $routeAfterSave = 'edit';

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            Text::make('Заголовок', 'title')
                ->required(),
            SwitchBoolean::make('Активность', 'active')
                ->default(true),
            HasMany::make('Слайдеры', 'sliders', new MenuSliderResource())
                ->resourceMode(),
        ];
	}

	public function rules(Model $item): array
	{
	    return [];
    }

    public function search(): array
    {
        return ['id', 'title'];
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
