<?php

namespace App\Helpers;

use App\Traits\ApiResponse;
use Carbon\Carbon;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\JsonResponse;
use LapayGroup\RussianPost\Enum\PostType;
use LapayGroup\RussianPost\Exceptions\RussianPostException;
use LapayGroup\RussianPost\Exceptions\RussianPostTarrificatorException;
use LapayGroup\RussianPost\Providers\OtpravkaApi;
use LapayGroup\RussianPost\Providers\Tracking;
use LapayGroup\RussianPost\TariffCalculation;
use function PHPUnit\Framework\isNull;

class RussianPost
{
    use ApiResponse;

    /**
     * @param string $method
     * @return array|array[]
     */
    public static function authData(string $method): array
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


    public static function offices(int $postalCode = null, string $address = null): JsonResponse|\stdClass
    {
        $error = $foundOfficesCodes = $officeList = [];

        $obj = new self();

        try {
            $api = new OtpravkaApi(self::authData('otpravka'));

            if (!$postalCode) {
                if ($address !== null) {
                    try {
                        $result = $api->searchPostOfficeByAddress($address);
                    } catch (\Exception $e) {
                        return $obj->sendError($e->getMessage(), $e->getCode());
                    }

                    $foundOfficesCodes = $result['postoffices'] ?? false;
                } else {
                    return $obj->sendError('postalCode or address');
                }
            }

            $return = new \stdClass();

            if ($foundOfficesCodes) {
                if (count($foundOfficesCodes) == 1) {
                    $officeList[] = $api->searchPostOfficeByIndex($foundOfficesCodes[0]);
                } else {
                    foreach ($foundOfficesCodes as $code) {
                        $officeList[] = $api->searchPostOfficeByIndex($code);
                    }
                }
            } elseif ($postalCode !== null) {
                $officeList[] = $api->searchPostOfficeByIndex($postalCode);
            } else {
                return $obj->sendError('postalCode');
            }

            $return->data = $officeList;


            return $obj->sendResponse($return);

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


    public static function status($trackId): array|JsonResponse
    {
        $error = [];

        try {
            $tracking = new Tracking('single', self::authData('tracking'));

            return $tracking->getOperationsByRpo($trackId);
        } catch (\SoapFault $e) {
            $error[] = $e->getMessage();
        }

        return response()->json([
            'ok' => false,
            'error' => $error
        ]);
    }


    public static function period($from, $to): null|int|Carbon
    {
        $error = [];

        try {
            $api = new OtpravkaApi(self::authData('otpravka'));
            $result = $api->getDeliveryPeriod(PostType::POSILKA, $from, $to);

            $deadline = ($result['delivery']['deadline']) ?? false;

            if (!$deadline)
                return ((int)$result['delivery']['max']) ?? null;

            return new Carbon($deadline);
        } catch (RussianPostException $e) {
            $error['API ПРФ'] = $e->getMessage();
        } catch (\Exception $e) {
            $error['other'] = $e->getMessage();
        }

        return null;
    }


    public static function calculateShippingCost($from, $to): JsonResponse
    {
        $errors = [];
        $obj = new self();

        // Вид отправления (Посылки для организаций: Посылка онлайн обыкновенная)
        $tariff = 23030;

        // Минимальный набор параметров для расчета стоимости отправления
        $params = [
            'weight' => 100, // Вес в граммах
            'sumoc' => 10000, // Сумма объявленной ценности в копейках
            'from' => $from, // Почтовый индекс места отправления
            'to' => $to, // Почтовый индекс места назначения
        ];

        try {
            $object = new TariffCalculation();
            $calcInfo = $object->calculate($tariff, $params);

            return $obj->sendResponse(["result" => $calcInfo->getPayNds()]);
        } catch (RussianPostTarrificatorException $e) {
            // Обработка ошибок тарификатора
            $errors['Ошибки Тарификатора'] = $e->getErrors(); // Массив вида [['msg' => 'текст ошибки', 'code' => код ошибки]]
        } catch (RussianPostException $e) {
            // Обработка ошибочного ответа от API ПРФ
            $errors['ответа от API ПРФ'] = $e->getMessage();
        } catch (\Exception $e) {
            // Обработка нештатной ситуации
            $errors['other'] = $e->getMessage();
        } catch (GuzzleException $e) {
            // Обработка GuzzleException
            $errors['GuzzleException'] = $e->getMessage();
        }

        return response()->json([
            'ok' => false,
            'error' => $errors
        ]);
    }


    /**
     * @param $city
     * @return JsonResponse
     */
    public static function postalCode($city): JsonResponse
    {
        $error = [];

        $obj = new self();

        try {
            $api = new OtpravkaApi(self::authData('otpravka'));

            $result = $api->getPostalCodesInLocality($city);

            return $obj->sendResponse($result);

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
