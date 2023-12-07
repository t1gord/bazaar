<?php

namespace App\Services\Cdek;

class CdekService
{
    protected array $authData;

    public function __construct()
    {
        $this->authData = $this->auth();
    }


    /**
     * @return array
     */
    private function auth(): array
    {
        $clientId = config('services.cdek.clientId');
        $clientSecret = config('services.cdek.clientSecret');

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

            return ['error' => 'CDEK API did not return the access_token'];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }


    /**
     * @param string $curl
     * @param string $jwt
     * @return array|string[]
     */
    protected function executeCurl(string $curl, string $jwt): array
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
                return ['error' => 'CDEK API did not return the response'];
            }
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }


    public function calcTariff(string $from, string $to, bool $postalCode = false)
    {
        if (!isset($this->authData['jwt'])) {
            return $this->authData ?? ['error' => 'Something went wrong'];
        }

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
            curl_setopt($myCurl, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $this->authData['jwt'], 'Content-Type:application/json'));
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


    public function getCountries()
    {
        if (!isset($this->authData['jwt'])) {
            return $this->authData ?? ['error' => 'Something went wrong'];
        }

        return $this->executeCurl("https://api.cdek.ru/v2/location/regions", $this->authData['jwt']);
    }


    public function getRegions(string $country = null)
    {
        if (!isset($this->authData['jwt'])) {
            return $this->authData ?? ['error' => 'Something went wrong'];
        }

        $myCurl = "https://api.cdek.ru/v2/location/regions";

        if ($country !== null) {
            $myCurl .= '?country_codes=' . $country;
        }

        return $this->executeCurl($myCurl, $this->authData['jwt']);
    }


    public function getCities(
        string $countryCode = null,
        string $regionCode = null,
        string $city = null
    )
    {
        if (!isset($this->authData['jwt'])) {
            return $this->authData ?? ['error' => 'Something went wrong'];
        }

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

        return $this->executeCurl($myCurl, $this->authData['jwt']);
    }


    public function getOffices(
        array  $cityCodes,
        string $postalCode = null,
        string $pvzCode = null,
        bool   $isHandout = false,
        bool   $isReception = false
    )
    {
        if (!isset($this->authData['jwt'])) {
            return $this->authData ?? ['error' => 'Something went wrong'];
        }

        $tariffs = $allOffices = [];

        if (!empty($cityCodes)) {

            foreach ($cityCodes as $cityCode) {
                // список ПВЗ
                $pvzCurl = "https://api.cdek.ru/v2/deliverypoints?city_code=" . $cityCode;

                if ($isHandout)
                    $pvzCurl .= "&is_handout=" . $isHandout;

                if ($isReception)
                    $pvzCurl .= "&is_reception=" . $isReception;

                /**
                 * @var array $result
                 */
                $result = $this->executeCurl($pvzCurl, $this->authData['jwt']);

                $result = $result['result'] ?? null;

                if (!empty($result) and array_key_exists('location', $result[0])) {

                    $allOffices = array_merge($allOffices, $result);

                    // стоимость и сроки
                    $tariff = $this->calcTariff(
                        config('services.cdek.warehouseCityCode'),
                        $cityCode
                    );

                    $tariffs[] = array_merge(['cityCode' => $cityCode], $tariff);
                }
            }

            if (count($allOffices) > 0) {

                return response()->json([
                    'result' => $allOffices,
                    'tariff' => $tariffs
                ]);
            }
        } elseif ($postalCode !== null) {

            // список ПВЗ
            $myCurl = "https://api.cdek.ru/v2/deliverypoints?postal_code=" . $postalCode;

            if ($isHandout)
                $myCurl .= "&is_handout=" . $isHandout;

            if ($isReception)
                $myCurl .= "&is_reception=" . $isReception;


            $allOffices = $this->executeCurl($myCurl, $this->authData['jwt']);


            $tariffs[] = $this->calcTariff(
                config('services.cdek.warehousePostalCode'),
                $postalCode,
                true
            );

            return response()->json(array_merge($allOffices, ['tariff' => $tariffs]));
        } elseif ($pvzCode !== null) {

            $myCurl = "https://api.cdek.ru/v2/deliverypoints?code=" . $pvzCode;

            $office = $this->executeCurl($myCurl, $this->authData['jwt']);

            $cityCode = $office['result'][0]['location']['city_code'] ?? false;

            // стоимость и сроки
            $tariff = $this->calcTariff(
                config('services.cdek.warehouseCityCode'),
                $cityCode
            );

            $tariffs[] = array_merge(['cityCode' => $cityCode], $tariff);


            return response()->json(array_merge($office, ['tariff' => $tariffs]));
        }

        return false;
    }


    public function getOrderStatus(string $uuid): array
    {
        if (!isset($this->authData['jwt'])) {
            return $this->authData ?? ['error' => 'Something went wrong'];
        }

        $myCurl = curl_init("https://api.cdek.ru/v2/orders/$uuid");
        $headers = ['Authorization: Bearer ' . $this->authData['jwt']];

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
