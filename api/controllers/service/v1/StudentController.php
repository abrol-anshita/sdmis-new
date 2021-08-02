<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\StudentExamAttendanceForm;
use api\models\HallTicketForm;
use common\models\Student;

/**
 * Description of StudentController
 *
 * @author Nitish Mallick
 */
class StudentController extends \api\controllers\service\base\BaseApiController
{
    
    public function actionSyncAttendance()
    {
//        $publicExamFormat = Yii::$app->params['public.exam'];
//        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
//        if (($networkCurrentTime < $publicExamFormat['startTime']['24Format']) || $networkCurrentTime > $publicExamFormat['endTime']['24Format']  ) {
//            return $this->outputResponse($this->badRequest, ['message' => 'Sorry, Currently we are not allow to sync student(s) attendance. Panel allow to sync attendance between ' . $publicExamFormat['startTime']['12Format'] . " - " . $publicExamFormat['endTime']['12Format']]);
//        }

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
    
    public function actionGetData()
    {
        $postParams = Yii::$app->request->post('Student');
        if (empty($postParams) || empty($postParams['enrollmentNo']) || empty($postParams['type'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid enrollment number.']);
        }
        
        $model = new HallTicketForm;
        $model->type = $postParams['type'];
        $model->roll_number = $postParams['enrollmentNo'];
        if ($model->search()) {
            return $this->outputResponse($this->statusCode, $model->errors, $model->data);
        }

        return $this->outputResponse($this->internalServerError, !empty($model->errors) ? $model->errors : [
                    'message' => 'Sorry, Invalid enrollment number or type'
        ]);
    }
    
    public function actionSyncOndemandAttendance()
    {
        $publicExamFormat = Yii::$app->params['public.exam'];
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
        if (($networkCurrentTime < $publicExamFormat['startTime']['24Format']) || $networkCurrentTime > $publicExamFormat['endTime']['24Format']  ) {
            return $this->outputResponse($this->badRequest, ['message' => 'Sorry, Currently we are not allow to sync student(s) attendance. Panel allow to sync attendance between ' . $publicExamFormat['startTime']['12Format'] . " - " . $publicExamFormat['endTime']['12Format']]);
        }

        $postParams = Yii::$app->request->post('Student');
        
        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid student attendance data.']);
        }

        $model = new StudentExamAttendanceForm;
        if ($model->saveOndemand($postParams, true)) {
            return $this->outputResponse($this->statusCode, $model->errors, [
                        'message' => 'Student attendance synced successfully.'
            ]);
        }

        return $this->outputResponse($this->internalServerError, !empty($model->errors) ? $model->errors : [
                    'message' => 'Sorry, attendance  can not be updated please try again.'
        ]);
    }
    
    public function actionGetOndemandData()
    {
        $postParams = Yii::$app->request->post('Student');
        if (empty($postParams) || empty($postParams['enrollmentNo'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid enrollment number.']);
        }
        
        $model = new HallTicketForm;
        $model->roll_number = $postParams['enrollmentNo'];
        if ($model->searchOndemand()) {
            return $this->outputResponse($this->statusCode, $model->errors, $model->data);
        }

        return $this->outputResponse($this->internalServerError, !empty($model->errors) ? $model->errors : [
                    'message' => 'Sorry, Invalid enrollment number or type'
        ]);
    }
    
    public function verifyStudent(){
        $postParams = Yii::$app->request->post();

        if (empty($postParams)) {
            return $this->outputResponse($this->badRequest, ['message' => 'empty parameters.']);
        }
        
        if (empty($postParams['apiAuthToken']) || ($postParams['apiAuthToken'] != Yii::$app->params['apiAuthToken'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid auth token.']);
        }
        
        if (empty($postParams['admissionType'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Admission Type cannot be empty']);
        }

        if (empty($postParams['enrollment_no'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment no / Reference No cannot be empty']);
        }
        $studentModel = Student::findByEnrollOrRef($postParams['code']);
        
        if (empty($studentModel)) {
            return $this->outputResponse($this->badRequest, ['message' => 'Invalid student details']);
        }
        
        return $this->outputResponse($this->statusCode, [], $studentModel);
    }
}
