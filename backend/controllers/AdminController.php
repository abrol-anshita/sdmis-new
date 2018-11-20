<?php

namespace backend\controllers;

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
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'user' => 'user',
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }
    
    public function beforeAction($action)
    {
        throw new \components\exceptions\AppException("The server is currently unavailable( because its overloaded or down for maintenance.)");
        $this->restrictEndUser();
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
