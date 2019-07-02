<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

use Yii;

/**
 * Description of ConfigurationController
 *
 * @author Pawan Kumar
 */
class ConfigurationController extends AdminController
{

    protected $adminLayout = true;

    public function actionIndex()
    {
        $searchModel = new \common\models\search\ListTypeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, true);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new \common\models\ListType;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Configuration has been created successfully');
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
                $this->setSuccessMessage('Configuration has been updated successfully');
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
            throw new \components\exceptions\AppException("Configuration has been deleted successfully.");
        }

        return $this->redirect(\yii\helpers\Url::toRoute(['configuration/index']));
    }

    protected function findByModal($guid)
    {
        $model = \common\models\ListType::findByGuid($guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === null) {
            throw new \components\exceptions\AppException("Oops! No Configurations found.");
        }
        return $model;
    }

}
