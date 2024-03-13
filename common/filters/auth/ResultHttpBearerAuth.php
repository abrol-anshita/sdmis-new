<?php

namespace common\filters\auth;

use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Description of UserHttpBearerAuth
 *
 * @author Jasbeer Singh
 */
class ResultHttpBearerAuth extends HttpBearerAuth
{

    /**
     * @inheritdoc
     */
    public $userModel = [];
    public $studyCenterModel = [];
    public $authenticate = [];
    private $securityComponent = '';
    const SUCCESS_CODE = 'SUC200';

    public function authenticate($user, $request, $response)
    {
        $authToken = $request->getHeaders()->get('auth-token-result');
        die('ss');
        if (!$authToken) {
            $this->handleFailure('ERR048', 'Auth token can not be empty');
        }
        die('ss');
        if ($authToken == Yii::$app->params['auth-token-result']) {
            \Yii::$app->webserviceSecure->setIV(Yii::$app->params['security-iv-result']);
            \Yii::$app->webserviceSecure->setKey(Yii::$app->params['security-key-result']);
            return true;
        }

        $this->handleFailure('ERR049', 'User not found');
        
    }

    public function handleFailure($code, $message = null)
    {
        header('Content-Type: application/json');
        try {
            throw new \yii\web\UnauthorizedHttpException($code);
        } catch (\yii\web\UnauthorizedHttpException $ex) {
            print_r(json_encode([
                'code' => $ex->getMessage(),
                'message' => $message
            ]));
            exit;
        }
    }
}
