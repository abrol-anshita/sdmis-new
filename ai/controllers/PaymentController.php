<?php

namespace ai\controllers;

use Yii;
use common\models\OtherFee;
use common\models\OtherTransaction;
use components\exceptions\AppException;
use common\models\caching\ModelCache;

/**
 * Description of PaymentController
 *
 * @author Amit Handa
 */
class PaymentController extends HomeController
{

    private $payuObj;
    private $centerRegistrationId = 0;
    private $_centerRegistrationModel = NULL;
    const PAYMENT_SUCCESS = 'success';
    
     public function behaviors()
    {
        return [
            'access' => [
                'class' =>  \yii\filters\AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['payu-failed'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['payu-payment', 'payu-success', 'payu-failed'],
                        'allow' => true,
                        'roles' => ['@'],
                    ]
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'payu-payment' => ['POST'],
                    'payu-success' => ['POST'],
                    'payu-failed' => ['POST']
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        $this->enableCsrfValidation = FALSE;
        $parentAction = parent::beforeAction($action);
        if(!in_array($action->id, ['payu-failed'])){
            $this->centerRegistrationId = Yii::$app->user->identity->id;
            $this->_centerRegistrationModel = Yii::$app->user->identity;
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
            $postParams = Yii::$app->request->post();
            
            $calculateFees = OtherFee::calculateAccreditationRegistrationFees();
            $otherFeeId = OtherFee::addAccreditationRegistrationFees($calculateFees,$this->centerRegistrationId);
            
            if(empty($calculateFees) || empty($calculateFees['totalFees'])){
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }
            
            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            
            $transactionModel = new OtherTransaction;
            $orderId = $this->payuObj->createTransactionId();

            $fees = $calculateFees['totalFees'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\OtherFee::MODULE_REGISTRATION,
                'firstname' => $this->_centerRegistrationModel->name,
                'udf1' => $this->_centerRegistrationModel->principal_name,
                //'udf2' => $this->_centerRegistrationModel->course_code,
                //'udf3' => $this->_centerRegistrationModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-success', Yii::$app->params['httpProtocol']]);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'].'/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed', Yii::$app->params['httpProtocol']]);

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'reference_type' => OtherFee::ACCREDITATION_REGISTRATION_FEES,
                'type' => $postParams['paymentMethod'],
                'other_fees_id' => $otherFeeId,
                'reference_id' => $this->_centerRegistrationModel->id,
                'status' => \common\models\OtherTransaction::TYPE_STATUS_FOR_CREATED,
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
            
            $status = OtherTransaction::TYPE_STATUS_FAILED;
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = OtherTransaction::TYPE_STATUS_PAID;
            }

            $transactionModel = OtherTransaction::findById($transactionId, [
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
                \common\models\CenterRegistration::processAfterRegistrationPayment([
                    'centerRegistrationId' => $this->centerRegistrationId, 
                    'otherFeeId' => $transactionModel->other_fees_id
                ]);
            }
            $transaction->commit();
            /*if($params['status'] == self::PAYMENT_SUCCESS){
                Student::generateReferenceNumberAndSendEmail($this->centerRegistrationId);
                Student::setPartAdmission($this->centerRegistrationId);
            }*/
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', [
            'transactionId' => $transactionId,
            'studentModel' => $this->_centerRegistrationModel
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
            
            $status = OtherTransaction::TYPE_STATUS_FAILED;
            $transactionModel = OtherTransaction::findById($transactionId, [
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
     * Set payu configuration
     */
    private function _setPayuConfig($paymentMethod)
    {
        $this->payuObj = new \components\PayuMoney(['paymentMethod' => $paymentMethod]);
    }
    
    private function _checkExistingRegistrationPayment()
    {
        $studentOtherTransactions = OtherTransaction::getExistingOtherTransaction([
                    'centerRegistrationId' => $this->centerRegistrationId,
                    'module' => OtherFee::MODULE_REGISTRATION
        ]);

        if (empty($studentOtherTransactions)) {
            return FALSE;
        }
        
        $transactionIds = [];
        foreach ($studentOtherTransactions as $studentOtherTransaction) {
            $transactionIds[$studentOtherTransaction['type']][] = $studentOtherTransaction['id'];
        }
        
        if (!empty($transactionIds)) {
            foreach ($transactionIds as $type => $ids) {
                $beanstalkJobId = \common\models\BeanstalkJob::createSchedulerJob([
                            'transactionData' => $ids,
                            'paymentApi' => $type
                ]);

                OtherTransaction::updateAll([
                    'is_processed' => OtherTransaction::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId], 'id IN(' . implode(',', $ids) . ')');
            }
            return true;
        }
        return false;
    }
}
