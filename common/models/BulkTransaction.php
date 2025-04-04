<?php

namespace common\models;

use Yii;
use common\models\base\BulkTransaction as BaseBulkTransaction;
/**
 * Description of BulkTransaction
 *
 * @author Nitish
 */
class BulkTransaction extends BaseBulkTransaction
{
    const TYPE_STATUS_PAID = 'PAID';
    const TYPE_STATUS_FAILED = 'FAILED';
    const TYPE_STATUS_PENDING = 'PENDING';
    const TYPE_STATUS_FOR_APPROVAL = 'APPROVAL';
    const TYPE_STATUS_FOR_CREATED = 'CREATED';

    const PAYMENT_SUCCESS = 'success';
    
    const PAYU = 'payu';
    
    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const IS_PROCESSED_RECHECK = 3;
    
    const IS_CONSUMED_YES = 1;
    const IS_CONSUMED_NO = 0;
    const IS_CONSUMED_REFUND = 2;
    const IS_CONSUMED_REFUND_INITIATED = 3;
    const IS_CONSUMED_REFUND_REJECTED = 4;
    const IS_CONSUMED_REFUND_FAILED = 5;
    
    const LIMIT = 200;
    
    public $schedulerJobError;
    public $prevData = null;
    public $responseData = '';
    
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
                'attributes' => ['transaction_id', 'gateway_id', 'bank_type', 'type', 'response', 'request', 'failed_msg', 'status']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'transaction_id' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'bank_type' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                        'request' => 'cleanEncodeUTF8',
                        'failed_msg' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'transaction_id' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'bank_type' => 'cleanEncodeUTF8',
                        'type' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                        'request' => 'cleanEncodeUTF8',
                        'failed_msg' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        try {
            if(!$insert) {
                if(!empty($changedAttributes)) {
                    $logTransaction = new \common\models\LogTransaction();
                    $logTransaction->type = LogTransaction::TYPE_BULK_TRANSACTION;
                    $logTransaction->gateway_id = (string)$this->gateway_id;
                    $logTransaction->transaction_id = $this->id;
                    $logTransaction->request = $changedAttributes['request'] ?? $this->request;
                    $logTransaction->response_amount = $changedAttributes['response_amount'] ?? $this->response_amount;
                    $logTransaction->status = $changedAttributes['status'] ?? $this->status;
                    $logTransaction->response = $changedAttributes['responseData'] ?? $this->responseData;
                    if(!$logTransaction->save()){
                        return FALSE;
                    }
                }
            }
        }
        catch (\Exception $ex) {
            return FALSE;
        }

