<?php

namespace components;

use Yii;
/**
 * Description of PayuMoney
 *
 * @author Amit Handa
 */
class CscWallet extends \yii\base\Component
{
    public $clientId;
    public $clientSecret;
    public $clientToken;
    public $redirectUrl;
    public $paymentMethod;
       
    public $authorizationEndpointUrl = "https://connect.csc.gov.in/account/authorize";
    public $tokenEndpointUrl = "https://connect.csc.gov.in/account/token";
    public $resourceUrl = "https://connect.csc.gov.in/account/resource";
    
    public $response;

    public function __construct($config = [])
    {
        $this->initParams($config);
    }

    public function initParams($config)
    {
        if(!isset($config['paymentMethod']) || empty($config['paymentMethod'])) {
            throw new exceptions\AppException("Invalid Payu Payment Method.");
        }
        
        $this->paymentMethod = $config['paymentMethod'];
        $this->clientId = Yii::$app->params['csc.wallet']['clientId'];
        $this->clientSecret = Yii::$app->params['csc.wallet']['clientSecret'];
        $this->clientToken = Yii::$app->params['csc.wallet']['clientToken'];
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
        $url = $this->verifyPaymentUrl;

        try {

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postQueryString);
            curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            $this->response = \yii\helpers\Json::decode(curl_exec($curl), TRUE);
            if (curl_errno($curl)) {
                throw new exceptions\AppException(curl_error($curl));
            }

            curl_close($curl);
        }
        catch (\Exception $ex) {
            throw new exceptions\AppException('Payu Verify Payment Error - ' . $ex->getMessage());
        }
    }

}
