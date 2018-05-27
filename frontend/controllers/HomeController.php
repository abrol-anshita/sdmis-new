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
}
