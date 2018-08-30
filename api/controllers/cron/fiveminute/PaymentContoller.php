<?php

namespace api\controllers\cron\fiveminute;

use Yii;
/**
 * Description of PaymentContoller
 *
 * @author Pawan Kumar
 */
class PaymentContoller extends CronController
{

    public function actionIndex()
    {
        (new \common\models\Transaction)->createSchedulerJob(\common\models\Transaction::TYPE_PAYU);
        return "SUCCESS";
    }

}
