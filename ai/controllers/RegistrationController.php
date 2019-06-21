<?php

namespace ai\controllers;

use Yii;
use yii\bootstrap\ActiveForm;
use common\models\CenterRegistration;
use common\models\caching\ModelCache;

/**
 * Description of HomeController
 *
 * @author Amit Handa
 */
class RegistrationController extends AppController
{
    private $centerRegistrationId = 0;
    private $_centerRegistrationModel = NULL;
    
    public function behaviors()
    {
        $controllerBehaviors = [
            'ajax' => [
                'class' => \components\filters\AjaxFilter::className(),
                'only' => [
                    ''
                ]
            ],
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                'only' => ['accreditation-form', 'review', 'payment'],
                'rules' => [
                    [
                        'actions' => ['accreditation-form'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['accreditation-form', 'review', 'payment'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];

        return \yii\helpers\ArrayHelper::merge($controllerBehaviors, parent::behaviors());
    }
    
    public function actionIndex()
    {
        return $this->render('index');
    }
    
    public function actionAccreditationForm($category = NULL, $type = NULL)
    {
        $model = new \ai\models\form\RegistrationForm;
        
        $model->center_type = CenterRegistration::CENTER_TYPE_STUDY;
        $model->pay_status = CenterRegistration::PAY_STATUS_UNPAID;
        $model->category = $category;
        $model->special_category = $type;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->save()) {
                $this->setSuccessMessage('Registration Successfully! Login details sent to your registered email.');
                return $this->redirect(['payment']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        
        return $this->render('accreditation-form', [
            'model' => $model
        ]);
    }
    
    public function actionReview()
    {
        $model = new \ai\models\form\RegistrationForm;
        $model->loadDetails();
        
        if (Yii::$app->request->isPost) {
            
            $post = Yii::$app->request->post();
            unset($post['RegistrationForm']['email']);
            unset($post['RegistrationForm']['mobile_no']);
            unset($post['RegistrationForm']['email_verified']);
            unset($post['RegistrationForm']['mobile_verified']);
            
            $model->load($post);
            
            if ($model->validate() && $model->save()) {
                $this->setSuccessMessage('Details update successfully!');
                return $this->redirect(['payment']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        
        return $this->render('review', [
            'model' => $model
        ]);
    }
    
    public function actionPayment()
    {
        $model = CenterRegistration::findById(Yii::$app->user->identity->id, [
           'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        return $this->render('payment', [
            'model' => $model
        ]);
    }
    
}
