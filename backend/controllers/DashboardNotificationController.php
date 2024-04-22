<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace backend\controllers;

Use Yii;
use common\models\AuthItem;
use common\models\DashboardNotification;
use common\models\search\DashboardNotificationSearch;
use common\models\caching\ModelCache;
use Exception;
use yii\web\UploadedFile;
/**
 * Description of NotificationController
 *
 * @author Jasbeer Singh
 */
class DashboardNotificationController extends \backend\controllers\AdminController
{
    private $regionalCenterCode;
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::DASHBOARD_NOTIFICATION)) {
        //if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if (($userConnection == NULL || empty($userConnection['regional_code']))) {
                // throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCenterCode = $userConnection['regional_code'];
        } elseif(!Yii::$app->user->hasAdminRole()) {
            // throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::DASHBOARD_NOTIFICATION_VIEW)) {
            // throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new DashboardNotificationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($guid)
    {
        if (!Yii::$app->user->can(AuthItem::DASHBOARD_NOTIFICATION_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = DashboardNotification::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        $referenceType = \common\models\DashboardNotification::TYPE_STUDENT;
        $referenceId = Yii::$app->user->id;
        $exists = \common\models\DashboardNotificationLog::find()->where(['notification_id' => $model->id, 'reference_type' => $referenceType, 'reference_id' => $referenceId])->exists();
        if (!$exists) {
            $dashboardNotificationLogModel = new \common\models\DashboardNotificationLog();
            $dashboardNotificationLogModel->notification_id = $model->id;
            $dashboardNotificationLogModel->reference_type = $referenceType;
            $dashboardNotificationLogModel->reference_id = $referenceId;
            $dashboardNotificationLogModel->is_viewed = 1;
            $dashboardNotificationLogModel->save();
        }

        return $this->render('view', [
            'model' => $model
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::DASHBOARD_NOTIFICATION_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        } 
        if($guid !== NULL) {
            $model = DashboardNotification::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }
            $model->loadDetails();
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new DashboardNotification;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $postParms = Yii::$app->request->post();
                $postParms["DashboardNotification"]["start_date"] = date("Y-m-d", strtotime($postParms["DashboardNotification"]["start_date"]));
                $postParms["DashboardNotification"]["end_date"] = date("Y-m-d" , strtotime($postParms["DashboardNotification"]["end_date"]));
                $model->load($postParms);
                $model->file = UploadedFile::getInstance($model, 'file');
                if(!empty($model->file)){
                    $model->media_id = $model->saveMedia();
                }
                // if(empty($model->media_id)){
                //     $this->setSuccessMessage('Media Id can not be blank');
                // }
                if ($model->save(false)) {
                    $model->saveNotificationDetails();
                    $this->setSuccessMessage('Dashboard Notification Data saved successfully.');
                    $transaction->commit();
                    return $this->redirect(\yii\helpers\Url::toRoute(['dashboard-notification/index']));
                }
                $transaction->rollBack();
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            } catch (Exception $e) {
                $transaction->rollBack();
            }
            
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::DASHBOARD_NOTIFICATION_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        } 
        $model = DashboardNotification::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Dashboard Notification!");
        }
            
        try {
            $model->delete();
            $this->setSuccessMessage('Dashboard Notification deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['dashboard-notification/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::DASHBOARD_NOTIFICATION_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        } 
        try {
            $model = DashboardNotification::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid details!");
            }
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

}
