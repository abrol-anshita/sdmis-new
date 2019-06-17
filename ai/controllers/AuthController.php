<?php

namespace ai\controllers;

use Yii;

/**
 * Description of AuthController
 * 
 * @author Amit Handa
 */
class AuthController extends AppController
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
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'width' => 150,
                'height' => 70,
                //'padding' => 20,
                //'fontFile' => Yii::getAlias('@webroot') . '/static/dist/deploy/times-new-roman.ttf',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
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
            return $this->redirect(\yii\helpers\Url::toRoute('home/dashboard'));
        }

        $model = new \ai\models\form\LoginForm;
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(\yii\helpers\Url::toRoute('home/dashboard'));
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
        \Yii::$app->user->logout();
        return $this->goHome();
    }
    
    public function actionChangePassword()
    {
        $model = new \ai\models\form\ChangePasswordForm();
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->resetPassword()) {
                Yii::$app->session->setFlash('success', 'Your Password has been changed successfully.');
                return $this->redirect(['/home/dashboard']);
            }
            else {
                Yii::$app->session->setFlash('error', \yii\helpers\Html::errorSummary($model, ['header' => '']));
            }
        }
        return $this->render('_change-password', [
                    'model' => $model,
        ]);
    }

}
