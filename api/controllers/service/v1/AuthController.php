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
    protected $encryption = TRUE;

    public function actionIndex()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams['token'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Invalid Qr code token.']);
        }

        if (empty($postParams['imei'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Invalid IMEI Number.']);
        }

        if (empty($postParams['examCenterCode'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Invalid Exam Center Code.']);
        }

        if (empty($postParams['firstname'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Firstname can not be empty.']);
        }
        
        if (empty($postParams['email'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Email Id can not be empty.']);
        }

        try {

            $userModel = \common\models\User::findIdentityByAccessToken($postParams['token']);
            if (empty($userModel)) {
                return $this->failedResponse($this->badRequest, ['message' => 'Sorry, You have provided invalid token.']);
            }

            $userConnectionModel = \common\models\UserConnection::findByUserId($userModel['id']);
            if (empty($userConnectionModel) || empty($userConnectionModel['public_exam_center_code'])) {
                return $this->failedResponse($this->badRequest, ['message' => 'Sorry, You are provided invalid exam center.']);
            }

            if ($userConnectionModel['public_exam_center_code'] !== $postParams['examCenterCode']) {
                // Check Exam Center Code Belong to sub exam center
                $publicSubExamCenterModel = \common\models\PublicSubExamCenter::findByCode($postParams['examCenterCode']);
                if (empty($publicSubExamCenterModel)) {
                    return $this->outputResponse($this->badRequest,['message' => 'Invalid Exam center Details.']);
                }
            }
            
            // Add User Information To Public exam center faculty table
            $model = \common\models\PublicExamCenterFaculty::findByExamCenterCode($postParams['examCenterCode'], [
                        'imeiNo' => $postParams['imei'],
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $dataParams = [
                'public_exam_center_code' => $postParams['examCenterCode'],
                'imei' => $postParams['imei'],
                'firstname' => $postParams['firstname'],
                'email' => $postParams['email']
            ];
            if(!empty($postParams['lastname'])){
                $dataParams['lastname'] = $postParams['lastname'];
            }
            if ($model == NULL) {
                $model = new \common\models\PublicExamCenterFaculty;
                $model->isNewRecord = TRUE;
            }
            $PublicExamCenterFacultyModel = $model->saveData($dataParams);
            return $this->successResponse($this->statusCode, [], [
                        'token' => $PublicExamCenterFacultyModel->auth_token,
                        'login_time' => $PublicExamCenterFacultyModel->login_time,
                        'expiration_time' => $PublicExamCenterFacultyModel->auth_token_expiry_at,
            ]);
            
        }
        catch (\Exception $ex) {
            return $this->failedResponse($this->badRequest, ['message' => 'Internal Server Error.']);
        }
    }
    
    public function actionOndemand()
    {
        $postParams = Yii::$app->request->post();
        
        if (empty($postParams['token'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Invalid Qr code token.']);
        }

//        if (empty($postParams['imei'])) {
//            return $this->outputResponse($this->badRequest, ['message' => 'Invalid IMEI Number.']);
//        }

        if (empty($postParams['examCenterCode'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Invalid Exam Center Code.']);
        }

        if (empty($postParams['firstname'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Firstname can not be empty.']);
        }
        
        if (empty($postParams['email'])) {
            return $this->failedResponse($this->badRequest, ['message' => 'Email Id can not be empty.']);
        }

        try {

            $userModel = \common\models\User::findIdentityByAccessToken($postParams['token']);
            if (empty($userModel)) {
                return $this->failedResponse($this->badRequest, ['message' => 'Sorry, You have provided invalid token.']);
            }

            $userConnectionModel = \common\models\UserConnection::findByUserId($userModel['id']);
            if (empty($userConnectionModel) || empty($userConnectionModel['exam_center_code'])) {
                return $this->failedResponse($this->badRequest, ['message' => 'Sorry, You are provided invalid exam center.']);
            }

            if ($userConnectionModel['exam_center_code'] !== $postParams['examCenterCode']) {
                // Check Exam Center Code Belong to sub exam center
                $examCenterModel = \common\models\ExamCenter::findByCode($postParams['examCenterCode']);
                if (empty($examCenterModel)) {
                    return $this->failedResponse($this->badRequest,['message' => 'Invalid Exam center Details.']);
                }
            }
            
            // Add User Information To Public exam center faculty table
            $model = \common\models\PublicExamCenterFaculty::findByExamCenterCode($postParams['examCenterCode'], [
                     //   'imeiNo' => $postParams['imei'],
                        'email' => $postParams['email'],
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $dataParams = [
                'public_exam_center_code' => $postParams['examCenterCode'],
               // 'imei' => $postParams['imei'],
                'firstname' => $postParams['firstname'],
                'email' => $postParams['email']
            ];
            if(!empty($postParams['lastname'])){
                $dataParams['lastname'] = $postParams['lastname'];
            }
            if ($model == NULL) {
                $model = new \common\models\PublicExamCenterFaculty;
                $model->isNewRecord = TRUE;
            }
            $PublicExamCenterFacultyModel = $model->saveData($dataParams);
            return $this->successResponse($this->statusCode, [], [
                        'token' => $PublicExamCenterFacultyModel->auth_token,
                        'login_time' => $PublicExamCenterFacultyModel->login_time,
                        'expiration_time' => $PublicExamCenterFacultyModel->auth_token_expiry_at,
            ]);
        }
        catch (\Exception $ex) {
            return $this->failedResponse($this->badRequest, ['message' => 'Internal Server Error.']);
        }
        
    }
}
