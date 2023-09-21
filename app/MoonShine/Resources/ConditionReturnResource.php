<?php

namespace App\MoonShine\Resources;

use App\Models\ConditionReturn;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\Text;
use MoonShine\Fields\TinyMce;
use MoonShine\Resources\SingletonResource;
use MoonShine\Fields\ID;

class ConditionReturnResource extends SingletonResource
{
	public static string $model = ConditionReturn::class;

	public static string $title = 'Условия возврата';

    public function getId(): int|string
    {
        return 1;
    }

	public function fields(): array
	{
		return [
		    ID::make()->sortable(),
            TinyMce::make('Первый блок ', 'first'),
            Text::make('Ссылка', 'link'),
            TinyMce::make('Второй блок', 'second'),
        ];
	}

	public function rules(Model $item): array
    {
        return [];
    }
}
