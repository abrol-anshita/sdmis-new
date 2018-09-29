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
    protected $authentication = false;   // disable authentication for particular action
    protected $basicAuthorization = false;
    protected $success = 1;
    protected $failed = 0;
    protected $hashKey;

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        if ($this->authentication) {
            $behaviors['authenticator'] = [
                'class' => \common\filters\auth\UserHttpBearerAuth::className(),
                'authenticate' => [
                    'basicAuthorization' => $this->basicAuthorization,
                ]
            ];
        }

        return $behaviors;
    }
    
    public function beforeAction($action)
    {
        $this->hashKey = Yii::$app->params['hashKey'];
        return parent::beforeAction($action);
    }

    protected function outputResponse($status, $errors = [], $data = [])
    {
        return [
            'status' => $status,
            'errors' => $errors,
            'data' => Yii::$app->securityComponent->encrypt(serialize($data), $this->hashKey)
        ];
    }

    protected function encryption($data = [])
    {
        return (!empty($data) && $this->encryption) ? \Yii::$app->webserviceSecure->encrypt(utf8_encode(json_encode($data))) : $data;
    }

    protected function decryption($data = [])
    {
        return (!empty($data)) ? json_decode(utf8_encode(\Yii::$app->webserviceSecure->decrypt($data))) : $data;
    }

}
