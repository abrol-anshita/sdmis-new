<?php

namespace backend\controllers\payment;

use Yii;
use common\models\BulkTransaction;
use common\models\StudentFee;
use common\models\User;
use components\exceptions\AppException;
use common\models\caching\ModelCache;
use common\models\AccountHead;
use common\models\UserConnection;
use common\models\BulkTransactionDetail;
use common\models\LogTransaction;
use common\models\Student;
use common\models\Transaction;

/**
 * Description of BasePaymentController
 *
 * @author Nitish
 */
class BasePaymentController extends \backend\controllers\HomeController
{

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
    public $sessionKey = '_payment';

    const GATEWAY_PAYU = 'payu';
    const GATEWAY_CSC = 'csc';
    const GATEWAY_ICICI = 'icici';
    const GATEWAY_BOI = 'sab-paisa';
    const ICICI_SUCCESS_CODE = 'E000';

    public function beforeAction($action)
    {
        $this->enableCsrfValidation = FALSE;
        
        if (!Yii::$app->user->isGuest) {
            $this->userId = Yii::$app->user->identity->id;
            $this->_userModel = Yii::$app->user->identity;
            
            $userConnectionModel = UserConnection::findByUserId($this->userId);
            $this->studyCentreId = !empty($userConnectionModel) && !empty($userConnectionModel['study_center_id']) ? $userConnectionModel['study_center_id'] : null;
            
        } elseif (!empty($this->postParams) && !empty($this->postParams['guid'])) {
            $userModel = User::findByGuid($this->postParams['guid'], [
                        'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            $this->userId = $userModel->id;
            $this->_userModel = $userModel;
            
            $userConnectionModel = UserConnection::findByUserId($this->userId);
            $this->studyCentreId = !empty($userConnectionModel) && !empty($userConnectionModel['study_center_id']) ? $userConnectionModel['study_center_id'] : null;
        }

        return parent::beforeAction($action);
    }

    public function actionRequest($csc = NULL)
    {
        $this->_validateAdmission();
        $totalFee = $this->getFeesData();
        $this->__initTransaction($totalFee, $this->appModule);
        // if ($this->appModule === StudentFee::BULK_PAYMENT) {
        //     $this->_validateAdmission();
        //     $totalFee = $this->getStudentFeeAmount();
        //     $this->__initTransaction($totalFee, $this->appModule);
        // }
        // if ($this->appModule === StudentFee::BULK_PAYMENT_EXAM_FEE) {
        //     $this->_validateAdmission();
        //     $totalFee = $this->getStudentFeeAmountByStudentId();
        //     $this->__initTransaction($totalFee, $this->appModule);
        // }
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
        }
        catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->render('thank-you', [
                    'transactionId' => $responseTransactionId,
                    'userModel' => $this->_userModel
        ]);
    }

    public function actionFailed($postParams = null)
    {       
        // echo '<pre>'; print_r($postParams);die;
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
        }
        catch (\Exception $ex) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        return $this->redirect(['/home/index']);
    }


    protected function __initTransaction($amount, $params = [])
    {
        $this->__initPaymentClient($this->paymentMethod);

        $transactionModel = new BulkTransaction;
        $orderId = $transactionModel->createTransactionId();

        // Create Order In Table while generate transaction
        if($this->integration === self::GATEWAY_PAYU){
            $requestedParams = $this->_setPayURequestedParams($orderId, $amount);
            // $requestedParams = [
            //     'txnid' => $orderId,
            //     'amount' => $amount,
            //     'productinfo' => $this->appModule,
            //     'firstname' => $this->_userModel->username,
            //     'udf1' => $this->_userModel->role_id,
            //     'udf2' => implode(',', $this->students),
            //     'udf5' => Transaction::PORTAL_SDMIS
            // ];
        }

        $transactionData = [
            'transaction_id' => $orderId,
            'bank_type' => $this->paymentMethod,
            'type' => $this->integration,
            'status' => BulkTransaction::TYPE_STATUS_FOR_CREATED,
            'amount' => $amount,
            'request' => \yii\helpers\Json::encode($requestedParams)
        ];
        
        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new AppException("Sorry, While processing payment has been raise error. Please try again.");
        }
        
        if($this->appModule == StudentFee::BULK_PAYMENT){
            $this->addUpdateBulkTransationDetail($transactionId);
        }

        if($this->appModule == StudentFee::BULK_PAYMENT_EXAM_FEE){
            $this->addUpdateBulkTransationDetail($transactionId);
        }

        // (new \common\models\TransactionDetail)->createTransactionDetails($detailParams);
        // clear session information
        $this->clearTransaction();
        $this->setTransaction([
            'transactionId' => $orderId
        ]);


