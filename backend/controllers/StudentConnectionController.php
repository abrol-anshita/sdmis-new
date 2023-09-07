<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\search\StudentConnectionSearch;

/**
 * Description of UserActivityController
 *
 * @author HP
 */
class StudentConnectionController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminModule()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        $searchModel = new StudentConnectionSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

}
