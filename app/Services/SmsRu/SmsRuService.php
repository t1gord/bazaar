<?php

namespace App\Services\SmsRu;

class SmsRuService
{
    private string $apiId;


    public function __construct()
    {
        $this->apiId = config('services.sms.apiId');
    }

    /**
     * @param string $phone
     * @param string $message
     * @return bool
     */
    public function send(string $phone, string $message): bool
    {
        $ch = curl_init("https://sms.ru/sms/send");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(array(
            "api_id" => $this->apiId,
            "to" => $phone, // До 100 штук до раз
            "msg" => $message, // Если приходят крякозябры, то уберите iconv и оставьте только "Привет!",
            /*
            // Если вы хотите отправлять разные тексты на разные номера, воспользуйтесь этим кодом. В этом случае to и msg нужно убрать.
            "multi" => array( // до 100 штук за раз
                "79678062338"=> iconv("windows-1251", "utf-8", "Привет 1"), // Если приходят крякозябры, то уберите iconv и оставьте только "Привет!",
                "74993221627"=> iconv("windows-1251", "utf-8", "Привет 2")
            ),
            */
            "json" => 1 // Для получения более развернутого ответа от сервера
        )));
        $body = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
        }

        curl_close($ch);

        $json = json_decode($body);

        if ($json) { // Получен ответ от сервера
            if ($json->status == "OK") { // Запрос выполнился
                foreach ($json->sms as $phone => $data) { // Перебираем массив СМС сообщений
                    if ($data->status == "OK") { // Сообщение отправлено
                        return true;
                    } else { // Ошибка в отправке
                        \Log::error("Сообщение на номер $phone не отправлено. Код ошибки: $data->status_code. Текст ошибки: $data->status_text.");
                        return false;
                    }
                }
//                echo "Баланс после отправки: $json->balance руб.";
//                echo "";
            } else { // Запрос не выполнился (возможно ошибка авторизации, параметрах, итд...)
                \Log::error("Запрос к sms.ru не выполнился. Код ошибки: $json->status_code. Текст ошибки: $json->status_text.");
                return false;
            }
        }

        \Log::error("Запрос к sms.ru не выполнился. Не удалось установить связь с сервером.");

        return false;
    }
}
