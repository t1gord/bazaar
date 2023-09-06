<?php

namespace App\Helpers;

use Illuminate\Http\Request;

class CheckQuery
{
    public function __construct(Request $request)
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
}
