<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\Regional;
use common\models\caching\ModelCache;

/**
 * Description of RegionalController
 *
 * @author Pawan Kumar
 */
class RegionalController extends AdminController
{

    public function actionIndex()
    {
        $searchModel = new \common\models\search\RegionalSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        $model = new \frontend\modules\admin\models\RegionalForm;
        $model->setScenario(\frontend\modules\admin\models\RegionalForm::SCENARIO_INSERT);
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Regional center has been added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['regional/center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionEdit($guid)
    {
        $regionalModel = $this->findByModel($guid);
        $model = new \frontend\modules\admin\models\RegionalForm;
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
        try {
            
            $model = $this->findByModel($guid);
            $model->delete();

            $this->setSuccessMessage('Regional center has been deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['regional/index']));
        }
        catch (\Exception $ex) {
            throw new \yii\web\HttpException($ex->getMessage());
        }
    }

    public function actionStatus($guid)
    {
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

    public function findByModel($guid)
    {
        $model = Regional::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access Regional center doesn't exists or deleted.");
        }
        return $model;
    }

}
