<?php

namespace backend\controllers;

use Yii;
use common\models\OtherFee;
use common\models\StudyCenter;
use common\models\OtherTransaction;
use components\exceptions\AppException;
use common\models\caching\ModelCache;
use components\bridge\PHP_BridgePG\BridgePGUtil;

/**
 * Description of PaymentController
 *
 * @author Ravi
 */
class PaymentController extends HomeController
{
    private $payuObj;
    private $studyCenterId = 0;
    private $_studyCenterModel = NULL;
    const PAYMENT_SUCCESS = 'success';
    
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
        $this->enableCsrfValidation = FALSE;
        $parentAction = parent::beforeAction($action);
        
        if (Yii::$app->controller->action->id == 'payu-payment') {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                //throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            if(isset($userConnectionModel) && !empty($userConnectionModel['study_center_id'])){
                $this->studyCenterId = $userConnectionModel['study_center_id'];
                $this->_studyCenterModel = StudyCenter::findById($this->studyCenterId, [
                            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
                ]);
            }
        }        
        
        return $parentAction;
    }
    
    public function actionPayuPayment() {
        if (isset(Yii::$app->session['renewalFeeParams'])) {
            $params = Yii::$app->session['renewalFeeParams'];
            if(empty($this->studyCenterId)){
                $this->studyCenterId = $params['study_center_id'];
                $this->_studyCenterModel = StudyCenter::findById($this->studyCenterId, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT ]);
            }
        } else {
            $params = null;
        }

        $fees = $params['fees'] ;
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
        ];

        $hash = $this->payuObj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-eservice-success']);
        $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed']);

        // Create Order In Table while generate transaction
        $transactionData = [
                'transaction_id' => $orderId,
                'type' => $params['payment_method'],
                'other_fees_id' => $otherFeesId,
                'reference_type' => !empty($params['isShortFee']) ? \common\models\OtherFee::SHORT_FEES : OtherFee::STUDY_CENTER_RENEWAL_FEES,
                'reference_id' => $this->_studyCenterModel->id,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $fees,
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
        ];

        $transactionId = $transactionModel->createTransaction($transactionData);
        if (!$transactionId) {
            throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
        }

        // Yii::$app->session->set($orderId, $transactionId);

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
        $paymentMethod = $params['udf2'] ?? '';
        if (!$paymentMethod) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }        
        $this->_setPayuConfig($paymentMethod);
        if(!$this->payuObj->validateHash($params)) {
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
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            
            $status = OtherTransaction::TYPE_STATUS_FAILED;
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = OtherTransaction::TYPE_STATUS_PAID;
            }

            $transactionModel = OtherTransaction::findByTransactionId($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            
            if($params['status'] == self::PAYMENT_SUCCESS){
                $transactionModel->is_consumed = OtherTransaction::IS_CONSUMED_YES;
                $transactionModel->gateway_id = $params['mihpayid'];
            }
            
            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                OtherFee::processAfterSuccessfullPayment([
                    // 'studyCenterId' => $this->studyCenterId, 
                    'studyCenterId' => $transactionModel->reference_id, 
                    'otherFeeId' => $transactionModel->other_fees_id
                ]);
            }
            $transaction->commit();
            
            // $session->setFlash($message['type'], $message['message']);
            // $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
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
        if(!$this->payuObj->validateHash($params)) {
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
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            
            $status = OtherTransaction::TYPE_STATUS_FAILED;
            $transactionModel = OtherTransaction::findByTransactionId($transactionId, [
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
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
        }
        catch (\Exception $ex) {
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
    
    private function _checkExistingRenewalPayment()
    {
        $studentTransactions = OtherTransaction::getExistingTransaction([
                    'referenceId' => $this->studyCenterId,
                    'module' => OtherFee::MODULE_RENEWAL,
                    'referenceType' => OtherFee::STUDY_CENTER_RENEWAL_FEES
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
}
