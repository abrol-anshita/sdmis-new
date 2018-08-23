<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
/**
 * Description of RegionalController
 *
 * @author Pawan Kumar
 */
class RegionalController extends \frontend\modules\admin\controllers\AdminController
{

    private $regionalCenterCode;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasRegionalCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnection == NULL || empty($userConnection['regional_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->regionalCenterCode = $userConnection['regional_code'];
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $list = [];
        $totalStudentModel = \common\models\Student::getStudentGroupByCourse();
        if ($totalStudentModel !== NULL) {
            foreach ($totalStudentModel as $student) {
                $list[$student['course_code']]['name'] = $student['name'];
                $list[$student['course_code']]['total'] = (isset($list[$student['course_code']]['total'])) ? $list[$student['course_code']]['total'] + $student['total'] : $student['total'];
                if ($student['pay_status']) {
                    $list[$student['course_code']]['paid'] = (isset($list[$student['course_code']]['paid'])) ? $list[$student['course_code']]['paid'] + $student['total'] : $student['total'];
                }
                else {
                    $list[$student['course_code']]['unpaid'] = (isset($list[$student['course_code']]['unpaid'])) ? $list[$student['course_code']]['unpaid'] + $student['total'] : $student['total'];
                }
                $status = \common\models\Student::getApplicationStatusNameById(['application_status' => $student['application_status'], 'pay_status' => $student['pay_status']]);
                
                $list[$student['course_code']][$status] = (isset($list[$student['course_code']][$status])) ? $list[$student['course_code']][$status] + $student['total'] : $student['total'];
                
            }
        }
        
        return $this->render('index', [
                    'totalStudentModel' => $list
        ]);
    }

    public function actionStudyCenter($code)
    {
        $courseModel = \common\models\Course::findByCode($code);
        if ($courseModel === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access course doesn't exists or deleted.");
        }

        $list = [];
        $totalStudentModel = \common\models\Student::getStudentStudyCenter($courseModel['code']);
        if ($totalStudentModel !== NULL) {
            foreach ($totalStudentModel as $student) {
                $list[$student['study_center_id']]['name'] = $student['name'];
                $list[$student['study_center_id']]['total'] = (isset($list[$student['study_center_id']]['total'])) ? $list[$student['study_center_id']]['total'] + $student['total'] : $student['total'];
                if ($student['pay_status']) {
                    $list[$student['study_center_id']]['paid'] = (isset($list[$student['study_center_id']]['paid'])) ? $list[$student['study_center_id']]['paid'] + $student['total'] : $student['total'];
                }
                else {
                    $list[$student['study_center_id']]['unpaid'] = (isset($list[$student['study_center_id']]['unpaid'])) ? $list[$student['study_center_id']]['unpaid'] + $student['total'] : $student['total'];
                }
                $status = \common\models\Student::getApplicationStatusNameById(['application_status' => $student['application_status'], 'pay_status' => $student['pay_status']]);
                $list[$student['study_center_id']][$status] = (isset($list[$student['study_center_id']][$status])) ? $list[$student['study_center_id']][$status] + $student['total'] : $student['total'];
            }
        }

        return $this->render('study-center', [
                    'totalStudentModel' => $list
        ]);
    }
}
