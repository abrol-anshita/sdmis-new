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
    
//    public function beforeAction($action)
//    {
//        $url = Yii::$app->controller->id.'/'.$action->id;
//        if($url !== 'registration/home') {
//            return $this->redirect(\yii\helpers\Url::toRoute('registration/home'));
//        }
//        return parent::beforeAction($action);
//    }

    public function setSuccessMessage($message)
    {
        Yii::$app->session->setFlash('success', $message);
    }

    public function setErrorMessage($message)
    {
        Yii::$app->session->setFlash('error', $message);
    }
}
