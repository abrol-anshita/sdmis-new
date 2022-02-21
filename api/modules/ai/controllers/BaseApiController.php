<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace api\modules\ai\controllers;

use Yii;

/**
 * Description of BaseApiController
 *
 * @author Jasbeer Singh
 */
class BaseApiController extends \yii\rest\Controller
{

    protected $statusCode = 'SUC200';
    protected $encryption = true;
    protected $authentication = TRUE;   // disable authentication for particular action
    protected $basicAuthorization = true;
    protected $languageAuthorization = true;
    protected $postTypeJson = 'application/json';
    protected $postTypeMultipart = 'multipart/form-data';
    protected $roleDetails = TRUE;
    protected $userAuth = TRUE;
    public $error_code1 = "ERR001";
    public $error_code2 = "ERR002";
    public $error_code3 = "ERR003";
    public $error_code4 = "ERR004";
    public $error_code5 = "ERR005";
    public $error_code6 = "ERR006";
    public $error_code7 = "ERR007";
    public $error_code8 = "ERR008";

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        if ($this->authentication) {
            $behaviors['authenticator'] = [
                'class' => \common\filters\auth\AiHttpBearerAuth::className(),
                'authenticate' => [
                    'basicAuthorization' => $this->basicAuthorization,
                    'languageAuthorization' => $this->languageAuthorization,
                    'roleDetails' => $this->roleDetails,
                    'userAuth' => $this->userAuth
                ]
            ];
        }
        return $behaviors;
    }

    public function beforeAction($action)
    {
        Yii::$app->webserviceSecure->setIV(Yii::$app->params['security-iv-ai']);
        Yii::$app->webserviceSecure->setKey(Yii::$app->params['security-key-ai']);
        // die('sdf');
        //   echo $this->encryption(['username' => 'anshitaabrol@gmail.com', 'password' => 'Ansh@123']);die;
        //echo $this->encryption(['enrollment_no' => '0234569871', 'date_of_birth' => '2014-03-22']);die;
        // echo $this->encryption(['media_id' => '13321239']);die;
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        //        $request = Yii::$app->request;
        //        $secretAuthToken = $request->getHeaders()->get('X-Secret-Token');

        //        if (empty($secretAuthToken)) {
        //            $this->handleFailure('ERR120');
        //        }
        //        // secret key authorization header
        //        if ($secretAuthToken !== \Yii::$app->params['SecretkeyToken']) {
        //            $this->handleFailure('ERR121');
        //        }
        //        
        // check request methods for all webservices
        if (!in_array(Yii::$app->request->method, ['GET', 'POST'])) {
            $this->failedResponse($this->error_code6, 'Request Method is Invalid');
        }

        if (Yii::$app->request->isPost) {
            $headers = Yii::$app->request->headers;
            $contentType = strtolower($headers->get('content-type'));
            // var_dump($contentType);die;
            if ($contentType != $this->postTypeJson && strpos($contentType, $this->postTypeMultipart) === false) {
                $this->failedResponse($this->error_code7, 'Content Type Should be ' . ($this->postTypeJson . ' or ' . $this->postTypeMultipart));
            }
        }

        // echo Yii::$app->controller->action->id;die;

        if ($this->encryption && Yii::$app->request->isPost && Yii::$app->controller->action->id != 'upload') {
            $string = Yii::$app->request->post('data');
            if (!isset($string) || empty($string)) {
                $this->asJson([
                    'code' => 'ERR001',
                ]);

                return false;
            }
            // echo $this->encryption(['username' => 'anshitaabrol@gmail.com', 'password' => 'Ansh@123']);die;
            //echo $this->encryption(['enrollment_no' => '0234569871', 'date_of_birth' => '2014-03-22']);die;            
            $postdata = $this->decryption($string);

            Yii::$app->request->setBodyParams($postdata);
        }
        return parent::beforeAction($action);
    }

    protected function successReponse($code, $data = [])
    {
        $response = ['code' => $code];
        if (!empty($data)) {
            $response['data'] = $this->encryption($data);
        }
        return $response;
    }

    protected function failedResponse($code, $message = NULL)
    {
        $errorMsg = [];
        if (!empty($message)) {
            $errorMsg = ['message' => $message];
        }
        return \yii\helpers\ArrayHelper::merge(['code' => $code], $errorMsg);
    }

    protected function encryption($data = [])
    {
        return (!empty($data) && $this->encryption) ? \Yii::$app->webserviceSecure->encrypt(json_encode($data)) : $data;
    }

    protected function decryption($data = [])
    {
        return (!empty($data)) ? json_decode(\Yii::$app->webserviceSecure->decrypt($data), true) : $data;
    }
}
