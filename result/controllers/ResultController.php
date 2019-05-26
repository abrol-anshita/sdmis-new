<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace result\controllers;

use Yii;
use result\models\Result;
use result\models\search\ResultSearch;
/**
 * Description of ResultController
 *
 * @author Pawan Kumar
 */
class ResultController extends AdminController
{

    protected $adminLayout = true;

    public function actionIndex()
    {
        $searchModel = new ResultSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($guid)
    {
        $result = $this->findByModel($guid);
        return $this->render('view', ['result' => $result]);
    }
    
    public function actionLoadModal($guid)
    {
        $result = $this->findByModel($guid);
        return $this->renderAjax('@result/views/default/result/partials/_view-result-modal.php', [
            'result' => $result
        ]);
    }

    public function findByModel($guid)
    {
        $model = Result::findByGuid($guid);
        if ($model === null) {
            throw new \components\exceptions\AppException("You are trying to access result doesn't exist.");
        }
        return $model;
    }

}
