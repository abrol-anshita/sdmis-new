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
        $this->paymentMethod = StudentFee::PAYMENT_MODE_CSC_WALLET; //Yii::$app->request->post('paymentMethod');
        $this->postParams = Yii::$app->request->post();
        if(!empty($this->postParams) && !empty($this->postParams['appModule'])){
            $this->appModule = $this->postParams['appModule'];
        }
        if (empty($this->paymentMethod) && ArrayHelper::isIn($action->id, ['connect', 'connect-response','registration', 'short-fee', 'ondemand', 'eservice', 'public-exam', 'recheck', 'tma'])) {
            throw new AppException('Please select a payment gateway to pay online.');
        }
        return parent::beforeAction($action);
    }
    
    public function actionRequest($csc = NULL)
    {
        $appModule = Yii::$app->session->get($this->studentId . 'appModule');
        if(empty($appModule)){
            $this->setErrorMessage('Invalid module name at request!');
            return $this->redirect(['/home/dashboard']);
        }
        
        $this->appModule = $appModule;
        $this->paymentMethod = \common\models\StudentFee::PAYMENT_MODE_CSC_WALLET;
        $this->postParams = Yii::$app->session->get($this->studentId . '-csc-details');
        return parent::actionRequest($csc);
    }
    
    /**
     * Login to CSC Client
     * @return type
     */
    public function actionConnect()
    {
        if(Yii::$app->student->isGuest){
            return $this->redirect(['/auth/login']);
        }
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
    public function actionSuccess($postParams = null)
    {
        return parent::actionCscSuccess();
    }
    
    
    /**
     * Handles csc Failed Response
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionFailed($postParams = null)
    {
        $postParams = Yii::$app->request->post();
        
        if (empty($postParams)) {
            throw new AppException("Oops! We are unable to process this payment due to get invalid response from payment gateway.");
        }
        return parent::actionFailed($postParams);
    }
}
