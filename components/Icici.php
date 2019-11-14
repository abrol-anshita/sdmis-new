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
    public $returnUrl;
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
        if(!isset($config['paymentMode']) || empty($config['paymentMode'])) {
            throw new exceptions\AppException("Invalid ICICI Payment Method.");
        }
        
        $this->environment = \Yii::$app->params['icici.enabled.payment.gateway'];
        $this->merchantKey = Yii::$app->params['icici']['merchantKey'];
        $this->submerchantKey = Yii::$app->params['icici']['submerchantKey'];
        $this->aesKey = Yii::$app->params['icici'][\Yii::$app->params['icici.enabled.payment.gateway']]['aesKey'];
        $this->url = Yii::$app->params['url'];
        $this->paymentMode = $config['paymentMode'];
        $this->defaultStatus = Yii::$app->params['defaultStatus'];
        $this->response = Yii::$app->params['returnPath'];
    }
    
    public function aes128Encrypt($str, $key)
    {
        $block = mcrypt_get_block_size('rijndael_128', 'ecb');
        $pad = $block - (strlen($str) % $block);
        $str .=str_repeat(chr($pad), $pad);
        return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $str, MCRYPT_MODE_ECB));
    }
    
    public function aes128Decrypt($str, $key)
    {
        $block = mcrypt_get_block_size('rijndael_128', 'ecb');
        $pad = $block - (strlen($str) % $block);
        $str .=str_repeat(chr($pad), $pad);
        return mcrypt_decrypt(MCRYPT_RIJNDAEL_128, $key, base64_decode($str), MCRYPT_MODE_ECB);
    }
    
    public function createTransactionId()
    {
        // Generate random transaction id
        return substr(hash('sha256', mt_rand() . microtime()), 0, 20);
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
