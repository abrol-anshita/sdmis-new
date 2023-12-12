<?php

namespace backend\controllers;

use Yii;
use common\models\EserviceDetail;
use common\models\search\EserviceDetailSearch;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * EserviceDetailController implements the CRUD actions for EserviceDetail model.
 */
class EserviceDetailController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ESERVICE_DETAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    /**
     * Lists all EserviceDetail models.
     * @return mixed
     */
    public function actionIndex($eserviceId)
    {
        if (!Yii::$app->user->can(AuthItem::ESERVICE_DETAIL_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new EserviceDetailSearch();
        $searchModel->eservice_id = $eserviceId;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $eservice = \common\models\Eservice::findById($eserviceId);
        $model = new EserviceDetail;
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'eserviceId' => $eserviceId,
            'model' => $model,
            'fee' => $eservice
        ]);
    }
    
    public function actionSave($eserviceId = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::ESERVICE_CREATE_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($eserviceId == NULL) {
            throw new \yii\web\HttpException("Invalid E-Service ID!");
        }        
        $model = new EserviceDetail;
        $model->created_by = Yii::$app->user->id;
        $model->modified_by = Yii::$app->user->id;
        $model->eservice_id = $eserviceId;
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('E-Service Detail saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice-detail/index', 'eserviceId' => $eserviceId]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            return $this->redirect(\yii\helpers\Url::toRoute(['eservice-detail/index', 'eserviceId' => $eserviceId]));
        }
    }
    
    public function actionUpdate($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ESERVICE_CREATE_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);
        if (Yii::$app->request->isPost) {
            $model->modified_by = Yii::$app->user->id;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('E-Service Detail updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice-detail/index', 'eserviceId' => $model->eservice_id]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ESERVICE_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = $this->findByModel($guid);

        try {
            
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);
            $this->setSuccessMessage('E- Service Detail deleted successfully.');
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        
        return $this->redirect(\yii\helpers\Url::toRoute(['eservice-detail/index', 'eserviceId' => $model->eservice_id]));
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ESERVICE_CREATE_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = $this->findByModel($guid);
        try {
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Sorry You are trying to update status raised error- " . $ex->getMessage());
        }

        return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
    }

    protected function findByModel($guid)
    {
        $model = EserviceDetail::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You trying to access E-Service details doesn't exists or deleted.");
        }
        
        return $model;
    }

}
