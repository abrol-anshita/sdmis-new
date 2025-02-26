<?php

namespace frontend\controllers\payment;

use common\models\LogTransaction;
use Yii;
use components\exceptions\AppException;
use common\models\StudentFee;
use yii\helpers\ArrayHelper;

/**
 * Description of CcavenueController
 *
 * @author Ashish Rawat
 */
class CcavenueController extends BasePaymentController
{

    protected $integration = \frontend\controllers\payment\BasePaymentController::GATEWAY_CCAVENUE;

    public function beforeAction($action)
    {
        $this->paymentMethod = Yii::$app->request->post('paymentMethod');
        $this->postParams = Yii::$app->request->post();
        if (!empty(Yii::$app->session['eserviceParams'])) {
            $this->paymentMethod = Yii::$app->session['eserviceParams']['payment_method'];
        }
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

    public function actionShortFee()
    {
        $this->appModule = StudentFee::MODULE_SHORT_FEE;
        return parent::actionRequest();
    }

    public function actionOndemand()
    {
        $this->appModule = StudentFee::MODULE_ONDEMAND_BOOK;
        return parent::actionRequest();
    }

    public function actionEservice()
    {
        $this->appModule = StudentFee::MODULE_E_SERVICES;
        return parent::actionRequest();
    }

    public function actionResultCorrection()
    {
        $this->appModule = StudentFee::MODULE_RESULT_CORRECTION;
        return parent::actionRequest();
    }

    public function actionPublicExam()
    {
        $this->appModule = StudentFee::MODULE_EXAM_FEE;
        return parent::actionRequest();
    }

    public function actionRecheck()
    {
        $this->appModule = StudentFee::MODULE_RECHECK_FEE;
        return parent::actionRequest();
    }

    public function actionTma()
    {
        $this->appModule = StudentFee::MODULE_TMA_FEE;
        return parent::actionRequest();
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
        if (empty($postParams['encResp'])) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        $decryptedResponse = $this->processCCAvenueEncResponse($postParams['encResp']);
        $orderStatus = $decryptedResponse['order_status'];
        if ($orderStatus == self::CCAVENUE_SUCCESS) {
            $decryptedResponse['status'] = \common\models\Transaction::PAYMENT_SUCCESS;
            return parent::actionSuccess($decryptedResponse);
        } elseif ($orderStatus == self::CCAVENUE_ABORTED) {
            // if aborted 
            // then also keeping it in Failure
            $decryptedResponse['status'] = \common\models\Transaction::PAYMENT_FAILURE;
            return parent::actionFailed($decryptedResponse);
            return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
        } else {
            $decryptedResponse['status'] = \common\models\Transaction::PAYMENT_FAILURE;
            return parent::actionFailed($decryptedResponse);
        }
    }
}
