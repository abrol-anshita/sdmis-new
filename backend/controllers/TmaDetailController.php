<?php

namespace backend\controllers;

use Yii;
use common\models\TmaDetail;
use common\models\AuthItem;
use common\models\caching\ModelCache;
use backend\models\TmaDetailForm;

/**
 * Description of TmaDetailController
 *
 * @author Jaspreet
 */
class TmaDetailController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::TMA_DETAIL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::TMA_DETAIL_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\TmaDetailSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate($id = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::TMA_DETAIL_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = new TmaDetailForm();  
        $model->loadDetails($id);
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->saveDetails($id)) {
                $this->setSuccessMessage('TMA Details saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['tma-detail/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('create', ['model' => $model]);
    }

    public function actionStatus($id)
    {
        if (!Yii::$app->user->can(AuthItem::TMA_DETAIL_STATUS_VERIFY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = TmaDetail::findById($id, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid TMA Detail");
            }
            
            $status = ($model->status == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->status = $status;
            $model->save(TRUE, ['status']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
}
