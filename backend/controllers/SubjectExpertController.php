<?php
namespace backend\controllers;

use Yii;
use common\models\SubjectExpert;
use common\models\caching\ModelCache;
use common\models\Permission;
use yii\web\UploadedFile;
/**
 * Description of SubjectExpertController
 *
 * @author Pawan Kumar
 */
class SubjectExpertController extends AdminController
{
    public function beforeAction($action)
    {      
        if (!in_array($action->id, ['reset-study-center-password', 'profile'])  && !Yii::$app->user->hasModulePermission(Permission::SUBJECT_EXPERT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\SubjectExpertSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->hasModulePermission(Permission::SUBJECT_EXPERT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\SubjectExpertForm;
        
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
                $model->save();
            }
            catch (\Exception $ex){
                throw new \components\exceptions\AppException("Sorry, Subject Expert cannot be save -" . $ex->getMessage());
            }

            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionEdit($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $userModel = $this->findByModel($guid);
       
        $model = new \backend\models\SubjectExpertForm;
        $model->setScenario(\backend\models\SubjectExpertForm::SCENARIO_USER_UPDATE);

        // Bind SubjectExpert Role Also
        if($userModel->role_id == \common\models\Role::ROLE_COORDINATOR){
            $params = [
            'selectCols' => ['regional_code'],
                'resultCount' => ModelCache::RETURN_ALL
            ];
            $userConnectionModel = \common\models\SubjectExpertConnection::findBySubjectExpertId($userModel->id, $params);
            if(!empty($userConnectionModel)){
                $regionalCenter = \yii\helpers\ArrayHelper::getColumn($userConnectionModel, 'regional_code');
            }
            $model->co_ordinator_rc = $regionalCenter;
        }else{
            $params = [
            'selectCols' => ['regional_code', 'exam_center_code', 'public_exam_center_code', 'study_center_id', 'stream'],
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ];
            $userConnectionModel = \common\models\SubjectExpertConnection::findBySubjectExpertId($userModel->id, $params);
            if($userConnectionModel !== NULL) {
                $model->attributes = $userConnectionModel->attributes;
                $model->stream = explode(',', $userConnectionModel->stream);
            }
        }
        
        $model->attributes = $userModel->attributes;

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('SubjectExpert has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['user/index']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }
    
    public function actionChangePassword($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = new \backend\models\SubjectExpertForm;
        $model->setScenario(\backend\models\SubjectExpertForm::SCENARIO_CHANGE_PASSWORD);
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post())) {
                $userModel = $this->findByModel($guid);
                $userModel->setPassword($model->password);
                $userModel->save(true, ['password_hash']);
                $this->setSuccessMessage('SubjectExpert password has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['user/index']));
            }
            else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('_change-password', ['model' => $model]);
    }
    
    public function actionProfile()
    {
        $userModel = $this->findByModel(Yii::$app->user->identity->guid);

        $model = new \backend\models\SubjectExpertForm;
        $model->attributes = $userModel->attributes;
        $model->setScenario(\backend\models\SubjectExpertForm::SCENARIO_USER_UPDATE);
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('SubjectExpert has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['user/profile']));
            }
            else {
               $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('create', ['model' => $model, 'profile' => TRUE]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {

            $model = $this->findByModel($guid);
            if ($model->id === Yii::$app->user->id) {
                throw new \components\exceptions\AppException(Yii::t('app', 'self.account.delete'));
            }
            
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);
            $this->setSuccessMessage(Yii::t('app', 'success.delete', ['title' => 'SubjectExpert']));
            return $this->redirect(\yii\helpers\Url::toRoute(['user/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->hasModulePermission(Permission::USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);

        if ($model->id === Yii::$app->user->id) {
            throw new \components\exceptions\AppException("Sorry, you can not deactive self account.");
        }
        try {

            $status = ($model->status == SubjectExpert::STATUS_ACTIVE) ? SubjectExpert::STATUS_INACTIVE : SubjectExpert::STATUS_ACTIVE;
            $model->status = $status;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['status', 'modified_by']);
            $returnStatus = !empty($status) ? 1 : 0;
            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $returnStatus]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionPermission()
    {
        if (!Yii::$app->user->hasModulePermission(Permission::PERMISSION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\PermissionForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage(Yii::t('app', 'success.update', ['title' => 'SubjectExpert permission']));
                return $this->redirect(\yii\helpers\Url::toRoute(['user/edit', 'guid' => $model->guid, 'tab' => 'permission']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->redirect(\yii\helpers\Url::toRoute(['user/index']));
    }
    
    public function findByModel($guid)
    {
        $model = SubjectExpert::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        return $model;
    }
    
    public function actionResetStudyCenterPassword()
    {
        $model = new \backend\models\ResetStudyCenterPassword();
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('AI password been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['home/index']));
            }
            else {
               $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('partials/_ai_password_reset_form', [
            'model' => $model
        ]);
    }
    
    public function actionAutoLogin($guid)
    {
        $user = $this->findByModel($guid);
        if(empty($user)){
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        Yii::$app->user->login($user, 3600 * 24 * 30);
        return $this->redirect(\Yii::$app->homeUrl);
    }

    public function actionViewDetails($guid)
    {
        $model = $this->findByModel($guid);
        
        return $this->render('view_details', [
                    'model' => $model
        ]);
    }
}
