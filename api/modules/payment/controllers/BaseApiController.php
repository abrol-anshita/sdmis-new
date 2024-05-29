<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace api\modules\payment\controllers;

use Yii;
use Exception;
use common\models\Transaction;

/**
 * Description of BaseApiController
 *
 * @author Jasbeer Singh
 */
class BaseApiController extends \yii\rest\Controller
{

    protected $statusCode = 'SUC200';
    // protected $client = '';
    protected $encryption = true;
    protected $authentication = TRUE;   // disable authentication for particular action
    protected $sabpaisaAuthorization = false;
    protected $payuAuthorization = false;
    protected $postType = 'application/json';
    protected $roleDetails = TRUE;
    protected $userAuth = TRUE;

    protected $appModule = null;
    protected $integration = null; //payu,csc,icici, sab-paisa
    protected $paymentMethod = null;
    protected $postParams = null;
    protected $currencyRate = 1;
    private $obj;

    const GATEWAY_PAYU = 'payu';
    const GATEWAY_CSC = 'csc';
    const GATEWAY_ICICI = 'icici';
    const GATEWAY_SABPAISA = 'sab-paisa';
    const PAYMENT_SUCCESS = 'success';
    const ICICI_SUCCESS_CODE = 'E000';

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        if ($this->authentication) {
            $behaviors['authenticator'] = [
                'class' => \common\filters\auth\UserHttpBearerAuth::className(),
                'sabpaisaAuthorization' => $this->sabpaisaAuthorization,                
            ];
        }
        return $behaviors;
    }

    public function beforeAction($action)
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // check request methods for all webservices
        if (!in_array(Yii::$app->request->method, ['GET', 'POST'])) {
            throw new \components\exceptions\AppException('Request Method is Invalid');
        }

        if ($this->postType && Yii::$app->request->isPost) {
            $headers = Yii::$app->request->headers;
            $contentType = $headers->get('content-type');

            if ($contentType != $this->postType) {
                throw new \components\exceptions\AppException('Content Type Should be ' . $this->postType);
            }
        }

        return parent::beforeAction($action);
    }

    protected function successReponse($code, $data = [])
    {
        $response = ['code' => $code];
        if (!empty($data)) {
            $response['data'] = $this->encryption($data);
        }
        return $response;
    }

    protected function failedResponse($code, $message = NULL)
    {
        $errorMsg = [];
        if (!empty($message)) {
            $errorMsg = ['message' => $message];
        }
        return \yii\helpers\ArrayHelper::merge(['code' => $code], $errorMsg);
    }

    protected function encryption($data = [])
    {
        return (!empty($data) && $this->encryption) ? \Yii::$app->webserviceSecure->encrypt(json_encode($data)) : $data;
    }

    protected function decryption($data = [])
    {
        return (!empty($data)) ? json_decode(\Yii::$app->webserviceSecure->decrypt($data), true) : $data;
    }

    public function actionSuccess($postParams = null)
    {
        $responseTransactionId = null;
        try {
            if ($this->integration === self::GATEWAY_PAYU) {
                $responseTransactionId = isset($postParams["txnid"]) ? $postParams["txnid"] : null;
                if (empty($responseTransactionId)) {
                    throw new Exception("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                }
                $this->__responseTransaction($responseTransactionId, $postParams['status'], $postParams);
            } elseif ($this->integration === self::GATEWAY_SABPAISA) {
                $responseTransactionId = isset($postParams["clientTxnId"]) ? $postParams["clientTxnId"] : null;
                if (!$responseTransactionId) {
                    throw new Exception("Oops! We are unable to process this payment due to invalid transactionId in response from payment gateway.");
                }
                return $this->__responseTransaction($responseTransactionId, strtolower($postParams['status']), $postParams);
            }
        } catch (\Exception $ex) {
            \Yii::error("ERR305: Oops! We are unable to process this payment due to invalid response from payment gateway." . $ex->getMessage());
        }
    }

    public function actionFailed($postParams = null)
    {
        // print_r($postParams);die;
        $responseTransactionId = null;
        try {
            if ($this->integration === self::GATEWAY_PAYU) {
                $responseTransactionId = isset($postParams["txnid"]) ? $postParams["txnid"] : null;
                if (!empty($responseTransactionId)) {
                    throw new Exception("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                }
                $this->__responseTransaction($responseTransactionId, $postParams['status'], $postParams);
            } elseif ($this->integration === self::GATEWAY_SABPAISA) {
                $responseTransactionId = isset($postParams["clientTxnId"]) ? $postParams["clientTxnId"] : null;
                if (!$responseTransactionId) {
                    return $this->failedResponse("ERR304", "Oops! We are unable to process this payment due to invalid transactionId in response from payment gateway.");
                }
                return $this->__responseTransaction($responseTransactionId, strtolower($postParams['status']), $postParams);
            }
        } catch (\Exception $ex) {
            return $this->failedResponse("ERR306", "Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
    }

    private function __responseTransaction($transactionId, $status, $responseParams = [])
    {
        $transactionModel = Transaction::findByTransactionId($transactionId, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($transactionModel)) {
            return $this->failedResponse("ERR304", "Oops! We are unable to process this payment due to given transactionId not exist in our records.");
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $transStatus = Transaction::TYPE_STATUS_PENDING;
            if ($status == Transaction::PAYMENT_SUCCESS) {
                $this->setSuccessMessage('Payment has been recieved successfully.');
                $transStatus = Transaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
            } elseif ($status == Transaction::PAYMENT_FAILURE) {
                $this->setSuccessMessage('Payment has been failed');
                $transStatus = Transaction::TYPE_STATUS_FAILED;
            } else {
                return $this->failedResponse("ERR305", 'Payment declined by gateway due to cancelation or some error. please try again.');
            }

            $transactionModel->status = $transStatus;
            if ($this->integration == self::GATEWAY_PAYU) {
                $transactionModel->response_amount = !empty($responseParams['amount']) ? $responseParams['amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['mihpayid']) ? $responseParams['mihpayid'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['error_Message']) ? $responseParams['error_Message'] : NULL;
            }

            if ($this->integration == self::GATEWAY_SABPAISA) {
                $transactionModel->response_amount = !empty($responseParams['amount']) ? $responseParams['amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['sabpaisaTxnId']) ? $responseParams['sabpaisaTxnId'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['status']) ? $responseParams['status'] : NULL;
            }

            if ($transactionModel->save()) {
                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);

                if ($transactionDetails !== null) {
                    $responseData = \yii\helpers\Json::encode($responseParams);
                    if (empty($responseData)) {
                        $responseData = serialize($responseParams);
                    }
                    $transactionDetails->response_data = $responseData;
                    $transactionDetails->save(true, ['response_data']);
                }

                $transaction->commit();
                if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                }

                return $this->successReponse($this->statusCode, ['message' => 'Record updated successfully']);
            }

            return $this->failedResponse("ERR306", "Oops! While updating records error raised.");
            

        } catch (Exception $ex) {
            $transaction->rollBack();
            return $this->failedResponse("ERR306", "Oops! While updating records error raised. Please find below error: " . $ex->getMessage());
        }
    }  
}
