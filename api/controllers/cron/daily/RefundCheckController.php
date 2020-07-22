<?php

namespace api\controllers\cron\daily;


/**
 * Description of RefundCheckController
 *
 * @author Nitish
 */
class RefundCheckController extends \api\controllers\cron\CronController
{
    public function actionIndex()
    {
        (new \common\models\TransactionRefund)->createCheckRefundStatus();
        return "success";
    }
}