        if ($this->integration === self::GATEWAY_PAYU) {

            // $requestedParams['key'] = $this->obj->merchantKey;
            // $hash = $this->obj->hashSalt($requestedParams);

            // $requestedParams['hash'] = $hash;
            // $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/success';
            // $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/failed';
            $this->_saveLogTransaction($transactionId, $requestedParams);
            return $this->renderPartial('payu-redirect', [
                'action' => Yii::$app->params['payu']['url'],
                'paramList' => $requestedParams
            ]);
        }
    }

    private function _setPayURequestedParams($orderId, $amount){
        $requestedParams = [
            'txnid' => $orderId,
            'amount' => $amount,
            'productinfo' => $this->appModule,
            'firstname' => $this->_userModel->username,
            'udf1' => $this->_userModel->role_id,
            'udf2' => implode(',', $this->students),
            'udf5' => Transaction::PORTAL_SDMIS
        ];
        
        $requestedParams['key'] = $this->obj->merchantKey;
        $hash = $this->obj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/success';
        $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/failed';

        return $requestedParams;
   }

    private function __responseTransaction($transactionId, $status, $responseParams = [])
    {
        $transactionModel = BulkTransaction::findByTransactionId($transactionId, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        
        if (empty($transactionModel)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transStatus = Transaction::TYPE_STATUS_PENDING;
            if(isset($responseParams['unmappedstatus']) && !empty($responseParams['unmappedstatus'])){
                $unmappedStatus = $responseParams['unmappedstatus'];
                if(in_array($unmappedStatus, [Transaction::UNMAPPED_STATUS_1, Transaction::UNMAPPED_STATUS_2, Transaction::UNMAPPED_STATUS_3, Transaction::UNMAPPED_STATUS_4, Transaction::UNMAPPED_STATUS_5])
                        && $status == Transaction::PAYMENT_FAILURE){
                    $transStatus = Transaction::TYPE_STATUS_FAILED;
                }
            }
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
            $responseData = \yii\helpers\Json::encode($responseParams);
            if (empty($responseData)) {
                $responseData = serialize($responseParams);
            }
            $transactionModel->responseData = $responseData;
            $transactionModel->response = $responseData;
            if ($transactionModel->save()) {
//                $logTransaction = LogTransaction::findByTransactionId($transactionModel->id, [
//                    'type' => LogTransaction::TYPE_BULK_TRANSACTION,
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
               // }
                $transaction->commit();
                if ($transactionModel->status == BulkTransaction::TYPE_STATUS_PAID) {
                    //After Success Payment Perform some action
                    BulkTransaction::updateAfterPaymentSuccess($transactionModel);
                }
            }

            $this->clearTransaction();
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            $this->clearTransaction();
            throw new AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
    }

    protected function _validateAdmission()
    {
        foreach ($this->students as $key => $studentId) {
            $studentModel = \common\models\Student::findById($studentId, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if (empty($studentModel->regional_code)) {
                throw new AppException('Oops!! Regional Center can\'t be blank, kindly fill the form correctly for '. $studentModel->name);
            }

            $hasSubjects = \common\models\StudentSubject::findByStudentId($studentId, [
                'existOnly' => true
            ]);
            if(!$hasSubjects){
                throw new AppException("Please select subjects for ". $studentModel->name);
            }
            
            $hasStudyCenter = \common\models\StudentStudyCenter::findByStudentId($studentId, [
                'existOnly' => true
            ]);
            if(!$hasStudyCenter){
                throw new AppException("Please select study centres for ". $studentModel->name);
            }

            // check last payment date
            if(!\common\models\BlockDate::isEligibleForPayment($studentId)){
                throw new AppException('Payment for Stream-'.$studentModel->stream_code. ', Block-'. substr($studentModel->block_code, -1) . ' and Academic Year-'. $studentModel->academic_year_code .' has been closed !!');
            }
        }
    }

    private function __initPaymentClient($paymentMethod)
    {
        if ($this->integration === self::GATEWAY_PAYU) {
            $this->_setPayuConfig($paymentMethod);
        } else if ($this->integration === self::GATEWAY_CSC) {
            $this->_setCscConfig($paymentMethod);
        } 
        // else if ($this->integration === self::GATEWAY_ICICI) {
        //     $this->_setIciciConfig($paymentMethod);
        // }
    }
    
    /**
     * Set ICICI configuration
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
     * Set csc-wallet configuration
     */
//    private function _setCscConfig($paymentMethod)
//    {
//        $this->obj = new \components\cscwallet\CscWallet(['paymentMethod' => $paymentMethod]);
//    }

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

    /**
     * 
     * @param type $transactionId
     * @param type $requestedParams
     * save requested data into log_transaction table
     */
    private function _saveLogTransaction($transactionId, $requestedParams){
        $logParams = [
            'type' => LogTransaction::TYPE_BULK_TRANSACTION,
            'transaction_id' => $transactionId,
            'status' => Transaction::TYPE_STATUS_FOR_CREATED,
            'request' => \yii\helpers\Json::encode($requestedParams)
        ];
       $this->logTransactionId = (new \common\models\LogTransaction)->createLogTransaction($logParams);
    }

    protected function getStudentFeeAmount()
    {
        $studentFeeModels = [];
        $studentFeeModels = StudentFee::findByAccountHeadCode(AccountHead::TYPE_REGISTRATION, [
            'studentId' => $this->students,
            'payStatus' => StudentFee::STATUS_UNPAID,
            'resultCount' => ModelCache::RETURN_ALL
        ]);
        
        $totalFee = 0;
        foreach ($studentFeeModels as $key => $studentFeeModel) {
            $totalFee += $studentFeeModel['total_fee'];
        }

        return $totalFee;
    }  

    protected function getFeesData() {
        if ($this->appModule === StudentFee::BULK_PAYMENT) {
            $totalFee = $this->getStudentFeeAmount();
        }
        if ($this->appModule === StudentFee::BULK_PAYMENT_EXAM_FEE) {
            $totalFee = $this->getStudentFeeAmountByStudentId();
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
    
    protected function getPublicExmaFeeData()
    {
        $studentFee = StudentFee::getStudentExamFee($this->postParams['feeId']);
        if (empty($studentFee)) {
            throw new AppException('Sorry, No exam fees details found.');
        }
        return $studentFee;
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
