<?php

namespace frontend\controllers;

use Yii;
use common\models\caching\ModelCache;

/**
 * Description of EServiceControoler
 *
 * @author Anshita
 */
class EserviceController extends AppController {

    private $studentId = 0;

    public function beforeAction($action) {
        $parentAction = parent::beforeAction($action);
        if (!Yii::$app->student->isGuest && Yii::$app->student->identity->pay_status == 0 && !in_array($action->id, ['add-subject'])) {
            throw new \components\exceptions\AppException('You are not allowed to perform this action ', 403);
        }
        if (!Yii::$app->student->isGuest) {
            $this->studentId = Yii::$app->student->identity->id;
            //$this->_studentModel = Yii::$app->student->identity;
        }
        return $parentAction;
    }

    public function actionAddSubject() {
        //echo Yii::$app->student->identity->course_code;exit;
        $alreadyRegisteredSubjects = \common\models\StudentSubject::getStudentSubject($this->studentId);
        $previousSubjects = \common\models\StudentPreviousSubject::findStudentPreviousSubjects($this->studentId);
        $courseGroups = \common\models\CourseGroup::getCourseGroupByCourse(Yii::$app->student->identity->course_code);
        $newSubjectCount = 0;
        $tocSubjectsCount = count($previousSubjects);
        $existingSubjectsCount = count($alreadyRegisteredSubjects);
        $temp = array();
        if (Yii::$app->request->isPost) {
            $postParms = Yii::$app->request->post();
            $subjects = $postParms['Subjects'];
            foreach ($subjects as $subject) {
                if (isset($subject['subjects']) && is_array($subject['subjects']) && !empty($subject['subjects'])) {
                    foreach ($subject['subjects'] as $val) {
                        if (isset($val) && !empty($val)) {
                            $temp[] = array(
                                "student_id" => Yii::$app->student->identity->id,
                                "subject_id" => $val,
                                "course_group_id" => $subject['course_group_id']
                            );
                        }
                    }
                } else {
                    if (isset($subject['subjects']) && !empty($subject['subjects'])) {
                        $temp[] = array(
                            "student_id" => Yii::$app->student->identity->id,
                            "subject_id" => $subject['subjects'],
                            "course_group_id" => $subject['course_group_id']
                        );
                    }
                }
               
            }
            $newSubjectCount = count($temp);
            $mainSubjectsCount = $existingSubjectsCount + $newSubjectCount;
            $courseMaximumSubjects = \common\models\Eservice::checkMaximumSubjectValidation($mainSubjectsCount, $tocSubjectsCount);
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }
        
        
        return $this->render('add-subject', [
                    'subjects' => $alreadyRegisteredSubjects,
                    'previousSubjects' => $previousSubjects,
                    'courseGroups' => $courseGroups
        ]);
    }

}
