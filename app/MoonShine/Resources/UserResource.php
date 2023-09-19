<?php

namespace App\MoonShine\Resources;

use App\Models\User;
use App\MoonShine\Fields\BazaarImage;
use App\MoonShine\Fields\BazaarSwitchBoolean;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Database\Eloquent\Builder;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\Date;
use MoonShine\Fields\Email;
use MoonShine\Fields\ID;
use MoonShine\Fields\Password;
use MoonShine\Fields\PasswordRepeat;
use MoonShine\Fields\Phone;
use MoonShine\Fields\Text;
use MoonShine\QueryTags\QueryTag;
use MoonShine\Resources\Resource;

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
                    Phone::make('Номер телефона', 'phone_number'),
                    Password::make('Пароль', 'password')
                        ->hideOnIndex(),
                    PasswordRepeat::make('Повторите пароль', 'password_repeat')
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
                    Date::make('Удален', 'deleted_at')
                        ->withTime()
                        ->nullable()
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

    public function queryTags(): array
    {
        return [
            QueryTag::make(
                'Удаленные',
                fn(Builder $query) => $query->onlyTrashed()
            ),
        ];
    }
}
