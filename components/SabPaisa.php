<?php

namespace components;

use common\models\LogTransaction;
use Exception;
use Yii;
use common\models\Transaction;

/**
 * Description of SabPaisa
 *
 * @author Jasbeer Singh
 */
class SabPaisa extends \yii\base\Component

{
    public $clientCode;
    public $username;
    public $password;
    public $authKey;
    public $authIV;
    public $defaultParams;
    public $paymentMethod;
    private $appendAuthIV = true;
    private const OPENSSL_CIPHER_NAME = "aes-128-cbc";
    private const CIPHER_KEY_LEN = 16;

    // public $verifyPaymentUrl = "https://stage-doubleverification.sabpaisa.in/SabPaisaDoubleVerification/status/verify";
    // public $acknowledgePaymentUrl = "https://stage-doubleverification.sabpaisa.in/SabPaisaDoubleVerification/status/acknowledge";
    // public $getTxnStatusUrl = "https://stage-securepay.sabpaisa.in/SPTxnEnquiry/getTxnStatusByClientxnId";
    // public $txnRefundUrl = "https://stage-refundapi.sabpaisa.in/SabPaisaRefundApi/refund";

    public $verifyPaymentUrl = "https://txnenquiry.sabpaisa.in/SabPaisaDoubleVerification/status/verify";
    public $acknowledgePaymentUrl = "https://doubleverification.sabpaisa.in/SPTxtnEnquiry/acknowledge";
    public $getTxnStatusUrl = "https://txnenquiry.sabpaisa.in/SPTxtnEnquiry/getTxnStatusByClientxnId";
    public $txnRefundUrl = "https://refundapi.sabpaisa.in/SabPaisaRefundApi/refund";

    public $response;

    public function __construct($config = [])
    {
        // print_r($config);die;
        $this->initParams($config);
    }

    public function initParams($config)
    {
        if (!isset($config['paymentMethod']) || empty($config['paymentMethod'])) {
            throw new exceptions\AppException("Invalid Payu Payment Method.");
        }

        $this->paymentMethod = $config['paymentMethod'];
        $this->clientCode = Yii::$app->params['sabpaisa'][$this->paymentMethod]['clientCode'];
        $this->username = Yii::$app->params['sabpaisa'][$this->paymentMethod]['username'];
        $this->password = Yii::$app->params['sabpaisa'][$this->paymentMethod]['password'];
        $this->authKey = Yii::$app->params['sabpaisa'][$this->paymentMethod]['authKey'];
        $this->authIV = Yii::$app->params['sabpaisa'][$this->paymentMethod]['authIV'];

        $this->defaultParams = [
            "payerName" => "",
            "firstName" => "",
            "payerEmail" => "",
            "payerMobile" => "",
            "clientTxnId" => "",
            "payerAddress" => "",
            "amount" => "",
            "clientCode" => Yii::$app->params['sabpaisa'][$this->paymentMethod]['clientCode'],
            "transUserName" => Yii::$app->params['sabpaisa'][$this->paymentMethod]['username'],
            "transUserPassword" => Yii::$app->params['sabpaisa'][$this->paymentMethod]['password'],
            "callbackUrl" => Yii::$app->params['sabpaisa']['callbackUrl'],
            "amountType" => "INR",
            "udf1" => "",
            "udf2" => "",
            "udf3" => "",
            "udf4" => "",
            "udf5" => "",
            "udf6" => "",
            "udf7" => "",
            "udf8" => "",
            "udf9" => "",
            "udf10" => "",
            "udf11" => "",
            "udf12" => "",
            "udf13" => "",
            "udf14" => "",
            "udf15" => "",
            "udf16" => "",
            "udf18" => "",
            "udf19" => "",
            "udf20" => "",
            "channelId" => "",
            "programId" => "",
            "mcc" => "",
            "transDate" => ""
        ];
    }

    public function set_params($params)
    {
        // echo '<pre>';
        // print_r($params);
        foreach ($params as $p => $v) {
            $this->defaultParams[$p] = $v;
        }
        // print_r($this->defaultParams);
    }

    public function get_parameter_string()
    {
        $message_text = '';
        foreach ($this->defaultParams as $p => $v) {
            $message_text .= $p . '=' . $v . '&';
        }
        $message_text = rtrim($message_text, '&');
        // echo $message_text;
        // die;
        $message_cipher = $this->encrypt($this->authKey, $this->authIV, $message_text);
        // echo $message_cipher; die;
        return $message_cipher;
    }

    private static function fixKey($key) 
    {

        if (strlen($key) < self::CIPHER_KEY_LEN) {

            return str_pad("$key", self::CIPHER_KEY_LEN, "0");
        }

        if (strlen($key) > self::CIPHER_KEY_LEN) {

            return substr($key, 0, self::CIPHER_KEY_LEN);
        }
        return $key;
    }

