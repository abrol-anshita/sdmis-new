<?php

namespace frontend\controllers;

use common\models\caching\ModelCache;
use common\models\SubjectExpert;
use frontend\models\SubjectExpertForm;
use Yii;
use yii\web\UploadedFile;

class SubjectExpertController extends AppController
{
    private $userId;
    private $userGuid;
    private $subjectExpertId = 0;
    private $subjectExpertGuid;
    private $step = 0;
    private $_subjectExpertModel = null;
    private $_userModel = null;
    private $applicationStatus = 0;

    public function behaviors()
    {
        $controllerBehaviors = [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'only' => ['basic-details'],
                'rules' => [
                    [
                        'actions' => ['basic-details'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['basic-details'],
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
        // echo '<pre>';print_r(Yii::$app->user->identity);die;
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->user->isGuest) {
            $this->userId = Yii::$app->user->id;
            $this->userGuid = Yii::$app->user->identity->guid;
            $this->_subjectExpertModel = SubjectExpert::findByUserId($this->userId, [
                'resultCount' => ModelCache::RETURN_ONE,
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            ]);
            $this->subjectExpertId = $this->_subjectExpertModel->id;
            $this->subjectExpertGuid = $this->_subjectExpertModel->guid;
            $this->step = $this->_subjectExpertModel->form_step;
            $this->_userModel = Yii::$app->user->identity;
            $this->applicationStatus = $this->_subjectExpertModel->application_status;
            if ($this->step == 3 && $action->id !== "review" && $action->id !== "thank-you") {
                // Yii::$app->response->redirect('/subject-expert/review', 301)->send();
                // exit;
            }
        }

        return $parentAction;
    }

    public function actionDashboard()
    {
        // $this->sendMessage();
        return $this->render('dashboard');
    }

    public function actionCheckSubjectExpertData()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['email']) || empty($postData['mobile'])) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            $aiRecord = \common\models\SubjectExpert::findByUsername($postData['email']);
            $mobileCount = \common\models\SubjectExpert::findByMobile($postData['mobile'], [
                'countOnly' => 1,
                'resultCount' => 'all',
            ]);
            $data = [];
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            if (!empty($aiRecord)) {
                $data = [
                    'existEmail' => 1,
                    'mobileCount' => $mobileCount,
                ];
                return $data;
            }
            return $data = [
                'existEmail' => 0,
                'mobileCount' => $mobileCount,
            ];
        }
    }

    /**
     * ai basic detail save
     * @return type
     * @throws \components\exceptions\AppException
     */

    public function actionAddSubjectExpert()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData)) {
                throw new \components\exceptions\AppException('Invalid Args !!');
            }
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            $result = SubjectExpert::registerSubjectExpert($postData);
            if ($result == 0) {
                return [
                    'status' => $result,
                    'message' => 'Something Went wrong while saving the data',
                ];
            }
            if ($result == 1) {
                return [
                    'status' => $result,
                    'message' => 'This email is already registered. Please register by using a different email address',
                ];
            }
            if ($result == 2) {
                $this->setSuccessMessage('Login details sent to your registered email. Add others details now');
                return [
                    'status' => $result,
                    'message' => '',
                ];
            }

        }
    }

    public function actionBasicDetails()
    {
        $model = new SubjectExpertForm;
        $model->setScenario(SubjectExpertForm::SCENARIO_BASIC_DETAILS);
        if (!empty($this->subjectExpertId)) {
            $model->id = $this->subjectExpertId;
            $model->guid = $this->subjectExpertGuid;
            $model->loadSubjectExpertDetail();
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
            unset($post['SubjectExpertForm']['email']);
            unset($post['SubjectExpertForm']['mobileno_office']);
            unset($post['SubjectExpertForm']['email_verified']);
            unset($post['SubjectExpertForm']['mobile_verified']);

            $model->form_step = ($model->form_step < SubjectExpertForm::FORM_STEP_1) ? SubjectExpertForm::FORM_STEP_1 : $model->form_step;
            if ($model->load($post) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Basic details saved successfully!');
                return $this->redirect(['other-details']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('subject-expert-form', [
            'model' => $model,
        ]);

    }

    public function actionOtherDetails()
    {
        if ($this->step < SubjectExpertForm::FORM_STEP_1) {
            return $this->redirect(\yii\helpers\Url::toRoute(['basic-details']));
        }

        $model = new SubjectExpertForm();
        $model->setScenario(SubjectExpertForm::SCENARIO_OTHER_DETAILS);
        $model->id = $this->subjectExpertId;
        $model->guid = $this->subjectExpertGuid;
        $model->loadSubjectExpertDetail();
        if (Yii::$app->request->isPost) {
            $model->form_step = ($model->form_step < SubjectExpertForm::FORM_STEP_2) ? SubjectExpertForm::FORM_STEP_2 : $model->form_step;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Other details saved successfully!');
                return $this->redirect(['upload-document']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));

        }

        return $this->render('subject-expert-form', [
            'model' => $model,
        ]);
    }

    public function actionUploadDocument()
    {
        if ($this->step < SubjectExpertForm::FORM_STEP_2) {
            return $this->redirect(\yii\helpers\Url::toRoute(['other-details']));
        }

        $model = new SubjectExpertForm();
        $model->setScenario(SubjectExpertForm::SCENARIO_UPLOAD_DOCUMENT);
        $model->loadSubjectExpertDetail();
        if (Yii::$app->request->isPost) {
            $model->form_step = ($model->form_step < SubjectExpertForm::FORM_STEP_3) ? SubjectExpertForm::FORM_STEP_3 : $model->form_step;
            $model->guid = $this->subjectExpertGuid;
            $model->profile_media = UploadedFile::getInstance($model, 'profile_media');
            $model->aadhaar_media = UploadedFile::getInstance($model, 'aadhaar_media');
            $model->document_media = UploadedFile::getInstance($model, 'document_media');
            $model->employment_media = UploadedFile::getInstance($model, 'employment_media');

            if ($model->validate() && $model->save() && $model->uploadDocuments($this->subjectExpertId)) {
                return $this->redirect(\yii\helpers\Url::toRoute(['review']));
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));

        }

        return $this->render('subject-expert-form', [
            'model' => $model,
        ]);

    }

    public function actionLogout() {
        Yii::$app->user->logout();
        return $this->redirect(\yii\helpers\Url::toRoute(['/']));
    }

    public function actionReview()
    {
        if ($this->step < SubjectExpertForm::FORM_STEP_3) {
            return $this->redirect(\yii\helpers\Url::toRoute(['upload-document']));
        }

        $model = new SubjectExpertForm();
        $model->setScenario(SubjectExpertForm::SCENARIO_UPLOAD_DOCUMENT);
        $model->loadSubjectExpertDetail();
        // print_r(Yii::$app->request->post());die;
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            // print_r($postData);die;
            if (!empty($postData['accept'])) {
                $subjectExpertModel = SubjectExpert::findById($this->subjectExpertId, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if (!empty($subjectExpertModel)) {
                    $subjectExpertModel->form_step = SubjectExpertForm::FORM_STEP_4;
                    $subjectExpertModel->application_no = $subjectExpertModel->createApplicationNo();
                    $subjectExpertModel->saveSubjectExpertYear();
                    if ($subjectExpertModel->save()) {
                        return $this->redirect(\yii\helpers\Url::toRoute(['thank-you']));
                    } else {
                        $this->setErrorMessage(\components\Helper::convertModelErrorsToString($subjectExpertModel->getErrors()));
                    }

                }
                $this->setErrorMessage("Invalid Submision !");
            }
            $this->setErrorMessage("Please accept the form");

        }

        return $this->render('subject-expert-form', [
            'model' => $model,
        ]);
    }

    public function actionThankYou()
    {
        return $this->render('thank-you');
    }
}
