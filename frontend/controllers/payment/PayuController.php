<?php

namespace frontend\controllers\payment;

use Yii;

/**
 * Description of PayuController
 *
 * @author Pawan Kumar
 */
class PayuController extends BasePaymentController
{

    public function beforeAction($action)
    {
        $this->integration = 'payu';
        return parent::beforeAction($action);
    }

    public function actionAdmission()
    {
        $this->module = \common\models\StudentFee::MODULE_REGISTRATION;
        return parent::actionRequest();
    }

    public function actionRecheck()
    {
        $this->module = \common\models\StudentFee::MODULE_RECHECK_FEE;
        return parent::actionRequest();
    }

    public function actionReAppear()
    {
        $this->module = \common\models\StudentFee::MODULE_RE_APPEAR;
        return parent::actionRequest();
    }

    public function actionTma()
    {
        $this->module = \common\models\StudentFee::MODULE_TMA_FEE;
        return parent::actionRequest();
    }
    
    //public function action

}
