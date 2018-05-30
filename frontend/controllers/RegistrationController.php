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
        $model->scenario = RegistrationForm::SCENARIO_FIRST_STEP;
        if($model->load(Yii::$app->request->post())){
            if($model->validate()){
                Yii::$app->session->set('stream_code', 1);
                Yii::$app->session->set('block_code', 1);
                Yii::$app->session->set('state_code', $model->state_code);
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
        $courseId = Yii::$app->session->get('course_code');
        if(empty($courseId)){
            return $this->redirect(['index']);
        }
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_SECOND_STEP;
        $model->permanent_state = Yii::$app->session->get('state_code');
        if($model->load(Yii::$app->request->post())){
            if($model->validate()){
                $StudentGuid = Yii::$app->session->get('guid');
                if(!empty($StudentGuid)){
                    $student = \common\models\Student::findByGuid($StudentGuid, [
                        'resultFormat' => 'object'
                    ]);
                }else{
                    $student = new \common\models\Student;
                }
                $nameArr = explode(" ",$model->name);
                $student->first_name = $nameArr[0];
                $student->last_name = $nameArr[1];
                $student->father_name = $model->father_name;
                $student->mother_name = $model->mother_name;
                $student->date_of_birth = date('Y-m-d', strtotime($model->date_of_birth));
                $student->gender = $model->gender;
                $student->aadhaar_number = $model->aadhaar_no;
                $student->mobile_no = $model->mobile_no;
                $student->email = $model->email;
                $student->stream_code = Yii::$app->session->get('stream_code');
                $student->block_code = Yii::$app->session->get('block_code');
                $student->state_code = Yii::$app->session->get('state_code');
                $student->save();
                Yii::$app->session->set('guid', $student->guid);
                var_dump(Yii::$app->session->get('guid'));die;
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('_basic-detail', ['model' => $model, 'courseId' => $courseId]);
    }

}
