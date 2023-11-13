<?php

namespace App\MoonShine\Fields;

use App\Models\Attribute;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\HasOne;
use MoonShine\Fields\ID;

final class Attributes extends HasMany
{
    public function save(Model $item): Model
    {
        if ($this->isResourceMode()) {
            return $item;
        }

        $requestValues = [];

        $requestValuesRaw = $this->requestValue();
        if (is_array($requestValuesRaw) || is_object($requestValuesRaw)) {
            foreach ($requestValuesRaw as $values) {
                $identity = $this instanceof HasOne ? $item->{$this->relation()}?->getKey() : null;
                $value = null;

                foreach ($this->getFields()->onlyFields() as $field) {
                    if ($field instanceof ID) {
                        $identity = $values[$field->field()] ?? null;
                    } else {
                        $value = $values[$field->field()] ?? null;
                    }
                }

                $requestValues[$identity] = $value;
            }
        }

        $relationValues = $item->{$this->relation};
        if (is_array($relationValues) || is_object($relationValues)) {
            foreach ($relationValues as $attribute) {
                if ($attribute->attributeValue()->exists()) {
                    $attribute->attributeValue()->update([
                        'value' => $requestValues[$attribute->id]
                    ]);
                } else {
                    $newAttribute = new Attribute();
                    $newAttribute->value = $requestValues[$attribute->id];
                    $newAttribute->save();

                    $item->productAttributes()->attach($newAttribute);
                }
            }
        }

        return $item;
    }
}
