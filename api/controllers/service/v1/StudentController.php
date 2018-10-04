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
        if ($model->save($postParams, true)) {
            return $this->outputResponse($this->statusCode, $model->errors, [
                        'message' => 'Data sync successfuly.'
            ]);
        }

        return $this->outputResponse($this->internalServerError, !empty($model->errors) ? $model->errors : [
                    'message' => 'Sorry, attendance  can not be updated please try again.'
        ]);
    }

}
