<?php

namespace ai\controllers;

use Yii;

/**
 * Description of AdminController
 *
 * @author Pawan kumar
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

}
