<?php

namespace common\filters\auth;

use Yii;
use yii\filters\auth\HttpBearerAuth;

/**
 * Description of UserHttpBearerAuth
 *
 * @author Pawan Kumar
 */
class PcpHttpBearerAuth extends HttpBearerAuth
{

    /**
     * @inheritdoc
     */
    public $model = [];
    public $authenticate = [];
    private $securityComponent = '';
    const SUCCESS_CODE = 'SUC200';

    public function authenticate($user, $request, $response)
    {
        $authToken = $request->getHeaders()->get('authToken');

        if (isset($this->authenticate['basicAuthorization']) && $this->authenticate['basicAuthorization']) {

            // for not login actions
            if (isset($this->authenticate['userAuth']) && !$this->authenticate['userAuth'] && empty($authToken)) {
                return TRUE;
            }


            // if (!preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches) || $authHeader === null) {
            //     $this->handleFailure('ERR048');
            // }

            // $studentModel = \common\models\Student::findByVerificationToken($matches[1]);

            // if ($studentModel === null) {
            //     $this->handleFailure('ERR049');
            // }

            // $this->model['studentModel'] = $studentModel;
            // $this->model['verificationToken'] = $studentModel->auth_token;
        }

        //        if (isset($this->authenticate['languageAuthorization']) && $this->authenticate['languageAuthorization']) {
        //
        //            if ($languageHeader == NULL) {
        //                $this->handleFailure('ERR053');
        //            }
        //        }

        return $this->model;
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
