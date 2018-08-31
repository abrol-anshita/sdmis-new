<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\controllers;

use Yii;
use common\models\Student;
/**
 * Description of TestController
 *
 * @author Pawan
 */
class TestController extends \yii\web\Controller
{
   public function actionTest()
   {
      return $this->render('test'); 
   }
   
    public function actionConnection()
    {
//        $query = "SELECT id, mobile_no, is_processed FROM student WHERE is_processed = 0 AND password_hash IS NULL LIMIT 100";
//        $studentModel = Yii::$app->db->createCommand($query)->queryAll();
//
//        $counter = 0;
//        $idsArr = $studentArr = [];
//        if ($studentModel !== NULL) {
//            foreach ($studentModel as $student) {
//                if ($student['is_processed'] > 0) {
//                    continue;
//                }
//                $idsArr[] = $student['id'];
//                $studentArr[] = [
//                    'id' => $student['id'],
//                    'password_hash' => \Yii::$app->security->generatePasswordHash($student['mobile_no']),
//                ];
//            }
//        }
//
//        if (!empty($idsArr)) {
//            $update = "UPDATE student SET is_processed = 2 WHERE id IN(" . implode(',', $idsArr) . ")";
//            \Yii::$app->db->createCommand($update)->execute();
//
//            foreach ($studentArr as $data) {
//                $id = $data['id'];
//                $password_hash = $data['password_hash'];
//                $auth_key = $api_auth_token = \Yii::$app->security->generateRandomString();
//                $dd = "UPDATE student SET password_hash = '$password_hash', auth_key='$auth_key', api_auth_token ='$api_auth_token', is_processed = 1 WHERE id = $id";
//                \Yii::$app->db->createCommand($dd)->execute();
//                $counter++;
//            }
//        }
//
//



        /**
         *      $id = $student['id'];
                $password_hash = \Yii::$app->security->generatePasswordHash($student['mobile_no']);
                $auth_key = $api_auth_token = \Yii::$app->security->generateRandomString();
                $dd = "UPDATE student SET password_hash = '$password_hash', auth_key='$auth_key', api_auth_token ='$api_auth_token' WHERE id = $id";
                \Yii::$app->db->createCommand($dd)->execute();
                $counter++;
         */

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return [
            'success' => 1,
           // 'name' =>  $counter
        ];
    }

    public function actionPrint()
    {
        print_r(\Yii::$app->user->identity); die;
    }
    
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
    }

}
