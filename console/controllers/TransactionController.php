<?php

namespace console\controllers;

use Yii;
use common\models\StudentFee;
use common\models\Transaction;

/**
 * Description of TransactionController
 *
 * @author Nitish Mallick
 */
class TransactionController extends \yii\console\Controller
{
    public function actionIndex()
    {
        (new \common\models\TransactionRefund)->createCheckRefundStatus();
//        Transaction::processAfterTransaction(3426, 3340405);
//        $model = new Transaction();
//        $model->createSchedulerJob('UBI');
//        (new \common\models\TransactionRefund)->createSchedulerJob();
//        (new \common\models\TransactionRefund)->processRefund(11);
    }

    public function actionProcessRefund()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);

        $studentFees = StudentFee::find()
                        ->select(['id', 'student_id'])
                        ->where(['status' => 1])
                        ->asArray()->all();

        foreach ($studentFees as $key => $studentFee) {
            $transaction = \common\models\Transaction::find()
                    ->where([
                        'student_id' => $studentFee['student_id'],
                        'student_fees_id' => $studentFee['id'],
                        'status' => \common\models\Transaction::TYPE_STATUS_PAID
                    ])
                    ->orderBy(['id' => SORT_ASC])
                    ->one();
            if (empty($transaction) || empty($transaction->id)) {
                continue;
            }
            $transaction->is_refund = 1;
            $transaction->save(TRUE, ['is_refund']);
        }
    }

    public function actionSetId()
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
                ->limit(5000)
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
                    if(isset($responseData[0])) {
                        Transaction::updateAll(['gateway_id' => $responseData[0]], 'id=:id', [':id' => $transaction['id']]);
                    }
                }
            }
        }
    }
    
    public function actionProcessRecheck()
    {
        $records = (new \yii\db\Query())->select(['*'])->from('tr_test')->all();
        $transaction = Yii::$app->db->beginTransaction();
        try{
            foreach ($records as $key => $record) {
                $transaxtionObj = new Transaction();
                $transaxtionObj->processScheduler($record['transaction_id'], $record['type']);
            }
            $transaction->commit();
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

}
