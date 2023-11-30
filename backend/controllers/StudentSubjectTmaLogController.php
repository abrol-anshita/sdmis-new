<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use common\models\caching\ModelCache;
use common\models\search\StudentSubjectTmaLogSearch;
use common\models\AuthItem;

/**
 * Description of StudentSubjectTmaLogController
 *
 * @author HP
 */
class StudentSubjectTmaLogController extends AdminController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_SUBJECT_TMA_LOG)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_SUBJECT_TMA_LOG_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new StudentSubjectTmaLogSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        //echo "<pre>";print_r($dataProvider);die;
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

}
