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
    
    public function actionAddPublicExamCenterUser()
    {
        $successCount = 0;
        $publicExamCenters = \common\models\PublicExamCenter::find()->select('code')->asArray()->all();
        foreach($publicExamCenters as $key => $examCenter){
            $userConnectionExist = \common\models\UserConnection::find()
                    ->where(['public_exam_center_code' => $examCenter['code']])
                    ->asArray()
                    ->one();
            if(!empty($userConnectionExist)){
                continue;
            }
            
            $model = new \frontend\modules\admin\models\UserForm;
            $model->username = $examCenter['code'];
            $model->firstname = 'Exam Center';
            $model->lastname = 'N/A';
            $model->email = "exam{$key}@exam.com";
            $model->status = \common\models\caching\ModelCache::IS_ACTIVE_YES;
            
            $examOriginal = (new \yii\db\Query())
                ->select(['cent_login', 'password'])
                ->from('center_original')
                ->where(['cent_login' => $examCenter['code']])
                ->one();
            
            if(!empty($examOriginal)){
                $model->password = $examOriginal['password'];
            }else{
                $model->password = $examCenterCode.'@2018';
            }
            
            $model->verifypassword = $model->password;
            $model->role_id = \common\models\Role::ROLE_PUBLIC_EXAM_CENTER;
            $model->public_exam_center_code = $examCenter['code'];
            
            if($model->validate() && $model->save()){
                $successCount++;
            }
        }
        echo "{$successCount} public exam center users added";
        exit();
    }

}


