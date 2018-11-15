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
    /**
     * @inheritdoc
     */
//    public function behaviors()
//    {
//        return [
//            'access' => [
//                'class' => \yii\filters\AccessControl::className(),
//                'user' => 'user',
//                'rules' => [
//                    [
//                        'allow' => true,
//                        'roles' => ['@'],
//                    ],
//                ],
//            ],
//        ];
//    }
//    
    public function beforeAction($action)
    {
        //Admin module currently closed
        $backendDomain = 'https://sdmisadmin.nios.ac.in';
        \Yii::$app->response->redirect($backendDomain, 301)->send();exit;
        
        //$this->restrictEndUser();
        return parent::beforeAction($action);
    }

    protected function restrictEndUser()
    {
        if (Yii::$app->controller->id !== "auth" && !\Yii::$app->user->isGuest && !\Yii::$app->session->has('niosAdmin')) {
            \Yii::$app->response->redirect('/', 301)->send();
        }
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
