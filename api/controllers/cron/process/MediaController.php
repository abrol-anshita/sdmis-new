<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace api\controllers\cron\process;

/**
 * Description of MediaController
 *
 * @author Pawan Kumar
 */
class MediaController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
         (new \common\models\MediaProcess)->createSchedulerJob();
        return "SUCCESS";

    }

}
