<?php
namespace frontend\controllers\payment;

use common\models\LogTransaction;
use Yii;
use components\exceptions\AppException;
use common\models\StudentFee;
use yii\helpers\ArrayHelper;

/**
 * Description of IciciController
 *
 * @author Pawan Kumar
 */
class IciciController extends BasePaymentController
{
    protected $integration = 'icici';

    public function beforeAction($action)
    {
        $this->paymentMethod = StudentFee::PAYMENT_MODE_ICICI;
        $this->postParams = Yii::$app->request->post();
        if (empty($this->paymentMethod) && ArrayHelper::isIn($action->id, ['registration', 'short-fee', 'ondemand', 'eservice', 'public-exam', 'recheck', 'tma'])) {
            throw new AppException('Please select a payment gateway to pay online.');
        }
        return parent::beforeAction($action);
    }
    
    public function actionRegistration()
    {
        throw new AppException("Invalid Payment Gateway.");
        // $this->appModule = StudentFee::MODULE_REGISTRATION;
        // return parent::actionRequest();
    }
    
    public function actionEservice()
    {
        throw new AppException("Invalid Payment Gateway.");
        // $this->appModule = StudentFee::MODULE_E_SERVICES;
        // return parent::actionRequest();
    }
    
    public function actionResultCorrection()
    {
        throw new AppException("Invalid Payment Gateway.");
        // $this->appModule = StudentFee::MODULE_RESULT_CORRECTION;
        // return parent::actionRequest();
    }
    
    public function actionPublicExam()
    {
        throw new AppException("Invalid Payment Gateway.");
        // $this->appModule = StudentFee::MODULE_EXAM_FEE;
        // return parent::actionRequest();
    }

    public function actionRecheck()
    {
        throw new AppException("Invalid Payment Gateway.");
        // $this->appModule = StudentFee::MODULE_RECHECK_FEE;
        // return parent::actionRequest();
    }
    
    public function actionResponse()
    {
        $postParams = Yii::$app->request->post();
        $transactionId = 1;
        if (\Yii::$app->session->has($this->sessionKey)) {
            $sessionTransaction = \Yii::$app->session->get($this->sessionKey);
            $transactionId = $sessionTransaction['transactionId'];
        }
        LogTransaction::savePgResponse(LogTransaction::TYPE_TRANSACTION, $transactionId, '', $postParams);
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        if($postParams['Response_Code'] == self::ICICI_SUCCESS_CODE){
            $postParams['status'] = self::PAYMENT_SUCCESS;
            return parent::actionSuccess($postParams);
        }else{
            $postParams['status'] = 'failure';
            return parent::actionFailed($postParams);
        }
    }
}
