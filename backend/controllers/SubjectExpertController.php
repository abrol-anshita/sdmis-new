<?php
namespace backend\controllers;

use backend\models\LoginForm;
use backend\models\SubjectExpertForm;
use Yii;
use common\models\SubjectExpert;
use common\models\caching\ModelCache;
use common\models\Permission;
use yii\web\UploadedFile;
use common\models\AuthItem;
/**
 * Description of SubjectExpertController
 *
 * @author Pawan Kumar
 */
class SubjectExpertController extends AdminController
{
    protected $regionalCenterCode;
    protected $studyCenterId;
    public function beforeAction($action)
    {      
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasStudyCenterRole() && !Yii::$app->user->hasVerifierRole() && !Yii::$app->user->hasMakerRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::SUBJECT_EXPERT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnection == NULL || empty($userConnection['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCenterCode = $userConnection['regional_code'];
        }

        if (Yii::$app->user->hasStudyCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->studyCenterId = $userConnectionModel['study_center_id'];
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\SubjectExpertSearch;
        $searchModel->groupBySubjectExpertId = true; // turning option to group by

        $searchModel->regionalCenterCode = $this->regionalCenterCode;
        $searchModel->studyCenterId = $this->studyCenterId;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate($guid = null)
    {        
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\SubjectExpertForm;
        if ($guid) {            
            // $model->setScenario(SubjectExpertForm::SCENARIO_UPDATE);
        }
        
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->profile_media = UploadedFile::getInstance($model, 'profile_media');
            $model->aadhaar_media = UploadedFile::getInstance($model, 'aadhaar_media');
            $model->document_media = UploadedFile::getInstance($model, 'document_media');
            $model->employment_media = UploadedFile::getInstance($model, 'employment_media');
            try {    
                $model->validate();
                if(!empty($model->profile_media)){
                    $model->profile_media_id = $model->uploadFile($model->profile_media)['orig'];
                }
                if(!empty($model->aadhaar_media)){
                    $model->aadhaar_media_id = $model->uploadFile($model->aadhaar_media)['orig'];
                }
                if(!empty($model->document_media)){
                    $model->document_media_id = $model->uploadFile($model->document_media)['orig'];
                }
                if(!empty($model->employment_media)){
                    $model->employment_media_id = $model->uploadFile($model->employment_media)['orig'];
                }
                // echo "<pre>"; print_r($model); die;
                // $model->validate();
                $model->save($guid);
                return $this->redirect(\yii\helpers\Url::toRoute(['subject-expert/index']));
            }
            catch (\Exception $ex){
                throw new \components\exceptions\AppException("Sorry, Subject Expert cannot be save -" . $ex->getMessage());
            }            
        }
        if ($guid) {
            $subjectExpertModel = $this->findByModel($guid);
            if (!$subjectExpertModel) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid id'));
            }
            // $model->setScenario(SubjectExpertForm::SCENARIO_UPDATE);
            $model->loadSubjectExpertDetail($subjectExpertModel->id);
            // echo '<pre>'; print_r($model);die;
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionBasicDetails($guid = '')
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_BASIC_DETAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new SubjectExpertForm;
        $model->setScenario(SubjectExpertForm::SCENARIO_BASIC_DETAILS);
        if (!empty($guid)) {
            $subjectExpertModel = $this->findByModel($guid);
            if (!$subjectExpertModel) {
                throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid id'));
            }            
            $model->loadSubjectExpertDetail($subjectExpertModel);
        }

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post();
           
            $model->form_step = ($model->form_step < SubjectExpertForm::FORM_STEP_1) ? SubjectExpertForm::FORM_STEP_1 : $model->form_step;
            if ($model->load($post) && $model->validate() && $model->saveBasicDetails($guid)) {
                $this->setSuccessMessage('Basic details saved successfully!');
                return $this->redirect(['other-details', 'guid' => $model->guid]);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('subject-expert-form', [
            'model' => $model,
        ]);

    }

    public function actionOtherDetails($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_OTHER_DETAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $subjectExpertModel = $this->findByModel($guid);
        if (!$subjectExpertModel) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid id'));
        }        

        if ($subjectExpertModel->form_step < SubjectExpertForm::FORM_STEP_1) {
            return $this->redirect(\yii\helpers\Url::toRoute(['basic-details', 'guid' => $guid]));
        }

        $model = new SubjectExpertForm();
        $model->loadSubjectExpertDetail($subjectExpertModel);
        $model->setScenario(SubjectExpertForm::SCENARIO_OTHER_DETAILS);
        if (Yii::$app->request->isPost) {
            // echo '<pre>'; print_r(Yii::$app->request->post()); die;
            $model->form_step = ($model->form_step < SubjectExpertForm::FORM_STEP_2) ? SubjectExpertForm::FORM_STEP_2 : $model->form_step;
            $model->load(Yii::$app->request->post());
            // echo '<pre>'; print_r($model);die; && $model->validate()
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->saveOtherDetails($guid)) {
                $this->setSuccessMessage('Other details saved successfully!');
                return $this->redirect(['upload-document', 'guid' => $guid]);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('subject-expert-form', [
            'model' => $model,
        ]);
    }

    public function actionUploadDocument($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_UPLOAD_DOCUMENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new SubjectExpertForm();
        $model->setScenario(SubjectExpertForm::SCENARIO_UPLOAD_DOCUMENT);
        $subjectExpertModel = $this->findByModel($guid);
        if (!$subjectExpertModel) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid id'));
        }            
        $model->loadSubjectExpertDetail($subjectExpertModel);
        if ($subjectExpertModel->form_step < SubjectExpertForm::FORM_STEP_2) {
            return $this->redirect(\yii\helpers\Url::toRoute(['subject-expert/other-details', 'guid' => $guid]));
        }
        if (Yii::$app->request->isPost) {
            $subjectExpertModel->form_step = ($model->form_step < SubjectExpertForm::FORM_STEP_3) ? SubjectExpertForm::FORM_STEP_3 : $model->form_step;
            $model->profile_media = UploadedFile::getInstance($model, 'profile_media');
            $model->aadhaar_media = UploadedFile::getInstance($model, 'aadhaar_media');
            $model->document_media = UploadedFile::getInstance($model, 'document_media');
            $model->employment_media = UploadedFile::getInstance($model, 'employment_media');

            if ($subjectExpertModel->validate() && $subjectExpertModel->save() && $model->uploadDocuments($model->id)) {
                return $this->redirect(\yii\helpers\Url::toRoute(['review', 'guid' => $guid]));
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));

        }

        return $this->render('subject-expert-form', [
            'model' => $model,
        ]);
    }

    public function actionReview($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_REVIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new SubjectExpertForm();
        $model->setScenario(SubjectExpertForm::SCENARIO_REVIEW);
        $subjectExpertModel = $this->findByModel($guid);
        if (!$subjectExpertModel) {
            throw new \components\exceptions\AppException(Yii::t('app', 'Not a valid id'));
        }
        if ($subjectExpertModel->form_step < SubjectExpertForm::FORM_STEP_3) {
            return $this->redirect(\yii\helpers\Url::toRoute(['subject-expert/upload-document', 'guid' => $guid]));
        }
        $model->loadSubjectExpertDetail($subjectExpertModel);
        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            if (!empty($postData['accept'])) {
                if ($model->form_step < SubjectExpertForm::FORM_STEP_4) {
                    $subjectExpertModel->form_step = SubjectExpertForm::FORM_STEP_4;
                    if (empty($subjectExpertModel->application_no)) {
                        $subjectExpertModel->application_no = $subjectExpertModel->createApplicationNo();
                    }                    
                    $subjectExpertModel->saveSubjectExpertYear();
                    $subjectExpertModel->application_status = SubjectExpert::STATUS_APPROVED;
                    $subjectExpertModel->status = SubjectExpert::STATUS_APPROVED;
                    $userModel = \common\models\User::findById($subjectExpertModel->user_id, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                    $userModel->password = $userModel->mobile;
                    Yii::$app->email->sendSubjectExpertRegistrationSuccessEmail($userModel);
                }
                
                if ($subjectExpertModel->save()) {
                    return $this->redirect(\yii\helpers\Url::toRoute(['index']));
                } else {
                    $this->setErrorMessage(\components\Helper::convertModelErrorsToString($subjectExpertModel->getErrors()));
                }
                $this->setErrorMessage("Invalid Submision !");
            }
            $this->setErrorMessage("Please accept the form");
        }

        return $this->render('view_details', [
            'model' => $subjectExpertModel,
        ]);
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_STATUS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);

        if (!$model) {
            throw new \components\exceptions\AppException("Sorry, you can not deactive self account.");
        }
        try {

            $status = ($model->status == SubjectExpert::STATUS_APPROVED) ? SubjectExpert::STATUS_PENDING : SubjectExpert::STATUS_APPROVED;
            $model->status = $status;
            if ($status == SubjectExpert::STATUS_APPROVED && $model->form_step < SubjectExpertForm::FORM_STEP_4) {
                $model->form_step = SubjectExpertForm::FORM_STEP_4;
                if (empty($model->application_no)) {
                    $model->application_no = $model->createApplicationNo();
                }
            }
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['status', 'modified_by']);
            $returnStatus = !empty($status) ? 1 : 0;
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $returnStatus]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {

            $model = $this->findByModel($guid);
            if ($model->id === Yii::$app->user->id) {
                throw new \components\exceptions\AppException(Yii::t('app', 'self.account.delete'));
            }

            $model->user->is_deleted = ModelCache::IS_DELETED_YES;
            $model->user->modified_by = Yii::$app->user->id;
            $model->user->save(TRUE, ['is_deleted', 'modified_by']);
            
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);
            $this->setSuccessMessage(Yii::t('app', 'success.delete', ['title' => 'SubjectExpert']));
            return $this->redirect(\yii\helpers\Url::toRoute(['subject-expert/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function findByModel($guid)
    {
        $model = SubjectExpert::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        $this->__validateAccess($model);
        return $model;
    }

    private function __validateAccess($model)
    {
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasVerifierRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnection == NULL || empty($userConnection['regional_code']) || $model->regional_code != $userConnection['regional_code']) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }
        if (Yii::$app->user->hasStudyCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['study_center_id']) || $model->study_center_id != $userConnectionModel['study_center_id']) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
        }
    }
    
    public function actionAutoLogin($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_AUTO_LOGIN)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $subjectExpert = $this->findByModel($guid);
        if(empty($user)){
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        (new LoginForm())->loginWithUserModel($subjectExpert->user);
        // Yii::$app->user->login($subjectExpert->user, 3600 * 24 * 30);
        return $this->redirect(\Yii::$app->homeUrl);
    }

    public function actionViewDetails($guid)
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_EXPERT_VIEW_DETAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        
        return $this->render('view_details', [
                    'model' => $model
        ]);
    }
}
