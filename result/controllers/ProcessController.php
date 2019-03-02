<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

/**
 * Description of ProcessController
 *
 * @author Pawan
 */
class ProcessController extends AdminController
{
    protected $adminLayout = true;
     
    public function actionIndex()
    {
        $searchModel = new \common\models\search\ResultStatsSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionQueued($guid)
    {
        $model = $this->findModel($guid);
        
        $searchModel = new \common\models\search\ResultBasketSearch;
        $searchModel->result_stats_id = $model->id;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('queued', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    protected function findModel($guid)
    {
        $model = \common\models\ResultStats::findByGuid($guid, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if ($model == null) {
            throw new \components\exceptions\AppException("You trying to access result doesn't exist or deleted.");
        }
        return $model;
    }
}
