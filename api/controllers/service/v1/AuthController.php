<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\caching\ModelCache;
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
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Sorry, You have provided invalid token.']]);
            }

            $userConnectionModel = \common\models\UserConnection::findByUserId($userModel['id']);
            if (empty($userConnectionModel) || empty($userConnectionModel['public_exam_center_code'])) {
                return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Sorry, You are provided invalid exam center.']]);
            }

            if ($userConnectionModel['public_exam_center_code'] !== $postParams['examCenterCode']) {
                // Check Exam Center Code Belong to sub exam center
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
            
            $dataParams = [
                'public_exam_center_code' => $postParams['examCenterCode'],
                'mobile_no' => $postParams['mobile'],
                'firstname' => $postParams['firstname']
            ];
            if(!empty($postParams['lastname'])){
                $dataParams['lastname'] = $postParams['lastname'];
            }
            if ($model == NULL) {
                $model = new \common\models\PublicExamCenterFaculty;
                $model->isNewRecord = TRUE;
            }
            $PublicExamCenterFacultyModel = $model->saveData($dataParams);
            return $this->outputResponse($this->statusCode, [], [
                        'authToken' => $PublicExamCenterFacultyModel->auth_token
            ]);
            
        }
        catch (\Exception $ex) {
            return $this->outputResponse(['status' => $this->badRequest, 'errors' => ['token' => 'Internal Server Error.']]);
        }
    }

}
