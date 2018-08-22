<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace console\controllers;

use Yii;
use common\models\Student;
/**
 * Description of ScriptController
 *
 * @author Nitish Mallick
 */
class ScriptController extends \yii\console\Controller
{
    public function actionGenerateReferenceNo()
    {
        $students = Student::find()
                ->select('id')
                ->where(['pay_status' => 1, 'existing_learner' => 0])
                ->andWhere('regional_code is NOT NULL')
                ->andWhere('reference_no IS NULL')->asArray()->all();
//        var_dump(count($students));die;
        foreach ($students as $value) {
            Student::generateReferenceNumber($value['id']);
        }
    }

}


