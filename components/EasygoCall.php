<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace components;
use Yii;

/**
 * Description of EasygoCall
 *
 * @author Anshita
 */
class EasygoCall extends \yii\base\Component
{
    // single instance of self shared among all instances
    private static $instance = null;
    public static $token_expiry;
    
    private $authorization_url;
    private $dial_url;
    private $access_token;
    private $user_id;
    private $calling_no;
    private $token;
    private $key;
   
    private $uniqueid;

    public static function getInstance() {
     if (!self::$instance instanceof self) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct($config = [])
    {
        $this->_initParams($config);
    }

    private function _initParams($config)
    {
        $this->authorization_url = Yii::$app->params['easygo_call_api']['gentoken_url'];
        $this->dial_url = Yii::$app->params['easygo_call_api']['login_url'];
        $this->access_token = Yii::$app->params['easygo_call_api']['access_token'];
        $this->user_id = Yii::$app->params['easygo_call_api']['userid'];
        $this->uniqueid = Yii::$app->params['easygo_call_api']['unique_id'];
        $keyString = $this->user_id . ':' . $this->access_token;
        $this->key = base64_encode("{$keyString}");
    }

    public function _generateToken()
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->authorization_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_HTTPHEADER => array(
                "Authorization: Basic " . $this->key,
                "Cache-Control: no-cache",
                "Content-Type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        }
        else {
            $result = json_decode($response);
            if($result->status == 'success'){
                $this->token = $result->API_TOKEN;
                self::$token_expiry = $result->expiry_time;
            }
            else{
                 throw new exceptions\AppException($result->msg);
            }
            
        }
    }

    public function callUser($params)
    {
        if (!isset($params['call_to']) || empty($params['call_to'])) {
            throw new exceptions\AppException("Invalid Calling No provided.");
        }

        if (!isset($params['calling_no']) || empty($params['calling_no'])) {
            throw new exceptions\AppException("Invalid Calling No provided.");
        }

        $this->calling_no = $params['calling_no'];
        $postparams['exten'] = $this->calling_no;
        $postparams['number'] = $params['call_to'];
        $postparams['did'] = '';
        $postparams['uniqueid'] = $this->uniqueid;
        $postFields = json_encode($postparams);

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $this->dial_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_HTTPHEADER => array(
                "API_TOKEN: {$this->token}",
                "Authorization: Basic {$this->key}",
                "cache-control: no-cache",
                "Content-Type: application/json"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        if ($err) {
            echo "cURL Error #:" . $err;
        }
        $result = json_decode($response);
        if($result->status != 'success'){
            throw new exceptions\AppException($result->status);
        }
    }

}
