<?php

namespace frontend\modules\admin\controllers;

use Yii;

/**
 * Description of AdminController
 *
 * @author Pawan kumar
 */
class AdminController extends \yii\web\Controller
{

    public function beforeAction($action)
    {
        //\common\models\Permission::savePermissions();
        return parent::beforeAction($action);
    }

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }
    
    public function setSuccessMessage($message)
    {
        Yii::$app->session->setFlash('success', $message);
    }

    public function setErrorMessage($message)
    {
        Yii::$app->session->setFlash('error', $message);
    }

}
