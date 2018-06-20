<?php

namespace frontend\controllers;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
 */
class HomeController extends AppController
{
    public function actionIndex()
    {
        return $this->render('index');
    }
    
    public function actionFirst()
    {
        return $this->render('first');
    }
    
    public function actionSecond()
    {
        return $this->render('second');
    }
    
     public function actionThird()
    {
        return $this->render('third');
    }
    public function actionError()
    {
        return $this->render('error');
    }
    public function actionAdmission()
    {
        return $this->render('admission');
    }
}
