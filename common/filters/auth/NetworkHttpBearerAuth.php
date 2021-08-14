<?php

namespace common\filters\auth;

use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Description of UserHttpBearerAuth
 *
 * @author Pawan Kumar
 */
class NetworkHttpBearerAuth extends HttpBearerAuth {

    /**
     * @inheritdoc
     */
    public $model = [];
    public $authenticate = [];

    public function authenticate($user, $request, $response) {

        $authHeader = $request->getHeaders()->get('Authorization');
        if ($authHeader == null && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION']) && $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] != "") {
            $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }

        $languageHeader = strtolower(\Yii::$app->request->getHeaders()->get('Language'));

        if (isset($this->authenticate['basicAuthorization']) && $this->authenticate['basicAuthorization']) {
            
            // for not login actions
            if(isset($this->authenticate['userAuth']) && !$this->authenticate['userAuth'] && empty($authHeader)){
                return TRUE;
            }
            
            if (!preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches) || $authHeader === null) {

                $this->handleFailure('ERR048');
            }

            $studentModel = \common\models\Student::findByVerificationToken($matches[1]);

            if ($studentModel === null) {
                $this->handleFailure('ERR049');
            }
           
            $this->model['studentModel'] = $studentModel;
            $this->model['verificationToken'] = $studentModel->auth_token;
        }

//        if (isset($this->authenticate['languageAuthorization']) && $this->authenticate['languageAuthorization']) {
//
//            if ($languageHeader == NULL) {
//                $this->handleFailure('ERR053');
//            }
//        }

        return $this->model;
    }

    public function handleFailure($code) {
        header('Content-Type: application/json');
        try {
            throw new \yii\web\UnauthorizedHttpException($code);
        } catch (\yii\web\UnauthorizedHttpException $ex) {
            print_r(json_encode([
                'code' => $ex->getMessage()
            ]));
            exit;
        }
    }

}
