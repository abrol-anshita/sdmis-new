<?php

namespace api\controllers\cron\fiveminute;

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
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_UBI);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_IDBI);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_HDFC);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_ICICI);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_CSC);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_BOI);
        (new Transaction)->createSchedulerJob(Transaction::PAYMENT_TYPE_CCAVENUE);
        (new Transaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_IHDFC);
        (new Transaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_SYNDICATE);
        
        (new BulkTransaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_UBI);
        (new BulkTransaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_IDBI);
        (new BulkTransaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_HDFC);
        (new BulkTransaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_IHDFC);
        (new BulkTransaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_SYNDICATE);
        (new BulkTransaction)->createSchedulerJob(StudentFee::PAYMENT_MODE_BOI);
        
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_UBI);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_IDBI);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_HDFC);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_ICICI);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_CSC);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_BOI);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_CCAVENUE);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_BOI);
        (new Transaction)->createFailedSchedulerJob(Transaction::PAYMENT_TYPE_CCAVENUE);
        
        (new BulkTransaction)->createFailedSchedulerJob(StudentFee::PAYMENT_MODE_UBI);
        (new BulkTransaction)->createFailedSchedulerJob(StudentFee::PAYMENT_MODE_IDBI);
        (new BulkTransaction)->createFailedSchedulerJob(StudentFee::PAYMENT_MODE_HDFC);
        (new BulkTransaction)->createFailedSchedulerJob(StudentFee::PAYMENT_MODE_IHDFC);
        (new BulkTransaction)->createFailedSchedulerJob(StudentFee::PAYMENT_MODE_SYNDICATE);
        (new BulkTransaction)->createFailedSchedulerJob(StudentFee::PAYMENT_MODE_BOI);
        
        return "SUCCESS";
    }
}
