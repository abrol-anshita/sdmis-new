<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\Student;

/**
 * Description of ScriptController
 *
 * @author Nitish Mallick
 */
class ScriptController extends \api\controllers\service\base\BaseApiController
{

    protected $authentication = FALSE;

    public function actionGenerateReferenceNo()
    {
        $students = Student::find()
                        ->select('id')
                        ->where(['pay_status' => 1, 'existing_learner' => 0])
                        ->andWhere('reference_no IS NULL')
                        ->andWhere('regional_code is NOT NULL')
                        ->asArray()->all();
        foreach ($students as $value) {
            Student::generateReferenceNumber($value['id']);
        }

        return $this->outputResponse($this->statusCode, $model->errors, [
                    'message' => 'Student Reference No generated successfully.'
        ]);
    }

    public function actionGetStudentPhoto()
    {
        $student = Yii::$app->request->post();
        if (empty($student['enrollment_no'])) {
            return $this->outputResponse($this->badRequest, ['message' => 'Enrollment No can not be empty']);
        }
        $enrollmentNos = explode(',', $student['enrollment_no']);
        $list = [];
        foreach ($enrollmentNos as $key => $enrollmentNo) {
            $enrollmentNo = trim($enrollmentNo);    
            $studentPhoto = \frontend\models\HallTicketForm::findStudentPhoto($enrollmentNo);
            if(empty($studentPhoto)){
                $studentModel = \common\models\Student::findByEnrollment($enrollmentNo);
                if (!empty($studentModel)) {
                    if ($studentModel['course_code'] == \common\models\Course::SECONDARY) {
                        $studentPhoto = Yii::$app->params['existing_learner.s3.uri'] . Yii::$app->params['existing_learner.s3.sec_photo'] . '/' . strtolower($enrollmentNo) . '.jpg';
                    }
                    else {
                        $studentPhoto = Yii::$app->params['existing_learner.s3.uri'] . Yii::$app->params['existing_learner.s3.sr_sec_photo'] . '/' . strtolower($enrollmentNo) . '.jpg';
                    }
                }else{
                    $existingStudentModel = \common\models\ExistingStudent::findByEnrollmentNo($enrollmentNo);
                    if (!empty($existingStudentModel)) {
                        if ($existingStudentModel['COURSE'] == \common\models\ExistingStudent::SECONDARY) {
                            $studentPhoto = Yii::$app->params['existing_learner.s3.uri'] . Yii::$app->params['existing_learner.s3.sec_photo'] . '/' . strtolower($enrollmentNo) . '.jpg';
                        }
                        else {
                            $studentPhoto = Yii::$app->params['existing_learner.s3.uri'] . Yii::$app->params['existing_learner.s3.sr_sec_photo'] . '/' . strtolower($enrollmentNo) . '.jpg';
                        }
                    }
                }
            }
            $list[$enrollmentNo] = $studentPhoto;
        }
        return $this->outputResponse($this->statusCode, [], [
                    'photo' => count($enrollmentNos) == 1 ? $list[$enrollmentNos[0]] : $list
        ]);
    }
    
}