    public function encrypt($key, $iv, $data)
    {
        // echo 'Data value is :' . $data;
        $encryptedPayload = base64_encode(openssl_encrypt($data, self::OPENSSL_CIPHER_NAME, self::fixKey($key), OPENSSL_RAW_DATA, $iv));
        $encodedIV = base64_encode($iv);
        if ($this->appendAuthIV)
            $encryptedPayload = $encryptedPayload . ":" . $encodedIV;
        // echo '$encryptedPayload value is :' . $encryptedPayload; die;
        return $encryptedPayload;
    }

    public function decrypt($key, $iv, $data)
    {
        // $parts = explode(':', $data); //Separate Encrypted data from iv.
        // $encrypted = $parts[0];
        // $iv = $parts[1];
        $encrypted = $data;
        // $decryptedData = openssl_decrypt(base64_decode($encrypted), self::OPENSSL_CIPHER_NAME, self::fixKey($key), OPENSSL_RAW_DATA, base64_decode($iv));
        $decryptedData = openssl_decrypt(base64_decode($encrypted), self::OPENSSL_CIPHER_NAME, self::fixKey($key), OPENSSL_RAW_DATA, $iv);
        return $decryptedData;
    }

    public function verifyPayment($transactionId)
    {
        try {

            $client = new \GuzzleHttp\Client(['verify' => false]);
            $res = $client->request(
                'POST',
                $this->verifyPaymentUrl,
                [
                    'headers' => [
                        'accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ],
                    'query' => [
                        "clientCode" => $this->clientCode,
                        "clientTxnid" => $transactionId
                    ]
                ]
            );
            $res->getStatusCode();
            if ($res->getStatusCode() !== 200) {
                throw new Exception('Not a valid response');
            }
            $apiResp = $res->getBody()->getContents();
            echo $apiResp;
            return $apiResp;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            echo "Client Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            echo "Server Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            echo "Bad Response: " . $e->getMessage();
        } catch (Exception $e) {
            echo "Exeption" . $e->getMessage();
        }
    }

    public function acknowledgePayment($transactionId)
    {
        try {
            $this->defaultParams = [
                "clientCode" => $this->clientCode,
                "clientTxnid" => $transactionId,
                "acknowledgeFlag" => true
            ];
            $paramStr = $this->get_parameter_string();
            $client = new \GuzzleHttp\Client(['verify' => false]);
            $res = $client->request(
                'POST',
                $this->acknowledgePaymentUrl,
                [
                    'headers' => [
                        'accept' => 'application/json',
                        'Content-Type' => 'application/json',
                    ],
                    'json' => [
                        "clientCode" => $this->clientCode,
                        "acknowledgeEnc" => $paramStr
                    ]
                    // 'query' => [
                    //     "clientCode" => $this->clientCode,
                    //     "clientTxnid" => $transactionId,
                    //     "acknowledgeFlag" => true
                    // ]
                ]
            );
            if ($res->getStatusCode() !== 200) {
                throw new Exception('Not a valid response');
            }
            $apiResp = $res->getBody()->getContents();
            // echo $apiResp; die;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            echo "Client Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            echo "Server Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            echo "Bad Response: " . $e->getMessage();
        } catch (Exception $e) {
            echo "Exeption" . $e->getMessage();
        }
    }

    public function refundPayment($spTxnId, $clientTxnId, $amount)
    {
        try {

            $refundQuery = '';
            $this->defaultParams = [
                'clientCode' => $this->clientCode,
                'amount' => $amount,
                'spTxnId' => $spTxnId,
                'clientTxnId' => $clientTxnId,
                'message' => 'I Want my money to refund.'
            ];
            $this->appendAuthIV = false;
            $refundQuery = $this->get_parameter_string();
            $refundQuery = str_replace("+", "%2B", $refundQuery);
            $refundQuery = str_replace("\\", "%2B", $refundQuery);
            // echo $refundQuery;
            // die;
            $client = new \GuzzleHttp\Client(['verify' => false]);
            $res = $client->request(
                'GET',
                $this->txnRefundUrl,
                [
                    'headers' => [
                        'accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        // 'Authorization' => 'Basic TlNFSVQ5Mjg4NzY6d0NJUUF4ZTZnaHhkd2gzdVlnYQ=='
                    ],
                    'query' => [
                        "clientCode" => $this->clientCode,
                        "refundQuery" => $refundQuery
                    ]
                ]
            );
            // echo $res->getStatusCode();
            if ($res->getStatusCode() !== 200) {
                throw new Exception('Not a valid response');
            }
            $this->response = json_decode($res->getBody()->getContents(), true);
            return $this->response;
            // var_dump($this->response);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            echo "Client Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            echo "Server Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            echo "Bad Response: " . $e->getMessage();
        } catch (Exception $e) {
            echo "Exeption" . $e->getMessage();
        }
    }

    public function checkRefundStatusByPayuId($payuId)
    {
        $command = "check_action_status";
        $hashStr = $this->merchantKey . '|' . $command . '|' . $payuId . '|' . $this->merchantSalt;

        $hash = strtolower(hash('sha512', $hashStr));
        $postParams = [
            'key' => $this->merchantKey,
            'hash' => $hash,
            'var1' => $payuId,
            'var2' => 'payuid',
            'command' => $command,
        ];

        $postQueryString = http_build_query($postParams);
        $url = $this->verifyPaymentUrl;

        return $this->apiRequest($url, $postQueryString, 'Refund Check');
    }

    public function checkRefundStatusByRequestId($requestId)
    {
        $command = "check_action_status";
        $hashStr = $this->merchantKey . '|' . $command . '|' . $requestId . '|' . $this->merchantSalt;

        $hash = strtolower(hash('sha512', $hashStr));
        $postParams = [
            'key' => $this->merchantKey,
            'hash' => $hash,
            'var1' => $requestId,
            'command' => $command,
        ];

        $postQueryString = http_build_query($postParams);
        $url = $this->verifyPaymentUrl;

        return $this->apiRequest($url, $postQueryString, 'Refund Check');
    }

    public function retrieveTransactionDetail($txnid)
    {
        try {
            $this->defaultParams = [
                'clientCode' => $this->clientCode,
                'clientTxnId' => $txnid,
                // 'sabpaisaTxnId' => '246221410220676041',
                // 'challanNumber' => '',
            ];
            $paramStr = $this->get_parameter_string();
            // echo $this->clientCode;
            // echo '<br>';
            // echo $paramStr;
            // die;
            $client = new \GuzzleHttp\Client(['verify' => false]);
            $res = $client->request(
                'POST',
                $this->getTxnStatusUrl,
                [
                    'headers' => [
                        'accept' => 'application/json',
                        'Content-Type' => 'application/json',
                        // 'Authorization' => 'Basic TlNFSVQ5Mjg4NzY6d0NJUUF4ZTZnaHhkd2gzdVlnYQ=='
                    ],
                    'json' => [
                        "clientCode" => $this->clientCode,
                        "statusTransEncData" => $paramStr
                    ]
                ]
            );
            // die('sdfs');
           // print_r($res->getStatusCode());exit;
            if ($res->getStatusCode() !== 200) {
                throw new Exception('Not a valid response');
            }
            $apiResp = json_decode($res->getBody()->getContents(), true);
            // print_r($apiResp['statusResponseData']);die;
            $decrResponse = $this->decrypt($this->authKey, $this->authIV, $apiResp['statusResponseData']);
            // echo '<pre>'; print_r($decrResponse);
            // $respArr = explode("&", $decrResponse);
            parse_str($decrResponse, $respArr);
            LogTransaction::savePgResponse(null, null, $txnid, $respArr);
            // print_r($respArr);die;
            return $respArr;
        } catch (\GuzzleHttp\Exception\ClientException $e) {
           //echo "hh";exit;
           LogTransaction::savePgResponse(null, null, $txnid, "Client Error: " . $e->getMessage());
           Transaction::updateAll(['is_processed' => \common\models\Transaction::IS_PROCESSED_FAILED,'status' => Transaction::BOI_STATUS_FAILED,'failed_msg'=> $e->getMessage()], 'transaction_id =:transactionId', [':transactionId' => $txnid]);
          // echo "Client Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\ServerException $e) {
            LogTransaction::savePgResponse(null, null, $txnid, "Server Error: " . $e->getMessage());
            Transaction::updateAll(['is_processed' => Transaction::IS_PROCESSED_FAILED,'status' => Transaction::BOI_STATUS_FAILED,'failed_msg'=> $e->getMessage()], 'transaction_id =:transactionId', [':transactionId' => $txnid]);
            // echo "Server Error: " . $e->getMessage();
        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            LogTransaction::savePgResponse(null, null, $txnid, "Bad Response: " . $e->getMessage());
            Transaction::updateAll(['is_processed' => Transaction::IS_PROCESSED_FAILED,'status' => Transaction::BOI_STATUS_FAILED,'failed_msg'=> $e->getMessage()], 'transaction_id =:transactionId', [':transactionId' => $txnid]);
            // echo "Bad Response: " . $e->getMessage();
        } catch (Exception $e) {
            LogTransaction::savePgResponse(null, null, $txnid, "Exception: " . $e->getMessage());
            Transaction::updateAll(['is_processed' => Transaction::IS_PROCESSED_FAILED,'status' => Transaction::BOI_STATUS_FAILED,'failed_msg'=> $e->getMessage()], 'transaction_id =:transactionId', [':transactionId' => $txnid]); //echo "jj";exit;
            // echo "Exeption" . $e->getMessage();
        }
    }

    private function apiRequest($url, $postQueryString, $type)
    {
        try {
            // echo $url;
            echo $postQueryString;
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_POST, 1);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postQueryString);
            curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
            $this->response = \yii\helpers\Json::decode(curl_exec($curl), true);
            if (curl_errno($curl)) {
                throw new exceptions\AppException(curl_error($curl));
            }

            curl_close($curl);
        } catch (\Exception $ex) {
            throw new exceptions\AppException("Payu {$type} Payment Error - " . $ex->getMessage());
        }
    }
}
