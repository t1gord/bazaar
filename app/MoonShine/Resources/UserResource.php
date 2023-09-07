<?php

namespace App\MoonShine\Resources;

use App\MoonShine\Fields\BazaarImage;
use App\MoonShine\Fields\BazaarSwitchBoolean;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\SwitchBoolean;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\Date;
use MoonShine\Fields\Email;
use MoonShine\Fields\Phone;
use MoonShine\Fields\Select;
use MoonShine\Fields\Slug;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;
use function Clue\StreamFilter\fun;

class UserResource extends Resource
{
    public static string $model = User::class;

    public static string $title = 'Пользователи';

    public string $titleField = 'name';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные настройки', [
                    ID::make()->sortable(),
                    Email::make('Почта (логин)', 'email')
                        ->required(),
                    Text::make('Имя', 'name')
                        ->required(),
                    Phone::make('Номер телефона', 'phone_number')
                        ->hideOnIndex(),
                    BazaarImage::make('Аватар', 'avatar')
                        ->dir('/images/user')
                        ->disk('public')
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp'])
                        ->removable(),
                    Date::make('Создан', 'created_at')
                        ->withTime()
                        ->hideOnIndex(),
                    Date::make('Обновлен', 'updated_at')
                        ->withTime()
                        ->hideOnIndex(),
                    BazaarSwitchBoolean::make('Юр. лицо', 'type')
                        ->autoUpdate(false)
                        ->onValue(1)
                        ->offValue(0),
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
        return ['id', 'name', 'surname', 'email', 'phone_number'];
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
