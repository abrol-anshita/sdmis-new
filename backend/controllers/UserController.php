<?php
namespace backend\controllers;

use Yii;
use common\models\User;
use common\models\caching\ModelCache;
use common\models\Permission;
use common\models\AuthItem;
use components\Security;
/**
 * Description of UserController
 *
 * @author Pawan Kumar
 */
class UserController extends AdminController
{
    public function beforeAction($action)
    {      
        if (!in_array($action->id, ['reset-subject-expert-password','reset-study-center-password', 'profile','reset-password'])  && !Yii::$app->user->hasModulePermission(Permission::USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\UserSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->hasModulePermission(Permission::USER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\UserForm;
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('User has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['user/index']));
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
       
        $model = new \backend\models\UserForm;
        $model->setScenario(\backend\models\UserForm::SCENARIO_USER_UPDATE);

        // Bind User Role Also
        if($userModel->role_id == \common\models\Role::ROLE_COORDINATOR){
            $params = [
            'selectCols' => ['regional_code'],
                'resultCount' => ModelCache::RETURN_ALL
            ];
            $userConnectionModel = \common\models\UserConnection::findByUserId($userModel->id, $params);
            if(!empty($userConnectionModel)){
                $regionalCenter = \yii\helpers\ArrayHelper::getColumn($userConnectionModel, 'regional_code');
            }
            $model->co_ordinator_rc = $regionalCenter;
        }else{
            $params = [
            'selectCols' => ['regional_code', 'exam_center_code', 'public_exam_center_code', 'study_center_id', 'stream'],
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ];
            $userConnectionModel = \common\models\UserConnection::findByUserId($userModel->id, $params);
            if($userConnectionModel !== NULL) {
                $model->attributes = $userConnectionModel->attributes;
                $model->stream = explode(',', $userConnectionModel->stream);
            }
        }
        
        $model->attributes = $userModel->attributes;

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('User has been updated successfully.');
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
        
        $model = new \backend\models\UserForm;
        $model->setScenario(\backend\models\UserForm::SCENARIO_CHANGE_PASSWORD);
        $userModel = $this->findByModel($guid);
        if (Yii::$app->request->isPost) {
            
            $postParams = Yii::$app->request->post();            
            $postParams['UserForm']['password'] = Security::cryptoAesDecrypt($postParams['UserForm']['password'], Yii::$app->params['hashKey']);
            $postParams['UserForm']['verifypassword'] = Security::cryptoAesDecrypt($postParams['UserForm']['verifypassword'], Yii::$app->params['hashKey']);           
            if ($model->load($postParams) && $model->resetPassword($guid)) {
                Yii::$app->session->setFlash('success', 'User Password has been changed successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['user/index']));
            }else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));               
            }
        }
        return $this->render('_change-password', ['model' => $model]);
    }
    public function actionProfile()
    {
        $userModel = $this->findByModel(Yii::$app->user->identity->guid);

        $model = new \backend\models\UserForm;
        $model->attributes = $userModel->attributes;
        $model->setScenario(\backend\models\UserForm::SCENARIO_USER_UPDATE);
        if (Yii::$app->request->isPost) {
            $postParams['UserForm']['password'] = Security::cryptoAesDecrypt($postParams['UserForm']['password'], Yii::$app->params['hashKey']);
            $postParams['UserForm']['verifypassword'] = Security::cryptoAesDecrypt($postParams['UserForm']['verifypassword'], Yii::$app->params['hashKey']);

            if ($model->load($postParams) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('User has been updated successfully.');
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
            $this->setSuccessMessage(Yii::t('app', 'success.delete', ['title' => 'User']));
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

            $status = ($model->status == User::STATUS_ACTIVE) ? User::STATUS_INACTIVE : User::STATUS_ACTIVE;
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
                $this->setSuccessMessage(Yii::t('app', 'success.update', ['title' => 'User permission']));
                return $this->redirect(\yii\helpers\Url::toRoute(['user/edit', 'guid' => $model->guid, 'tab' => 'permission']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->redirect(\yii\helpers\Url::toRoute(['user/index']));
    }
    
    public function findByModel($guid)
    {
        $model = User::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access user doesn't exists or deleted.");
        }
        return $model;
    }
    
    public function actionResetStudyCenterPassword()
    {
        if (!Yii::$app->user->can(AuthItem::RESET_STUDY_CENTER_PASSWORD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\ResetStudyCenterPassword();
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            //print_r($postParams);die;
            if (!empty($postParams['ResetStudyCenterPassword']['new_password'])) {
                //print_r($postParams['ResetStudyCenterPassword']['password']);die;
                $postParams['ResetStudyCenterPassword']['new_password'] = Security::cryptoAesDecrypt($postParams['ResetStudyCenterPassword']['new_password'], Yii::$app->params['hashKey']);
                $postParams['ResetStudyCenterPassword']['confirm_new_password'] = Security::cryptoAesDecrypt($postParams['ResetStudyCenterPassword']['confirm_new_password'], Yii::$app->params['hashKey']);
            }
            
            if ($model->load($postParams) && $model->validate() && $model->save()) {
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
        if((Yii::$app->user->hasSubAdminRole()) && ($user->role_id == \common\models\Role::ROLE_SUBADMIN || $user->role_id == \common\models\Role::ROLE_SUPERADMIN)){
            throw new \components\exceptions\AppException("Sorry, you are not allowed to auto login into other Sub-Admin/Admin.");
        }
        Yii::$app->user->login($user, 3600 * 24 * 30);
        return $this->redirect(\Yii::$app->homeUrl);
    }

    public function actionResetSubjectExpertPassword($guid)
    {
        if (!Yii::$app->user->can(AuthItem::RESET_SUBJECT_EXPERT_PASSWORD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $user = $this->findByModel($guid);
        if(empty($user)){
            throw new \components\exceptions\AppException("Sorry, You are trying to access Subject Expert doesn't exists or deleted.");
        }
        
        
        $model = new \backend\models\ResetSubjectExpertPassword();
        $model->user_id = $user->id;

        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            //print_r($postParams);die;
            if (!empty($postParams['UserForm']['new_password'])) {
                $postParams['UserForm']['new_password'] = Security::cryptoAesDecrypt($postParams['UserForm']['new_password'], Yii::$app->params['hashKey']);
                $postParams['UserForm']['confirm_new_password'] = Security::cryptoAesDecrypt($postParams['UserForm']['confirm_new_password'], Yii::$app->params['hashKey']);
            }
            
            if ($model->load($postParams) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Subject Expert password updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['home/index']));
            }
            else {
               $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('/subject-expert/_change-password', [
            'model' => $model,
        ]);
    }

    //Reset password for subject expert process commented for time being as change password option given

    // public function actionResetPassword()
    // {
    //     $postData = Yii::$app->request->post();

    //     if (empty($postData['guid'])) {
    //         throw new \components\exceptions\AppException('Missing Required Parameters.');
    //     }
    //     try{
    //        $resetPassword = $this->generateRandomPasswordAndSendEmail($postData);
    //     }
    //     catch (\Exception $ex) {
    //         throw new  \components\exceptions\AppException("Some issue occured while reseting password.");
    //     }
    //     if($resetPassword){
    //         return \components\Helper::outputJsonResponse(
    //         [
    //             'success' => 1,
    //             'message' => 'New Password sent successfully to the Registered Email of the Subject Expert '
    //         ]);
    //     }
        
    // }

    // private function generateRandomPasswordAndSendEmail($params = [])
    // {
    //     //Send Random Password in email
    //     if (!empty($params['guid'])) {
    //         $model = $this->findByModel($params['guid']);

    //         $randomPasswordModel = User::generateRandomPassword($model['email']);
            
    //         return Yii::$app->email->resetSubjectExpertPasswordEmail($model['email'], $model['username'], $randomPasswordModel['password']);
    //     }
    //     return false;
    // }

    //Reset password for subject expert process commented for time being as change password option given
    
}
