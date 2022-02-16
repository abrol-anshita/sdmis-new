<?php
namespace api\modules\ai\controllers;

use Yii;
use api\modules\eaccr\models\LoginForm;
use common\models\caching\ModelCache;
use common\models\UserInstallation;
use common\models\StudyCentre;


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

        if (!$user) {
            return $this->failedResponse('ERR004', ['message' => 'Invalid Credentials']);
        }
        
        if(!empty($requestedParams['fcm_id'])) {
            (new UserInstallation())->saveUserInstallation(['userId' => $user->id,'fcmId' => $requestedParams['fcm_id']]);
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId($user->id);

        if (!$userConnectionModel || !$userConnectionModel['study_centre_id']) {
            return $this->failedResponse('ERR004', ['message' => 'Invalid AI user']);
        }

        $studyCenterModel = StudyCentre::findById($userConnectionModel['study_centre_id']);
        // print_r($studyCenterModel);die;

        $coordinatorImage = '';
        if (!empty($studyCenterModel['centre_registration_id'])) {
            $coordinatorImageModel = \common\models\CentreRegistrationDocument::findByCentreRegistrationId($studyCenterModel['centre_registration_id'], [
                'type' => \common\models\CentreRegistrationDocument::TYPE_CENTRE_COORDINATOR_PHOTO
            ]);
            print_r($coordinatorImageModel);
            if (is_array($coordinatorImageModel)) {
                $mediaId = $coordinatorImageModel['media_id'] ?? '';
                if ($mediaId) {
                    $mediaModel = \common\models\Media::findById($mediaId);
                    if (is_array($mediaModel)) {
                        $coordinatorImage = $mediaModel['cdn_path'] ?? '';
                        if ($coordinatorImage) {
                            $coordinatorImage = Yii::$app->amazons3->getPrivateMediaUrl($coordinatorImage);
                        }
                    }
                }
            }
        }

        if ($user) {
            return $this->successReponse($this->statusCode, [
                'authToken' => $user->auth_key,
                "ai_code" => $studyCenterModel['code'],
                "name" => $studyCenterModel['name'],
                "type" =>  StudyCentre::getCategoryCode()[$studyCenterModel['category']],
                "lattitude" => $studyCenterModel['latitude'] ?? null,
                "longitude" => $studyCenterModel['latitude'] ?? null,
                "pincode" => $studyCenterModel['pincode'] ?? null,
                "coordinator_details" => [
                    "name" => $studyCenterModel['coordinator_name'],
                    "photo" => $coordinatorImage
                ]
            ],
                'Login successfully'
            );
        }

        return $this->failedResponse('ERR217');
    }    
}
