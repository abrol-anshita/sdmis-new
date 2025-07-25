<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use common\models\Transaction;
use common\models\StudentFee;
use components\exceptions\AppException;
use common\models\AuthItem;
use Exception;

/**
 * Description of TransactionController
 *
 * @author Pawan Kumar
 */
class TransactionController extends AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TRANSACTION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        try {
            if (!Yii::$app->user->can(AuthItem::TRANSACTION_VIEW)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $response = [];
            $method = $transactionModel = NULL;
            if (Yii::$app->request->isPost) {
                $txnId = Yii::$app->request->post('txnid');
                $method = Yii::$app->request->post('method');
                $transactionModel = Transaction::findByTransactionId($txnId,[
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if (empty($txnId) || empty($method)) {
                    $this->setErrorMessage('Transaction Id or payment method cannot be empty.');
                    return $this->redirect(\yii\helpers\Url::toRoute(['transaction/index']));
                }
                if($method == \common\models\Transaction::PAYMENT_TYPE_ICICI){
                    $icici = new \components\Icici(['paymentMethod' => $method]);
                    $response = $icici->retrieveTransactionDetail($txnId);
                    if (!$response || empty($response['pgreferenceno']) || $response['pgreferenceno'] == 'null') {
                        $this->setErrorMessage('Invalid response from payment gateway');
                        Transaction::updateAll([
                            'status' => Transaction::TYPE_STATUS_FAILED,
                            'response' => json_encode($response)
                        ], ['transaction_id' => $txnId]);
                        return $this->redirect(\yii\helpers\Url::toRoute(['transaction/index']));
                    }
                    $this->updateIciciTransaction($response);
                } elseif($method == \common\models\Transaction::PAYMENT_TYPE_BOI) {
                    $sabPaisaObj = new \components\SabPaisa(['paymentMethod' => $method]);
    
                    // $response = $sabPaisaObj->refundPayment('009590711220464028',$txnId,'1.00'); die;
                    // $response = $sabPaisaObj->verifyPayment($txnId); 
                    // $response = $sabPaisaObj->acknowledgePayment($txnId);                // die;
    
                    $response = $sabPaisaObj->retrieveTransactionDetail($txnId);
                    
                    if (is_array($response) && isset($response['statusCode']) && isset($response['status']) && in_array($response['statusCode'], [Transaction::BOI_STATUS_FAILED_CODE, Transaction::BOI_STATUS_SUCCESS_CODE]) && in_array($response['status'], [Transaction::BOI_STATUS_FAILED, Transaction::BOI_STATUS_SUCCESS])) {
                        $sabPaisaObj->acknowledgePayment($txnId);
                    } else {
                        $this->setErrorMessage('Invalid response from payment gateway');
                        return $this->redirect(\yii\helpers\Url::toRoute(['transaction/index']));
                    }
                    // print_r($response);die;
                    $this->updateBoiTransaction($response);
                } elseif($method == \common\models\Transaction::PAYMENT_TYPE_CCAVENUE){
                    // processCCavenueScheduler
                    $obj = new \components\CCAvenue(['paymentMethod' => \common\models\Transaction::PAYMENT_TYPE_CCAVENUE]);
                    
                    // check status api request
                    $responseData = $obj->checkStatus($txnId);
                    $this->updateCCAvenueTransaction($responseData,$transactionModel);
                } elseif($method == StudentFee::PAYMENT_MODE_BLEAP) {
                    $payu = new \components\PayuMoney(['paymentMethod' => $method]);
                    $payu->verifyPayment($txnId);
                    $response = $payu->response;
                    if(!empty($response) && in_array($method, [StudentFee::PAYMENT_MODE_UBI, StudentFee::PAYMENT_MODE_IDBI, StudentFee::PAYMENT_MODE_HDFC, StudentFee::PAYMENT_MODE_IHDFC, StudentFee::PAYMENT_MODE_SYNDICATE])){
                        $responseData = $response['transaction_details'][$txnId];
                        $this->updateTransaction($responseData);
                    }
                } else{
                    $payu = new \components\PayuMoney(['paymentMethod' => $method]);
                    $payu->verifyPayment($txnId);
                    $response = $payu->response;
                    if(!empty($response) && in_array($method, [StudentFee::PAYMENT_MODE_UBI, StudentFee::PAYMENT_MODE_IDBI, StudentFee::PAYMENT_MODE_HDFC, StudentFee::PAYMENT_MODE_IHDFC, StudentFee::PAYMENT_MODE_SYNDICATE])){
                        $responseData = $response['transaction_details'][$txnId];
                        $this->updateTransaction($responseData);
                    }
                }
                
            }
            
            return $this->render('index', [
                        'transaction' => $response,
                        'method' => $method,
                        'admission_type'=> !empty($transactionModel->admission_type) ? $transactionModel->admission_type : \common\models\Student::ADMISSION_TYPE_DOMESTIC
            ]);    
        } catch (Exception $e) {
            throw new \components\exceptions\AppException($e->getMessage());
        }
    }

    private function updateCCAvenueTransaction($responseData, $transactionModel)
    {
        if (!Yii::$app->user->can(AuthItem::TRANSACTION_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        // if no response 
        if (empty($responseData)) {
            $this->setErrorMessage('No Response Captured from ccavenue');
            return $this->redirect(\yii\helpers\Url::toRoute(['transaction/index']));
        }

        // if api responses with a failure of request in someway
        if($responseData['success'] == 0){
            $this->setErrorMessage($responseData['error_message']);
            return $this->redirect(\yii\helpers\Url::toRoute(['transaction/index']));
        }

        $transaction = \Yii::$app->db->beginTransaction();
        try {
            // if api responses with a response data
            if($responseData['success'] == 1 && isset($responseData['response'])){
                $response = $responseData['response'];
    
                // $transactionModel = Transaction::findByTransactionId($response['txnid'], [
                //     'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                // ]);
    
                $transactionModel->is_processed = Transaction::IS_PROCESSED;
                $transactionModel->response_amount = !empty($response['order_amt']) ? $response['order_amt'] : (
                    !empty($transactionModel->response_amount) ? $transactionModel->response_amount : null
                );
                $transactionModel->gateway_id = !empty($response['reference_no']) ? $response['reference_no'] : (
                    empty($transactionModel->gateway_id) ? null : $transactionModel->gateway_id
                );

                if ($response['order_status'] == Transaction::CCAVENUE_SUCCESS) {
                    $transactionModel->status = Transaction::TYPE_STATUS_PAID;
                    $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                } elseif (in_array($response['order_status'],Transaction::ccavenuePendingStatuses())) {
                    $transactionModel->status = Transaction::TYPE_STATUS_PENDING;
                    $transactionModel->gateway_id = !empty($response['reference_no']) ? $response['reference_no'] : (
                        empty($transactionModel->gateway_id) ? null : $transactionModel->gateway_id
                    );
                } else {
                    $transactionModel->status = Transaction::TYPE_STATUS_FAILED;
                    $transactionModel->gateway_id = !empty($response['reference_no']) ? $response['reference_no'] : (
                        empty($transactionModel->gateway_id) ? null : $transactionModel->gateway_id
                    );
                }
    
                $responseData = \yii\helpers\Json::encode($response);
                if (empty($responseData)) {
                    $responseData = serialize($response);
                }
                $transactionModel->responseData = $responseData;
                $transactionModel->response = $responseData;
                if ($transactionModel->save()) {
                    $transaction->commit();
                    if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                        //After Success Payment Perform some action
                        Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                    }
                }
            }
        } catch (\Exception $ex) {
            $transaction->rollBack();
            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

    }

    private function updateTransaction($gatewayResponse)
    {
        if (!Yii::$app->user->can(AuthItem::TRANSACTION_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($gatewayResponse['status'] == Transaction::PAYMENT_SUCCESS){
            $transaction = \Yii::$app->db->beginTransaction();
            try{
                $transactionModel = Transaction::findByTransactionId($gatewayResponse['txnid'], [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                $transactionModel->status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                $transactionModel->response_amount = !empty($gatewayResponse['transaction_amount']) ? $gatewayResponse['transaction_amount'] : NULL;
                $transactionModel->gateway_id = !empty($gatewayResponse['mihpayid']) ? $gatewayResponse['mihpayid'] : NULL;
                $transactionModel->failed_msg = !empty($gatewayResponse['field9']) ? $gatewayResponse['field9'] : NULL;
                if ($transactionModel->save()) {
                    $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);
                    if ($transactionDetails !== null) {
                        $transactionDetails->response_data = \yii\helpers\Json::encode($gatewayResponse);
                        $transactionDetails->save(true, ['response_data']);
                    }
                    if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                        //After Success Payment Perform some action
                        Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                    }
                }
                $transaction->commit();
                
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
            }
        } elseif($gatewayResponse['status'] == Transaction::PAYMENT_FAILURE) {
            $transactionModel = Transaction::findByTransactionId($gatewayResponse['txnid'], [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if (empty($transactionModel)) {
                throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
            }

            $transStatus = Transaction::TYPE_STATUS_FAILED;

            $transactionModel->status = $transStatus;
            $transactionModel->response_amount = !empty($gatewayResponse['amount']) ? $gatewayResponse['amount'] : NULL;
            $transactionModel->gateway_id = !empty($gatewayResponse['mihpayid']) ? $gatewayResponse['mihpayid'] : NULL;
            $transactionModel->failed_msg = !empty($gatewayResponse['error_Message']) ? $gatewayResponse['error_Message'] : NULL;
            
            $responseData = \yii\helpers\Json::encode($gatewayResponse);
            if (empty($responseData)) {
                $responseData = serialize($gatewayResponse);
            }
            $transactionModel->responseData = $responseData;
            $transactionModel->response = $responseData;
            $transactionModel->save();
        }
    }
    
    private function updateIciciTransaction($gatewayResponse)
    {
        if (!Yii::$app->user->can(AuthItem::TRANSACTION_UPDATE_ICICI)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (isset($gatewayResponse['status']) && in_array($gatewayResponse['status'], [Transaction::ICICI_SUCCESS_1, Transaction::ICICI_SUCCESS_2, Transaction::ICICI_SUCCESS_3])){
            $transaction = \Yii::$app->db->beginTransaction();
            try{
                $transactionModel = Transaction::findByTransactionId($gatewayResponse['pgreferenceno'], [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(empty($transactionModel)){
                    return false;
                }
                $transactionModel->status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                $transactionModel->response_amount = !empty($gatewayResponse['amount']) ? $gatewayResponse['amount'] : NULL;
                $transactionModel->gateway_id = !empty($gatewayResponse['ezpaytranid']) ? $gatewayResponse['ezpaytranid'] : NULL;
                $transactionModel->failed_msg = !empty($gatewayResponse['status']) ? $gatewayResponse['status'] : NULL;
                if ($transactionModel->save()) {
                    $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);
                    if ($transactionDetails !== null) {
                        $transactionDetails->response_data = \yii\helpers\Json::encode($gatewayResponse);
                        $transactionDetails->save(true, ['response_data']);
                    }
                    if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                        //After Success Payment Perform some action
                        Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                    }
                }
                $transaction->commit();
                
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
            }
        } elseif(!empty($gatewayResponse['pgreferenceno'])) {
            $transactionModel = Transaction::findByTransactionId($gatewayResponse['pgreferenceno'], [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            // print_r($transactionModel);die;
            
            if (empty($transactionModel)) {
                throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
            }

            $transStatus = Transaction::TYPE_STATUS_FAILED;

            $transactionModel->status = $transStatus;
            $transactionModel->response_amount = is_numeric($gatewayResponse['amount']) ? $gatewayResponse['amount'] : NULL;
            $transactionModel->gateway_id = !empty($gatewayResponse['ezpaytranid']) ? $gatewayResponse['ezpaytranid'] : NULL;
            $transactionModel->failed_msg = !empty($gatewayResponse['error_Message']) ? $gatewayResponse['error_Message'] : NULL;
            
            $responseData = \yii\helpers\Json::encode($gatewayResponse);
            if (empty($responseData)) {
                $responseData = serialize($gatewayResponse);
            }
            $transactionModel->responseData = $responseData;
            $transactionModel->response = $responseData;
            $transactionModel->save();
        }
    }

    private function updateBoiTransaction($gatewayResponse)
    {
        if (!Yii::$app->user->can(AuthItem::TRANSACTION_UPDATE_BOI)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (isset($gatewayResponse['statusCode']) && $gatewayResponse['statusCode'] == Transaction::BOI_STATUS_SUCCESS_CODE && isset($gatewayResponse['status']) && $gatewayResponse['status'] == Transaction::BOI_STATUS_SUCCESS){
            $transaction = \Yii::$app->db->beginTransaction();
            try{
                $transactionModel = Transaction::findByTransactionId($gatewayResponse['clientTxnId'], [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(empty($transactionModel)){
                    return false;
                }
                $transactionModel->status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                $transactionModel->response_amount = !empty($gatewayResponse['amount']) ? $gatewayResponse['amount'] : NULL;
                $transactionModel->gateway_id = !empty($gatewayResponse['sabpaisaTxnId']) ? $gatewayResponse['sabpaisaTxnId'] : NULL;
                $transactionModel->failed_msg = !empty($gatewayResponse['status']) ? $gatewayResponse['status'] : NULL;
                if ($transactionModel->save()) {
                    $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                    ]);
                    if ($transactionDetails !== null) {
                        $transactionDetails->response_data = \yii\helpers\Json::encode($gatewayResponse);
                        $transactionDetails->save(true, ['response_data']);
                    }
                    if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                        //After Success Payment Perform some action
                        Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                    }
                }
                $transaction->commit();
                
            } catch (\Exception $ex) {
                $transaction->rollBack();
                throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
            }
        } elseif(isset($gatewayResponse['clientTxnId']) && !empty($gatewayResponse['clientTxnId'])) {
            $transactionModel = Transaction::findByTransactionId($gatewayResponse['clientTxnId'], [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if (empty($transactionModel)) {
                throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
            }

            $transactionModel->response_amount = !empty($gatewayResponse['amount']) ? $gatewayResponse['amount'] : NULL;
            $transactionModel->gateway_id = !empty($gatewayResponse['sabpaisaTxnId']) ? $gatewayResponse['sabpaisaTxnId'] : NULL;
            $transactionModel->failed_msg = !empty($gatewayResponse['status']) ? $gatewayResponse['status'] : NULL;
            if (isset($gatewayResponse['statusCode']) && isset($gatewayResponse['status']) && in_array($gatewayResponse['statusCode'], [Transaction::BOI_STATUS_FAILED_CODE, Transaction::BOI_STATUS_SUCCESS_CODE]) && in_array($gatewayResponse['status'], [Transaction::BOI_STATUS_FAILED, Transaction::BOI_STATUS_SUCCESS])) {
                $this->appModule = $gatewayResponse['udf6'] ?? StudentFee::MODULE_REGISTRATION;
                $this->paymentMethod = $gatewayResponse['udf7'] ?? StudentFee::PAYMENT_MODE_BOI;
            }
            if ($gatewayResponse['status'] == Transaction::BOI_STATUS_CHALLAN_GENERATED || $gatewayResponse['status'] == Transaction::BOI_STATUS_CHALLAN_INITIATED) {
                $transStatus = Transaction::TYPE_STATUS_PENDING;
            }
            $responseData = \yii\helpers\Json::encode($gatewayResponse);
            if (empty($responseData)) {
                $responseData = serialize($gatewayResponse);
            }
            $transactionModel->responseData = $responseData;
            $transactionModel->response = $responseData;
            $transactionModel->save();
        }
    }

}
