<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace components;
use Yii;

class C2CCall extends \yii\base\Component
{
    // single instance of self shared among all instances
    private static $instance = null;

    private $dial_url;
    private $sourceType;
    private $customIvr;
    private $creditType;
    private $fileType;
    private $uKey;
    private $serviceNo;
    private $ivrTemplateId;
    private $agentRetryAtmpt; 
    private $retryDuration;
    private $custRetryAtmpt;
    private $custCli;
    private $isRefNo;

    private $calling_no;
    private $callTo;
   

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
        $this->dial_url = Yii::$app->params['c2c_call_api']['url'];
        $this->sourceType = Yii::$app->params['c2c_call_api']['sourcetype'];
        $this->customIvr = Yii::$app->params['c2c_call_api']['customivr'];
        $this->creditType = Yii::$app->params['c2c_call_api']['credittype'];
        $this->fileType = Yii::$app->params['c2c_call_api']['filetype'];
        $this->uKey = Yii::$app->params['c2c_call_api']['ukey'];
        $this->serviceNo = Yii::$app->params['c2c_call_api']['serviceno'];
        $this->ivrTemplateId = Yii::$app->params['c2c_call_api']['ivrtemplateid'];
        $this->agentRetryAtmpt = Yii::$app->params['c2c_call_api']['agentretryatmpt'];
        $this->retryDuration = Yii::$app->params['c2c_call_api']['retryduration'];
        $this->custRetryAtmpt = Yii::$app->params['c2c_call_api']['custretryatmpt'];
        $this->custCli = Yii::$app->params['c2c_call_api']['custcli'];
        $this->isRefNo = Yii::$app->params['c2c_call_api']['isrefno'];
    }

    public function callUser($params)
    {
        if (!isset($params['call_to']) || empty($params['call_to'])) {
            throw new exceptions\AppException("Invalid Call To No provided.");
        }

        if (!isset($params['calling_no']) || empty($params['calling_no'])) {
            throw new exceptions\AppException("Invalid Calling No provided.");
        }

        $this->calling_no = $params['calling_no'];
        $this->callTo = $params['call_to'];

         
       // $this->calling_no = 7837181500;
        //$this->callTo = 8837846214;
        
        $postparams = [
            "sourcetype" => $this->sourceType,
            "customivr" => $this->customIvr,
            "credittype" => $this->creditType,
            "filetype" => $this->fileType,
            "ukey" => $this->uKey,
            "serviceno" => $this->serviceNo,
            "ivrtemplateid" => $this->ivrTemplateId,
            "agentretryatmpt" => $this->agentRetryAtmpt,
            "retryduration" => $this->retryDuration,
            "custretryatmpt" => $this->custRetryAtmpt,
            "custcli" => $this->custCli,
            "isrefno" => $this->isRefNo,
            "msisdnlist" => [
                [
                    "phoneno" => $this->callTo,
                    "agentno" => $this->calling_no,
                ]
            ]
        ];
        $postFields = json_encode($postparams);
       // print_r($postFields);exit;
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
