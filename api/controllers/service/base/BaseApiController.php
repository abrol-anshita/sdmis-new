<?php

namespace api\controllers\service\base;

use Yii;

/**
 * Description of BaseApiController
 *
 * @author Pawan Kumar
 */
class BaseApiController extends \yii\rest\Controller
{

    protected $encryption = false;
    protected $statusCode = 200;
    protected $badRequest = 400;
    protected $internalServerError = 500;
    protected $authentication = TRUE;   // disable authentication for particular action
    protected $studentAuthentication = FALSE;
    protected $studentDataApiAuthentication = FALSE;
    protected $success = 1;
    protected $failed = 0;
    protected $hashKey;
    protected $postType = 'application/json';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        if ($this->authentication) {
            $behaviors['authenticator'] = [
                'class' => \common\filters\auth\UserHttpBearerAuth::className(),
                'publicExamAuthorization' => TRUE,
            ];
        }

        if ($this->studentDataApiAuthentication) {
            $behaviors['authenticator'] = [
                'class' => \common\filters\auth\UserHttpBearerAuth::className(),
                'dataApiAuthorization' => TRUE,
            ];
        }
        if ($this->studentAuthentication) {
            $behaviors['authenticator'] = [
                'class' => \common\filters\auth\UserHttpBearerAuth::className(),
                'studentAuthorization' => TRUE,
            ];
        }
        $behaviors['verbs'] = [
            'class' => \yii\filters\VerbFilter::className(),
            'actions' => [
                '*' => ['GET', 'POST']
            ]    
        ];

        return $behaviors;
    }
    
    public function beforeAction($action)
    {
        Yii::$app->webserviceSecure->setIV(Yii::$app->params['security-iv-ai']);
        Yii::$app->webserviceSecure->setKey(Yii::$app->params['security-key-ai']);
       
        $this->hashKey = Yii::$app->params['hashKey'];
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
       
        // check request methods for all webservices
        if(!in_array(Yii::$app->request->method, ['GET','POST'])){
            throw new \components\exceptions\AppException('Request Method is Invalid');
        }
        
        if ($this->postType && Yii::$app->request->isPost) {
            $headers = Yii::$app->request->headers;
            $contentType = $headers->get('content-type');

            if ($contentType != $this->postType) {
                throw new \components\exceptions\AppException('Content Type Should be ' . $this->postType);
            }
        }
        
        if ($this->encryption && Yii::$app->request->isPost) {    
            $string = Yii::$app->request->post('data');
            if (!isset($string) || empty($string)) {
                $this->asJson([
                    'code' => 'ERR001',
                    'message' => 'Invalid post data'
                ]);

                return false;
            }
            // echo $string;die;
            $postdata = $this->decryption($string);
            // print_r($postdata);die;
            Yii::$app->request->setBodyParams($postdata);
        }
        return parent::beforeAction($action);
    }

    protected function outputResponse($status, $errors = [], $data = [])
    {
        return [
            'status' => $status,
            'errors' => $errors,
            'data' => $data
        ];
    }

    // protected function encryption($data = [])
    // {
    //     return (!empty($data) && $this->encryption) ? \Yii::$app->webserviceSecure->encrypt(utf8_encode(json_encode($data))) : $data;
    // }

    // protected function decryption($data = [])
    // {
    //     return (!empty($data)) ? json_decode(utf8_encode(\Yii::$app->webserviceSecure->decrypt($data))) : $data;
    // }

    protected function encryption($data = [])
    {
        return (!empty($data) && $this->encryption) ? \Yii::$app->webserviceSecure->encrypt(json_encode($data, JSON_UNESCAPED_SLASHES)) : $data;
    }

    protected function decryption($data = [])
    {
        return (!empty($data)) ? json_decode(\Yii::$app->webserviceSecure->decrypt($data), true) : $data;
    }

    protected function successResponse($code, $data = []) {
        $response = ['code' => $code];
        if (!empty($data)) {
            $response['data'] = $this->encryption($data);
        }
        return $response;
    }

    protected function failedResponse($code, $message = NULL) {
        $errorMsg = [];
        if (!empty($message)) {
            $errorMsg = ['message' => $message];
        }
        return \yii\helpers\ArrayHelper::merge(['code' => $code], $errorMsg);
    }

}
