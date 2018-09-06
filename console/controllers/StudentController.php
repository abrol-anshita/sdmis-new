<?php

namespace console\controllers;

use Yii;
/**
 * Description of StudentController
 *
 * @author Pawan
 */
class StudentController extends \yii\console\Controller
{
  
    public function actionJob()
    {
       $data =  (new \common\models\Transaction)->processScheduler([458985, 458984], 'UBI');
       var_dump($data); die;
    }

}
