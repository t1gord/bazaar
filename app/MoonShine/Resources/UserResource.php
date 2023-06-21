<?php

namespace App\MoonShine\Resources;

use App\MoonShine\Fields\BazaarImage;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Date;
use MoonShine\Fields\Email;
use MoonShine\Fields\Phone;
use MoonShine\Fields\Slug;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class UserResource extends Resource
{
	public static string $model = User::class;

	public static string $title = 'Users';

	public function fields(): array
	{
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Text::make('Логин', 'name')
                        ->required(),
                    Text::make('Фамилия', 'surname')
                        ->required(),
                    Email::make('Почта', 'email'),
                    Phone::make('Номер телефона', 'phone_number'),
                    Date::make('Создан', 'created_at')
                        ->withTime(),
                    Date::make('Обновлен', 'updated_at')
                        ->withTime()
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
