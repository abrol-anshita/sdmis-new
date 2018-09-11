<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\Student;
/**
 * Description of StudentController
 *
 * @author Nitish Mallick
 */
class ScriptController extends \frontend\modules\admin\controllers\AdminController
{
    
    public function actionGenerateReferenceNo()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $count = 0;
        $students = Student::find()
                ->select('id')
                ->where(['pay_status' => 1, 'existing_learner' => 0])
                ->andWhere('reference_no IS NULL')
                ->andWhere('regional_code is NOT NULL')
                ->asArray()->all();
        foreach ($students as $value) {
            Student::generateReferenceNumber($value['id']);
            $count++;
        }
        echo 'Reference No Generated for -'.$count;
        exit;
    }
}
