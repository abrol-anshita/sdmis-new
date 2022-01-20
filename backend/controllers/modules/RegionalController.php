<?php

namespace backend\controllers\modules;

use Yii;
/**
 * Description of RegionalController
 *
 * @author Pawan Kumar
 */
class RegionalController extends \backend\controllers\AdminController
{

    private $regionalCenterCode;

    public function beforeAction($action)
    {
        if (Yii::$app->user->hasRegionalCenterRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasMakerRole()) {
            $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnection == NULL || empty($userConnection['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->regionalCenterCode = $userConnection['regional_code'];
        }
        
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->hasRegionalCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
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
        if (!Yii::$app->user->hasRegionalCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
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
    
    public function actionPublicExamCenter() {
        
        if (!Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasMakerRole()
                && !Yii::$app->user->hasAllRcExaminationRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\search\PublicExamCenterSearch;
        
        if (!Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasSubAdminRole()
                && !Yii::$app->user->hasAllRcExaminationRole()) {
            $searchModel->regional_code = $this->regionalCenterCode;
        }
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('public-exam-center', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    /**
     * download attendance sheet
     * @param type $subExamCenterCode
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionSubExamCenter($guid)
    {
        if (!Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = \common\models\PublicExamCenter::findByGuid($guid, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access Study center doesn't exists or deleted.");
        }
        
        if (Yii::$app->request->isPost) {
            $this->layout = false;
            $postParams = Yii::$app->request->post();
            if (!empty($postParams['subExamCenterCode'])) {
                return $this->render('attendance-master', [
                    'model' => $model,
                    'subExamCenterCode' => $postParams['subExamCenterCode']
                ]);
            }
        }

        $params = [];
        $params['publicExamCenterId'] = $model->id;
        $subExamCenterList = \common\models\PublicSubExamCenter::getExamCenterCodeDropdown($params);

        return $this->render('sub-exam-center', [
            'subExamCenterList' => $subExamCenterList,
            'model' => $model
        ]);
    }
    
    /**
     * ajax action get attendance data
     * @param type $page
     * @param type $subExamCenter
     * @return type
     */
    public function actionAttendanceGetData($page = NULL, $publicExamCenter, $subExamCenter)
    {
        if (!Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if (Yii::$app->request->isAjax) {
            $offset = ($page == 0) ? $page : ($page * \common\models\PublicExamAttendance::ATTENDANCE_RECORD_LIMIT);
            
            $queryParams['publicExamCenterCode'] = $publicExamCenter;
            $queryParams['resultCount'] = \common\models\caching\ModelCache::RETURN_ALL;
            $queryParams['resultFormat'] = \common\models\caching\ModelCache::RETURN_TYPE_OBJECT;
            //$queryParams['offset'] = $offset;
            //$queryParams['limit'] = \common\models\PublicExamAttendance::ATTENDANCE_RECORD_LIMIT;
            $queryParams['examMonth'] = '04';
            $queryParams['examYear'] = '2019';
            $queryParams['orderBy'] = ['public_exam_attendance.student_name' => SORT_ASC, 'public_exam_attendance.course_code' => SORT_ASC, 'public_exam_attendance.subject_code' => SORT_ASC, 'public_exam_attendance.enrollment_no' => SORT_ASC];

            $attendanceData = \common\models\PublicExamAttendance::findBySubExamCenterCode($subExamCenter, $queryParams);

            if (empty($attendanceData) || $attendanceData === NULL) {
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }
            
            $finalData = [];
            foreach ($attendanceData as $record) {
                if(!isset($finalData[$record->enrollment_no])) {
                    $finalData[$record->enrollment_no]['name'] = $record->student_name;
                    $finalData[$record->enrollment_no]['photo'] = \common\models\StudentDocument::getStudentPhotoForPublicExamAttendance(['enrollmentNo' => $record->enrollment_no, 'courseCode' => $record->course_code]);
                    $finalData[$record->enrollment_no]['subject'][] = $record->subject_code;
                }
                else {
                    $finalData[$record->enrollment_no]['subject'][] = $record->subject_code;
                }
            }
            
            $success = 1;
            $htmlTemplate = $this->renderAjax('partials/_attendance_summary.php', ['attendanceData' => $finalData, 'offset' => $offset]);
            return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
        }
    }

    public function actionTmaReportSubjectWise()
    {
        $userConnection = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
        if ($userConnection == NULL || empty($userConnection['regional_code'])) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->regionalCenterCode = $userConnection['regional_code'];

        $queryParams = Yii::$app->request->queryParams;
        $params = [];
        if (isset($queryParams['subjectCode']) && !empty($queryParams['subjectCode'])) {
            $params['subjectCode'] = $queryParams['subjectCode'];
        }

        if (isset($queryParams['SubName']) && !empty($queryParams['SubName'])) {
            $params['SubName'] = $queryParams['SubName'];
        }

        if (isset($queryParams['studyCenterCode']) && !empty($queryParams['studyCenterCode'])) {
            $params['studyCenterCode'] = $queryParams['studyCenterCode'];
        }

        if (isset($queryParams['studyCenterName']) && !empty($queryParams['studyCenterName'])) {
            $params['studyCenterName'] = $queryParams['studyCenterName'];
        }

        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;

        
        $regionalCenterCode = $this->regionalCenterCode;
        //print_r($regionalCenterCode);die;
        $records = \common\models\Student::getTmaSubjectReportRcWise($regionalCenterCode, $params);
        // echo "<pre>";
        // print_r($records);die;
        return $this->render('rc-wise-tma-subject-report.php', [
                    'records' =>  $records
        ]);
    }
}
