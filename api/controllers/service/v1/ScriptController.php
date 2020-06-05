<?php

namespace api\controllers\service\v1;

use Yii;
use common\models\Student;
use common\models\StudentDocument;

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
            $studentModel = Student::findByEnrollment($enrollmentNo);
            if(!empty($studentModel)){
                $studentPhoto = StudentDocument::getStudentPhotoForAttendance($studentModel['id'], [
                    'type' => StudentDocument::PHOTO
                ]);
            }else{
                $studentPhoto = StudentDocument::getExistingStudentPhoto($enrollmentNo);
            }
            $list[$enrollmentNo] = $studentPhoto;
        }
        return $this->outputResponse($this->statusCode, [], [
                    'photo' => count($enrollmentNos) == 1 ? $list[$enrollmentNos[0]] : $list
        ]);
    }
    
}
