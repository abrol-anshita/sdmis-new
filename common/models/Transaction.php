<?php

namespace common\models;

use common\models\base\Transaction as BaseTransaction;
use common\models\caching\ModelCache;
use common\models\LogSchedular;
use components\Helper;
use Exception;
use Yii;

/**
 * Description of Transaction
 *
 * @author Ravi
 */
class Transaction extends BaseTransaction
{
    const TYPE_PAYU = 'PAYU';
    const TYPE_ICICI = 'ICICI';
    const TYPE_CSC = 'CSC';
    const TYPE_CCAVENUE = 'CCAVENUE';

    const TYPE_STATUS_PAID = 'PAID';
    const TYPE_STATUS_FAILED = 'FAILED';
    const TYPE_STATUS_PENDING = 'PENDING';
    const TYPE_STATUS_FOR_APPROVAL = 'APPROVAL';
    const TYPE_STATUS_FOR_CREATED = 'CREATED';
    const MODULE_FEE = 'FEE';
    const MODULE_REGISTRATION = 'REGISTRATION';

    const UNMAPPED_STATUS_1 = 'userCancelled';
    const UNMAPPED_STATUS_2 = 'bounced';
    const UNMAPPED_STATUS_3 = 'dropped';
    const UNMAPPED_STATUS_4 = 'failed';
    const UNMAPPED_STATUS_5 = 'autoRefund';

    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const IS_PROCESSED_RECHECK = 3;

    const PAYMENT_TYPE_UBI = 'UBI';
    const PAYMENT_TYPE_IDBI = 'IDBI';
    const PAYMENT_TYPE_HDFC = 'HDFC';
    const PAYMENT_TYPE_IHDFC = 'IHDFC';
    const PAYMENT_MODE_SYNDICATE = 'SYNDICATE';
    const PAYMENT_TYPE_ICICI = 'ICICI';
    const PAYMENT_TYPE_CSC = 'CSC';
    const PAYMENT_TYPE_BOI = 'BOI';
    const PAYMENT_TYPE_BULK = 'BULK';
    const PAYMENT_TYPE_OFFLINE = 'OFFLINE';
    const PAYMENT_TYPE_CCAVENUE = 'CCAVENUE';

    const PAYMENT_SUCCESS = 'success';
    const PAYMENT_FAILURE = 'failure';
    const PAYMENT_PENDING = 'pending';

    const ICICI_SUCCESS_1 = 'Success';
    const ICICI_SUCCESS_2 = 'RIP';
    const ICICI_SUCCESS_3 = 'SIP';
    const CSC_STATUS_SUCCESS = 'Success';
    const BOI_STATUS_SUCCESS = 'SUCCESS';
    const BOI_STATUS_SUCCESS_CODE = '0000';
    const BOI_STATUS_FAILED = 'FAILED';
    const BOI_STATUS_FAILED_CODE = '0300';
    const BOI_STATUS_ABORTED = 'FAILED';
    const BOI_STATUS_ABORTED_CODE = '0200';
    const BOI_STATUS_CHALLAN_GENERATED = 'CHALLAN_GENERATED';
    const BOI_STATUS_CHALLAN_INITIATED = 'CHALLAN_INITIATED';

    const CCAVENUE_SUCCESS = 'Success';
    const CCAVENUE_FAILURE  = 'Failure';
    const CCAVENUE_ABORTED  = 'Aborted';
    const CCAVENUE_INVALID  = 'Invalid';
    const CCAVENUE_TIMEOUT = 'Timeout';

    // ccavenue other order statuses ( specially on status api )
    const CCAVENUE_AUTO_CANCELLED     = "Auto-Cancelled";
    const CCAVENUE_REVERSED           = "Reversed";
    const CCAVENUE_AWAITED            = "Awaited";
    const CCAVENUE_CANCELLED          = "Cancelled";
    const CCAVENUE_CHARGEBACK         = "Chargeback";
    const CCAVENUE_FRAUD              = "Fraud";
    const CCAVENUE_INITIATED          = "Initiated";
    const CCAVENUE_REFUNDED           = "Refunded";
    const CCAVENUE_SHIPPED            = "Shipped";
    const CCAVENUE_SYSTEM_REFUND      = "System refund";
    const CCAVENUE_UNSUCCESSFUL       = "Unsuccessful";

    const IS_CONSUMED_YES = 1;
    const IS_CONSUMED_NO = 0;
    const IS_CONSUMED_REFUND = 2;
    const IS_CONSUMED_REFUND_INITIATED = 3;
    const IS_CONSUMED_REFUND_REJECTED = 4;
    const IS_CONSUMED_REFUND_FAILED = 5;

    const CURRENCY_INR = 'INR';
    const CURRENCY_USD = 'USD';

    const LIMIT = 50;

    const PORTAL_SDMIS = 'sdmis';

    public $error;

    private $payuPrefix = 'PU-';

