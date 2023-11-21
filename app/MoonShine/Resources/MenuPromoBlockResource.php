<?php

namespace App\MoonShine\Resources;

use App\Models\MenuPromoBlock;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;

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
                ->required()
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Заголовок', 'title', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/menu-promo-block-resource/'
                    . $item->id . '/edit">' . $item->title . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),
            SwitchBoolean::make('Активность', 'active')
                ->default(true),
            HasMany::make('Слайдеры', 'sliders', new MenuSliderResource())
                ->resourceMode()
                ->hideOnIndex(),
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
