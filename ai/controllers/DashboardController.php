<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace ai\controllers;

use Yii;

/**
 * Description of DashboardController
 *
 * @author Amit Handa
 */
class DashboardController extends AppController
{
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        
        return $this->render('index');
    }

}
