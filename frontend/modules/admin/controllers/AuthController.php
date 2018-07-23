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
            if (Yii::$app->user->hasExaminerRole()) {
                return $this->redirect(\yii\helpers\Url::toRoute(['modules/examiner/index']));
            }
            if (Yii::$app->user->hasExamCenterRole()) {
                return $this->redirect(\yii\helpers\Url::toRoute(['modules/exam-center/index']));
            }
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
