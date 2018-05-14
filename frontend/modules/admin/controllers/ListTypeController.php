<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\ListType;
use common\models\caching\ModelCache;

/**
 * Description of ListTypeController
 *
 * @author Pawan Kumar
 */
class ListTypeController extends AdminController
{

    public function actionIndex()
    {
        $searchModel = new \common\models\search\ListTypeSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);


        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        $model = new \frontend\modules\admin\models\ListTypeForm;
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
        $listTypeModel = ListType::findByGuid($guid);
        if ($listTypeModel === NULL) {
            throw new \yii\web\HttpException("Sorry, Invalid list type.");
        }

        $model = new \frontend\modules\admin\models\ListTypeForm;
        $model->setAttributes($listTypeModel);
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
        $model = ListType::findByGuid($guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \yii\web\HttpException("Sorry, Invalid list type.");
        }
        try {
            $model->is_deleted = ListType::IS_DELETED_YES;
            $model->modified_by = Yii::$app->user->id;
            $model->save(TRUE, ['is_deleted', 'modified_by']);

             $this->setSuccessMessage('List type has been deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['list-type/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }
    
    public function actionStatus($guid)
    {
        try {
            $model = ListType::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            $status = ($model->is_active == ModelCache::IS_ACTIVE_YES) ? ModelCache::IS_ACTIVE_NO : ModelCache::IS_ACTIVE_YES;
            $model->is_active = $status;
            $model->save(TRUE, ['is_active']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Oops! You are trying to access list type doesn't exist or deleted.");
        }
    }
}
