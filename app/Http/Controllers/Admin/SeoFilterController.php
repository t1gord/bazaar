<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Api\MakeUrl;
use App\Http\Controllers\Controller;
use App\Models\SeoFilterCategory;
use App\MoonShine\Fields\SeoFilter;

class SeoFilterController extends Controller
{

    public function save(SeoFilterCategory $item, SeoFilter $seoFilter): SeoFilterCategory
    {

        if ($seoFilter->requestValue() === false) {
            $item->{$seoFilter->field()} = [];
            return $item;
        }

        $requestValues = $seoFilter->requestValue();

        foreach ($requestValues as $index => $values) {

            if (isset($values['min']) || isset($values['max'])) {
                $minValue = intval($values['min'] ?? 0);
                $maxValue = intval($values['max'] ?? 0);
                $requestValues[$index]['value'] = [$minValue, $maxValue];
                unset($values['min'], $values['max']);
            }

            foreach ($values as $key => $value) {
                $values[$key] = intval($value);
            }
        }

        $mappedValues = $seoFilter->mapKeyValue(collect($requestValues));

        $item->{$seoFilter->field()} = $mappedValues;

        $item->save();

        MakeUrl::seoFilter($item);

        return $item;
    }
}
