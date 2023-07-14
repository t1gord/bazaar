<?php

namespace App\Helpers\Api;

class CheckPick
{
    /**
     * Check additional params of Api-request
     */
    public static function category($query, $pick, $condition = false): array
    {
        $array = [];

        if (!$condition) {
            if (!isset($pick['images']) or $pick['images'] !== false) {
                $query->with('images');
            }

            if (!isset($pick['products']) or $pick['products'] !== false) {
                $query->with('products');
            }

            if (!isset($pick['productsCount']) or $pick['productsCount'] !== false) {
                $query->withCount('products');
            }
        } else {
            if (isset($pick['images']) and $pick['images'] === true) {
                $query->with('images');
            }

            if (isset($pick['products']) and $pick['products'] === true) {
                $query->with('products');
            }

            if (isset($pick['productsCount']) and $pick['productsCount'] === true) {
                $query->withCount('products');
            }
        }

        if ($pick && is_array($pick)) {
            foreach ($pick as $col => $value) {
                if ($value === $condition) {
                    $array[] = $col;
                }
            }
        }

        return $array;
    }


    public static function product($query, $pick, $condition = false)
    {

        if (!$condition) {
            if (!isset($pick['images']) or $pick['images'] !== false) {
              return $query->with('images');
            }
        } else {
            if (isset($pick['images']) and $pick['images'] === true) {
                return $query->with('images');
            }
        }

        return $query;

//        $array = [];
//
//        if (!$condition) {
//            if (!isset($pick['images']) or $pick['images'] !== false) {
//                $query->with('images');
//            }
//        } else {
//            if (isset($pick['images']) and $pick['images'] === true) {
//                $query->with('images');
//            }
//        }
//
//        if ($pick && is_array($pick)) {
//            foreach ($pick as $col => $value) {
//                if ($value === $condition) {
//                    $array[] = $col;
//                }
//            }
//        }
//
//        return $array;
    }

    public static function resource($pick, $field, $condition = false): bool
    {
        if (!$condition) {
            if (!isset($pick[$field]) or $pick[$field] !== false) {
                return true;
            }
        } else {
            if (isset($pick[$field]) and $pick[$field] === true) {
                return true;
            }
        }

        return false;
    }
}
