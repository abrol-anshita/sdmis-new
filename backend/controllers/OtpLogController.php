<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\controllers;

use Yii;
use common\models\OtpLogs;
use common\models\search\OtpLogSearch;
use common\models\AuthItem;
/**
 * Description of OtpLogController
 *
 * @author HP
 */
class OtpLogController extends AdminController
{
    public function beforeAction($action)
    {
        // if(!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()){
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (!Yii::$app->user->hasModulePermission(AuthItem::OTP_LOG)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::OTP_LOG_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new OtpLogSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index',[
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                ]);
    }
}
