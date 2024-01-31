<?php

namespace backend\controllers;

use Yii;
use common\models\Fee;
use common\models\search\FeesSearch;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * FeesController implements the CRUD actions for Fees model.
 */
class FeesController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::FEES)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    /**
     * Lists all Fees models.
     * @return mixed
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::FEES_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new FeesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::FEES_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($guid !== NULL) {
            $model = Fee::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Fees!");
            }
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new Fee;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Fee saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['fees/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::FEES_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = Fee::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Fees!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Fees deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['fees/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::FEES_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = Fee::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Fees!");
            }
            
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException("Invalid request.");
        }
    }
}
