<?php

namespace frontend\controllers\payment;

use Yii;
use components\exceptions\AppException;
use common\models\StudentFee;
use yii\helpers\ArrayHelper;

/**
 * Description of CscController
 *
 * @author Pawan
 */
class CscController extends BasePaymentController
{
    protected $integration = 'csc';
    
    public function beforeAction($action)
    {
        $this->paymentMethod = Yii::$app->request->post('paymentMethod');
        $this->postParams = Yii::$app->request->post();
        if (empty($this->paymentMethod) && ArrayHelper::isIn($action->id, ['registration', 'short-fee', 'ondemand', 'eservice', 'public-exam', 'recheck', 'tma'])) {
            throw new AppException('Please select a payment gateway to pay online.');
        }
        return parent::beforeAction($action);
    }
    
    public function actionRegistration()
    {
        $this->appModule = StudentFee::MODULE_REGISTRATION;
        return parent::actionRequest();
    }
    
    /**
     * csc connect
     * @return type
     * @throws AppException
     */
    public function actionConnect($subjectCode = NULL)
    {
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
    public function actionConnectResponse($code, $state)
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
    public function actionPayment($csc)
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
    public function actionWalletSuccess()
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
    public function actionWalletFailed()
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
}
