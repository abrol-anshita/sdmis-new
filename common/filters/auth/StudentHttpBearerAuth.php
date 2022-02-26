<?php

namespace common\filters\auth;

use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Description of UserHttpBearerAuth
 *
 * @author Jasbeer Singh
 */
class StudentHttpBearerAuth extends HttpBearerAuth {

    /**
     * @inheritdoc
     */
    public $model = [];
    public $authenticate = [];

    public function authenticate($user, $request, $response) {

        $authToken = $request->getHeaders()->get('authToken');

        $languageHeader = strtolower(\Yii::$app->request->getHeaders()->get('Language'));

        if (isset($this->authenticate['basicAuthorization']) && $this->authenticate['basicAuthorization']) {
            
            // for not login actions
            if(isset($this->authenticate['userAuth']) && !$this->authenticate['userAuth'] && empty($authToken)){
                return TRUE;
            }
            
            // if (!preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches) || $authHeader === null) {
            //     $this->handleFailure('ERR048');
            // }

            $studentModel = \common\models\Student::findByVerificationToken($authToken);

            if ($studentModel === null) {
                $this->handleFailure('ERR049');
            }
           
            $this->model['studentModel'] = $studentModel;
            $this->model['verificationToken'] = $studentModel->auth_token;
        }

        return $this->model;
    }

    public function handleFailure($code, $message = null) {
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
