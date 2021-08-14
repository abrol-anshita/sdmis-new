<?php
namespace api\modules\v1\controllers;

use common\models\caching\ModelCache;
use components\exceptions\AppException;
use api\modules\v1\models\LoginForm;
use Yii;
use yii\helpers\ArrayHelper;
class AuthController extends BaseApiController
{

    /**
     * @author Ravi Sikarwar <insphere.ravi@gmail.com>author
     * @desciption : Login service for user 
     */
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
            return $this->outputResponse($this->internalServerError, [], ['message' => \components\Helper::convertModelErrorsToString($model->getErrors())], \components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        if($student){
            $stream = \common\models\Stream::getStreamName($student->stream_code);
            
            return $this->outputResponse($this->statusCode, [], [
                    'authToken' => $student->auth_key,
                    'name' => $student->name,
                    'reference_no' => $student->reference_no,
                    'enrollment_no' =>$student->enrollment_no,
                    'email' => $student->email,
                    'mobile' => $student->mobile,
                    'stream' => $stream,
                    'block' => $student->block,
                ], 
                'Login successfully'
            );
        }

        return $this->failedResponse('ERR217');
    }
    
}