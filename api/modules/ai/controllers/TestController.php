<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace api\modules\eaccr\controllers;

use Yii;

/**
 * Description of TestController
 *
 * @author Pawan Kumar
 */
class TestController extends BaseApiController
{ 
    public function actionIndex()
    {
        echo "ping Stated"; die;
    }
}
