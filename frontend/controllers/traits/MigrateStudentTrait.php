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
        if (!in_array($this->_studentModel->application_status, [
                    Student::APPLICATION_STATUS_APPROVED,
                    Student::APPLICATION_STATUS_PROVISIONAL_APPROVED])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action');
        }
        if (!empty($this->_studentModel->is_result)) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action');
        }
        $transaction = Yii::$app->db->beginTransaction();
        try{
            
            $transaction->commit();
            
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        print"<pre>";
        var_dump($this->_studentModel);
        die;
    }

}
