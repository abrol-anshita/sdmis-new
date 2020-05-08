<?php

namespace backend\models;


use Yii;
use yii\base\Model;
use common\models\Transaction;
use common\models\CscRefundTransaction;

/**
 * Description of RefundForm
 *
 * @author Nitish
 */
class RefundForm extends Model
{
    public $transaction_id;
    public $csc_transaction_id;
    public $csc_id;
    public $amount;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['transaction_id', 'csc_transaction_id'], 'required'],
            [['transaction_id', 'csc_transaction_id', 'csc_id', 'amount'], 'string'],
            [['transaction_id', 'csc_transaction_id', 'csc_id'], 'trim'], 
        ];
    }
    
    public function processData()
    {
        $dataParams = [
            'paymentMethod' => \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
        ];
        $cscObj = new \components\cscwallet\CscWallet($dataParams);

        $transactionModel = Transaction::findByGatewayId($this->csc_transaction_id, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if(!empty($transactionModel)){
            if($transactionModel->is_consumed == Transaction::IS_CONSUMED_YES){
                return [
                    'status' => false,
                    'message' => 'This transaction is already consumed, hence can not be refunded'
                ];
            }
            if($transactionModel->is_consumed == Transaction::IS_CONSUMED_REFUND){
                return [
                    'status' => false,
                    'message' => 'This transaction is already processed for refund, hence can not be refunded'
                ];
            }
            $params = [
                'csc_txn' => $transactionModel->gateway_id,
                'merchant_txn' => $transactionModel->transaction_id,
                'amount' => $transactionModel->amount
            ];
            $result = $cscObj->refund_log($params);
            if(!empty($result['refund_status']) && $result['refund_status'] == 'Success'){
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND;
                $transactionModel->refund_date = date('Y-m-d');
                if($transactionModel->save(true, ['is_consumed', 'refund_date'])){
                    return [
                        'status' => true,
                        'message' => 'Refund has been successfully processed'
                    ];
                }
                return [
                    'status' => false,
                    'message' => 'Something went wrong while saving refund status in transaction'
                ];
            }
            return [
                'status' => false,
                'message' => 'Refund API has sent a non successful case for this transaction'
            ];
            
        }else{
            $transactionModel = Transaction::findByTransactionId($this->transaction_id, [
                'cscId' => $this->csc_id,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if(!empty($transactionModel)){
                if($transactionModel->is_consumed == Transaction::IS_CONSUMED_YES){
                    return [
                        'status' => false,
                        'message' => 'This transaction is already consumed, hence can not be refunded'
                    ];
                }
                if($transactionModel->is_consumed == Transaction::IS_CONSUMED_REFUND){
                    return [
                        'status' => false,
                        'message' => 'This transaction is already processed for refund, hence can not be refunded'
                    ];
                }
                $params = [
                    'csc_txn' => $this->csc_transaction_id,
                    'merchant_txn' => $this->transaction_id,
                    'amount' => $transactionModel->amount
                ];
                $result = $cscObj->refund_log($params);
                if(!empty($result['refund_status']) && $result['refund_status'] == 'Success'){
                    $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND;
                    $transactionModel->gateway_id = $this->csc_transaction_id;
                    $transactionModel->refund_date = date('Y-m-d');
                    if($transactionModel->save(true, ['is_consumed', 'gateway_id', 'refund_date'])){
                        return [
                            'status' => true,
                            'message' => 'Refund has been successfully processed'
                        ];
                    }
                    return [
                        'status' => false,
                        'message' => 'Something went wrong while saving refund status in transaction'
                    ];
                }
                return [
                    'status' => false,
                    'message' => 'Refund API has sent a non successful case for this transaction'
                ];
            }else{
                $cscRefundTransaction = CscRefundTransaction::findByGatewayId($this->csc_transaction_id,[
                    'transactionId' => $this->transaction_id,
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(empty($cscRefundTransaction)){
                    $cscRefundTransaction = new CscRefundTransaction;
                    $params = [
                        'gateway_id' => $this->csc_transaction_id,
                        'transaction_id' => $this->transaction_id,
                        'csc_id' => $this->csc_id,
                        'status' => CscRefundTransaction::STATUS_NOT_REFUNDED,
                    ];
                    $cscRefundTransaction = $cscRefundTransaction->saveRecord($params);
                }
                
                $params = [
                    'csc_txn' => $cscRefundTransaction->gateway_id,
                    'merchant_txn' => $cscRefundTransaction->transaction_id,
                    'amount' => $cscRefundTransaction->amount
                ];
                $result = $cscObj->refund_log($params);
                if(!empty($result['refund_status']) && $result['refund_status'] == 'Success'){
                    $cscRefundTransaction->status = CscRefundTransaction::STATUS_REFUNDED;
                    $cscRefundTransaction->response = \yii\helpers\Json::encode($result);
                    if($cscRefundTransaction->save(true, ['status', 'response'])){
                        return [
                            'status' => true,
                            'message' => 'Refund has been successfully processed'
                        ];
                    }
                    return [
                        'status' => false,
                        'message' => 'Something went wrong while saving refund status in CSC transaction'
                    ];
                }
                return [
                    'status' => false,
                    'message' => 'Refund API has sent a non successful case for this transaction'
                ];
            }
        }
    }
}
