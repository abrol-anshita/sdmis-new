<?php

namespace backend\controllers\modules;
use common\models\AuthItem;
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
        if (!Yii::$app->user->hasModulePermission(AuthItem::MODULE_REGIONAL)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return parent::beforeAction($action);
    }

    /**
     * ProcessING student data for display in a common format
     * @param array $students
     * @param string $groupByKey
     * @return array
     */
    private function processStudentData($students, $groupByKey) {
        $list = [];
        foreach ($students as $student) {
            $studentCourseCode = $student[$groupByKey];
            $list[$studentCourseCode]['name'] = $student['name'];
            $list[$studentCourseCode]['total'] = (isset($list[$studentCourseCode]['total'])) ? $list[$studentCourseCode]['total'] + $student['total'] : $student['total'];
            if ($student['pay_status']) {
                $list[$studentCourseCode]['paid'] = (isset($list[$studentCourseCode]['paid'])) ? $list[$studentCourseCode]['paid'] + $student['total'] : $student['total'];
            } else {
                $list[$studentCourseCode]['unpaid'] = (isset($list[$studentCourseCode]['unpaid'])) ? $list[$studentCourseCode]['unpaid'] + $student['total'] : $student['total'];
            }
            $status = \common\models\Student::getApplicationStatusNameById([
                'application_status' => $student['application_status'], 
                'pay_status' => $student['pay_status']
            ]);
            $list[$studentCourseCode][$status] = (isset($list[$studentCourseCode][$status])) ? $list[$studentCourseCode][$status] + $student['total'] : $student['total'];
        }
        return $list;
    }

    public function actionIndex()
    {
        $this->checkPermission(AuthItem::REGIONAL_VIEW);

        if (!Yii::$app->user->hasRegionalCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $totalStudentModel = \common\models\Student::getStudentGroupByCourse();
        $list = ($totalStudentModel !== NULL) ? $this->processStudentData($totalStudentModel, 'course_code') : [];

        return $this->render('index', [
            'totalStudentModel' => $list
        ]);
    }

    public function actionStudyCenter($code)
    {
        $this->checkPermission(AuthItem::REGIONAL_STUDY_CENTER);
        
        if (!Yii::$app->user->hasRegionalCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $courseModel = \common\models\Course::findByCode($code);
        if ($courseModel === NULL) {
            throw new \components\exceptions\AppException("Sorry, You are trying to access course doesn't exists or deleted.");
        }

        $totalStudentModel = \common\models\Student::getStudentStudyCenter($courseModel['code']);
        $list = ($totalStudentModel !== NULL) ? $this->processStudentData($totalStudentModel, 'study_center_id') : [];

        return $this->render('study-center', [
            'totalStudentModel' => $list
        ]);
    }
    
    public function actionPublicExamCenter() 
    {
        $this->checkPermission(AuthItem::PUBLIC_EXAM_CENTER);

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
        $this->checkPermission(AuthItem::SUB_EXAM_CENTER);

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
    public function actionAttendanceGetData($page = 0, $publicExamCenter, $subExamCenter)
    {
        if (!Yii::$app->user->hasRegionalCenterRole() && !Yii::$app->user->hasAdminRole() 
                && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasMakerRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if (Yii::$app->request->isAjax) {
            $offset = ($page == 0) ? $page : ((int)$page * \common\models\PublicExamAttendance::ATTENDANCE_RECORD_LIMIT);
            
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

    
}
