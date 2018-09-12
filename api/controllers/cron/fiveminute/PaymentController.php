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

        //Update Transaction Gateway Id
        $transactionModel = Transaction::find()
                ->where(['IN', 'status', [
                    Transaction::TYPE_STATUS_PAID,
                    Transaction::TYPE_STATUS_FAILED
                ]])
                ->andWhere(['IN', 'transaction.type', ['UBI', 'HDFC', 'IDBI']])
                ->andWhere('gateway_id IS NULL')
                ->limit(1000)
                ->all();

        if (!empty($transactionModel)) {
            foreach ($transactionModel as $transaction) {

                if (!empty($transaction->gateway_id)) {
                    continue;
                }

                if (\components\Helper::isJSON($transaction->response)) {
                    $decodedData = \yii\helpers\Json::decode($transaction->response, TRUE);
                    if (isset($decodedData['mihpayid'])) {
                        $transaction->gateway_id = $decodedData['mihpayid'];
                    }
                    $transaction->save(TRUE, ['gateway_id']);
                }
            }
        }
        return "SUCCESS";
    }

}
