<?php

namespace api\controllers\cron\fiveminute;

use Yii;
use common\models\Transaction;
/**
 * Description of PaymentContoller
 *
 * @author Pawan Kumar
 */
class PaymentController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_UBI);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_IDBI);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_HDFC);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_ICICI);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_CSC);
        return "SUCCESS";
    }
}