        return parent::afterSave($insert, $changedAttributes);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['createdBy'])) {
            $modelAQ->andWhere($tableName . '.created_by =:createdBy', [':createdBy' => $params['createdBy']]);
        }

        if (isset($params['modifiedBy'])) {
            $modelAQ->andWhere($tableName . '.id =:modifiedBy', [':modifiedBy' => $params['modifiedBy']]);
        }

        if (isset($params['bankType'])) {
            $modelAQ->andWhere($tableName . '.bank_type =:bankType', [':bankType' => $params['bankType']]);
        }

        if (isset($params['payStatus'])) {
            if (is_array($params['payStatus'])) {
                $modelAQ->andWhere(['in', $tableName . '.status', $params['payStatus']]);
            }
            else {
                $modelAQ->andWhere($tableName . '.status =:payStatus', [':payStatus' => $params['payStatus']]);
            }
        }

        if (isset($params['inIds'])) {
            $modelAQ->andWhere(['IN', $tableName . '.id', $params['inIds']]);
        }

        if (isset($params['inPayStatus'])) {
            $modelAQ->andWhere(['IN', $tableName . '.status', $params['inPayStatus']]);
        }

        if (isset($params['notPayStatus'])) {
            $modelAQ->andWhere($tableName . '.status != :notPayStatus', [':notPayStatus' => $params['notPayStatus']]);
        }
        
        if (isset($params['likeTransactionId'])) {
          $modelAQ->andFilterWhere(['like', $tableName.'.transaction_id', $params['likeTransactionId']]);
        }

        if (isset($params['transactionId'])) {
            $modelAQ->andWhere($tableName . '.transaction_id =:transactionId', [':transactionId' => $params['transactionId']]);
        }
        
        if (isset($params['transactionDate'])) {
                $modelAQ->andWhere(new \yii\db\Expression('FROM_UNIXTIME('.$tableName.'.created_on,"%Y-%m-%d")').'= :transactionDate', [':transactionDate' => date('Y-m-d', strtotime($params['transactionDate']))]);
        }

        if (isset($params['fromDate'])) {
            $modelAQ->andWhere(['>=', $tableName.'.created_on', strtotime(date('Y-m-d H:i:s', strtotime($params['fromDate'])))]);
        }

        if (isset($params['toDate'])) {
            $modelAQ->andWhere(['<=', $tableName.'.created_on', strtotime(date('Y-m-d 23:59:59', strtotime($params['toDate'])))]);
        }
        
        if (isset($params['lessCreatedOn'])) {
            $modelAQ->andWhere(['<=', $tableName.'.created_on', $params['lessCreatedOn']]);
        }
        
        if (isset($params['greaterCreatedOn'])) {
            $modelAQ->andWhere(['>=', $tableName.'.created_on', $params['greaterCreatedOn']]);
        }
        
        if (isset($params['inEqualCreatedOn'])) {
            $modelAQ->andWhere(['IN', $tableName.'.created_on', $params['inEqualCreatedOn']]);
        }
        
        if (isset($params['isProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
        }
        
        if (isset($params['notRecheckProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed !=:notRecheckProcessed', [':notRecheckProcessed' => $params['notRecheckProcessed']]);
        }

        if (isset($params['isConsumed'])) {
            $modelAQ->andWhere($tableName . '.is_consumed =:isConsumed', [':isConsumed' => $params['isConsumed']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByTransactionId($transactionId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['transactionId' => $transactionId], $params));
    }
    
    public static function findByType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }
    
    public static function findByIsProcessed($isProcessed, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['isProcessed' => $isProcessed], $params));
    }
    
    public static function findByPayStatus($payStatus, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['inPayStatus' => $payStatus], $params));
    }
    
    public function createTransaction($data)
    {
        try {
            $model = new BulkTransaction;
            $model->isNewRecord = TRUE;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
            $model->setAttributes($data);
            if (!$model->save()) {
                return FALSE;
            }
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return $model->id;
    }
    
    public static function getTypeDropdown()
    {
        return [
            self::TYPE_PAYU => 'PAYU',
            self::TYPE_ICICI => 'ICICI',
            self::TYPE_CSC => 'CSC'
        ];
    }
    
    public static function getStatusDropdown()
    {
        return [
            self::TYPE_STATUS_FOR_CREATED => 'CREATED',
            self::TYPE_STATUS_PAID => 'PAID',
            self::TYPE_STATUS_FAILED => 'FAILED',
            self::TYPE_STATUS_PENDING => 'PENDING'
        ];
    }
    
    public static function getPaymentModeName($mode)
    {
        $data = self::getPaymentMode();
        if(array_key_exists($mode, $data)){
            return $data[$mode];
        }
        return '';
    }

    public static function getPaymentMode()
    {
        return [
            'DC' => 'Debit Card',
            'CC' => 'Credit card',
            'NB' => 'Net Banking',
            'EMI' => 'EMI',
            'CASH' => 'Cash Card'
        ];
    }
    
    public function processPayuScheduler($transactionIds, $paymentApi)
    {
        $transactionModel = BulkTransaction::findByParams([
                    'selectCols' => [
                        'bulk_transaction.id', 'bulk_transaction.transaction_id'
                    ],
                    'id' => $transactionIds,
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        if ($transactionModel == NULL || empty($transactionModel)) {
            throw new \components\exceptions\AppException('Sorry, Transaction Model cannot be null');
        }

        $payuObj = new \components\PayuMoney(['paymentMethod' => $paymentApi]);
        $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');
        $payuObj->verifyPayment($pendingTransactionIds);

        // empty payu response
        if (empty($payuObj->response)) {
            BulkTransaction::updateAll([
                    'is_processed' => self::IS_PROCESSED_FAILED,
                    'failed_msg' => 'No Response Captured from payu'
                ], 'id IN(' . implode(',', $transactionIds) . ')'
            );
            throw new \components\exceptions\AppException('No Response Captured from payu');
        }

        foreach ($payuObj->response['transaction_details'] as $txnId => $response) {
            
            if (isset($response['status']) && $response['status'] == self::PAYMENT_SUCCESS) {
                
                $model = BulkTransaction::findByParams([
                    'transactionId' => $txnId, 
                    'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
                ]);

                if ($model === NULL) {
                    continue;
                }

                try {

                    $updateAttr = [
                        'gateway_id' => $response['mihpayid'],
                        'response_amount' => $response['amt'],
                        'status' => self::TYPE_STATUS_PAID,
                        'is_consumed' => self::IS_CONSUMED_YES,
                        'response' => \yii\helpers\Json::encode($response),
                        'is_processed' => self::IS_PROCESSED,
                        // 'modified_by' => Yii::$app->user->id
                    ];
                    
                    BulkTransaction::updateAll($updateAttr, 'id=:id', [':id' => $model->id]);
                    
                    $updatedModel = BulkTransaction::findById($model->id, [
                        'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);                    
                    
                    self::updateAfterPaymentSuccess($updatedModel);
                }
                catch (\Exception $ex) {
                    \Yii::error('SQS Transaction Error - ' . $model->id . ':' . $ex->getMessage());
                    $this->updateFailedTransaction($model->id, $ex->getMessage());
                    continue;
                }
            }
            else {
                BulkTransaction::updateAll([
                    'status' => self::TYPE_STATUS_FAILED,
                    'is_processed' => self::IS_PROCESSED,
                    'response' => !empty($response) ? \yii\helpers\Json::encode($response) : NULL,
                    'gateway_id' => !empty($response['mihpayid']) ? $response['mihpayid'] : NULL,
                    // 'modified_by' => Yii::$app->user->id,
                ], 'transaction_id =:transactionId', [':transactionId' => $txnId]);
            }
        }
        
        return TRUE;
    }

    public function processBoiScheduler($transactionIds, $paymentApi)
    {
        $transactionModel = BulkTransaction::findByParams([
                    'selectCols' => [
                        'bulk_transaction.id', 'bulk_transaction.transaction_id'
                    ],
                    'id' => $transactionIds,
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        if ($transactionModel == NULL || empty($transactionModel)) {
            throw new \components\exceptions\AppException('Sorry, Transaction Model cannot be null');
        }

        $sabPaisaObj = new \components\SabPaisa(['paymentMethod' => $paymentApi]);
        $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');

        foreach ($pendingTransactionIds as $pendingTransactionId) {
            $response = $sabPaisaObj->retrieveTransactionDetail($pendingTransactionId);

            // empty payu response
            if (empty($response)) {
                BulkTransaction::updateAll([
                        'is_processed' => self::IS_PROCESSED_FAILED,
                        'failed_msg' => "No Response Captured from SabPaisa"
                    ],
                    'transaction_id =:transactionId', 
                    [':transactionId' => $pendingTransactionId]
                );
                // saving the error as well before throwing exception
                throw new \components\exceptions\AppException('No Response Captured from SabPaisa'); 
            }
            if (isset($response['statusCode']) && isset($response['status']) 
                && in_array($response['statusCode'], [\common\models\Transaction::BOI_STATUS_FAILED_CODE, \common\models\Transaction::BOI_STATUS_SUCCESS_CODE]) 
                && in_array($response['status'], [\common\models\Transaction::BOI_STATUS_FAILED, \common\models\Transaction::BOI_STATUS_SUCCESS])
            ){
                $sabPaisaObj->acknowledgePayment($pendingTransactionId);
            }
            if (isset($response['status']) && $response['status'] == self::PAYMENT_SUCCESS) {
                
                $model = BulkTransaction::findByParams([
                    'transactionId' => $pendingTransactionId, 
                    'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
                ]);

                if ($model === NULL) {
                    continue;
                }

                try {

                    $updateAttr = [
                        'gateway_id' => $response['sabpaisaTxnId'],
                        'response_amount' => $response['amount'],
                        'status' => self::TYPE_STATUS_PAID,
                        'is_consumed' => self::IS_CONSUMED_YES,
                        'response' => \yii\helpers\Json::encode($response),
                        'is_processed' => self::IS_PROCESSED,
                        // 'modified_by' => Yii::$app->user->id
                    ];
                    
                    BulkTransaction::updateAll($updateAttr, 'id=:id', [':id' => $model->id]);
                    
                    $updatedModel = BulkTransaction::findById($model->id, [
                        'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);                    
                    
                    self::updateAfterPaymentSuccess($updatedModel);
                }
                catch (\Exception $ex) {
                    \Yii::error('SQS Transaction Error - ' . $model->id . ':' . $ex->getMessage());
                    $this->updateFailedTransaction($model->id, $ex->getMessage());
                    continue;
                }
            }
            else {
                BulkTransaction::updateAll([
                    'status' => self::TYPE_STATUS_FAILED,
                    'is_processed' => self::IS_PROCESSED,
                    'response' => !empty($response) ? \yii\helpers\Json::encode($response) : NULL,
                    'gateway_id' => !empty($response['mihpayid']) ? $response['mihpayid'] : NULL,
                    // 'modified_by' => Yii::$app->user->id,
                ], 'transaction_id =:transactionId', [':transactionId' => $pendingTransactionId]);
            }
        }
        
        return TRUE;
    }
    
    public function updateFailedTransaction($id, $message = NULL)
    {
        $model = BulkTransaction::findById($id);

        $updateAttr = [
            'is_processed' => self::IS_PROCESSED_FAILED,
            'failed_msg' => $message
        ];

        if ($model['status'] == self::TYPE_STATUS_PAID) {
            $updateAttr['is_processed'] = self::IS_PROCESSED_RECHECK;
        }

        BulkTransaction::updateAll($updateAttr, 'id=:id', [':id' => $id]);
    }
    
    public function createTransactionId()
    {
        while (true)
        {
            $transactionId = substr(hash('sha256', mt_rand() . microtime()), 0, 20);;
            $exists = Transaction::find()->where('transaction_id = :transactionId ', [':transactionId' => $transactionId])->exists();
            if (!$exists) {
                break;
            }
        }
        return $transactionId;
    }
    
    public function createSchedulerJob($paymentGateway)
    {
        try {
            $params = [
                'selectCols' => 'bulk_transaction.id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'inPayStatus' => [
                    self::TYPE_STATUS_FOR_CREATED,
                    self::TYPE_STATUS_PENDING,
                    // self::TYPE_STATUS_FAILED,
//                    self::TYPE_STATUS_FOR_APPROVAL
                ],
                'bankType' => $paymentGateway,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_DESC
                ],
//                'greaterCreatedOn' => strtotime('-2 months'),
                'lessCreatedOn' => strtotime('-15 mins'),
                
                'resultCount' => caching\ModelCache::RETURN_ALL,
            ];
            
            $transactionModel = self::findByParams($params);
            
            if ($transactionModel == NULL) {
                return FALSE;
            }
            
            foreach ($transactionModel as $transaction) {
                $beanstalkJobId = BeanstalkJob::createBulkPaymentSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
                self::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId
                ], 'id=:id', [':id' => $transaction['id']]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Transaction Scheduler Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
      public function createFailedSchedulerJob($paymentGateway)
    {
        try {
            $params = [
                'selectCols' => 'bulk_transaction.id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'inPayStatus' => [
                    self::TYPE_STATUS_FAILED,
                ],
                'bankType' => $paymentGateway,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_DESC
                ],
                'greaterCreatedOn' => strtotime('-4 hours'),
                'lessCreatedOn' => strtotime('-15 mins'),
                'resultCount' => caching\ModelCache::RETURN_ALL,
            ];
            
            $transactionModel = self::findByParams($params);
            
            if ($transactionModel == NULL) {
                return FALSE;
            }
            
            foreach ($transactionModel as $transaction) {
                $beanstalkJobId = BeanstalkJob::createBulkPaymentSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
                self::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId
                ], 'id=:id', [':id' => $transaction['id']]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Transaction Scheduler Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
      public function createFailedSchedulerJobDaily($paymentGateway)
    {
        try {
            $params = [
                'selectCols' => 'bulk_transaction.id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'inPayStatus' => [
                    self::TYPE_STATUS_FAILED,
                ],
                'bankType' => $paymentGateway,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_DESC
                ],
               'InEqualCreatedOn' => [strtotime('-2 days'),strtotime('-7 days'),strtotime('-15 days')],
                'resultCount' => caching\ModelCache::RETURN_ALL,
            ];
            
            $transactionModel = self::findByParams($params);
            
            if ($transactionModel == NULL) {
                return FALSE;
            }
            
            foreach ($transactionModel as $transaction) {
                $beanstalkJobId = BeanstalkJob::createBulkPaymentSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
                self::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId
                ], 'id=:id', [':id' => $transaction['id']]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Transaction Scheduler Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }
    
    public function processScheduler($transactionIds, $paymentApi)
    {
        if (empty($transactionIds) || empty($paymentApi)) {
            return FALSE;
        }
        
        try {
            LogSchedular::saveLogScheduler($transactionIds, LogSchedular::TYPE_BULK_TRANSACTION);
            if ($paymentApi == \common\models\Transaction::PAYMENT_TYPE_BOI) {
                $this->processBoiScheduler($transactionIds, $paymentApi);
            } else {
                $this->processPayuScheduler($transactionIds, $paymentApi);
            }
        }
        catch (\Exception $ex) {
            $this->schedulerJobError = 'Bulk Transaction Error - ' . $ex->getMessage();
           // Transaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id IN(' . implode(',', $transactionIds) . ')');
            BulkTransaction::updateAll(['failed_msg' => $ex->getMessage(),'is_processed' => self::IS_PROCESSED_FAILED],'id=:id', [':id' => $transactionIds]);
            return FALSE;
        }

        return TRUE;
    }
    
    public static function getIsconsumedStatus()
    {
        return [
            self::IS_CONSUMED_YES => 'Yes',
            self::IS_CONSUMED_NO => 'No',
            self::IS_CONSUMED_REFUND => 'Refunded',
            self::IS_CONSUMED_REFUND_INITIATED => 'Refund Initiated',
            self::IS_CONSUMED_REFUND_REJECTED => 'Refund Rejected',
            self::IS_CONSUMED_REFUND_FAILED => 'Refund Failed',
        ];
    }
    
    public static function changeISConsumed($transactionId, $isConsumedStatus)
    {
        $transactionModel = self::findById($transactionId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if(empty($transactionModel)){
            return false;
        }
        if($transactionModel->is_consumed == $isConsumedStatus){
            return true;
        }
        $transactionModel->is_consumed = $isConsumedStatus;
        
        return $transactionModel->save(true, ['is_consumed']);
    }
    
    public static function updateAfterPaymentSuccess($bulkTransactionModel)
    {
        set_time_limit(0);
        $bulkTransactionDetails = BulkTransactionDetail::findByBulkTransactionId($bulkTransactionModel->id, [
            'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        $i = 1;
        foreach ($bulkTransactionDetails as $key => $bulkTransactionDetail) {
            $studentFeeModel = StudentFee::findById($bulkTransactionDetail['student_fee_id']);
            if($i <= 9){
                $transactionId =  $bulkTransactionModel->transaction_id . '-0'. $i;
            }
            else{
                $transactionId =  $bulkTransactionModel->transaction_id . '-'. $i;
            }
            
            $data = [
                'gateway_id' => $bulkTransactionDetail['student_id']."_".$bulkTransactionModel->gateway_id,
                'transaction_id' => $transactionId,
                'admission_type' => $studentFeeModel['admission_type'],
                'student_id' => $bulkTransactionDetail['student_id'],
                'student_fees_id' => $bulkTransactionDetail['student_fee_id'],
                // 'type' => $bulkTransactionModel->bank_type,
                // 'amount' => $studentFeeModel['total_fee'],
                // 'response_amount' => $studentFeeModel['total_fee'],
                'type' => Transaction::PAYMENT_TYPE_BULK,
                'amount' => $studentFeeModel['total_fee'],
                'response_amount' => $studentFeeModel['total_fee'],
                'status' => $bulkTransactionModel->status,
                'response' => NULL, //$bulkTransactionModel->response,
                'requested_data' => NULL, //$bulkTransactionModel->request,
                'requested_data' => NULL, //$bulkTransactionModel->request,
                'is_consumed' => $bulkTransactionModel->is_consumed,
            ];

            $transactionObj = new Transaction;
            $transactionModel = $transactionObj->saveRecord($data, true);
            $i = $i + 1;

            Transaction::updateStudentFee($transactionModel->student_id, $transactionModel->student_fees_id, $transactionModel->id);
        }
    }
    
}
