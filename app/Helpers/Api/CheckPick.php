<?php

namespace App\Helpers\Api;

class CheckPick
{
    /**
     * Check additional params of Api-request
     */
    public static function category($query, $pick = false, $condition = false)
    {
        if (!$condition) {
            if (!isset($pick['products']) or $pick['products'] !== false) {
                $query = $query->with('products');
            }

            if (!isset($pick['images']) or $pick['images'] !== false) {
                $query = $query->with('images');
            }

            if (!isset($pick['url']) or $pick['url'] !== false) {
                $query = $query->with('url');
            }

            if (!isset($pick['productsCount']) or $pick['productsCount'] !== false) {
                $query = $query->withCount('products');
            }

            if (!isset($pick['colorsCount']) or $pick['colorsCount'] !== false) {
                $query = $query->withCount('productsWithColor');
            }

        } else {
            if (!isset($pick['products']) or $pick['products'] !== false) {
                $query = $query->with('products');
            }

            if (isset($pick['images']) and $pick['images'] === true) {
                $query = $query->with('images');
            }

            if (isset($pick['url']) and $pick['url'] === true) {
                $query = $query->with('url');
            }

            if (isset($pick['productsCount']) and $pick['productsCount'] === true) {
                $query = $query->withCount('products');
            }

            if (isset($pick['colorsCount']) and $pick['colorsCount'] === true) {
                $query = $query->withCount('productsWithColor');
            }
        }

        return $query;
    }


    public static function product($query, $pick, $condition = false)
    {
        if (!$condition) {
            if (!isset($pick['images']) or $pick['images'] !== false) {
                $query = $query->with('images');
            }
            if (!isset($pick['url']) or $pick['url'] !== false) {
                $query = $query->with('url');
            }
        } else {
            if (isset($pick['images']) and $pick['images'] === true) {
                $query = $query->with('images');
            }
            if (isset($pick['url']) and $pick['url'] === true) {
                $query = $query->with('url');
            }
        }

        return $query;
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
