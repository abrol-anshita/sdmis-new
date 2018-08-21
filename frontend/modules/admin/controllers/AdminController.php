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
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function($rule, $action) {
                            return $this->restrictEndUser();
                        }
                    ],
                ],
            ],
        ];
    }

    protected function restrictEndUser()
    {
        if (!Yii::$app->student->isGuest) {
            Yii::$app->student->logout();
            Yii::$app->response->redirect('/', 301)->send();
            exit;
        }
        
        return TRUE;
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
