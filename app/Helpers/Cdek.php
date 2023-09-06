<?php

namespace App\Helpers;

class Cdek {
    public static function auth($clientId, $clientSecret): array
    {
        try {
            $myCurl = curl_init();
            curl_setopt_array($myCurl, array(
                CURLOPT_URL => "https://api.cdek.ru/v2/oauth/token?grant_type=client_credentials&client_id=$clientId&client_secret=$clientSecret",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query(array('Content-Type: application/x-www-form-urlencoded'))
            ));

            $result = curl_exec($myCurl);
            curl_close($myCurl);
            $result = json_decode($result, true);
            if (array_key_exists('access_token', $result)) {
                return ['jwt' => $result['access_token']];
            }
            return ['result' => false];
        } catch (\Exception $e) {
            return ['result' => false];
        }
    }

    public static function getCountries($jwt): array
    {
        $myCurl = curl_init("https://api.cdek.ru/v2/location/regions");

        try {
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer '. $jwt));
            curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($myCurl, CURLOPT_HEADER, false);

            $result = curl_exec($myCurl);
            $result = json_decode($result, true);

            if (is_array($result) && array_key_exists('country_code', $result[0])) {
                $return = [];
                foreach ($result as $region) {
                    $return[$region['country_code']] = $region['country'];
                }
                return ['result' => $return];
            }
            curl_close($myCurl);
            return ['result' => false];
        } catch (\Exception $e) {
            return ['result' => false];
        }
    }

    public static function getRegions($jwt, $country = false): array
    {
        $myCurl = "https://api.cdek.ru/v2/location/regions";

        if ($country) {
            $myCurl .= '?country_codes=' . $country;
        }
        $myCurl = curl_init($myCurl);
        try {
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer '. $jwt));
            curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($myCurl, CURLOPT_HEADER, false);

            $result = curl_exec($myCurl);
            $result = json_decode($result, true);
            if (is_array($result) && array_key_exists('country_code', $result[0])) {
                return ['result' => $result];
            }
            curl_close($myCurl);
            return ['result' => false];
        } catch (\Exception $e) {
            return ['result' => false];
        }
    }

    public static function getCities($jwt, $regionCode, $city): array
    {
        $myCurl = "https://api.cdek.ru/v2/location/cities?";

        if ($regionCode) {
            $myCurl .= "region_code=" . $regionCode;
        } elseif ($city) {
            $myCurl .= "city=" . $city;
        }

        $myCurl = curl_init($myCurl);

        try {
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer '. $jwt));
            curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($myCurl, CURLOPT_HEADER, false);

            $result = curl_exec($myCurl);
            $result = json_decode($result, true);
            if (is_array($result) && array_key_exists('longitude', $result[0])) {
                return ['result' => $result];
            }
            curl_close($myCurl);
            return ['result' => false];
        } catch (\Exception $e) {
            return ['result' => false];
        }
    }

    public static function getOffices($jwt, $cityCodes, $postalCode = null, $isHandout = false, $isReception = false): array
    {
        $allOffices = [];

        if (!is_array($cityCodes)) {
            $cityCodes = [$cityCodes];
        }

        foreach ($cityCodes as $cityCode) {
            $myCurl = "https://api.cdek.ru/v2/deliverypoints?";

            if ($cityCode) {
                $myCurl .= "city_code=" . $cityCode;
            } elseif ($postalCode) {
                $myCurl .= "postal_code=" . $postalCode;
            }

            if ($isHandout) {
                $myCurl .= "&is_handout=" . $isHandout;
            }
            if ($isReception) {
                $myCurl .= "&is_reception=" . $isReception;
            }

            $myCurl = curl_init($myCurl);
            try {
                curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer '. $jwt));
                curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($myCurl, CURLOPT_HEADER, false);

                $result = curl_exec($myCurl);
                $result = json_decode($result, true);

                if (is_array($result) && array_key_exists('location', $result[0])) {
                    $allOffices = array_merge($allOffices, $result);
                }
                curl_close($myCurl);

            } catch (\Exception $e) {
                //
            }
        }

        if (count($allOffices) > 0) {
            return ['result' => $allOffices];
        } else {
            return ['result' => false];
        }
    }


    public static function calcTariff($jwt, $from, $to)
    {
        $myCurl = curl_init('https://api.cdek.ru/v2/calculator/tarifflist');

        $data = array(
            'from_location'  => ['code' => $from],
            'to_location' => ['code' => $to],
            'packages' => [
                [
                    'weight' => 0
                ]
            ]
        );

        try {
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer '. $jwt, 'Content-Type:application/json'));
            curl_setopt($myCurl, CURLOPT_POST, 1);
            curl_setopt($myCurl, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
            curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($myCurl, CURLOPT_HEADER, false);
            $result = curl_exec($myCurl);
            curl_close($myCurl);
            $result = json_decode($result, true);

            if (is_array($result) && array_key_exists('tariff_codes', $result)) {
                $deliverySums = [];
                foreach ($result['tariff_codes'] as $tariff) {
                    $deliverySums[] = $tariff['delivery_sum'];
                }

                return ['result' => min($deliverySums)];
            }
            curl_close($myCurl);
            return ['result' => false];
        } catch (\Exception $e) {
            return ['result' => false];
        }
    }

    public static function getOrderStatus($jwt, $uuid): array
    {
        $myCurl = curl_init("https://api.cdek.ru/v2/orders/$uuid");
        $headers = ['Authorization: Bearer ' . $jwt];

        curl_setopt_array($myCurl, [
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HEADER => false
        ]);

        $result = json_decode(curl_exec($myCurl), true);
        curl_close($myCurl);

        if (isset($result['entity'])) {
            return [
                'statuses' => $result['entity']['statuses'] ?? null,
                'weight' => $result['entity']['packages'][0]['weight'] ?? null,
                'trackingLink' => isset($result['entity']['cdek_number']) ?
                    "https://www.cdek.ru/ru/tracking?order_id={$result['entity']['cdek_number']}" : "Нет номера отслеживания"
            ];
        }
        return ['result' => false];
    }
}
