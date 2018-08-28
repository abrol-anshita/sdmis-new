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
                ->andWhere('reference_no IS NULL')
                ->andWhere('regional_code is NOT NULL')
//                ->andWhere(['>', 'id', 436482])
//                ->orderBy(['stream_code' => SORT_ASC])
                ->asArray()->all();
//        var_dump($students->createCommand()->getRawSql());die;
//        var_dump(count($students));die;
        foreach ($students as $value) {
            Student::generateReferenceNumber($value['id']);
        }
    }
    
    public function actionGenerateSingleReferenceNo($id)
    {
        $student = Student::find()
                ->select('id')
                ->where(['pay_status' => 1, 'existing_learner' => 0, 'id' => $id])
                ->andWhere('regional_code is NOT NULL')
                ->andWhere('reference_no IS NULL')->asArray()->one();
        var_dump(count($student));die;
        if(!empty($student['id'])) {
            Student::generateReferenceNumber($student['id']);
        }
    }
    
    public function actionCopyCountryName()
    {
        $district = \common\models\location\District::find()->all();
//        var_dump(count($district));
        foreach ($district as $key => $value) {
//            var_dump($value, $value->country_code);die;
            if(empty($value->country_code)){
                $countryCode = substr($value->state_code, 0, 2);
                if($countryCode == '91'){
                    $value->country_code = (int)$countryCode;
//                    if($value->validate()){
//                        var_dump($value);die;
//                    }else{
//                        var_dump($value->getErrors());die;
//                    }
                    $value->save();
                }
//                var_dump($countryCode);die;
            }//die('here');
        }
    }

}


