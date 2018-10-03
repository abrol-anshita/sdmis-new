<?php

namespace api\controllers\service\v1;

/**
 * Description of AuthController
 *
 * @author Pawan Kumar
 */
class AuthController extends \api\controllers\service\base\BaseApiController
{

    public function actionIndex()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['token'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Invalid Token.']]);
        }

        if (empty($postParams['mobile'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['mobile' => 'Invalid Mobile Number.']]);
        }

        if (empty($postParams['examCenterCode'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['mobile' => 'Invalid Exam Center Code.']]);
        }

        if (empty($postParams['firstname'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['mobile' => 'Firstname can not be empty.']]);
        }

        try {

            $userPostArr = unserialize(base64_decode($postParams['token']));
            if (empty($userPostArr['guid']) || empty($userPostArr['token'])) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Invalid Token.']]);
            }

            $userModel = \common\models\User::findByGuid($userPostArr['guid']);
            if (empty($userModel)) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Invalid Token.']]);
            }

            $accessToken = Yii::$app->getSecurity()->encryptByKey($userPostArr['token'], $userModel['auth_key']);
            if ($userModel['access_token'] !== $accessToken) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Invalid Token.']]);
            }

            $userConnectionModel = \common\models\UserConnection::findByUserId($userModel['id']);
            if (empty($userConnectionModel) || empty($userConnectionModel['public_exam_center_code'])) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Invalid Exam center.']]);
            }

            // Check Exam Center Code Belog to sub exam center
            $publicSubExamCenterModel = \common\models\PublicSubExamCenter::findByCode($postParams['examCenterCode']);
            if (empty($publicSubExamCenterModel)) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['examCenterCode' => 'Invalid Exam center Details.']]);
            }

            // Add User Information To Public exam center faculty table
//            $model = \common\models\PublicExamCenterF::findByExamCenterCode($postParams['examCenterCode'], ['mobile' =>  $postParams['mobile']]);
//            if($model !== NULL) {
//                //Update Information
//            }
            
        }
        catch (\Exception $ex) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Internal Server Error.']]);
        }
    }

}
