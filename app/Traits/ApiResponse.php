<?php

namespace App\Traits;

use App\Helpers\Constants\ErrorCode;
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


        if (is_object($result)) {
            $object = $result;

            if (isset($result->resource))
                $object = $result->resource;

            if (method_exists($object, 'perPage')) {
                $meta['currentPage'] = $result->currentPage();
                $meta['allPages'] = $result->lastPage();
                $meta['totalItems'] = $result->total();
            }
        }

        return response()->json(self::makeResponse($result, $message, $meta), $code);
    }


    /**
     * @param $error
     * @param string|ErrorCode $errorCode
     * @param int $code
     * @param array $data
     * @return JsonResponse
     */
    public function sendError($error, string|ErrorCode $errorCode = 'unknown', int $code = 400, array $data = []): JsonResponse
    {
        return response()->json(self::makeError($error, $errorCode, $data), $code);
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
     * @param string|ErrorCode $errorCode
     * @return array
     */
    public static function makeError($message, string|ErrorCode $errorCode = 'unknown', array $data = []): array
    {
        $return = [
            'ok' => false,
            'message' => $message,
            'code' => $errorCode
        ];

        if ($data) {
            $return['data'] = $data;
        }

        return $return;
    }


}
