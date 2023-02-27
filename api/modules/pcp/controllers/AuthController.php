<?php

namespace api\modules\pcp\controllers;

use Yii;
use api\modules\pcp\models\LoginForm;
use common\models\caching\ModelCache;
use common\models\UserInstallation;
use common\models\StudyCenter;


class AuthController extends BaseApiController
{

    public function beforeAction($action)
    {
        $noAuthenticationActions = [
            'login', 'other-login', 'get-media',
        ];
        if (in_array($action->id, $noAuthenticationActions)) {
            $this->roleDetails = false;
            $this->basicAuthorization = false;
        }
        return parent::beforeAction($action);
    }

    public function actionLogin()
    {

        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001');
        }

        $requestedParams = \Yii::$app->request->post();

        if (!isset($requestedParams['username']) || empty($requestedParams['username'])) {
            return $this->failedResponse('ERR002');
        }

        if (!isset($requestedParams['password']) || empty($requestedParams['password'])) {
            return $this->failedResponse('ERR003');
        }
        $model = new LoginForm;
        $model->username = $requestedParams['username'];
        $model->password = $requestedParams['password'];
        $user = $model->login();
        // print_r($user);die;

        if (!$user) {
            return $this->failedResponse('ERR004', ['message' => 'Invalid Credentials']);
        }

        if (!empty($requestedParams['fcm_id'])) {
            // (new UserInstallation())->saveUserInstallation(['userId' => $user->id, 'fcmId' => $requestedParams['fcm_id']]);
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId($user->id);

        if (!$userConnectionModel || !$userConnectionModel['study_center_id']) {
            return $this->failedResponse('ERR004', ['message' => 'Invalid AI user']);
        }

        $studyCenterModel = StudyCenter::findById($userConnectionModel['study_center_id']);
        // print_r($studyCenterModel);die;

        if ($user) {
            $response = [
                'authToken' => $user->auth_key,
                'code' => $studyCenterModel['code'],
                'name' => $studyCenterModel['name'],
                'pincode' => $studyCenterModel['pincode'] ?? null
            ];
            return $this->successReponse(
                $this->statusCode,
                $response,
                'Login successfully'
            );
        }

        return $this->failedResponse('ERR217');
    }

    /**
     * @desciption : app version 
     */
    public function actionVersion()
    {
        if (!Yii::$app->request->isPost) {
            return $this->failedResponse('ERR001', 'Not valid Post request');
        }

        $platform = \Yii::$app->request->post('platform');

        if (!isset($platform) || empty($platform)) {
            return $this->failedResponse('ERR063', 'Platform cannot be empty');
        }

        $data = [
            'is_undermaintenance' => \Yii::$app->params['app.undermaintenance'],
            'message' => \Yii::$app->params['app.message'],
        ];
        if ($platform == '1') {
            $data['android_current_version'] = \Yii::$app->params['android.current.version'];
        } else if ($platform == '2') {
            $data['ios_current_version'] = \Yii::$app->params['ios.current.version'];
        }
        $data['last_sync'] = \Yii::$app->params['last.sync'];
        return $this->successResponse($this->statusCode, $data);
    }
}
