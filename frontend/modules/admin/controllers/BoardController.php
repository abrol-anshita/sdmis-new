<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\Board;
use common\models\caching\ModelCache;

/**
 * Description of BoardController
 *
 * @author Azam
 */
class BoardController extends AdminController
{
    public function beforeAction($action)
    {
        if(!Yii::$app->user->hasModulePermission(\common\models\Permission::BOARD)) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new \common\models\search\BoardSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSave($guid = NULL)
    {
        if(!Yii::$app->user->hasModulePermission(\common\models\Permission::ADD_BOARD)) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        if($guid !== NULL) {
            $model = Board::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Board!");
            }
            $model->modified_by = Yii::$app->user->id;
            $code = $model->code;
        }
        else {
            $model = new Board;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if($guid !== NULL) {
                $postParms['Board']['code'] = $code;
            }
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Board saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['board/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if(!Yii::$app->user->hasModulePermission(\common\models\Permission::DELETE_BOARD)) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        $model = Board::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid board!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Board deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['board/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if(!Yii::$app->user->hasModulePermission(\common\models\Permission::EDIT_BOARD)) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }
        try {
            $model = Board::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Board!");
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
