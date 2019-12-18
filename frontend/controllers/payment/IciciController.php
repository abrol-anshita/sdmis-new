<?php
namespace frontend\controllers\payment;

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
    
    public function actionResponse($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        print"<pre>";print_r($postParams);die;
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
        }
        
        return parent::actionSuccess($postParams);
    }
    
//    public function actionFailed($postParams = null)
//    {
//        $postParams = Yii::$app->request->post();
//        if (empty($postParams)) {
//            throw new AppException("Oops! We are unable to process this payment due to invalid response from payment gateway.");
//        }
//        
//        return parent::actionFailed($postParams);
//    }
}
