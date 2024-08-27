<?php

namespace common\models;

use Yii;
use common\models\base\OtherTransaction as BaseOtherTransaction;
use yii\helpers\ArrayHelper;

/**
 * Description of Transaction
 *
 * @author Ravi
 */
class OtherTransaction extends BaseOtherTransaction
{
    const TYPE_PAYU = 'PAYU';
    const TYPE_ICICI = 'ICICI';
    const TYPE_CSC = 'CSC';
    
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
    
    const PAYMENT_SUCCESS = 'success';
    const PAYMENT_FAILURE = 'failure';
    
    const IS_CONSUMED_YES = 1;
    const IS_CONSUMED_NO = 0;
    const IS_CONSUMED_REFUND = 2;
    const IS_CONSUMED_REFUND_INITIATED = 3;
    const IS_CONSUMED_REFUND_REJECTED = 4;
    const IS_CONSUMED_REFUND_FAILED = 5;
    
    const LIMIT = 600;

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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['type', 'response', 'requested_data', 'failed_msg', 'gateway_id', 'transaction_id', 'status']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'type' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                        'requested_data' => 'cleanEncodeUTF8',
                        'failed_msg' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'transaction_id' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'type' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                        'requested_data' => 'cleanEncodeUTF8',
                        'failed_msg' => 'cleanEncodeUTF8',
                        'gateway_id' => 'cleanEncodeUTF8',
                        'transaction_id' => 'cleanEncodeUTF8',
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
                if(!empty($this->response) && !empty($changedAttributes)) {
                    $logTransaction = new \common\models\LogTransaction();
                    $logTransaction->type = LogTransaction::TYPE_OTHER_TRANSACTION;
                    $logTransaction->gateway_id = (string)$this->gateway_id;
                    $logTransaction->transaction_id = $this->id;
                    $logTransaction->request = $changedAttributes['request'] ?? $this->request;
                    $logTransaction->response_amount = $changedAttributes['response_amount'] ?? $this->response_amount;
                    $logTransaction->status = $changedAttributes['status'] ?? $this->status;
                    $logTransaction->response = $changedAttributes['response'] ?? $this->response;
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
        
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['joinOtherFee'])) {
            $modelAQ->{$params['joinOtherFee']}('other_fee', 'other_fee.id = other_transaction.other_fees_id');
            if (isset($params['module'])) {
                $modelAQ->andWhere('other_fee.module =:module', [':module' => $params['module']]);
            }
            if (isset($params['inModule'])) {
                $modelAQ->andWhere(['IN', 'other_fee.module', $params['inModule']]);
            }
        }

        if (isset($params['referenceId'])) {
            $modelAQ->andWhere($tableName . '.reference_id =:referenceId', [':referenceId' => $params['referenceId']]);
        }
        
        if (isset($params['otherFeeId'])) {
            $modelAQ->andWhere($tableName . '.other_fees_id =:otherFeeId', [':otherFeeId' => $params['otherFeeId']]);
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }
        
        if (isset($params['referenceType'])) {
            $modelAQ->andWhere($tableName . '.reference_type =:referenceType', [':referenceType' => $params['referenceType']]);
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
        
        if (isset($params['notPayStatus'])) {
            $modelAQ->andWhere($tableName.'.status != :notPayStatus', [':notPayStatus' => $params['notPayStatus']]);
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
            $modelAQ->andWhere(['>=', $tableName.'.created_on', $params['lessCreatedOn']]);
        }
        
        if (isset($params['isProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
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
    
    public static function findByReferenceId($referencetId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['referenceId' => $referencetId], $params));
    }

    public static function findByOtherFeeId($otherFeeId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['otherFeeId' => $$otherFeeId], $params));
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
            $exists = OtherTransaction::find()->where('transaction_id = :transactionId ', [':transactionId' => $transactionId])->exists();
            if (!$exists) {
                break;
            }
        }
        return $transactionId;
    }

    public function createTransaction($data)
    {
        try {
            $model = new OtherTransaction;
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
    
//    public static function getStudentTransactions($studentId)
//    {
//        $data = self::find()->where(['student_id' => $studentId, 'status' => self::TYPE_STATUS_PAID])->asArray()->one();
//        if(empty($data)){
//            throw new \components\exceptions\AppException('No paid data found !!');
//        }
//        $responseMode = json_decode($data['response'], true);
//        if(!empty($responseMode['mode'])){
//            $data['payment_mode'] = self::getPaymentModeName($responseMode['mode']);
//        }else{
//            $data['payment_mode'] = $data['type'];
//        }
//        return $data;
//    }
    
    
    public static function getTransactionsById($transactionId)
    {
        $data = self::find()->where(['id' => $transactionId])->asArray()->one();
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
    
    public static function getAllTransaction($referenceId, $params = [])
    {
        $queryParams = [
            'selectCols' => ['other_transaction.*', 'other_fee.module'],
            'joinOtherFee' => 'leftJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        
        $transactionData = self::findByReferenceId($referenceId, \yii\helpers\ArrayHelper::merge($queryParams, $params));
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
    
    public static function getAllSuccessfulTransaction($referenceId, $params = [])
    {
        $queryParams = [
            'selectCols' => ['other_transaction.*', 'other_fee.module'],
            'joinOtherFee' => 'leftJoin',
            'inPayStatus' => [self::TYPE_STATUS_PAID, self::TYPE_STATUS_FAILED],
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ];
        
        $transactionData = self::findByReferenceId($referenceId, \yii\helpers\ArrayHelper::merge($queryParams, $params));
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
            $subQuery = (new \yii\db\Query())->select([new \yii\db\Expression('1')])
                ->from('student_fee')
                ->andWhere('student_fee.id = transaction.student_fees_id')
                ->andWhere(['IN', 'student_fee.module', [
                    StudentFee::MODULE_REGISTRATION,
                    StudentFee::MODULE_SHORT_FEE,
                    StudentFee::MODULE_RE_APPEAR,
                    StudentFee::MODULE_EXAM_FEE,
                    StudentFee::MODULE_RECHECK_FEE,
                    StudentFee::MODULE_ONDEMAND_BOOK,
                    StudentFee::MODULE_TMA_FEE,
                    StudentFee::MODULE_E_SERVICES,
                    StudentFee::MODULE_RESULT_CORRECTION
                ]]);
           
                $cols = [
                    "transaction.id"
                ];
                $query = (new \yii\db\Query())->select($cols)->distinct()
                ->from('transaction')
                ->andWhere('transaction.type =:type', [':type' => $paymentGateway])
                ->andWhere(['IN', 'transaction.status', [self::TYPE_STATUS_FOR_CREATED,self::TYPE_STATUS_PENDING,self::TYPE_STATUS_FAILED]])
                ->andWhere('transaction.created_on =:createdOn', [':createdOn' => (time()- 1800)])
                ->andWhere('transaction.is_processed =:isProcessed', [':isProcessed' => self::IS_NOT_PROCESS])
                ->andWhere(['exists', $subQuery]);
                $transactionModel = $query->all();
                
            if ($transactionModel == NULL) {
                return FALSE;
            }

            $transactionData = ArrayHelper::getColumn($transactionModel, 'id');
            
            $transactionArr = array_chunk($transactionData, 200);
            if (!empty($transactionArr)) {
                foreach ($transactionArr as $transaction) {
                    $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction, 'paymentApi' => $paymentGateway]);

                    Transaction::updateAll([
                        'is_processed' => self::IS_READY_TO_PROCESS,
                        'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $transaction) . ')');
                }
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
            LogSchedular::saveLogScheduler($transactionIds, LogSchedular::TYPE_OTHER_TRANSACTION);
            $this->processPayuScheduler($transactionIds, $paymentApi);
        }
        catch (\Exception $ex) {
            $this->schedulerJobError = 'Transaction Error - ' . $ex->getMessage();
            OtherTransaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id IN(' . implode(',', $transactionIds) . ')');
            return FALSE;
        }

        return TRUE;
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
        $transactionModel = OtherTransaction::findByParams([
                    'selectCols' => [
                        'other_transaction.id', 'other_transaction.transaction_id'
                    ],
                    'inIds' => $transactionIds,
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
            OtherTransaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id IN(' . implode(',', $transactionIds) . ')');
            throw new \components\exceptions\AppException('No Response Captured from payu');
        }

        foreach ($payuObj->response['transaction_details'] as $txnId => $response) {

            if (isset($response['status']) && $response['status'] == self::PAYMENT_SUCCESS) {
                
                $model = OtherTransaction::findByParams(['transactionId' => $txnId]);
                if ($model === NULL) {
                    continue;
                }

                try {
                    $updateAttr = [
                        'gateway_id' => $response['mihpayid'],
                        'response_amount' => $response['amt'],
                        'status' => self::TYPE_STATUS_PAID,
                        'response' => \yii\helpers\Json::encode($response),
                        'is_consumed' => self::IS_CONSUMED_YES,
                        'is_processed' => self::IS_PROCESSED
                    ];

                    OtherTransaction::updateAll($updateAttr, 'id=:id', [':id' => $model['id']]);
                    
                    OtherFee::processAfterSuccessfullPayment([
                        'studyCenterId' => $model['reference_id'], 
                        'otherFeeId' => $model['other_fees_id']
                    ]);
                }
                catch (\Exception $ex) {
                    \Yii::error('SQS Transaction Error - ' . $model['id'] . ':' . $ex->getMessage());
                    $this->updateFailedTransaction($model['id'], $ex->getMessage());
                    continue;
                }
            }
            else {
                OtherTransaction::updateAll([
                    'status' => self::TYPE_STATUS_FAILED,
                    'is_processed' => self::IS_PROCESSED
                ], 'transaction_id =:transactionId', [':transactionId' => $txnId]);
            }
        }
        
        return TRUE;
    }

    public function updateProcessedTransaction($id, $status, $message = NULL)
    {
        OtherTransaction::updateAll(['status' => $status, 'is_processed' => self::IS_PROCESSED, 'failed_msg' => $message], 'id=:id', [':id' => $id]);
    }

    public function updateFailedTransaction($id, $message = NULL)
    {
       OtherTransaction::updateAll(['status' =>  self::TYPE_STATUS_FAILED, 'is_processed' => self::IS_PROCESSED_FAILED, 'failed_msg' => $message], 'id=:id', [':id' => $id]);  
    }
    
    public static function updateStudentFee($studentId, $studentFeeId, $transactionId)
    {
        $studentFeeModel = StudentFee::findById($studentFeeId, [
                    'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($studentFeeModel == NULL) {
           throw new \components\exceptions\AppException('Student Fee ID :' . $studentFeeId . ' not found.');
        }

        $studentFeeModel->status = StudentFee::STATUS_PAID;
        if (!$studentFeeModel->save(TRUE, ['status'])) {
            throw new \components\exceptions\AppException(\yii\helpers\Json::errorSummary($studentFeeModel->errors));
        }

        // Check Payment type is admission or registeration then update student paid flag
        if ($studentFeeModel->module == StudentFee::MODULE_REGISTRATION) {

            $studentModel = Student::findById($studentId, [
                        'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($studentModel == NULL) {
                throw new \components\exceptions\AppException('Student ID :' . $studentId . ' not found.');
            }

            $studentModel->pay_status = Student::PAY_STATUS_PAID;
            if (!$studentModel->save(TRUE, ['pay_status'])) {
                throw new \components\exceptions\AppException(\yii\helpers\Json::errorSummary($studentModel->errors));
            }

            //Check student transaction already consumed or not.
            $transParams = [
                'joinStudentFee' => 'innerJoin',
                'module' => StudentFee::MODULE_REGISTRATION,
                'isConsumed' => self::IS_CONSUMED_YES
            ];

            $transactionModel = Transaction::findByStudentId($studentId, $transParams);
            if ($transactionModel == NULL) {
                Transaction::updateAll(['is_consumed' => self::IS_CONSUMED_YES], 'id=:id', [':id' => $transactionId]);
            }
        }
        elseif ($studentFeeModel->module == StudentFee::MODULE_SHORT_FEE
                || $studentFeeModel->module == StudentFee::MODULE_EXAM_FEE
                || $studentFeeModel->module == StudentFee::MODULE_RECHECK_FEE) {
            Student::processAfterShortFeePayment($studentFeeId);
        }
        elseif ($studentFeeModel->module == StudentFee::MODULE_RE_APPEAR) {
            $transactionModel = Transaction::findById($transactionId);
            if ($transactionModel !== NULL) {
                $transactionData = \yii\helpers\Json::decode($transactionModel['requested_data'], TRUE);
                if(!empty($transactionData['onDemandData'])) {
                    ExamOnDemand::addReappearRecord($studentId, $transactionData['onDemandData']);
                }
            }
        }
        
        return TRUE;
    }
    
    /**
     * Returns Not Processed transactions for a particular module. 
     * @param type $params
     */
    public static function getExistingTransaction($params = [])
    {
        if(empty($params)){
            return;
        }
        
        if(empty($params['referenceId']) || empty($params['module'])){
            return;
        }
        
        $otherFee = \common\models\OtherFee::findByReferenceId($params['referenceId'], [
            'payStatus' => \common\models\OtherFee::STATUS_UNPAID,
            'module' => $params['module'],
            'type' => $params['referenceType']
        ]);
        
        if(empty($otherFee)){
            throw new \components\exceptions\AppException("No Pending {$params['module']} Fee found");
        }
        
        $otherTransactions = \common\models\OtherTransaction::findByReferenceId($params['referenceId'], [
            'otherFeeId' => $otherFee['id'],
            'payStatus' => \common\models\OtherTransaction::TYPE_STATUS_FOR_CREATED,
            'isProcessed' => \common\models\OtherTransaction::IS_NOT_PROCESS,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);

        if(empty($otherTransactions)){
            $readyToProcessTransactions = \common\models\OtherTransaction::findByReferenceId($params['referenceId'], [
                'otherFeeId' => $otherFee['id'],
                'payStatus' => \common\models\OtherTransaction::TYPE_STATUS_FOR_CREATED,
                'isProcessed' => \common\models\OtherTransaction::IS_READY_TO_PROCESS,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if(!empty($readyToProcessTransactions)){
                throw new \components\exceptions\AppException('Your Previous transactions are under process. if your payment does not get updated within 30 minutes, then reinitiate the payment process again');
            }
            return;
        }
        return $otherTransactions;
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
}
