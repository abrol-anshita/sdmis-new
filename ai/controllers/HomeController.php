<?php

namespace ai\controllers;

use Yii;
use yii\bootstrap\ActiveForm;

/**
 * Description of HomeController
 *
 * @author Pawan Kumar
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
            $studentData = [];
            if ($model->email) {
                $params['emailId'] = $model->email;
            }
            if ($model->enrollment_no) {
                $params['enrollmentNumber'] = $model->enrollment_no;
            }

            $studentModel = \common\models\Student::findByKeys($params);

            if (empty($studentModel)) {
                throw new \components\exceptions\AppException('No student found with the given details !!', 404);
            }

            $studentData['applicationStatus'] = \common\models\Student::getApplicationStatusNameById($studentModel);
            $studentData['applicationRcComment'] = $studentModel['application_status'] == 0 ? 'Verification is in process' : '';
            $studentData['documentComments'] = \common\models\StudentDocument::getStudentDocumentComment($studentModel['id']);
            $studentData['comments'] = \common\models\Notification::getStudentOtherComments($studentModel['id']);
            $subjects = \common\models\StudentSubject::getStudentSubject($studentModel['id'], [
                        'notToc' => 1
            ]);

            $studentStudyCentes = \common\models\StudentStudyCenter::getSelectedCenters($studentModel['id']);
            $studentExamCentes = \common\models\ExamOnDemand::getSelectedCenters($studentModel['id']);
            $studentPreviousSubjects = \common\models\StudentPreviousSubject::findByStudentId($studentModel['id'], [
                        'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ]);
            $studentTransaction = \common\models\Transaction::getAllSuccessfulTransaction($studentModel['id']);

            return $this->render('partials/_application-status', [
                        'studentData' => $studentData,
                        'studentModel' => $studentModel,
                        'subjects' => $subjects,
                        'studentStudyCentes' => $studentStudyCentes,
                        'studentExamCentes' => $studentExamCentes,
                        'studentPreviousSubjects' => $studentPreviousSubjects,
                        'studentTransaction' => $studentTransaction
            ]);
        }
        return $this->render('check-registration-status');
    }

    public function actionRegistrationDetail()
    {
        return $this->render('registration-detail');
    }

    public function actionDashboard()
    {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        return $this->render('dashboard');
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
