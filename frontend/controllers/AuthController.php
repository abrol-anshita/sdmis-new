<?php

namespace frontend\controllers;

use Yii;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;
use yii\filters\AccessControl;

/**
 * Description of AuthController
 *
 * @author Pawan Kumar
 */
class AuthController extends AppController
{
    
    public function beforeAction($action)
    {
        $mode = Yii::$app->request->get('mode');
        if ($action->id !== 'captcha') {
            if ($mode == NULL || $mode !== 'developer') {
                return $this->redirect(\yii\helpers\Url::toRoute('/'));
            }
        }

        return parent::beforeAction($action);
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return \yii\helpers\ArrayHelper::merge(parent::behaviors(), [
                    'access' => [
                        'class' => \components\behaviors\AccessControl::className(),
                        'only' => ['login', 'logout', 'change-password'],
                        'rules' => [
                            [
                                'actions' => ['login'],
                                'allow' => true,
                                'roles' => ['?'],
                            ],
                            [
                                'actions' => ['logout', 'change-password'],
                                'allow' => true,
                                'roles' => ['@'],
                            ],
                        ],
                    ],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'width' => 150,
                'height' => 70,
                //'padding' => 20,
                'fontFile' => Yii::getAlias('@webroot'). '/static/dist/deploy/times-new-roman.ttf',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin()
    {
        if (!Yii::$app->student->isGuest) {
            return $this->goHome();
        }

        $model = new \frontend\models\LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->redirect(['/registration/review']);
        }
        else {
            $model->password = '';
            return $this->render('login', [
                        'model' => $model,
            ]);
        }
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->student->logout();
        return $this->goHome();
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new \frontend\models\PasswordResetRequestForm();
        Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        
//        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
//            if ($model->sendEmail()) {
//                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
//                return $this->goHome();
//            }
//            else {
//                Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
//            }
//        }

        return $this->render('requestPasswordResetToken', [
                    'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        try {
            $model = new \frontend\models\ResetPasswordForm($token);
        }
        catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->redirect(['login']);
        }

        return $this->render('resetPassword', [
                    'model' => $model,
        ]);
    }
    
    public function actionChangePassword()
    {
        $model = new \frontend\models\ChangePasswordForm();
        if(Yii::$app->request->isPost){
            $model->load(Yii::$app->request->post());
            if($model->validate()){
                $result = $model->resetPassword();
                if($result){
                    Yii::$app->session->setFlash('success', 'Password has been changed successfully');
                    return $this->redirect(['/home/dashboard']);
                }
            }
        }
        return $this->render('_change-password', [
            'model' => $model,
        ]);
    }

}
