<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * @param $result
     * @param int $code
     * @param string $message
     * @param array $meta
     * @return JsonResponse
     */
    public function sendResponse($result, int $code = 200, string $message = '', array $meta = []): JsonResponse
    {
        if (method_exists($result, 'perPage')) {
            $meta['currentPage'] = $result->currentPage();
            $meta['allPages'] = $result->lastPage();
            $meta['totalItems'] = $result->total();
        }

        return response()->json(self::makeResponse($result, $message, $meta), $code);
    }


    /**
     * @param $error
     * @param int $code
     * @param array $data
     * @return JsonResponse
     */
    public function sendError($error, int $code = 400, array $data = []): JsonResponse
    {
        return response()->json(self::makeError($error, $data), $code);
    }


    /**
     * @param $data
     * @param string $message
     * @param array $meta
     * @return array
     */
    public static function makeResponse($data, string $message = '', array $meta = []): array
    {

        $return = [
            'ok' => true,
            'data' => $data,
        ];

        if ($meta) {
            $return['meta'] = $meta;
        }

        if ($message) {
            $return['message'] = $message;
        }

        return $return;
    }


    /**
     * @param $message
     * @param array $data
     * @return array
     */
    public static function makeError($message, array $data = []): array
    {
        $return = [
            'ok' => false,
            'message' => $message,
        ];

        if ($data) {
            $return['data'] = $data;
        }

        return $return;
    }


}
