<?php

namespace backend\controllers;

use common\models\AccountHead;
use common\models\BulkTransaction;
use common\models\BulkTransactionDetail;
use common\models\caching\ModelCache;
use common\models\LogTransaction;
use common\models\OtherFee;
use common\models\OtherTransaction;
use common\models\StudentFee;
use common\models\StudyCenter;
use common\models\Transaction;
use common\models\User;
use common\models\UserConnection;
use components\exceptions\AppException;
use Yii;

/**
 * Description of PaymentController
 *
 * @author Ravi
 */
class PaymentController extends HomeController
{
    private $payuObj;
    private $studyCenterId = 0;
    private $_studyCenterModel = null;
    const PAYMENT_SUCCESS = 'success';
    const PAYMENT_FAILURE = 'failure';

    protected $userId = null;
    protected $_userModel = null;
    protected $appModule = null;
    protected $integration = null; //payu,csc,icici
    protected $paymentMethod = null;
    protected $postParams = null;
    protected $students = null;
    protected $studentFeeIds = null;
    protected $studyCentreId = null;
    protected $logTransactionId = null;
    private $obj;
    private $sessionKey = '_payment';

    const GATEWAY_PAYU = 'payu';
    const GATEWAY_CSC = 'csc';
    const GATEWAY_ICICI = 'icici';
    const GATEWAY_SABPAISA = 'sab-paisa';

    const ICICI_SUCCESS_CODE = 'E000';

    public function behaviors()
    {
        return [
//            'access' => [
//                'class' =>  \components\behaviors\AccessControl::className(),
//                'rules' => [
//                    [
//                        'actions' => ['payu-failed'],
//                        'allow' => true,
//                        'roles' => ['?'],
//                    ],
//                    [
//                        'actions' => ['payu-payment', 'payu-success',
//                            'payu-failed'],
//                        'allow' => true,
//                        'roles' => ['@'],
//                    ]
//                ],
//            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'payu-success' => ['POST'],
                    'payu-failed' => ['POST'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        $parentAction = parent::beforeAction($action);

        if (Yii::$app->controller->action->id == 'payu-payment') {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == null || empty($userConnectionModel['study_center_id'])) {
                //throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            if (isset($userConnectionModel) && !empty($userConnectionModel['study_center_id'])) {
                $this->studyCenterId = $userConnectionModel['study_center_id'];
                $this->_studyCenterModel = StudyCenter::findById($this->studyCenterId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                ]);
            }
        }
        return $parentAction;
    }

    public function actionPayuPayment()
    {
        if (isset(Yii::$app->session['renewalFeeParams'])) {
            $params = Yii::$app->session['renewalFeeParams'];
            if (empty($this->studyCenterId)) {
                $this->studyCenterId = $params['study_center_id'];
                $this->_studyCenterModel = StudyCenter::findById($this->studyCenterId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            }
        } else {
            $params = null;
        }

        $fees = $params['fees'];
        //$fees = 1;
        if (empty($fees) || empty($fees)) {
            throw new AppException("Sorry, Renewal fee details doesn't exist or deleted. Please contact with administrator.");
        }

        $paymentMethod = $params['payment_method'];
        if (empty($paymentMethod)) {
            throw new AppException('Before payment please select a payment method.');
        }

        $this->_setPayuConfig($paymentMethod);
//        $existingDataResponse = $this->_checkExistingRenewalPayment();
//            if($existingDataResponse == true){
//                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
//                    . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
//                return $this->redirect(['/home/dashboard']);
//            }
        $transactionModel = new OtherTransaction;
        $orderId = $this->payuObj->createTransactionId();

        $otherFeesId = $params['other_fee_id'];

        $requestedParams = [
            'key' => $this->payuObj->merchantKey,
            'txnid' => $orderId,
            'amount' => $fees,
            'productinfo' => !empty($params['isShortFee']) ? \common\models\OtherFee::MODULE_SHORT_FEE : \common\models\OtherFee::MODULE_RENEWAL,
            'firstname' => preg_replace("/[^A-Za-z0-9. ]/", '', $this->_studyCenterModel->name),
            'udf1' => $this->_studyCenterModel->code,
            'udf2' => $paymentMethod,
            // 'udf2' => $this->_studentModel->course_code,
            // 'udf3' => $this->_studentModel->father_name
            'udf5' => Transaction::PORTAL_SDMIS
        ];

        $hash = $this->payuObj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-eservice-success']);
        $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed']);

        // Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => $params['payment_method'],
            'other_fees_id' => $otherFeesId,
            'reference_type' => !empty($params['isShortFee']) ? \common\models\OtherFee::SHORT_FEES : OtherFee::STUDY_CENTER_RENEWAL_FEES,
            'reference_id' => $this->_studyCenterModel->id,
            'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
            'amount' => $fees,
            'requested_data' => \yii\helpers\Json::encode($requestedParams),
        ];

        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
        }

