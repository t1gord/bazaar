<?php

namespace App\Helpers;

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

    public static function offices($postalCode = false, $address = false)
    {
        $error = $postalCodes = $officeList = [];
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
