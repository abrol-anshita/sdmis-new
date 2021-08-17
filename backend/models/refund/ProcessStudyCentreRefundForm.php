<?php

namespace backend\models\refund;

use common\models\OtherTransaction;
use common\models\OtherTransactionRefund;
use common\models\OtherTransactionRefundActivity;
use Yii;
use yii\base\Model;

class ProcessStudyCentreRefundForm extends Model 
{
    public $transaction_id;
    public $transaction_refund_id;
    public $refund_status;
    public $comment;

    const SCENARIO_INITIATE_REFUND = 'initiateRefund';
    const SCENARIO_PROCESS_REFUND = 'processRefund';

    public function rules()
    {
        return [
            [['transaction_id', 'transaction_refund_id'], 'integer'],
            ['transaction_id', 'required', 'on' => self::SCENARIO_INITIATE_REFUND],
            [['transaction_refund_id', 'refund_status'], 'required', 'on' => self::SCENARIO_PROCESS_REFUND],
            ['comment', 'string'],
            ['comment', 'required', 'message' => 'Reason for refund can not be blank'],
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_INITIATE_REFUND] = ['transaction_id', 'comment'];
        $scenarios[self::SCENARIO_PROCESS_REFUND] = ['transaction_refund_id', 'refund_status', 'comment'];

        return $scenarios;
    }

    public function save()
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $transactionModel = OtherTransaction::findById($this->transaction_id, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $transactionModel->is_consumed = OtherTransaction::IS_CONSUMED_REFUND_INITIATED;
            if ($transactionModel->save(TRUE, ['is_consumed'])) {
                $refundParams = [
                    'other_transaction_id' => $this->transaction_id,
                    'amount' => $transactionModel->amount,
                    'status' => OtherTransactionRefund::STATUS_PENDING,
                ];
                $transactionRefundModel = (new OtherTransactionRefund())->saveRecord($refundParams);
                if (!empty($transactionRefundModel)) {
                    $refundActivityParams = [
                        'other_transaction_refund_id' => $transactionRefundModel->id,
                        'status' => $transactionRefundModel->status,
                        'comments' => $this->comment,
                        'user_by' => Yii::$app->user->identity->id
                    ];
                    (new OtherTransactionRefundActivity())->saveRecord($refundActivityParams);
                }
            }

            $transaction->commit();
            return true;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function processRefund()
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            $transactionRefundModel = OtherTransactionRefund::findById($this->transaction_refund_id, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $transactionRefundModel->status = $this->refund_status;
            if ($transactionRefundModel->save(true, ['status'])) {
                if ($transactionRefundModel->status == OtherTransactionRefund::STATUS_REJECTED) {
                    $transactionModel = OtherTransaction::findById($transactionRefundModel->other_transaction_id, [
                                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);
                    $transactionModel->is_consumed = OtherTransaction::IS_CONSUMED_REFUND_REJECTED;
                    $transactionModel->save(true, ['is_consumed']);
                }

                $refundActivityParams = [
                    'other_transaction_refund_id' => $transactionRefundModel->id,
                    'status' => $transactionRefundModel->status,
                    'comments' => $this->comment,
                    'user_by' => Yii::$app->user->identity->id
                ];
                (new OtherTransactionRefundActivity())->saveRecord($refundActivityParams);
            }
            
            $transaction->commit();
            return true;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}