<?php

namespace common\models;

use Yii;
use common\models\base\OtherTransactionRefund AS BaseOtherTransactionRefund;
use common\models\caching\ModelCache;
use yii\helpers\ArrayHelper;


class OtherTransactionRefund extends BaseOtherTransactionRefund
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

    public $schedulerJobError;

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
                'attributes' => ['response', 'refund_reference_no','other_transaction_id','amount','refund_date','status','is_processed','beanstalk_job_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'response' => 'cleanEncodeUTF8',
                        'refund_reference_no' => 'cleanEncodeUTF8',
                        'other_transaction_id' => 'cleanEncodeUTF8',
                        'amount' => 'cleanEncodeUTF8',
                        'refund_date' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'is_processed' => 'cleanEncodeUTF8',
                        'beanstalk_job_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'response' => 'cleanEncodeUTF8',
                        'refund_reference_no' => 'cleanEncodeUTF8',
                        'other_transaction_id' => 'cleanEncodeUTF8',
                        'amount' => 'cleanEncodeUTF8',
                        'refund_date' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'is_processed' => 'cleanEncodeUTF8',
                        'beanstalk_job_id' => 'cleanEncodeUTF8',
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
        
        if (isset($params['otherTransactionId'])) {
            $modelAQ->andWhere($tableName.'.other_transaction_id =:otherTransactionId', [':otherTransactionId' => $params['otherTransactionId']]);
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
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['otherTransactionId' => $transactionId], $params));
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
                $beanstalkJobId = \common\models\BeanstalkJob::createOtherTransactionRefundJob(['refundData' => $id]);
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
        
        $transactionModel = OtherTransaction::findById($model->other_transaction_id, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if(in_array($transactionModel->type, [Transaction::PAYMENT_TYPE_UBI, Transaction::PAYMENT_TYPE_IDBI, Transaction::PAYMENT_TYPE_HDFC, Transaction::PAYMENT_TYPE_IHDFC])){
            $payuObj = new \components\PayuMoney(['paymentMethod' => $transactionModel->type]);
            $payuObj->refundPayment($transactionModel->gateway_id, $transactionModel->other_transaction_id, $transactionModel->amount);
            // empty payu response
            if (empty($payuObj->response)) {
                OtherTransactionRefund::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id =:id', [':id' => $refundId]);
                OtherTransaction::updateAll(['is_consumed' => Transaction::IS_CONSUMED_REFUND_FAILED], 'id =:id', [':id' => $transactionModel->id]);
                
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
            
        }else{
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
                    StudentFee::PAYMENT_MODE_IHDFC])){
                    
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
        $payuObj = new \components\PayuMoney(['paymentMethod' => $model->otherTransaction->type]);
        $payuObj->checkRefundStatusByPayuId($model->otherTransaction->gateway_id);
        $response = $payuObj->response;
        
        if(empty($response['status']) || empty($response['transaction_details']) || empty($response['transaction_details'][$model->otherTransaction->gateway_id])){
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
        $transactionModel = OtherTransaction::findById($model->other_transaction_id, [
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