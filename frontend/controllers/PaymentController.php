<?php

namespace frontend\controllers;

use Yii;

/**
 * Description of PaymentController
 *
 * @author Ravi
 */
class PaymentController extends HomeController
{

    private $payuObj;
    private $iciciObj;
    private $studentId = 0;
    private $_studentModel = NULL;

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        $this->enableCsrfValidation = FALSE;
        $this->studentId = Yii::$app->student->identity->id;
        $this->_studentModel = Yii::$app->student->identity;
        return $parentAction;
    }
    
    /**
     * Performs payu process
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuPayment()
    {
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        
        if(Yii::$app->request->isPost){
            $studentFees = \common\models\StudentFee::getStudentFees();
            $postParams = Yii::$app->request->post();
            
            if(empty($studentFees) || empty($studentFees['totalFees'])){
                throw new \components\exceptions\AppException('Fee not found');
            }
            
            if (empty($postParams['paymentMethod'])) {
                throw new \components\exceptions\AppException('Please select a payment method !!');
            }
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            
            if($this->_studentModel->stream_code < \common\models\Stream::STREAM_3CODE){
                \common\models\StudentStudyCenter::checkStudyCenterSeats($this->studentId);
            }
            if($this->_studentModel->stream_code >= \common\models\Stream::STREAM_3CODE){
                \common\models\ExamOnDemand::checkStudentExamSubjects($this->studentId);
            }
            if ($this->_studentModel->stream_code < \common\models\Stream::STREAM_3CODE) {
                if($this->_studentModel->is_nepia != 1){
                    \common\models\StudentStudyCenter::checkStudyCenterData();
                }
            }
            
            if ($this->_studentModel->stream_code == \common\models\Stream::STREAM_2CODE) {
                throw new \components\exceptions\AppException('Payment for stream 2 is now closed !!');
            }
            
            $transactionModel = new \common\models\Transaction;
            $orderId = $transactionModel->createTransactionId('PU');

            $fees = $studentFees['totalFees'];
            $studentFeesId = $studentFees['id'];
            if (empty($fees)) {
                throw new \components\exceptions\AppException("Oops! No fees found");
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_REGISTRATION,
                'firstname' => $this->_studentModel->name,
                'email' => $this->_studentModel->email,
    //            'udf1' => $postParams['udf1'],
    //            'udf2' => $postParams['udf2'],
    //            'udf3' => $postParams['udf3'],
    //            'udf4' => $postParams['udf4'],
    //            'udf5' => $postParams['udf5'],
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['phone'] = $this->_studentModel->mobile_no;
            $requestedParams['surl'] = Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-success']); //$this->payuObj->surl; //$postParams['surl'];
            $requestedParams['furl'] = Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed']); //$this->payuObj->furl; //$postParams['furl'];
    //        $requestedParams['service_provider'] = $postParams['service_provider'];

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

            // save into transaction log
            (new \common\models\TransactionLog)->saveRequestedData($transactionId, $requestedParams);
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
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        
        if(Yii::$app->request->isPost){
            $shortFee = \common\models\StudentFee::findByStudentId($this->studentId, [
                'module' => \common\models\StudentFee::MODULE_SHORT_FEE,
                'payStatus' => 0
            ]);
            $postParams = Yii::$app->request->post();
            
            if(empty($shortFee) || empty($shortFee['total_fee'])){
                throw new \components\exceptions\AppException('Fee not found');
            }
            
            if (empty($postParams['paymentMethod'])) {
                throw new \components\exceptions\AppException('Please select a payment method !!');
            }
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            
            $transactionModel = new \common\models\Transaction;
            $orderId = $transactionModel->createTransactionId('PU');

            $fees = $shortFee['total_fee'];
            $studentFeesId = $shortFee['id'];
            if (empty($fees)) {
                throw new \components\exceptions\AppException("Oops! No fees found", 404);
            }

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $fees,
                'productinfo' => \common\models\StudentFee::MODULE_SHORT_FEE,
                'firstname' => $this->_studentModel->name,
                'email' => $this->_studentModel->email,
    //            'udf1' => $postParams['udf1'],
    //            'udf2' => $postParams['udf2'],
    //            'udf3' => $postParams['udf3'],
    //            'udf4' => $postParams['udf4'],
    //            'udf5' => $postParams['udf5'],
            ];
            
            $hash = $this->payuObj->hashSalt($requestedParams);

            $requestedParams['hash'] = $hash;
            $requestedParams['phone'] = $this->_studentModel->mobile_no;
            $requestedParams['surl'] = Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-short-fee-success']);// $this->payuObj->surlShortFee; //$postParams['surl'];
            $requestedParams['furl'] = Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-short-fee-failed']);//$this->payuObj->furlShortFee; //$postParams['furl'];
    //        $requestedParams['service_provider'] = $postParams['service_provider'];
    //        print"<pre>";print_r($requestedParams);die;
            //Create Order In Table while generate transaction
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

            // save into transaction log
            (new \common\models\TransactionLog)->saveRequestedData($transactionId, $requestedParams);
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
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();

            if (!isset($subjectCode) || empty($subjectCode)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            
            $feeParams['onDemand'] = \common\models\Subject::IS_ON_DEMAND_YES;
            $reAppearFee = \common\models\StudentFee::calculateReAppearStudentFees($subjectCode, $feeParams);

            if(empty($reAppearFee) || empty($reAppearFee['total_fee'])){
                throw new \components\exceptions\AppException('No Fee found !!', 404);
            }
            
            if (empty($postParams['paymentMethod'])) {
                throw new \components\exceptions\AppException('Please select a payment method !!');
            }
            
            $this->_setPayuConfig($postParams['paymentMethod']);
            
            $transactionModel = new \common\models\Transaction;
            $orderId = $transactionModel->createTransactionId('PU');

            $fees = $reAppearFee['total_fee'];
            $studentFeesId = $reAppearFee['id'];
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
            $requestedParams['surl'] = Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-reappear-fee-success']);//$this->payuObj->surlReAppearFee; //$postParams['surl'];
            $requestedParams['furl'] = Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-reappear-fee-failed']);//$this->payuObj->furlReAppearFee; //$postParams['furl'];
    //        $requestedParams['service_provider'] = $postParams['service_provider'];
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

            // save into transaction log
            (new \common\models\TransactionLog)->saveRequestedData($transactionId, $requestedParams);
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
            if ($params['status'] == 'success' && $result) {
                $studentModel = \common\models\Student::findById(Yii::$app->student->identity->id, [
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                $studentModel->pay_status = 1;
                $studentModel->save();

                $studentFeesModel = \common\models\StudentFee::findById($transactionModel->student_fees_id, [
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if (!empty($studentFeesModel) && $studentModel->pay_status == \common\models\Student::PAY_STATUS_PAID) {
                    $studentFeesModel->status = 1;
                    $studentFeesModel->save();
                }

                if ($studentModel->pay_status == \common\models\Student::PAY_STATUS_PAID) {
                    // save into transaction log
                    $transactionLogModel = new \common\models\base\TransactionLog;
                    $transactionLogModel->isNewRecord = TRUE;
                    $transactionLogModel->transaction_id = $transactionId;
                    $transactionLogModel->request_type = 'RESPONSE';
                    $transactionLogModel->log = \yii\helpers\Json::encode($params);
                    $transactionLogModel->save();

                    if (Yii::$app->student->identity->stream_code < 3) {
                        \common\models\StudyCenterSeat::calculateSeats($studentModel->study_center_id);
                        \common\models\Student::generateReferenceNumber(Yii::$app->student->identity->id);
                        \common\models\Student::sendPaymentSuccessEmail(Yii::$app->student->identity->id);
                    }
                    else {
                        \common\models\ExamOnDemand::calculateSeats(Yii::$app->student->identity->id);
                        \common\models\Student::sendPaymentSuccessEmail(Yii::$app->student->identity->id);
                        if (Yii::$app->student->identity->existing_learner == 1) {
                            $studentModel->application_status = \common\models\Student::APPLICATION_STATUS_APPROVED;
                            $res = $studentModel->save();
                        }
                        else {
                            \common\models\Student::generateReferenceNumber(Yii::$app->student->identity->id);
                        }
                    }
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
     * Handles Payu Success Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPayuShortFeeSuccess()
    {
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
            if ($params['status'] == 'success' && $result) {
                $studentFeesModel = \common\models\StudentFee::findById($transactionModel->student_fees_id, [
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if (!empty($studentFeesModel)) {
                    $studentFeesModel->status = 1;
                    $studentFeesModel->save();
                }
            }
            
            // Save Payment response parameter in transaction log table
            (new \common\models\TransactionLog)->saveResponseData($transactionId, $params);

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
            if ($params['status'] == 'success' && $result) {

                $studentFeesModel = \common\models\StudentFee::findById($transactionModel->student_fees_id, [
                            'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if (!empty($studentFeesModel)) {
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
            (new \common\models\TransactionLog)->saveResponseData($transactionId, $params);

            $transaction->commit();
            $session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');

            \common\models\Student::sendPaymentSuccessEmail(Yii::$app->student->identity->id);
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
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
    public function actionPayuFailed()
    {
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
            (new \common\models\TransactionLog)->saveResponseData($transactionId, $params);
            
            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
        }
        catch (Exception $ex) {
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
            (new \common\models\TransactionLog)->saveResponseData($transactionId, $params);
        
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
    public function actionPayuReappearFeeFailed()
    {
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
            (new \common\models\TransactionLog)->saveResponseData($transactionId, $params);

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($payuSessionKey);
            $session->remove(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_RE_APPEAR . '-data');
        }
        catch (Exception $ex) {
            $transaction->rollBack();
            $session->remove($payuSessionKey);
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
    public function actionIciciPayment()
    {
//        print"<pre>";print_r($this->iciciObj);die;
        if (Yii::$app->student->isGuest) {
            throw new \components\exceptions\AppException("Oops! you are not allowed to perform this action");
        }
        $transactionModel = new \common\models\Transaction;
        $orderId = $transactionModel->createTransactionId('IC');

        $fees = Yii::$app->session->get(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_REGISTRATION);
        $studentFeesId = Yii::$app->session->get(Yii::$app->student->identity->id . '-' . 'studentFeeId');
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
            (new \common\models\Transaction)->saveRequestedData($transactionId, $postParams);

            $transaction->commit();
        }
        catch (Exception $ex) {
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

    public function actionIciciResponse()
    {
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
            (new \common\models\TransactionLog)->saveResponseData($transactionId, $postParams);

            $transaction->commit();
            Yii::$app->session->setFlash($message['type'], $message['message']);
            $session->remove($iciciSessionKey);
            Yii::$app->session->remove(Yii::$app->student->identity->id . '-' . \common\models\StudentFee::MODULE_REGISTRATION);
            Yii::$app->session->remove(Yii::$app->student->identity->id . '-' . 'studentFeeId');
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            $session->remove($iciciSessionKey);
            throw new \components\exceptions\AppException("Oops! During payment gateway raise error. Please find below error :<br/><br/>" . $ex->getMessage());
        }

        return $this->render('thank-you', ['transactionId' => $transactionId]);
    }

    /**
     * Set payu configuration
     */
    private function _setPayuConfig($paymentMethod)
    {
        $this->payuObj = new \components\PayuMoney(['paymentMethod' => $paymentMethod]);
    }

    /**
     * Set icici configuration
     */
    private function _setIciciConfig()
    {
        $iciciParams = Yii::$app->params['icici'];
        $this->iciciObj = new \components\Icici($iciciParams);
    }

}
