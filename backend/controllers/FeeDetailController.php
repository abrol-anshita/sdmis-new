<?php

namespace backend\controllers;

use Yii;
use common\models\FeeDetail;
use common\models\search\FeeDetailSearch;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * FeeDetailController implements the CRUD actions for FeeDetail model.
 */
class FeeDetailController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::FEE_DETAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    /**
     * Lists all FeeDetail models.
     * @return mixed
     */
    public function actionIndex($feeId)
    {
        if (!Yii::$app->user->can(AuthItem::FEE_DETAIL_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new FeeDetailSearch();
        $searchModel->fee_id = $feeId;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $fee = \common\models\Fee::findById($feeId);
        $model = new FeeDetail;
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'feeId' => $feeId,
            'model' => $model,
            'fee' => $fee
        ]);
    }
    
    public function actionSave($feeId = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::FEE_DETAIL_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($feeId == NULL) {
            throw new \yii\web\HttpException("Invalid Fee ID!");
        }        
        $model = new FeeDetail;
        $model->created_by = Yii::$app->user->id;
        $model->modified_by = Yii::$app->user->id;
        $model->fee_id = $feeId;
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Fee Detail saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['fee-detail/index', 'feeId' => $feeId]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            return $this->redirect(\yii\helpers\Url::toRoute(['fee-detail/index', 'feeId' => $feeId]));
        }
    }
    
    public function actionUpdate($id = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::FEE_DETAIL_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($id == NULL) {
            throw new \yii\web\HttpException("Invalid ID!");
        }
        
        $model = FeeDetail::findById($id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Fee Detail!");
        }
        $model->modified_by = Yii::$app->user->id;
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Fee Detail saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['fee-detail/index', 'feeId' => $model->fee_id]));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            return $this->render('save', ['model' => $model]);
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        if (!Yii::$app->user->can(AuthItem::FEE_DETAIL_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = FeeDetail::findById($id, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Fee Detail!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Fee Detail deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['fee-detail/index', 'feeId' => $model->fee_id]));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($id)
    {
        if (!Yii::$app->user->can(AuthItem::FEE_DETAIL_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = FeeDetail::findById($id, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Fee Detail!");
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
