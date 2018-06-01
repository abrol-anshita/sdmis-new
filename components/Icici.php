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
    public $merchantSalt;
    public $api;
    public $environment = 'dev'; //PROD
    public $retrieveUrl = 'https://secure.payu.com/api/v2_1/orders/';
    public $response;

    public function __construct($config = [])
    {
        $this->initParams($config);
    }

    public function initParams($config)
    {
        $this->environment = \Yii::$app->params['enabled.payment.gateway'];
        $this->merchantKey = $config['merchantKey'];
        $this->merchantSalt = $config['merchantSalt'];
        $this->api = ($this->environment == 'live') ? "https://secure.payu.in" : 'https://test.payu.in';
    }

    public function aes128Encrypt($str, $key)
    {
        $block = mcrypt_get_block_size('rijndael_128', 'ecb');
        $pad = $block - (strlen($str) % $block);
        $str .=str_repeat(chr($pad), $pad);
        return base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_128, $key, $str, MCRYPT_MODE_ECB));
    }

}
