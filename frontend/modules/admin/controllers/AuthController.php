<?php

namespace frontend\modules\admin\controllers;

use Yii;
use frontend\modules\admin\models\LoginForm;

/**
 * Description of AuthController
 * 
 * @author Pawan Kumar
 */
class AuthController extends AdminController
{
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Login action.
     *
     * @return string
     */
    public function actionLogin()
    { 
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(\yii\helpers\Url::toRoute('home/index'));
        }

        $model = new LoginForm;
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(\Yii::$app->homeUrl);
        }

        \Yii::$app->view->params['bodyClass'] = 'login__Class';
      
        return $this->render('login', [
                    'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

}
