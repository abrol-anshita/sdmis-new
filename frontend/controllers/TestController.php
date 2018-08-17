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
        $query = "SELECT id, mobile_no FROM student WHERE password_hash IS NULL LIMIT 10";
        $studentModel = Yii::$app->remotedb->createCommand($query)->queryAll();

        $counter = 1;

        if ($studentModel !== NULL) {
            foreach ($studentModel as $student) {
                $id = $student['id'];
                $password_hash = \Yii::$app->security->generatePasswordHash($student['mobile_no']);
                $auth_key = $api_auth_token = \Yii::$app->security->generateRandomString();
                $dd = "UPDATE student SET password_hash = '$password_hash', auth_key='$auth_key', api_auth_token ='$api_auth_token' WHERE id = $id";
                \Yii::$app->remotedb->createCommand($dd)->execute();
                $counter++;
            }
           
        }

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return [
            'success' => 1,
            'name' =>  $counter
        ];
    }

    public function actionPrint()
    {
        print_r(\Yii::$app->user->identity); die;
    }

}
