<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\StudentExamAttendance;
use common\models\StudentExamAttendanceForm;

/**
 * Description of StudentController
 *
 * @author Nitish Mallick
 */
class StudentController extends \api\controllers\service\base\BaseApiController
{
    
    public function actionSyncAttendance()
    {
        $postParams = Yii::$app->request->post('Student');
        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Please post student data']);
        }
        
        $model = new StudentExamAttendanceForm;
        if($model->save($postParams, true)){
            return $this->outputResponse($this->statusCode, [], [
                'message' => 'Data sync successful'
            ]);
        }
        
        return $this->outputResponse($this->internalServerError, [
            'message' => 'Oops! Something went wrong while saving the data'
        ]);
    }
   
}
