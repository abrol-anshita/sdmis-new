<?php

namespace common\models;

use common\models\base\PgWebhook as BasePgWebhook;
use common\models\caching\ModelCache;
use components\exceptions\AppException;
use components\Helper;
use Yii;

/**
 * Description of PgWebhook
 *
 * @author Ravi
 */
class PgWebhook extends BasePgWebhook
{

    const IS_PROCESSED_YES = 1;
    const IS_PROCESSED_NO = 0;
    const IS_PROCESSED_FAILED = 2;

    // Order Reconciliation Statuses
    const CCAVENUE_WEBHOOK_ORDER_STATUS_SUCCESSFUL = 'Successful';
    const CCAVENUE_WEBHOOK_ORDER_STATUS_SHIPPED = 'Shipped';
    const CCAVENUE_WEBHOOK_ORDER_STATUS_UNSUCCESSFUL  = 'Unsuccessful';
    const CCAVENUE_WEBHOOK_ORDER_STATUS_AUTO_REVERSED  = 'Auto-Reversed'; 

    // Order Status Echo URL Statuses
    const CCAVENUE_WEBHOOK_ORDER_STATUS_SUCCESS      = 'Success';
    const CCAVENUE_WEBHOOK_ORDER_STATUS_FAILURE      = 'Failure';
    const CCAVENUE_WEBHOOK_ORDER_STATUS_ABORTED      = 'Aborted';
    const CCAVENUE_WEBHOOK_ORDER_STATUS_INVALID      = 'Invalid';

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
                'attributes' => ['pg_type', 'response', 'failed_msg', 'transaction_id', 'is_processed'],
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'pg_type' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                        'failed_msg' => 'cleanEncodeUTF8',
                        'transaction_id' => 'cleanEncodeUTF8',
                        'is_processed' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'pg_type' => 'cleanEncodeUTF8',
                        'response' => 'cleanEncodeUTF8',
                        'failed_msg' => 'cleanEncodeUTF8',
                        'transaction_id' => 'cleanEncodeUTF8',
                        'is_processed' => 'cleanEncodeUTF8',
                    ],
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
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['pgType'])) {
            $modelAQ->andWhere($tableName . '.pg_type =:pgType', [':pgType' => $params['pgType']]);
        }

        if (isset($params['notPgType'])) {
            $modelAQ->andWhere($tableName . '.pg_type != :notPgType', [':notPgType' => $params['notPgType']]);
        }

        if (isset($params['isProcessed'])) {
            if (is_array($params['isProcessed'])) {
                $modelAQ->andWhere(['in', $tableName . '.is_processed', $params['isProcessed']]);
            } else {
                $modelAQ->andWhere($tableName . '.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
            }
        }

        if (isset($params['inIds'])) {
            $modelAQ->andWhere(['IN', $tableName . '.id', $params['inIds']]);
        }

        if (isset($params['likeTransactionId'])) {
            $modelAQ->andFilterWhere(['like', $tableName . '.transaction_id', $params['likeTransactionId']]);
        }

        if (isset($params['transactionId'])) {
            $modelAQ->andWhere($tableName . '.transaction_id =:transactionId', [':transactionId' => $params['transactionId']]);
        }

        if (isset($params['inTransactionIds'])) {
            $modelAQ->andWhere(['IN', $tableName . '.transaction_id', $params['inTransactionIds']]);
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

        if (isset($params['joinTransaction'])) {
            $modelAQ->{$params['joinTransaction']}('transaction', 'transaction.transaction_id = pg_webhook.transaction_id');
            if (isset($params['inPayStatus'])) {
                $modelAQ->andWhere(['IN', 'transaction.status', $params['inPayStatus']]);
            }
    
            if (isset($params['notPayStatus'])) {
                $modelAQ->andWhere('transaction.status != :notPayStatus', [':notPayStatus' => $params['notPayStatus']]);
            }
        }

        $rawSql = $modelAQ->createCommand()->getRawSql();
        // echo $rawSql;die;
        if ($rawSql == 'SELECT `pg_webhook`.* FROM `pg_webhook`') {
            throw new \components\exceptions\AppException('PgWebhook Model parameter empty case.');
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

    public static function findByPgType($type, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pgType' => $type], $params));
    }

    public static function findByIsProcessed($isProcessed, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['isProcessed' => $isProcessed], $params));
    }

    public static function processWebhook()
    {
        set_time_limit(0);
        $webhookResponses = self::findByParams([
                'isProcessed' => self::IS_PROCESSED_NO,
                'resultCount' => ModelCache::RETURN_ALL,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'joinTransaction' => 'innerJoin',
                'notPayStatus' => Transaction::TYPE_STATUS_PAID,
                'limit' => 100,
                'orderBy' => ['id' => SORT_ASC]
            ]
        );

        // print_r($webhookResponses);die;

        foreach ($webhookResponses as $webhookResponse) {
            // echo $webhookResponse->id. ' ';
            if (!is_object($webhookResponse) || empty($webhookResponse->response)) {
                $webhookResponse->is_processed = self::IS_PROCESSED_FAILED;
                $webhookResponse->save(true, ['is_processed', 'modified_on']);
                continue;
            }
            $pgResponse = json_decode($webhookResponse->response, true);
            // print_r($webhookResponse);
            // print_r($pgResponse);die;
            if (!is_array($pgResponse)) {
                $pgResponse = Helper::repairBrokenJson($webhookResponse->response);
            }
            if (!is_array($pgResponse)) {
                $webhookResponse->is_processed = self::IS_PROCESSED_FAILED;
                $webhookResponse->failed_msg = json_last_error_msg();
                $webhookResponse->save(true, ['failed_msg','is_processed', 'modified_on']);
                continue;
            }
            $status = '';
            $responseTransactionId = '';
            if (in_array($webhookResponse->pg_type, [Transaction::TYPE_PAYU, Transaction::PAYMENT_TYPE_UBI, Transaction::PAYMENT_TYPE_HDFC, Transaction::PAYMENT_TYPE_IHDFC])) {
                $responseTransactionId = isset($pgResponse["txnid"]) ? $pgResponse["txnid"] : null;
                $status = $pgResponse['status'];
            } elseif ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_CSC) {
                $responseTransactionId = isset($pgResponse["merchant_txn"]) ? $pgResponse["merchant_txn"] : null;
                $status = $pgResponse['txn_status_message'];
            } elseif ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_ICICI) {
                $pgResponse = $pgResponse['XML'];
                $MandatoryFields = explode("|", $pgResponse['MandatoryFields']);
                $pgResponse['ReferenceNo'] = $MandatoryFields[0];
                $responseTransactionId = isset($pgResponse["ReferenceNo"]) ? $pgResponse["ReferenceNo"] : null;
                $status = $pgResponse['status'];
            } elseif ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_BOI) {
                $responseTransactionId = isset($pgResponse["clientTxnId"]) ? $pgResponse["clientTxnId"] : null;
                $status = $pgResponse['status'];
            } elseif ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_CCAVENUE) {
                $responseTransactionId = isset($pgResponse["order_id"]) ? $pgResponse["order_id"] : null;
                $status = $pgResponse['status'];
            }
            // echo $responseTransactionId.$status;die;
            if (empty($responseTransactionId)) {
                \Yii::error("Oops! We are unable to process this payment due to invalid transaction id from payment gateway.");
                $webhookResponse->is_processed = self::IS_PROCESSED_FAILED;
                $webhookResponse->save(true, ['is_processed', 'modified_on']);
                continue;
            }

            $transactionModel = Transaction::findByTransactionId($responseTransactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'notPayStatus' => Transaction::TYPE_STATUS_PAID
            ]);
            // echo '<Pre>'; print_r($transactionModel);die;

            $bulkTransactionModel = BulkTransaction::findByTransactionId($responseTransactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'notPayStatus' => Transaction::TYPE_STATUS_PAID
            ]);
    
            if (empty($transactionModel) && empty($bulkTransactionModel)) {
                \Yii::error("Oops! We are unable to find transaction data for this transaction id from payment gateway.");
                $webhookResponse->is_processed = self::IS_PROCESSED_FAILED;
                $webhookResponse->save(true, ['is_processed', 'modified_on']);
                continue;
            }

            // print_r($transactionModel);die;

            if (!empty($transactionModel)) {
                self::updateTransaction($webhookResponse, $transactionModel, $pgResponse, $status);
            }

            if (!empty($bulkTransactionModel)) {
                self::updateTransaction($webhookResponse, $bulkTransactionModel, $pgResponse, $status);
            }

            $webhookResponse->is_processed = self::IS_PROCESSED_YES;
            $webhookResponse->save(true, ['is_processed', 'modified_on']);
    
        }
    }

    public static function updateTransaction($webhookResponse, $transactionModel, $pgResponse, $status) 
    {
        try {
    
            $transStatus = Transaction::TYPE_STATUS_PENDING;
            if ($status == Transaction::PAYMENT_SUCCESS) {
                $transStatus = Transaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
            }
            
            if (in_array($webhookResponse->pg_type,[Transaction::PAYMENT_TYPE_UBI, Transaction::PAYMENT_TYPE_HDFC, Transaction::PAYMENT_TYPE_IHDFC, Transaction::TYPE_PAYU])) {
                $transactionModel->response_amount = !empty($pgResponse['amount']) ? $pgResponse['amount'] : NULL;
                $transactionModel->gateway_id = !empty($pgResponse['mihpayid']) ? $pgResponse['mihpayid'] : NULL;
                $transactionModel->failed_msg = !empty($pgResponse['error_Message']) ? $pgResponse['error_Message'] : NULL;
                if(isset($pgResponse['unmappedstatus']) && !empty($pgResponse['unmappedstatus'])){
                    $unmappedStatus = $pgResponse['unmappedstatus'];
                    if(in_array($unmappedStatus, [Transaction::UNMAPPED_STATUS_1, Transaction::UNMAPPED_STATUS_2, Transaction::UNMAPPED_STATUS_3, Transaction::UNMAPPED_STATUS_4, Transaction::UNMAPPED_STATUS_5])
                            && $pgResponse['status'] == Transaction::PAYMENT_FAILURE){
                        $transStatus = Transaction::TYPE_STATUS_FAILED;
                    }
                }
            }
            
            if ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_CSC) {
                $transactionModel->response_amount = !empty($pgResponse['txn_amount']) ? $pgResponse['txn_amount'] : NULL;
                $transactionModel->gateway_id = !empty($pgResponse['csc_txn']) ? $pgResponse['csc_txn'] : NULL;
                $transactionModel->failed_msg = !empty($pgResponse['status_message']) ? $pgResponse['status_message'] : NULL;
            }
            if ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_ICICI) {
                $transactionModel->response_amount = !empty($pgResponse['TranAmt']) ? $pgResponse['TranAmt'] : NULL;
                $transactionModel->gateway_id = !empty($pgResponse['TrnId']) ? $pgResponse['TrnId'] : NULL;
                $transactionModel->failed_msg = !empty($pgResponse['Status']) ? $pgResponse['Status'] : NULL;
            }

            if ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_BOI) {
                $transactionModel->response_amount = !empty($pgResponse['amount']) ? $pgResponse['amount'] : NULL;
                $transactionModel->gateway_id = !empty($pgResponse['sabpaisaTxnId']) ? $pgResponse['sabpaisaTxnId'] : NULL;
                $transactionModel->failed_msg = !empty($pgResponse['status']) ? $pgResponse['status'] : NULL;
                if (isset($pgResponse['statusCode']) && isset($pgResponse['status']) && in_array($pgResponse['statusCode'], [Transaction::BOI_STATUS_FAILED_CODE, Transaction::BOI_STATUS_SUCCESS_CODE]) && in_array($pgResponse['status'], [Transaction::BOI_STATUS_FAILED, Transaction::BOI_STATUS_SUCCESS])) {
                    
                    $appModule = $pgResponse['udf6'] ?? StudentFee::MODULE_REGISTRATION;
                    $paymentMethod = $pgResponse['udf7'] ?? StudentFee::PAYMENT_MODE_BOI;
                    $dataParams = ['paymentMethod' => $paymentMethod];
                    $dataParams['appModule'] = $appModule;
                    $obj = new \components\SabPaisa($dataParams);
                    $obj->acknowledgePayment($transactionModel->transaction_id);
                    $transStatus = $pgResponse['status'];

                }
                if ($pgResponse['status'] == Transaction::BOI_STATUS_CHALLAN_GENERATED || $pgResponse['status'] == Transaction::BOI_STATUS_CHALLAN_INITIATED) {
                    $transStatus = Transaction::TYPE_STATUS_PENDING;
                }
            }

            if ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_CCAVENUE) {
                $transStatus = self::getTransactionStatusValue($pgResponse['order_status']);
                $transactionModel->response_amount = !empty($pgResponse['amount']) ? $pgResponse['amount'] : NULL;
                $transactionModel->gateway_id = !empty($pgResponse['tracking_id']) ? $pgResponse['tracking_id'] : NULL;
                $transactionModel->failed_msg = !empty($pgResponse['failure_message']) ? $pgResponse['failure_message'] : NULL;
            }


            $responseData = json_encode($pgResponse);
            if (empty($responseData)) {
                $responseData = serialize($pgResponse);
            }
            $transactionModel->status = $transStatus;
            $transactionModel->responseData = $responseData;
            $transactionModel->response = $responseData;
            if ($transactionModel->save()) {
                $logTransaction = LogTransaction::findByTransactionId($transactionModel->id, [
                    'type' => LogTransaction::TYPE_TRANSACTION,
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if ($logTransaction !== null) {
                    $logTransaction->response_amount = $transactionModel->response_amount;
                    $logTransaction->response = $responseData;
                    $logTransaction->gateway_id = $transactionModel->gateway_id;
                    $logTransaction->save();
                }
                // $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                //             'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                // ]);

                // if ($transactionDetails !== null) {
                //     $responseData = \yii\helpers\Json::encode($pgResponse);
                //     if (empty($responseData)) {
                //         $responseData = serialize($pgResponse);
                //     }
                //     $transactionDetails->response_data = $responseData;
                //     $transactionDetails->save(true, ['response_data']);
                // }

                // $transaction->commit();
                if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                }
            }

        }
        catch (\Exception $ex) {
            // $transaction->rollBack();
            \Yii::error("Oops! During payment gateway raise error. Please find below error :" . $ex->getMessage());
        }
    }

    public static function updateBulkTransaction($webhookResponse, $transactionModel, $pgResponse, $status) 
    {
        try {

            $transStatus = BulkTransaction::TYPE_STATUS_FAILED;
            if ($status == BulkTransaction::PAYMENT_SUCCESS) {
                $transStatus = BulkTransaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = BulkTransaction::IS_CONSUMED_YES;
            }
            
            if (in_array($webhookResponse->pg_type,[Transaction::PAYMENT_TYPE_UBI, Transaction::PAYMENT_TYPE_HDFC, Transaction::PAYMENT_TYPE_IHDFC])) {
                $transactionModel->response_amount = !empty($pgResponse['amount']) ? $pgResponse['amount'] : NULL;
                $transactionModel->gateway_id = !empty($pgResponse['mihpayid']) ? $pgResponse['mihpayid'] : NULL;
                $transactionModel->failed_msg = !empty($pgResponse['error_Message']) ? $pgResponse['error_Message'] : NULL;
            }

            if ($webhookResponse->pg_type === Transaction::PAYMENT_TYPE_BOI) {
                $transactionModel->response_amount = !empty($pgResponse['amount']) ? $pgResponse['amount'] : NULL;
                $transactionModel->gateway_id = !empty($pgResponse['sabpaisaTxnId']) ? $pgResponse['sabpaisaTxnId'] : NULL;
                $transactionModel->failed_msg = !empty($pgResponse['status']) ? $pgResponse['status'] : NULL;
                if (isset($pgResponse['statusCode']) && isset($pgResponse['status']) && in_array($pgResponse['statusCode'], [Transaction::BOI_STATUS_FAILED_CODE, Transaction::BOI_STATUS_SUCCESS_CODE]) && in_array($pgResponse['status'], [Transaction::BOI_STATUS_FAILED, Transaction::BOI_STATUS_SUCCESS])) {
                    $appModule = $pgResponse['udf6'] ?? StudentFee::MODULE_REGISTRATION;
                    $paymentMethod = $pgResponse['udf7'] ?? StudentFee::PAYMENT_MODE_BOI;
                    $dataParams = ['paymentMethod' => $paymentMethod];
                    $dataParams['appModule'] = $appModule;
                    $obj = new \components\SabPaisa($dataParams);
                    $obj->acknowledgePayment($transactionModel->transaction_id);
                    $transStatus = $pgResponse['status'];

                }
                if ($pgResponse['status'] == Transaction::BOI_STATUS_CHALLAN_GENERATED || $pgResponse['status'] == Transaction::BOI_STATUS_CHALLAN_INITIATED) {
                    $transStatus = Transaction::TYPE_STATUS_PENDING;
                }
            }

            $responseData = json_encode($pgResponse);
            if (empty($responseData)) {
                $responseData = serialize($pgResponse);
            }
            $transactionModel->status = $transStatus;
            $transactionModel->responseData = $responseData;
            if ($transactionModel->save()) {
                $logTransaction = LogTransaction::findByTransactionId($transactionModel->id, [
                    'type' => LogTransaction::TYPE_BULK_TRANSACTION,
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if ($logTransaction !== null) {
                    $responseData = \yii\helpers\Json::encode($pgResponse);
                    if (empty($responseData)) {
                        $responseData = serialize($pgResponse);
                    }
                    $logTransaction->response_amount = $transactionModel->response_amount;
                    $logTransaction->response = $responseData;
                    $logTransaction->gateway_id = $transactionModel->gateway_id;
                    $logTransaction->save();
                }
                if ($transactionModel->status == BulkTransaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    BulkTransaction::updateAfterPaymentSuccess($transactionModel);
                }
            }

        }
        catch (\Exception $ex) {
            \Yii::error("Oops! During payment gateway raise error. Please find below error : " . $ex->getMessage());
        }
    }

    private static function ccavenueSuccessStatuses()
    {
        return [
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_SUCCESS),
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_SUCCESSFUL),
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_SHIPPED)
        ];
    }

    private static function ccavenueFailureStatuses()
    {
        return [
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_FAILURE),
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_ABORTED),
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_INVALID),
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_UNSUCCESSFUL),
            strtolower(self::CCAVENUE_WEBHOOK_ORDER_STATUS_AUTO_REVERSED)
        ];
    }
    
    private static function getTransactionStatusValue($status)
    {
        $status = trim(strtolower($status));
        if (in_array($status, self::ccavenueSuccessStatuses())) {
            return Transaction::TYPE_STATUS_PAID;
        } elseif (in_array($status, self::ccavenueFailureStatuses())) {
            return Transaction::TYPE_STATUS_FAILED;
        }
        return Transaction::TYPE_STATUS_PENDING;
    }
  
}
