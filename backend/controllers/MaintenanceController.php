<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;

/**
 * Description of MaintenanceController
 *
 * @author Pawan Kumar
 */
class MaintenanceController extends Controller implements \yii\base\ViewContextInterface
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $message = \Yii::$app->maintenance->message;
        return $this->render('index', [
                    'message' => $message
        ]);
    }

    public function getHelpSummary()
    {
        return "Maintenance Controller";
    }

    public function getActionHelpSummary()
    {
        return "Maintenance Default Action";
    }

}
