<?php

namespace App\Helpers;

class Cdek {
    public static function auth($client_id, $client_secret): array
    {
        try {
            $myCurl = curl_init();
            curl_setopt_array($myCurl, array(
                CURLOPT_URL => "https://api.cdek.ru/v2/oauth/token?grant_type=client_credentials&client_id=$client_id&client_secret=$client_secret",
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

    public static function getCountries($jwt)
    {
        $myCurl = curl_init("https://api.cdek.ru/v2/location/regions");

        try {
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer '. $jwt));
            curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($myCurl, CURLOPT_HEADER, false);

            $result = curl_exec($myCurl);
            $result = json_decode($result, true);
//            dd($result);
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

    public static function getRegions($jwt, $country = false)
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

    public static function getCities($jwt, $region)
    {
        $myCurl = curl_init("https://api.cdek.ru/v2/location/cities?region_code=" . $region);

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

    public static function getOffices($jwt, $city_code, $is_handout = false, $is_reception = false)
    {
        $myCurl = "https://api.cdek.ru/v2/deliverypoints?city_code=" . $city_code;

        if ($is_handout) {
            $myCurl .= "?is_handout=" . $is_handout;
        }
        if ($is_reception) {
            $myCurl .= "?is_reception=" . $is_reception;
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
                return ['result' => $result];
            }
            curl_close($myCurl);
            return ['result' => false];
        } catch (\Exception $e) {
            return ['result' => false];
        }
    }
}