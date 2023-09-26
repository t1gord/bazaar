<?php

namespace App\MoonShine\Resources;

use App\Models\Requisite;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\ID;
use MoonShine\Fields\Text;
use MoonShine\Resources\SingletonResource;

class RequisiteResource extends SingletonResource
{
    public static string $model = Requisite::class;

    public static string $title = 'Реквизиты';

    public function getId(): int|string
    {
        return 1;
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            Text::make('ИП ФИО', 'name'),
            Text::make('ЮР. АДРЕС', 'legal_address'),
            Text::make('ФАКТ. АДРЕС', 'actual_address_one'),
            Text::make('ФАКТ. АДРЕС', 'actual_address_two'),
            Text::make('ИНН', 'inn'),
            Text::make('ОГРНИП', 'ogrn'),
            Text::make('Р/С', 'rs'),
            Text::make('БАНК', 'bank'),
            Text::make('БИК', 'bik'),
            Text::make('К/С', 'ks'),
        ];
    }

    public function rules(Model $item): array
    {
        return [];
    }
}
