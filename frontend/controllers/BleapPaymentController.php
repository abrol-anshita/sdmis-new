<?php

namespace frontend\controllers;

use common\models\Student;
use common\models\StudentFee;
use common\models\caching\ModelCache;
use common\models\Transaction;
use components\exceptions\AppException;
use frontend\controllers\AppController;
use Yii;

/**
 * Description of PaymentController
 *
 * @author Jasbeer
 */
class BleapPaymentController extends PaymentController
{

    private $payuObj;
    private $cscObj;
    private $studentId = 0;
    private $_studentModel = null;
    const PAYMENT_SUCCESS = 'success';
    public $enableCsrfValidation = false;

    public function behaviors()
    {
        return [
            // 'access' => [
            //     'class' =>  \frontend\components\behaviors\BleapAccessControl::className(),
            //     'rules' => [
            //         [
            //             'actions' => ['payu-failed', 'payu-success'],
            //             'allow' => true,
            //             'roles' => ['?'],
            //         ],
            //         [
            //             'actions' => ['payu-payment'],
            //             'allow' => true,
            //             'roles' => ['@'],
            //         ]
            //     ],
            // ],
            // 'verbs' => [
            //     'class' => \yii\filters\VerbFilter::className(),
            //     'actions' => [
            //         'payu-success' => ['POST'],
            //         'payu-failed' => ['POST'],
            //         'payu-payment' => ['POST']
            //     ],
            // ],
        ];
    }

    public function beforeAction($action)
    {
        return $this->redirect(['/home/dashboard'])->send();
        $this->enableCsrfValidation = false;
        $parentAction = parent::beforeAction($action);
        // if(!in_array($action->id, ['csc-connect', 'csc-wallet-success', 'csc-wallet-failed', 'csc-connect-response', 'csc-payment'])){
        //     throw new AppException('Invalid payment route. Please refresh the page and try to pay again');
        // }
        // if(!in_array($action->id, ['payu-exam-fee-payment', 'payu-exam-fee-success', 'payu-failed' , 'payu-recheck-fee-payment', 'payu-recheck-fee-success', 'payu-tma-fee-payment', 'payu-tma-fee-success'])){
        //     $this->studentId = Yii::$app->student->identity->id;
        //     $this->_studentModel = Yii::$app->student->identity;
        // }
        // print_r(Yii::$app->bleapStudent->identity); die;
        return $parentAction;
    }

    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuRegisterPayment()
    {
        // echo hash('sha512', 'gtKFFx|ee646286db222b901110|500.00|REGISTRATION|DEEPSHIKHA LAZAR|DEEPSHIKHALAZAR@yopmail.com||3|father_name|444|555||||||wia56q6O'); die;
        if (Yii::$app->request->isPost) {
            // test data
            $this->studentId = Yii::$app->student->id;
            $this->_studentModel = \common\models\Student::findById($this->studentId,
                ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]
            );
            // print_r($this->_studentModel);die;
            // end test data

            $studentFees = StudentFee::getVirtualRegistrationFee($this->studentId);
            // print_r($studentFees);die;

            $postParams = Yii::$app->request->post();
            $postParams['paymentMethod'] = 'BLEAP';
            // print_r($postParams);die;

            if (empty($studentFees) || empty($studentFees['totalFees'])) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }

            if (empty($postParams['paymentMethod'])) {
                throw new AppException('Before payment please select a payment method.');
            }

            $this->_setPayuConfig($postParams['paymentMethod']);

            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();
            // $orderId = 'b60c46d450fdccbb0697';

