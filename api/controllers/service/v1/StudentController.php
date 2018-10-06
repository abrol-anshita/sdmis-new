<?php

namespace api\controllers\service\v1;

use Yii;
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
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
        if($networkCurrentTime < '15:00' ||  $networkCurrentTime > '18:00') {
            return $this->outputResponse($this->badRequest, ['message' => 'Sorry, Currently we are not allow to sync student(s) attendance. Panel allow to sync attendance after 2:30 PM - 7:00 PM ']);
        }
        
        $postParams = Yii::$app->request->post('Student');
        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid student attendance data.']);
        }

        $model = new StudentExamAttendanceForm;
        if ($model->save($postParams, true)) {
            return $this->outputResponse($this->statusCode, $model->errors, [
                        'message' => 'Student attendance synced successfully.'
            ]);
        }

        return $this->outputResponse($this->internalServerError, !empty($model->errors) ? $model->errors : [
                    'message' => 'Sorry, attendance  can not be updated please try again.'
        ]);
    }

}
