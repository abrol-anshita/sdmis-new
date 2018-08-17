<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\controllers;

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
        $name = (\Yii::$app->user->isGuest) ? 'Not Connected' : 'Connected';

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return [
            'success' => 1,
            'name' => $name
        ];
    }
    
    public function actionPrint()
    {
        print_r(\Yii::$app->user->identity); die;
    }

}
