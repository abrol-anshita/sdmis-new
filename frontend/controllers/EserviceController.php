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
        $subjects = \common\models\StudentSubject::getStudentSubject($this->studentId);
        $previousSubjects = \common\models\StudentPreviousSubject::findStudentPreviousSubjects($this->studentId);
        $courseGroups = \common\models\CourseGroup::getCourseGroupByCourse(Yii::$app->student->identity->course_code);

        if (Yii::$app->request->isPost) {
           
            $postParms = Yii::$app->request->post();
            //var_dump($postParms);exit;
            $subjects = $postParms['Subjects'];
            foreach ($subjects as $subject) {
                var_dump($subject);
               //var_dump($subject['subjects']);exit;
                // \components\Helper::debug($subject);exit;
               /* if (is_array($subject['subjects']) && !empty($subject['subjects'])) {
                    //\components\Helper::debug($subject); exit;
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
                }*/
            }
           // \components\Helper::debug($temp);
            exit;
        }
        //\components\Helper::debug($previous_subjects);exit;
        return $this->render('add-subject', [
                    'subjects' => $subjects,
                    'previousSubjects' => $previousSubjects,
                    'courseGroups' => $courseGroups
        ]);
    }

}
