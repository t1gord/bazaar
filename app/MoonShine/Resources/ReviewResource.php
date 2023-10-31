<?php

namespace App\MoonShine\Resources;

use Illuminate\Database\Eloquent\Model;
use App\Models\Review;

use MoonShine\Fields\NoInput;
use MoonShine\Fields\Text;
use MoonShine\Fields\TinyMce;
use MoonShine\Resources\Resource;
use MoonShine\Fields\ID;
use MoonShine\Actions\FiltersAction;
use MoonShine\Fields\Date;

class ReviewResource extends Resource
{
    public static string $model = Review::class;

    public static string $title = 'Отзывы';

    public static array $activeActions = ['show', 'delete'];

    public function fields(): array
    {
        return [
            ID::make()->sortable()
                ->hideOnIndex()
                ->hideOnDetail(),
            NoInput::make('ID', 'id', function ($item) {
                $prefix = config('moonshine.route.prefix');
                return '<a href="/' . $prefix . '/resource/review-resource/'
                    . $item->id . '">' . $item->id . '</a>';
            })
                ->hideOnUpdate()
                ->hideOnCreate()
                ->hideOnForm()
                ->sortable()
                ->badge('purple'),
            Text::make('Отзыв', 'review')
                ->readonly()
                ->hideOnIndex(),
            Text::make('Предложение', 'offer')
                ->readonly()
                ->hideOnIndex(),
            Text::make('Имя пользователя', 'user_name')
                ->readonly(),
            Text::make('Телефон', 'phone')
                ->readonly()
                ->hideOnIndex(),
            Text::make('Email', 'email')
                ->readonly()
                ->hideOnIndex(),
            Date::make('Дата', 'created_at')
                ->readonly()
                ->format('d.m.Y'),
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }

    public function search(): array
    {
        return ['review', 'offer', 'user_name', 'phone', 'email'];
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
