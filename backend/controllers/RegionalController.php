<?php

namespace backend\controllers;

use Yii;
use common\models\Regional;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of RegionalController
 *
 * @author Pawan Kumar
 */
class RegionalController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::REGIONAL_CENTER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::REGIONAL_CENTER_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\RegionalSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->can(AuthItem::ADD_EDIT_REGIONAL_CENTER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\RegionalForm;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Regional center has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['regional/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionEdit($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ADD_EDIT_REGIONAL_CENTER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $regionalModel = $this->findByModel($guid);
        $model = new \backend\models\RegionalForm;
        $model->attributes = $regionalModel->attributes;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Regional has been updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['regional/index']));
            }
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::DELETE_REGIONAL_CENTER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {

            $model = $this->findByModel($guid);
            if($model->delete()){
                $this->setSuccessMessage('Regional center has been deleted successfully.');
            } else {
                $this->setErrorMessage('Opps!Regional center could not be deleted.');
            }
            
            return $this->redirect(\yii\helpers\Url::toRoute(['regional/index']));
        } catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::ADD_EDIT_REGIONAL_CENTER)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = $this->findByModel($guid);
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            if($model->save(TRUE, ['is_active'])){
                return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
            }

            return \components\Helper::outputJsonResponse(['success' => 0, 'status' => $status]);
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function findByModel($guid)
    {
        $model = Regional::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access Regional center doesn't exists or deleted.");
        }
        return $model;
    }
}
