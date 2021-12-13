<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace backend\controllers\report;

Use Yii;
use common\models\Permission;
/**
 * Description of NotificationController
 *
 * @author Pankaj
 */
class NotificationController extends \backend\controllers\AdminController
{
    
    public function beforeAction($action)
    {
      
        return parent::beforeAction($action);
    }

    public function actionPcpCentre()
    {
        $searchModel = new \backend\models\NotificationForm;
        return $this->render('index', [
                    'action' => \yii\helpers\Url::toRoute(['report/notification/pcp-centre-print']),
                    'searchModel' => $searchModel,
        ]);
    }

    public function actionPcpCentrePrint()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $this->layout = FALSE;
        $searchModel = new \backend\models\NotificationForm;
        return $this->render('@common/views/report/notification/pcp-print', [
                    'searchModel' => $searchModel,
                    'reportData' => $searchModel->searchPcpCentre(\Yii::$app->request->queryParams),
        ]);
    }

}
