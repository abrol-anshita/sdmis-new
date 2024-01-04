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
    public $client = '';
    const CLIENT_SDMIS = 'sdmis';
    const CLIENT_ITI = 'iti';
    const CLIENT_TEJASVINI = 'tejasvini';
    const CLIENT_ITI_ODISHA = 'iti-odisha';

    public function authenticate($user, $request, $response) {
        // die('auth');
        // print_r($response);die;
        $authTokenITI = $request->getHeaders()->get('authTokenITI');

        if (!empty($authTokenITI)) {
            $this->client = self::CLIENT_ITI;
            if ($authTokenITI == Yii::$app->params['authTokenITI']) {
                return true;
            } else {
                $this->handleFailure('ERR049', 'Not a valid auth token');
            }
        }

        $authTokenITIOdisha = $request->getHeaders()->get('auth-token-iti-odisha');
        if (!empty($authTokenITIOdisha)) {
            $this->client = self::CLIENT_ITI_ODISHA;
            if ($authTokenITIOdisha == Yii::$app->params['auth-token-iti-odisha']) {
                \Yii::$app->webserviceSecure->setIV(Yii::$app->params['security-iv-iti-odisha']);
                \Yii::$app->webserviceSecure->setKey(Yii::$app->params['security-key-iti-odisha']);
                return true;
            } else {
                $this->handleFailure('ERR049', 'Not a valid auth token');
            }
        }

        $authTokenTejasvini = $request->getHeaders()->get('authTokenTejasvini');

        if (!empty($authTokenTejasvini)) {
            $this->client = self::CLIENT_TEJASVINI;
            if ($authTokenTejasvini == Yii::$app->params['authTokenTejasvini']) {
                return $this->client;
            } else {
                $this->handleFailure('ERR049', 'Not a valid auth token');
            }
        }

        $this->client = self::CLIENT_SDMIS;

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

            $studentModel = \common\models\Student::findByVerificationToken($authToken, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($studentModel === null) {
                $this->handleFailure('ERR049');
            }

            $this->model = $studentModel;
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
