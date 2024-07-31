<?php

namespace backend\controllers\exam;

use Yii;
use common\models\PublicExamAttendance;
use common\models\caching\ModelCache;
use common\models\AuthItem;
use components\Security;

/**
 * Description of AttendanceController
 *
 * @author Pawan
 */
class AttendanceController extends \backend\controllers\AdminController
{

    private $publicExamCenterCode;
    private $publicExamCenterId;
    
    public function beforeAction($action)
    {
        if(!Yii::$app->user->hasModulePermission(AuthItem::MODULE_ATTENDANCE)){
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access')); 
        }
    //    if (!Yii::$app->user->hasPublicExamCenterRole() && !Yii::$app->user->hasAdminRole()) {
    //        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
    //    }

        if (Yii::$app->user->hasPublicExamCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['public_exam_center_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->publicExamCenterCode = $userConnectionModel['public_exam_center_code'];
            
            $publicExamCenterModel = \common\models\PublicExamCenter::findByCode($this->publicExamCenterCode, [
                'examYear' => Yii::$app->params['examYear']
            ]);
            if(empty($publicExamCenterModel)){
                throw new \components\exceptions\AppException('Invalid Public exam center code');
            }
            
            $this->publicExamCenterId = $publicExamCenterModel['id'];
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::ATTENDANCE_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasPublicExamCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        $searchModel = new \common\models\search\StudentExamAttendanceSearch;
        $searchModel->public_exam_center_code = $this->publicExamCenterCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'publicExamCenterCode' => $this->publicExamCenterCode,
                    'publicExamCenterId' => $this->publicExamCenterId,
        ]);
    }

    public function actionMarked()
    {
        if (!Yii::$app->user->can(AuthItem::ATTENDANCE_MARKED)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasPublicExamCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if (!Yii::$app->request->isPost) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $publicExamFormat = Yii::$app->params['public.exam'];
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
        if ($networkCurrentTime < $publicExamFormat['startTime']['24Format'] || $networkCurrentTime > $publicExamFormat['endTime']['24Format']) {
            $this->setErrorMessage("Sorry, Currently we are not allow to mark student(s) attendance. System allow to mark student(s) attendance betweem ".$publicExamFormat['startTime']['12Format']." - ".$publicExamFormat['endTime']['12Format']);
            return $this->redirect(\yii\helpers\Url::toRoute(['exam/attendance']));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['attendance'])) {
            $this->setErrorMessage("Student attendance data cannot be blank.");
            return $this->redirect(\yii\helpers\Url::toRoute(['exam/attendance']));
        }

        $studentList = [];
        foreach ($postParams['attendance'] as $id => $status) {
            $studentList[] = [
                'id' => $id,
                'attendance' => $status,
            ];
        }
        
        $model = new \common\models\StudentExamAttendanceForm;
        if (!$model->save($studentList)) {
            $this->setErrorMessage("Sorry, Student attendance cannot be updated please try again.");
        }
        else {
            $this->setSuccessMessage("Success! Student attendance marked successfully.");
        }

        return $this->redirect(\yii\helpers\Url::toRoute(['exam/attendance']));
    }

