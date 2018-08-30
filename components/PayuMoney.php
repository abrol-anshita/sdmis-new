<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace components;

/**
 * Description of PayuMoney
 *
 * @author Ravi
 */
class PayuMoney extends \yii\base\Component
{

    public $merchantKey;
    public $merchantSalt;
    public $api;
    public $environment = 'dev'; //PROD
    public $retrieveUrl = 'https://secure.payu.com/api/v2_1/orders/';
    public $response;
    public $surl;
    public $furl;
    public $surlShortFee;
    public $furlShortFee;
    public $surlReAppearFee;
    public $furlReAppearFee;
    
    public $verifyPaymentTestUrl = "https://test.payu.in/merchant/postservice.php?form=1";
    public $verifyPaymentProdUrl = "https://info.payu.in/merchant/postservice?form=1";

    public function __construct($config = [])
    {
        $this->initParams($config);
    }

    public function initParams($config)
    {
        $this->environment = \Yii::$app->params['payu.enabled.payment.gateway'];
        $this->merchantKey = $config[\Yii::$app->params['payu.enabled.payment.gateway']][\Yii::$app->session->get('paymentMethod')]['merchantKey'];
        $this->merchantSalt = $config[\Yii::$app->params['payu.enabled.payment.gateway']][\Yii::$app->session->get('paymentMethod')]['merchantSalt'];
        $this->api = $config[\Yii::$app->params['payu.enabled.payment.gateway']]['url'];
        $this->surl = $config[\Yii::$app->params['payu.enabled.payment.gateway']]['surl'];
        $this->furl = $config[\Yii::$app->params['payu.enabled.payment.gateway']]['furl'];
        $this->surlShortFee = $config[\Yii::$app->params['payu.enabled.payment.gateway']]['surlShortFee'];
        $this->furlShortFee = $config[\Yii::$app->params['payu.enabled.payment.gateway']]['furlShortFee'];
        $this->surlReAppearFee = $config[\Yii::$app->params['payu.enabled.payment.gateway']]['surlReAppearFee'];
        $this->furlReAppearFee = $config[\Yii::$app->params['payu.enabled.payment.gateway']]['furlReAppearFee'];
    }

    public function hashSalt($params = [])
    {
        $hash = '';
        $hashParams = "key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5|udf6|udf7|udf8|udf9|udf10";
        if (empty($params['hash']) && sizeof($params) > 0) {
            if (empty($params['key']) || empty($params['txnid']) || empty($params['amount']) || empty($params['firstname']) || empty($params['email']) || empty($params['phone']) || empty($params['productinfo']) || empty($params['surl']) || empty($params['furl']) || empty($params['service_provider'])) {
                $hashStr = '';
                $hashVarsSeq = explode('|', $hashParams);
                foreach ($hashVarsSeq as $index) {
                    $hashStr .= isset($params[$index]) ? $params[$index] : '';
                    $hashStr .= '|';
                }
                $hashStr .= $this->merchantSalt;
                $hash = strtolower(hash('sha512', $hashStr));
            }
        }
        return $hash;
    }

    public function createTransactionId()
    {
        // Generate random transaction id
        return substr(hash('sha256', mt_rand() . microtime()), 0, 20);
    }

    public function retrieveTransactionDetail($orderId)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->retrieveUrl . $orderId);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Authorization: Bearer 3e5cac39-7e38-4139-8fd6-30adc06a61bd"
        ));

        $response = curl_exec($ch);
        curl_close($ch);
        $this->response = \yii\helpers\Json::decode($response);
    }
    
    public function verifyPayment($transactionId)
    {
        $command = "verify_payment";
        $transactionDetails = is_array($transactionId) ? implode('|', $transactionId) : $transactionId;
        $hashStr = $this->merchantKey . '|' . $command . '|' . $transactionDetails . '|' . $this->merchantSalt;

        $hash = strtolower(hash('sha512', $hashStr));
        $postParams = [
            'key' => $this->merchantKey,
            'hash' => $hash,
            'var1' => $transactionDetails,
            'command' => $command
        ];

        $postQueryString = http_build_query($postParams);
        $apiUrl = ($this->environment == 'dev') ? $this->verifyPaymentTestUrl : $this->verifyPaymentProdUrl;

        try {
            
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $apiUrl);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postQueryString);
            curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                throw new exceptions\AppException(curl_error($curl));
            }

            curl_close($curl);
        }
        catch (\Exception $ex) {
            \Yii::error('Payu Verify Payment Error - ' . $ex->getMessage());
        }

        return $response;
    }

}
