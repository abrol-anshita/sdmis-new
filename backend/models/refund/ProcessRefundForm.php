<?php

namespace backend\models\refund;

use Yii;
use yii\base\Model;
use common\models\Transaction;
use common\models\TransactionRefund;
use common\models\TransactionRefundActivity;

/**
 * Description of ProcessRefundForm
 *
 * @author Nitish
 */
class ProcessRefundForm extends Model
{
    public $transaction_id;
    public $comment;
    
    public function rules()
    {
        return [
            ['transaction_id', 'integer'],
            ['transaction_id', 'required'],
            ['comment', 'string'],
        ];
    }
    
    public function save()
    {
        $transaction = Yii::$app->db->beginTransaction();
        try{
            $transactionModel = Transaction::findById($this->transaction_id, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND_INITIATED;
            if($transactionModel->save(TRUE, ['is_consumed'])){
                $refundParams = [
                    'transaction_id' => $this->transaction_id,
                    'amount' => $transactionModel->amount,
                    'status' => TransactionRefund::STATUS_PENDING,
                ];
                $transactionRefundModel = (new TransactionRefund())->saveRecord($refundParams);
                if(!empty($transactionRefundModel)){
                    $refundActivityParams = [
                        'transaction_refund_id' => $transactionRefundModel->id,
                        'status' => $transactionRefundModel->status,
                        'comments' => $this->comment,
                        'user_by' => Yii::$app->user->identity->id
                    ];
                    (new TransactionRefundActivity())->saveRecord($refundActivityParams);
                }
            }
            
            $transaction->commit();
            return true;
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
