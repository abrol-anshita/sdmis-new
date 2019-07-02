<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

/**
 * Description of UploadResultController
 *
 * @author Pawan Kumar
 */
class UploadResultController extends AdminController
{
      protected $adminLayout = true;

      
    public function actionIndex()
    {
        return $this->render('index');
    }
}
