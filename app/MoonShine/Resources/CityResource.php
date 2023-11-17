<?php

namespace App\MoonShine\Resources;

use App\Models\City;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Block;
use MoonShine\Fields\Email;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Number;
use MoonShine\Fields\Phone;
use MoonShine\Fields\Slug;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Filters\TextFilter;
use MoonShine\QueryTags\QueryTag;
use MoonShine\Resources\Resource;


class CityResource extends Resource
{
    public static string $model = City::class;

    public static string $title = 'Города';

    public string $titleField = 'name';

    public static int $itemsPerPage;

    public static string $orderField = 'name';
    public static string $orderType = 'ASC';


    public function fields(): array
    {
        return [
            Block::make('Contact information', [
                ID::make()->sortable(),
                Text::make('Название', 'name')
                    ->sortable()
                    ->required()
                    ->hideOnIndex()
                    ->hideOnDetail(),
                NoInput::make('Название', 'name', function ($item) {
                    $prefix = config('moonshine.route.prefix');
                    return '<a href="/' . $prefix . '/resource/city-resource/'
                        . $item->id . '/edit">' . $item->name . '</a>';
                })
                    ->hideOnUpdate()
                    ->hideOnCreate()
                    ->hideOnForm(),
                Slug::make('Slug')->from('name')->separator('-')->unique(),
                Phone::make('Телефон', 'phone')
                    ->mask('7 999 999-99-99')
                    ->hint('Телефон в формате (7 999 999-99-99)'),
                Email::make('E-mail', 'email'),
                Textarea::make('Адрес', 'address'),
                Textarea::make('Режим работы', 'work_mode')
                    ->hideOnIndex(),
                Block::make('Координаты для карты', [
                    Text::make('Широта', 'latitude')
                        ->hideOnIndex(),
                    Text::make('Долгота', 'longitude')
                        ->hideOnIndex(),
                ]),

                SwitchBoolean::make('Склад', 'sklad')
                    ->default(false)
                    ->sortable(),

                Number::make('Приоритетность', 'priority')
                    ->sortable()
                    ->hint('Только число')
                    ->default(0),
            ])


        ];
    }

    public function __construct()
    {
        if (request()->has('per_page')) {
            self::$itemsPerPage = (int)request('per_page');
        } else {
            self::$itemsPerPage = 20;
        }
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function queryTags(): array
    {
        return [
            QueryTag::make(
                'Приоритетные', // Заголовок тега
                City::query()->where('priority', '!=', 0) // Query builder
            ),

            QueryTag::make(
                'С адресом', // Заголовок тега
                City::query()->whereNotNull('address') // Query builder
            ),

            QueryTag::make(
                'Без адреса', // Заголовок тега
                City::query()->orWhereNull('address')
            ),

            QueryTag::make(
                'Все города',
                City::query()
            ),

        ];
    }

    public function search(): array
    {
        return ['id', 'name'];
    }

    public function filters(): array
    {
        return [
            TextFilter::make('Город', 'name')
        ];
    }

    public function actions(): array
    {
        return [
            FiltersAction::make(trans('moonshine::ui.filters')),
        ];
    }


}
