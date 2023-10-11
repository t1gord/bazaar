<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Social;

use MoonShine\Fields\Image;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class SocialResource extends Resource
{
	public static string $model = Social::class;

	public static string $title = 'Socials';

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            Text::make('Название соц. сети', 'name'),
            Image::make('Иконка', 'logo')
                ->removable()
                ->dir('/images/icons')
                ->disk('public')
                ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg']),
            Text::make('Ссылка', 'link'),
            SwitchBoolean::make('Показать', 'active'),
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
