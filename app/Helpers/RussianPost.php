<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use LapayGroup\RussianPost\Exceptions\RussianPostException;
use LapayGroup\RussianPost\Providers\OtpravkaApi;
use LapayGroup\RussianPost\Providers\Tracking;

class RussianPost
{
    public static function authData($method): array
    {
        $authData = [
            'otpravka' => [
                'auth' => [
                    'otpravka' => [
                        'token' => config('services.post.token'),
                        'key' => config('services.post.key'),
                    ]
                ]
            ],

            'tracking' => [
                'auth' => [
                    'tracking' => [
                        'login' => config('services.post.login'),
                        'password' => config('services.post.password'),
                    ]
                ]
            ]
        ];

        return ($authData[$method]) ?? [];
    }


    public static function offices($postalCode = false, $address = false): JsonResponse|\stdClass
    {
        $error = $postalCodes = $officeList = [];

        try {
            $api = new OtpravkaApi(self::authData('otpravka'));

            if (!$postalCode) {
                if ($address) {
                    $result = $api->searchPostOfficeByAddress($address);
                    $postalCodes = $result['postoffices'] ?? false;
                } else {
                    return Error::empty('postalCode or address');
                }
            }

            $return = new \stdClass();

            if ($postalCodes) {
                if (count($postalCodes) == 1) {
                    $officeList[] = $api->searchPostOfficeByIndex($postalCodes[0]);
                } else {
                    foreach ($postalCodes as $code) {
                        $officeList[] = $api->searchPostOfficeByIndex($code);
                    }
                }
            } elseif ($postalCode) {
                $officeList[] = $api->searchPostOfficeByIndex($postalCode);
            } else {
                return Error::empty('postalCode');
            }

            $return->data = $officeList;

            return $return;

        } catch (\InvalidArgumentException $e) {
            $error['InvalidArgument'] = $e->getMessage();
        } catch (RussianPostException $e) {
            $error['Response from Post RF'] = $e->getMessage();
        } catch (\Exception $e) {
            $error['Other'] = $e->getMessage();
        }

        return response()->json([
            'ok' => false,
            'error' => $error
        ]);
    }


    public static function status()
    {
        $error = [];

        try {
            $tracking = new Tracking('single', self::authData('tracking'));
            $result = $tracking->getOperationsByRpo('10944022440321');
            return $result;
        } catch (\SoapFault $e) {
            $error[] = $e->getMessage();
        }

        return response()->json([
            'ok' => false,
            'error' => $error
        ]);
    }
}
