<?php

namespace common\models;

use Yii;
use common\models\base\Transaction as BaseTransaction;
use yii\helpers\ArrayHelper;

/**
 * Description of Transaction
 *
 * @author Ravi
 */
class Transaction extends BaseTransaction
{
    const TYPE_PAYU = 'PAYU';
    const TYPE_ICICI = 'ICICI';
    const TYPE_STATUS_PAID = 'PAID';
    const TYPE_STATUS_FAILED = 'FAILED';
    const TYPE_STATUS_PENDING = 'PENDING';
    const TYPE_STATUS_FOR_APPROVAL = 'APPROVAL';
    const TYPE_STATUS_FOR_CREATED = 'CREATED';
    const MODULE_FEE = 'FEE';
    const MODULE_REGISTRATION = 'REGISTRATION';
    
    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    
    const PAYMENT_TYPE_UBI = 'UBI';
    const PAYMENT_TYPE_IDBI = 'IDBI';
    const PAYMENT_TYPE_HDFC = 'HDFC';
    
    const LIMIT = 100;

    public $error;
    
    private $payuPrefix = 'PU-';
    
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
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['joinStudentFee'])) {
            $modelAQ->{$params['joinStudentFee']}('student_fee', 'student_fee.id = transaction.student_fees_id');
            if (isset($params['module'])) {
                $modelAQ->andWhere('student_fee.module =:module', [':module' => $params['module']]);
            }
            if (isset($params['inModule'])) {
                $modelAQ->andWhere(['IN', 'student_fee.module', $params['inModule']]);
            }
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['studentFeeId'])) {
            $modelAQ->andWhere($tableName . '.student_fees_id =:studentFeeId', [':studentFeeId' => $params['studentFeeId']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }
        
        if (isset($params['payStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:payStatus', [':payStatus' => $params['payStatus']]);
        }
        
        if (isset($params['inIds'])) {
            $modelAQ->andWhere(['IN', $tableName.'.id', $params['inIds']]);
        }

         if (isset($params['inPayStatus'])) {
            $modelAQ->andWhere(['IN', $tableName.'.status', $params['inPayStatus']]);
        }

       
        
        if (isset($params['likeTransactionId'])) {
          $modelAQ->andFilterWhere(['like', $tableName.'.transaction_id', $params['likeTransactionId']]);
        }

        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }
        
        if (isset($params['transactionId'])) {
            $modelAQ->andWhere($tableName . '.transaction_id =:transactionId', [':transactionId' => $params['transactionId']]);
        }
        
        if (isset($params['transactionDate'])) {
                $modelAQ->andWhere(new \yii\db\Expression('FROM_UNIXTIME('.$tableName.'.created_on,"%Y-%m-%d")').'= :transactionDate', [':transactionDate' => date('Y-m-d', strtotime($params['transactionDate']))]);
        }

        if (isset($params['fromDate'])) {
            $modelAQ->andWhere(['>=', $tableName.'.created_on', strtotime($params['fromDate'])]);
        }

        if (isset($params['toDate'])) {
            $modelAQ->andWhere(['<=', $tableName.'.created_on', strtotime($params['toDate'])]);
        }
        
         if (isset($params['isProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
        }


        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);

    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findByType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }

    public function createTransactionId($perfix)
    {
        while (true)
        {
            $transactionId = $perfix . '_' . rand(10000, 99999999);
            $exists = Transaction::find()->where('transaction_id = :transactionId ', [':transactionId' => $transactionId])->exists();
            if (!$exists) {
                break;
            }
        }
        return $transactionId;
    }

    public function createTransaction($data)
    {
        try {
            $model = new Transaction;
            $model->isNewRecord = TRUE;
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

    public function createImportJob($limit = 500)
    {
        try {
            $params = [
                'selectCols' => 'id,created_at',
                'isProcessed' => self::RECORD_IS_NOT_PROCESS,
                'status' => self::TYPE_STATUS_FOR_CREATED,
                'limit' => $limit
            ];

            $transactionModel = self::findByParams($params);
            if ($transactionModel == NULL) {
                return FALSE;
            }
            
            $transactionList =[];
            
            foreach($transactionModel as $transaction){

                $currentTime = time();
                $transactionTime = $transaction['created_at'];
                $fetchedTime = 1800 + $transactionTime;
                if ($fetchedTime < $currentTime) {
                    $transactionList[$i] = $transaction['id'];
                }
            }

            $transactionData = $transactionList;//\yii\helpers\ArrayHelper::getColumn($transactionModel, 'id');

            //Create a Job
            $jobData = [
                'transactionIds' => $transactionData
            ];

            $jobId = \common\models\BeanstalkJob::createSyncTransactionJob($jobData);
            $updateArrs = [
                'is_processed' => self::RECORD_IS_READY_TO_PROCESS,
                'beanstalk_job_id' => $jobId,
            ];

            Transaction::updateAll($updateArrs);
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return TRUE;
    }

    public function saveFailedMessage($ids, $message)
    {
        $condition = (is_array($ids)) ? "id IN (" . implode(',', $ids) . ")" : "id = $ids";
        self::updateAll(['is_processed' => self::RECORD_IS_PROCESSED_FAILED, 'failed_msg' => $message], $condition);
    }

    public function retreiveTransactionDetails($transactionList)
    {
        if (empty($transactionList)) {
            return FALSE;
        }
        
        // intialize component for payu model
         Yii::$app->set('payu', [
            'class' => 'components\PayuMoney',
            'environment' => $integrationModel['field1'],
            'merchantKey' => $integrationModel['field2'],
            'merchantSalt' => $integrationModel['field3'],
        ]);

        foreach ($transactionList as $transactionId) {
            try {

                $params = [
                    'resultFormat' => 'array'
                ];
                $transactionModel = self::findById($transactionId, $params);
                if ($transactionModel === NULL) {
                    throw new \components\exceptions\AppException("Transaction Id not found.");
                }

                $status = self::TYPE_STATUS_FAILED;
                $isProcessed = self::RECORD_IS_PROCESSED_FAILED;

                if ($transactionModel['type'] === self::TYPE_PAYU) {

                    \Yii::$app->payu->retrievesOrder($transactionModel['transaction_id']);
                    $response = \yii\helpers\Json::encode(\Yii::$app->response); // response from payu
                    if (\Yii::$app->response['status']['statusCode'] == 'SUCCESS') { // success
                        $status = self::TYPE_STATUS_PAID;
                        $isProcessed = self::RECORD_IS_PROCESSED;
                    }
                    else if (\Yii::$app->response['status']['statusCode'] == 'DATA_NOT_FOUND') { // if blank
                        continue;
                    }
                }
                else {
                    //  icici bank
                    
                }

                Transaction::updateAll(['response' => $response, 'is_processed' => $isProcessed, 'status' => $status], 'id = :id', [':id' => $transactionModel['id']]);
            }
            catch (\Exception $ex) {
                $this->processFailed($transactionModel['id'], $ex->getMessage());
            }
        }
        return TRUE;
    }
    
    public static function getStudentTransactions($studentId)
    {
        $data = self::find()->where(['student_id' => $studentId, 'status' => self::TYPE_STATUS_PAID])->asArray()->one();
        if(empty($data)){
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($data['response'], true);
        if(!empty($responseMode['mode'])){
            $data['payment_mode'] = self::getPaymentModeName($responseMode['mode']);
        }else{
            $data['payment_mode'] = $data['type'];
        }
        return $data;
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

        public static function getTypeDropdown()
    {
        return [
            \common\models\StudentFee::PAYMENT_MODE_UBI => 'UBI',
            \common\models\StudentFee::PAYMENT_MODE_IDBI => 'IDBI',
            \common\models\StudentFee::PAYMENT_MODE_HDFC => 'HDFC',
            \common\models\StudentFee::PAYMENT_MODE_ICICI => 'ICICI',
            \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET => 'CSC WALLET'
        ];
    }
    
    public static function getStatusDropdown()
    {
        return [
            self::TYPE_STATUS_PAID => 'PAID',
            self::TYPE_STATUS_FAILED => 'FAILED',
            self::TYPE_STATUS_PENDING => 'PENDING',
            self::TYPE_STATUS_FOR_APPROVAL => 'APPROVAL',
            self::TYPE_STATUS_FOR_CREATED => 'CREATED'
        ];
    }
    
    public static function getAllSuccessfulTransaction($studentId, $params = [])
    {
        $queryParams = [
            'selectCols' => ['transaction.*', 'student_fee.module'],
            'payStatus' => self::TYPE_STATUS_PAID,
            'joinStudentFee' => 'leftJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        
        $transactionData = self::findByStudentId($studentId, \yii\helpers\ArrayHelper::merge($queryParams, $params));
        foreach ($transactionData as $key => $value) {
            $responseMode = json_decode($value['response'], true);
            if (!empty($responseMode['mode'])) {
                $transactionData[$key]['payment_mode'] = self::getPaymentModeName($responseMode['mode']);
            }
            else {
                $transactionData[$key]['payment_mode'] = '';
            }
        }
        return $transactionData;
    }

    public static function getFailedTransactionByStudentId($studentId, $params =[])
    {
        $queryParams = [
            'selectCols' => ['transaction.*', 'student_fee.module'],
            'inPayStatus' => [
                self::TYPE_STATUS_FAILED,
                self::TYPE_STATUS_PENDING,
                self::TYPE_STATUS_FOR_APPROVAL
            ],
            'joinStudentFee' => 'leftJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];

        $transactionData = self::findByStudentId($studentId, \yii\helpers\ArrayHelper::merge($queryParams, $params));
        foreach($transactionData as $key => $value){
            $responseMode = json_decode($value['response'], true);
            if(!empty($responseMode['mode'])){
                $transactionData[$key]['payment_mode'] =  self::getPaymentModeName($responseMode['mode']);
            }else{
                $transactionData[$key]['payment_mode'] = '';
            }
        }
        return $transactionData;
    }
    
    public function createSchedulerJob($paymentGateway)
    {
        try {
            $params = [
                'selectCols' => 'transaction.id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'inPayStatus' => [
                    self::TYPE_STATUS_FOR_CREATED,
                    self::TYPE_STATUS_PENDING,
                    self::TYPE_STATUS_FOR_APPROVAL,
                    self::TYPE_STATUS_FAILED
                ],
                'type' => $paymentGateway,
                'joinStudentFee' => 'innerJoin',
                'inModule' => [
                    StudentFee::MODULE_ADMISSION,
                    StudentFee::MODULE_REGISTRATION
                ],
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_DESC
                ],
                'resultCount' => caching\ModelCache::RETURN_ALL
            ];

            $transactionModel = self::findByParams($params);
            if ($transactionModel == NULL) {
                return FALSE;
            }

            $transactionData = ArrayHelper::getColumn($transactionModel, 'id');
            $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transactionData, 'paymentApi' => $paymentGateway]);

            Transaction::updateAll([
                'is_processed' => self::IS_READY_TO_PROCESS,
                'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $transactionData) . ')');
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

        if ($paymentApi == self::PAYMENT_TYPE_UBI) {
            return $this->processPayuScheduler($transactionIds, $paymentApi);
        }

        return FALSE;
    }

    /**
     * Payment Verification by payu
     * https://documentation.payubiz.in/check-status-apis/
     * 
     * @param type $transactionIds
     * @param type $paymentApi
     * @return boolean
     */
    public function processPayuScheduler($transactionIds, $paymentApi)
    {
        $transactionModel = Transaction::findByParams([
                    'selectCols' => [
                        'transaction.id', 'transaction.transaction_id'
                    ],
                    'inIds' => $transactionIds,
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);
        
        if ($transactionModel == NULL || empty($transactionModel)) {
            $this->schedulerJobError = 'Sorry, Transaction Model cannot be null';
            return FALSE;
        }
     
        $payuObj = new \components\PayuMoney(['paymentMethod' => $paymentApi]);
        $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');
        $payuObj->verifyPayment($pendingTransactionIds);
        if($payuObj->response !== NULL && !empty($payuObj->response)) {
            
          
            foreach ($payuObj->response['transaction_details'] as $response) {
                $transactionId = $response['txnid'];
                $paymentStatus = $response['status'];
                
                $model = Transaction::findByParams(['transactionId' => $transactionId]);
                if ($model === NULL) {
                    continue;
                }
  
                //Success Transaction Captured Only
                if ($paymentStatus === 'success') {
                    $transaction = \Yii::$app->db->beginTransaction();
                    try {
                        $updateAttr = [
                            'response_amount' => $response['amt'],
                            'status' => self::TYPE_STATUS_PAID,
                            'response' => \yii\helpers\Json::encode($response),
                            'is_processed' => self::IS_PROCESSED
                        ];

                        Transaction::updateAll($updateAttr, 'id=:id', [':id' => $model['id']]);
                        (new TransactionLog)->saveResponseData($model['id'], $response);
                        Student::processAfterRegistrationPayment([
                            'studentId' => $model['student_id'],
                            'studentFeeId' => $model['student_fees_id']
                        ]);
                        $transaction->commit();
                    }
                    catch (\Exception $ex) {
                        $transaction->rollBack();
                        $this->updateFailedTransaction($model['id'], $ex->getMessage());
                        continue;
                    }
                }
                else {
                   $this->updateProcessedTransaction($model['id'], self::TYPE_STATUS_FAILED, $response['field9']); 
                }
            }
        }
        return TRUE;
    }
    
    public function updateProcessedTransaction($id, $status, $message = NULL)
    {
        Transaction::updateAll(['status' => $status, 'is_processed' => self::IS_PROCESSED, 'failed_msg' => $message], 'id=:id', [':id' => $id]);
    }

    public function updateFailedTransaction($id, $message = NULL)
    {
       Transaction::updateAll(['status' =>  self::TYPE_STATUS_FAILED, 'is_processed' => self::IS_PROCESSED_FAILED, 'failed_msg' => $message], 'id=:id', [':id' => $id]);  
    }

    public static function getExistingTransaction($params = [])
    {
        if(empty($params)){
            return;
        }
        
        if(empty($params['studentId']) || empty($params['module'])){
            return;
        }
        
        $studentFee = \common\models\StudentFee::findByStudentId($params['studentId'], [
            'payStatus' => \common\models\StudentFee::STATUS_UNPAID,
            'module' => $params['module'],
        ]);
        
        if(empty($studentFee)){
            throw new \components\exceptions\AppException("No Pending {$params['module']} Fee found");
        }
        
        $studentTransactions = \common\models\Transaction::findByStudentId($params['studentId'], [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'studentFeeId' => $studentFee['id'],
            'payStatus' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
            'isProcessed' => \common\models\Transaction::IS_NOT_PROCESS
        ]);

        if(empty($studentTransactions)){
            return;
        }
        
        return $studentTransactions;
    }

}
