<?php

namespace api\controllers\cron\daily;

use Yii;
use common\models\Transaction;
use common\models\BulkTransaction;
use common\models\StudentFee;

/**
 * Description of PaymentContoller
 *
 * @author Pawan Kumar
 */
class PaymentController extends \api\controllers\cron\CronController
{

    public function actionIndex()
    {
        (new Transaction)->createFailedSchedulerJobDaily(Transaction::PAYMENT_TYPE_UBI);
        (new Transaction)->createFailedSchedulerJobDaily(Transaction::PAYMENT_TYPE_IDBI);
        (new Transaction)->createFailedSchedulerJobDaily(Transaction::PAYMENT_TYPE_HDFC);
        (new Transaction)->createFailedSchedulerJobDailyOther(Transaction::PAYMENT_TYPE_ICICI);
        (new Transaction)->createFailedSchedulerJobDailyOther(Transaction::PAYMENT_TYPE_CSC);
        
        (new BulkTransaction)->createFailedSchedulerJobDaily(StudentFee::PAYMENT_MODE_UBI);
        (new BulkTransaction)->createFailedSchedulerJobDaily(StudentFee::PAYMENT_MODE_IDBI);
        (new BulkTransaction)->createFailedSchedulerJobDaily(StudentFee::PAYMENT_MODE_HDFC);
        (new BulkTransaction)->createFailedSchedulerJobDailyOther(StudentFee::PAYMENT_MODE_IHDFC);
        (new BulkTransaction)->createFailedSchedulerJobDailyOther(StudentFee::PAYMENT_MODE_SYNDICATE);
        
        return "SUCCESS";
    }
}
