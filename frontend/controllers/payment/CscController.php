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
        if(!empty($this->postParams) && !empty($this->postParams['appModule'])){
            $this->appModule = $this->postParams['appModule'];
        }
        if (empty($this->paymentMethod) && ArrayHelper::isIn($action->id, ['connect', 'connect-response','registration', 'short-fee', 'ondemand', 'eservice', 'public-exam', 'recheck', 'tma'])) {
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
     * Login to CSC Client
     * @return type
     */
    public function actionConnect()
    {
        return parent::actionConnect();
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
        return parent::actionConnectResponse($code, $state);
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
