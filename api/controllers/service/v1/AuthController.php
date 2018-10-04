<?php

namespace api\controllers\service\v1;

/**
 * Description of AuthController
 *
 * @author Pawan Kumar
 */
class AuthController extends \api\controllers\service\base\BaseApiController
{
    protected $authentication = FALSE;

    public function actionIndex()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['token'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Invalid Qr code token.']]);
        }

        if (empty($postParams['mobile'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['mobile' => 'Invalid Mobile Number.']]);
        }

        if (empty($postParams['examCenterCode'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['examCenterCode' => 'Invalid Exam Center Code.']]);
        }

        if (empty($postParams['firstname'])) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['firstname' => 'Firstname can not be empty.']]);
        }

        try {

            $userModel = \common\models\User::findIdentityByAccessToken($postParams['token']);
            if (empty($userModel)) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Sorry, You are provided invalid token.']]);
            }

            $userConnectionModel = \common\models\UserConnection::findByUserId($userModel['id']);
            if (empty($userConnectionModel) || empty($userConnectionModel['public_exam_center_code'])) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Sorry, You are provided invalid exam center.']]);
            }

            if ($userConnectionModel['public_exam_center_code'] !== $postParams['examCenterCode']) {
                // Check Exam Center Code Belog to sub exam center
                $publicSubExamCenterModel = \common\models\PublicSubExamCenter::findByCode($postParams['examCenterCode']);
                if (empty($publicSubExamCenterModel)) {
                    return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['examCenterCode' => 'Invalid Exam center Details.']]);
                }
            }

            // Add User Information To Public exam center faculty table
            $model = \common\models\PublicExamCenterFaculty::findByExamCenterCode($postParams['examCenterCode'], [
                        'mobileNo' => $postParams['mobile'],
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model == NULL) {
                $dataParams = [
                    'public_exam_center_code' => $postParams['examCenterCode']
                ];
                $model = (new \common\models\PublicExamCenterFaculty)->saveData($dataParams);
                return $this->outputResponse($this->statusCode, [], [
                            'authToken' => $model->auth_token
                ]);
            }
            else {
                
            }
        }
        catch (\Exception $ex) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Internal Server Error.']]);
        }
    }

}
