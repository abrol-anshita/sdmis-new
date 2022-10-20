<?php

namespace common\models;

use Yii;
use common\models\base\TransactionRefund as BaseTransactionRefund;
use yii\helpers\ArrayHelper;
use common\models\StudentFee;

/**
 * Description of TransactionRefund
 *
 * @author Nitish
 */
class TransactionRefund extends BaseTransactionRefund
{
    const STATUS_PENDING = 0;
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    
    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const RETRY_IS_PROCESSED_FAILED = -2;
    const LIMIT = 200;
    
    const REFUND_SUCCESS = 'success';
    const SABPAISA_REFUND_SUCCESS_CODE = '0000';
    
    public $schedulerJobError;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['response', 'refund_reference_no']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'response' => 'cleanEncodeUTF8',
                        'refund_reference_no' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'response' => 'cleanEncodeUTF8',
                        'refund_reference_no' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['transactionId'])) {
            $modelAQ->andWhere($tableName.'.transaction_id =:transactionId', [':transactionId' => $params['transactionId']]);
        }
        
        if (isset($params['isProcessed'])) {
            if(is_array($params['isProcessed'])){
                $modelAQ->andWhere(['IN', $tableName.'.is_processed', $params['isProcessed']]);
            }else{
                $modelAQ->andWhere($tableName.'.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
            }
        }
        
        if (array_key_exists('refundStatus', $params)) {
            $modelAQ->andWhere($tableName.'.status =:refundStatus', [':refundStatus' => $params['refundStatus']]);
        }
        
        if (isset($params['lessCreatedOn'])) {
            $modelAQ->andWhere(['<=', $tableName.'.created_on', $params['lessCreatedOn']]);
        }
        
        if (isset($params['greaterCreatedOn'])) {
            $modelAQ->andWhere(['>=', $tableName.'.created_on', $params['greaterCreatedOn']]);
        }
        
        if (isset($params['lessModifiedOn'])) {
            $modelAQ->andWhere(['<=', $tableName.'.modified_on', $params['lessModifiedOn']]);
        }
        
        if (isset($params['greaterModifiedOn'])) {
            $modelAQ->andWhere(['>=', $tableName.'.modified_on', $params['greaterModifiedOn']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    } 

    public static function findByTransactionId($transactionId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['transactionId' => $transactionId], $params));
    }
    
    public function saveRecord($data)
    {
        try{
            $this->attributes = $data;
            if(!$this->save()){
                throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($this->getErrors()));
            }
            return $this;
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public static function getStatus()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected'
        ];
    }
    
    public function createSchedulerJob()
    {
        try {
            $params = [
                'selectCols' => 'id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'refundStatus' => self::STATUS_APPROVED,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_ASC
                ],
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ];
            
            $model = self::findByParams($params);
            
            if ($model == NULL) {
                return FALSE;
            }

            $refundIds = ArrayHelper::getColumn($model, 'id');

            //update flag for processing
            foreach ($refundIds as $id) {
                $beanstalkJobId = \common\models\BeanstalkJob::createTransactionRefundJob(['refundData' => $id]);
                if(empty($beanstalkJobId)){
                    throw new \components\exceptions\AppException('Beanstalk Job can not be created');
                }
                self::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId
                        ], 'id=:id', [':id' => $id]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Refund Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
    public function processRefund($refundId)
    {        
        $model = self::findById($refundId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if (empty($model)) {
            $this->schedulerJobError = 'Invalid refund Id';
            return false;
        }
        
        if($model->is_processed != self::IS_READY_TO_PROCESS){
            return false;
        }
        
        $transactionModel = Transaction::findById($model->transaction_id, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(in_array($transactionModel->type, [Transaction::PAYMENT_TYPE_UBI, Transaction::PAYMENT_TYPE_IDBI, Transaction::PAYMENT_TYPE_HDFC, Transaction::PAYMENT_TYPE_IHDFC])){
            $payuObj = new \components\PayuMoney(['paymentMethod' => $transactionModel->type]);
            $payuObj->refundPayment($transactionModel->gateway_id, $transactionModel->transaction_id, $transactionModel->amount);
            // empty payu response
            if (empty($payuObj->response)) {
                TransactionRefund::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id =:id', [':id' => $refundId]);
                Transaction::updateAll(['is_consumed' => Transaction::IS_CONSUMED_REFUND_FAILED], 'id =:id', [':id' => $transactionModel->id]);
                
                throw new \components\exceptions\AppException('No Response Captured from payu');
            }
            if($payuObj->response['status'] == 1){
                $model->refund_reference_no = $payuObj->response['request_id'];
                $model->refund_date = date('Y-m-d');
                $model->response = \yii\helpers\Json::encode($payuObj->response);
                $model->is_processed = self::IS_PROCESSED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'refund_date', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND;
                $transactionModel->refund_date = date('Y-m-d');
                $transactionModel->save(TRUE, ['is_consumed', 'refund_date']);
            }else{
                $model->refund_reference_no = !empty($payuObj->response['request_id']) ? $payuObj->response['request_id'] : NULL;
                $model->response = \yii\helpers\Json::encode($payuObj->response);
                $model->is_processed = self::IS_PROCESSED_FAILED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND_FAILED;
                $transactionModel->save(TRUE, ['is_consumed']);
            }
            
            return true;
            
        }elseif ($transactionModel->type == Transaction::PAYMENT_TYPE_ICICI) {
            $transactionDetails = TransactionDetail::findByTransactionId($transactionModel->id);
            
            if(empty($transactionDetails)){
                TransactionRefund::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id =:id', [':id' => $refundId]);
                Transaction::updateAll(['is_consumed' => Transaction::IS_CONSUMED_REFUND_FAILED], 'id =:id', [':id' => $transactionModel->id]);
                
                throw new \components\exceptions\AppException('Transaction details not found');
            }
            
            $requestDetails = \yii\helpers\Json::decode($transactionDetails['request_data']);
            $responseDetails = \yii\helpers\Json::decode($transactionDetails['response_data']);

            $params = [
                'payMode' => $responseDetails['Payment_Mode'],
                'transactionDate' => $responseDetails['Transaction_Date'],
                'name' => $requestDetails['param_3'],
                'amount' => $transactionModel->amount
            ];
            $Obj = new \components\Icici(['paymentMethod' => $transactionModel->type]);
            $Obj->refund($transactionModel->gateway_id, $params);
            
            if(empty($Obj->response)){
                TransactionRefund::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id =:id', [':id' => $refundId]);
                Transaction::updateAll(['is_consumed' => Transaction::IS_CONSUMED_REFUND_FAILED], 'id =:id', [':id' => $transactionModel->id]);
                
                throw new \components\exceptions\AppException('No Response Captured from ICICI');
            }
            
            if(!empty($Obj->response['Status']) && $Obj->response['Status'] == 'Y'){
                $model->refund_reference_no = !empty($Obj->response['TransactionID']) ? $Obj->response['TransactionID'] : NULL;
                $model->refund_date = date('Y-m-d');
                $model->response = \yii\helpers\Json::encode($Obj->response);
                $model->is_processed = self::IS_PROCESSED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'refund_date', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND;
                $transactionModel->refund_date = date('Y-m-d');
                $transactionModel->save(TRUE, ['is_consumed', 'refund_date']);
            }else{
                $model->refund_reference_no = !empty($Obj->response['TransactionID']) ? $Obj->response['TransactionID'] : NULL;
                $model->response = \yii\helpers\Json::encode($Obj->response);
                $model->is_processed = self::IS_PROCESSED_FAILED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND_FAILED;
                $transactionModel->save(TRUE, ['is_consumed']);
            }
        }elseif ($transactionModel->type == Transaction::PAYMENT_TYPE_CSC) {
            $dataParams = [
                'paymentMethod' => $transactionModel->type,
                'appModule' => $transactionModel->studentFees->module
            ];
            $cscObj = new \components\cscwallet\CscWallet($dataParams);
            $params = [
                'csc_txn' => $transactionModel->gateway_id,
                'merchant_txn' => $transactionModel->transaction_id,
                'amount' => $transactionModel->amount
            ];
            $result = $cscObj->refund_log($params);
            if(!empty($result['refund_status']) && $result['refund_status'] == 'Success'){
                $model->refund_reference_no = !empty($result['refund_reference']) ? $result['refund_reference'] : NULL;
                $model->refund_date = date('Y-m-d');
                $model->response = \yii\helpers\Json::encode($result);
                $model->is_processed = self::IS_PROCESSED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'refund_date', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND;
                $transactionModel->refund_date = date('Y-m-d');
                $transactionModel->save(TRUE, ['is_consumed', 'refund_date']);
            }else{
                $model->refund_reference_no = !empty($result['refund_reference']) ? $result['refund_reference'] : NULL;
                $model->response = \yii\helpers\Json::encode($result);
                $model->is_processed = self::IS_PROCESSED_FAILED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND_FAILED;
                $transactionModel->save(TRUE, ['is_consumed']);
            }
        } elseif($transactionModel->type == Transaction::PAYMENT_TYPE_BOI) {
            $sabPaisaObj = new \components\SabPaisa(['paymentMethod' => $transactionModel->type]);
            $sabPaisaObj->refundPayment($transactionModel->gateway_id, $transactionModel->transaction_id, $transactionModel->amount);
            // echo '<pre>'; print_r($sabPaisaObj->response);die;
            // empty payu response
            if (empty($sabPaisaObj->response)) {
                TransactionRefund::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id =:id', [':id' => $refundId]);
                Transaction::updateAll(['is_consumed' => Transaction::IS_CONSUMED_REFUND_FAILED], 'id =:id', [':id' => $transactionModel->id]);
                
                throw new \components\exceptions\AppException('No Response Captured from sabpaisa');
            }
            if ($sabPaisaObj->response['responseCode'] == self::SABPAISA_REFUND_SUCCESS_CODE){
                $model->refund_reference_no = $sabPaisaObj->response['refundId'];
                $model->refund_date = date('Y-m-d');
                $model->response = \yii\helpers\Json::encode($sabPaisaObj->response);
                $model->is_processed = self::IS_PROCESSED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'refund_date', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND;
                $transactionModel->refund_date = date('Y-m-d');
                $transactionModel->save(TRUE, ['is_consumed', 'refund_date']);
            } else {
                $model->refund_reference_no = !empty($sabPaisaObj->response['refundId']) ? $sabPaisaObj->response['refundId'] : NULL;
                $model->response = \yii\helpers\Json::encode($sabPaisaObj->response);
                $model->is_processed = self::IS_PROCESSED_FAILED;
                $model->modified_on = time();
                $model->save(TRUE, ['refund_reference_no', 'response', 'is_processed', 'modified_on']);
                
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND_FAILED;
                $transactionModel->save(TRUE, ['is_consumed']);
            }
            
            return true;
        } else{
            $this->schedulerJobError = 'Invalid gateway: '.$transactionModel->type;
            return false;
        }
    }
    
    public function createCheckRefundStatus()
    {
        try {
            $params = [
                'isProcessed' => [self::IS_PROCESSED, self::IS_PROCESSED_FAILED, self::RETRY_IS_PROCESSED_FAILED],
                'refundStatus' => self::STATUS_APPROVED,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_ASC
                ],
                'lessModifiedOn' => strtotime(date('Y-m-d 23:59:59', strtotime(date('Y-m-d') .' -1 day'))),
                'greaterModifiedOn' => strtotime(date('Y-m-d 00:00:00', strtotime(date('Y-m-d') .' -1 day'))),
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ];
            
            $models = self::findByParams($params);
            if (empty($models)) {
                return FALSE;
            }
            
            foreach ($models as $model) {
                if(in_array($model->transaction->type, [
                    StudentFee::PAYMENT_MODE_UBI, 
                    StudentFee::PAYMENT_MODE_IDBI, 
                    StudentFee::PAYMENT_MODE_HDFC, 
                    StudentFee::PAYMENT_MODE_IHDFC,
                    ])){
                    
                    $this->checkPayuRefund($model);
                }
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Refund check Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
    private function checkPayuRefund($model)
    {
        $payuObj = new \components\PayuMoney(['paymentMethod' => $model->transaction->type]);
        $payuObj->checkRefundStatusByPayuId($model->transaction->gateway_id);
        $response = $payuObj->response;
        
        if(empty($response['status']) || empty($response['transaction_details']) || empty($response['transaction_details'][$model->transaction->gateway_id])){
            return false;
        }

        $transactionResults = $response['transaction_details'][$model->transaction->gateway_id];
        
        foreach ($transactionResults as $key => $transactionResult) {
            if($transactionResult['action'] == 'refund' && strtolower($transactionResult['status']) == self::REFUND_SUCCESS){
                $data = [
                    'status' => 1,
                    'refund_date' => $transactionResult['value_date'],
                    'refund_reference_no' => $transactionResult['request_id'],
                    'response' => \yii\helpers\Json::encode($transactionResult)
                ];
                
                $this->updateAfterRefund($model, $data);
            }
        }
    }
    
    private function updateAfterRefund($model, $data)
    {
        $transactionModel = Transaction::findById($model->transaction_id, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if($data['status'] == 1){
            $model->refund_reference_no = $data['refund_reference_no'];
            $model->refund_date = !empty($data['refund_date']) ? $data['refund_date'] : date('Y-m-d');
            $model->response = $data['response'];
            $model->is_processed = self::IS_PROCESSED;
            $model->modified_on = time();
            $model->save(TRUE, ['refund_reference_no', 'refund_date', 'response', 'is_processed', 'modified_on']);

            $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND;
            $transactionModel->refund_date = !empty($data['refund_date']) ? $data['refund_date'] : date('Y-m-d');
            $transactionModel->save(TRUE, ['is_consumed', 'refund_date']);
        }else{
            $model->response = $data['response'];
            $model->is_processed = self::IS_PROCESSED_FAILED;
            $model->modified_on = time();
            $model->save(TRUE, ['response', 'is_processed', 'modified_on']);

            $transactionModel->is_consumed = Transaction::IS_CONSUMED_REFUND_FAILED;
            $transactionModel->save(TRUE, ['is_consumed']);
        }
        
        return true;
    }
    
}
