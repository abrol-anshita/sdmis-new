<?php

namespace frontend\controllers;

use Yii;
use common\models\StudentFee;
use common\models\Stream;
use common\models\Student;
use common\models\Transaction;
use components\exceptions\AppException;
use common\models\caching\ModelCache;
use components\bridge\PHP_BridgePG\BridgePGUtil;
use Exception;

/**
 * Description of PaymentController
 *
 * @author Ravi
 */
class PaymentController extends HomeController
{

    private $payuObj;
    private $cscObj;
    private $studentId = 0;
    private $_studentModel = NULL;
    const PAYMENT_SUCCESS = 'success';
    
     public function behaviors()
    {
        return [
            'access' => [
                'class' =>  \components\behaviors\AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['payu-exam-fee-payment', 'payu-exam-fee-success', 'payu-failed', 'payu-recheck-fee-payment', 'payu-recheck-fee-success', 'payu-tma-fee-payment', 'payu-tma-fee-success'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['payu-payment', 'payu-short-fee-payment', 'payu-re-appear-payment', 'payu-success', 
                            'payu-short-fee-success', 'payu-reappear-fee-success', 'payu-failed', 'payu-short-fee-failed', 
                            'payu-reappear-fee-failed', 'payu-eservice-payment', 'payu-eservice-success', 'payu-exam-fee-payment',
                            'payu-change-details-payment', 'payu-change-details-success',
                            'payu-exam-fee-success', 'payu-recheck-fee-payment', 'payu-recheck-fee-success', 'csc-connect', 
                            'csc-connect-response', 'csc-payment', 'csc-wallet-success', 'csc-wallet-failed', 'payu-tma-fee-payment', 'payu-tma-fee-success'],
                        'allow' => true,
                        'roles' => ['@'],
                    ]
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'payu-success' => ['POST'],
                    'payu-short-fee-success' => ['POST'],
                    'payu-reappear-fee-success' => ['POST'],
                    'payu-failed' => ['POST'],
                    'Payu-short-fee-failed' => ['POST'],
                    'payu-reappear-fee-failed' => ['POST'],
                    'icici-response' => ['POST'],
                    'payu-exam-fee-success' => ['POST'],
                    'csc-connect' => ['POST'],
                    'csc-wallet-success' => ['POST'],
                    'csc-wallet-failed' => ['POST'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        $this->enableCsrfValidation = FALSE;
        $parentAction = parent::beforeAction($action);
        if(!in_array($action->id, ['csc-connect', 'csc-wallet-success', 'csc-wallet-failed', 'csc-connect-response', 'csc-payment', 'payu-register-payment', 'payu-register-failed', 'payu-register-success'])){ 
            throw new AppException('Invalid payment route. Please refresh the page and try to pay again');
        }
        if(!in_array($action->id, ['payu-exam-fee-payment', 'payu-exam-fee-success', 'payu-failed' , 'payu-recheck-fee-payment', 'payu-recheck-fee-success', 'payu-tma-fee-payment', 'payu-tma-fee-success', 'payu-register-payment', 'payu-register-failed', 'payu-register-success'])){
            $this->studentId = Yii::$app->student->identity->id;
            $this->_studentModel = Yii::$app->student->identity;
        }
        return $parentAction;
    }
    
    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuPayment()
    {
        if(Yii::$app->request->isPost){
            $studentFees = StudentFee::getStudentFees($this->studentId);
            $postParams = Yii::$app->request->post();
            
            if(empty($studentFees) || empty($studentFees['totalFees'])){
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }
            
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            
            // chack last payment date
            if(!\common\models\BlockDate::isEligibleForPayment($this->studentId)){
                throw new AppException('Payment for Stream-'.$this->_studentModel->stream_code. ', Block-'. substr($this->_studentModel->block_code, -1) . ' and Academic Year-'. $this->_studentModel->academic_year_code .' has been closed !!');
            }
            $existingDataResponse = $this->_checkExistingRegistrationPayment();
            if($existingDataResponse == true){
                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
                    . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
                return $this->redirect(['/home/dashboard']);
            }
            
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
            
//            if ($this->_studentModel->stream_code == Stream::STREAM_2CODE) {
//                throw new AppException('Sorry, Payment for stream 2 is now closed.');
//            }
            
            $currentDateTime = date('Y-m-d H:i:s');
            if ($this->_studentModel->stream_code == Stream::STREAM_1CODE 
                    && $this->_studentModel->block_code == \common\models\Block::STREAM_1BLOCK_1_CODE
                    && $this->_studentModel->academic_year_code == \common\models\AcademicYear::ACADEMIC_YEAR_2018
                    && $currentDateTime > Stream::STREAM1_BLOCK1_ENDTIME
                    ) {
                throw new AppException('Sorry, Payment for stream 1 Block 1 academic year 2018 is now closed.');
            }
            
            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $fees = $studentFees['totalFees'];
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_REGISTRATION,
                'firstname' => $this->_studentModel->name,
                'udf1' => $this->_studentModel->stream_code,
                'udf2' => $this->_studentModel->course_code,
                'udf3' => $this->_studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-success', Yii::$app->params['httpProtocol']]);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed', Yii::$app->params['httpProtocol']]);

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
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
            
            Yii::$app->session->set($orderId, $transactionId);
        }

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }

    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuShortFeePayment()
    {
        if (Yii::$app->request->isPost) {

            $postParams = Yii::$app->request->post();
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Please select a payment method.');
            }

            $studentFeeModel = StudentFee::findByStudentId($this->studentId, [
                        'module' => StudentFee::MODULE_SHORT_FEE,
                        'payStatus' => StudentFee::STATUS_UNPAID
            ]);

            if (empty($studentFeeModel) || empty($studentFeeModel['total_fee'])) {
                throw new AppException("Sorry, student short fees doesn't exist or deleted.");
            }

            $this->_setPayuConfig($postParams['paymentMethod']);
            $existingDataResponse = $this->_checkExistingShortFeePayment();

            if($existingDataResponse == true){
                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
                    . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
                return $this->redirect(['/home/dashboard']);
            }
            
            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId(); 

            $fees = $studentFeeModel['total_fee'];
            $studentFeesId = $studentFeeModel['id'];
            if (empty($fees)) {
                throw new AppException("Oops! No student short fees found.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => StudentFee::MODULE_SHORT_FEE,
                'firstname' => $this->_studentModel->name,
                'udf1' => $this->_studentModel->stream_code,
                'udf2' => $this->_studentModel->course_code,
                'udf3' => $this->_studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-short-fee-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-short-fee-success']);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-short-fee-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-short-fee-failed']);

            //Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => $this->_studentModel->id,
                'status' => Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }

            Yii::$app->session->set($orderId, $transactionId);
        }

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }
    
    /**
     * Performs payu-exam-fee process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuExamFeePayment()
    {
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }
            
            $studentModel = Student::findByGuid($postParams['guid'], [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if(empty($studentModel)){
                throw new \components\exceptions\AppException('No student found!!');
            }

            $studentId = $studentModel->id;
        
            $studentFees = StudentFee::getStudentExamFee($postParams['feeId']);
            
            
            if(empty($studentFees) || empty($studentFees['totalFees'])){
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }
            
            
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            $existingDataResponse = $this->_checkExistingExamFeePayment($studentId);
            if($existingDataResponse == true){
                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
                    . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
                return $this->redirect(['/home/dashboard']);
            }
            
            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $fees = $studentFees['totalFees'];
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_EXAM_FEE,
                'firstname' => $studentModel->name,
                'udf1' => $studentModel->stream_code,
                'udf2' => $studentModel->course_code,
                'udf3' => $studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-exam-fee-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-success']);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-failed']);

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => $studentId,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }
            
            Yii::$app->session->set($orderId, $transactionId);
        }

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }
    
    /**
     * Performs payu-recheck-fee process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuRecheckFeePayment()
    {
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }
            
            $studentModel = Student::findByGuid($postParams['guid'], [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if(empty($studentModel)){
                throw new \components\exceptions\AppException('No student found!!');
            }

            $studentId = $studentModel->id;
            
            if(!empty($postParams['feeId'])){
                $studentFees = StudentFee::getStudentPublicExamRecheckFee($postParams['feeId']);
            }else{
                $studentFees = StudentFee::getStudentRecheckFee($studentId);
            }
            
            
            
            if(empty($studentFees) || empty($studentFees['totalFees'])){
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }
            
            
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            $existingDataResponse = $this->_checkExistingRecheckFeePayment($studentId);
            if($existingDataResponse == true){
                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
                    . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
                return $this->redirect(['/home/dashboard']);
            }
            
            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $fees = $studentFees['totalFees'];
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_RECHECK_FEE,
                'firstname' => $studentModel->name,
                'udf1' => $studentModel->stream_code,
                'udf2' => $studentModel->course_code,
                'udf3' => $studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-recheck-fee-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-success']);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-failed']);

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => $studentId,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }
            
            Yii::$app->session->set($orderId, $transactionId);
        }

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }
    
    /**
     * Performs payu-tma-fee process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuTmaFeePayment()
    {
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }
            
            $studentModel = Student::findByGuid($postParams['guid'], [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if(empty($studentModel)){
                throw new \components\exceptions\AppException('No student found!!');
            }

            $studentId = $studentModel->id;
        
            $studentFees = StudentFee::getStudentTmaFee($postParams['feeId']);
            
            
            if(empty($studentFees) || empty($studentFees['totalFees'])){
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }
            
            
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            $existingDataResponse = $this->_checkExistingTmaFeePayment($studentId);
            if($existingDataResponse == true){
                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
                    . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
                return $this->redirect(['/home/dashboard']);
            }
            
            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $fees = $studentFees['totalFees'];
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_TMA_FEE,
                'firstname' => $studentModel->name,
                'udf1' => $studentModel->stream_code,
                'udf2' => $studentModel->course_code,
                'udf3' => $studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-tma-fee-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-success']);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-failed']);

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => $studentId,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }
            
            Yii::$app->session->set($orderId, $transactionId);
        }

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }

    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuReAppearPayment($subjectCode)
    {
        $session = Yii::$app->session;
        if (Yii::$app->request->isPost) {

            $postParams = Yii::$app->request->post();
            
            $feeParams['onDemand'] = \common\models\Subject::IS_ON_DEMAND_YES;
            $feeParams['moduleType'] = $session->get($this->studentId . '-student-fee-module-type');
            $feeParams['examCenter'] = $postParams['RegistrationForm']['exam_center'];
            $reAppearFee = StudentFee::calculateReAppearStudentFees($subjectCode, $feeParams);

            if (empty($reAppearFee) || empty($reAppearFee['total_fee'])) {
                throw new AppException('Sorry, No student re-appear fees details found.');
            }

            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Please select a payment method.');
            }

            $fees = $reAppearFee['total_fee'];
            $studentFeesId = $reAppearFee['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, No student re-appear fees details found.");
            }

            $this->_setPayuConfig($postParams['paymentMethod']);

            $transactionModel = new \common\models\Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => StudentFee::MODULE_ONDEMAND_BOOK,
                'firstname' => Yii::$app->student->identity->name,
                'udf1' => $this->_studentModel->stream_code,
                'udf2' => $this->_studentModel->course_code,
                'udf3' => $this->_studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-reappear-fee-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-reappear-fee-success']);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-reappear-fee-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-reappear-fee-failed']);
            $requestedParams['onDemandData'] = $session->get(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_ONDEMAND_BOOK . '-data');
            
            if(empty($requestedParams['onDemandData'])){
                throw new AppException('Sorry, No On Demand subject data found please re-apply.');
            }
            //Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => Yii::$app->student->identity->id,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }

            Yii::$app->session->set($orderId, $transactionId);
        }

        unset($requestedParams['onDemandData']);
        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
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

        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            
            $status = Transaction::TYPE_STATUS_FAILED;
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            
            if($params['status'] == self::PAYMENT_SUCCESS){
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                $transactionModel->gateway_id = $params['mihpayid'];
            }
            
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                \common\models\Student::processAfterRegistrationPayment([
                    'studentId' => $this->studentId, 
                    'studentFeeId' => $transactionModel->student_fees_id
                ]);
            }
            $transaction->commit();
            if($params['status'] == self::PAYMENT_SUCCESS){
                Student::generateReferenceNumberAndSendEmail($this->studentId);
                Student::setPartAdmission($this->studentId);
            }
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', [
            'transactionId' => $transactionId,
            'studentModel' => $this->_studentModel
        ]);
    }

    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuShortFeeSuccess()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $status = Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                Student::processAfterShortFeePayment($transactionModel->student_fees_id);
                Yii::$app->email->sendTransactionSuccessEmail($transactionModel->id);
            }

            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuExamFeeSuccess()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $status = Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                Student::processAfterShortFeePayment($transactionModel->student_fees_id);
                Yii::$app->email->sendTransactionSuccessEmail($transactionModel->id);
            }

            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuRecheckFeeSuccess()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $status = Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                Student::processAfterShortFeePayment($transactionModel->student_fees_id);
                Yii::$app->email->sendTransactionSuccessEmail($transactionModel->id);
            }

            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuTmaFeeSuccess()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $status = Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                Student::processAfterShortFeePayment($transactionModel->student_fees_id);
                Yii::$app->email->sendTransactionSuccessEmail($transactionModel->id);
            }

            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }

    /**
     * Handles Payu Success Response for re-appear fees
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuReappearFeeSuccess()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];

        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $status = Transaction::TYPE_STATUS_FAILED;
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = \common\models\Transaction::TYPE_STATUS_PAID;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {

                $studentFeesModel = StudentFee::findById($transactionModel->student_fees_id, [
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);

                if (!empty($studentFeesModel)) {
                    $studentFeesModel->status = StudentFee::STATUS_PAID;
                    $studentFeesModel->save(TRUE, ['status']);
                }

                // add record in examOnDemand
                $transactionData = \yii\helpers\Json::decode($transactionModel->requested_data, TRUE);
                \common\models\ExamOnDemand::addReappearRecord($this->studentId, $transactionData['onDemandData']);
                
                \Yii::$app->email->sendTransactionSuccessEmail($transactionModel->id);
            }


            $transaction->commit();

            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id . '-' . StudentFee::MODULE_RE_APPEAR . '-data');
  
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id . '-' . StudentFee::MODULE_RE_APPEAR . '-data');
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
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
        
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            
            $status = Transaction::TYPE_STATUS_FAILED;
            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->gateway_id = $params['mihpayid'];
            $transactionModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->redirect(['/home/dashboard']);
    }

    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuShortFeeFailed()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            
            $status = Transaction::TYPE_STATUS_FAILED;
            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        return $this->redirect(\yii\helpers\Url::toRoute(['home/dashboard']));
    }
    
    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuReappearFeeFailed()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];

        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }


        $transaction = \Yii::$app->db->beginTransaction();
        try {

            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            $status = Transaction::TYPE_STATUS_FAILED;
            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id . '-' . StudentFee::MODULE_RE_APPEAR . '-data');
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id . '-' . StudentFee::MODULE_RE_APPEAR . '-data');
            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->redirect(\yii\helpers\Url::toRoute(['home/dashboard']));
    }

    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
//    public function actionIciciPayment()
//    {
//        $transactionModel = new Transaction;
//        $orderId = $transactionModel->createTransactionId('IC');
//
//        $fees = Yii::$app->session->get(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_REGISTRATION);
//        $studentFeesId = Yii::$app->session->get(Yii::$app->student->identity->id . '-' . 'studentFeeId');
//        if (empty($fees)) {
//            throw new AppException("Oops! Student fee details doesn't exists.");
//        }
//
//        $transaction = \Yii::$app->db->beginTransaction();
//        try {
//
//            $amount = $fees;
//            $studentId = \Yii::$app->student->identity->id;
//            $mandatory_fields = $orderId . "|" . $this->iciciObj->submerchantKey . "|" . $amount;
//
//            $course = \Yii::$app->student->identity->course_code;
//            $optional_fields = $orderId . "|" . \Yii::$app->student->identity->id . "|" . $course . "|" . \Yii::$app->student->identity->stream_code;
//
//            // Start Encrypted Form 
//            $enc_ref_no = $this->iciciObj->aes128Encrypt($orderId, $this->iciciObj->aesKey);
//            $enc_amount = $this->iciciObj->aes128Encrypt($amount, $this->iciciObj->aesKey);
//            $enc_submerchant_id = $this->iciciObj->aes128Encrypt($this->iciciObj->submerchantKey, $this->iciciObj->aesKey);
//            $enc_return_url = $this->iciciObj->aes128Encrypt($this->iciciObj->response, $this->iciciObj->aesKey);
//            $enc_paymode = $this->iciciObj->aes128Encrypt($this->iciciObj->paymentMode, $this->iciciObj->aesKey);
//            $enc_mandacory_fields = $this->iciciObj->aes128Encrypt($mandatory_fields, $this->iciciObj->aesKey);
//            $enc_optional_fields = $this->iciciObj->aes128Encrypt($optional_fields, $this->iciciObj->aesKey);
//
//            $postParams['merchantid'] = $this->iciciObj->merchantKey;
//            $postParams['optional fields'] = $enc_optional_fields;
//            $postParams['Reference No'] = $enc_ref_no;
//            $postParams['transaction amount'] = $enc_amount;
//            $postParams['submerchantid'] = $enc_submerchant_id;
//            $postParams['returnurl'] = $enc_return_url;
//            $postParams['paymode'] = $enc_paymode;
//            $postParams['mandatory fields'] = $enc_mandacory_fields;
//
//            $transactionData = [
//                'transaction_id' => $orderId,
//                'type' => Transaction::TYPE_ICICI,
//                'student_fees_id' => $studentFeesId,
//                'status' => Transaction::TYPE_STATUS_FOR_CREATED,
//                'amount' => $amount,
//                'student_id' => $studentId,
//            ];
//
//            $transactionId = $transactionModel->createTransaction($transactionData);
//            if (!$transactionId) {
//                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
//            }
//
//            $transaction->commit();
//        }
//        catch (\Exception $ex) {
//            $transaction->rollBack();
//        }
//
//        $this->iciciObj->getPaymentUrl($postParams);
////        'https://eazypay.icicibank.com/EazyPG?merchantid=166859&mandatory fields=' . $enrt_mandacory_fields1 . '&optional fields=' . $enrt_optional_fieldss . '&returnurl=' . $enrt_return_url . '&Reference No=' . $enrt_ref_nol . '&submerchantid=' . $enr1_sub_merchant_id . '&transaction amount=' . $enrt_amount1 . '&paymode=' . $enrt_paymode;
////        $this->redirect('https://eazypay.icicibank.com/EazyPG?'.$url);
//        return $this->renderPartial('icici-redirect', [
//                    'action' => $this->iciciObj->url,
//                    'paramList' => $this->iciciObj->postData //$postParams //
//        ]);
//    }
//
//    public function actionIciciResponse()
//    {
//        $params = Yii::$app->request->post();
//        $iciciSessionKey = $params["ReferenceNo"];
//        if (!Yii::$app->session->has($iciciSessionKey)) {
//            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
//        }
//
//        $transactionId = Yii::$app->session->get($iciciSessionKey);
//        if (empty($transactionId)) {
//            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
//        }
//
//        $transaction = \Yii::$app->db->beginTransaction();
//
//        try {
//
//
//            $message = [
//                'type' => 'error',
//                'message' => 'Payment declined by icici due to cancelation or some error. please try again.'
//            ];
//
//            $status = Transaction::TYPE_STATUS_FAILED;
//            if (in_array($params['Response_Code'], ['E000', 'E006'])) {
//                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
//                $status = Transaction::TYPE_STATUS_PAID;
//            }
//
//            $transactionModel = Transaction::findById($transactionId, [
//                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
//            ]);
//
//            $transactionModel->response_amount = $params['amount'];
//            $transactionModel->response = $params['amount'];
//            $transactionModel->status = $status;
//            $transactionModel->response = \yii\helpers\Json::encode($params);
//            $transactionModel->save();
//
//            $transaction->commit();
//            Yii::$app->session->setFlash($message['type'], $message['message']);
//            Yii::$app->session->remove($iciciSessionKey);
//            Yii::$app->session->remove(Yii::$app->student->identity->id . '-' . StudentFee::MODULE_REGISTRATION);
//            Yii::$app->session->remove(Yii::$app->student->identity->id . '-' . 'studentFeeId');
//        }
//        catch (\Exception $ex) {
//            $transaction->rollBack();
//            Yii::$app->session->remove($iciciSessionKey);
//            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
//        }
//
//        return $this->render('thank-you', ['transactionId' => $transactionId]);
//    }

//    /**
//     * Set icici configuration
//     */
//    private function _setIciciConfig()
//    {
//        $iciciParams = Yii::$app->params['icici'];
//        $this->iciciObj = new \components\Icici($iciciParams);
//    }
    
    /**
     * Set payu configuration
     */
    private function _setPayuConfig($paymentMethod)
    {
        $this->payuObj = new \components\PayuMoney(['paymentMethod' => $paymentMethod]);
    }
    
    /**
     * Set csc-wallet configuration
     */
    private function _setCscConfig($paymentMethod)
    {
        $this->cscObj = new \components\cscwallet\CscWallet(['paymentMethod' => $paymentMethod]);
    }
    
    private function _checkExistingRegistrationPayment()
    {
        $studentTransactions = Transaction::getExistingTransaction([
                    'studentId' => $this->studentId,
                    'module' => StudentFee::MODULE_REGISTRATION
        ]);

        if (empty($studentTransactions)) {
            return FALSE;
        }
        
        $transactionIds = [];
        foreach ($studentTransactions as $studentTransaction) {
            $transactionIds[$studentTransaction['type']][] = $studentTransaction['id'];
        }
        
        if (!empty($transactionIds)) {
            foreach ($transactionIds as $type => $ids) {
                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob([
                            'transactionData' => $ids,
                            'paymentApi' => $type
                ]);

                Transaction::updateAll([
                    'is_processed' => Transaction::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $ids) . ')');
            }
            return true;
        }
        return false;
    }

    private function _checkExistingShortFeePayment()
    {
        $studentTransactions = Transaction::getExistingTransaction([
                    'studentId' => $this->studentId,
                    'module' => StudentFee::MODULE_SHORT_FEE,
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
                            'paymentApi' => $type
                ]);

                Transaction::updateAll([
                    'is_processed' => Transaction::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $ids) . ')');
            }
            return true;
        }
        return false;
    }
    
    private function _checkExistingExamFeePayment($studentId)
    {
        $studentTransactions = Transaction::getExistingTransaction([
                    'studentId' => $studentId,
                    'module' => StudentFee::MODULE_EXAM_FEE,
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
                            'paymentApi' => $type
                ]);

                Transaction::updateAll([
                    'is_processed' => Transaction::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $ids) . ')');
            }
            return true;
        }
        return false;
    }
    
    private function _checkExistingTmaFeePayment($studentId)
    {
        $studentTransactions = Transaction::getExistingTransaction([
                    'studentId' => $studentId,
                    'module' => StudentFee::MODULE_TMA_FEE,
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
                            'paymentApi' => $type
                ]);

                Transaction::updateAll([
                    'is_processed' => Transaction::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $ids) . ')');
            }
            return true;
        }
        return false;
    }
    
    private function _checkExistingRecheckFeePayment($studentId)
    {
        $studentTransactions = Transaction::getExistingTransaction([
                    'studentId' => $studentId,
                    'module' => StudentFee::MODULE_RECHECK_FEE,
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
                            'paymentApi' => $type
                ]);

                Transaction::updateAll([
                    'is_processed' => Transaction::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $ids) . ')');
            }
            return true;
        }
        return false;
    }

    /**
     * Performs EService payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuEservicePayment() {
        
        if (isset(Yii::$app->session['eserviceParams'])) {
            $params = Yii::$app->session['eserviceParams'];
        } else {
            $params = null;
        }
        
        $fees = $params['fees'] ;
        //$fees = 1;
        if (empty($fees) || empty($fees)) {
            throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
        }
        
        $paymentMethod = $params['payment_method'];
        if (empty($paymentMethod)) {
            throw new AppException('Before payment please select a payment method.');
        }

        $this->_setPayuConfig($paymentMethod);

        $transactionModel = new Transaction;
        $orderId = $this->payuObj->createTransactionId(); 

        $studentFeesId = $params['student_fee_id'];
        
        $requestedParams = [
            'key' => $this->payuObj->merchantKey,
            'txnid' => $orderId,
            'amount' => $fees,
            'productinfo' => \common\models\StudentFee::MODULE_E_SERVICES,
            'firstname' => Yii::$app->student->identity->name,
            'udf1' => Yii::$app->student->identity->stream_code,
            'udf2' => Yii::$app->student->identity->course_code,
            'udf3' => Yii::$app->student->identity->father_name
        ];

        $hash = $this->payuObj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-eservice-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-eservice-success']);
        $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed']);

        // Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => $paymentMethod,
            'student_fees_id' => $studentFeesId,
            'student_id' => Yii::$app->student->identity->id,
            'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
            'amount' => $fees,
            'requested_data' => \yii\helpers\Json::encode($requestedParams)
        ];

        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
        }

        Yii::$app->session->set($orderId, $transactionId);

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }
    
        
    public function actionPayuEserviceSuccess()
    {
        $transactionId = $this->_payuPGSuccess('_eserviceSuccess');
        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    private function _payuPGSuccess($actionName){
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            
            $status = Transaction::TYPE_STATUS_FAILED;
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            
            if($params['status'] == self::PAYMENT_SUCCESS){
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                $transactionModel->gateway_id = $params['mihpayid'];
            }
            
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                $actionParams['studentId'] = $this->studentId;
                $actionParams['studentFeeId'] = $transactionModel->student_fees_id;
                
                $this->{$actionName}($actionParams);
               // Student::generateReferenceNumberAndSendEmail($this->studentId);
            }
            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        return $transactionId;
    }
    
    
    
    private function _eserviceSuccess($params){
         \common\models\StudentEservice::processAfterEServicePayment($params);
         Yii::$app->session->remove('eserviceParams');
    }
    
    /**
     * csc connect
     * @return type
     * @throws AppException
     */
    public function actionCscConnect($subjectCode = NULL)
    {
        // chack last payment date
        if(!\common\models\BlockDate::isEligibleForPayment($this->studentId)){
            throw new AppException('Payment for Stream-'.$this->_studentModel->stream_code. ', Block-'. substr($this->_studentModel->block_code, -1) . ' and Academic Year-'. $this->_studentModel->academic_year_code .' has been closed !!');
        }
        
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();
            
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }
            
            if(!empty($subjectCode)) 
            {
                $postParams['subjectCode'] = $subjectCode;
                Yii::$app->session->set($this->studentId . '-csc-exam-fee-module-type', $postParams);
            }
            
            $this->_setCscConfig($postParams['paymentMethod']);
            
            $authParameters = "response_type=".Yii::$app->params['csc.wallet']['responseType']."&client_id=".$this->cscObj->clientId."&redirect_uri=".$this->cscObj->cscConnectRedirectUrl."&state=".$this->_studentModel->guid;
            $url = $this->cscObj->authorizationEndpointUrl . "?" . $authParameters;
        }

        return $this->redirect($url);
    }
    
    /**
     * csc connect response
     * @param type $code
     * @param type $state
     * @return type
     * @throws AppException
     */
    public function actionCscConnectResponse($code, $state)
    {
        if (empty($code) || empty($state)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from csc connect.");
        }
        
        $this->_setCscConfig(\common\models\StudentFee::PAYMENT_MODE_CSC_WALLET);
        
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

        return $this->redirect(['/payment/csc-payment', 'csc' => $response['User']['username']]);
    }
    
    /**
     * Performs csc payment process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCscPayment($csc)
    {
        if(!isset($csc) || empty($csc)){
            throw new AppException("Sorry, Invalid csc detail.");
        }
        
        $session = Yii::$app->session;
        $postParams = $session->get($this->studentId . '-csc-exam-fee-module-type');
        
        $this->_setCscConfig(\common\models\StudentFee::PAYMENT_MODE_CSC_WALLET);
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
            
            $existingDataResponse = $this->_checkExistingRegistrationPayment();
            if($existingDataResponse == true){
                $this->setSuccessMessage('You have already initiated Payment and your payment is under process. '
                    . 'if your payment does not get updated within 30 minutes. Then reinitiate the payment process again');
                return $this->redirect(['/home/dashboard']);
            }
            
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
    
    /**
     * Handles csc Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCscWalletSuccess()
    {
        $this->_setCscConfig(\common\models\StudentFee::PAYMENT_MODE_CSC_WALLET);
        $bridge_message = $this->cscObj->get_bridge_message();
        $finalParams = explode('|', $bridge_message);
        
        //breack with pipe operators
        $params = array();
        foreach ($finalParams as $param) {
            $param = explode('=', $param);
            if (isset($param[0]) && !empty($param[0])) {
                $params[$param[0]] = (isset($param[1])) ? $param[1] : "";
            }
        }

        $session = Yii::$app->session;
        $payuSessionKey = $params["merchant_txn"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by wallet due to cancelation or some error. please try again.'
            ];
            
            $status = Transaction::TYPE_STATUS_FAILED;
            if ($params['txn_status_message'] == ucfirst(self::PAYMENT_SUCCESS)) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            $transactionModel->response_amount = $transactionModel->amount;
            $transactionModel->status = $status;
            
            if($params['txn_status_message'] == ucfirst(self::PAYMENT_SUCCESS)){
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                //$transactionModel->gateway_id = $params['mihpayid'];
            }
            
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['txn_status_message'] == ucfirst(self::PAYMENT_SUCCESS)) {

                if(isset($params["param_2"]) && $params["param_2"] == StudentFee::MODULE_RE_APPEAR)
                {
                    // process After Reappear Payment
                    $transactionData = \yii\helpers\Json::decode($transactionModel->requested_data, TRUE);
                    Student::processAfterReappearPayment([
                        'studentId' => $this->studentId, 
                        'studentFeeId' => $transactionModel->student_fees_id,
                        'onDemandData' => $transactionData['onDemandData']
                    ]);
                }
                else 
                {
                    Student::processAfterRegistrationPayment([
                        'studentId' => $this->studentId, 
                        'studentFeeId' => $transactionModel->student_fees_id
                    ]);
                    Student::generateReferenceNumberAndSendEmail($this->studentId);
                }
            }
            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    
    /**
     * Handles csc Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionCscWalletFailed()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        
        $session = Yii::$app->session;
        $cscSessionKey = $params["merchant_txn"];
        if (!$session->has($cscSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transactionId = $session->get($cscSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by wallet due to cancelation or some error. please try again.'
            ];
            
            $status = Transaction::TYPE_STATUS_FAILED;
            $transactionModel = Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $transactionModel->response_amount = $transactionModel->amount;
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_message'];
            $transactionModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($cscSessionKey);
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            $session->remove($cscSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->redirect(['/home/dashboard']);
    }
    
    /**
     * Performs payu-exam-fee process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuChangeDetailsPayment()
    {
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }
            
            $studentModel = Student::findByGuid($postParams['guid'], [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if(empty($studentModel)){
                throw new \components\exceptions\AppException('No student found!!');
            }

            $studentId = $studentModel->id;
        
            $studentFees = StudentFee::findById($postParams['feeId']);
            
            
            if(empty($studentFees) || empty($studentFees['total_fee'])){
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }
            $this->_setPayuConfig($postParams['paymentMethod']);
            
            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $fees = $studentFees['total_fee'];
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_E_SERVICES,
                'firstname' => $studentModel->name,
                'udf1' => $studentModel->stream_code,
                'udf2' => $studentModel->course_code,
                'udf3' => $studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-change-details-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-success']);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-exam-fee-failed']);

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $postParams['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => $studentId,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }
            
            Yii::$app->session->set($orderId, $transactionId);
        }

        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }
    
    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuChangeDetailsSuccess()
    {
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        if (!$session->has($payuSessionKey)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transactionId = $session->get($payuSessionKey);
        if (empty($transactionId)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $status = Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            $transactionModel = Transaction::findById($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                $actionParams = [
                    'studentId' => $this->studentId,
                    'studentFeeId' => $transactionModel->student_fees_id,
                ];
                \common\models\StudentEservice::processAfterEServicePayment($actionParams);
            }

            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
}
