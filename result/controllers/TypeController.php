<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

use Yii;
use common\models\ResultType;
use common\models\search\ResultTypeSearch;

/**
 * Description of TypeController
 *
 * @author Pawan
 */
class TypeController extends AdminController
{

    protected $adminLayout = true;

    public function actionIndex()
    {
        $searchModel = new ResultTypeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new \common\models\ResultType;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Result type has been created successfully');
                return $this->redirect(\yii\helpers\Url::toRoute(['index']));
            }
            else {
                $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->errors));
            }
        }

        return $this->render('create', [
                    'model' => $model
        ]);
    }

    public function actionUpdate($guid)
    {
        $model = $this->findByModal($guid);
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Result type has been updated successfully');
                return $this->redirect(\yii\helpers\Url::toRoute(['index']));
            }
            else {
                $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->errors));
            }
        }

        return $this->render('create', [
                    'model' => $model
        ]);
    }

    public function actionDelete($guid)
    {
        $model = $this->findByModal($guid);
        try {

            $model->is_deleted = \common\models\caching\ModelCache::IS_DELETED_YES;
            $model->save(true, ['is_deleted']);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException("Result type has been deleted successfully.");
        }

        return $this->redirect(\yii\helpers\Url::toRoute(['type/index']));
    }

    protected function findByModal($guid)
    {
        $model = \common\models\ResultType::findByGuid($guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === null) {
            throw new \components\exceptions\AppException("Oops! No Result type found.");
        }
        return $model;
    }

}
