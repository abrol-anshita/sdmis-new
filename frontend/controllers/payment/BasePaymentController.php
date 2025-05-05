<?php

namespace frontend\controllers\payment;

use Yii;
use common\models\Transaction;
use common\models\StudentFee;
use common\models\Stream;
use common\models\Student;
use components\exceptions\AppException;
use common\models\caching\ModelCache;
use common\models\LogTransaction;
use components\Helper;
use Exception;

/**
 * Description of BasePaymentController
 *
 * @author Pawan Kumar
 */
class BasePaymentController extends \frontend\controllers\AppController
{

    protected $studentId = null;
    protected $_studentModel = null;
    protected $appModule = null;
    protected $integration = null; //payu,csc,icici
    protected $paymentMethod = null;
    protected $postParams = null;
    protected $currencyRate = 1;
    protected $logTransactionId = null;
    private $obj;
    public $sessionKey = '_payment';

    const GATEWAY_PAYU = 'payu';
    const GATEWAY_CSC = 'csc';
    const GATEWAY_ICICI = 'icici';
    const GATEWAY_SABPAISA = 'sab-paisa';
    const GATEWAY_CCAVENUE = 'ccavenue';
    const PAYMENT_SUCCESS = 'success';
    const ICICI_SUCCESS_CODE = 'E000';

    // ccavenue response order statuses
    const CCAVENUE_SUCCESS = 'Success';
    const CCAVENUE_FAILURE  = 'Failure';
    const CCAVENUE_ABORTED  = 'Aborted';
    const CCAVENUE_INVALID  = 'Invalid';
    const CCAVENUE_TIMEOUT = 'Timeout';

    public function beforeAction($action)
    {
        //$this->__responseTransaction('9feb775b8a50a1a053e2', 'success');exit;
        $this->enableCsrfValidation = FALSE;
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        } elseif (!empty($this->postParams) && !empty($this->postParams['guid'])) {
            $studentModel = Student::findByGuid($this->postParams['guid'], [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $this->studentId = $studentModel->id;
            $this->_studentModel = $studentModel;
        }
        return $parentAction;
    }

    public function actionRequest($csc = NULL)
    {
        $data = $this->getFeesData();

        $totalFee = $data['total_fee'];
        if (!empty($this->postParams['inr'])) {
            $totalFee = $this->setParametersForInr($totalFee);
        }
        return $this->__initTransaction($data['id'], $totalFee, $this->appModule, ['csc' => $csc, 'accountSubHead' => $data['account_sub_head']]);

        //        if ($this->appModule === StudentFee::MODULE_REGISTRATION) {
        //            $this->_validateAdmission();
        //            $data = $this->getStudentFeeIdAndAmount($this->appModule);
        //            $totalFee = $data['total_fee'];
        //            if(!empty($this->postParams['inr'])){
        //                $totalFee = $this->setParametersForInr($totalFee);
        //            }
        //            return $this->__initTransaction($data['id'], $totalFee, $this->appModule, ['csc' => $csc, 'accountSubHead' => $data['account_sub_head']]);
        //        }
        //        elseif ($this->appModule === StudentFee::MODULE_SHORT_FEE) {
        //            $data = $this->getStudentFeeIdAndAmount($this->appModule);
        //            return $this->__initTransaction($data['id'], $data['total_fee'], $this->appModule, ['csc' => $csc,'accountSubHead' => $data['account_sub_head']]);
        //        }
        //        elseif ($this->appModule === StudentFee::MODULE_ONDEMAND_BOOK) {
        //            $OndemandData = $this->getOndemandFeeData();
        //            return $this->__initTransaction($OndemandData['id'], $OndemandData['total_fee'], $this->appModule, ['csc' => $csc,'accountSubHead' => $data['account_sub_head']]);
        //        }
        //        elseif ($this->appModule === StudentFee::MODULE_E_SERVICES) {
        //            $eserviceData = $this->getEserviceFeeData();
        //            $eserviceFee = $eserviceData['fees'];
        //            if(!empty($eserviceData['inr'])){
        //                $eserviceFee = $this->setParametersForInr($eserviceFee);
        //            }
        //            return $this->__initTransaction($eserviceData['student_fee_id'], $eserviceFee, $this->appModule, ['csc' => $csc,'accountSubHead' => $data['account_sub_head']]);
        //        }
        //        elseif ($this->appModule === StudentFee::MODULE_RESULT_CORRECTION) {
        //            $correctionData = $this->getCorrectionFeeData();
        //            return $this->__initTransaction($correctionData['student_fee_id'], $correctionData['fees'], $this->appModule, ['csc' => $csc, 'accountSubHead' => $data['account_sub_head']]);
        //        }
        //        elseif ($this->appModule === StudentFee::MODULE_EXAM_FEE) {
        //            $publicExamData = $this->getPublicExmaFeeData();
        //            $totalFees = $publicExamData['totalFees'];
        //            if(!empty($this->postParams['inr'])){
        //                $totalFees = $this->setParametersForInr($totalFees);
        //            }
        //            return $this->__initTransaction($publicExamData['id'], $totalFees, $this->appModule, ['csc' => $csc, 'accountSubHead' => $data['account_sub_head']]);
        //        }
        //        elseif ($this->appModule === StudentFee::MODULE_RECHECK_FEE) {
        //            $recheckFeeData = $this->getRecheckFeeData();
        //            return $this->__initTransaction($recheckFeeData['id'], $recheckFeeData['totalFees'], $this->appModule, ['csc' => $csc, 'accountSubHead' => $data['account_sub_head']]);
        //        }
        //        elseif ($this->appModule === StudentFee::MODULE_TMA_FEE) {
        //            $tmaData = $this->getTmaFeeData();
        //            return $this->__initTransaction($tmaData['id'], $tmaData['totalFees'], $this->appModule, ['csc' => $csc, 'accountSubHead' => $data['account_sub_head']]);
        //        }
    }

    public function actionSuccess($postParams = null)
    {
        $responseTransactionId = null;
        $sessionTransaction = $this->getTransaction();
        try {
            $responseTransactionId = $this->_setResponseTransactionId($postParams);
            if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
            }
            if ($this->integration === self::GATEWAY_PAYU) {
                $this->__responseTransaction($responseTransactionId, $postParams['status'], $postParams);
            } elseif ($this->integration === self::GATEWAY_CSC) {
                $this->__responseTransactionOther($responseTransactionId, strtolower($postParams['txn_status_message']), $postParams);
            } elseif ($this->integration === self::GATEWAY_ICICI) {
                $this->__responseTransactionOther($responseTransactionId, $postParams['status'], $postParams);
            } elseif ($this->integration === self::GATEWAY_SABPAISA) {
                $this->__responseTransactionOther($responseTransactionId, strtolower($postParams['status']), $postParams);
            } elseif ($this->integration === self::GATEWAY_CCAVENUE) {
                $this->__responseTransactionOther($responseTransactionId, strtolower($postParams['order_status']), $postParams);
            }
        } catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->render('thank-you', [
            'transactionId' => $responseTransactionId,
            'studentModel' => $this->_studentModel
        ]);
    }


