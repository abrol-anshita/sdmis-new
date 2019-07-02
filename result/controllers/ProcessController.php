<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

use Yii;
use result\models\search\ResultStatsSearch;
use result\models\search\ResultBasketSearch;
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
        $searchModel = new ResultStatsSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionQueued($guid)
    {
        $model = $this->findModel($guid);

        $searchModel = new ResultBasketSearch;
        $searchModel->result_stats_id = $model->id;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('queued', [
                    'resultStats' => $model,
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($id, $guid)
    {
        $resultStats = $this->findModel($guid);

        $result = \result\models\ResultBasket::findById($id);
        if ($result == null) {
            throw new \components\exceptions\AppException("You trying to access result doesn't exist or deleted.");
        }

        Yii::$app->session->set('backResUrl', \yii\helpers\Url::toRoute(['process/queued', 'guid' => $guid]));

        return $this->render('view', [
            'resultStats' => $resultStats,
            'result' => $result]);
    }

    protected function findModel($guid)
    {
        $model = \result\models\ResultStats::findByGuid($guid, [
                    'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
        ]);
        if ($model == null) {
            throw new \components\exceptions\AppException("You trying to access result doesn't exist or deleted.");
        }
        return $model;
    }
}
