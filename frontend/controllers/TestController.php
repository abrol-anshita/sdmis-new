<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\controllers;

use Yii;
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
        $query = "SELECT id, mobile_no FROM student WHERE password_hash IS NULL LIMIT 200";
        $studentModel = Yii::$app->db->createCommand($query)->queryAll();

        $counter = 1;
        if ($studentModel !== NULL) {
            foreach ($studentModel as $student) {
                $records = [
                    'password_hash' => \Yii::$app->security->generatePasswordHash($student['mobile_no']),
                    'auth_key' => \Yii::$app->security->generateRandomString(),
                    'api_auth_token' => \Yii::$app->security->generateRandomString(),
                ];
                \common\models\Student::updateAll($records, 'id=:id', [':id' => $student['id']]);
            }
            $counter++;
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return [
            'success' => $counter,
        ];
    }

    public function actionPrint()
    {
        print_r(\Yii::$app->user->identity); die;
    }

}
