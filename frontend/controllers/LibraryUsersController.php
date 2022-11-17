<?php

namespace frontend\controllers;

use Yii;
use common\models\LibraryUsers;
use common\models\caching\ModelCache;
use components\Security;

/**
 * Description of TmaController
 *
 * @author Jaspreet
 */
class LibraryUsersController extends AppController
{

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            // 'captcha' => [
            //     'class' => 'common\components\captcha\CaptchaAction',
            //     'width' => 150,
            //     'height' => 70,
            //     //'padding' => 20,
            //     'fontFile' => Yii::getAlias('@webroot'). '/static/dist/deploy/times-new-roman.ttf',
            //     'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            // ],
        ];
    }
    
    public function actionIndex()
    {
        return $this->render('digital-user-login');
    }

    public function actionLogin()
    {
        
        $model = new \frontend\models\DigitalLibraryLoginForm();
        
        if (Yii::$app->request->isPost) {
            $postParams = Yii::$app->request->post();
            $postParams['DigitalLibraryLoginForm']['email'] = $postParams['DigitalLibraryLoginForm']['email'];
            
            $libraryUserModal = \common\models\LibraryUsers::findByEmailId($postParams['DigitalLibraryLoginForm']['email']);
            if (empty($libraryUserModal)) {
                throw new \components\exceptions\AppException('This email is incorrect', 501);
            }
            else{
                
                return $this->redirect('https://nioslibrary.nioscms.demodevelopment.com/course-group.html');
            }
            
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }

        return $this->render('login', [
                    'model' => $model,
        ]);
    }

    public function actionRegister()
    {
        
        $model = new \frontend\models\LibraryUsersRegistrationForm;        
        $model->setScenario(\frontend\models\LibraryUsersRegistrationForm::SCENARIO_FIRST_STEP);
        
        if (Yii::$app->request->isPost) {
            
            $model->load(Yii::$app->request->post());
            
            if ($model->validate() && $model->validateLibraryUsersDetail() && $model->postLibraryUsersDetails()) {
                return $this->redirect(\components\Helper::buildUrl('thank-you'));
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        return $this->render('register', ['model' => $model]);
       //return $this->render('register');
    }

    public function actionThankYou()
    {
        return $this->render('thank-you');
    }
   
}
