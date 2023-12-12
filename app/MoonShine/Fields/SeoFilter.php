<?php

namespace App\MoonShine\Fields;

use App\Enums\AttributeEnum;
use App\Helpers\Constants\CoreValue;
use App\Http\Controllers\Admin\SeoFilterController;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use MoonShine\Fields\Json;
use MoonShine\Fields\Number;
use MoonShine\Fields\Select;
use MoonShine\Fields\Text;
use MoonShine\Traits\Fields\Searchable;

class SeoFilter extends Json
{
    use Searchable;

    protected static string $view = 'admin.fields.seo_filter_field';

    protected bool $keyValue = false;

    protected bool $onlyValue = false;

    protected bool $group = true;

    /**
     * Устанавливает поля для работы с парой "ключ-значение".
     */

    public function keyValue(
        string $key = 'Key',
        string $value = 'Value'
    ): static
    {
        $this->keyValue = true;
        $this->onlyValue = false;
        $attributes = Attribute::where('filterable', true)->orWhere('id', AttributeEnum::SALE->id())->pluck('name', 'id')->toArray();

        foreach ($attributes as $id => $name) {
            if ($name == 'Цена') {
                $attributes['p'] = $name;
                unset($attributes[$id]);
            }
        }

        $values = AttributeValue::whereHas('filterAttributes')->pluck('value', 'value')->toArray();

        if (!isset($values[CoreValue::Yes])){
            $values = array_merge($values, [CoreValue::Yes => 'Да']);
        } else {
            $values[CoreValue::Yes] = 'Да';
        }

        $this->fields([
            Select::make($key, 'key')
                ->options($attributes)
                ->searchable()
                ->nullable(),

            Select::make($value, 'value')
                ->options($values)
                ->searchable()
                ->nullable(),
            Number::make('От', 'min'),
            Number::make('До', 'max')
        ]);

        return $this;
    }

    /**
     * Устанавливает поля только для значения.
     */
    public function onlyValue(
        string $value = 'Value'
    ): static
    {
        $this->keyValue = false;
        $this->onlyValue = true;

        $this->fields([
            Text::make($value, 'value')
                ->customAttributes($this->attributes()->getAttributes()),
        ]);

        return $this;
    }

    /**
     * Преобразует коллекцию данных в соответствии с установленными полями.
     */
    public function mapKeyValue(Collection $collection): array
    {
        if ($this->hasFields()) {
            $fields = $this->getFields()->formFields();
            $collection = $collection->map(function ($data) use ($fields) {
                foreach ($fields as $field) {
                    if ($field instanceof Json && $field->isKeyOrOnlyValue()) {
                        $data[$field->field()] = $field->mapKeyValue(
                            collect($data[$field->field()] ?? [])
                        );
                    }
                }

                return $data;
            });
        }

        return $collection->mapWithKeys(function ($data, $key) {
            if ($this->isOnlyValue()) {
                return [$key => $data['value']];
            }

            if ($data['key'] == 20) {
                $data['key'] = 'p';
            }

            if (is_array($data['value'])) {

                return [$data['key'] => $data['value']];
            } else {

                $attributeValue = AttributeValue::where('value', $data['value'])->first();
                return [$data['key'] => $attributeValue->id];
            }
        })->toArray();
    }

    /**
     * Сохраняет элемент модели через контроллер SeoFilterController.
     */
    public function save(Model $item): Model
    {
        return app(SeoFilterController::class)->save($item, $this);
    }

    public function isKeyValue(): bool
    {
        return $this->keyValue;
    }

    public function isOnlyValue(): bool
    {
        return $this->onlyValue;
    }

    public function isKeyOrOnlyValue(): bool
    {
        return $this->keyValue || $this->onlyValue;
    }

    /**
     * Возвращает значение для отображения на форме, основываясь на текущей конфигурации поля.
     */
    public function formViewValue(Model $item): mixed
    {
        $filterData = $item->filter ?? [];

        if ($this->isKeyOrOnlyValue()) {
            $attributeValueObjects = AttributeValue::findMany(array_values(array_filter($filterData, function ($value) {
                return !is_array($value); })))->keyBy('id');

            return collect($filterData)->map(function ($value, $key) use ($attributeValueObjects) {

                if (is_array($value)) {
                    return [
                        'key' => $key,
                        'min' => $value[0],
                        'max' => $value[1]
                    ];
                }

                $actualValue = $attributeValueObjects->get($value) ? $attributeValueObjects->get($value)->value : $value;

                return ['key' => $key, 'value' => $actualValue];
            })
                ->values()
                ->toArray();
        }

        return parent::formViewValue($item);
    }


    /**
     * Извлекает значения из предоставленного массива данных.
     */
    public function extractValues(array $data): array
    {
        $key = $data['key'] ?? '';
        $value = $data['value'] ?? '';

        if ($this->isKeyValue()) {
            return [
                'key' => $key,
                'value' => $value,
            ];
        }

        if ($this->isOnlyValue()) {
            return [
                'value' => $value,
            ];
        }

        return $data;
    }

}

