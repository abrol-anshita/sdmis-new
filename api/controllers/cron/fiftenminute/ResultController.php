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
        (new \result\models\ResultBasket)->createSchedulerJob();
        (new \common\models\OndemandAwardMedia)->createSchedulerJob();
        (new \common\models\TransactionRefund)->createSchedulerJob();
        (new \common\models\OtherTransactionRefund)->createSchedulerJob();
        return "success";
    }
}
