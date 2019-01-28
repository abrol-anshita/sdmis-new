<?php

namespace result\controllers;

use Yii;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AdminController
{

    protected $adminLayout = TRUE;

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionPublicExamResult()
    {
        return $this->render('publicexam-result');
    }

    public function actionOnDemandResult()
    {
        return $this->render('ondemand-result');
    }

}
