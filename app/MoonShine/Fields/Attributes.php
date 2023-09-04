<?php

namespace App\MoonShine\Fields;

use App\Http\Controllers\Admin\ImagesController;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use MoonShine\Fields\File;
use MoonShine\Fields\HasMany;
use MoonShine\Fields\HasOne;
use MoonShine\Fields\ID;
use MoonShine\Fields\Text;
use MoonShine\Traits\Fields\FileTrait;

final class Attributes extends HasMany
{
    public function save(Model $item): Model
    {
        if ($this->isResourceMode()) {
            return $item;
        }

        $requestValues = [];
        foreach ($this->requestValue() as $values) {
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

            foreach ($item->{$this->relation} as $attribute) {
                //$attribute->value = $requestValues[$attribute->id];
                if ($attribute->attribute_id == 4) {
                    continue;
                }
                if ($attribute->attributeValue()->exists()) {
                    $attribute->attributeValue()->update([
                        'value' => $requestValues[$attribute->id]
                    ]);
                } else {
                    /* $attribute->attributeValue()->create([
                         'value' => $requestValues[$attribute]
                     ]);*/
                }
            }


        return $item;
    }
}
