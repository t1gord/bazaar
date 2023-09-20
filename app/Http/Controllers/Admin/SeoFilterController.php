<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Api\MakeUrl;
use App\Http\Controllers\Controller;
use App\MoonShine\Fields\SeoFilter;
use Illuminate\Database\Eloquent\Model;

class SeoFilterController extends Controller
{

    public function save(Model $item, SeoFilter $seoFilter): Model
    {

        if ($seoFilter->requestValue() === false) {
            $item->{$seoFilter->field()} = [];
            return $item;
        }

        $requestValues = $seoFilter->requestValue();

        foreach ($requestValues as $index => $values) {
            $index = intval($index);

            foreach ($values as $key => $value) {
                $values[$key] = intval($value);
            }

            foreach ($seoFilter->getFields()->onlyFileFields() as $field) {
                $field->setParentRequestValueKey(
                    $seoFilter->field() . "." . $index
                );

                $requestValues[$index][$field->field()] = $field->hasManyOrOneSave(
                    $values[$field->field()] ?? null
                );
            }
        }

        $mappedValues = $seoFilter->mapKeyValue(collect($requestValues));
        foreach ($mappedValues as $key => $value) {
            unset($mappedValues[$key]);
            $mappedValues[intval($key)] = intval($value);
        }

        $item->{$seoFilter->field()} = $mappedValues;

        $item->save();

        MakeUrl::seoFilter($item);

        return $item;
    }
}
