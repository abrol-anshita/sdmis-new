<?php
namespace api\modules\v1\controllers;

use common\models\caching\ModelCache;
use components\exceptions\AppException;
use api\modules\v1\models\LoginForm;
use Yii;
use yii\helpers\ArrayHelper;

class AuthController extends BaseApiController
{

    public function beforeAction($action) {
        $noAuthenticationActions = [
            'login' 
        ];
        if (in_array($action->id, $noAuthenticationActions)) {
            $this->roleDetails = FALSE;
            $this->basicAuthorization = false;
        }
        return parent::beforeAction($action);
    }
   
    public function actionLogin() {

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
        $student = $model->login();

        if (!$student) {
            return $this->failedResponse($this->internalServerError, [], ['message' => \components\Helper::convertModelErrorsToString($model->getErrors())], \components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        if($student){
            $stream = \common\models\Stream::getStreamName($student->stream_code);
            $studentVideo = \common\models\StudentDocument::findByStudentId($student->id, [
                'selectCols' => ['media_id', 'media.filename','media.filepath', 'media.cdn_path'],
                'type'=> \common\models\StudentDocument::APP_VIDEO,
                'joinMedia' => True]);
            
            return $this->successReponse($this->statusCode,  [
                    'authToken' => $student->auth_key,
                    'name' => $student->name,
                    'reference_no' => $student->reference_no,
                    'enrollment_no' =>$student->enrollment_no,
                    'email' => $student->email,
                    'mobile' => $student->mobile_no,
                    'stream' => $stream,
                    'block' => $student->block_code,
                    'video' => $studentVideo
                ], 
                'Login successfully'
            );
        }

        return $this->failedResponse('ERR217');
    }
    
}