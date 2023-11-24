<?php

namespace App\MoonShine\Resources;

use App\Models\SiteSettings;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Decorations\Block;
use MoonShine\Fields\BelongsTo;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\ID;
use MoonShine\Fields\Image;
use MoonShine\Fields\Number;
use MoonShine\Fields\SwitchBoolean;
use MoonShine\Fields\Text;
use MoonShine\Fields\Textarea;
use MoonShine\Resources\SingletonResource;

class SiteSettingsResource extends SingletonResource
{
    public static string $model = SiteSettings::class;

    public static string $title = 'Настройки сайта';

    public function getId(): int|string
    {
        return 1;
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Название', 'name'),
            Text::make('Слоган', 'slogan'),
            Text::make('Телефон', 'phone'),
            Text::make('E-mail', 'email'),
            Text::make('Адрес', 'address'),
            Textarea::make('Режим работы', 'work_time'),
            Image::make('Логотип', 'logo')
                ->dir('/images/logos')
                ->disk(config('app.imagesDisk'))
                ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg'])
                ->removable(),
            Image::make('Фавикон', 'favicon')
                ->dir('/images/icons')
                ->disk(config('app.imagesDisk'))
                ->allowedExtensions(['png', 'webp', 'svg', 'ico'])
                ->removable(),
            Text::make('Заголовок окна браузера /title/', 'title'),
            Text::make('Описание /meta description/', 'description'),
            Text::make('Копирайт в подвале сайта', 'copyright'),
            HasMany::make('Социальные сети', 'socials')
                ->fields([
                    ID::make(),
                    Text::make('Название соц. сети', 'name')
                        ->required(),
                    Image::make('Иконка', 'logo')
                        ->removable()
                        ->dir('/images/icons')
                        ->disk(config('app.imagesDisk'))
                        ->allowedExtensions(['jpg', 'gif', 'png', 'webp', 'svg']),
                    Text::make('Ссылка', 'link')
                        ->required(),
                    SwitchBoolean::make('Показать', 'active'),
                ])
                ->removable()
                ->fullPage()
                ->hideOnIndex(),

            Block::make('Настройки интернет-магазина', [
                Number::make('Минимальная стоимость доставки', 'min_delivery_price')
                    ->hint('в рублях'),
                Number::make('Минимальная возможность покупки', 'min_count_buy')
                    ->hint('в метрах'),
                Number::make('Максимальное время отправки', 'max_shipping_time')
                    ->hint('в днях'),
            ]),

        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }
}
