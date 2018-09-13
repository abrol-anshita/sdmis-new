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

        $this->updateTransaction();
        return "SUCCESS";
    }
    
    public function updateTransaction()
    {
        //Update Transaction Gateway Id
        $transactionModel = Transaction::find()
                ->select(['id', 'response', 'gateway_id'])
                ->where(['IN', 'status', [
                        Transaction::TYPE_STATUS_PAID,
                        Transaction::TYPE_STATUS_FAILED
            ]])
                ->andWhere(['IN', 'transaction.type', ['UBI', 'HDFC', 'IDBI']])
                ->andWhere('gateway_id IS NULL')
                ->orderBy(['id' => SORT_DESC])
                ->limit(2000)
                ->asArray()
                ->all();

        if (!empty($transactionModel)) {
            foreach ($transactionModel as $transaction) {

                if (!empty($transaction['gateway_id'])) {
                    continue;
                }

                if (\components\Helper::isJSON($transaction['response'])) {
                    $decodedData = \yii\helpers\Json::decode($transaction['response'], TRUE);
                    if (isset($decodedData['mihpayid'])) {
                        Transaction::updateAll(['gateway_id' => $decodedData['mihpayid']], 'id=:id', [':id' => $transaction['id']]);
                    }
                }
                else {
                    $responseData = explode(',', $transaction['response']);
                    if (isset($responseData[0])) {
                        Transaction::updateAll(['gateway_id' => $responseData[0]], 'id=:id', [':id' => $transaction['id']]);
                    }
                }
            }
        }
    }

}
