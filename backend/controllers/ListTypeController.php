<?php

namespace backend\controllers;

use Yii;
use common\models\ListType;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of ListTypeController
 *
 * @author Pawan Kumar
 */
class ListTypeController extends AdminController
{
    
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::LISTTYPE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::LISTTYPE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\ListTypeSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can(AuthItem::LISTTYPE_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\ListTypeForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('List type has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['list-type/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionEdit($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LISTTYPE_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $listModel = $this->findByModel($guid);
        $model = new \backend\models\ListTypeForm;
        $model->attributes = $listModel->attributes;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('List type has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['list-type/index']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LISTTYPE_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->findByModel($guid);
            $model->is_deleted = ListType::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('List type has been deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['list-type/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::LISTTYPE_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->findByModel($guid);
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    private function findByModel($guid)
    {
        $model = ListType::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access list doesn't exist or deleted.");
        }
        return $model;
    }

}
