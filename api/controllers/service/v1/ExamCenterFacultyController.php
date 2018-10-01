<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\ExamCenterFaculty;
use common\models\caching\ModelCache;
use components\Helper;

/**
 * Description of ExamCenterFacultyController
 *
 * @author Nitish Mallick
 */
class ExamCenterFacultyController extends \api\controllers\service\base\BaseApiController
{
    /**
     * 
     * @return type
     */
    public function actionLogin()
    {
        if(Yii::$app->request->isPost){
            $postData = Yii::$app->request->post();
            if(empty($postData)){
                return $this->outputResponse($this->badRequest, [
                    'Please submit valid exam center faculty details'
                ]);
            }
            $model = ExamCenterFaculty::findByExamCenterCode($postData['exam_center_code'], [
                'mobileNo' => $postData['mobile_no'],
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if(empty($model)){
                $model = new ExamCenterFaculty();
                $model->isNewRecord = true;
            }
            $model->attributes = $postData;
            if($model->validate()){
                $result = $model->saveData();
                if(empty($result)){
                    return $this->outputResponse($this->badRequest, [
                        'Something went wrong while saving the data'
                    ]);
                }
                return $this->outputResponse($this->statusCode, [], $result);
            }else{
                return $this->outputResponse($this->badRequest, $model->getErrors());
            }
        }
    }
    
    /**
     * 
     * @return type
     */
    public function actionValidateToken()
    {
        if(Yii::$app->request->isPost){
            $postData = Yii::$app->request->post();
            if(empty($postData)){
                return $this->outputResponse($this->badRequest, [
                    'Please submit valid exam center faculty details'
                ]);
            }
            $model = ExamCenterFaculty::findByAuthToken($postData['auth_token']);
            if(empty($model)){
                return $this->outputResponse($this->badRequest, [
                    'is_valid' => false
                ]);
            }
            return $this->outputResponse($this->statusCode, [], [
                'is_valid' => ExamCenterFaculty::isTokenValid($model['auth_token'])
            ]);
        }
    }
}
