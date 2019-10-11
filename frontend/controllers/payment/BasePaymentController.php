<?php

namespace frontend\controllers\payment;

use Yii;
use common\models\Transaction;
use common\models\StudentFee;
use common\models\Stream;
use common\models\Student;
use components\exceptions\AppException;
use common\models\caching\ModelCache;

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
    private $obj;
    private $sessionKey = '_payment';

    const GATEWAY_PAYU = 'payu';
    const GATEWAY_CSC = 'csc';
    const GATEWAY_ICICI = 'icici';
    const PAYMENT_SUCCESS = 'success';

    public function beforeAction($action)
    {
        $this->enableCsrfValidation = FALSE;
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        }
        elseif (!empty($this->postParams) && !empty($this->postParams['guid'])) {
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
        if ($this->appModule === StudentFee::MODULE_REGISTRATION) {
            $this->_validateAdmission();
            $data = $this->getStudentFeeIdAndAmount($this->appModule);
            return $this->__initTransaction($data['id'], $data['total_fee'], $this->appModule, ['csc' => $csc]);
        }
        elseif ($this->appModule === StudentFee::MODULE_SHORT_FEE) {
            $data = $this->getStudentFeeIdAndAmount($this->appModule);
            return $this->__initTransaction($data['id'], $data['total_fee'], $this->appModule, ['csc' => $csc]);
        }
        elseif ($this->appModule === StudentFee::MODULE_ONDEMAND_BOOK) {
            $OndemandData = $this->getOndemandFeeData();
            return $this->__initTransaction($OndemandData['id'], $OndemandData['total_fee'], $this->appModule, ['csc' => $csc]);
        }
        elseif ($this->appModule === StudentFee::MODULE_E_SERVICES) {
            $eserviceData = $this->getEserviceFeeData();
            return $this->__initTransaction($eserviceData['student_fee_id'], $eserviceData['fees'], $this->appModule, ['csc' => $csc]);
        }
        elseif ($this->appModule === StudentFee::MODULE_EXAM_FEE) {
            $publicExamData = $this->getPublicExmaFeeData();
            return $this->__initTransaction($publicExamData['id'], $publicExamData['totalFees'], $this->appModule, ['csc' => $csc]);
        }
        elseif ($this->appModule === StudentFee::MODULE_RECHECK_FEE) {
            $recheckFeeData = $this->getRecheckFeeData();
            return $this->__initTransaction($recheckFeeData['id'], $recheckFeeData['totalFees'], $this->appModule, ['csc' => $csc]);
        }
        elseif ($this->appModule === StudentFee::MODULE_TMA_FEE) {
            $tmaData = $this->getTmaFeeData();
            return $this->__initTransaction($tmaData['id'], $tmaData['totalFees'], $this->appModule, ['csc' => $csc]);
        }
    }

    public function actionSuccess($postParams = null)
    {
        $responseTransactionId = null;
        $sessionTransaction = $this->getTransaction();
        try {
            if ($this->integration === self::GATEWAY_PAYU) {
                $responseTransactionId = isset($postParams["txnid"]) ? $postParams["txnid"] : null;
                if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                    throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                }
                $this->__responseTransaction($responseTransactionId, $postParams['status'], $postParams);
            }
            elseif ($this->integration === self::GATEWAY_CSC) {
                
            }
        }
        catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->render('thank-you', [
                    'transactionId' => $responseTransactionId,
                    'studentModel' => $this->_studentModel
        ]);
    }

    public function actionFailed($postParams = null)
    {
        $responseTransactionId = null;
        $sessionTransaction = $this->getTransaction();
        try {
            if ($this->integration === self::GATEWAY_PAYU) {
                $responseTransactionId = isset($postParams["txnid"]) ? $postParams["txnid"] : null;
                if (!empty($sessionTransaction) && $responseTransactionId !== $sessionTransaction['transactionId']) {
                    throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
                }
                $this->__responseTransaction($responseTransactionId, $postParams['status'], $postParams);
            }
            elseif ($this->integration === self::GATEWAY_CSC) {
                
            }
        }
        catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->redirect(['/home/dashboard']);
    }

    protected function __initTransaction($studentFeeId, $amount, $params = [])
    {
        $this->__initPaymentClient($this->paymentMethod);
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
        ];

        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new AppException("Sorry, While processing payment has been raise error. Please try again.");
        }
        if($this->integration === self::GATEWAY_PAYU){
            $requestedParams = [
                'txnid' => $orderId,
                'amount' => $amount,
                'productinfo' => $this->appModule,
                'firstname' => $this->_studentModel->name,
                'udf1' => $this->_studentModel->stream_code,
                'udf2' => $this->_studentModel->course_code,
                'udf3' => $this->_studentModel->father_name
            ];
        }

        if($this->integration === self::GATEWAY_CSC){
            if (empty($params['csc'])) {
                throw new AppException("Oops CSC Id can not be blank.");
            }
            $requestedParams = [
                'csc_id' => $params['csc'],
                'merchant_receipt_no' => $orderId,
                'txn_amount' => $amount,
                'return_url' => $this->cscObj->surlFee,
                'cancel_url' => $this->cscObj->furlFee,
                'product_id' => $this->cscObj->productId,
                'merchant_txn' => $orderId,
                'param_1' => $this->_studentModel->name,
                'param_2' => $this->_studentModel->stream_code,
                'param_3' => $this->_studentModel->course_code,
                'param_4' => $this->_studentModel->father_name
            ];
        }

        if ($this->appModule === StudentFee::MODULE_ONDEMAND_BOOK) {
            $requestedParams['onDemandData'] = Yii::$app->session->get($this->studentId . '-' . \common\models\ExamOnDemand::TYPE_ONDEMAND_BOOK . '-data');
            if(empty($requestedParams['onDemandData'])){
                throw new AppException('Sorry, No On Demand subject data found please re-apply.');
            }
        }
        // Requested Data dump on transaction details Table
        $detailParams = [
            'transaction_id' => $transactionId,
            'request_data' => \yii\helpers\Json::encode($requestedParams)
        ];
        (new \common\models\TransactionDetail)->createTransactionDetails($detailParams);

        // clear session information
        $this->clearTransaction();
        $this->setTransaction([
            'transactionId' => $orderId
        ]);


        if ($this->integration === self::GATEWAY_PAYU) {
            $requestedParams['key'] = $this->obj->merchantKey;
            $hash = $this->obj->hashSalt($requestedParams);
            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/success';
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/failed';
            if (!empty($requestedParams['onDemandData'])) {
                unset($requestedParams['onDemandData']);
            }

            return $this->renderPartial('payu-redirect', [
                        'action' => Yii::$app->params['payu']['url'] . '/_payment',
                        'paramList' => $requestedParams
            ]);
        }
        
        if($this->integration === self::GATEWAY_CSC){
            if (!empty($requestedParams['onDemandData'])) {
                unset($requestedParams['onDemandData']);
            }
            $this->cscObj->set_params($requestedParams);
            $encText = $this->cscObj->get_parameter_string();
            $frac = $this->cscObj->get_fraction();
            return $this->renderPartial('csc-redirect', [
                        'encText' => $encText,
                        'frac' => $frac
            ]);
        }
    }

    private function __responseTransaction($transactionId, $status, $responseParams = [])
    {
        $transactionModel = Transaction::findByTransactionId($transactionId, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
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
            }
            else {
                $this->setErrorMessage('Payment declined by gateway due to cancelation or some error. please try again.');
            }

            $transactionModel->response_amount = $responseParams['amount'];
            $transactionModel->status = $transStatus;
            if ($this->integration == self::GATEWAY_PAYU) {
                $transactionModel->gateway_id = !empty($responseParams['mihpayid']) ? $responseParams['mihpayid'] : NULL;
                $transactionModel->failed_msg = !empty($responseParams['error_Message']) ? $responseParams['error_Message'] : NULL;
            }
            if ($transactionModel->save()) {
                $transactionDetails = \common\models\TransactionDetail::findByTransactionId($transactionModel->id, [
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);

                if ($transactionDetails !== null) {
                    $transactionDetails->response_data = \yii\helpers\Json::encode($responseParams);
                    $transactionDetails->save(true, ['response_data']);
                }

                $transaction->commit();
                if ($transactionModel->status == Transaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    Transaction::processAfterTransaction($transactionModel->student_id, $transactionModel->id);
                }
            }

            $this->clearTransaction();
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $this->clearTransaction();
            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
    }

    protected function _validateAdmission()
    {
        if (in_array($this->_studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])) {
            \common\models\StudentStudyCenter::checkStudyCenterSeats($this->studentId, $this->_studentModel->stream_code, $this->_studentModel->block_code, $this->_studentModel->academic_year_code);
        }

        if (in_array($this->_studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])) {
            \common\models\ExamOnDemand::checkStudentExamSubjects($this->studentId);
        }

        if (empty($this->_studentModel->regional_code)) {
            throw new AppException('Oops!! Regional Center can\'t be blank, kindly fill the form correctly');
        }

        if (in_array($this->_studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE]) && $this->_studentModel->is_special_category !== Student::SPECIAL_CATEGORY_NEPIA) {
            \common\models\StudentStudyCenter::checkStudyCenterData();
        }
        
        // check last payment date
        if(!\common\models\BlockDate::isEligibleForPayment($this->studentId)){
            throw new AppException('Payment for Stream-'.$this->_studentModel->stream_code. ', Block-'. substr($this->_studentModel->block_code, -1) . ' and Academic Year-'. $this->_studentModel->academic_year_code .' has been closed !!');
        }
        
        if(is_numeric(substr($this->_studentModel->master_name, -1))){
            throw new AppException('Oops!! you are not allowed to pay registration fee as this account has duplicate details. Please contact your regional center');
        }
    }

    private function __initPaymentClient($paymentMethod)
    {
        if ($this->integration === self::GATEWAY_PAYU) {
            $this->_setPayuConfig($paymentMethod);
        }
        else if ($this->integration === self::GATEWAY_CSC) {
            $this->_setCscConfig($paymentMethod);
        }
    }

    /**
     * Set payu configuration
     */
    private function _setPayuConfig($paymentMethod)
    {
        $this->obj = new \components\PayuMoney(['paymentMethod' => $paymentMethod]);
    }

    /**
     * Set csc-wallet configuration
     */
    private function _setCscConfig($paymentMethod)
    {
        $this->obj = new \components\cscwallet\CscWallet(['paymentMethod' => $paymentMethod]);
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

    protected function getStudentFeeIdAndAmount($appModule)
    {
        $model = StudentFee::findByStudentId($this->studentId, [
                    'module' => $appModule,
                    'payStatus' => StudentFee::STATUS_UNPAID
        ]);

        if (empty($model)) {
            throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
        }

        return $model;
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
            return $params;
        }
        else {
            $studentFeeModel = StudentFee::findById($this->postParams['feeId']);
            if (empty($studentFeeModel)) {
                throw new AppException('Oops someting went wrong while processing change detail fee.');
            }
            return [
                'student_fee_id' => $studentFeeModel['id'],
                'fees' => $studentFeeModel['total_fee']
            ];
        }
    }

    protected function getPublicExmaFeeData()
    {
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
        }
        else {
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
        Yii::$app->session->set($this->studentId . '-csc-exam-fee-module-type', $this->postParams);
        Yii::$app->session->set('appModule', $this->appModule);

        $this->__initPaymentClient($this->postParams['paymentMethod']);
        
        $authParameters = "response_type=".Yii::$app->params['csc.wallet']['responseType']."&client_id=".$this->obj->clientId."&redirect_uri=".$this->obj->cscConnectRedirectUrl."&state=".$this->_studentModel->guid;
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
        
        $this->__initPaymentClient(\common\models\StudentFee::PAYMENT_MODE_CSC_WALLET);
        
        if(!$state || $state != $this->_studentModel->guid ){
            throw new AppException("Oops! STATE mismatch.");
        }
        
        //fetch token
        $postData = [
            'code' => $code,
            'redirect_uri' => $this->cscObj->cscConnectRedirectUrl,
            'grant_type' => 'authorization_code',
            'client_id' => $this->cscObj->clientId,
            'client_secret' => $this->cscObj->connectEncrypt($this->cscObj->clientSecret)
        ];        

        $token_resp = $this->cscObj->fetch_data($this->cscObj->tokenEndpointUrl, $postData, false);
        $token_resp_data = (array) \yii\helpers\Json::decode($token_resp);

        $access_token = $token_resp_data && isset($token_resp_data['access_token']) ? $token_resp_data['access_token'] : false;

        if (!$access_token) {
            throw new AppException("Oops! No token");
        }
        
        $header_data = [
            'Authorization' => 'Bearer ' . $access_token
        ];

        $response = $this->cscObj->fetch_data($this->cscObj->resourceUrl . '?access_token=' . $access_token, false, $header_data);
        $response = \yii\helpers\Json::decode($response);

        if (!isset($response['User']['email']) || !isset($response['User']['username'])) {
            $this->setErrorMessage('Invalid CSC Login!');
            return $this->redirect(['/home/dashboard']);
        }
        
        $appModule = Yii::$app->session->get('appModule');
        if(empty($appModule)){
            $this->setErrorMessage('Invalid module name!');
            return $this->redirect(['/home/dashboard']);
        }
        
        $this->appModule = $appModule;
        $this->paymentMethod = \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET;
        
        return $this->redirect(['request', 'csc' => $response['User']['username']]);
    }
    
    /**
     * Performs csc payment process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayment($csc)
    {
        if(!isset($csc) || empty($csc)){
            throw new AppException("Sorry, Invalid csc detail.");
        }
        
        $session = Yii::$app->session;
        $postParams = $session->get($this->studentId . '-csc-exam-fee-module-type');
        
        $this->__initPaymentClient(\common\models\StudentFee::PAYMENT_MODE_CSC_WALLET);
        if(isset($postParams['subjectCode']) && !empty($postParams['subjectCode']))
        {
            $feeParams['onDemand'] = \common\models\Subject::IS_ON_DEMAND_YES;
            $feeParams['moduleType'] = $session->get($this->studentId . '-student-fee-module-type');
            $feeParams['examCenter'] = $postParams['RegistrationForm']['exam_center'];
            $studentFees = StudentFee::calculateReAppearStudentFees($postParams['subjectCode'], $feeParams);
            $fees = isset($studentFees['total_fee']) ? $studentFees['total_fee'] : 0;
        }
        else 
        {
            $studentFees = StudentFee::getStudentFees($this->studentId);
            $fees = isset($studentFees['totalFees']) ? $studentFees['totalFees'] : 0;
            
            
            if(in_array($this->_studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])){
                \common\models\StudentStudyCenter::checkStudyCenterSeats($this->studentId, $this->_studentModel->stream_code, $this->_studentModel->block_code , $this->_studentModel->academic_year_code);
            }
            
            if(in_array($this->_studentModel->stream_code, [Stream::STREAM_3CODE, Stream::STREAM_4CODE])){
                \common\models\ExamOnDemand::checkStudentExamSubjects($this->studentId);
            }
            
            if(empty($this->_studentModel->regional_code)){
                throw new AppException('Oops!! Regional Center can\'t be blank, kindly fill the form correctly');
            }
            
            if (in_array($this->_studentModel->stream_code, [Stream::STREAM_1CODE, Stream::STREAM_2CODE, Stream::STREAM_5CODE])
                    && $this->_studentModel->is_special_category !== Student::SPECIAL_CATEGORY_NEPIA) {
                \common\models\StudentStudyCenter::checkStudyCenterData();
            }
            
            $currentDateTime = date('Y-m-d H:i:s');
            if ($this->_studentModel->stream_code == Stream::STREAM_1CODE 
                    && $this->_studentModel->block_code == \common\models\Block::STREAM_1BLOCK_1_CODE
                    && $this->_studentModel->academic_year_code == \common\models\AcademicYear::ACADEMIC_YEAR_2018
                    && $currentDateTime > Stream::STREAM1_BLOCK1_ENDTIME
                    ) {
                throw new AppException('Sorry, Payment for stream 1 Block 1 academic year 2018 is now closed.');
            }

//            if ($this->_studentModel->stream_code == Stream::STREAM_2CODE) {
//                throw new AppException('Sorry, Payment for stream 2 is now closed.');
//            }
        }        
        
        if(empty($fees) || empty($fees)){
            throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
        }

        $transactionModel = new Transaction;
        $orderId = $this->cscObj->createTransactionId();
        $studentFeesId = $studentFees['id'];
        
        $requestedParams = [
            'csc_id' => $csc,
            'merchant_receipt_no' => $orderId,
            'txn_amount' => $fees,
            'return_url' => $this->cscObj->surlFee,
            'cancel_url' => $this->cscObj->furlFee,
            'product_id' => $this->cscObj->productId,
            'merchant_txn' => $orderId,
            'param_1' => $this->_studentModel->name
        ];
        
        if(isset($postParams['subjectCode']) && !empty($postParams['subjectCode']))
        {
            $requestedParams['param_2'] = StudentFee::MODULE_RE_APPEAR;
            $requestedParams['param_3'] = $this->_studentModel->stream_code;
            $requestedParams['param_4'] = $this->_studentModel->course_code;
            $requestedParams['onDemandData'] = $session->get(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');
        }

        // Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET,
            'student_fees_id' => $studentFeesId,
            'student_id' => $this->_studentModel->id,
            'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
            'amount' => $fees,
            'requested_data' => \yii\helpers\Json::encode($requestedParams)
        ];

        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
        }
        
        if(isset($requestedParams['onDemandData']))
        {
            unset($requestedParams['onDemandData']);
        }        
        $this->cscObj->set_params($requestedParams);
        $encText = $this->cscObj->get_parameter_string();
        $frac = $this->cscObj->get_fraction();

        Yii::$app->session->set($orderId, $transactionId);
        return $this->renderPartial('csc-redirect', [
                    'encText' => $encText,
                    'frac' => $frac
        ]);
    }

}
