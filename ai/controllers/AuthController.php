<?php

namespace ai\controllers;

use Yii;
use yii\base\InvalidParamException;
use yii\web\BadRequestHttpException;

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
        $getParams = Yii::$app->request->get();
        if (!Yii::$app->user->isGuest && empty($getParams['otp'])) {
            return $this->redirect(\yii\helpers\Url::toRoute('home/dashboard'));
        }

        $model = new \ai\models\form\LoginForm();
        if (!empty($getParams['otp']) && !empty($getParams['email'])) {
            $model->username = $getParams['email'];
            $model->otpToken = $getParams['otp'];
            if ((!\Yii::$app->user->isGuest && Yii::$app->user->identity->email == $model->username) || $model->loginWithOtp()) {
                \common\models\CenterRegistration::updateAll(['otp_token' => NULL], 'id=:id', [':id' => \Yii::$app->user->id]);
                return $this->redirect(['home/dashboard']);
            }
        }
        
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
    
    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $model = new \ai\models\form\PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
            }
            else {
                Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
            }
            return $this->redirect('/auth/request-password-reset');
        }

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
            $model = new \ai\models\form\ResetPasswordForm($token);
        }
        catch (InvalidParamException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'Your Password has been updated successfully.');
            return $this->redirect(['login']);
        }

        return $this->render('resetPassword', [
                    'model' => $model,
        ]);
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
    
    public function actionGenerateApplicantNo()
    {
        $applicantClassfied = \common\models\CenterRegistration::find()
                ->where('application_no IS NULL')
                ->limit(5000)
                ->all();

        foreach ($applicantClassfied as $applicant) {
            $applicant->generateApplicationNo();
        }
        echo 'completed';
    }
}
