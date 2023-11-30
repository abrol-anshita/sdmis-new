<?php

namespace backend\controllers;

use Yii;
use common\models\Board;
use common\models\caching\ModelCache;
use common\models\AuthItem;

/**
 * Description of BoardController
 *
 * @author Azam
 */
class BoardController extends AdminController
{
    public function beforeAction($action)
    {
        if(!Yii::$app->user->hasModulePermission(AuthItem::BOARD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if(!Yii::$app->user->can(AuthItem::BOARD_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\BoardSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if(!Yii::$app->user->can(AuthItem::BOARD_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($guid !== NULL) {
            $model = $this->findByModel($guid);
            $model->modified_by = Yii::$app->user->id;
        }
        else {
            $model = new Board;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Board saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['board/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if(!Yii::$app->user->can(AuthItem::BOARD_DELETE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
            
        try {
            $model = $this->findByModel($guid);
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Board deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['board/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if(!Yii::$app->user->can(AuthItem::BOARD_EDIT)) {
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
        $model = Board::findByGuid($guid, [
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \components\exceptions\AppException("Oops! You are trying to access board doesn't exist or deleted.");
        }
        return $model;
    }

}
