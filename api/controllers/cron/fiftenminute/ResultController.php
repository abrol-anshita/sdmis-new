<?php

namespace api\controllers\cron\fiftenminute;

use Yii;

/**
 * Description of ResultController
 *
 * @author Pawan Kumar
 */
class ResultController extends \api\controllers\cron\CronController
{
    public function actionIndex()
    {
        \common\models\ResultBasket::createSchedulerJob();
        return "success";
    }
}
