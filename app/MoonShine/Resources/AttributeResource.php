<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Attribute;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Select;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\QueryTags\QueryTag;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;

class AttributeResource extends Resource
{
    public static string $model = Attribute::class;

    public static string $title = 'Свойства товаров';

    public static array $activeActions = ['show', 'edit'];

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            NoInput::make('Название', 'name', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/attribute-resource/'
                    . $item->id . '/edit">' . $item->name . '</a>';
            }),
            SwitchBoolean::make('Показывать в фильтре', 'filterable')
                ->autoUpdate(false)
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Показывать в фильтре', 'filterable', function ($item) {
                echo $item->filterable ? 'Да' : 'Нет';
            })
                ->hideOnUpdate()
                ->hideOnCreate(),
            SwitchBoolean::make('Показать на странице товара', 'active')
                ->autoUpdate(false)
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('Показать на странице товара', 'active', function ($item) {
                echo $item->active ? 'Да' : 'Нет';
            })
                ->hideOnIndex()
                ->hideOnUpdate()
                ->hideOnCreate(),
            Select::make('Тип фильтра', 'filter_type')
                ->options([
                    'radio' => 'radio',
                    'checkbox' => 'checkbox',
                    'range' => 'range',
                    'switch' => 'switch',
                ])
                ->nullable()
        ];
    }


    public function queryTags(): array
    {
        return [
            QueryTag::make(
                'Показываются в фильтре',
                Attribute::query()->where('filterable', true)->where('active', true)
            ),

            QueryTag::make(
                'Не показываются на странице товара',
                Attribute::query()->where('filterable', true)->where('active', false)
            ),


            QueryTag::make(
                'Скрытые',
                Attribute::query()->where('filterable', false)->where('active', false)
            ),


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
