<?php

namespace backend\controllers;

use Yii;
use common\models\AuthItem;
use components\Security;

class ExamOnDemandController extends AdminController
{
    public function beforeAction($action)
    {
        
        if (!Yii::$app->user->hasModulePermission(AuthItem::EXAM_ON_DEMAND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }
    
    public function actionCreate()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_ON_DEMAND_ADD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new \backend\models\ExamOnDemandForm;
        if (Yii::$app->request->isPost) {           
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Registered successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-on-demand/create']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
         return $this->render('create',[
             'model' => $model,
         ]);
    }
    
    public function actionGetSubject()
    {
        if (!Yii::$app->request->isAjax) {
            throw new \components\exceptions\AppException('Invalid Request.');
        }
        
        $encenrollmentno = Yii::$app->request->post('enrollment_no');
        $enrollment_no = Security::cryptoAesDecrypt($encenrollmentno, Yii::$app->params['hashKey']);
        if (empty($enrollment_no)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $findModel = \common\models\Student::findByEnrollment($enrollment_no);
        $examOnDemandModel = \common\models\StudentSubject::getStudentSubject($findModel['id']);

        $template = $this->renderPartial('/common/api/_dropdown.php', ['dropdownArr' => $examOnDemandModel, 'prompt' => 'Select Subject']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
}
