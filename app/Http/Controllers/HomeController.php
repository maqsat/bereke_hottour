<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class HomeController extends Controller
{
    public function registerOrder()
    {

        $url = 'https://3dsec.berekebank.kz/payment/rest/register.do';

        $data = [
            'amount' => 2000,
            'currency' => 398,
            'userName' => 'director-test1-api',
            'password' => 'qgzpa-G7',
            'returnUrl' => 'http://hot.best-fortuna.kz/return-order',
            'description' => 'Мини описание покупки',
            'language' => 'ru'
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if ($response === false) {
            echo 'Ошибка cURL: ' . curl_error($ch);
            curl_close($ch);
        } else {
            //echo 'Ответ сервера: ' . $response;


            $decode_response = json_decode($response);

            Order::create([
                'amount' => '2000',
                'bank_order_id' => $decode_response->orderId,
                'status' => 0,
            ]);

            curl_close($ch);
            return redirect($decode_response->formUrl);
        }




    }

    public function returnOrder(Request $request)
    {

        /**
         * 0 - заказ зарегистрирован, но не оплачен;
         * 1 - заказ только авторизован и еще не завершен (для двухстадийных платежей);
         * 2 - заказ авторизован и завершен;
         * 3 - авторизация отменена;
         * 4 - по транзакции была проведена операция возврата;
         * 5 - инициирована авторизация через ACS банка-эмитента;
         * 6 - авторизация отклонена;
         * 7 - ожидание оплаты заказы;
         * 8 - промежуточное завершение для многократного частичного завершения.
         */


        /**
         * Получение статуса платежа
         */
        $url = 'https://3dsec.berekebank.kz/payment/rest/getOrderStatusExtended.do';

        $data = [
            'userName' => 'director-test1-api',
            'password' => 'qgzpa-G7',
            'orderId' => $request->orderId,
            'language' => 'ru'
        ];

        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded'
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            echo 'Ошибка: ' . curl_error($ch);
        } else {
            $decode_response = json_decode($response);

            //если нужна проверка суммы и валюты
            //if($decode_response->amount == 2000 && $decode_response->currency == 398)

            Order::where('bank_order_id',$request->orderId)->update([
                'status' => $decode_response->orderStatus
            ]);

            echo 'Ответ сервера: ' . $decode_response->errorMessage;
        }

        curl_close($ch);




    }
}
