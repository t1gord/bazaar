<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckQuery
{

    public static function get(Request $request)
    {
        $query = $request->input('query');

        if (!$query) {
            return response()->json([
                'ok' => false,
                'error' => 'query is empty'
            ]);
        }

        return $query;
    }


    public static function field($array, $field)
    {
        if (!isset($array[$field])) {
            return response()->json([
                'ok' => false,
                'error' => "query.$field is empty"
            ]);
        }

        return $array[$field];
    }


    public static function cookie(Request $request, $field): JsonResponse|array|string
    {
        $cookie = $request->cookie($field);

        if (!$cookie) {
            return response()->json([
                'ok' => false,
                'error' => "cookie.$field is not found"
            ]);
        }

        return $cookie;
    }
}
