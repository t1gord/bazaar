<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use LapayGroup\RussianPost\Exceptions\RussianPostException;
use LapayGroup\RussianPost\Providers\OtpravkaApi;

class RussianPost
{
    public static function authData(): array
    {
        return [
            'auth' => [
                'otpravka' => [
                    'token' => config('services.post.token'),
                    'key' => config('services.post.key'),
                ]
            ]
        ];
    }


/*    public static function setCurl($curl)
    {
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: AccessToken '. config('services.post.token')));
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('X-User-Authorization: Basic '. config('services.post.key')));
        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json;charset=UTF-8'));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_HEADER, false);

        return $curl;
    }*/

    public static function offices($postalCode = false, $address = false): JsonResponse|\stdClass
    {
        $error = $postalCodes = $officeList = [];

/*        if ($address) {
            try {

                $postCurl = curl_init("https://otpravka-api.pochta.ru/postoffice/1.0/by-address?address=" . urlencode($address));

                curl_setopt($postCurl, CURLOPT_HTTPHEADER, array(
                    'Authorization: AccessToken '. config('services.post.token'),
                    'X-User-Authorization: Basic '. config('services.post.key'),
                    'Content-Type: application/json;charset=UTF-8'
                    ));
                curl_setopt($postCurl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($postCurl, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($postCurl, CURLOPT_HEADER, false);
                $result = curl_exec($postCurl);
                $curl_errno = curl_errno($postCurl);
                $curl_error = curl_error($postCurl);
                curl_close($postCurl);

                if ($curl_errno > 0) {
                    return response()->json([
                        "cURL Error ($curl_errno)" => $curl_error
                    ]);
                }

                return json_decode($result, true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e]);
            }

        }*/


        try {
            $api = new OtpravkaApi(self::authData());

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
}
