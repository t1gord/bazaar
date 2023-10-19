<?php

namespace App\Helpers\Api;

use Illuminate\Database\Eloquent\Builder;

/**
 * Вспомогательные методы для проверки установок ответа в поле pick запроса
 */
class CheckPick
{
    /**
     * Проверка значений в поле pick запроса категории.
     * $condition = инвертировать настройки или нет, задается в additional.invertPick запроса.
     * Добавляет или исключает отношения из построителя запроса.
     * @param Builder $query
     * @param array|null $pick
     * @param bool $condition
     * @return Builder
     */
    public static function category(Builder $query, array $pick = null, bool $condition = false): Builder
    {
        if (!isset($pick['products']) or $pick['products'] !== false) {
            $query = $query->with('products');
        }

        if (!$condition) {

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


    /**
     * Проверка значений в поле pick запроса товара.
     * $condition = инвертировать настройки или нет, задается в additional.invertPick запроса.
     * Добавляет или исключает отношения из построителя запроса.
     * @param Builder $query
     * @param array|null $pick
     * @param bool $condition
     * @return Builder
     */
    public static function product(Builder $query, array $pick = null, bool $condition = false): Builder
    {
        if ($condition === false) {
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


    /**
     * Проверка значений в поле pick запроса товара или категории.
     * $condition = инвертировать настройки или нет, задается в additional.invertPick запроса.
     * Добавляет или исключает поля из ответа.
     * @param string $field
     * @param array|null $pick
     * @param bool $condition
     * @return bool
     */
    public static function resource(string $field, array $pick = null, bool $condition = false): bool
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