    public $schedulerJobError;
    public $responseData;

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
                'attributes' => ['type', 'response', 'requested_data', 'failed_msg', 'gateway_id', 'transaction_id', 'status'],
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
                    ],
                ],
            ],
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (\Yii::$app->id == 'app-frontend') {
            // Send email notification to student regrading payment
            \Yii::$app->email->sendTransactionSuccessEmail($this->id);
        }

        try {
            if (!$insert) {
                //print_r($changedAttributes);exit;
                if (!empty($changedAttributes)) {
                    $logTransaction = new \common\models\LogTransaction();
                    $logTransaction->type = LogTransaction::TYPE_TRANSACTION;
                    $logTransaction->gateway_id = (string)$this->gateway_id;
                    $logTransaction->transaction_id = $this->id;
                    $logTransaction->request = $changedAttributes['requested_data'] ?? $this->requested_data;
                    $logTransaction->response_amount = $changedAttributes['response_amount'] ?? $this->response_amount;
                    $logTransaction->status = $changedAttributes['status'] ?? $this->status;
                    $logTransaction->response = $changedAttributes['responseData'] ?? $this->responseData;
                    if (!$logTransaction->save()) {
                        print_r($logTransaction->errors);
                        exit;
                    }
                }
            }
        } catch (\Exception $ex) {
            print_r($ex->getMessage());
        }

        return parent::afterSave($insert, $changedAttributes);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            if (is_array($params['id'])) {
                $modelAQ->andWhere(['IN', $tableName . '.id', $params['id']]);
            } else {
                $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
            }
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
            if (is_array($params['studentFeeId'])) {
                $modelAQ->andWhere(['IN', $tableName . '.student_fees_id', $params['studentFeeId']]);
            } else {
                $modelAQ->andWhere($tableName . '.student_fees_id =:studentFeeId', [':studentFeeId' => $params['studentFeeId']]);
            }
        }

        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }

        if (isset($params['notType'])) {
            $modelAQ->andWhere($tableName . '.type != :notType', [':notType' => $params['notType']]);
        }

        if (isset($params['payStatus'])) {
            if (is_array($params['payStatus'])) {
                $modelAQ->andWhere(['in', $tableName . '.status', $params['payStatus']]);
            } else {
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
            $modelAQ->andFilterWhere(['like', $tableName . '.transaction_id', $params['likeTransactionId']]);
        }

        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }

        if (isset($params['transactionId'])) {
            $modelAQ->andWhere($tableName . '.transaction_id =:transactionId', [':transactionId' => $params['transactionId']]);
        }

        if (isset($params['transactionDate'])) {
            $modelAQ->andWhere(new \yii\db\Expression('FROM_UNIXTIME(' . $tableName . '.created_on,"%Y-%m-%d")') . '= :transactionDate', [':transactionDate' => date('Y-m-d', strtotime($params['transactionDate']))]);
        }

        if (isset($params['fromDate'])) {
            $modelAQ->andWhere(['>=', $tableName . '.created_on', strtotime(date('Y-m-d H:i:s', strtotime($params['fromDate'])))]);
        }

        if (isset($params['toDate'])) {
            $modelAQ->andWhere(['<=', $tableName . '.created_on', strtotime(date('Y-m-d 23:59:59', strtotime($params['toDate'])))]);
        }

        if (isset($params['lessCreatedOn'])) {
            $modelAQ->andWhere(['<=', $tableName . '.created_on', $params['lessCreatedOn']]);
        }

        if (isset($params['greaterCreatedOn'])) {
            $modelAQ->andWhere(['>=', $tableName . '.created_on', $params['greaterCreatedOn']]);
        }

        if (isset($params['inEqualCreatedOn'])) {
            $modelAQ->andWhere(['IN', $tableName . '.created_on', $params['inEqualCreatedOn']]);
        }

        if (isset($params['equalCreatedOn'])) {
            $modelAQ->andWhere(['=', $tableName . '.created_on', $params['equalCreatedOn']]);
        }

        if (isset($params['isProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
        }

        if (isset($params['runScheduler'])) {
            $modelAQ->andWhere([
                'or',
                [$tableName . '.is_processed' => Transaction::IS_NOT_PROCESS],
                [$tableName . '.is_processed' => Transaction::IS_PROCESSED],

            ]);
        }

        if (isset($params['notRecheckProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed !=:notRecheckProcessed', [':notRecheckProcessed' => $params['notRecheckProcessed']]);
        }

        if (isset($params['isConsumed'])) {
            $modelAQ->andWhere($tableName . '.is_consumed =:isConsumed', [':isConsumed' => $params['isConsumed']]);
        }

        if (isset($params['gatewayId'])) {
            $modelAQ->andWhere($tableName . '.gateway_id =:gatewayId', [':gatewayId' => $params['gatewayId']]);
        }

        $rawSql = $modelAQ->createCommand()->getRawSql();
        if ($rawSql == 'SELECT `transaction`.* FROM `transaction`') {
            throw new \components\exceptions\AppException('Transaction Model parameter empty case.');
        }
        //print_r($rawSql);exit;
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

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function findByStudentFeeId($studentFeeId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentFeeId' => $studentFeeId], $params));
    }

    public static function findByType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['type' => $type], $params));
    }

    public static function findByIsProcessed($isProcessed, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['isProcessed' => $isProcessed], $params));
    }

    public static function findByGatewayId($gatewayId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['gatewayId' => $gatewayId], $params));
    }

    public function createTransactionId()
    {
        while (true) {
            $transactionId = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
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
            $model->isNewRecord = true;
            $model->setAttributes($data);
            if (!$model->save()) {
                return false;
            }
        } catch (\Exception $ex) {
            echo $ex->getMessage();
            die;
            return false;
        }
        return $model->id;
    }

    public function saveRecord($data, $checkDuplicate = false)
    {
        $model = null;
        if ($checkDuplicate && is_array($data) && !empty($data['transaction_id'])) {
            $model = Transaction::findByTransactionId($data['transaction_id'], [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
        }

        if (!is_object($model)) {
            $model = new Transaction;
        }

        $model->attributes = $data;
        if (!$model->save()) {
            throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        return $model;
    }

    public static function getStudentTransactions($studentId)
    {
        $data = self::find()->where(['student_id' => $studentId, 'status' => self::TYPE_STATUS_PAID])->asArray()->one();
        if (empty($data)) {
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($data['response'], true);
        if (!empty($responseMode['mode'])) {
            $data['payment_mode'] = self::getPaymentModeName($responseMode['mode']);
        } else {
            $data['payment_mode'] = $data['type'];
        }
        return $data;
    }

    public static function getTransactionsById($transactionId)
    {
        $data = self::findById($transactionId, [
            'selectCols' => ['transaction.*', 'student_fee.*'],
            'joinStudentFee' => 'leftJoin',
        ]);
        if (empty($data)) {
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($data['response'], true);
        if (!empty($responseMode['mode'])) {
            $data['payment_mode'] = self::getPaymentModeName($responseMode['mode']);
        } else {
            $data['payment_mode'] = $data['type'];
        }
        return $data;
    }

    public static function getPaymentModeName($mode)
    {
        $data = self::getPaymentMode();
        if (array_key_exists($mode, $data)) {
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
            'CASH' => 'Cash Card',
        ];
    }

    public static function getTypeDropdown($removeOptions = [])
    {
        $list =  [
            \common\models\StudentFee::PAYMENT_MODE_UBI => 'UBI',
            \common\models\StudentFee::PAYMENT_MODE_IDBI => 'IDBI',
            \common\models\StudentFee::PAYMENT_MODE_HDFC => 'HDFC',
            \common\models\StudentFee::PAYMENT_MODE_IHDFC => 'INT. HDFC',
            \common\models\StudentFee::PAYMENT_MODE_ICICI => 'ICICI',
            \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET => 'CSC WALLET',
            \common\models\StudentFee::PAYMENT_MODE_CCAVENUE => 'CCAVENUE',
        ];

        if (!empty($removeOptions)) {
            $list = array_filter($list, function ($val) use ($removeOptions) {
                return !in_array($val, $removeOptions);
            });
        }
        return $list;
    }

    public static function getStatusDropdown()
    {
        return [
            self::TYPE_STATUS_PAID => 'PAID',
            self::TYPE_STATUS_FAILED => 'FAILED',
            self::TYPE_STATUS_PENDING => 'PENDING',
            self::TYPE_STATUS_FOR_APPROVAL => 'APPROVAL',
            self::TYPE_STATUS_FOR_CREATED => 'CREATED',
        ];
    }

    public static function getAllSuccessfulTransaction($studentId, $params = [])
    {
        if (empty($studentId)) {
            return [];
        }
        $queryParams = [
            'selectCols' => ['transaction.*', 'student_fee.module', 'student_fee.other_details'],
            'payStatus' => [self::TYPE_STATUS_PAID, self::TYPE_STATUS_FAILED, self::TYPE_STATUS_PENDING],
            'joinStudentFee' => 'innerJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'notType' => Transaction::PAYMENT_TYPE_OFFLINE
        ];
        if (!empty($params['paidOnly']) && $params['paidOnly'] == true) {
            $queryParams['payStatus'] = self::TYPE_STATUS_PAID;
        }

        if (!empty($params['createdTransactions']) && $params['createdTransactions'] == true) {
            $queryParams['payStatus'] = [self::TYPE_STATUS_PAID, self::TYPE_STATUS_FAILED, self::TYPE_STATUS_PENDING, self::TYPE_STATUS_FOR_CREATED];
        }
        $transactionData = self::findByStudentId($studentId, \yii\helpers\ArrayHelper::merge($queryParams, $params));
        foreach ($transactionData as $key => $value) {
            $studentFeeModel = StudentFee::findById($value['student_fees_id']);
            if (!empty($studentFeeModel)) {
                $transactionData[$key]['module'] = $studentFeeModel['module'];
            }
            $responseMode = json_decode($value['response'], true);
            if (!empty($responseMode['mode'])) {
                $transactionData[$key]['payment_mode'] = self::getPaymentModeName($responseMode['mode']);
            } else {
                $transactionData[$key]['payment_mode'] = '';
            }
            if (!empty($value['other_details'])) {
                $otherDetails = json_decode($value['other_details'], true);
                if (!empty($otherDetails[0]['eservice_id'])) {
                    $transactionData[$key]['eservice_id'] = $otherDetails[0]['eservice_id'];
                }
            }
        }
        return $transactionData;
    }

    public static function getFailedTransactionByStudentId($studentId, $params = [])
    {
        $queryParams = [
            'selectCols' => ['transaction.*', 'student_fee.module'],
            'inPayStatus' => [
                self::TYPE_STATUS_FAILED,
                self::TYPE_STATUS_PENDING,
                self::TYPE_STATUS_FOR_APPROVAL,
            ],
            'joinStudentFee' => 'leftJoin',
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ];

        $transactionData = self::findByStudentId($studentId, \yii\helpers\ArrayHelper::merge($queryParams, $params));
        foreach ($transactionData as $key => $value) {
            $responseMode = json_decode($value['response'], true);
            if (!empty($responseMode['mode'])) {
                $transactionData[$key]['payment_mode'] = self::getPaymentModeName($responseMode['mode']);
            } else {
                $transactionData[$key]['payment_mode'] = '';
            }
        }
        return $transactionData;
    }

    //    public function createSchedulerJob($paymentGateway)
    //    {
    //        try {
    //            $params = [
    //                'selectCols' => 'transaction.id',
    //                'isProcessed' => self::IS_NOT_PROCESS,
    //                'inPayStatus' => [
    //                    self::TYPE_STATUS_FOR_CREATED,
    //                    self::TYPE_STATUS_PENDING,
    //                    self::TYPE_STATUS_FAILED,
    //                    self::TYPE_STATUS_FOR_APPROVAL
    //                ],
    //                'type' => $paymentGateway,
    //                'joinStudentFee' => 'innerJoin',
    //                'inModule' => [
    //                    StudentFee::MODULE_REGISTRATION,
    //                    StudentFee::MODULE_SHORT_FEE,
    //                    StudentFee::MODULE_RE_APPEAR,
    //                    StudentFee::MODULE_EXAM_FEE,
    //                    StudentFee::MODULE_RECHECK_FEE
    //                ],
    //                'limit' => self::LIMIT,
    //                'orderBy' => [
    //                    'id' => SORT_DESC
    //                ],
    //                'lessCreatedOn' => (time()- 1800),
    //                'resultCount' => caching\ModelCache::RETURN_ALL
    //            ];
    //
    //            $transactionModel = self::findByParams($params);
    //            if ($transactionModel == NULL) {
    //                return FALSE;
    //            }
    //
    //            $transactionData = ArrayHelper::getColumn($transactionModel, 'id');
    //
    //            $transactionArr = array_chunk($transactionData, 200);
    //            if (!empty($transactionArr)) {
    //                foreach ($transactionArr as $transaction) {
    //                    $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction, 'paymentApi' => $paymentGateway]);
    //
    //                    Transaction::updateAll([
    //                        'is_processed' => self::IS_READY_TO_PROCESS,
    //                        'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $transaction) . ')');
    //                }
    //            }
    //        }
    //        catch (\Exception $ex) {
    //            \Yii::error('Transaction Scheduler Job Error - ' . $ex->getMessage());
    //        }
    //        return TRUE;
    //    }

    public  function createSchedulerJob($paymentGateway)
    {
        try {
            $params = [
                'selectCols' => 'transaction.id',
                //'isProcessed' => self::IS_NOT_PROCESS,
                //  'notRecheckProcessed' => self::IS_PROCESSED_RECHECK,
                'runScheduler' => true,
                'inPayStatus' => [
                    self::TYPE_STATUS_FOR_CREATED,
                    self::TYPE_STATUS_PENDING,
                    //  self::TYPE_STATUS_FAILED,
                    //                    self::TYPE_STATUS_FOR_APPROVAL
                ],
                'type' => $paymentGateway,
                'joinStudentFee' => 'innerJoin',
                'inModule' => [
                    StudentFee::MODULE_REGISTRATION,
                    StudentFee::MODULE_SHORT_FEE,
                    StudentFee::MODULE_RE_APPEAR,
                    StudentFee::MODULE_ONDEMAND_BOOK,
                    StudentFee::MODULE_EXAM_FEE,
                    StudentFee::MODULE_RECHECK_FEE,
                    StudentFee::MODULE_TMA_FEE,
                    StudentFee::MODULE_E_SERVICES,
                    StudentFee::MODULE_RESULT_CORRECTION
                ],
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_DESC,
                ],
                // 'greaterCreatedOn' => strtotime('-2 months'),
                'lessCreatedOn' => strtotime('-15 mins'),
                'resultCount' => caching\ModelCache::RETURN_ALL,
            ];

            $transactionModel = self::findByParams($params);

            // echo '<pre>'; print_r($transactionModel);die;
            if ($transactionModel == null) {
                return false;
            }
            foreach ($transactionModel as $transaction) {

                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
                try {
                    $dbTransaction = \Yii::$app->db->beginTransaction();
                    Transaction::updateAll([
                        'is_processed' => self::IS_READY_TO_PROCESS,
                        'beanstalk_job_id' => $beanstalkJobId,
                    ], ['id' => $transaction['id']]);
                    $dbTransaction->commit();
                } catch (\Exception $ex) {
                    $dbTransaction->rollBack();
                    throw new \components\exceptions\AppException($ex->getMessage());
                }
            }
        } catch (\Exception $ex) {
            echo $ex->getMessage();
            \Yii::error('Transaction Scheduler Job Error - ' . $ex->getMessage());
        }
        return true;
    }

    public function createFailedSchedulerJob($paymentGateway)
    {
        try {
            $params = [
                'selectCols' => 'transaction.id',
                'isProcessed' => self::IS_NOT_PROCESS,
                //  'notRecheckProcessed' => self::IS_PROCESSED_RECHECK,
                'inPayStatus' => [
                    self::TYPE_STATUS_PENDING,
                    self::TYPE_STATUS_FAILED
                ],
                'type' => $paymentGateway,
                'joinStudentFee' => 'innerJoin',
                'inModule' => [
                    StudentFee::MODULE_REGISTRATION,
                    StudentFee::MODULE_SHORT_FEE,
                    StudentFee::MODULE_RE_APPEAR,
                    StudentFee::MODULE_ONDEMAND_BOOK,
                    StudentFee::MODULE_EXAM_FEE,
                    StudentFee::MODULE_RECHECK_FEE,
                    StudentFee::MODULE_TMA_FEE,
                    StudentFee::MODULE_E_SERVICES,
                    StudentFee::MODULE_RESULT_CORRECTION
                ],
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_DESC,
                ],
                'greaterCreatedOn' => strtotime('-4 hours'),
                'lessCreatedOn' => strtotime('-15 mins'),

                'resultCount' => caching\ModelCache::RETURN_ALL,

            ];

            $transactionModel = self::findByParams($params);
            if ($transactionModel == null) {
                return false;
            }

            foreach ($transactionModel as $transaction) {

                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
                Transaction::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId,
                ], ['id' => $transaction['id']]);
            }
        } catch (\Exception $ex) {
            \Yii::error('Transaction Scheduler Job Error - ' . $ex->getMessage());
        }
        return true;
    }

    //    public function createFailedSchedulerJobOther($paymentGateway)
    //    {
    //        try {
    //            $params = [
    //                'selectCols' => 'transaction.id',
    //                'isProcessed' => self::IS_NOT_PROCESS,
    //                //  'notRecheckProcessed' => self::IS_PROCESSED_RECHECK,
    //                'inPayStatus' => [
    //                    self::TYPE_STATUS_FAILED,
    //                ],
    //                'type' => $paymentGateway,
    //                'joinStudentFee' => 'innerJoin',
    //                'inModule' => [
    //                    StudentFee::MODULE_REGISTRATION,
    //                    StudentFee::MODULE_SHORT_FEE,
    //                    StudentFee::MODULE_RE_APPEAR,
    //                    StudentFee::MODULE_ONDEMAND_BOOK,
    //                    StudentFee::MODULE_EXAM_FEE,
    //                    StudentFee::MODULE_RECHECK_FEE,
    //                    StudentFee::MODULE_TMA_FEE,
    //                    StudentFee::MODULE_E_SERVICES,
    //                    StudentFee::MODULE_RESULT_CORRECTION
    //                ],
    //                'limit' => self::LIMIT,
    //                'orderBy' => [
    //                    'id' => SORT_DESC,
    //                ],
    //                'greaterCreatedOn' => strtotime('-4 hours'),
    //                'lessCreatedOn' => strtotime('-15 mins'),
    //
    //                'resultCount' => caching\ModelCache::RETURN_ALL,
    //
    //            ];
    //
    //            $transactionModel = self::findByParams($params);
    //            if ($transactionModel == null) {
    //                return false;
    //            }
    //
    //            foreach ($transactionModel as $transaction) {
    //
    //                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
    //                Transaction::updateAll([
    //                    'is_processed' => self::IS_READY_TO_PROCESS,
    //                    'beanstalk_job_id' => $beanstalkJobId,
    //                ], 'id=:id', [':id' => $transaction['id']]);
    //            }
    //        } catch (\Exception$ex) {
    //            \Yii::error('Transaction Scheduler Job Error - ' . $ex->getMessage());
    //        }
    //        return true;
    //    }

    public function createFailedSchedulerJobDaily($paymentGateway)
    {
        try {
            $params = [
                'selectCols' => 'transaction.id',
                'isProcessed' => self::IS_NOT_PROCESS,
                //  'notRecheckProcessed' => self::IS_PROCESSED_RECHECK,
                'inPayStatus' => [
                    self::TYPE_STATUS_FAILED,
                ],
                'type' => $paymentGateway,
                'joinStudentFee' => 'innerJoin',
                'inModule' => [
                    StudentFee::MODULE_REGISTRATION,
                    StudentFee::MODULE_SHORT_FEE,
                    StudentFee::MODULE_RE_APPEAR,
                    StudentFee::MODULE_ONDEMAND_BOOK,
                    StudentFee::MODULE_EXAM_FEE,
                    StudentFee::MODULE_RECHECK_FEE,
                    StudentFee::MODULE_TMA_FEE,
                    StudentFee::MODULE_E_SERVICES,
                    StudentFee::MODULE_RESULT_CORRECTION
                ],
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_DESC,
                ],
                'InEqualCreatedOn' => [strtotime('-2 days'), strtotime('-7 days'), strtotime('-15 days')],

                'resultCount' => caching\ModelCache::RETURN_ALL,

            ];

            $transactionModel = self::findByParams($params);
            if ($transactionModel == null) {
                return false;
            }

            foreach ($transactionModel as $transaction) {

                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
                Transaction::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId,
                ], ['id' => $transaction['id']]);
            }
        } catch (\Exception $ex) {
            \Yii::error('Failed Transaction Scheduler Job Error - ' . $ex->getMessage());
        }
        return true;
    }

    //    public function createFailedSchedulerJobDailyOther($paymentGateway)
    //    {
    //        try {
    //            $params = [
    //                'selectCols' => 'transaction.id',
    //                'isProcessed' => self::IS_NOT_PROCESS,
    //                //  'notRecheckProcessed' => self::IS_PROCESSED_RECHECK,
    //                'inPayStatus' => [
    //                    self::TYPE_STATUS_FAILED,
    //                ],
    //                'type' => $paymentGateway,
    //                'joinStudentFee' => 'innerJoin',
    //                'inModule' => [
    //                    StudentFee::MODULE_REGISTRATION,
    //                    StudentFee::MODULE_SHORT_FEE,
    //                    StudentFee::MODULE_RE_APPEAR,
    //                    StudentFee::MODULE_ONDEMAND_BOOK,
    //                    StudentFee::MODULE_EXAM_FEE,
    //                    StudentFee::MODULE_RECHECK_FEE,
    //                    StudentFee::MODULE_TMA_FEE,
    //                    StudentFee::MODULE_E_SERVICES,
    //                    StudentFee::MODULE_RESULT_CORRECTION
    //                ],
    //                'limit' => self::LIMIT,
    //                'orderBy' => [
    //                    'id' => SORT_DESC,
    //                ],
    //                'InEqualCreatedOn' => [strtotime('-2 days'), strtotime('-7 days'), strtotime('-15 days')],
    //
    //                'resultCount' => caching\ModelCache::RETURN_ALL,
    //
    //            ];
    //
    //            $transactionModel = self::findByParams($params);
    //            if ($transactionModel == null) {
    //                return false;
    //            }
    //
    //            foreach ($transactionModel as $transaction) {
    //
    //                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob(['transactionData' => $transaction['id'], 'paymentApi' => $paymentGateway]);
    //                Transaction::updateAll([
    //                    'is_processed' => self::IS_READY_TO_PROCESS,
    //                    'beanstalk_job_id' => $beanstalkJobId,
    //                ], 'id=:id', [':id' => $transaction['id']]);
    //            }
    //        } catch (\Exception $ex) {
    //            \Yii::error('Failed Transaction Scheduler Job Error - ' . $ex->getMessage());
    //        }
    //        return true;
    //    }

    public function processScheduler($transactionIds, $paymentApi)
    {
        if (empty($transactionIds) || empty($paymentApi)) {
            return false;
        }

        try {
            // log transaction scheduler
            LogSchedular::saveLogScheduler($transactionIds, LogSchedular::TYPE_TRANSACTION);
            if ($paymentApi == self::PAYMENT_TYPE_ICICI) {
                $this->processIciciScheduler($transactionIds, $paymentApi);
            } elseif ($paymentApi == self::PAYMENT_TYPE_CSC) {
                $this->processCscScheduler($transactionIds, $paymentApi);
            } elseif ($paymentApi == self::PAYMENT_TYPE_BOI) {
                $this->processBoiScheduler($transactionIds, $paymentApi);
            } elseif ($paymentApi == self::PAYMENT_TYPE_CCAVENUE) {
                $this->processCCavenueScheduler($transactionIds, $paymentApi);
            } else {
                $this->processPayuScheduler($transactionIds, $paymentApi);
            }
        } catch (\Exception $ex) {
            $this->schedulerJobError = 'Transaction Error - ' . $ex->getMessage();
            // Transaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id IN(' . implode(',', $transactionIds) . ')');
            Transaction::updateAll(['failed_msg' => $ex->getMessage(), 'status' => self::TYPE_STATUS_FAILED, 'is_processed' => self::IS_PROCESSED], ['id' => $transactionIds]);
            return false;
        }

        return true;
    }

    /**
     * Payment Verification by CCavenue
     *
     * @param type $transactionIds
     * @param type $paymentApi
     * @return boolean
     */
    public function processCCavenueScheduler($transactionIds, $paymentApi)
    {
        $transactionModel = Transaction::findByParams([
            'selectCols' => [
                'transaction.id',
                'transaction.transaction_id',
            ],
            'id' => $transactionIds,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);

        if ($transactionModel == null || empty($transactionModel)) {
            throw new \components\exceptions\AppException('Sorry, Transaction Model cannot be null');
        }

        $obj = new \components\CCAvenue(['paymentMethod' => $paymentApi]);
        $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');

        // NOTE: $pendingTxid => transaction_id ( alphanumeric generated id )
        foreach ($pendingTransactionIds as $pendingTxid) {
            $responseData = $obj->checkStatus($pendingTxid);
            // if empty ccavenue response
            if (empty($responseData)) {
                Transaction::updateAll(
                    [
                        'status' => self::TYPE_STATUS_FAILED,
                        'is_processed' => self::IS_PROCESSED_FAILED,
                        'failed_msg' => 'No Response Captured from ccavenue'
                    ],
                    'transaction_id =:transactionId',
                    [':transactionId' => $pendingTxid]
                );
                continue;
            }

            // if($responseData['success'] == 111){
            //     Transaction::updateAll([
            //         // 'status' => self::TYPE_STATUS_FAILED,
            //         // 'is_processed' => self::IS_PROCESSED_FAILED,
            //         'failed_msg' => $responseData['error_message']
            //     ],
            //     'transaction_id =:transactionId', [':transactionId' => $pendingTxid]);
            //     continue;
            // }

            if ($responseData['success'] == 0) {
                Transaction::updateAll(
                    [
                        'status' => self::TYPE_STATUS_FAILED,
                        'is_processed' => self::IS_PROCESSED_FAILED,
                        'failed_msg' => $responseData['error_message']
                    ],
                    'transaction_id =:transactionId',
                    [':transactionId' => $pendingTxid]
                );
                continue;
            }

            $response = $responseData['response']; // set ccavenue response data 
            $txnId = $response['order_no'];

            $transaction = Transaction::findOne(['transaction_id' => $txnId]);
            if (empty($transaction)) {
                throw new \components\exceptions\AppException('Sorry, Transaction Id Not Found');
            }

            $params['id'] =  $transaction->id;
            $params['response'] = $response;
            $params['amt'] = $response['order_amt'];
            if (isset($response['order_status']) && $response['order_status'] == self::CCAVENUE_SUCCESS) {
                // updating transaction success
                $params['gateway_id'] = !empty($response['reference_no']) ? $response['reference_no'] : (
                    empty($transaction->gateway_id) ? null : $transaction->gateway_id
                );
                $this->_updateSuccessfulTransaction($params);

                try {
                    self::processAfterTransaction($transaction->student_id, $transaction->id);
                } catch (\Exception $ex) {
                    \Yii::error('SQS Transaction Error - ' . $transaction->id . ':' . $ex->getMessage());
                    $this->updateFailedTransaction($transaction->id, $ex->getMessage());
                    continue;
                }
            } elseif (in_array($response['order_status'], self::ccavenuePendingStatuses())) {
                $params['gateway_id'] = !empty($response['reference_no']) ? $response['reference_no'] : (
                    empty($transaction->gateway_id) ? null : $transaction->gateway_id
                );
                $this->_updatePendingTransaction($params);
            } else {
                $params['gateway_id'] = !empty($response['reference_no']) ? $response['reference_no'] : (
                    empty($transaction->gateway_id) ? null : $transaction->gateway_id
                );
                $this->_updateFailedTransaction($params);
            }
        }
        return true;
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
                'transaction.id',
                'transaction.transaction_id',
            ],
            //'inIds' => $transactionIds,
            'id' => $transactionIds,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);

        if ($transactionModel == null || empty($transactionModel)) {
            throw new \components\exceptions\AppException('Sorry, Transaction Model cannot be null');
        }


        $payuObj = new \components\PayuMoney(['paymentMethod' => $paymentApi]);
        $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');
        $payuObj->verifyPayment($pendingTransactionIds);

        // empty payu response
        if (empty($payuObj->response)) {
            Transaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], ['id' => $transactionIds]);
            // Transaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], 'id IN(' . implode(',', $transactionIds) . ')');
            throw new \components\exceptions\AppException('No Response Captured from payu');
        }

        foreach ($payuObj->response['transaction_details'] as $txnId => $response) {
            try {
                $model = Transaction::findByParams(['transactionId' => $txnId]);
                if ($model === null) {
                    continue;
                }
                $params = array();
                $params['id'] =  $model['id'];
                $params['gateway_id'] = !empty($response['mihpayid']) ? $response['mihpayid'] : null;
                $params['amt'] = isset($response['amt']) && is_numeric($response['amt']) ? $response['amt'] : null;
                $params['response'] = $response;
                if (isset($response['status']) && $response['status'] == self::PAYMENT_SUCCESS) {
                    $this->_updateSuccessfulTransaction($params);
                    self::processAfterTransaction($model['student_id'], $model['id']);
                } elseif (isset($response['unmappedstatus']) && in_array($response['unmappedstatus'], [Transaction::UNMAPPED_STATUS_1, Transaction::UNMAPPED_STATUS_2, Transaction::UNMAPPED_STATUS_3, Transaction::UNMAPPED_STATUS_4, Transaction::UNMAPPED_STATUS_5]) && $response['status'] == self::PAYMENT_FAILURE) {
                    $params['status'] = self::TYPE_STATUS_FAILED;
                    $this->_updateFailedTransaction($params);
                } elseif ($response['status'] != 'Not Found') {
                    $params['status'] = Transaction::TYPE_STATUS_PENDING;
                    $this->_updatePendingTransaction($params);
                } else {
                    $params['status'] = self::TYPE_STATUS_FAILED;
                    self::_updateFailedTransaction($params);
                }
            } catch (\Exception $ex) {
                \Yii::error('SQS Transaction Error - ' . $model['id'] . ':' . $ex->getMessage());
                $this->updateFailedTransaction($model['id'], $ex->getMessage());
                continue;
            }
        }

        return true;
    }

    /**
     * Payment Verification by ICICI
     *
     * @param type $transactionIds
     * @param type $paymentApi
     * @return boolean
     */
    public function processIciciScheduler($transactionIds, $paymentApi)
    {
        try {
            $transactionModel = Transaction::findByParams([
                'selectCols' => [
                    'transaction.id',
                    'transaction.transaction_id',
                ],
                //'inIds' => $transactionIds,
                'id' => $transactionIds,
                'resultCount' => caching\ModelCache::RETURN_ALL,
            ]);

            if ($transactionModel == null || empty($transactionModel)) {
                throw new \components\exceptions\AppException('Sorry, Transaction Model cannot be null');
            }

            $Obj = new \components\Icici(['paymentMethod' => $paymentApi]);
            $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');

            foreach ($pendingTransactionIds as $key => $pendingTransactionId) {
                $response = $Obj->retrieveTransactionDetail($pendingTransactionId);
                // empty ICICI response
                if (empty($response)) {
                    Transaction::updateAll([
                        'is_processed' => self::IS_PROCESSED_FAILED, 
                        'status' => self::TYPE_STATUS_FAILED,
                        'failed_msg' => 'No Response Captured from ICICI',
                        'modified_on' => strtotime('now')
                    ], ['transaction_id' => $pendingTransactionId]);
                    continue;
                }
                if(empty($response['pgreferenceno'])){
                    Transaction::updateAll([
                        'is_processed' => self::IS_PROCESSED_FAILED, 
                        'status' => self::TYPE_STATUS_FAILED,
                        'failed_msg' => is_array($response) ? json_encode($response) : $response,
                        'modified_on' => strtotime('now')
                    ], ['transaction_id' => $pendingTransactionId]);
                    continue;
                }
                $model = Transaction::findByParams(['transactionId' => $response['pgreferenceno']]);
                if ($model === null) {
                    Transaction::updateAll([
                        'is_processed' => self::IS_PROCESSED_FAILED, 
                        'status' => self::TYPE_STATUS_FAILED,
                        'failed_msg' => 'transaction_id: ' . $response['pgreferenceno'] .' not found('.$pendingTransactionId.')',
                        'modified_on' => strtotime('now')
                    ], ['transaction_id' => $pendingTransactionId]);
                    continue;
                }
                
                // setting up params
                $params = array();
                $params['id'] =  $model['id'];
                $params['gateway_id'] = !empty($response['ezpaytranid']) ? $response['ezpaytranid'] : null;
                $params['amt'] = is_numeric($response['amount']) ? $response['amount'] : null;
                $params['response'] = $response;

                if (isset($response['status']) && in_array($response['status'], [self::ICICI_SUCCESS_1, self::ICICI_SUCCESS_2, self::ICICI_SUCCESS_3])) {
                    //                $model = Transaction::findByParams(['transactionId' => $response['pgreferenceno']]);
                    //                if ($model === null) {
                    //                    continue;
                    //                }

                    //                $updateAttr = [
                    //                    'gateway_id' => $response['ezpaytranid'],
                    //                    'response_amount' => $response['amount'],
                    //                    'status' => self::TYPE_STATUS_PAID,
                    //                    'is_processed' => self::IS_PROCESSED,
                    //                    'is_consumed' => self::IS_CONSUMED_YES,
                    //                ];
                    //
                    //                Transaction::updateAll($updateAttr, 'id=:id', [':id' => $model['id']]);
                    $this->_updateSuccessfulTransaction($params);
                    //                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($model['id'], [
                    //                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                    //                ]);
                    //
                    //                if (!empty($transactionDetails)) {
                    //                    $transactionDetails->response_data = \yii\helpers\Json::encode($response);
                    //                    $transactionDetails->save(true, ['response_data']);
                    //                }

                    try {
                        self::processAfterTransaction($model['student_id'], $model['id']);
                    } catch (\Exception $ex) {
                        \Yii::error('SQS Transaction Error - ' . $model['id'] . ':' . $ex->getMessage());
                        $this->updateFailedTransaction($model['id'], $ex->getMessage());
                        continue;
                    }
                } else {
                    $params['status'] = self::TYPE_STATUS_FAILED;
                    $this->_updateFailedTransaction($params);
                    //                Transaction::updateAll([
                    //                    'status' => self::TYPE_STATUS_FAILED,
                    //                    'is_processed' => self::IS_PROCESSED,
                    //                    'gateway_id' => !empty($response['ezpaytranid']) ? $response['ezpaytranid'] : null,
                    //                ], 'transaction_id =:transactionId', [':transactionId' => $pendingTransactionId]);
                }
            }
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Payment Verification by CSC
     *
     * @param type $transactionIds
     * @param type $paymentApi
     * @return boolean
     */
    public function processCscScheduler($transactionIds, $paymentApi)
    {
        $transactionModel = Transaction::findByParams([
            'selectCols' => [
                'transaction.id',
                'transaction.transaction_id',
            ],
            'id' => $transactionIds,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);

        if ($transactionModel == null || empty($transactionModel)) {
            throw new \components\exceptions\AppException('Sorry, Transaction Model cannot be null');
        }

        $Obj = new \components\cscwallet\CscWallet([
            'paymentMethod' => $paymentApi,
        ]);

        $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');

        foreach ($pendingTransactionIds as $key => $pendingTransactionId) {
            $response = $Obj->get_status($pendingTransactionId);

            // empty CSC response
            if (empty($response)) {
                Transaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED], ['id' => $transactionIds]);
                continue;
            }
            $model = Transaction::findByParams(['transactionId' => $response['merchant_txn']]);
            if ($model === null) {
                continue;
            }

            $params = array();
            $params['id'] =  $model['id'];
            $params['gateway_id'] = !empty($response['csc_txn']) ? $response['csc_txn'] : null;
            $params['amt'] = is_numeric($response['txn_amount']) ? $response['txn_amount'] : null;
            $params['response'] = $response;

            if (!empty($response['response_status']) && in_array($response['response_status'], [self::CSC_STATUS_SUCCESS])) {
                //                $model = Transaction::findByParams(['transactionId' => $response['merchant_txn']]);
                //                if ($model === null) {
                //                    continue;
                //                }


                //                $updateAttr = [
                //                    'gateway_id' => $response['csc_txn'],
                //                    'response_amount' => $response['txn_amount'],
                //                    'status' => self::TYPE_STATUS_PAID,
                //                    'is_processed' => self::IS_PROCESSED,
                //                    'is_consumed' => self::IS_CONSUMED_YES,
                //                ];
                //
                //                Transaction::updateAll($updateAttr, 'id=:id', [':id' => $model['id']]);
                $this->_updateSuccessfulTransaction($params);
                $logTransaction = \common\models\LogTransaction::findByTransactionId($model['id'], [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                ]);

                if (!empty($transactionDetails)) {
                    $requestedData = \yii\helpers\Json::decode($logTransaction->request);

                    if (!empty($requestedData['merchant_receipt_no'])) {
                        $params = [
                            'merchant_id' => $response['merchant_id'],
                            'product_id' => $response['product_id'],
                            'csc_id' => $response['csc_id'],
                            'merchant_txn' => $response['merchant_txn'],
                            'merchant_txn_datetime' => $response['creation_date'],
                            'txn_amount' => $response['txn_amount'],
                            'csc_txn' => $response['csc_txn'],
                            'merchant_receipt_no' => $requestedData['merchant_receipt_no'],
                            'merchant_txn_status' => 'S',
                        ];
                        $Obj->recon_log($params);
                    }

                    //                    $transactionDetails->response_data = \yii\helpers\Json::encode($response);
                    //                    $transactionDetails->save(true, ['response_data']);
                }

                try {
                    self::processAfterTransaction($model['student_id'], $model['id']);
                } catch (\Exception $ex) {
                    \Yii::error('SQS Transaction Error - ' . $model['id'] . ':' . $ex->getMessage());
                    $this->updateFailedTransaction($model['id'], $ex->getMessage());
                    continue;
                }
            } else {

                $params['status'] = self::TYPE_STATUS_FAILED;
                $this->_updateFailedTransaction($params);
                //                Transaction::updateAll([
                //                    'status' => self::TYPE_STATUS_FAILED,
                //                    'is_processed' => self::IS_PROCESSED,
                //                ], 'transaction_id =:transactionId', [':transactionId' => $pendingTransactionId]);
            }
        }
        return true;
    }

    /**
     * Payment Verification by BOI
     * https://sabpaisa.in/api-reference/
     *
     * @param type $transactionIds
     * @param type $paymentApi
     * @return boolean
     */
    public function processBoiScheduler($transactionIds, $paymentApi)
    {
        $transactionModel = Transaction::findByParams([
            'selectCols' => [
                'transaction.id',
                'transaction.transaction_id',
            ],
            //'inIds' => $transactionIds,
            'id' => $transactionIds,
            'resultCount' => caching\ModelCache::RETURN_ALL,
        ]);

        if ($transactionModel == null || empty($transactionModel)) {
            throw new \components\exceptions\AppException('Sorry, Transaction Model cannot be null');
        }

        $Obj = new \components\SabPaisa(['paymentMethod' => $paymentApi]);
        $pendingTransactionIds = \yii\helpers\ArrayHelper::getColumn($transactionModel, 'transaction_id');

        foreach ($pendingTransactionIds as $key => $pendingTransactionId) {
            $response = $Obj->retrieveTransactionDetail($pendingTransactionId);
            // empty BOI response
            if (empty($response) || !isset($response['clientTxnId']) || empty($response['clientTxnId'])) {
                Transaction::updateAll(['is_processed' => self::IS_PROCESSED_FAILED, 'status' => self::TYPE_STATUS_FAILED], ['transaction_id' => $pendingTransactionId]);
                continue;
            }
            if (isset($response['statusCode']) && isset($response['status']) && in_array($response['statusCode'], [self::BOI_STATUS_FAILED_CODE, self::BOI_STATUS_SUCCESS_CODE]) && in_array($response['status'], [self::BOI_STATUS_FAILED, self::BOI_STATUS_SUCCESS])) {
                $Obj->acknowledgePayment($pendingTransactionId);
            }

            $model = Transaction::findByParams(['transactionId' => $response['clientTxnId']]);
            if ($model === null) {
                continue;
            }

            $params = array();
            $params['id'] =  $model['id'];
            $params['gateway_id'] = !empty($response['sabpaisaTxnId']) ? $response['sabpaisaTxnId'] : null;
            $params['amt'] = is_numeric($response['amount']) ? $response['amount'] : null;
            $params['response'] = $response;
            if (isset($response['statusCode']) && $response['statusCode'] == self::BOI_STATUS_SUCCESS_CODE && isset($response['status']) && $response['status'] == self::BOI_STATUS_SUCCESS) {
                //                $model = Transaction::findByParams(['transactionId' => $response['clientTxnId']]);
                //                if ($model === null) {
                //                    continue;
                //                }
                //
                //                $updateAttr = [
                //                    'gateway_id' => $response['sabpaisaTxnId'],
                //                    'response_amount' => $response['amount'],
                //                    'status' => self::TYPE_STATUS_PAID,
                //                    'is_processed' => self::IS_PROCESSED,
                //                    'is_consumed' => self::IS_CONSUMED_YES,
                //                ];
                //
                //                Transaction::updateAll($updateAttr, 'id=:id', [':id' => $model['id']]);
                //
                //                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($model['id'], [
                //                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                //                ]);
                //
                //                if (!empty($transactionDetails)) {
                //                    $transactionDetails->response_data = \yii\helpers\Json::encode($response);
                //                    $transactionDetails->save(true, ['response_data']);
                //                }
                $this->_updateSuccessfulTransaction($params);
                try {
                    self::processAfterTransaction($model['student_id'], $model['id']);
                } catch (\Exception $ex) {
                    \Yii::error('SQS Transaction Error - ' . $model['id'] . ':' . $ex->getMessage());
                    $this->updateFailedTransaction($model['id'], $ex->getMessage());
                    continue;
                }
            } else {
                $params['status'] = self::TYPE_STATUS_FAILED;
                $this->_updateFailedTransaction($params);
                //                Transaction::updateAll([
                //                    'status' => self::TYPE_STATUS_FAILED,
                //                    'is_processed' => self::IS_PROCESSED,
                //                    'gateway_id' => !empty($response['sabpaisaTxnId']) ? $response['sabpaisaTxnId'] : null,
                //                ], 'transaction_id =:transactionId', [':transactionId' => $pendingTransactionId]);
            }
        }
        return true;
    }

    private function _updateSuccessfulTransaction($params)
    {
        if (empty($params)) {
            throw new \components\exceptions\AppException('MIssing Parameters');
        }
        if (empty($params['id'])) {
            throw new \components\exceptions\AppException('Missing Transaction table ID');
        }
        if (empty($params['amt'])) {
            throw new \components\exceptions\AppException('Missing Amt');
        }
        if (empty($params['gateway_id'])) {
            throw new \components\exceptions\AppException('Missing Gateway ID');
        }
        if (empty($params['response'])) {
            throw new \components\exceptions\AppException('Missing Response');
        }
        $transaction = Transaction::findOne(['id' => $params['id']]);
        $transaction->gateway_id = $params['gateway_id'];
        $transaction['response_amount'] = is_numeric($params['amt']) ? $params['amt'] : null;
        $transaction->status = self::TYPE_STATUS_PAID;
        $transaction->response = \yii\helpers\Json::encode($params['response']);
        $transaction->responseData = \yii\helpers\Json::encode($params['response']);
        $transaction->is_processed = self::IS_PROCESSED;
        $transaction->is_consumed = self::IS_CONSUMED_YES;
        $transaction->save();
    }

    private function _updateFailedTransaction($params)
    {
        if (empty($params)) {
            throw new \components\exceptions\AppException('MIssing Parameters');
        }
        $transaction = Transaction::findOne(['id' => $params['id']]);
        $transaction->gateway_id = !empty($params['gateway_id']) ? $params['gateway_id'] : null;
        $transaction->response = \yii\helpers\Json::encode($params['response']);
        $transaction->responseData = \yii\helpers\Json::encode($params['response']);
        // $transaction->status = $params['status'] ;
        $transaction->status =    self::TYPE_STATUS_FAILED;
        $transaction['response_amount'] = isset($params['amt']) && is_numeric($params['amt']) ? $params['amt'] : null;
        $transaction->is_processed = self::IS_PROCESSED;
        if (!$transaction->save()) {
            throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($transaction->errors));
        }
    }

    private function _updatePendingTransaction($params)
    {
        if (empty($params)) {
            throw new \components\exceptions\AppException('MIssing Parameters');
        }
        //        if(empty($params['id'])){
        //            throw new \components\exceptions\AppException('Missing Transaction table ID');
        //        }
        //        if(empty($params['amt'])){
        //            throw new \components\exceptions\AppException('Missing Amt');
        //        }
        //        if(empty($params['gateway_id'])){
        //            throw new \components\exceptions\AppException('Missing Gateway ID');
        //        }
        //        if( empty($params['response'])){
        //            throw new \components\exceptions\AppException('Missing Response');
        //        }
        $transaction = Transaction::findOne(['id' => $params['id']]);
        $transaction->gateway_id = !empty($params['gateway_id']) ? $params['gateway_id'] : null;
        $transaction->response = \yii\helpers\Json::encode($params['response']);
        $transaction->responseData = \yii\helpers\Json::encode($params['response']);
        // $transaction->status =   $params['status'] ;
        $transaction->status =    self::TYPE_STATUS_PENDING;
        $transaction['response_amount'] = is_numeric($params['amt']) ? $params['amt'] : null;
        $transaction->is_processed = self::IS_PROCESSED;
        if (!$transaction->save()) {
            throw new \components\exceptions\AppException(Helper::convertModelErrorsToString($transaction->errors));
        }
    }

    public function updateProcessedTransaction($id, $status, $message = null)
    {
        Transaction::updateAll(['status' => $status, 'is_processed' => self::IS_PROCESSED, 'failed_msg' => $message], ['id' => $id]);
    }

    public function updateFailedTransaction($id, $message = null)
    {
        $model = Transaction::findById($id);
        // print_r($model);exit;
        $updateAttr = [
            'is_processed' => self::IS_PROCESSED,
            'failed_msg' => $message,
            'status' => self::TYPE_STATUS_FAILED
        ];

        if ($model['status'] == self::TYPE_STATUS_PAID) {
            $updateAttr['is_processed'] = self::IS_PROCESSED_RECHECK;
        }
        // print_r($updateAttr);exit;
        Transaction::updateAll($updateAttr, ['id' => $id]);
    }

    public static function updateStudentFee($studentId, $studentFeeId, $transactionId)
    {
        $studentFeeModel = StudentFee::findById($studentFeeId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if ($studentFeeModel == null) {
            throw new \components\exceptions\AppException('Student Fee ID :' . $studentFeeId . ' not found.');
        }

        $studentFeeModel->status = StudentFee::STATUS_PAID;
        if (!$studentFeeModel->save(true, ['status'])) {
            throw new \components\exceptions\AppException(\yii\helpers\Json::errorSummary($studentFeeModel->errors));
        }

        // Check Payment type is admission or registeration then update student paid flag
        if ($studentFeeModel->module == StudentFee::MODULE_REGISTRATION) {

            $studentModel = Student::findById($studentId, [
                'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            if ($studentModel == null) {
                throw new \components\exceptions\AppException('Student ID :' . $studentId . ' not found.');
            }

            $studentModel->pay_status = Student::PAY_STATUS_PAID;
            if (!$studentModel->save(true, ['pay_status'])) {
                throw new \components\exceptions\AppException(\yii\helpers\Json::errorSummary($studentModel->errors));
            }
            Student::generateReferenceNumber($studentModel->id);
            //Check student transaction already consumed or not.
            $transParams = [
                'joinStudentFee' => 'innerJoin',
                'module' => StudentFee::MODULE_REGISTRATION,
                'isConsumed' => self::IS_CONSUMED_YES,
            ];

            $transactionModel = Transaction::findByStudentId($studentId, $transParams);
            if ($transactionModel == null) {
                Transaction::updateAll(['is_consumed' => self::IS_CONSUMED_YES, 'status' => self::TYPE_STATUS_FAILED], ['id' => $transactionId]);
            }
        } elseif (
            $studentFeeModel->module == StudentFee::MODULE_SHORT_FEE
            || $studentFeeModel->module == StudentFee::MODULE_EXAM_FEE
            || $studentFeeModel->module == StudentFee::MODULE_RECHECK_FEE
        ) {
            Student::processAfterShortFeePayment($studentFeeId);
        } elseif ($studentFeeModel->module == StudentFee::MODULE_RE_APPEAR) {
            $transactionModel = Transaction::findById($transactionId);
            if ($transactionModel !== null) {
                $transactionData = \yii\helpers\Json::decode($transactionModel['requested_data'], true);
                if (!empty($transactionData['onDemandData'])) {
                    ExamOnDemand::addReappearRecord($studentId, $transactionData['onDemandData']);
                }
            }
        } elseif ($studentFeeModel->module == StudentFee::MODULE_E_SERVICES) {
            $transactionModel = Transaction::findById($transactionId);
            if ($transactionModel !== null) {
                \common\models\StudentEservice::processAfterEServicePayment([
                    'studentId' => $transactionModel['student_id'],
                    'studentFeeId' => $transactionModel['student_fees_id'],
                ]);
            }
        } elseif ($studentFeeModel->module == StudentFee::MODULE_RESULT_CORRECTION) {
            $transactionModel = Transaction::findById($transactionId);
            if ($transactionModel !== null) {
                \common\models\StudentResultCorrection::processAfterResultCorrectionPayment([
                    'studentId' => $transactionModel['student_id'],
                    'studentFeeId' => $transactionModel['student_fees_id'],
                ]);
            }
        }

        return true;
    }

    /**
     * Returns Not Processed transactions of an Student for a particular module.
     * @param type $params
     */
    public static function getExistingTransaction($params = [])
    {
        if (empty($params)) {
            return;
        }

        if (empty($params['studentId']) || empty($params['module'])) {
            return;
        }

        $studentFee = \common\models\StudentFee::findByStudentId($params['studentId'], [
            'payStatus' => \common\models\StudentFee::STATUS_UNPAID,
            'module' => $params['module'],
        ]);

        if (empty($studentFee)) {
            throw new \components\exceptions\AppException("No Pending {$params['module']} Fee found");
        }

        $studentTransactions = \common\models\Transaction::findByStudentId($params['studentId'], [
            'studentFeeId' => $studentFee['id'],
            'payStatus' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
            'isProcessed' => \common\models\Transaction::IS_NOT_PROCESS,
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
        ]);

        if (empty($studentTransactions)) {
            $readyToProcessTransactions = \common\models\Transaction::findByStudentId($params['studentId'], [
                'studentFeeId' => $studentFee['id'],
                'payStatus' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'isProcessed' => \common\models\Transaction::IS_READY_TO_PROCESS,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            ]);
            if (!empty($readyToProcessTransactions)) {
                throw new \components\exceptions\AppException('Your Previous transactions are under process. if your payment does not get updated within 30 minutes, then reinitiate the payment process again');
            }
            return;
        }
        return $studentTransactions;
    }

    public static function changeISConsumed($transactionId, $isConsumedStatus)
    {
        $transactionModel = self::findById($transactionId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if (empty($transactionModel)) {
            return false;
        }
        if ($transactionModel->is_consumed == $isConsumedStatus) {
            return true;
        }
        $transactionModel->is_consumed = $isConsumedStatus;

        return $transactionModel->save(true, ['is_consumed']);
    }

    public static function processAfterTransaction($studentId, $transactionId)
    {
        $model = self::findById($transactionId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);

        $studentModel = Student::findById($studentId, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);

        if (empty($model) || empty($studentModel)) {
            return false;
        }

        $studentFeesModel = StudentFee::findById($model->student_fees_id, [
            'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
        ]);
        if (empty($studentFeesModel)) {
            return false;
        }
        $studentFeesModel->status = StudentFee::STATUS_PAID;
        if ($studentFeesModel->save(true, ['status'])) {
            if ($studentFeesModel->module == StudentFee::MODULE_REGISTRATION) {
                Student::processAfterRegistrationPayment([
                    'studentId' => $studentModel->id,
                    'studentFeeId' => $model->student_fees_id,
                ]);
                Student::generateReferenceNumber($studentModel->id);
                Student::setPartAdmission($studentModel->id);
                if (Yii::$app->id == "app-frontend") {
                    // Send Confirmation Payment Email
                    Yii::$app->email->sendPaymentSuccessEmail($studentModel->id);
                }
            } elseif (in_array($studentFeesModel->module, [
                StudentFee::MODULE_SHORT_FEE,
                StudentFee::MODULE_EXAM_FEE,
                StudentFee::MODULE_TMA_FEE
            ])) {

                Student::processAfterShortFeePayment($model->student_fees_id);
                if (Yii::$app->id == "app-frontend") {
                    Yii::$app->email->sendTransactionSuccessEmail($model->id);
                }
            } elseif (in_array($studentFeesModel->module, [
                StudentFee::MODULE_ONDEMAND_BOOK,
                StudentFee::MODULE_RE_APPEAR
            ])) {
                $odeData = [];
                if (!empty($model->requested_data)) {
                    $requestedData = \yii\helpers\Json::decode($model->requested_data);
                    $odeData = !empty($requestedData['onDemandData']) ? $requestedData['onDemandData'] : [];
                } elseif (!empty($studentFeesModel->other_details)) {
                    $odeData = \yii\helpers\Json::decode($studentFeesModel->other_details);
                }
                //                else {
                //                    $transactionDetailModel = TransactionDetail::findByTransactionId($transactionId);
                //                    if (!empty($transactionDetailModel)) {
                //                        $transactionData = \yii\helpers\Json::decode($transactionDetailModel['request_data'], true);
                //                        $odeData = !empty($transactionData['onDemandData']) ? $transactionData['onDemandData'] : [];
                //                    }
                //                }
                if (!empty($odeData)) {
                    // add record in examOnDemand
                    \common\models\ExamOnDemand::addReappearRecord($studentId, $odeData);
                }
                if (Yii::$app->id == "app-frontend") {
                    Yii::$app->email->sendTransactionSuccessEmail($model->id);
                }
            } elseif ($studentFeesModel->module == StudentFee::MODULE_E_SERVICES) {
                \common\models\StudentEservice::processAfterEServicePayment([
                    'studentId' => $studentId,
                    'studentFeeId' => $model->student_fees_id,
                ]);
                Yii::$app->session->remove('eserviceParams');
                if (Yii::$app->id == "app-frontend") {
                    Yii::$app->email->sendTransactionSuccessEmail($model->id);
                }
            } elseif ($studentFeesModel->module == StudentFee::MODULE_RESULT_CORRECTION) {
                \common\models\StudentResultCorrection::processAfterResultCorrectionPayment([
                    'studentId' => $studentId,
                    'studentFeeId' => $model->student_fees_id,
                ]);
                Yii::$app->session->remove('resultCorrectionParams');
                if (Yii::$app->id == "app-frontend") {
                    Yii::$app->email->sendTransactionSuccessEmail($model->id);
                }
            } elseif ($studentFeesModel->module == StudentFee::MODULE_RECHECK_FEE) {
                $applied_date = date('Y-m-d', $model->created_on);

                $data = \yii\helpers\Json::decode($studentFeesModel->other_details);
                if (!empty($data['submittedSubjects'])) {
                    if (!empty($data['publicExam']) && $data['publicExam'] == true) {
                        StudentSubjectRecheck::savePublicExamData($data['submittedSubjects'], $studentId, [
                            'feeId' => $studentFeesModel->id,
                            'examYear' => $data['examYear'],
                            'accountSubHead' => $studentFeesModel->account_sub_head,
                            'appliedDate' => $applied_date
                        ]);
                    } else {
                        StudentSubjectRecheck::saveOnDemandData($data['submittedSubjects'], $studentId, [
                            'feeId' => $studentFeesModel->id,
                            'examYear' => $data['examYear'],
                            'accountSubHead' => $studentFeesModel->account_sub_head,
                            'appliedDate' => $applied_date
                        ]);
                    }
                }

                if (Yii::$app->id == "app-frontend") {
                    Yii::$app->email->sendTransactionSuccessEmail($model->id);
                }
            }
        }
    }

    public static function UpdateOndemandFailedTransactions($studentId, $params = [])
    {
        $transactions = \common\models\Transaction::find()
            ->select(['transaction.id', 'transaction.student_id', 'transaction.requested_data', 'transaction.student_fees_id'])
            ->innerJoin('student_fee', 'student_fee.id = transaction.student_fees_id')
            ->where(['transaction.status' => self::TYPE_STATUS_PAID])
            ->andWhere(['transaction.student_id' => $studentId])
            ->andWhere('student_fee.module = "ONDEMAND_BOOK" OR student_fee.module = "RE_APPEAR"')
            ->andWhere(['student_fee.academic_year_code' => AcademicYear::getActiveAcademicYearCode(Stream::STREAM_3CODE)])
            ->asArray()
            ->all();

        foreach ($transactions as $transaction) {
            $odeData = [];
            if (!empty($transaction['requested_data'])) {
                $requestedData = \yii\helpers\Json::decode($transaction['requested_data']);
                $odeData = !empty($requestedData['onDemandData']) ? $requestedData['onDemandData'] : [];
                if (empty($odeData)) {
                    continue;
                }
            } else {
                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transaction['id']);
                if (empty($transactionDetails)) {
                    continue;
                }
                $requestedData = \yii\helpers\Json::decode($transactionDetails['request_data']);
                $odeData = !empty($requestedData['onDemandData']) ? $requestedData['onDemandData'] : [];
                $odeData = $requestedData['onDemandData'];
                if (empty($odeData)) {
                    continue;
                }
            }
            if ($odeData['proposeDate'] < date('Y-m-d')) {
                continue;
            }

            $examOnDemandExists = \common\models\ExamOnDemand::find()
                ->where([
                    'exam_center_code' => $odeData['examCenterCode'],
                    'student_id' => $odeData['studentId'],
                    'proposed_date' => $odeData['proposeDate'],
                    'subject_code' => $odeData['subjectCode'],
                ])
                ->exists();
            if ($examOnDemandExists) {
                continue;
            }
            $studentFeeModel = StudentFee::findById($transaction['student_fees_id'], [
                'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);
            if (!empty($studentFeeModel) && $studentFeeModel->status != StudentFee::STATUS_PAID) {
                $studentFeeModel->status = StudentFee::STATUS_PAID;
                $studentFeeModel->save(true, ['status']);
            }
            \common\models\ExamOnDemand::addReappearRecord($transaction['student_id'], $odeData);
        }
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

    public static function ccavenuePendingStatuses()
    {
        return [
            self::CCAVENUE_AWAITED,
            self::CCAVENUE_INITIATED
        ];
    }

    public static function ccavenueFailedStatuses()
    {
        return [
            self::CCAVENUE_AUTO_CANCELLED,
            self::CCAVENUE_REVERSED,
            self::CCAVENUE_CANCELLED,
            self::CCAVENUE_FRAUD,
            self::CCAVENUE_REFUNDED,
            self::CCAVENUE_SYSTEM_REFUND,
            self::CCAVENUE_UNSUCCESSFUL
        ];
    }
}
