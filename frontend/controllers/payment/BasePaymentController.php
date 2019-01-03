<?php

namespace frontend\controllers\payment;

use Yii;
use common\models\Transaction;

/**
 * Description of BasePaymentController
 *
 * @author Pawan Kumar
 */
class BasePaymentController extends frontend\controllers\AppController
{

    protected $payu = false;
    protected $csc = false;
    protected $icici = false;
    
    private $payuObj;
    private $cscObj;
    
    const PAYMENT_TYPE_ADMISSION = 1;
    const PAYMENT_TYPE_SHORT_FEE = 2;
    const PAYMENT_TYPE_EXAM_FEE = 3;
    
    private $sessionKey = '_payment';

    public function actionRequest()
    {
        $transactionModel = new Transaction;
        $orderId = $this->payuObj->createTransactionId();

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
        $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu-success'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-success', Yii::$app->params['httpProtocol']]);
        $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu-failed'; //Yii::$app->urlManager->createAbsoluteUrl(['/payment/payu-failed', Yii::$app->params['httpProtocol']]);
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


        return $this->renderPartial('payu-redirect', [
                    'action' => Yii::$app->params['payu']['url'] . '/_payment',
                    'paramList' => $requestedParams
        ]);
    }

    public function actionResponse()
    {
        
    }
    
    protected function __initTransaction($studentModel, $module, $params = [])
    {
        if ($this->payu) {

            $transactionModel = new Transaction;
            $orderId = $this->payuObj->createTransactionId();

            $requestedParams = [
                'key' => $this->payuObj->merchantKey,
                'txnid' => $orderId,
                'amount' => $params['amount'],
                'productinfo' => $module,
                'firstname' => $studentModel->name,
                'udf1' => $studentModel->stream_code,
                'udf2' => $studentModel->course_code,
                'udf3' => $studentModel->father_name
            ];

            $hash = $this->payuObj->hashSalt($requestedParams);
            $requestedParams['hash'] = $hash;
            $requestedParams['surl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/success';
            $requestedParams['furl'] = Yii::$app->params['rootHttpPath'] . '/payment/payu/failed';
            
            // Create Order In Table while generate transaction
            $transactionData = [
                'transaction_id' => $orderId,
                'type' => $params['paymentMethod'],
                'student_fees_id' => $studentFeesId,
                'student_id' => $studentModel->id,
                'status' => \common\models\Transaction::TYPE_STATUS_FOR_CREATED,
                'amount' => $params['amount'],
                'requested_data' => \yii\helpers\Json::encode($requestedParams)
            ];

            $transactionId = $transactionModel->createTransaction($transactionData);
            if (!$transactionId) {
                throw new \components\exceptions\AppException("Sorry, While processing payment has been raise error. Please try again.");
            }
            
            $this->clearTransaction();
            $this->setTransaction([
                'transactionId' => $transactionId
            ]);
        }
    }

    protected function _validateAdmission($studentId)
    {
        $studentFees = \common\models\StudentFee::getStudentFees($this->studentId);
        $postParams = Yii::$app->request->post();
            
        if(empty($studentFees) || empty($studentFees['totalFees'])){
            throw new AppException("Sorry, Student fee details doesn't exist or deleted. Please contact with administrator.");
        }
            
        if (empty($postParams['paymentMethod'])) {
            throw new AppException('Before payment please select a payment method.');
        }
            
        if($this->_studentModel->stream_code < Stream::STREAM_3CODE){
            \common\models\StudentStudyCenter::checkStudyCenterSeats($this->studentId, $this->_studentModel->stream_code, $this->_studentModel->block_code);
        }
            
        if($this->_studentModel->stream_code >= Stream::STREAM_3CODE){
            \common\models\ExamOnDemand::checkStudentExamSubjects($this->studentId);
        }
            
        if(empty($this->_studentModel->regional_code)){
            throw new AppException('Oops!! Regional Center can\'t be blank, kindly fill the form correctly');
        }
            
        if ($this->_studentModel->stream_code < Stream::STREAM_3CODE && $this->_studentModel->is_nepia !== Student::IS_NEPIA_YES) {
            \common\models\StudentStudyCenter::checkStudyCenterData();
        }

        if ($this->_studentModel->stream_code == Stream::STREAM_2CODE) {
            throw new AppException('Sorry, Payment for stream 2 is now closed.');
        }
    }

    private function __initPaymentClient($paymentMethod)
    {
        if ($this->payu) {
            $this->_setPayuConfig($paymentMethod);
        }
        else if ($this->csc) {
            $this->_setCscConfig($paymentMethod);
        }
    }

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

}