    /**
     * download attendance sheet
     * @param type $subExamCenterCode
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionDownload()
    {
        if (!Yii::$app->user->can(AuthItem::ATTENDANCE_DOWNLOAD)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasPublicExamCenterRole() && !Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (Yii::$app->request->isPost) {
            $this->layout = false;
            $postParams = Yii::$app->request->post();
            if (!empty($postParams['subExamCenterCode'])) {
                return $this->render('download', [
                    'subExamCenterCode' => $postParams['subExamCenterCode'],
                    'gender' => isset($postParams['gender']) ? $postParams['gender'] : ''
                ]);
            }
        }
        
        $publicExamCenterModel = \common\models\PublicExamCenter::findByCode($this->publicExamCenterCode, [
            'examYear' => Yii::$app->params['examYear']
        ]);
        if ($publicExamCenterModel == NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $params = [];
        $params['publicExamCenterId'] = $publicExamCenterModel['id'];
        $subExamCenterList = \common\models\PublicSubExamCenter::getExamCenterCodeDropdown($params);

        return $this->render('download-filter', [
            'subExamCenterList' => $subExamCenterList,
            'publicExamCenterModel' => $publicExamCenterModel
        ]);
    }

    /**
     * download attendance sheet
     * @param type $subExamCenterCode
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionDownloadAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::DOWNLOAD_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if (Yii::$app->request->isPost) {
            $this->layout = false;
            $postParams = Yii::$app->request->post();
            if (!empty($postParams['subExamCenterCode'])) {
                return $this->render('download', [
                            'subExamCenterCode' => $postParams['subExamCenterCode']
                ]);
            }
        }

        return $this->render('download-filter');
    }

    /**
     * ajax action get attendance data
     * @param type $page
     * @param type $subExamCenter
     * @return type
     */
    public function actionAttendanceGetData($page = NULL, $subExamCenter, $gender = NULL)
    {
        // if (!Yii::$app->user->hasPublicExamCenterRole() && !Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (Yii::$app->request->isAjax) {
            $offset = ($page == 0) ? $page : ($page * PublicExamAttendance::ATTENDANCE_RECORD_LIMIT);

            $queryParams['publicExamCenterCode'] = $this->publicExamCenterCode;
            $queryParams['resultCount'] = ModelCache::RETURN_ALL;
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
            $queryParams['offset'] = $offset;
            $queryParams['limit'] = PublicExamAttendance::ATTENDANCE_RECORD_LIMIT;
            $queryParams['examDate'] = date('Y-m-d');
            $queryParams['orderBy'] = ['public_exam_attendance.course_code' => SORT_ASC];
            
            $publicExamCenterModel = \common\models\PublicExamCenter::findByCode($this->publicExamCenterCode, [
                'examYear' => Yii::$app->params['examYear']
            ]);
            
            if(isset($publicExamCenterModel['public_exam_center_type']) 
                    && !empty($publicExamCenterModel['public_exam_center_type'])
                    && !empty($gender)) {
                $queryParams['joinStudent'] = 'innerJoin';
                $queryParams['gender'] = ($gender == \common\models\Student::GENDER_MALE) ? [\common\models\Student::GENDER_MALE, \common\models\Student::GENDER_TRANSGENDER] : $gender;
            }
            
            $attendanceData = PublicExamAttendance::findBySubExamCenterCode($subExamCenter, $queryParams);

            if (empty($attendanceData) || $attendanceData === NULL) {
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            $success = 1;
            $htmlTemplate = $this->renderAjax('partials/_attendance_summary.php', ['attendanceData' => $attendanceData, 'offset' => $offset]);
            return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);
        }
    }

    /**
     * 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionGetSubExamCenter()
    {
        // if (!Yii::$app->user->hasPublicExamCenterRole() && !Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            $regionalCode = Security::cryptoAesDecrypt($postData['regionalCode'], Yii::$app->params['hashKey']);
            if (empty($regionalCode)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $params = [
                'regionalCode' => $regionalCode,
                'joinPublicExamCenter' => 'innerJoin'
            ];

            $subExamCenter = \common\models\PublicSubExamCenter::getExamCenterCodeDropdown($params);

            $str = '';
            if (!empty($subExamCenter)) {
                $str .= "<option value=''>Select Sub Exam Center</option>";
                foreach ($subExamCenter as $key => $examCenter) {
                    $str .= "<option value='" . $key . "'>" . $examCenter . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select Sub Exam Center</option>";
            }

            $success = 1;
            return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $str]);
        }
    }

    public function actionExport()
    {
        if (!Yii::$app->user->can(AuthItem::ATTENDANCE_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasPublicExamCenterRole() && !Yii::$app->user->hasAdminRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        $model = new \common\models\search\StudentExamAttendanceSearch;
        $searchParams = \Yii::$app->request->queryParams;
        $code = $searchParams['StudentExamAttendanceSearch']['code'];
        $model->public_exam_center_code = $this->publicExamCenterCode;
        $studentsData = $model->search($searchParams);
        $students = $studentsData->getModels();

        return $this->renderPartial('attendance-export', [
                    'students' => $students,
                    'code' => !empty($code) ? $code : $this->publicExamCenterCode
        ]);
    }
    
    public function actionFreezeAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::ATTENDANCE_FREEZE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
//        if (!Yii::$app->user->hasPublicExamCenterRole() && !Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasExamCenterRole()) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
        $notMarkedStudents = PublicExamAttendance::findByExamCenterCode($this->publicExamCenterCode, [
            'examDate' => date('Y-m-d'),
            'existOnly' => true,
            'attendanceIsNull' => true
        ]);
        if($notMarkedStudents === true){
            throw new \components\exceptions\AppException('Please save the attendance of all the student, then freez the attendance.');
        }
        
        $result = PublicExamAttendance::FreezeAttendance([
            'publicExamCenterCode' => $this->publicExamCenterCode,
            'publicExamCenterId' => $this->publicExamCenterId,
            'examDate' => date('Y-m-d')
        ]);
        
        if($result == false){
            throw new \components\exceptions\AppException('Something went wrong while saving the data');
        }
        
        return \components\Helper::outputJsonResponse(['success' => 1]);
        
    }

}