            $fees = (int) $studentFees['virtualRegistrationFees'];
            $childValue = ($fees * $this->payuObj->childSplitPercent);
            $commissionValue = ($fees - $childValue);
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
            }
            $childValue += $studentFees['applicationFees'];
            $finalFee = $fees + $studentFees['applicationFees'];
            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $finalFee,
                // 'productinfo' => \common\models\BleapStudentFee::MODULE_REGISTRATION,
                'productinfo' => json_encode([
                    'paymentParts' => [
                        // [
                        //     'name' => 'splitId1',
                        //     'merchantId' => '7459740',
                        //     'value' => '400',
                        //     'commission' => '0',
                        //     'description' => 'Split 1 Details',
                        // ],
                        [
                            'name' => $this->payuObj->createTransactionId(),
                            'value' => $childValue,
                            'merchantId' => $this->payuObj->childMerchantId,
                            'description' => 'Split 2 Details',
                            'commission' => $commissionValue,
                        ],
                    ],
                ]),
                'firstname' => $this->_studentModel->name,
                // 'email' => $this->_studentModel->email,
                // email will not be sent as it is private data 
                'email' => '',
                // 'udf1' => $this->_studentModel->stream_code,
                'udf1' => '',
                'udf2' => $this->_studentModel->course_code,
                'udf3' => $this->_studentModel->father_name,
                'udf4' => '',
                'udf5' => '',
                // 'SALT' => $this->payuObj->merchantSalt,
            ];

            // print_r($requestedParams);die;

            $hash = $this->payuObj->hashSaltv2($requestedParams);
            // $hash = 'a8a64731c18cb1cf83b51128b2eb230e7617d658858f846781a11048b249e335322c24a8051bab3a1bb16727dd60a62d808ef63a8e1a46ce397eb5bfe631f35e';

            // payment stopped
            // $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/bleap-payment/payu-register-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-success', Yii::$app->params['httpProtocol']]);
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/bleap-payment/payu-register-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed', Yii::$app->params['httpProtocol']]);
            $requestedParams['service_provider'] = 'payu_paisa';

            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => StudentFee::PAYMENT_MODE_BLEAP,
                'student_fees_id' => $studentFeesId,
                'student_id' => $this->_studentModel->id,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $finalFee,
                'requested_data' => \yii\helpers\Json::encode($requestedParams),
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);

            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }

            Yii::$app->session->set($orderId, $transactionId);
            // echo '<pre>'; print_r($requestedParams);die;
            return $this->renderPartial('payu-redirect', [
                'action' => Yii::$app->params['payu']['url'],
                'paramList' => $requestedParams,
            ]);
        } else {
            $this->redirect(['/']);
        }
    }

    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuRegisterSuccess()
    {
        $params = Yii::$app->request->post();

        if (empty($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $this->_setPayuConfig('BLEAP');

        if (!$this->payuObj->validateHash($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid hash response from payment gateway.");
        }

        $transactionId = $params["txnid"];

        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.',
            ];

            $status = Transaction::TYPE_STATUS_FAILED;
            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = Transaction::findByTransactionId($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;

            // print_r($transactionModel->student_id);die;

            if ($params['status'] == self::PAYMENT_SUCCESS) {
                $transactionModel->is_consumed = Transaction::IS_CONSUMED_YES;
                $transactionModel->gateway_id = $params['mihpayid'];
            }

            $transactionModel->response = \yii\helpers\Json::encode($params);
            if ($transactionModel->save() && $params['status'] == self::PAYMENT_SUCCESS) {
                \common\models\Student::processAfterVirtualRegistrationPayment([
                    'studentId' => $transactionModel->student_id,
                    'studentFeeId' => $transactionModel->student_fees_id,
                ]);
                Yii::$app->bleapApi->registerStudent($transactionModel->student_id, $transactionModel->id);
            }

            $transaction->commit();
            
            // $session->setFlash($message['type'], $message['message']);
            // $session->remove($payuSessionKey);

            $this->redirect(['/home/pay-virtual-registration-fee']);

        } catch (\Exception $ex) {
            $transaction->rollBack();
            // $session->remove($payuSessionKey);           
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        // return $this->render('thank-you', [
        //     'transactionId' => $transactionId,
        //     'studentModel' => $this->_studentModel,
        // ]);
    }

    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuRegisterFailed()
    {
        $params = Yii::$app->request->post();
        // echo '<pre>'; print_r($params); die;

        if (empty($params)) {            
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }

        $transactionId = $params["txnid"];

        $this->_setPayuConfig('BLEAP');

        if (!$this->payuObj->validateHash($params)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid hash response from payment gateway.");
        }

        $transaction = \Yii::$app->db->beginTransaction();

        try {

            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.',
            ];

            $status = Transaction::TYPE_STATUS_FAILED;
            $transactionModel = Transaction::findByTransactionId($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
            ]);

            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->gateway_id = $params['mihpayid'];
            $ss = $transactionModel->save();
            // var_dump($ss);
            $transaction->commit();

            // Yii::$app->session->setFlash($message['type'], $message['message']);
            // $session->remove($payuSessionKey);

            $this->redirect(['/home/pay-virtual-registration-fee']);
        } catch (\Exception $ex) {
            $transaction->rollBack();
            // $session->remove($payuSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
    }

    /**
     * Set payu configuration
     */
    private function _setPayuConfig($paymentMethod)
    {
        $this->payuObj = new \components\PayuMoney(['paymentMethod' => $paymentMethod]);
    }
}
