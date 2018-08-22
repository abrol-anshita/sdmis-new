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
//        $students = Student::find()
//                ->select('id')
//                ->where(['pay_status' => 1])
//                ->andWhere('reference_no IS NULL')->asArray()->all();
        
        Student::generateReferenceNumber(436573);
        
    }

}


