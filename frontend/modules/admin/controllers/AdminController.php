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
                    ],
                ],
            ],
        ];
    }
    
    public function beforeAction($action)
    {
        $this->restrictEndUser();
        return parent::beforeAction($action);
    }

    protected function restrictEndUser()
    {
//        var_dump(Yii::$app->student->isGuest);
//        var_dump(Yii::$app->user->isGuest);
//        echo 'pawan'; die;
//        print "<pre>";
//        print_r();die;
//        if (!Yii::$app->student->isGuest) {
//            Yii::$app->student->logout();
//            Yii::$app->response->redirect('/', 301)->send();
//            exit;
//        }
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
