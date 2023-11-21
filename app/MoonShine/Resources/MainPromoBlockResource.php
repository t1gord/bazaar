<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\MainPromoBlock;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class MainPromoBlockResource extends Resource
{
    public static string $model = MainPromoBlock::class;

    public static string $title = 'Промо-блоки для главной';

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
                return '<a href="/' . $prefix . '/resource/main-promo-block-resource/'
                    . $item->id . '/edit">' . $item->title . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm(),
            SwitchBoolean::make('Активность', 'active')
                ->default(true),
            HasMany::make('Слайдеры', 'sliders', new MainSliderResource())
                ->resourceMode()
                ->hideOnIndex()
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
