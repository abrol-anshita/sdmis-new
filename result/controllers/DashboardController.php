<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

/**
 * Description of DashboardController
 *
 * @author Pawan Kumar
 */
class DashboardController extends AdminController
{

    public function actionIndex()
    {(new \result\models\ResultBasket)->createSchedulerJob();
        return $this->render('index');
    }

}
