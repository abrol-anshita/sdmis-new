<?php

namespace frontend\controllers\payment;

use common\models\LogTransaction;
use Yii;
use components\exceptions\AppException;
use common\models\StudentFee;
use yii\helpers\ArrayHelper;

/**
 * Description of PayuController
 *
 * @author Jasbeer Singh
 */
class SabPaisaController extends BasePaymentController
{

    protected $integration = 'sab-paisa';

    public function beforeAction($action)
    {
        $this->paymentMethod = Yii::$app->request->post('paymentMethod');
        $this->postParams = Yii::$app->request->post();
        if (!empty(Yii::$app->session['eserviceParams'])) {
            $this->paymentMethod = Yii::$app->session['eserviceParams']['payment_method'];
        } else {
            $this->paymentMethod = StudentFee::PAYMENT_MODE_BOI;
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

    public function actionCallback($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        // print_r($postParams);die;
        if (empty($postParams) || !is_array($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }

        // echo '<pre>'; print_r($postParams); die;

        $subPaisaObj = new \components\SabPaisa(['paymentMethod' => StudentFee::PAYMENT_MODE_BOI]);
        $decrResponse = $subPaisaObj->decrypt($subPaisaObj->authKey, $subPaisaObj->authIV, $postParams['encResponse']);
        // echo '<pre>'; print_r($decrResponse);
        // $respArr = explode("&", $decrResponse);
        parse_str($decrResponse, $respArr);
        // print_r($respArr);
        // die;
        $transactionId = 1;
        if (\Yii::$app->session->has($this->sessionKey)) {
            $sessionTransaction = \Yii::$app->session->get($this->sessionKey);
            $transactionId = $sessionTransaction['transactionId'];
        }
        LogTransaction::savePgResponse(LogTransaction::TYPE_TRANSACTION, $transactionId, '', $respArr);


        if (isset($respArr['statusCode']) && $respArr['status'] == \common\models\Transaction::BOI_STATUS_SUCCESS && isset($respArr['statusCode']) && $respArr['statusCode'] == \common\models\Transaction::BOI_STATUS_SUCCESS_CODE) {
            return parent::actionSuccess($respArr);    
        }
        
        return parent::actionFailed($respArr);
    }  
}
