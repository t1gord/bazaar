<?php

namespace App\Helpers;

use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Вспомогательный класс для интеграции с api CDEK
 */
class Cdek
{

    use ApiResponse;

    /**
     * Авторизация в личном кабинете клиента CDEK
     * @param string $clientId
     * @param string $clientSecret
     * @return array|false[]
     */
    public static function auth(string $clientId, string $clientSecret): array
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
            return ['result' => $e->getMessage()];
        }
    }


    /**
     * Получить страны
     * @param string $jwt
     * @return array|false[]
     */
    public static function getCountries(string $jwt): array
    {
        $myCurl = "https://api.cdek.ru/v2/location/regions";

        return self::executeCurl($myCurl, $jwt);
    }


    /**
     * Получить регионы
     * @param string $jwt
     * @param string|null $country
     * @return array|false[]
     */
    public static function getRegions(string $jwt, string $country = null): array
    {
        $myCurl = "https://api.cdek.ru/v2/location/regions";

        if ($country !== null) {
            $myCurl .= '?country_codes=' . $country;
        }

        return self::executeCurl($myCurl, $jwt);
    }

    /**
     * Получить города
     * @param string $jwt
     * @param string|null $countryCode
     * @param string|null $regionCode
     * @param string|null $city
     * @return array|false[]
     */
    public static function getCities(
        string $jwt,
        string $countryCode = null,
        string $regionCode = null,
        string $city = null
    ): array
    {
        $myCurl = "https://api.cdek.ru/v2/location/cities?";

        if ($regionCode !== null) {
            $myCurl .= "&region_code=" . $regionCode;
        }
        if ($city !== null) {
            $myCurl .= "&city=" . $city;
        }
        if ($countryCode !== null) {
            $myCurl .= "&country_codes=" . $countryCode;
        }

        return self::executeCurl($myCurl, $jwt);
    }


    /**
     * Получить пункты выдачи для одного города или не скольки городов
     * @param string $jwt
     * @param array $cityCodes
     * @param string|null $postalCode
     * @param string|null $pvzCode
     * @param bool $isHandout
     * @param bool $isReception
     * @return array|JsonResponse
     */
    public static function getOffices(
        string $jwt,
        array $cityCodes,
        string $postalCode = null,
        string $pvzCode = null,
        bool $isHandout = false,
        bool $isReception = false
    ): array|JsonResponse
    {
        $tariffs = $allOffices = [];

        if (!empty($cityCodes)) {

            foreach ($cityCodes as $cityCode) {
                // список ПВЗ
                $pvzCurl = "https://api.cdek.ru/v2/deliverypoints?city_code=" . $cityCode;

                if ($isHandout) {
                    $pvzCurl .= "&is_handout=" . $isHandout;
                }
                if ($isReception) {
                    $pvzCurl .= "&is_reception=" . $isReception;
                }

                $result = self::executeCurl($pvzCurl, $jwt);

                $result = $result['result'] ?? false;

                if ($result and array_key_exists('location', $result[0])) {
                    $allOffices = array_merge($allOffices, $result);
                }

                // стоимость и сроки
                $tariff = self::calcTariff($jwt, config('services.cdek.warehouseCityCode'), $cityCode);
                $tariffs[] = array_merge(['cityCode' => $cityCode], $tariff);
            }

            if (count($allOffices) > 0) {
                return response()->json([
                    'result' => $allOffices,
                    'tariff' => $tariffs
                ]);
            } else {
                return ['result' => false];
            }
        } elseif ($postalCode !== null) {
            // список ПВЗ
            $myCurl = "https://api.cdek.ru/v2/deliverypoints?postal_code=" . $postalCode;

            if ($isHandout) {
                $myCurl .= "&is_handout=" . $isHandout;
            }
            if ($isReception) {
                $myCurl .= "&is_reception=" . $isReception;
            }

            $allOffices = self::executeCurl($myCurl, $jwt);
            $tariffs[] = self::calcTariff($jwt, config('services.cdek.warehousePostalCode'), $postalCode, true);

            return response()->json(array_merge($allOffices, ['tariff' => $tariffs]));
        } elseif ($pvzCode !== null) {
            $myCurl = "https://api.cdek.ru/v2/deliverypoints?code=" . $pvzCode;

            $office = self::executeCurl($myCurl, $jwt);

            $cityCode = $office['result'][0]['location']['city_code'] ?? false;

            // стоимость и сроки
            $tariff = self::calcTariff($jwt, config('services.cdek.warehouseCityCode'), $cityCode);
            $tariffs[] = array_merge(['cityCode' => $cityCode], $tariff);

            return response()->json(array_merge($office, ['tariff' => $tariffs]));
        }

        $cdek = new self();

        return $cdek->sendError('cityCodes, postalCode or pvzCode');
    }


    /**
     * Выполняет CURL зарос к api CDEK
     * @param string $curl
     * @param string $jwt
     * @return array|false[]
     */
    public static function executeCurl(string $curl, string $jwt): array
    {
        $myCurl = curl_init($curl);

        try {
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $jwt));
            curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($myCurl, CURLOPT_HEADER, false);

            $result = curl_exec($myCurl);
            $result = json_decode($result, true);

            if (is_array($result) && array_key_exists('country_code', ($result[0]) ?? [])) {
                return ['result' => $result];
            }

            curl_close($myCurl);

            if ($result) {
                return ['result' => $result];
            } else {
                return ['result' => false];
            }
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }


    /**
     * Расчет минимальной стоимости доставки
     * @param string $jwt
     * @param string $from
     * @param string $to
     * @param bool $postalCode
     * @return array|false[]
     */
    public static function calcTariff(string $jwt, string $from, string $to, bool $postalCode = false): array
    {
        $myCurl = curl_init('https://api.cdek.ru/v2/calculator/tarifflist');

        $data = array(
            'from_location' => [(!$postalCode) ? 'code' : 'postal_code' => $from],
            'to_location' => [(!$postalCode) ? 'code' : 'postal_code' => $to],
            'packages' => [
                [
                    'weight' => 0
                ]
            ]
        );

        try {
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $jwt, 'Content-Type:application/json'));
            curl_setopt($myCurl, CURLOPT_POST, 1);
            curl_setopt($myCurl, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
            curl_setopt($myCurl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($myCurl, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($myCurl, CURLOPT_HEADER, false);
            $result = curl_exec($myCurl);
            curl_close($myCurl);
            $result = json_decode($result, true);

            if (is_array($result) && array_key_exists('tariff_codes', $result)) {
                $return = [];

                foreach ($result['tariff_codes'] as $tariff) {
                    if ($tariff['tariff_code'] === 136) {
                        $return['price'] = $tariff['delivery_sum'];
                        $return['deliveryTime'] = [
                            'min' => $tariff['calendar_min'],
                            'max' => $tariff['calendar_max']
                        ];
                    }
                }

                return $return;
            }
            curl_close($myCurl);
            return ['result' => false];
        } catch (\Exception $e) {
            return ['result' => false];
        }
    }


    /**
     * Получить статус заказа
     * @param string $jwt
     * @param string $uuid
     * @return array|false[]
     */
    public static function getOrderStatus(string $jwt, string $uuid): array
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
