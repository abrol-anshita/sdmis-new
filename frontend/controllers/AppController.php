<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\controllers;

use Yii;
/**
 * Description of AppController
 *
 * @author Pawan
 */
class AppController extends \yii\web\Controller
{
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }
    
    public function setSuccessMessage($message)
    {
        Yii::$app->session->setFlash('success', $message);
    }

    public function setErrorMessage($message)
    {
        Yii::$app->session->setFlash('error', $message);
    }
    
    public function actionImportStudent()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $studentModel = \common\models\Student::find()
                ->where('password_hash IS NULL')
                ->limit(10000)
                ->all();
        if ($studentModel !== NULL) {
            foreach ($studentModel as $student) {
                $student->generateAuthKey();
                $student->api_auth_token = \Yii::$app->security->generateRandomString();
                $student->setPassword($student->mobile_no);
                $student->save();
            }
        }
        echo 'done'; die;
    }
    public function actionImportStudent1()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $studentModel = \common\models\Student::find()
                ->where('password_hash IS NULL')
                ->limit(5000)
                ->all();
        if ($studentModel !== NULL) {
            foreach ($studentModel as $student) {
                $student->generateAuthKey();
                $student->api_auth_token = \Yii::$app->security->generateRandomString();
                $student->setPassword($student->mobile_no);
                $student->save();
            }
        }
        echo 'done'; die;
    }

}
