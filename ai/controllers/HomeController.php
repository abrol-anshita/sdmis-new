<?php

namespace ai\controllers;

use Yii;
use yii\bootstrap\ActiveForm;

/**
 * Description of HomeController
 *
 * @author Amit Handa
 */
class HomeController extends \yii\web\Controller
{

    private $centerRegistrationId = 0;
    private $_centerRegistrationModel = NULL;

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'width' => 150,
                'height' => 70,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->user->isGuest) {
            $this->centerRegistrationId = Yii::$app->user->identity->id;
            $this->_centerRegistrationModel = Yii::$app->user->identity;
        }
        return $parentAction;
    }

    public function actionIndex()
    {
        return $this->render('index');
    }
    
    public function actionCheckRegistrationStatus()
    {
        $model = new \ai\models\form\CheckStatus();
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->validate() &&
                $model->validateForm()) {

            $params = [];
            $centreData = [];
            
            if ($model->application_no) {
                $params['applicationNo'] = $model->application_no;
            }

            $centreModel = \common\models\CenterRegistration::findByKeys($params);

            if (empty($centreModel)) {
                throw new \components\exceptions\AppException('No centre found with the given details !!', 404);
            }

            $centreData['applicationStatus'] = \common\models\CenterRegistrationActivity::getApplicationStatusByRegistrationId($centreModel['id']);

            $transaction = \common\models\OtherTransaction::getAllSuccessfulTransaction($centreModel['id']);

            return $this->render('partials/_application-status', [
                        'centreData' => $centreData,
                        'centreModel' => $centreModel,
                        'transaction' => $transaction
            ]);
        }
        
        return $this->render('check-registration-status', [
            'model' => $model
        ]);
    }

    public function actionDashboard()
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        
        $model = \common\models\CenterRegistration::findById($this->centerRegistrationId, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        return $this->render('dashboard', [
            'model' => $model
        ]);
    }

    public function actionNewHome()
    {
        return $this->render('new-home');
    }

    public function actionAccreditationForm()
    {
        $model = new \ai\models\form\RegistrationForm;
        return $this->render('accreditation-form', [
                    'model' => $model
        ]);
    }

    public function actionPaymentHistory()
    {
        $paymentDetails = \common\models\OtherTransaction::getAllSuccessfulTransaction($this->_centerRegistrationModel->id);
        return $this->render('payment-history', [
                    'paymentDetails' => $paymentDetails,
                    'centerRegistrationModel' => $this->_centerRegistrationModel
        ]);
    }

    public function actionPaymentReceipt($transactionId)
    {
        $transactionId = Yii::$app->security->validateData($transactionId, Yii::$app->params['hashKey']);
        if (!$transactionId) {
            throw new \components\exceptions\AppException('Invalid payment details');
        }

        $paymentDetails = \common\models\OtherTransaction::findById($transactionId, [
                    'selectCols' => ['other_transaction.*', 'other_fee.module'],
                    'joinOtherFee' => 'leftJoin'
        ]);
        if (empty($paymentDetails)) {
            throw new \components\exceptions\AppException('No paid data found !!');
        }
        $responseMode = json_decode($paymentDetails['response'], true);
        if (!empty($responseMode['mode'])) {
            $paymentDetails['payment_mode'] = \common\models\OtherTransaction::getPaymentModeName($responseMode['mode']);
        }
        else {
            $paymentDetails['payment_mode'] = $paymentDetails['type'];
        }
        return $this->renderPartial('payment-receipt', [
                    'paymentDetails' => $paymentDetails,
                    'centerRegistrationModel' => $this->_centerRegistrationModel
        ]);
    }

}