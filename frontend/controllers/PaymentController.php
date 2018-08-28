<?php

namespace frontend\controllers;

use Yii;

/**
 * Description of PaymentController
 *
 * @author Ravi
 */
class PaymentController extends HomeController {

    private $payuObj;
    private $iciciObj;

    public function beforeAction($action) {
        $this->enableCsrfValidation = FALSE;
        
        if(\Yii::$app->session->get('paymentMethod') == 'UBI' || \Yii::$app->session->get('paymentMethod') == 'IDBI' || \Yii::$app->session->get('paymentMethod') == 'HDFC'){
            $this->_setPayuConfig();
        }
        $this->_setIciciConfig();
        
        $parentAction = parent::beforeAction($action);
        return $parentAction;
    }

    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuPayment() {
//        print"<pre>";print_r($this->payuObj);die;
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        $this->checkRegistrationBeforePay();
        $transactionModel = new \common\models\Transaction;
        $orderId = $transactionModel->createTransactionId('PU');
        
        $fees = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
        $studentFeesId = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        if (empty($fees)) {
            throw new \components\exceptions\AppException("Oops! No fees found", 404);
        }
        
        $requestedParams = [
            'key' => $this->payuObj->merchantKey,
            'txnid' => $orderId,
            'amount' => $fees,
            'productinfo' => \common\models\StudentFee::MODULE_REGISTRATION,
            'firstname' => Yii::$app->student->identity->name,
            'email' => Yii::$app->student->identity->email,
//            'udf1' => $postParams['udf1'],
//            'udf2' => $postParams['udf2'],
//            'udf3' => $postParams['udf3'],
//            'udf4' => $postParams['udf4'],
//            'udf5' => $postParams['udf5'],
        ];

        $hash = $this->payuObj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['phone'] = Yii::$app->student->identity->mobile_no;
        $requestedParams['surl'] = $this->payuObj->surl;//$postParams['surl'];
        $requestedParams['furl'] = $this->payuObj->furl;//$postParams['furl'];
//        $requestedParams['service_provider'] = $postParams['service_provider'];

        //Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => \Yii::$app->session->get('paymentMethod'),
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
        
        // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'REQUEST';
            $transactionLogModel->log = \yii\helpers\Json::encode($requestedParams);
            $transactionLogModel->save();

        Yii::$app->session->set($orderId, $transactionId);

        return $this->renderPartial('payu-redirect', [
                    'action' => $this->payuObj->api . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }
    
    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuShortFeePayment() {
//        print"<pre>";print_r($this->payuObj);die;
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        
        $transactionModel = new \common\models\Transaction;
        $orderId = $transactionModel->createTransactionId('PU');
        
        $fees = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_SHORT_FEE);
        $studentFeesId = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        if (empty($fees)) {
            throw new \components\exceptions\AppException("Oops! No fees found", 404);
        }
        
        $requestedParams = [
            'key' => $this->payuObj->merchantKey,
            'txnid' => $orderId,
            'amount' => $fees,
            'productinfo' => \common\models\StudentFee::MODULE_SHORT_FEE,
            'firstname' => Yii::$app->student->identity->name,
            'email' => Yii::$app->student->identity->email,
//            'udf1' => $postParams['udf1'],
//            'udf2' => $postParams['udf2'],
//            'udf3' => $postParams['udf3'],
//            'udf4' => $postParams['udf4'],
//            'udf5' => $postParams['udf5'],
        ];

        $hash = $this->payuObj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['phone'] = Yii::$app->student->identity->mobile_no;
        $requestedParams['surl'] = $this->payuObj->surlShortFee;//$postParams['surl'];
        $requestedParams['furl'] = $this->payuObj->furlShortFee;//$postParams['furl'];
//        $requestedParams['service_provider'] = $postParams['service_provider'];
//        print"<pre>";print_r($requestedParams);die;
        //Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => \Yii::$app->session->get('paymentMethod'),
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
        
        // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'REQUEST';
            $transactionLogModel->log = \yii\helpers\Json::encode($requestedParams);
            $transactionLogModel->save();

        Yii::$app->session->set($orderId, $transactionId);

        return $this->renderPartial('payu-redirect', [
                    'action' => $this->payuObj->api . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }
    
    
    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuReAppearPayment() {
        //print"<pre>";print_r($this->payuObj);die;
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        
        $transactionModel = new \common\models\Transaction;
        $orderId = $transactionModel->createTransactionId('PU');
        
        $fees = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_RE_APPEAR);
        $studentFeesId = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        if (empty($fees)) {
            throw new \components\exceptions\AppException("Oops! No fees found", 404);
        }
        
        $requestedParams = [
            'key' => $this->payuObj->merchantKey,
            'txnid' => $orderId,
            'amount' => $fees,
            'productinfo' => \common\models\StudentFee::MODULE_RE_APPEAR,
            'firstname' => Yii::$app->student->identity->name,
            'email' => Yii::$app->student->identity->email
        ];

        $hash = $this->payuObj->hashSalt($requestedParams);

        $requestedParams['hash'] = $hash;
        $requestedParams['phone'] = Yii::$app->student->identity->mobile_no;
        $requestedParams['surl'] = $this->payuObj->surlReAppearFee;//$postParams['surl'];
        $requestedParams['furl'] = $this->payuObj->furlReAppearFee;//$postParams['furl'];
//        $requestedParams['service_provider'] = $postParams['service_provider'];

        //Create Order In Table while generate transaction
        $transactionData = [
            'transaction_id' => $orderId,
            'type' => \Yii::$app->session->get('paymentMethod'),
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
        
        // save into transaction log
        $transactionLogModel = new \common\models\base\TransactionLog;
        $transactionLogModel->isNewRecord = TRUE;
        $transactionLogModel->transaction_id = $transactionId;
        $transactionLogModel->request_type = 'REQUEST';
        $transactionLogModel->log = \yii\helpers\Json::encode($requestedParams);
        $transactionLogModel->save();

        Yii::$app->session->set($orderId, $transactionId);

        return $this->renderPartial('payu-redirect', [
            'action' => $this->payuObj->api . '/_payment',
            'paramList' => $requestedParams
        ]);
    }

    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuSuccess() {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }
        $session = Yii::$app->session;
//        print"<pre>";print_r($params);die;
        $payuSessionKey = $params["txnid"];
//        print"<pre>";print_r($params);die;
        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            if ($params['status'] == 'success') {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = \common\models\Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = \common\models\Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $result = $transactionModel->save();
            if($params['status'] == 'success' && $result){
                $studentModel = \common\models\Student::findById(Yii::$app->student->identity->id, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                $studentModel->pay_status = 1;
                $studentModel->save();
                
                $studentFeesModel = \common\models\StudentFee::findById($transactionModel->student_fees_id, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(!empty($studentFeesModel)){
                    $studentFeesModel->status = 1;
                    $studentFeesModel->save();
                }
            }
            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'RESPONSE';
            $transactionLogModel->log = \yii\helpers\Json::encode($params);
            $transactionLogModel->save();
            
            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            
            if(Yii::$app->student->identity->stream_code < 3){

                \common\models\StudyCenterSeat::calculateSeats($studentModel->study_center_id);
                \common\models\Student::generateReferenceNumber(Yii::$app->student->identity->id);
                \common\models\Student::sendPaymentSuccessEmail(Yii::$app->student->identity->id);

            }else{
                \common\models\ExamOnDemand::calculateSeats(Yii::$app->student->identity->id);
                \common\models\Student::sendPaymentSuccessEmail(Yii::$app->student->identity->id);
                if (Yii::$app->student->identity->existing_learner == 1) {
                    $studentModel->application_status = \common\models\Student::APPLICATION_STATUS_APPROVED;
                    $res = $studentModel->save();
                }else{
                   \common\models\Student::generateReferenceNumber(Yii::$app->student->identity->id);
                }
            }
            
        } catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        
        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    /**
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuShortFeeSuccess() {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }
        $session = Yii::$app->session;
//        print"<pre>";print_r($params);die;
        $payuSessionKey = $params["txnid"];
//        print"<pre>";print_r($params);die;
        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            if ($params['status'] == 'success') {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = \common\models\Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = \common\models\Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $result = $transactionModel->save();
            if($params['status'] == 'success' && $result){
                $studentFeesModel = \common\models\StudentFee::findById($transactionModel->student_fees_id, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(!empty($studentFeesModel)){
                    $studentFeesModel->status = 1;
                    $studentFeesModel->save();
                }
            }
            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'RESPONSE';
            $transactionLogModel->log = \yii\helpers\Json::encode($params);
            $transactionLogModel->save();
            
            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_SHORT_FEE);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        } catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        
        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    /**
     * Handles Payu Success Response for re-appear fees
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuReappearFeeSuccess() {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];
        
        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];

            if ($params['status'] == 'success') {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = \common\models\Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = \common\models\Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $result = $transactionModel->save();
            if($params['status'] == 'success' && $result){
                                
                $studentFeesModel = \common\models\StudentFee::findById($transactionModel->student_fees_id, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if(!empty($studentFeesModel)){
                    $studentFeesModel->status = 1;
                    $studentFeesModel->save();
                }
                
                $ondemandDetail = $session->get(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');
                
                $examOnDemandModel = new \common\models\ExamOnDemand();
                $examOnDemandModel->exam_center_code = $ondemandDetail['examCenterCode'];
                $examOnDemandModel->student_id = Yii::$app->student->identity->id;
                $examOnDemandModel->subject_code = $ondemandDetail['subjectCode'];
                $examOnDemandModel->proposed_date = $ondemandDetail['proposeDate'];
                $examOnDemandModel->save();
                
                \common\models\ExamOnDemand::confirmedExamDate($ondemandDetail);
            }
            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'RESPONSE';
            $transactionLogModel->log = \yii\helpers\Json::encode($params);
            $transactionLogModel->save();
            
            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_RE_APPEAR);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            $session->remove(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');
            
            \common\models\Student::sendPaymentSuccessEmail(Yii::$app->student->identity->id);            
        } catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_RE_APPEAR);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            $session->remove(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        
        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }

    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuFailed() {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }
        $session = Yii::$app->session;
//        print"<pre>";print_r($params);die;
        $payuSessionKey = $params["txnid"];
//        print"<pre>";print_r($params);die;
        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            $transactionModel = \common\models\Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->save();
            
            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'RESPONSE';
            $transactionLogModel->log = \yii\helpers\Json::encode($params);
            $transactionLogModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        } catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        
        return $this->redirect(['/home/dashboard']);
    }
    
    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuShortFeeFailed() {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }
        $session = Yii::$app->session;
//        print"<pre>";print_r($params);die;
        $payuSessionKey = $params["txnid"];
//        print"<pre>";print_r($params);die;
        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            $transactionModel = \common\models\Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->save();
            
            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'RESPONSE';
            $transactionLogModel->log = \yii\helpers\Json::encode($params);
            $transactionLogModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_SHORT_FEE);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        } catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_SHORT_FEE);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        return $this->redirect(['/home/dashboard']);
    }
    
    /**
     * Handles Payu Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuReappearFeeFailed() {
        if (!Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Request.');
        }
        $params = Yii::$app->request->post();
        if (empty($params)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }
        $session = Yii::$app->session;
        $payuSessionKey = $params["txnid"];

        if (!$session->has($payuSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Payu Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();

        try {
            $transactionId = $session->get($payuSessionKey);

            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by payu due to cancelation or some error. please try again.'
            ];
            $transactionModel = \common\models\Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $transactionModel->response_amount = $params['amount'];
            $transactionModel->status = $status;
            $transactionModel->response = \yii\helpers\Json::encode($params);
            $transactionModel->failed_msg = $params['error_Message'];
            $transactionModel->save();
            
            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'RESPONSE';
            $transactionLogModel->log = \yii\helpers\Json::encode($params);
            $transactionLogModel->save();

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_RE_APPEAR);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            $session->remove(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');
        } catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_RE_APPEAR);
            $session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
            $session->remove(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }
        
        return $this->redirect(['/home/dashboard']);
    }

    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionIciciPayment() {
//        print"<pre>";print_r($this->iciciObj);die;
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        $transactionModel = new \common\models\Transaction;
        $orderId = $transactionModel->createTransactionId('IC');

        $fees = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
        $studentFeesId = Yii::$app->session->get(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        if (empty($fees)) {
            throw new \components\exceptions\AppException("Oops! No fees found", 404);
        }
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $amount = $fees;
            $studentId = \Yii::$app->student->identity->id;
            $mobile = \Yii::$app->student->identity->mobile_no;
            $mandatory_fields = $orderId . "|" . $this->iciciObj->submerchantKey . "|" . $amount;

            $course = \Yii::$app->student->identity->course_code;
            $optional_fields = $orderId . "|" . \Yii::$app->student->identity->id . "|" . $course . "|" . \Yii::$app->student->identity->stream_code;

            // Start Encrypted Form 
            $enc_ref_no = $this->iciciObj->aes128Encrypt($orderId, $this->iciciObj->aesKey);
            $enc_amount = $this->iciciObj->aes128Encrypt($amount, $this->iciciObj->aesKey);
            $enc_submerchant_id = $this->iciciObj->aes128Encrypt($this->iciciObj->submerchantKey, $this->iciciObj->aesKey);
            $enc_return_url = $this->iciciObj->aes128Encrypt($this->iciciObj->response, $this->iciciObj->aesKey);
            $enc_paymode = $this->iciciObj->aes128Encrypt($this->iciciObj->paymentMode, $this->iciciObj->aesKey);
            $enc_mandacory_fields = $this->iciciObj->aes128Encrypt($mandatory_fields, $this->iciciObj->aesKey);
            $enc_optional_fields = $this->iciciObj->aes128Encrypt($optional_fields, $this->iciciObj->aesKey);

            $postParams['merchantid'] = $this->iciciObj->merchantKey;
            $postParams['optional fields'] = $enc_optional_fields;
            $postParams['Reference No'] = $enc_ref_no;
            $postParams['transaction amount'] = $enc_amount;
            $postParams['submerchantid'] = $enc_submerchant_id;
            $postParams['returnurl'] = $enc_return_url;
            $postParams['paymode'] = $enc_paymode;
            $postParams['mandatory fields'] = $enc_mandacory_fields;

            $transactionData = [
                'transaction_id' => $orderId,
                'type' => \common\models\Transaction::TYPE_ICICI,
                'student_fees_id' => $studentFeesId,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $amount,
                'student_id' => $studentId,
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }

            // save into transaction log
            $transactionLogModel = new \common\models\base\TransactionLog;
            $transactionLogModel->isNewRecord = TRUE;
            $transactionLogModel->transaction_id = $transactionId;
            $transactionLogModel->request_type = 'REQUEST';
            $transactionLogModel->log = \yii\helpers\Json::encode($postParams);
            $transactionLogModel->save();

            $transaction->commit();
        } catch (Exception $ex) {
            $transaction->rollBack();
            //throw exception 
        }
        $this->iciciObj->getPaymentUrl($postParams);
        $url = $this->iciciObj->url;
//        print"<pre>";print_r($this->iciciObj);
//        print"<pre>";print_r($postParams);die;
//        'https://eazypay.icicibank.com/EazyPG?merchantid=166859&mandatory fields=' . $enrt_mandacory_fields1 . '&optional fields=' . $enrt_optional_fieldss . '&returnurl=' . $enrt_return_url . '&Reference No=' . $enrt_ref_nol . '&submerchantid=' . $enr1_sub_merchant_id . '&transaction amount=' . $enrt_amount1 . '&paymode=' . $enrt_paymode;
//        $this->redirect('https://eazypay.icicibank.com/EazyPG?'.$url);
        return $this->renderPartial('icici-redirect', [
                    'action' => $this->iciciObj->url,
                    'paramList' => $this->iciciObj->postData //$postParams //
        ]);
    }

    public function actionIciciResponse() {
        if (!\Yii::$app->request->isPost) {
            new \components\exceptions\AppException('Invalid Response From Icici.');
        }

        $postParams = Yii::$app->request->post();
        $iciciSessionKey = $params["ReferenceNo"];
        if (!$session->has($iciciSessionKey)) {
            throw new \components\exceptions\AppException("Invalid Icici Response.");
        }

        $transactionId = 0;
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            $transactionId = $session->get($iciciSessionKey);
            $status = \common\models\Transaction::TYPE_STATUS_FAILED;
            $message = [
                'type' => 'error',
                'message' => 'Payment declined by icici due to cancelation or some error. please try again.'
            ];

            if (in_array($postParams['Response_Code'], ['E000', 'E006'])) {
                $message = ['type' => 'success', 'message' => 'Payment has been recieved successfully.'];
                $status = \common\models\Transaction::TYPE_STATUS_PAID;
            }

            $transactionModel = \common\models\Transaction::findById($transactionId, [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
            ]);
            $transactionModel->response_amount = $postParams['amount'];
            $transactionModel->status = $status;
            $transactionModel->save();

            // update transaction log table also
            $transactionLog = new \common\models\TransactionLog;
            $transactionLog->isNewRecord = TRUE;
            $transactionLog->transaction_id = $transactionId;
            $transactionLog->request_type = \common\models\TransactionLog::TYPE_RESPONSE;
            $transactionLog->log = \yii\helpers\Json::encode($postParams);

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($iciciSessionKey);
            Yii::$app->session->remove(Yii::$app->student->identity->id.'-'. \common\models\StudentFee::MODULE_REGISTRATION);
            Yii::$app->session->remove(Yii::$app->student->identity->id.'-'. 'studentFeeId');
        } catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($iciciSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }
    
    private function checkRegistrationBeforePay(){
        $studentId = Yii::$app->student->identity->id;
        $studentFee = \common\models\StudentFee::findByStudentId($studentId, [
            'payStatus' => 0,
            'module' => \common\models\StudentFee::MODULE_REGISTRATION,
        ]);
        
        if(empty($studentFee)){
            throw new \components\exceptions\AppException('No pending fee found');
        }
        
        $payStatus = [
            \common\models\Transaction::TYPE_STATUS_FAILED,
            \common\models\Transaction::TYPE_STATUS_PENDING,
            \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
            \common\models\Transaction::TYPE_STATUS_FOR_APPROVAL
        ];
        $bankType = [
            \common\models\StudentFee::PAYMENT_MODE_UBI,
            \common\models\StudentFee::PAYMENT_MODE_IDBI,
            \common\models\StudentFee::PAYMENT_MODE_HDFC
        ];
        $studentTransaction = \common\models\Transaction::findByStudentId($studentId, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
            'studentFeeId' => $studentFee['id'],
            'inPayStatus' => $payStatus,
            'inBankType' => $bankType
        ]);
        
        if(empty($studentTransaction)){
            return true;
        }
        
        foreach ($studentTransaction as $key => $value) {
            $data = $this->payuObj->checkPayment($value['transaction_id']);
        }
        
        print"<pre>";var_dump($studentTransaction);die;
        
    }

    /**
     * Set payu configuration
     */
    private function _setPayuConfig() {
        $mode = Yii::$app->params['payu.enabled.payment.gateway'];
        $payuParams = Yii::$app->params['payu'];
        $this->payuObj = new \components\PayuMoney($payuParams);
    }

    /**
     * Set icici configuration
     */
    private function _setIciciConfig() {
        $mode = Yii::$app->params['icici.enabled.payment.gateway'];
        $iciciParams = Yii::$app->params['icici'];
        $this->iciciObj = new \components\Icici($iciciParams);
    }

}
