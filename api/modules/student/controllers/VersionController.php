<?php
namespace api\modules\student\controllers;

use common\models\MstConfiguration;
// use common\models\UserInstallation;
use Yii;

class VersionController extends BaseApiController
{
    // public function beforeAction($action)
    // {
    //     return parent::beforeAction($action);
    // }
    protected $userAuth = FALSE;
    public function actionPlatformVersion()
    {
        $data = Yii::$app->request->post();
        // print_r($data);die;
        if (empty($data['platform'])) {
            return $this->failedResponse($this->error_code2, 'Sorry, Platform cannot be Empty');
        }

        $platform = $data['platform'];
        $version = MstConfiguration::getDeviceVersion($platform);
        if (empty($version)) {
            return $this->failedResponse($this->error_code3, 'Sorry, We are unable to recognize the device type.');
        }

        // if(!empty($data['fcm_id'])) {
        //     (new UserInstallation())->saveUserInstallation(['fcmId' => $data['fcm_id']]);
        // }

        return $this->successReponse($this->statusCode, [
            "currentVersion" => $version,
            "hasUnderMaintainance" => 0,
            "message" => null,
        ]);

    }

}