    private function _setResponseTransactionId($postParams)
    {
        if ($this->integration === self::GATEWAY_PAYU) {
            $responseTransactionId = isset($postParams["txnid"]) ? $postParams["txnid"] : null;
        } elseif ($this->integration === self::GATEWAY_CSC) {
            $responseTransactionId = isset($postParams["merchant_txn"]) ? $postParams["merchant_txn"] : null;
        } elseif ($this->integration === self::GATEWAY_ICICI) {
            $responseTransactionId = isset($postParams["ReferenceNo"]) ? $postParams["ReferenceNo"] : null;
        } elseif ($this->integration === self::GATEWAY_SABPAISA) {
            $responseTransactionId = isset($postParams["clientTxnId"]) ? $postParams["clientTxnId"] : null;
        } elseif ($this->integration === self::GATEWAY_CCAVENUE) {
            $responseTransactionId = isset($postParams["order_id"]) ? $postParams["order_id"] : null;
        }
        return $responseTransactionId;
    }

    public function actionFailed($postParams = null)
    {
        // print_r($postParams);die;
        $responseTransactionId = null;
        $sessionTransaction = $this->getTransaction();
        try {
            $responseTransactionId = $this->_setResponseTransactionId($postParams);
            if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
            }
            if ($this->integration === self::GATEWAY_PAYU) {
                //                $responseTransactionId = isset($postParams["txnid"]) ? $postParams["txnid"] : null;
                //                if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                //                    throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                //                }
                $this->__responseTransaction($responseTransactionId, $postParams['status'], $postParams);
            } elseif ($this->integration === self::GATEWAY_CSC) {
                //                $responseTransactionId = isset($postParams["merchant_txn"]) ? $postParams["merchant_txn"] : null;
                //                if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                //                    throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                //                }
                $this->__responseTransactionOther($responseTransactionId, 'failure', $postParams);
            } elseif ($this->integration === self::GATEWAY_ICICI) {
                //                $responseTransactionId = isset($postParams["ReferenceNo"]) ? $postParams["ReferenceNo"] : null;
                //                if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                //                    throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                //                }
                $this->__responseTransactionOther($responseTransactionId, $postParams['status'], $postParams);
            } elseif ($this->integration === self::GATEWAY_SABPAISA) {
                //                $responseTransactionId = isset($postParams["clientTxnId"]) ? $postParams["clientTxnId"] : null;
                //                if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                //                    throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                //                }
                $this->__responseTransactionOther($responseTransactionId, strtolower($postParams['status']), $postParams);
            } elseif ($this->integration === self::GATEWAY_CCAVENUE) {
                $this->__responseTransactionOther($responseTransactionId, Transaction::PAYMENT_FAILURE, $postParams);
            }
        } catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->redirect(['/home/dashboard']);
    }

    protected function __initTransaction($studentFeeId, $amount, $module, $params = [])
    {
        if ($amount == 0 || empty($amount)) {
            throw new AppException("Sorry, you can not initiate 0 Rs transaction.");
        }

        $this->__initPaymentClient($this->paymentMethod, [
            'appModule' => $module
        ]);
        $transactionModel = new Transaction;
        $orderId = $transactionModel->createTransactionId();

        // Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => $this->paymentMethod,
            'student_fees_id' => $studentFeeId,
            'student_id' => $this->_studentModel->id,
            'status' => Transaction::TYPE_STATUS_FOR_CREATED,
            'amount' => $amount,
            'admission_type' => $this->_studentModel->admission_type
        ];

        if ($this->_studentModel->admission_type == Student::ADMISSION_TYPE_DOMESTIC) {
            $transactionData['currency'] = Transaction::CURRENCY_INR;
            $transactionData['currency_rate'] = $this->currencyRate;
            $transactionData['inr_amount'] = $this->currencyRate * $amount;
        } elseif ($this->_studentModel->admission_type == Student::ADMISSION_TYPE_FOREIGN) {
            if (!empty($this->postParams['inr'])) {
                $transactionData['currency'] = Transaction::CURRENCY_INR;
                $transactionData['currency_rate'] = $this->currencyRate;
                $transactionData['inr_amount'] = $this->currencyRate * $amount;
            } else {
                //$this->currencyRate = Helper::getCurrencyRate();
                $this->currencyRate = Yii::$app->params['exchangeRate'];
                $transactionData['currency'] = Transaction::CURRENCY_USD;
                $transactionData['currency_rate'] = $this->currencyRate;
                $transactionData['inr_amount'] = !empty($this->currencyRate) ? $this->currencyRate * $amount : 73.25 * $amount;
            }
        }

        if ($this->integration === self::GATEWAY_CSC) {
            $connectResponseData = Yii::$app->session->get($this->studentId . '_connectResponseData');
            if (!empty($connectResponseData)) {
                $transactionData['requested_data'] = $connectResponseData;
                Yii::$app->session->remove($this->studentId . '_connectResponseData');
            }
        }
        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new AppException("Sorry, While processing payment has been raise error. Please try again.");
        }


        // clear session information
        $this->clearTransaction();

        // Set new Transaction ID in session
        $this->setTransaction([
            'transactionId' => $orderId
        ]);

        // echo '<pre>'; print_r($requestedParams);//die;
        if ($this->appModule === StudentFee::MODULE_ONDEMAND_BOOK) {
            $studentFeeModel = StudentFee::findById($studentFeeId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $ondemandData = Yii::$app->session->get($this->studentId . '-' . \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK . '-data');
            if (empty($ondemandData)) {
                throw new AppException('Sorry, No On Demand subject data found please re-apply.');
            }
            $studentFeeModel->other_details = \yii\helpers\Json::encode($ondemandData);
            $studentFeeModel->save(true, ['other_details']);
        }
        $accountSubHead = $params['accountSubHead'];
        if ($this->integration === self::GATEWAY_PAYU) {
            $requestedParams =  $this->_setPayURequestedParams($orderId, $amount, $accountSubHead);
            $this->_saveLogTransaction($transactionId, $requestedParams);
            return $this->renderPartial('payu-redirect', [
                'action' => Yii::$app->params['payu']['url'] . '/_payment',
                'paramList' => $requestedParams
            ]);
            //            $requestedParams = [
            //                'txnid' => $orderId,
            //                'amount' => $amount,
            //                'productinfo' => $this->appModule,
            //                'firstname' => $this->_studentModel->name,
            //                'udf1' => $this->_studentModel->academic_year_code,
            //                'udf2' => $this->_studentModel->block_code,
            //                'udf3' => $params['accountSubHead'],
            //                'udf4' => $this->_studentModel->course_code,
            //                'udf5' => $this->_studentModel->father_name,
            //                'udf8' => Transaction::PORTAL_SDMIS
            //            ];
            //            
            //            $requestedParams['key'] = $this->obj->merchantKey;
            //            $hash = $this->obj->hashSalt($requestedParams);
            //            $requestedParams['hash'] = $hash;
            //            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/success';
            //            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/failed';
            //            if (!empty($requestedParams['onDemandData'])) {
            //                unset($requestedParams['onDemandData']);
            //            }
            //
            //            return $this->renderPartial('payu-redirect', [
            //                        'action' => Yii::$app->params['payu']['url'] . '/_payment',
            //                        'paramList' => $requestedParams
            //            ]);
        }

        if ($this->integration === self::GATEWAY_ICICI) {
            $requestedParams = $this->_setICICIRequestedParams($orderId, $amount, $accountSubHead);
            //            $requestedParams = [
            //                'referenceno' => $orderId,
            //                'txn_amount' => $amount,
            //                'returnurl' => $this->obj->response,
            //                'productinfo' => $this->appModule,
            //                'firstname' => $this->_studentModel->name,
            //                'param_1' => $this->_studentModel->academic_year_code,
            //                'param_2' => $this->_studentModel->block_code,
            //                'param_3' => $params['accountSubHead'],
            //                'param_4' => $this->_studentModel->course_code,
            //                'param_5' => $this->_studentModel->father_name,
            //                'param_8' => Transaction::PORTAL_SDMIS
            //            ];
            //            
            $this->obj->referenceNo = $orderId;
            $this->obj->amount = (int)$amount;
            $this->_encryptIciciRequest($requestedParams);
            $this->_saveLogTransaction($transactionId, $requestedParams);
            return $this->renderPartial('icici-redirect', [
                'action' => Yii::$app->params['icici']['url'],
                'paramList' => $this->obj->postData
            ]);
        }

        if ($this->integration === self::GATEWAY_CSC) {
            if (empty($params['csc'])) {
                throw new AppException("Oops CSC Id can not be blank.");
            }

            $requestedParams = $this->_setCSCRequestedParams($orderId, $amount, $accountSubHead, $params);
            //            $requestedParams = [
            //                'csc_id' => $params['csc'],
            //                'merchant_receipt_no' => $orderId,
            //                'txn_amount' => $amount,
            //                'return_url' => $this->obj->surlFee,
            //                'cancel_url' => $this->obj->furlFee,
            //                'product_id' => $this->obj->productId,
            //                'merchant_txn' => $orderId,
            //                'productinfo' => $this->appModule,
            //                'param_1' => $this->_studentModel->academic_year_code,
            //                'param_2' => $this->_studentModel->block_code,
            //                'param_3' => $params['accountSubHead'],
            //                'param_4' => $this->_studentModel->course_code,
            //                'param_5' => $this->_studentModel->father_name,
            //                'param_8' => Transaction::PORTAL_SDMIS
            //            ];
            //            
            //            if (!empty($requestedParams['onDemandData'])) {
            //                unset($requestedParams['onDemandData']);
            //            }
            //            if (!empty($requestedParams['productinfo'])) {
            //                unset($requestedParams['productinfo']);
            //            }
            $this->obj->set_params($requestedParams);
            $encText = $this->obj->get_parameter_string();
            $frac = $this->obj->get_fraction();
            $this->_saveLogTransaction($transactionId, $requestedParams);
            return $this->renderPartial('csc-redirect', [
                'encText' => $encText,
                'frac' => $frac
            ]);
        }

        // echo $this->integration;die;
        if ($this->integration === self::GATEWAY_SABPAISA) {
            $requestedParams = $this->_setBOIRequestedParams($orderId, $amount, $accountSubHead);
            //            $requestedParams = [
            //                "payerName" => $this->_studentModel->name,
            //                // "payerEmail" => $this->_studentModel->email,
            //                // "payerMobile" => $this->_studentModel->mobile_no,
            //                "payerEmail" => "",
            //                "payerMobile" => "",
            //                "clientTxnId" => $orderId,
            //                "amount" => $amount,
            //                "amountType" => "INR",
            //                'udf1' => $this->_studentModel->academic_year_code,
            //                'udf2' => $this->_studentModel->block_code,
            //                'udf3' => $params['accountSubHead'],
            //                'udf4' => $this->_studentModel->course_code,
            //                'udf5' => $this->_studentModel->father_name,
            //                "udf6" => $this->appModule,
            //                "udf7" => $this->paymentMethod,
            //                "udf8" => Transaction::PORTAL_SDMIS,
            //                "udf9" => "",
            //                "udf10" => "",
            //                "udf11" => "",
            //                "udf12" => "",
            //                "udf13" => "",
            //                "udf14" => "",
            //                "udf15" => "",
            //                "udf16" => "",
            //                "udf18" => "",
            //                "udf19" => "",
            //                "udf20" => "",
            //                "channelId" => "W",
            //                "programId" => "",
            //                "mcc" => "",
            //                "transDate" => date('Y-m-d H:i:s')
            //            ];
            //            
            $this->obj->set_params($requestedParams);
            $encData = $this->obj->get_parameter_string();
            $this->_saveLogTransaction($transactionId, $requestedParams);
            return $this->renderPartial('sab-paisa-redirect', [
                'encData' => $encData,
                'clientCode' => Yii::$app->params['sabpaisa'][$this->paymentMethod]['clientCode'],
                'action' => Yii::$app->params['sabpaisa']['url']
            ]);
        }

        if ($this->integration === self::GATEWAY_CCAVENUE) {
            $requestedParams = $this->_setCCAvenueRequestedParams($orderId, $amount, $accountSubHead);
       
            $this->obj->set_params($requestedParams);
            $encRequest = $this->obj->get_parameter_string();
            $this->_saveLogTransaction($transactionId, $requestedParams);
            return $this->renderPartial('ccavenue-redirect', [
                'encRequest' => $encRequest,
                'accessCode' =>  $this->obj->accessCode,
                'action' => $this->obj->url
            ]);
        }


        // clear session information
        //        $this->clearTransaction();
        //        $this->setTransaction([
        //            'transactionId' => $orderId
        //        ]);


        //        if ($this->integration === self::GATEWAY_PAYU) {
        //            $requestedParams['key'] = $this->obj->merchantKey;
        //            $hash = $this->obj->hashSalt($requestedParams);
        //            $requestedParams['hash'] = $hash;
        //            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/success';
        //            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/failed';
        //            if (!empty($requestedParams['onDemandData'])) {
        //                unset($requestedParams['onDemandData']);
        //            }
        //
        //            return $this->renderPartial('payu-redirect', [
        //                        'action' => Yii::$app->params['payu']['url'] . '/_payment',
        //                        'paramList' => $requestedParams
        //            ]);
        //        }        
        //
        //        if ($this->integration === self::GATEWAY_ICICI) {
        //                $this->obj->referenceNo = $orderId;
        //                $this->obj->amount = (int)$amount;
        //                $this->_encryptIciciRequest();
        //                
        //            return $this->renderPartial('icici-redirect', [
        //                        'action' => Yii::$app->params['icici']['url'],
        //                        'paramList' => $this->obj->postData
        //		]);
        //                    
        //        }
        //        if ($this->integration === self::GATEWAY_CSC) {
        //            if (!empty($requestedParams['onDemandData'])) {
        //                unset($requestedParams['onDemandData']);
        //            }
        //            if (!empty($requestedParams['productinfo'])) {
        //                unset($requestedParams['productinfo']);
        //            }
        //            $this->obj->set_params($requestedParams);
        //            $encText = $this->obj->get_parameter_string();
        //            $frac = $this->obj->get_fraction();
        //            return $this->renderPartial('csc-redirect', [
        //                'encText' => $encText,
        //                'frac' => $frac
        //            ]);
        //        }
        //
        //        if ($this->integration === self::GATEWAY_SABPAISA) {     
        //            $this->obj->set_params($requestedParams);
        //            $encData = $this->obj->get_parameter_string();
        //            return $this->renderPartial('sab-paisa-redirect', [
        //                'encData' => $encData,
        //                'clientCode' => Yii::$app->params['sabpaisa'][$this->paymentMethod]['clientCode'],
        //                'action' => Yii::$app->params['sabpaisa']['url']
        //            ]);
        //        }
    }

    /**
     * 
     * @param type $transactionId
     * @param type $requestedParams
     * save requested data into log_transaction table
     */
    private function _saveLogTransaction($transactionId, $requestedParams)
    {
        $logParams = [
            'type' => \common\models\LogTransaction::TYPE_TRANSACTION,
            'transaction_id' => $transactionId,
            'status' => Transaction::TYPE_STATUS_FOR_CREATED,
            'request' => \yii\helpers\Json::encode($requestedParams)
        ];
        $this->logTransactionId = (new \common\models\LogTransaction)->createLogTransaction($logParams);
    }


    /**
     * 
     * @param type $orderId
     * @param type $amount
     * @param type $accountSubHead
     * @return string
     * Set PayU requested params
     */
    private function _setPayURequestedParams($orderId, $amount, $accountSubHead)
    {
        $requestedParams = [
            'txnid' => $orderId,
            'amount' => $amount,
            'productinfo' => $this->appModule,
            'firstname' => $this->_studentModel->name,
            'udf1' => $this->_studentModel->academic_year_code . '-' . $this->_studentModel->block_code,
            'udf2' => $accountSubHead,
            'udf3' => $this->_studentModel->course_code,
            'udf4' => $this->_studentModel->father_name,
            'udf5' => Transaction::PORTAL_SDMIS
        ];

        $requestedParams['key'] = $this->obj->merchantKey;
        $hash = $this->obj->hashSalt($requestedParams);
        $requestedParams['hash'] = $hash;
        $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/success';
        $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/failed';
        if (!empty($requestedParams['onDemandData'])) {
            unset($requestedParams['onDemandData']);
        }
        return $requestedParams;
    }

    private function _setICICIRequestedParams($orderId, $amount, $accountSubHead)
    {
        $requestedParams = [
            'referenceno' => $orderId,
            'txn_amount' => $amount,
            'returnurl' => $this->obj->response,
            'productinfo' => $this->appModule,
            'firstname' => $this->_studentModel->name,
            'param_1' => $this->_studentModel->academic_year_code . '-' . $this->_studentModel->block_code,
            'account-sub-head' => $accountSubHead,
            'param_3' => $this->_studentModel->course_code,
            'param_4' => $this->_studentModel->father_name,
            'param_5' => Transaction::PORTAL_SDMIS
        ];
        return $requestedParams;
    }

    private function _setCSCRequestedParams($orderId, $amount, $accountSubHead, $params)
    {
        $requestedParams = [
            'csc_id' => $params['csc'],
            'merchant_receipt_no' => $orderId,
            'txn_amount' => $amount,
            'return_url' => $this->obj->surlFee,
            'cancel_url' => $this->obj->furlFee,
            'product_id' => $this->obj->productId,
            'merchant_txn' => $orderId,
            'productinfo' => $this->appModule,
            'param_1' => $this->_studentModel->academic_year_code . '-' . $this->_studentModel->block_code,
            'param_2' => $accountSubHead,
            'param_3' => $this->_studentModel->course_code,
            'param_4' => $this->_studentModel->father_name,
            'param_5' => Transaction::PORTAL_SDMIS
        ];

        if (!empty($requestedParams['onDemandData'])) {
            unset($requestedParams['onDemandData']);
        }
        if (!empty($requestedParams['productinfo'])) {
            unset($requestedParams['productinfo']);
        }
        return $requestedParams;
    }

    private function _setBOIRequestedParams($orderId, $amount, $accountSubHead)
    {
        $requestedParams = [
            "payerName" => $this->_studentModel->name,
            // "payerEmail" => $this->_studentModel->email,
            // "payerMobile" => $this->_studentModel->mobile_no,
            "payerEmail" => "",
            "payerMobile" => "",
            "clientTxnId" => $orderId,
            "amount" => $amount,
            "amountType" => "INR",
            'udf1' => $this->_studentModel->academic_year_code . '-' . $this->_studentModel->block_code,
            'udf2' => $accountSubHead,
            'udf3' => $this->_studentModel->course_code,
            'udf4' => $this->_studentModel->father_name,
            "udf5" => Transaction::PORTAL_SDMIS,
            "udf6" => $this->appModule,
            "udf7" => $this->paymentMethod,
            "udf9" => "",
            "udf10" => "",
            "udf11" => "",
            "udf12" => "",
            "udf13" => "",
            "udf14" => "",
            "udf15" => "",
            "udf16" => "",
            "udf18" => "",
            "udf19" => "",
            "udf20" => "",
            "channelId" => "W",
            "programId" => "",
            "mcc" => "",
            "transDate" => date('Y-m-d H:i:s')
        ];
        return $requestedParams;
    }

    private function _setCCAvenueRequestedParams($orderId, $amount, $accountSubHead)
    {
        $requestedParams = [
            'order_id' => $orderId,
            'amount' => $amount,
            'currency' => $this->obj->currency,
            'redirect_url' => Yii::$app->params['rootHttpPath'] . '/payment/ccavenue/response',
            'cancel_url' => Yii::$app->params['rootHttpPath'] . '/payment/ccavenue/response',
            'language' => $this->obj->language,
            'merchant_param1' => $this->_studentModel->academic_year_code . '-' . $this->_studentModel->block_code,
            'merchant_param2' => $accountSubHead . "|". $this->appModule,
            'merchant_param3' => $this->_studentModel->course_code,
            'merchant_param4' => $this->_studentModel->father_name,
            'merchant_param5' => Transaction::PORTAL_SDMIS
        ];
        return $requestedParams;
    }

    private function __responseTransaction($transactionId, $status, $responseParams = [])
    {
        $transactionModel = Transaction::findByTransactionId($transactionId, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($transactionModel)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        // $transaction = \Yii::$app->db->beginTransaction();

        try {

            $transStatus = Transaction::TYPE_STATUS_PENDING;
            if (isset($responseParams['unmappedstatus']) && !empty($responseParams['unmappedstatus'])) {
                $unmappedStatus = $responseParams['unmappedstatus'];
                if (
                    in_array($unmappedStatus, [Transaction::UNMAPPED_STATUS_1, Transaction::UNMAPPED_STATUS_2, Transaction::UNMAPPED_STATUS_3, Transaction::UNMAPPED_STATUS_4, Transaction::UNMAPPED_STATUS_5])
                    && $status == Transaction::PAYMENT_FAILURE
                ) {
                    $transStatus = Transaction::TYPE_STATUS_FAILED;
                }
            }
            if ($status == Transaction::PAYMENT_SUCCESS) {
                $this->setSuccessMessage('Payment has been recieved successfully.');
                $transStatus = Transaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
            } else {
                $this->setErrorMessage('Payment declined by gateway due to cancelation or some error. please try again.');
            }

            $transactionModel->status = $transStatus;
            if ($this->integration == self::GATEWAY_PAYU) {
                $transactionModel->response_amount = !empty($responseParams['amount']) ? $responseParams['amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['mihpayid']) ? $responseParams['mihpayid'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['error_Message']) ? $responseParams['error_Message'] : NULL;
            }
            if ($this->integration == self::GATEWAY_CSC) {
                $transactionModel->response_amount = !empty($responseParams['txn_amount']) ? $responseParams['txn_amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['csc_txn']) ? $responseParams['csc_txn'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['status_message']) ? $responseParams['status_message'] : NULL;
            }
            if ($this->integration == self::GATEWAY_ICICI) {
                $transactionModel->response_amount = !empty($responseParams['Total_Amount']) ? $responseParams['Total_Amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['Unique_Ref_Number']) ? $responseParams['Unique_Ref_Number'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['status']) ? $responseParams['status'] : NULL;
            }
            $responseData = \yii\helpers\Json::encode($responseParams);
            if (empty($responseData)) {
                $responseData = serialize($responseParams);
            }
            $transactionModel->responseData = $responseData;
            $transactionModel->response = $responseData;
            //            echo "<pre>";
            //            print_r($transactionModel);exit;
            if ($transactionModel->save()) {
                //                $logTransaction = \common\models\LogTransaction::findByTransactionId($transactionModel->id, [
                //                    'type' => LogTransaction::TYPE_TRANSACTION,
                //                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                //                ]);
                //if ($logTransaction !== null) {
                //                    $logTransaction = new LogTransaction();
                //                    $responseData = \yii\helpers\Json::encode($responseParams);
                //                    if (empty($responseData)) {
                //                        $responseData = serialize($responseParams);
                //                    }
                //                    $logTransaction->response_amount = $transactionModel->response_amount;
                //                    $logTransaction->response = $responseData;
                //                    $logTransaction->gateway_id = $transactionModel->gateway_id;
                //                    $logTransaction->save();
                //}

                // $transaction->commit()
                //                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                //                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                //                ]);
                //
                //                if ($transactionDetails !== null) {
                //                    $responseData = \yii\helpers\Json::encode($responseParams);
                //                    if (empty($responseData)) {
                //                        $responseData = serialize($responseParams);
                //                    }
                //                    $transactionDetails->response_data = $responseData;
                //                    $transactionDetails->save(true, ['response_data']);
                //                }

                // $transaction->commit();
                if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                }
            }

            $this->clearTransaction();
        } catch (Exception $ex) {
            // $transaction->rollBack();
            $this->clearTransaction();
            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
    }

    private function __responseTransactionOther($transactionId, $status, $responseParams = [])
    {
        $transactionModel = Transaction::findByTransactionId($transactionId, [
            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);

        // print_r($responseParams);die;

        if (empty($transactionModel)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $transStatus = Transaction::TYPE_STATUS_FAILED;
            if ($status == Transaction::PAYMENT_SUCCESS) {
                $this->setSuccessMessage('Payment has been recieved successfully.');
                $transStatus = Transaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
            } else {
                $this->setErrorMessage('Payment declined by gateway due to cancelation or some error. please try again.');
            }


            if ($this->integration == self::GATEWAY_PAYU) {
                $transactionModel->response_amount = !empty($responseParams['amount']) ? $responseParams['amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['mihpayid']) ? $responseParams['mihpayid'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['error_Message']) ? $responseParams['error_Message'] : NULL;
            }
            if ($this->integration == self::GATEWAY_CSC) {
                $transactionModel->response_amount = !empty($responseParams['txn_amount']) ? $responseParams['txn_amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['csc_txn']) ? $responseParams['csc_txn'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['status_message']) ? $responseParams['status_message'] : NULL;
            }
            if ($this->integration == self::GATEWAY_ICICI) {
                $transactionModel->response_amount = !empty($responseParams['Total_Amount']) ? $responseParams['Total_Amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['Unique_Ref_Number']) ? $responseParams['Unique_Ref_Number'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['status']) ? $responseParams['status'] : NULL;
            }
            if ($this->integration == self::GATEWAY_SABPAISA) {
                $transactionModel->response_amount = !empty($responseParams['amount']) ? $responseParams['amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['sabpaisaTxnId']) ? $responseParams['sabpaisaTxnId'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['status']) ? $responseParams['status'] : NULL;
                if (isset($responseParams['statusCode']) && isset($responseParams['status']) && in_array($responseParams['statusCode'], [Transaction::BOI_STATUS_FAILED_CODE, Transaction::BOI_STATUS_SUCCESS_CODE]) && in_array($responseParams['status'], [Transaction::BOI_STATUS_FAILED, Transaction::BOI_STATUS_SUCCESS])) {
                    $this->appModule = $responseParams['udf6'] ?? StudentFee::MODULE_REGISTRATION;
                    $this->paymentMethod = $responseParams['udf7'] ?? StudentFee::PAYMENT_MODE_BOI;
                    $this->__initPaymentClient($this->paymentMethod, [
                        'appModule' => $this->appModule
                    ]);
                    $this->obj->acknowledgePayment($transactionId);
                }
                if ($responseParams['status'] == Transaction::BOI_STATUS_CHALLAN_GENERATED || $responseParams['status'] == Transaction::BOI_STATUS_CHALLAN_INITIATED) {
                    $transStatus = Transaction::TYPE_STATUS_PENDING;
                }
            }
            if ($this->integration == self::GATEWAY_CCAVENUE) {
                $transactionModel->response_amount = !empty($responseParams['amount']) ? $responseParams['amount'] : NULL;
                $transactionModel->gateway_id = !empty($responseParams['tracking_id']) ? $responseParams['tracking_id'] : NULL;
                if($responseParams['order_status'] == self::CCAVENUE_SUCCESS){
                    $transactionModel->failed_msg = !empty($responseParams['status_message'])  ? $responseParams['status_message'] : $responseParams['order_status'];
                } else {
                    $transactionModel->failed_msg = !empty($responseParams['failure_message']) ? $responseParams['failure_message'] : $responseParams['order_status'];
                }
            }

            $transactionModel->status = $transStatus;
            $responseData = \yii\helpers\Json::encode($responseParams);
            if (empty($responseData)) {
                $responseData = serialize($responseParams);
            }
            $transactionModel->responseData = $responseData;
            $transactionModel->response = $responseData;
            if ($transactionModel->save()) {
                //                $logTransaction = LogTransaction::findByTransactionId($transactionModel->id, [
                //                    'type' => LogTransaction::TYPE_TRANSACTION,
                //                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                //                ]);
                //                 if ($logTransaction !== null) {
                //                    $responseData = \yii\helpers\Json::encode($responseParams);
                //                    if (empty($responseData)) {
                //                        $responseData = serialize($responseParams);
                //                    }
                //                    $logTransaction->response_amount = $transactionModel->response_amount;
                //                    $logTransaction->response = $responseData;
                //                    $logTransaction->gateway_id = $transactionModel->gateway_id;
                //                    $logTransaction->save();
                //                }
                //                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                //                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                //                ]);
                //
                //                if ($transactionDetails !== null) {
                //                    $responseData = \yii\helpers\Json::encode($responseParams);
                //                    if (empty($responseData)) {
                //                        $responseData = serialize($responseParams);
                //                    }
                //                    $transactionDetails->response_data = $responseData;
                //                    $transactionDetails->save(true, ['response_data']);
                //                }
                //
                $transaction->commit();
                if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                }
            }

            $this->clearTransaction();
        } catch (Exception $ex) {
            $transaction->rollBack();
            $this->clearTransaction();
            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
    }

    protected function _validateAdmission()
    {
        if (empty($this->_studentModel->regional_code)) {
            throw new AppException('Oops!! Regional Center can\'t be blank, kindly fill the form correctly');
        }

        if (in_array($this->_studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
            \common\models\StudentStudyCenter::checkStudyCenterSeats($this->studentId, $this->_studentModel->stream_code, $this->_studentModel->block_code, $this->_studentModel->academic_year_code);
        }

        if (in_array($this->_studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
            \common\models\StudentExamOndemand::checkStudentExamSubjects($this->studentId);
        }

        if (in_array($this->_studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE]) && $this->_studentModel->is_special_category !== Student::SPECIAL_CATEGORY_NEPIA) {
            \common\models\StudentStudyCenter::checkStudyCenterData();
        }

        $isEserviceApplied = \common\models\StudentEservice::findByStudentId($this->studentId, [
            'eserviceId' => \common\models\Eservice::CHANGE_STREAM,
            'updatedDetails' => Stream::STREAM_1CODE,
            'existOnly' => true
        ]);

        // check last payment date
        if (!$isEserviceApplied && !\common\models\BlockDate::isEligibleForPayment($this->studentId)) {
            throw new AppException('Payment for Stream-' . $this->_studentModel->stream_code . ', Block-' . substr($this->_studentModel->block_code, -1) . ' and Academic Year-' . $this->_studentModel->academic_year_code . ' has been closed !!');
        }

        if (is_numeric(substr($this->_studentModel->master_name, -1))) {
            throw new AppException('Oops!! you are not allowed to pay registration fee as this account has duplicate details. Please contact your regional center');
        }
    }

    private function __initPaymentClient($paymentMethod, $params = [])
    {
        if ($this->integration === self::GATEWAY_PAYU) {
            $this->_setPayuConfig($paymentMethod);
        } else if ($this->integration === self::GATEWAY_CSC) {
            $this->_setCscConfig($paymentMethod, $params);
        } else if ($this->integration === self::GATEWAY_ICICI) {
            $this->_setIciciConfig($paymentMethod);
        } else if ($this->integration === self::GATEWAY_SABPAISA) {
            $this->_setSabpaisaConfig($paymentMethod);
        } else if ($this->integration === self::GATEWAY_CCAVENUE) {
            $this->_setCCAvenueConfig($paymentMethod);
        }
    }

    /**
     * Set payu configuration
     */
    private function _setIciciConfig($paymentMethod)
    {
        $this->obj = new \components\Icici(['paymentMethod' => $paymentMethod]);
    }

    /**
     * Set payu configuration
     */
    private function _setPayuConfig($paymentMethod)
    {
        $this->obj = new \components\PayuMoney(['paymentMethod' => $paymentMethod]);
    }

    /**
     * Set ccavenue configuration
     */
    private function _setCCAvenueConfig($paymentMethod)
    {
        $this->obj = new \components\CCAvenue(['paymentMethod' => $paymentMethod]);
    }

    /**
     * Set csc-wallet configuration
     */
    private function _setCscConfig($paymentMethod, $params = [])
    {
        $dataParams = ['paymentMethod' => $paymentMethod];
        if (!empty($params) && !empty($params['appModule'])) {
            $dataParams['appModule'] = $params['appModule'];
        }
        $this->obj = new \components\cscwallet\CscWallet($dataParams);
    }

    /**
     * Set Sab Paisa configuration
     */
    private function _setSabpaisaConfig($paymentMethod, $params = [])
    {
        $dataParams = ['paymentMethod' => $paymentMethod];
        if (!empty($params) && !empty($params['appModule'])) {
            $dataParams['appModule'] = $params['appModule'];
        }
        $this->obj = new \components\SabPaisa($dataParams);
    }

    private function _encryptIciciRequest($requestedParams)
    {
        $mandatory_fields = $this->obj->referenceNo . "|" . $this->obj->submerchantKey . "|" . $this->obj->amount;

        // $optional_fields = $this->obj->referenceNo. "|". $this->appModule. "|". $this->_studentModel->name. "|". $this->_studentModel->stream_code . "|" . $this->_studentModel->course_code. "|". $this->_studentModel->father_name;
        // optional fields updated
        $optional_fields = $this->appModule . "|" . $this->_studentModel->name . "|" . $this->_studentModel->academic_year_code . '-' . $this->_studentModel->block_code . '-' . $this->_studentModel->course_code . '|' . $requestedParams['account-sub-head'] . '|' . $this->_studentModel->father_name . "|" . Transaction::PORTAL_SDMIS;

        //Start Encrypted Form 
        $enc_ref_no = $this->obj->aes128Encrypt($this->obj->referenceNo, $this->obj->aesKey);
        $enc_amount = $this->obj->aes128Encrypt($this->obj->amount, $this->obj->aesKey);
        $enc_submerchant_id = $this->obj->aes128Encrypt($this->obj->submerchantKey, $this->obj->aesKey);
        $enc_return_url = $this->obj->aes128Encrypt($this->obj->response, $this->obj->aesKey);
        $enc_paymode = $this->obj->aes128Encrypt($this->obj->payMode, $this->obj->aesKey);
        $enc_mandacory_fields = $this->obj->aes128Encrypt($mandatory_fields, $this->obj->aesKey);
        $enc_optional_fields = $this->obj->aes128Encrypt($optional_fields, $this->obj->aesKey);

        $postParams['merchantid'] = $this->obj->merchantKey;
        $postParams['optional fields'] = $enc_optional_fields;
        $postParams['Reference No'] = $enc_ref_no;
        $postParams['transaction amount'] = $enc_amount;
        $postParams['submerchantid'] = $enc_submerchant_id;
        $postParams['returnurl'] = $enc_return_url;
        $postParams['paymode'] = $enc_paymode;
        $postParams['mandatory fields'] = $enc_mandacory_fields;

        $this->obj->postData = $postParams;
        //$this->obj->getPaymentUrl($postParams);
    }

    protected function findStudentModel($guid)
    {
        $studentModel = Student::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentModel)) {
            throw new \components\exceptions\AppException("Sorry, you are trying to access this student doesn't exist.");
        }

        return $studentModel;
    }

    private function clearTransaction()
    {
        if (\Yii::$app->session->has($this->sessionKey)) {
            \Yii::$app->session->remove($this->sessionKey);
        }
        return true;
    }

    public function setTransaction($data)
    {
        if (\Yii::$app->session->has($this->sessionKey)) {
            \Yii::$app->session->remove($this->sessionKey);
        }
        \Yii::$app->session->set($this->sessionKey, $data);
        return true;
    }

    public function getTransaction()
    {
        if (\Yii::$app->session->has($this->sessionKey)) {
            return \Yii::$app->session->get($this->sessionKey);
        }
        return [];
    }

    protected function getFeesData()
    {
        if ($this->appModule === StudentFee::MODULE_REGISTRATION) {
            $this->_validateAdmission();
            $data = $this->getStudentFeeIdAndAmount($this->appModule);
        } elseif ($this->appModule === StudentFee::MODULE_SHORT_FEE) {
            $data = $this->getStudentFeeIdAndAmount($this->appModule);
        } elseif ($this->appModule === StudentFee::MODULE_ONDEMAND_BOOK) {
            $data = $this->getOndemandFeeData();
        } elseif ($this->appModule === StudentFee::MODULE_E_SERVICES) {
            $data = $this->getEserviceFeeData();
        } elseif ($this->appModule === StudentFee::MODULE_RESULT_CORRECTION) {
            $data = $this->getCorrectionFeeData();
        } elseif ($this->appModule === StudentFee::MODULE_EXAM_FEE) {
            $data = $this->getPublicExmaFeeData();
        } elseif ($this->appModule === StudentFee::MODULE_RECHECK_FEE) {
            $data = $this->getRecheckFeeData();
        } elseif ($this->appModule === StudentFee::MODULE_TMA_FEE) {
            $data = $this->getTmaFeeData();
        }
        return $data;
    }

    protected function getStudentFeeIdAndAmount($appModule)
    {
        if ($this->appModule == 'REGISTRATION') {
            $student = Student::findById($this->studentId);
            if ($student['admission_type'] == Student::ADMISSION_TYPE_DOMESTIC) {
                $result = \common\models\StudentFee::calculateStudentFees($this->studentId);
            } elseif ($student['admission_type'] == Student::ADMISSION_TYPE_FOREIGN) {
                $result = \common\models\StudentFee::calculateInternationalStudentFees($this->studentId);
            }
        }

        $model = StudentFee::findByStudentId($this->studentId, [
            'module' => $appModule,
            'payStatus' => StudentFee::STATUS_UNPAID
        ]);

        if (empty($model)) {
            throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
        }

        return $model;
    }

    protected function setParametersForInr($totalFee)
    {
        $currencyRate = Yii::$app->params['exchangeRate'];
        //$currencyRate = Helper::getCurrencyRate();

        if (empty($currencyRate)) {
            throw new \components\exceptions\AppException('Oops!! currency conversion is not possible. Please pay in USD');
        }

        $inrFee = $currencyRate * $totalFee;

        return $inrFee;
    }



    protected function getOndemandFeeData()
    {
        $feeParams['onDemand'] = \common\models\Subject::IS_ON_DEMAND_YES;
        $feeParams['moduleType'] = Yii::$app->session->get($this->studentId . '-student-fee-module-type');
        $feeParams['examCenter'] = $this->postParams['RegistrationForm']['exam_center'];
        $reAppearFee = StudentFee::calculateReAppearStudentFees($this->postParams['RegistrationForm']['subject_code'], $feeParams);
        if (empty($reAppearFee) || empty($reAppearFee['total_fee'])) {
            throw new AppException('Sorry, No student re-appear fees details found.');
        }
        return $reAppearFee;
    }

    protected function getEserviceFeeData()
    {
        if (!empty(Yii::$app->session['eserviceParams']) && empty($this->postParams)) {
            $params = Yii::$app->session['eserviceParams'];
            $this->paymentMethod = $params['payment_method'];
            $studentFeeModel = StudentFee::findById($params['student_fee_id']);
            $params['total_fee'] = $params['fees'];
            $params['id'] = $params['student_fee_id'];
            $params['account_sub_head'] = $studentFeeModel['account_sub_head'];
            return $params;
        } else {
            $studentFeeModel = StudentFee::findById($this->postParams['feeId']);
            if (empty($studentFeeModel)) {
                throw new AppException('Oops someting went wrong while processing change detail fee.');
            }
            return [
                'id' => $studentFeeModel['id'],
                'total_fee' => $studentFeeModel['total_fee'],
                'account_sub_head' => $studentFeeModel['account_sub_head'],
            ];
        }
    }

    protected function getCorrectionFeeData()
    {
        if (!empty(Yii::$app->session['resultCorrectionParams']) && empty($this->postParams)) {
            $params = Yii::$app->session['resultCorrectionParams'];
            $this->paymentMethod = $params['payment_method'];
            $studentFeeModel = StudentFee::findById($params['student_fee_id']);
            $params['total_fee'] = $params['fees'];
            $params['id'] = $params['student_fee_id'];
            $params['account_sub_head'] = $studentFeeModel['account_sub_head'];
            return $params;
        } else {
            $studentFeeModel = StudentFee::findById($this->postParams['feeId']);
            if (empty($studentFeeModel)) {
                throw new AppException('Oops someting went wrong while processing change detail fee.');
            }
            return [
                'id' => $studentFeeModel['id'],
                'total_fee' => $studentFeeModel['total_fee'],
                'account_sub_head' => $studentFeeModel['account_sub_head'],
            ];
        }
    }

    protected function getPublicExmaFeeData()
    {
        if (!isset($this->postParams['feeId']) || empty($this->postParams['feeId'])) {
            throw new AppException('Sorry, No exam fees details found.');
        }
        $studentFee = StudentFee::getStudentExamFee($this->postParams['feeId']);
        if (empty($studentFee)) {
            throw new AppException('Sorry, No exam fees details found.');
        }
        return $studentFee;
    }

    protected function getTmaFeeData()
    {
        $studentFee = StudentFee::getStudentTmaFee($this->postParams['feeId']);
        if (empty($studentFee)) {
            throw new AppException('Sorry, No TMA fees details found.');
        }
        return $studentFee;
    }

    protected function getRecheckFeeData()
    {
        if (!empty($this->postParams['feeId'])) {
            $studentFee = StudentFee::getStudentPublicExamRecheckFee($this->postParams['feeId']);
        } else {
            $studentFee = StudentFee::getStudentRecheckFee($this->studentId);
        }
        if (empty($studentFee)) {
            throw new AppException('Sorry, No exam fees details found.');
        }
        return $studentFee;
    }

    /**
     * csc connect
     * @return type
     * @throws AppException
     */
    public function actionConnect()
    {
        if (empty($this->postParams)) {
            throw new AppException('Before payment please select a payment method.');
        }
        Yii::$app->session->set($this->studentId . '-csc-details', $this->postParams);
        Yii::$app->session->set($this->studentId . 'appModule', $this->appModule);

        $this->__initPaymentClient($this->postParams['paymentMethod'], [
            'appModule' => $this->appModule
        ]);

        $authParameters = "response_type=" . Yii::$app->params['csc.wallet']['responseType'] . "&client_id=" . $this->obj->clientId . "&redirect_uri=" . $this->obj->cscConnectRedirectUrl . "&state=" . $this->_studentModel->guid;
        $url = $this->obj->authorizationEndpointUrl . "?" . $authParameters;

        return $this->redirect($url);
    }

    /**
     * csc connect response
     * @param type $code
     * @param type $state
     * @return type
     * @throws AppException
     */
    public function actionConnectResponse($code, $state)
    {
        if (empty($code) || empty($state)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from csc connect.");
        }
        if (empty($this->_studentModel)) {
            $studentModel = Student::findByGuid($state, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            if (empty($studentModel)) {
                throw new AppException("Oops! STATE mismatch.");
            }
            $this->studentId = $studentModel->id;
            $this->_studentModel = $studentModel;
        }

        $appModule = Yii::$app->session->get($this->studentId . 'appModule');
        if (empty($appModule)) {
            $this->setErrorMessage('Invalid module name at connect respose!');
            return $this->redirect(['/home/dashboard']);
        }
        $this->__initPaymentClient(\common\models\StudentFee::PAYMENT_MODE_CSC_WALLET, [
            'appModule' => $appModule
        ]);

        if (!$state || $state != $this->_studentModel->guid) {
            throw new AppException("Oops! STATE mismatch.");
        }
        $connectResponseData = [];
        $connectResponseData['code'] = $code;
        //fetch token
        $postData = [
            'code' => $code,
            'redirect_uri' => $this->obj->cscConnectRedirectUrl,
            'grant_type' => 'authorization_code',
            'client_id' => $this->obj->clientId,
            'client_secret' => $this->obj->connectEncrypt($this->obj->clientSecret)
        ];

        $token_resp = $this->obj->fetch_data($this->obj->tokenEndpointUrl, $postData, false);
        $token_resp_data = (array) \yii\helpers\Json::decode($token_resp);

        $access_token = $token_resp_data && isset($token_resp_data['access_token']) ? $token_resp_data['access_token'] : false;

        if (!$access_token) {
            throw new AppException("Oops! No token");
        }

        $header_data = [
            'Authorization' => 'Bearer ' . $access_token
        ];

        $response = $this->obj->fetch_data($this->obj->resourceUrl . '?access_token=' . $access_token, false, $header_data);
        $response = \yii\helpers\Json::decode($response);

        if (!isset($response['User']['email']) || !isset($response['User']['username'])) {
            $this->setErrorMessage('Invalid CSC Login!');
            return $this->redirect(['/home/dashboard']);
        }
        $connectResponseData['token_resp_data'] = $token_resp_data;
        $connectResponseData['user_resp_data'] = $response;
        if (!empty($connectResponseData)) {
            Yii::$app->session->set($this->studentId . '_connectResponseData', \yii\helpers\Json::encode($connectResponseData));
        }
        return $this->redirect(['request', 'csc' => $response['User']['username']]);
    }

    /**
     * Handles csc Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCscSuccess()
    {
        $appModule = Yii::$app->session->get($this->studentId . 'appModule');
        $this->__initPaymentClient(\common\models\StudentFee::PAYMENT_MODE_CSC_WALLET, [
            'appModule' => $appModule
        ]);
        $bridge_message = $this->obj->get_bridge_message();
        $finalParams = explode('|', $bridge_message);

        //breack with pipe operators
        $params = array();
        foreach ($finalParams as $param) {
            $param = explode('=', $param);
            if (isset($param[0]) && !empty($param[0])) {
                $params[$param[0]] = (isset($param[1])) ? $param[1] : "";
            }
        }

        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return self::actionSuccess($params);
    }

    public function processCCAvenueEncResponse($encResp)
    {
        $this->obj = new \components\CCAvenue([
            'paymentMethod' => StudentFee::PAYMENT_MODE_CCAVENUE
        ]);
        return $this->obj->processEncResponse($encResp);
    }
}
