<?php

namespace components;

use Yii;

class CCAvenue extends \yii\base\Component
{
    public $merchantId;
    private $workingKey;
    public $accessCode;
    public $language = 'EN';
    public $currency = 'INR';
    public $paymentMethod = \common\models\StudentFee::PAYMENT_MODE_CCAVENUE;

    private $defaultParameters;

    public $url = "https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction";

    public function __construct($config = [])
    {
        $this->initParams($config);
    }

    public function initParams($config)
    {
        if (!isset($config['paymentMethod']) || empty($config['paymentMethod'])) {
            throw new exceptions\AppException("Invalid CCAvenue Payment Method.");
        }

        if (empty(Yii::$app->params['ccavenue'])) {
            throw new exceptions\AppException("CCAvenue Params Missing.");
        }

        if ($config['paymentMethod'] != $this->paymentMethod) {
            throw new exceptions\AppException("Component Payment Method does not match.");
        }

        $params = Yii::$app->params['ccavenue'];
        $this->merchantId = $params['merchantId'];
        $this->workingKey = $params['workingKey'];
        $this->accessCode = $params['accessCode'];

        if (!empty($config['testing']) && $config['testing']) {
            $this->url = 'https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction';
        }

        $this->defaultParameters = $this->defaultInitParams();
    }

    public function defaultInitParams()
    {
        return [
            'tid'              =>   strtotime('now'), // numeric only 
            'merchant_id'      =>   $this->merchantId,
            'order_id'         =>   'ORD_' . strtotime('now'),
            'amount'           =>   0,
            'currency'         =>   $this->currency,
            'redirect_url'     =>   Yii::$app->params['rootHttpPath'] . '/payment/ccavenue/response',
            'cancel_url'       =>   Yii::$app->params['rootHttpPath'] . '/payment/ccavenue/response',
            'language'         =>   $this->language,
            'merchant_param1'  =>   '',
            'merchant_param2'  =>   '',
            'merchant_param3'  =>   '',
            'merchant_param4'  =>   '',
            'merchant_param5'  =>   ''
        ];
    }

    public function set_params($params)
    {
        foreach ($params as $p => $v) {
            $this->defaultParameters[$p] = $v;
        }
    }

    public function get_parameter_string()
    {
        $merchant_data = '';
        foreach ($this->defaultParameters as $key => $value){
            $merchant_data.=$key.'='.$value.'&';
        }

        return $this->encrypt($merchant_data,$this->workingKey);
        
        // $message_text = '';
        // foreach ($this->defaultParameters as $p => $v) {
        //     $message_text .= $p . '=' . $v . '|';
        // }
        // $message_cipher = $this->cscObj->encrypt_message_for_wallet($message_text, FALSE);
        // return $this->defaultParameters['merchant_id'] . '|' . $message_cipher;
    }

    // $encResponse = $response["encResp"];
    public function processEncResponse($encResponse)
    {
        $responseArray = [];
        $rcvdString = $this->decrypt($encResponse);
        $decryptValues = explode('&', $rcvdString);
        $dataSize = sizeof($decryptValues);
        for($i = 0; $i < $dataSize; $i++){
            list($key,$value) = explode('=',$decryptValues[$i]);
            $responseArray[$key] = $value;
        }
        return $responseArray;
    }

    public function encrypt($plainText)
    {
        $key = $this->hextobin(md5($this->workingKey));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $openMode = openssl_encrypt($plainText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        $encryptedText = bin2hex($openMode);
        return $encryptedText;
    }

    private function decrypt($encryptedText)
    {
        $key = $this->hextobin(md5($this->workingKey));
        $initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
        $encryptedText = $this->hextobin($encryptedText);
        $decryptedText = openssl_decrypt($encryptedText, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $initVector);
        return $decryptedText;
    }

    private function hextobin($hexString)
    {
        $length = strlen($hexString);
        $binString = "";
        $count = 0;
        while ($count < $length) {
            $subString = substr($hexString, $count, 2);
            $packedString = pack("H*", $subString);
            if ($count == 0) {
                $binString = $packedString;
            } else {
                $binString .= $packedString;
            }

            $count += 2;
        }
        return $binString;
    }
}
