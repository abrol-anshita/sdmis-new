<?php

namespace components;

use common\models\ApiLog;
use common\models\caching\ModelCache;
use common\models\Student;
use GuzzleHttp\Client;
use Yii;

/**
 * Description of AbcApi
 *
 * @author Jasbeer Singh
 */
class AbcApi extends \yii\base\Component
{
    private $apiUrl = 'https://nadapi.digilocker.gov.in/v1/';
    private $cliendId = 'in.ac.nios';
    private $cliendSecret = '0sFPcByS1Oz7QZK8vrbXV3oJwkti2WHC';
    private $tokenUrl = 'https://nadapi.digilocker.gov.in/v1/oauth';
    private $alloweApi = ['auth' => 'oauth', 'createABCIDByAadhaar' => 'createABCIDByAadhaar'];
    private $abcApiToken = 'abcApiToken';
    private $aiNadId = 'NAD000099';
    public $error = '';
    
    private static $instance = null;

    public static function getInstance()
    {
        if (!self::$instance instanceof self) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function init($config = [])
    {
        $this->getToken();
    }

    public function getToken()
    {
        // var_dump(\Yii::$app->session->get($this->abcApiToken));die;
        if (\Yii::$app->session->has($this->abcApiToken)) {
            $token = \Yii::$app->session->get($this->abcApiToken);
            $tokenArr = json_decode($token, true);
            if (time() < $tokenArr['expires_in']) {
                // return $token;
            }
        }
        $headers = [
            'Content-Type' => 'application/json'
        ];
        $body = [
            'body' => json_encode([
                    "customer_id" => $this->cliendId,
                    "customer_secret_key" => $this->cliendSecret
            ])
        ];

        $resp = $this->callApi('POST', $this->tokenUrl, $headers, $body);

        $token = '';
        if (is_array($resp) && isset($resp['access_token'])) {
           $resp['expires_in'] = time() + 3600;
           $token = json_encode($resp);
           \Yii::$app->session->set($this->abcApiToken, $token);
        }
            
        return $token;
    }

    private function getAuthorizationToken() 
    {
        $token = $this->getToken();
        $tokenArr = json_decode($token, true);
        if (is_array($tokenArr) && isset($tokenArr['access_token'])) {
            return 'Bearer ' . $tokenArr['access_token'];
        }
    }

    private function callApi($method, $apiUrl, $headers, $body) 
    {
        $resp = '';
        try {
            $client = new Client();
            $res = null;
            if ($method == 'POST') {
                $options = array_merge(['headers' => $headers], $body);
                // echo '<pre>'; print_r($options);die;
                $res = $client->request('POST', $apiUrl, $options);
            } else {
                $res = $client->request('GET', $apiUrl, [
                        'headers' => $headers
                    ]
                );
            }
            
            // echo $res->getStatusCode();
            $respBody =  $res->getBody()->getContents();

            // var_dump(($respBody));
            $resp = $this->prepareBody($respBody);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            $resp = json_decode($resp, true);
        } catch(\GuzzleHttp\Exception\ServerException $e) {
            $resp = $e->getResponse()->getBody(true)->getContents();
            $resp = json_decode($resp, true);
        } catch(\GuzzleHttp\Exception\BadResponseException $e) {
            $resp = ['error' => 'Bad response', 'errorDescription' => $e->getResponse()->getBody(true)->getContents()];
        } catch(\GuzzleHttp\Exception\ConnectException $e) {
            $resp = ['error' => 'Connection exception', 'errorDescription' => 'some error establishing exception'];
        } catch(\GuzzleHttp\Exception\TooManyRedirectsException $e) {
            $resp = ['error' => 'Too many redirects', 'errorDescription' => ''];
        } catch(\GuzzleHttp\Exception\SeekException $e) {
            $resp = ['error' => 'Seek exception', 'errorDescription' => ''];
        } catch(\GuzzleHttp\Exception\RequestException $e) {
            $resp = ['error' => 'Bad request', 'errorDescription' => 'not a valid request'];
        } catch(\GuzzleHttp\Exception\InvalidArgumentException $e) {
            $resp = ['error' => 'Invalid argument exception', 'errorDescription' => 'Argument provided not valid'];
        }

        $newApiLog = new ApiLog();
        if (Yii::$app->student->id)
            $newApiLog->student_id = Yii::$app->student->id;
        $newApiLog->type = ApiLog::TYPE_ABC;
        $newApiLog->endpoint = $apiUrl;
        $newApiLog->request = (is_array($body) ? json_encode($body) : $body);
        $newApiLog->response = json_encode($resp);
        // $newApiLog->created_by = Yii::$app->student->id;
        // $newApiLog->created_on = date('Y-m-d H:i:s');
        if (!$newApiLog->save()) {
            // print_r($newApiLog->errors);
        }

        return $resp;
    }

    private function prepareBody($body) {        
        if (!$body) {
            return ['status' => false, 'error' => 'No Response Data', 'errorDescription' => ''];
        }
        $resp = json_decode($body, TRUE);
        if (!is_array($resp)) {
            return ['status' => false, 'error' => 'Invalid Reponse Data', 'errorDescription' => '', 'data' => $body];
        }
        return $resp;
    }

    public function createABCIDByAadhaar($params)
    {
        // echo '<pre>'; print_r($params);die;
        $apiUrl = $this->apiUrl . $this->alloweApi['createABCIDByAadhaar'];
        $headers = [
            // 'Content-Type' => 'application/json',
            'Authorization' => $this->getAuthorizationToken()
        ];
        $options = [
            'multipart' => [
              [
                'name' => 'aadhaar_name',
                'contents' => $params['aadhaar_name']
              ],
              [
                'name' => 'aadhaar_number',
                'contents' => $params['aadhaar_number']
              ],
              [
                'name' => 'dob',
                'contents' => date('d/m/Y', strtotime($params['dob']))
              ],
              [
                'name' => 'gender',
                'contents' => $params['gender']
              ],
              [
                'name' => 'mobile',
                'contents' => $params['mobile']
              ],
              [
                'name' => 'ai_nad_id',
                'contents' => $this->aiNadId
              ]
          ]];
        
        $resp = $this->callApi('POST', $apiUrl, $headers, $options);
        // print_r($resp);die;

        if (is_array($resp)) {
            if (isset($resp['ABC_ACCOUNT_ID'])) {
                $studentModel = Student::findById(\Yii::$app->student->id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                $studentModel->abc_apar_id = $resp['ABC_ACCOUNT_ID'];
                $studentModel->save(false, ['abc_apar_id']);
                return true;
            } elseif (isset($resp['message'])) {
                $this->error = $resp['message'];
            } elseif (isset($resp['status']) && !is_numeric($resp['status'])) {
                $this->error = $resp['status'];
            } elseif (isset($resp['error']) && !is_numeric($resp['error'])) {
                $this->error = $resp['error'];
            }
            
        } 
        return false;
    }

    public function fetchProfile()
    {
        $apiUrl = $this->apiUrl . $this->alloweApi['profile'];
        $headers = [
            'Content-Type' => 'application/json',
            'X-Token' => $this->getAuthorizationXToken(),
            'Authorization' => $this->getAuthorizationToken()
        ];
        
        $resp = $this->callApi('GET', $apiUrl, $headers, null);
        // print_r($resp);
        return $resp;
    }

    public function fetchPublicKey()
    {
        $apiUrl = $this->apiUrl . $this->alloweApi['cert'];
        $headers = [
            'Content-Type' => 'application/json',
            // 'X-Token' => $this->getAuthorizationXToken(),
            'Authorization' => $this->getAuthorizationToken()
        ];
        
        $resp = $this->callApi('GET', $apiUrl, $headers, null);
        // print_r($resp);
        if (is_array($resp) && isset($resp['data'])) {
            $key = str_replace('-----BEGIN PUBLIC KEY-----', '', $resp['data']);
            // echo $key;
            $key = str_replace('-----END PUBLIC KEY-----', '', $key);
            // echo $key;die;
            \Yii::$app->session->set($this->abhaRSAKey, $resp['data']);
            return true;
        }
        return false;
    }

    public function callMobileLoginGenerateOtp($mobile)
    {
        $apiUrl = $this->apiUrl . $this->alloweApi['mobileLoginGenerateOtp'];
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => $this->getAuthorizationToken()
        ];
        $body = json_encode([
            "mobile" => $mobile
        ]);
        
        $resp = $this->callApi('POST', $apiUrl, $headers, $body);
        if (isset($resp['txnId'])) {
            \Yii::$app->session->set($this->abhaMobileLoginTxnId, $resp['txnId']);
        }
        
        return $resp;
    }

    public function callMobileLoginVerifyOtp($otp)
    {
        $apiUrl = $this->apiUrl . $this->alloweApi['mobileLoginVerifyOtp'];
        
        $this->fetchPublicKey();

        $publickey = \Yii::$app->session->get($this->abhaRSAKey);
        $publickey = trim($publickey);
        // echo $publickey;die;
        openssl_public_encrypt($otp, $otpEncrypted, $publickey);
        $otpEncrypted = base64_encode($otpEncrypted);
        // echo $otp;
        // echo $otpEncrypted; die;

        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => $this->getAuthorizationToken()
        ];
        $body = json_encode([
            "txnId" => \Yii::$app->session->get($this->abhaMobileLoginTxnId),
            // "txnId" => "9ddc9276-4b90-445b-9610-3643e3033f5d",
            "otp" => $otpEncrypted
        ]);
        
        $resp = $this->callApi('POST', $apiUrl, $headers, $body);
        // print_r($resp);die;
        if (isset($resp['token'])) {
            \Yii::$app->session->set($this->abhaAuthApiTToken, $resp['token']);
        }
        if (isset($resp['txnId'])) {
            \Yii::$app->session->set($this->abhaMobileVerifiedTxnId, $resp['txnId']);
        }
        return $resp;
    }

    public function mobileLoginUserAuthorizedToken($healthId)
    {
        $apiUrl = $this->apiUrl . $this->alloweApi['mobileLoginUserAuthorizedToken'];
        $headers = [
            'Content-Type' => 'application/json',
            'T-Token' => $this->getAuthorizationTToken(),
            'Authorization' => $this->getAuthorizationToken()
        ];
        $body = json_encode([
            "txnId" => \Yii::$app->session->get($this->abhaMobileVerifiedTxnId),
            "healthId" => $healthId
        ]);
        
        $resp = $this->callApi('POST', $apiUrl, $headers, $body);
        // print_r($resp);
        if (isset($resp['token'])) {
            \Yii::$app->session->set($this->abhaAuthApiXToken, $resp['token']);
            return $this->fetchProfile();
        }
        return $resp;
    }
   
}
