<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\Block;
use common\models\search\BlockSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use common\models\caching\ModelCache;
use common\models\Permission;

/**
 * BlockController implements the CRUD actions for Block model.
 */
class BlockController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->can(Permission::BLOCK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return parent::beforeAction($action);
    }

    /**
     * Lists all Block models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new BlockSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    public function actionSave($guid = NULL)
    {
        if (!Yii::$app->user->can(Permission::ADD_BLOCK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if($guid !== NULL) {
            $model = Block::findByGuid($guid, [
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
            ]);
            
            if ($model === NULL) {
                throw new \yii\web\HttpException("Invalid Academic Year!");
            }
            $model->modified_by = Yii::$app->user->id;
            $code = $model->code;
        }
        else {
            $model = new Block;
            $model->created_by = Yii::$app->user->id;
            $model->modified_by = Yii::$app->user->id;
        }        
        
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            if($guid !== NULL) {
                $postParms['Block']['code'] = $code;
            }
            if ($model->load($postParms) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Block saved successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['block/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        return $this->render('save', ['model' => $model]);
    }

    public function actionDelete($guid)
    {
        if (!Yii::$app->user->can(Permission::DELETE_BLOCK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = Block::findByGuid($guid, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if ($model === NULL) {
            throw new \yii\web\HttpException("Invalid board!");
        }
            
        try {
            $model->is_deleted = ModelCache::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

            $this->setSuccessMessage('Block deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['block/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
        if (!Yii::$app->user->can(Permission::EDIT_BLOCK)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = Block::findByGuid($guid, [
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