        // Yii::$app->session->set($orderId, $transactionId);
        $this->_saveLogTransaction($transactionId, $requestedParams, LogTransaction::TYPE_OTHER_TRANSACTION);
        return $this->renderPartial('payu-redirect', [
            'action' => Yii::$app->params['payu']['url'] . '/_payment',
            'paramList' => $requestedParams,
        ]);
    }

    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuSuccess()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        $paymentMethod = $params['udf2'] ?? '';
        if (!$paymentMethod) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        $this->_setPayuConfig($paymentMethod);
        if (!$this->payuObj->validateHash($params)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        // $session = Yii::$app->session;
        // $payuSessionKey = $params["txnid"];
        // if (!$session->has($payuSessionKey)) {
        //     throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        // }

        // $transactionId = $session->get($payuSessionKey);
        $transactionId = $params['txnid'] ?? '';
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.',
            ];

            $status = OtherTransaction::TYPE_STATUS_FAILED;
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = OtherTransaction::TYPE_STATUS_PAID;
            }

            $transactionModel = OtherTransaction::findByTransactionId($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;

            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $transactionModel->is_consumed = OtherTransaction::IS_CONSUMED_YES;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                OtherFee::processAfterSuccessfullPayment([
                    // 'studyCenterId' => $this->studyCenterId,
                    'studyCenterId' => $transactionModel->reference_id,
                    'otherFeeId' => $transactionModel->other_fees_id,
                ]);
            }
            $transaction->commit();

            // $session->setFlash($message['type'], $message['message']);
            // $session->remove($payuSessionKey);
        } catch (\Exception $ex) {
            $transaction->rollBack();
            // $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', [
            'transactionId' => $transactionId,
        ]);
    }

    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuFailed()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $paymentMethod = $params['udf2'] ?? '';
        if (!$paymentMethod) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        $this->_setPayuConfig($paymentMethod);
        if (!$this->payuObj->validateHash($params)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        // $session = Yii::$app->session;
        // $payuSessionKey = $params["txnid"];
        // if (!$session->has($payuSessionKey)) {
        //     throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        // }

        $transactionId = $params['txnid'] ?? '';

        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.',
            ];

            $status = OtherTransaction::TYPE_STATUS_FAILED;
            $transactionModel = OtherTransaction::findByTransactionId($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            if (!$transactionModel) {
                throw new AppException("Oops! We are unable to process this payment due to get invalid transaction id response from payment gateway.");
            }

            // print_r($transactionModel);die;
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->gateway_id = $params['mihpayid'];
            $transactionModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            // $session->remove($payuSessionKey);
        } catch (\Exception$ex) {
            $transaction->rollBack();
            // $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->redirect(['/home/index']);
    }

    /**
     * Set payu configuration
     */
    private function _setPayuConfig($paymentMethod)
    {
        $this->payuObj = new \components\PayuMoney(['paymentMethod' => $paymentMethod]);
    }

    /**
     * Set Sab Paisa configuration
     */
    private function _setSabpaisaConfig($paymentMethod, $params = [])
    {
        $dataParams = ['paymentMethod' => $paymentMethod];
        if(!empty($params) && !empty($params['appModule'])){
            $dataParams['appModule'] = $params['appModule'];
        }
        $this->payuObj = new \components\SabPaisa($dataParams);
    }

    private function _checkExistingRenewalPayment()
    {
        $studentTransactions = OtherTransaction::getExistingTransaction([
            'referenceId' => $this->studyCenterId,
            'module' => OtherFee::MODULE_RENEWAL,
            'referenceType' => OtherFee::STUDY_CENTER_RENEWAL_FEES,
        ]);

        if (empty($studentTransactions)) {
            return false;
        }

        $transactionIds = [];
        foreach ($studentTransactions as $studentTransaction) {
            $transactionIds[$studentTransaction['type']][] = $studentTransaction['id'];
        }

        if (!empty($transactionIds)) {
            foreach ($transactionIds as $type => $ids) {
                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob([
                    'transactionData' => $ids,
                    'paymentApi' => $type,
                ]);

                OtherTransaction::updateAll([
                    'is_processed' => Transaction::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $ids) . ')');
            }
            return true;
        }
        return false;
    }

    public function actionPaymentReceipt($transactionId)
    {
//        $transactionId = Yii::$app->security->validateData($transactionId, Yii::$app->params['hashKey']);
//        if (!$transactionId) {
//            throw new \components\exceptions\AppException('Invalid payment details');
//        }
        $paymentDetails = \common\models\OtherTransaction::getTransactionsById($transactionId);
        $studyCenterDetails = StudyCenter::findById($paymentDetails['reference_id'],
            ['selectCols' => ['code', 'name']]
        );
        return $this->renderPartial('@common/views/receipt/_payment-receipt', ['paymentDetails' => $paymentDetails, 'studyCenterDetails' => $studyCenterDetails]);
    }

    public function actionBulkPayment()
    {
        $this->integration = self::GATEWAY_PAYU;
        $this->appModule = StudentFee::BULK_PAYMENT;
        $this->paymentMethod = Yii::$app->request->post('paymentMethod');
        if ($this->paymentMethod == StudentFee::PAYMENT_MODE_BOI) {
            $this->integration = self::GATEWAY_SABPAISA;
        }
        $this->postParams = Yii::$app->request->post();
        $this->students = !empty($this->postParams['students']) ? explode(',', $this->postParams['students']) : null;
        $this->studentFeeIds = !empty($this->postParams['studentFeeIds']) ? explode(',', $this->postParams['studentFeeIds']) : null;
        $this->userId = Yii::$app->user->identity->id;
        $this->_userModel = Yii::$app->user->identity;
        $userConnectionModel = UserConnection::findByUserId($this->userId);
        $this->studyCentreId = !empty($userConnectionModel) && !empty($userConnectionModel['study_center_id']) ? $userConnectionModel['study_center_id'] : null;

        return $this->actionRequest();
    }

    public function actionBulkPaymentExamFee()
    {
        // $this->appModule = StudentFee::BULK_PAYMENT_EXAM_FEE;
        $this->integration = self::GATEWAY_PAYU;
        $this->appModule = StudentFee::BULK_PAYMENT_EXAM_FEE;
        $this->paymentMethod = Yii::$app->request->post('paymentMethod');
        if ($this->paymentMethod == StudentFee::PAYMENT_MODE_BOI) {
            $this->integration = self::GATEWAY_SABPAISA;
        }
        $this->postParams = Yii::$app->request->post();
        $this->students = !empty($this->postParams['students']) ? explode(',', $this->postParams['students']) : null;
        $this->studentFeeIds = !empty($this->postParams['studentFeeIds']) ? explode(',', $this->postParams['studentFeeIds']) : null;
        $this->userId = Yii::$app->user->identity->id;
        $this->_userModel = Yii::$app->user->identity;
        $userConnectionModel = UserConnection::findByUserId($this->userId);
        return $this->actionRequest();
    }

    public function actionRequest($csc = null)
    {
        if ($this->appModule === StudentFee::BULK_PAYMENT) {
            $this->_validateAdmission();
            $totalFee = $this->getStudentFeeAmount();
            $this->__initTransaction($totalFee, $this->appModule);
        }
        if ($this->appModule === StudentFee::BULK_PAYMENT_EXAM_FEE) {
            $this->_validateAdmission();
            $totalFee = $this->getStudentFeeAmountByStudentId();
            $this->__initTransaction($totalFee, $this->appModule);
        }
    }

    protected function getStudentFeeAmount()
    {
        $studentFeeModels = [];
        $studentFeeModels = StudentFee::findByAccountHeadCode(AccountHead::TYPE_REGISTRATION, [
            'studentId' => $this->students,
            'payStatus' => StudentFee::STATUS_UNPAID,
            'resultCount' => ModelCache::RETURN_ALL,
        ]);

        $totalFee = 0;
        foreach ($studentFeeModels as $key => $studentFeeModel) {
            $totalFee += $studentFeeModel['total_fee'];
        }

        return $totalFee;
    }

    protected function getStudentFeeAmountByStudentId()
    {
        $studentFeeModels = [];
        $studentFeeModels = StudentFee::findById($this->studentFeeIds, [            
            'payStatus' => StudentFee::STATUS_UNPAID,
            'resultCount' => ModelCache::RETURN_ALL
        ]);
        // print_r($studentFeeModels);die;
        
        $totalFee = 0;
        foreach ($studentFeeModels as $key => $studentFeeModel) {
            $totalFee += $studentFeeModel['total_fee'];
        }

        return $totalFee;
    }

    protected function __initTransaction($amount, $params = [])
    {
        $this->__initPaymentClient($this->paymentMethod);

        $transactionModel = new BulkTransaction;
        $orderId = $transactionModel->createTransactionId();

        // Create Order In Table while generate transaction
        if ($this->integration === self::GATEWAY_PAYU) {
            $requestedParams = [
                'txnid' => $orderId,
                'amount' => $amount,
                'productinfo' => $this->appModule,
                'firstname' => $this->_userModel->username,
                'udf1' => $this->_userModel->role_id,
                'udf2' => implode(',', $this->students),
                'udf3' => $this->paymentMethod,
                'udf5' => Transaction::PORTAL_SDMIS
            ];
        }

         // echo $this->integration;die;
         if($this->integration === self::GATEWAY_SABPAISA) {      
            $requestedParams = [
                "payerName" => $this->_userModel->firstname,
                "firstName" => $this->_userModel->firstname,
                "payerEmail" => "",
                "payerMobile" => "",
                "clientTxnId" => $orderId,
                "amount" => $amount,
                "amountType" => "INR",
                'udf1' => $this->_userModel->role_id,
                'udf2' => implode(',', $this->students),
                "udf3" => $this->paymentMethod,
                // "udf3" => "",
                "udf4" => "",
                "udf5" => Transaction::PORTAL_SDMIS,
                "udf6" => $this->appModule,
                "udf7" => $this->paymentMethod,
                "udf8" => "",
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
                "transDate" => date('Y-m-d H:i:s'),
                "callbackUrl" => Yii::$app->params['rootHttpPath'] . '/payment/bulk-payment-callback'
            ];
        }
        // print_r($requestedParams);die;
        $transactionData = [
            'transaction_id' => $orderId,
            'bank_type' => $this->paymentMethod,
            'type' => $this->integration,
            'status' => BulkTransaction::TYPE_STATUS_FOR_CREATED,
            'amount' => $amount,
            'request' => \yii\helpers\Json::encode($requestedParams),
        ];

        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new AppException("Sorry, While processing payment has been raise error. Please try again.");
        }

        if ($this->appModule == StudentFee::BULK_PAYMENT) {
            $this->addUpdateBulkTransationDetail($transactionId);
        }

        if ($this->appModule == StudentFee::BULK_PAYMENT_EXAM_FEE) {
            $this->addUpdateBulkTransationDetail($transactionId, true);
        }

        // (new \common\models\TransactionDetail)->createTransactionDetails($detailParams);
        // clear session information
        // $this->clearTransaction();
        // $this->setTransaction([
        //     'transactionId' => $orderId
        // ]);

        if ($this->integration === self::GATEWAY_PAYU) {

            $requestedParams['key'] = $this->payuObj->merchantKey;
            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/bulk-payment-success';
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/bulk-payment-failed';
            $this->_saveLogTransaction($transactionId, $requestedParams, LogTransaction::TYPE_BULK_TRANSACTION);
            return $this->renderPartial('payu-redirect', [
                'action' => Yii::$app->params['payu']['url'],
                'paramList' => $requestedParams,
            ]);
        }

        if ($this->integration === self::GATEWAY_SABPAISA) {
            $this->payuObj->set_params($requestedParams);
            $encData = $this->payuObj->get_parameter_string();
            $this->_saveLogTransaction($transactionId, $requestedParams, LogTransaction::TYPE_BULK_TRANSACTION);
            return $this->renderPartial('sab-paisa-redirect', [
                'encData' => $encData,
                'clientCode' => Yii::$app->params['sabpaisa'][$this->paymentMethod]['clientCode'],
                'action' => Yii::$app->params['sabpaisa']['url']
            ]);
        }
    }

    /**
     * 
     * @param type $transactionId
     * @param type $requestedParams
     * save requested data into log_transaction table
     */
    private function _saveLogTransaction($transactionId, $requestedParams, $type = null){
        $logParams = [
            'type' => $type,
            'transaction_id' => $transactionId,
            'status' => Transaction::TYPE_STATUS_FOR_CREATED,
            'request' => \yii\helpers\Json::encode($requestedParams)
        ];
       $this->logTransactionId = (new \common\models\LogTransaction)->createLogTransaction($logParams);
    }

    public function actionBulkPaymentSuccess()
    {
        $postParams = Yii::$app->request->post();
        
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        $this->integration = self::GATEWAY_PAYU;

        $responseTransactionId = $postParams['txnid'];        
        // $sessionTransaction = $this->getTransaction();
        try {
            $this->__responseTransaction($postParams);
        }
        catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->render('thank-you', [
                    'transactionId' => $responseTransactionId,
                    'userModel' => $this->_userModel
        ]);
    }

    public function actionBulkPaymentFailed($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        // print_r($postParams);die;
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        $this->integration = self::GATEWAY_PAYU;

        try {
            $this->__responseTransaction($postParams);
        }
        catch (\Exception $ex) {
            // echo $ex->getMessage();die;
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->redirect(['/home/index']);
    }

    public function actionBulkPaymentCallback()
    {
        $postParams = Yii::$app->request->post();

        if (empty($postParams) || !is_array($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $subPaisaObj = new \components\SabPaisa(['paymentMethod' => StudentFee::PAYMENT_MODE_BOI]);
        $decrResponse = $subPaisaObj->decrypt($subPaisaObj->authKey, $subPaisaObj->authIV, $postParams['encResponse']);
        // echo '<pre>'; print_r($decrResponse);
        // $respArr = explode("&", $decrResponse);
        parse_str($decrResponse, $respArr);
        // print_r($respArr);
        // die;

        if (empty($respArr)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");   
        }
    
        $responseTransactionId = $respArr['clientTxnId'];        
        // $sessionTransaction = $this->getTransaction();
        try {
            $this->__responseTransaction($respArr);
        }
        catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        if (isset($respArr['statusCode']) && $respArr['statusCode'] == '0000') {
            return $this->render('thank-you', [
                'transactionId' => $responseTransactionId,
                'userModel' => $this->_userModel
            ]);
        }

        return $this->redirect(['/home/index']);
    }

    private function __responseTransaction($responseParams = [])
    {   
        $this->paymentMethod = $responseParams['udf3'] ?? '';
        $this->__initPaymentClient($this->paymentMethod);    
        $transactionId = null;
        if ($this->paymentMethod == StudentFee::PAYMENT_MODE_BOI) {
            $this->integration = self::GATEWAY_SABPAISA;
            $transactionId = $responseParams['clientTxnId'];
        } else {
            $this->integration = self::GATEWAY_PAYU;
            $transactionId = $responseParams['txnid'];
            if (!$this->payuObj->validateHash($responseParams)) {
                throw new AppException("Oops! We are unable to process this payment due to invalid hash response from payment gateway.");
            }
        }
        
        $status = strtolower($responseParams['status']);

        $transactionModel = BulkTransaction::findByTransactionId($transactionId, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        // print_r($transactionModel);die;
        
        if (empty($transactionModel)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $transStatus = BulkTransaction::TYPE_STATUS_FAILED;
            if ($status == BulkTransaction::PAYMENT_SUCCESS) {
                $this->setSuccessMessage('Payment has been recieved successfully.');
                $transStatus = BulkTransaction::TYPE_STATUS_PAID;
                $transactionModel->is_consumed = BulkTransaction::IS_CONSUMED_YES;
            } else {
                $this->setErrorMessage('Payment declined by gateway due to cancelation or some error. please try again.');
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
                $transactionModel->failed_msg = !empty($responseParams['sabpaisaMessage']) ? $responseParams['sabpaisaMessage'] : NULL;
                
                if (isset($responseParams['statusCode']) && isset($responseParams['status']) && in_array($responseParams['statusCode'], [\common\models\Transaction::BOI_STATUS_FAILED_CODE, \common\models\Transaction::BOI_STATUS_SUCCESS_CODE]) && in_array($responseParams['status'], [\common\models\Transaction::BOI_STATUS_FAILED, \common\models\Transaction::BOI_STATUS_SUCCESS])) {
                    $this->appModule = $responseParams['udf6'] ?? StudentFee::MODULE_REGISTRATION;
                    $this->paymentMethod = $responseParams['udf3'] ?? StudentFee::PAYMENT_MODE_BOI;
                    $this->__initPaymentClient($this->paymentMethod, [
                        'appModule' => $this->appModule
                    ]);
                    $this->payuObj->acknowledgePayment($transactionId);
                }
                if ($responseParams['status'] == \common\models\Transaction::BOI_STATUS_CHALLAN_GENERATED || $responseParams['status'] == \common\models\Transaction::BOI_STATUS_CHALLAN_INITIATED) {
                    $transStatus = \common\models\Transaction::TYPE_STATUS_PENDING;
                }
            }
            if ($transactionModel !== null) {
                $transactionModel->response = \yii\helpers\Json::encode($responseParams);
            }
            if ($transactionModel->save()) {
                $logTransaction = LogTransaction::findByTransactionId($transactionModel->id, [
                    'type' => LogTransaction::TYPE_BULK_TRANSACTION,
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if ($logTransaction !== null) {
                    $responseData = \yii\helpers\Json::encode($responseParams);
                    if (empty($responseData)) {
                        $responseData = serialize($responseParams);
                    }
                    $logTransaction->response_amount = $transactionModel->response_amount;
                    $logTransaction->response = $responseData;
                    $logTransaction->gateway_id = $transactionModel->gateway_id;
                    $logTransaction->save();
                }
                // $transaction->commit();
                if ($transactionModel->status == BulkTransaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    BulkTransaction::updateAfterPaymentSuccess($transactionModel);
                }
            }
            $transaction->commit();
            // $this->clearTransaction();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            // $this->clearTransaction();
            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
    }

    protected function _validateAdmission()
    {
        foreach ($this->students as $key => $studentId) {
            $studentModel = \common\models\Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            ]);

            if (empty($studentModel->regional_code)) {
                throw new AppException('Oops!! Regional Center can\'t be blank, kindly fill the form correctly for ' . $studentModel->name);
            }

            $hasSubjects = \common\models\StudentSubject::findByStudentId($studentId, [
                'existOnly' => true,
            ]);
            if (!$hasSubjects) {
                throw new AppException("Please select subjects for " . $studentModel->name);
            }

            $hasStudyCenter = \common\models\StudentStudyCenter::findByStudentId($studentId, [
                'existOnly' => true,
            ]);
            if (!$hasStudyCenter) {
                throw new AppException("Please select study centres for " . $studentModel->name);
            }
        }
    }

    private function __initPaymentClient($paymentMethod)
    {
        if ($this->integration === self::GATEWAY_PAYU) {
            $this->_setPayuConfig($paymentMethod);
        } else if ($this->integration === self::GATEWAY_CSC) {
            $this->_setCscConfig($paymentMethod);
        // } else if ($this->integration === self::GATEWAY_ICICI) {
        //     $this->_setIciciConfig($paymentMethod);
        } else if ($this->integration === self::GATEWAY_SABPAISA) {
            $this->_setSabpaisaConfig($paymentMethod);
        }
    }

    protected function addUpdateBulkTransationDetail($bulkTransactionId, $isExamFee = false)
    {
        try{
            $studentFeeModels = [];
            if ($isExamFee && count($this->studentFeeIds) > 0) {
                $studentFeeModels = StudentFee::findById($this->studentFeeIds, [
                    'payStatus' => StudentFee::STATUS_UNPAID,
                    'resultCount' => ModelCache::RETURN_ALL
                ]);
                
            } elseif(count($this->students) > 0) {
                $studentFeeModels = StudentFee::findByAccountHeadCode(AccountHead::TYPE_REGISTRATION, [
                    'studentId' => $this->students,
                    'payStatus' => StudentFee::STATUS_UNPAID,
                    'resultCount' => ModelCache::RETURN_ALL
                ]);
            }
            
            foreach ($studentFeeModels as $key => $studentFeeModel) {
                $bulkTransactionDetail = new BulkTransactionDetail;
                if ($this->studyCentreId) {
                    $bulkTransactionDetail->study_centre_id = $this->studyCentreId;
                } else {
                    $studentStudyCenters = \common\models\StudentStudyCenter::getSelectedCenters($studentFeeModel['student_id']);
                    // echo '<pre>';print_r($studentStudyCenters);die;
                    if (is_array($studentStudyCenters)) {
                        $bulkTransactionDetail->study_centre_id  = $studentStudyCenters[0]['study_center_id'];
                    } else {
                        $bulkTransactionDetail->study_centre_id  = 999999;
                    }
                }                
                $bulkTransactionDetail->student_id = $studentFeeModel['student_id'];
                $bulkTransactionDetail->student_fee_id = $studentFeeModel['id'];
                $bulkTransactionDetail->created_by = $this->userId;
                $bulkTransactionDetail->bulk_transaction_id = $bulkTransactionId;
                $bulkTransactionDetail->modified_by = $this->userId;
                $bulkTransactionDetail->save();
            }
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
