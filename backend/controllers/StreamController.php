<?php

namespace backend\controllers;

use Yii;
use common\models\Stream;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of StreamController
 *
 * @author Azam
 */
class StreamController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STREAM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::STREAM_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\StreamSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::STREAM_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $model = new Stream;
        $model->created_by = Yii::$app->user->id;
        if ($guid !== NULL) {
            $model = $this->findByModel($guid);
        }
        $model->modified_by = Yii::$app->user->id;

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Stream saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['stream/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STREAM_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = Stream::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid Stream!");
        }

        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            if($model->save(TRUE, ['is_deleted', 'modified_by'])){
                $this->setSuccessMessage('Stream deleted successfully.');
            } else {
                $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
            return $this->redirect(\yii\helpers\Url::toRoute(['stream/index']));
        } catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(AuthItem::STREAM_EDIT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = Stream::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);

            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Stream!");
            }

            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            if($model->save(TRUE, ['is_active'])){
                return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
            }

            return \components\Helper::outputJsonResponse(['success' => 0, 'status' => $status]);
        } catch (\Exception $ex) {
            throw new \yii\web\HttpException("Invalid request.");
        }
    }

    private function findByModel($guid)
    {
        $model = Stream::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Invalid Stream!");
        }
        return $model;
    }
}
