<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace components;

/**
 * Description of Icici
 *
 * @author Ravi
 */
class Icici extends \yii\base\Component
{

    public $merchantKey = '242198';
    public $aesKey = '2415800721901001';
    public $submerchantKey = '1234';
    public $returnUrl;
    public $environment = 'PROD'; //PROD
    public $payMode;
    public $defaultStatus;
    public $verifyUrl = 'https://eazypay.icicibank.com/EazyPGVerify';
    public $response;
    public $postData;
    public $url;
    public $referenceNo;
    public $amount;

    public function __construct($config = [])
    {
        $this->initParams($config);
    }

    public function initParams($config)
    {
        if(!isset($config['paymentMethod']) || empty($config['paymentMethod'])) {
            throw new exceptions\AppException("Invalid ICICI Payment Method.");
        }
        
        //$this->environment = \Yii::$app->params['icici.enabled.payment.gateway'];
        //$this->merchantKey = \Yii::$app->params['icici']['merchantKey'];
        //$this->submerchantKey = \Yii::$app->params['icici']['submerchantKey'];
//        $this->aesKey = \Yii::$app->params['icici'][\Yii::$app->params['icici.enabled.payment.gateway']]['aesKey'];
        $this->url = \Yii::$app->params['icici']['url'];
        $this->payMode = \Yii::$app->params['icici']['paymentMode'];
        $this->defaultStatus = \Yii::$app->params['icici']['defaultStatus'];
        $this->response = \Yii::$app->params['rootHttpPath'] . '/payment/icici/response';
    }
    
    public function aes128Encrypt($str, $key)
    {
        $block = mcrypt_get_block_size('rijndael_128', 'ecb');
        $pad = $block - (strlen($str) % $block);
        $str .=str_repeat(chr($pad), $pad);
        return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $str, MCRYPT_MODE_ECB));
    }
    
    public function retrieveTransactionDetail($transactionId, $params = [])
    {
        $retreiveUrl = $this->verifyUrl . "?ezpaytranid=&amount=&paymentmode=&merchantid={$this->merchantKey}&trandate=&pgreferenceno={$transactionId}";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $retreiveUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        $response = curl_exec($ch);
        curl_close($ch);
        if(!empty($response)){
            $data = [];
            $response = explode('&', $response);
            foreach ($response as $key => $value) {
                $arr = explode('=', $value);
                $data[$arr[0]] = $arr[1];
            }
        }
        return $data;
    }
    
    public function getPaymentUrl($params = [])
    {
        $query = '';
        foreach ($params as $key => $val) {
            $query .= $key . "=" . $val . "&";
        }
        $this->postData = rtrim($query, "&");
    }

}
