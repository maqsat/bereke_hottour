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
         * status = 3 нужно проверить оплату через крон
         * status = 2 пользователю проходить 3D security
         * status = 1 успечная оплата
         */

        Order::where('bank_order_id',$request->orderId)->update([
            'status' => 3
        ]);

        echo "Оплата прошла успешно";


    }
}
