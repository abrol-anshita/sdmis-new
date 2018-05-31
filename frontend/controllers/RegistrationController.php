<?php

namespace frontend\controllers;

use Yii;
use frontend\models\RegistrationForm;

/**
 * Description of RegistrationController
 *
 * @author Pawan Kumar
 */
class RegistrationController extends AppController
{
    public function actionIndex()
    {
        $states = \common\models\location\State::getStateDropdown();
        
        $courses = \common\models\Course::getCoursesList();
        $model = new \frontend\models\RegistrationForm;
        if(!empty(Yii::$app->session->get('course_code')) || !empty(Yii::$app->session->get('state_code'))){
            $model->loadStateData();
        }
        $model->scenario = RegistrationForm::SCENARIO_FIRST_STEP;
        if(Yii::$app->request->isPost){
            $model->load(Yii::$app->request->post());
            if($model->validate()){
                Yii::$app->session->set('stream_code', 1);
                Yii::$app->session->set('block_code', 1);
                Yii::$app->session->set('state_code', $model->state_code);
                Yii::$app->session->set('identity_type', $model->identity_type);
                Yii::$app->session->set('identity_no', $model->identity_no);
                Yii::$app->session->set('course_code', $model->course_code);
                return $this->redirect(['basic-detail']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('index', ['model' => $model, 'states' => $states]);
    }
    
    public function actionBasicDetail()
    {
        if(empty(Yii::$app->session->get('stream_code')) || empty(Yii::$app->session->get('block_code'))){
            return $this->redirect(['stream-selection']);
        }
        if(empty(Yii::$app->session->get('course_code')) || empty(Yii::$app->session->get('state_code'))){
            return $this->redirect(['index']);
        }
        $StudentGuid = Yii::$app->session->get('guid');
        $model = new \frontend\models\RegistrationForm;
        if(!empty($StudentGuid)){
            $model->loadBasicDetails($StudentGuid);
        }
        $model->scenario = RegistrationForm::SCENARIO_SECOND_STEP;
        $model->permanent_state = Yii::$app->session->get('state_code');
        if(Yii::$app->request->isPost){
            $model->load(Yii::$app->request->post());
            $model->stream_code = Yii::$app->session->get('stream_code');
            $model->block_code = Yii::$app->session->get('block_code');
            $model->state_code = Yii::$app->session->get('state_code');
            $model->identity_type = Yii::$app->session->get('identity_type');
            $model->identity_no = Yii::$app->session->get('identity_no');
            $model->course_code = Yii::$app->session->get('course_code');
            
            if($model->validate()){
                $model->postBasicDetails();
                return $this->redirect(['optional-details']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_basic-detail', ['model' => $model, 'courseCode' => Yii::$app->session->get('course_code')]);
    }
    
    public function actionOptionalDetails(){
        var_dump(Yii::$app->session->get('guid'));
    }

}
