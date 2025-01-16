<?php

namespace backend\controllers;

use Yii;
use common\models\User;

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
    // public function behaviors()
    // {
    //     return [
    //         'access' => [
    //             'class' => \yii\filters\AccessControl::className(),
    //             'user' => 'user',
    //             'rules' => [
    //                 [
    //                     'allow' => true,
    //                     'roles' => ['@'],
    //                     'matchCallback' => function($rule, $action) {
    //                         // check session hijacking prevention
    //                         if (!\common\models\User::checkSessionHijackingPreventions(User::BACKEND_LOGIN_KEY, User::BACKEND_FIXATION_COOKIE, User::BACKEND_SESSION_VALUE)) {
    //                             Yii::$app->user->logout();
    //                             return false;
    //                         }
    //                         return true;
    //                     }
    //                 ],
    //             ],
    //         ],
    //     ];
    // }
    
    public function beforeAction($action)
    {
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
