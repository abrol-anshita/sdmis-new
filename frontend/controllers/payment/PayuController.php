<?php

namespace frontend\controllers\payment;

use Yii;
use components\exceptions\AppException;

/**
 * Description of PayuController
 *
 * @author Pawan Kumar
 */
class PayuController extends BasePaymentController
{

    protected $integration = 'payu';

    public function beforeAction($action)
    {
        $this->paymentMethod = Yii::$app->request->post('paymentMethod');
        $this->postParams = Yii::$app->request->post();
        if (empty($this->paymentMethod) && \yii\helpers\ArrayHelper::isIn($action->id, ['registration', 'recheck', 're-appear', 'tma'])) {
            throw new AppException('Please select a payment gateway to pay online.');
        }
        return parent::beforeAction($action);
    }

    public function actionRegistration()
    {
        $this->appModule = \common\models\StudentFee::MODULE_REGISTRATION;
        return parent::actionRequest();
    }
    
    public function actionShortFee()
    {
        $this->appModule = \common\models\StudentFee::MODULE_SHORT_FEE;
        return parent::actionRequest();
    }
    
    public function actionOndemand()
    {
        $this->appModule = \common\models\StudentFee::MODULE_ONDEMAND_BOOK;
        return parent::actionRequest();
    }
    
    public function actionEservice()
    {
        $this->appModule = \common\models\StudentFee::MODULE_E_SERVICES;
        return parent::actionRequest();
    }

    public function actionRecheck()
    {
        $this->appModule = \common\models\StudentFee::MODULE_RECHECK_FEE;
        return parent::actionRequest();
    }

    public function actionTma()
    {
        $this->appModule = \common\models\StudentFee::MODULE_TMA_FEE;
        return parent::actionRequest();
    }

    public function actionSuccess($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        return parent::actionSuccess($postParams);
    }
    
    public function actionFailed($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        return parent::actionFailed($postParams);
    }

}
