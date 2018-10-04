<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\StudentExamAttendance;

/**
 * Description of StudentController
 *
 * @author Nitish Mallick
 */
class StudentController extends \api\controllers\service\base\BaseApiController
{
    //put your code here
    public function actionSyncAttendance()
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Please post student data']);
        }
        
        $syncResponse = StudentExamAttendance::UpdateAttendanceData($postParams);
        
        if($syncResponse){
            return $this->outputResponse($this->statusCode, [], [
                'message' => 'Data sync successful'
            ]);
        }
        
        return $this->outputResponse($this->internalServerError, [
            'message' => 'Oops! Something went wrong while saving the data'
        ]);
    }
   
}
