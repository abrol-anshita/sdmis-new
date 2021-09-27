<?php

namespace backend\controllers;

use Yii;

/**
 * Description of TestController
 *
 * @author Nitish
 */
class TestController extends \yii\web\Controller
{

    public function actionIndex()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://client.easygoivr.com/masterapi/gentoken",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "Authorization: Basic bXIubmJoYXRpYUBnbWFpbC5jb206NjdhNWU4ZGJmMWEzMzU4ZWIwNjA5ZGQ3YTBiZGQ2YWI=",
                "Cache-Control: no-cache",
                "Content-Type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        }
        else {
            echo $response;
        }
    }

    public function actionCallStudent()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://client.easygoivr.com/easygoapi/request/dial",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "{\r\n\"exten\":\"07837181500\", \"number\":\"08054620089\", \"did\":\"\", \"uniqueid\":\"1602669780.149\"\r\n}\r\n",
            CURLOPT_HTTPHEADER => array(
                "API_TOKEN: fb2547c5aff169f8704adf5adff893bf",
                "Authorization: Basic bXIubmJoYXRpYUBnbWFpbC5jb206NjdhNWU4ZGJmMWEzMzU4ZWIwNjA5ZGQ3YTBiZGQ2YWI=",
                "cache-control: no-cache",
                "Content-Type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        }
        else {
            echo $response;
        }
    }

    public function actionCurl()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://client.easygoivr.com/masterapi/gentoken",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "Authorization: Basic bXIubmJoYXRpYUBnbWFpbC5jb206NjdhNWU4ZGJmMWEzMzU4ZWIwNjA5ZGQ3YTBiZGQ2YWI=",
                "Cache-control: no-cache",
                "Content-type: application/json",
                "postman-token: b98f946c-1bca-5136-d9a2-5374794d9532"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        }
        else {
            echo $response;
        }
    }

}
