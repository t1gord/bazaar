<?php

namespace App\MoonShine\Resources;

use Illuminate\Validation\Rule;
use MoonShine\Decorations\Block;
use MoonShine\Decorations\Column;
use MoonShine\Decorations\Grid;
use MoonShine\Fields\Date;
use MoonShine\Fields\Email;
use MoonShine\Fields\ID;
use MoonShine\Fields\Image;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Password;
use MoonShine\Fields\PasswordRepeat;
use MoonShine\Fields\Text;
use MoonShine\Resources\MoonShineUserResource;

class BazaarMoonShineUserResource extends MoonShineUserResource
{

    public function fields(): array
    {
        return [
            Grid::make([
                Column::make([
                    Block::make(
                        trans('moonshine::ui.resource.main_information'),
                        [
                            ID::make()
                                ->sortable()
                                ->useOnImport()
                                ->showOnExport(),

                            Text::make(
                                trans('moonshine::ui.resource.name'),
                                'name'
                            )
                                ->required()
                                ->useOnImport()
                                ->showOnExport()
                                ->hideOnIndex()
                                ->hideOnDetail(),
                            NoInput::make( 'Имя','name', function ($item) {
                                $prefix = config('moonshine.route.prefix');
                                return '<a href="/' . $prefix . '/resource/bazaar-moon-shine-user-resource/'
                                    . $item->id . '/edit">' . $item->name . '</a>';
                            })
                                ->hideOnUpdate()
                                ->hideOnCreate()
                                ->hideOnForm(),

                            Image::make(
                                trans('moonshine::ui.resource.avatar'),
                                'avatar'
                            )
                                ->removable()
                                ->showOnExport()
                                ->dir('moonshine_users')
                                ->allowedExtensions(
                                    ['jpg', 'png', 'jpeg', 'gif']
                                ),

                            Date::make(
                                trans('moonshine::ui.resource.created_at'),
                                'created_at'
                            )
                                ->format("d.m.Y")
                                ->default(now()->toDateTimeString())
                                ->sortable()
                                ->hideOnForm()
                                ->showOnExport(),

                            Email::make(
                                trans('moonshine::ui.resource.email'),
                                'email'
                            )
                                ->sortable()
                                ->showOnExport()
                                ->required(),
                        ]
                    ),

                    Block::make(
                        trans('moonshine::ui.resource.change_password'),
                        [
                            Password::make(
                                trans('moonshine::ui.resource.password'),
                                'password'
                            )
                                ->customAttributes(
                                    ['autocomplete' => 'new-password']
                                )
                                ->hideOnIndex()
                                ->hideOnExport()
                                ->hideOnDetail()
                                ->eye(),

                            PasswordRepeat::make(
                                trans('moonshine::ui.resource.repeat_password'),
                                'password_repeat'
                            )
                                ->customAttributes(
                                    ['autocomplete' => 'confirm-password']
                                )
                                ->hideOnIndex()
                                ->hideOnExport()
                                ->hideOnDetail()
                                ->eye(),
                        ]
                    ),
                ]),
            ]),
        ];
    }


    public function search(): array
    {
        return ['id', 'name', 'email'];
    }


    public function components(): array
    {
        return [

        ];
    }

    /**
     * @return array{name: string, moonshine_user_role_id: string, email: array, password: string}
     */
    public function rules($item): array
    {
        return [
            'name' => 'required',
            'email' => [
                'sometimes',
                'bail',
                'required',
                'email',
                Rule::unique('moonshine_users')->ignoreModel($item),
            ],
            'password' => $item->exists
                ? 'sometimes|nullable|min:6|required_with:password_repeat|same:password_repeat'
                : 'required|min:6|required_with:password_repeat|same:password_repeat',
        ];
    }
}
