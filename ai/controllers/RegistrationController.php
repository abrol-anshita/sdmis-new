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
                'class' => \components\behaviors\AccessControl::className(),
                'only' => ['accreditation-form', 'review'],
                'rules' => [
                    [
                        'actions' => ['accreditation-form'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['accreditation-form', 'review'],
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
    
    public function actionAccreditationForm()
    {
        $model = new \ai\models\form\RegistrationForm;
        
        $model->center_type = CenterRegistration::CENTER_TYPE_STUDY;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            if ($model->validate() && $model->save()) {
                $this->setSuccessMessage('Registration Successfully! Login details sent to your registered email.');
                return $this->redirect(['accreditation-form']);
            }
            $this->setErrorMessage(\components\Helper::convertModelErrorsToString($model->getErrors()));
        }
        return $this->render('accreditation-form', [
            'model' => $model
        ]);
    }
    
    public function actionReview()
    {
        $model = CenterRegistration::findById(Yii::$app->user->identity->id, [
           'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);
        return $this->render('review', [
            'model' => $model
        ]);
    }
    
}
