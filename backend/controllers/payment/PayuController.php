<?php

namespace backend\controllers\payment;

use common\models\LogTransaction;
use Yii;
use components\exceptions\AppException;
use common\models\StudentFee;
use yii\helpers\ArrayHelper;
/**
 * Description of PayuController
 *
 * @author Nitish
 */
class PayuController extends BasePaymentController
{

    protected $integration = 'payu';

    public function beforeAction($action)
    {
        $this->paymentMethod = Yii::$app->request->post('paymentMethod');
        $this->postParams = Yii::$app->request->post();
        $this->students = !empty($this->postParams['students']) ? explode(',', $this->postParams['students']) : NULL;
        $this->studentFeeIds = !empty($this->postParams['studentFeeIds']) ? explode(',', $this->postParams['studentFeeIds']) : NULL;
        
        if (empty($this->paymentMethod) && \yii\helpers\ArrayHelper::isIn($action->id, ['bulk-payment'])) {
            throw new AppException('Before payment please select a payment method.');
        }
        if (empty($this->postParams['students']) && \yii\helpers\ArrayHelper::isIn($action->id, ['bulk-payment'])) {
            throw new AppException('Students can\'t be empty.');
        }
        return parent::beforeAction($action);
    }

    public function actionBulkPayment()
    {
        $this->appModule = StudentFee::BULK_PAYMENT;
        return parent::actionRequest();
    }

    public function actionBulkPaymentExamFee() {
        $this->appModule = StudentFee::BULK_PAYMENT_EXAM_FEE;
        return parent::actionRequest();
    }

    public function actionSuccess($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        $transactionId = 1;
        if (\Yii::$app->session->has($this->sessionKey)) {
            $sessionTransaction = \Yii::$app->session->get($this->sessionKey);
            $transactionId = $sessionTransaction['transactionId'];
        }
        LogTransaction::savePgResponse(LogTransaction::TYPE_BULK_TRANSACTION, $transactionId, '', $postParams);
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        return parent::actionSuccess($postParams);
    }
    
    public function actionFailed($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        $transactionId = 1;
        if (\Yii::$app->session->has($this->sessionKey)) {
            $sessionTransaction = \Yii::$app->session->get($this->sessionKey);
            $transactionId = $sessionTransaction['transactionId'];
        }
        LogTransaction::savePgResponse(LogTransaction::TYPE_BULK_TRANSACTION, $transactionId, '', $postParams);
        // print_r($postParams);die;
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        return parent::actionFailed($postParams);
    }

}
