<?php

namespace frontend\controllers\traits;

use Yii;
use frontend\models\RegistrationForm;
use common\models\Student;
use common\models\Stream;
use common\models\OtpLogs;
use yii\helpers\ArrayHelper;
use common\models\BlockDate;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\ExamBlockDate;

/**
 * Trait contains all the functions to migrate student from 10th to 12th.
 * 
 * @author Nitish mallick
 */
trait MigrateStudentTrait
{

    public function actionMigrateStudent()
    {
        if($this->_studentModel->course_code != \common\models\Course::SECONDARY){
            throw new \components\exceptions\AppException('You are not allowed to perform this action. You are already registered in Senior Secondary');
        }
        if (!in_array($this->_studentModel->application_status, [
                    Student::APPLICATION_STATUS_APPROVED,
                    Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action. Your application is not approved');
        }
        if (!in_array($this->_studentModel->is_result, [
                    Student::IS_RESULT_PASS,
                    Student::IS_RESULT_ATTEMPTED,
                    Student::IS_RESULT_PASS_ATTEMPTED,
                ])) {
            throw new \components\exceptions\AppException('Your are not allowed to perform this action. Your result status is not passed.');
        }
        $transaction = Yii::$app->db->beginTransaction();
        try {

            $transaction->commit();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

}
