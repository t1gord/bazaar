<?php

namespace App\MoonShine\Resources;

use App\Models\StaticPage;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Actions\FiltersAction;
use MoonShine\Decorations\Tab;
use MoonShine\Decorations\Tabs;
use MoonShine\Fields\ID;
use MoonShine\Fields\NoInput;
use MoonShine\Fields\Slug;
use MoonShine\Fields\Text;
use MoonShine\Fields\TinyMce;
use MoonShine\Resources\Resource;

class StaticPageResource extends Resource
{
    public static string $model = StaticPage::class;

    public static string $title = 'Статичные страницы';

    public function fields(): array
    {
        return [
            Tabs::make([
                Tab::make('Основные данные', [
                    ID::make()->sortable(),
                    Text::make('Заголовок', 'title')
                        ->required()
                        ->hideOnIndex()
                        ->hideOnDetail(),
                    NoInput::make('Заголовок', 'title', function ($item) {
                        $prefix = config('moonshine.route.prefix');
                        return '<a href="/' . $prefix . '/resource/static-page-resource/'
                            . $item->id . '/edit">' . $item->title . '</a>';
                    })
                        ->hideOnUpdate()
                        ->hideOnCreate()
                        ->hideOnForm(),
                    Slug::make('Псевдоним для url', 'code')
                        ->from('title')
                        ->separator('_')
                        ->unique(),
                    TinyMce::make('Контент', 'data')
                        ->required()
                        ->hideOnIndex(),

                ]),
                Tab::make('SEO', [
                    Text::make('Title', 'seo_title')
                        ->hideOnIndex(),
                    Text::make('Description', 'seo_description')
                        ->hideOnIndex(),
                    Text::make('Keywords', 'seo_keywords')
                        ->hideOnIndex(),
                ]),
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
