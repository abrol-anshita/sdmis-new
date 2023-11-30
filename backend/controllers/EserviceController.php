<?php

namespace backend\controllers;

use Yii;
use common\models\Eservice;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of EserviceController
 *
 * @author Anshita Abrol
 */
class EserviceController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::ESERVICE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::ESERVICE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\EserviceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::ESERVICE_CREATE_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!empty($guid)) {
            $model = $this->findByModel($guid);
        }
        else {
            $model = new Eservice;
            $model->created_by = Yii::$app->user->id;
        }

        if (Yii::$app->request->isPost) {
            $model->modified_by = Yii::$app->user->id;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Eservice saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['eservice/index']));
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
            $this->setSuccessMessage('Eservice has been deleted successfully.');
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Sorry, You trying to delete eservice raise error -" . $ex->getMessage());
        }
        
        return $this->redirect(\yii\helpers\Url::toRoute(['eservice/index']));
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

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Sorry, You trying to update status raise error -" . $ex->getMessage());
        }
    }

    protected function findByModel($guid)
    {
        $model = Eservice::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You trying to access e-service doesn't exist or deleted.");
        }
        return $model;
    }

}
