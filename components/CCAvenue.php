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

    public $testingOnly = false; // for staging only 


    public $url = "https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction"; // payment request url 

    // apiUrl Doc https://mars.ccavenue.com/downloads/Updated_API_Document.pdf
    public $apiDetailsUrl = "https://api.ccavenue.com/apis/servlet/DoWebTrans?"; // status and other commands api
    private $apiDetailsResponse;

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
        $this->apiDetailsUrl = $params['apiDetailsUrl'];

        if (!empty($config['testing']) && $config['testing']) {
            $this->url = 'https://test.ccavenue.com/transaction/transaction.do?command=initiateTransaction';
            $this->apiDetailsUrl = 'https://apitest.ccavenue.com/apis/servlet/DoWebTrans';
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
        foreach ($this->defaultParameters as $key => $value) {
            $merchant_data .= $key . '=' . $value . '&';
        }

        return $this->encrypt($merchant_data, $this->workingKey);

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
        for ($i = 0; $i < $dataSize; $i++) {
            list($key, $value) = explode('=', $decryptValues[$i]);
            $responseArray[$key] = $value;
        }
        return $responseArray;
    }

    public function processResponse($responseString)
    {
        $responseArray = [];
        $decryptValues = explode('&', $responseString);
        $dataSize = sizeof($decryptValues);
        for ($i = 0; $i < $dataSize; $i++) {
            list($key, $value) = explode('=', $decryptValues[$i]);
            $responseArray[$key] = $value;
        }
        return $responseArray;
    }

    public function checkStatus($transactionId, $testing = false)
    {
        $command = "orderStatusTracker";
        $request = [
            'order_no' => $transactionId
        ];
        $request = json_encode($request);
        $encRequest = $this->encrypt($request);

        $postParams = [
            "enc_request" => $encRequest,
            "access_code" => $this->accessCode,
            "request_type" => "JSON",
            "command" => $command,
            // "order_no" => $transactionId,
            "version" => "1.2"
        ];

        $postQueryString = http_build_query($postParams);

        $this->apiDetailsResponse = null;
        $this->apiRequest($this->apiDetailsUrl, $postQueryString, 'Check Status');
        if ($testing) {
            return $this->apiDetailsResponse;
        }

        if (!empty($this->apiDetailsResponse)) {
            try {
                $response = $this->processResponse($this->apiDetailsResponse);

                if (isset($response['status'])) {
                    // status 0 is sent on success 
                    if ($response['status'] == 0) {
                        $encResponse = $response['enc_response'];
                        $decryptResponse = $this->decryptv2($encResponse);
                        // print_r($decryptResponse);die;
                        return [
                            'success' => 1, // check api response status internally 
                            'response' => $decryptResponse
                        ];
                    } elseif ($response['status'] == 1) {
                        // status 1 is sent on failure 
                        return [
                            'success' => 0, // check api response status internally
                            'response' => [
                                'status' => 1, // ccavenue status 1 is error
                                'error_message' => !empty($response['error_desc']) ? $response['error_desc'] : $response['enc_response'],
                                'error_code' => $response['enc_error_code']
                            ]
                        ];
                    }
                }
            } catch (\Exception $ex) {
                throw new exceptions\AppException("CCAVENUE Check Status Error - " . $ex->getMessage());
            }
        }
        return [];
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

    private function decryptv2($encryptedText)
    { // Clean input
        $encryptedText = trim($encryptedText);
        $encryptedText = str_replace(' ', '', $encryptedText); // Remove any accidental spaces
        $encryptedText = preg_replace('/[^0-9a-fA-F]/', '', $encryptedText); // Keep only hex characters

        // Validate length
        if (strlen($encryptedText) % 2 !== 0) {
            throw new \Exception("Hex string has odd length. Decryption aborted.");
        }

        // Decode key
        $key = $this->hextobin(md5($this->workingKey));

        // 16-byte IV
        $initVector = pack(
            "C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07,0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f
        );

        // Decode encrypted text
        $binaryText = $this->hextobin($encryptedText);

        // Decrypt
        $decryptedText = openssl_decrypt(
            $binaryText,
            'AES-128-CBC',
            $key,
            OPENSSL_RAW_DATA,
            $initVector
        );

        if ($decryptedText === false) {
            throw new \Exception("Decryption failed. Check key, IV, or input format.");
        }

        $decryptedText = json_decode($decryptedText, true);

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

    private function apiRequest($url, $postData, $command)
    {
        try {

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            $this->apiDetailsResponse = curl_exec($curl);
            // print_r($this->apiDetailsResponse); //die;
            if ($this->testingOnly) {
                $returnData['post'] = $postData;
                $returnData['resp'] = $this->apiDetailsResponse;
                $returnData['error'] = curl_getinfo($curl);
                $this->apiDetailsResponse = $returnData;
            }
            if (curl_errno($curl)) {
                throw new exceptions\AppException(curl_error($curl));
            }

            curl_close($curl);
        } catch (\Exception $ex) {
            throw new exceptions\AppException("CCAVENUE {$command} Request Error - " . $ex->getMessage());
        }
    }
}
