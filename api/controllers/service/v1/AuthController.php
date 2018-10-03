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
        if (!isset($postParams['token']) || empty($postParams['token'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Invalid Token.']]);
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
            
        }
        catch (\Exception $ex) {
           return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Internal Server Error.']]); 
        }
    }

}
