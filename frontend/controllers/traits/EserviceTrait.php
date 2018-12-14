<?php

namespace frontend\controllers\traits;
use frontend\models\RegistrationForm;
use common\models\Student;
use common\models\Stream;
use common\models\OtpLogs;
use yii\helpers\ArrayHelper;
use common\models\BlockDate;
use common\models\StudentFee;
use common\models\StudentExamSubject;
use common\models\ExamBlockDate;

use Yii;

/**
 *
 * @author Anshita
 */
trait EserviceTrait {

   public function actionExistingEserviceRegistration()
    {
        $model = new \frontend\models\RegistrationForm;
        $model->scenario = RegistrationForm::SCENARIO_EXAM_REGISTRATION;
        Yii::$app->session->remove('enrollmentNo');
        if(Yii::$app->request->isPost){
            $model->load(Yii::$app->request->post());
            $result = \common\models\ExistingStudent::checkValidityEservice([
                'enrollmentNo' => $model->enrolment_no
            ]);
            
//            if($result['status'] == 0 && !empty($result['studentGuid'])){
//                return $this->redirect(['/home/view-exam-fee', 'guid' => $result['studentGuid']]);
//            }
            if($result['status'] == 1){
                Yii::$app->session->set('enrollmentNo', $model->enrolment_no);
                return $this->redirect(['eservice-registration']);
            }
            $this->setErrorMessage($result['message']);
        }
        return $this->render('eservice/existing-registration',[
            'model' => $model
        ]);
    }
    
    public function actionEserviceRegistration()
    {
        $enrollmentNo = Yii::$app->session->get('enrollmentNo');
        if(empty($enrollmentNo)){
            throw new \components\exceptions\AppException('Enrollment number can not be empty');
        }
        $model = new \frontend\models\RegistrationForm;
        $model->loadExistingExamData($enrollmentNo, 'eservice');
        $model->scenario = RegistrationForm::SCENARIO_EXISTING_LEARNER;
        $model->existing_learner = Student::IS_EXISTING_LEARNER_YES;
        $model->is_eservice_registration = Student::IS_ESERVICE_REGISTRATION_YES;
        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $result1 = substr($model->enrolment_no, 0,2);
            if($result1 == '92'){
                $model->stream_code = Stream::STREAM_2CODE;
                $model->block_code = \common\models\Block::STREAM_2_BLOCK;
            }else{
                $model->stream_code = Stream::STREAM_1CODE;
                $result2 = substr($model->enrolment_no,-3);
                if($result2 <= 500){
                    $model->block_code = \common\models\Block::STREAM_1BLOCK_1_CODE;
                }else{
                    $model->block_code = \common\models\Block::STREAM_1BLOCK_2_CODE;
                }
            }
            if ($model->validate() && $model->validateBasicDetail()) {
                $model->postBasicDetailsExam();
                return $this->redirect(['/home/e-services']);
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        return $this->render('eservice/basic-detail', ['model' => $model, 'courseCode' => Yii::$app->session->get('course_code')]);
    }

}
