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

    public $merchantKey;
    public $aesKey;
    public $submerchantKey;
    public $url;
    public $environment = 'dev'; //PROD
    public $paymentMode;
    public $defaultStatus;
    public $verifyUrl = 'https://eazypay.icicibank.com/EazyPGVerify';
    public $response;
    public $postData;

    public function __construct($config = [])
    {
        $this->initParams($config);
    }

    public function initParams($config)
    {
        $this->environment = \Yii::$app->params['icici.enabled.payment.gateway'];
        $this->merchantKey = $config['merchantKey'];
        $this->submerchantKey = $config['submerchantKey'];
        $this->aesKey = $config[\Yii::$app->params['icici.enabled.payment.gateway']]['aesKey'];
        $this->url = $config['url'];
        $this->paymentMode = $config['paymentMode'];
        $this->defaultStatus = $config['defaultStatus'];
        $this->response = $config['returnPath'];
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
        $retreiveUrl = $this->verifyUrl . '?ezpaytranid=&amount=&paymentmode=&merchantid=&trandate=&pgreferenceno=' . $transactionId;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $retreiveUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        $response = curl_exec($ch);
        curl_close($ch);
        $this->response = $response;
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
