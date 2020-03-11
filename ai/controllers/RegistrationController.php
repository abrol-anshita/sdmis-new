<?php

namespace ai\controllers;

use Yii;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;
use common\models\caching\ModelCache;
use ai\models\form\RegistrationForm;

/**
 * Description of HomeController
 *
 * @author Amit Handa
 */
class RegistrationController extends AppController
{

    private $centerRegistrationId = 0;
    private $_centerRegistrationModel = NULL;

    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => [
                    ''
                ]
            ],
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'only' => ['basic-details', 'review', 'payment'],
                'rules' => [
                    [
                        'actions' => ['basic-details'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['basic-details', 'review', 'payment'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }

    public function beforeAction($action)
    {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->user->isGuest) {
            $this->centerRegistrationId = Yii::$app->user->identity->id;
            $this->_centerRegistrationModel = Yii::$app->user->identity;
        }

        if (Yii::$app->user->isGuest && in_array($action->id, ['other-details', 'society-details', 'bank-details', 'upload-document', 'review', 'payment'])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action without login ', 403);
        }

        return $parentAction;
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * step-1
     * @param type $category
     * @param type $type
     * @return type
     */
    public function actionBasicDetails($category = NULL, $type = NULL)
    {
        $model = new RegistrationForm;

        if ($this->centerRegistrationId) {
            $model->loadDetails();
        }

        $model->scenario = RegistrationForm::SCENARIO_BASIC_DETAILS;
        $model->category = !empty($model->category) ? $model->category : $category;
        $model->special_category = !empty($model->special_category) ? $model->special_category : $type;

        if (Yii::$app->request->isPost) {

            $post = Yii::$app->request->post();
            unset($post['RegistrationForm']['email']);
            unset($post['RegistrationForm']['mobile_no']);
            unset($post['RegistrationForm']['email_verified']);
            unset($post['RegistrationForm']['mobile_verified']);

            $model->form_step = ($model->form_step < RegistrationForm::FORM_STEP_1) ? RegistrationForm::FORM_STEP_1 : $model->form_step;
            $model->load($post);
            if ($model->load($post) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Basic details saved successfully!');
                return $this->redirect(['other-details']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('accreditation-form', [
                    'model' => $model
        ]);
    }

    /**
     * step-2
     * @return type
     */
    public function actionOtherDetails()
    {
        $model = new RegistrationForm;
        $model->loadDetails();

        $model->scenario = RegistrationForm::SCENARIO_OTHER_DETAILS;
        if (Yii::$app->request->isPost) {

            $model->form_step = ($model->form_step < RegistrationForm::FORM_STEP_2) ? RegistrationForm::FORM_STEP_2 : $model->form_step;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Other details saved successfully!');
                return $this->redirect(['society-details']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('accreditation-form', [
                    'model' => $model
        ]);
    }

    /**
     * step-3
     * @return type
     */
    public function actionSocietyDetails()
    {
        $model = new RegistrationForm;
        $model->loadDetails();

        // select scenario
        $model->scenario = RegistrationForm::SCENARIO_SOCIETY_DETAILS;

        //post data
        if (Yii::$app->request->isPost) {

            $model->form_step = ($model->form_step < RegistrationForm::FORM_STEP_3) ? RegistrationForm::FORM_STEP_3 : $model->form_step;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Society details saved successfully!');
                return $this->redirect(['bank-details']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('accreditation-form', [
                    'model' => $model
        ]);
    }

    /**
     * step-4
     * @return type
     */
    public function actionBankDetails()
    {
        $model = new RegistrationForm;
        $model->loadDetails();

        // select scenario
        $model->scenario = RegistrationForm::SCENARIO_BANK_DETAILS;

        // check post data
        if (Yii::$app->request->isPost) {

            $model->form_step = ($model->form_step < RegistrationForm::FORM_STEP_4) ? RegistrationForm::FORM_STEP_4 : $model->form_step;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Bank details saved successfully!');
                return $this->redirect(['upload-document']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('accreditation-form', [
                    'model' => $model
        ]);
    }

    /**
     * step-5
     * @return type
     */
    public function actionUploadDocument()
    {
        $model = new RegistrationForm;
        $model->loadDetails();

        // select scenario
        $model->scenario = RegistrationForm::SCENARIO_UPLOAD_DOCUMENT;

        // check post data
        if (Yii::$app->request->isPost) {

            $model->form_step = ($model->form_step < RegistrationForm::FORM_STEP_5) ? RegistrationForm::FORM_STEP_5 : $model->form_step;
            $model->save(TRUE, ['form_step']);
            $this->setSuccessMessage('Upload Document saved successfully!');
            return $this->redirect(['review']);
        }

        return $this->render('accreditation-form', [
                    'model' => $model
        ]);
    }

    /**
     * step-6
     * @return type
     */
    public function actionReview()
    {
        $model = new RegistrationForm;
        $model->loadDetails();

        // ceheck post data
        if (Yii::$app->request->isPost) {

            $post = Yii::$app->request->post();
            unset($post['RegistrationForm']['email']);
            unset($post['RegistrationForm']['mobile_no']);
            unset($post['RegistrationForm']['email_verified']);
            unset($post['RegistrationForm']['mobile_verified']);

            $model->form_step = ($model->form_step < RegistrationForm::FORM_STEP_6) ? RegistrationForm::FORM_STEP_6 : $model->form_step;
            if ($model->load($post) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Center registration saved successfully!');
                return $this->redirect(['payment']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('accreditation-form', [
                    'model' => $model
        ]);
    }

    /**
     * payment process
     * @return type
     */
    public function actionPayment()
    {
        $model = CenterRegistration::findById(Yii::$app->user->identity->id, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $calculateFees = \common\models\OtherFee::calculateAccreditationRegistrationFees();
        return $this->render('payment', [
                    'model' => $model,
                    'calculateFees' => $calculateFees
        ]);
    }

    /**
     * Change Password
     * @param type $guid
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionChangePassword($guid)
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new \ai\models\form\UpdatePasswordForm($guid);
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->resetPassword()) {
                Yii::$app->session->setFlash('success', 'Password has been changed successfully.');
                return $this->redirect(['view', 'guid' => $guid]);
            }
            else {
                Yii::$app->session->setFlash('error', \yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('change_password', [
                    'model' => $model,
                    'guid' => $guid
        ]);
    }

    /**
     * view data
     * @param type $guid
     * @return type
     */
    public function actionPrintForm($guid)
    {
        $model = $this->__validateModel(['guid' => $guid], TRUE);
        return $this->renderAjax('@common/views/ai/receipt/_print-form', ['model' => $model]);
    }

    /**
     * get model
     * @param type $params
     * @param type $isObject
     * @return type
     * @throws \components\exceptions\AppException
     */
    private function __validateModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = \common\models\CenterRegistration::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }

}
