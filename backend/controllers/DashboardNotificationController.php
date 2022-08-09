<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace backend\controllers;

Use Yii;
use common\models\Permission;
use common\models\DashboardNotification;
use common\models\search\DashboardNotificationSearch;
/**
 * Description of NotificationController
 *
 * @author Pankaj
 */
class DashboardNotificationController extends \backend\controllers\AdminController
{
    private $regionalCenterCode;
    public function beforeAction($action)
    {
       if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if (!Yii::$app->user->hasAdminRole() && ($userConnection == NULL || empty($userConnection['regional_code']))) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCenterCode = $userConnection['regional_code'];
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $searchModel = new DashboardNotificationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

}
