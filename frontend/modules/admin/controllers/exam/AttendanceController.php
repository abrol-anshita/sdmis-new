<?php

namespace frontend\modules\admin\controllers\exam;

use Yii;
use common\models\StudentExamAttendance;
use common\models\caching\ModelCache;

/**
 * Description of AttendanceController
 *
 * @author Pawan
 */
class AttendanceController extends \frontend\modules\admin\controllers\AdminController
{

    private $publicExamCenterCode;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasPublicExamCenterRole() && !Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if(Yii::$app->user->hasPublicExamCenterRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['public_exam_center_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }

            $this->publicExamCenterCode = $userConnectionModel['public_exam_center_code'];
        }
        return parent::beforeAction($action);
    }
    
    public function actionIndex()
    {
        if (!Yii::$app->user->hasPublicExamCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\search\StudentExamAttendanceSearch;
        $searchModel->exam_center_code = $this->publicExamCenterCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'publicExamCenterCode' => $this->publicExamCenterCode
        ]);
    }
    
    public function actionMarked()
    {
        if (!Yii::$app->user->hasPublicExamCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        if (!Yii::$app->request->isPost) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['attendance'])) {
            $this->setErrorMessage("Student attendance data cannot be empty.");
            return $this->redirect(\yii\helpers\Url::toRoute(['exam/attendance']));
        }

        $studentList = [];
        foreach ($postParams['attendance'] as $enrollment => $status) {
            $studentList[]= [
                'enrollmentNo' => $enrollment,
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
        if (Yii::$app->request->isPost) {
            $this->layout = false;
            $postParams = Yii::$app->request->post();
            if (empty($postParams['examCenterCode'])) {
                return $this->render('download', [
                    'subExamCenterCode' => $postParams['subExamCenterCode']
                ]);
            }
        }
        
        $params = [];
        $params['publicExamCenterCode'] = $this->publicExamCenterCode;
        $subExamCenterList = \common\models\PublicSubExamCenter::getExamCenterCodeDropdown($params);
        
        return $this->render('download-filter', [
            'subExamCenterList' => $subExamCenterList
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
        if (Yii::$app->request->isPost) {
            $this->layout = false;
            $postParams = Yii::$app->request->post();
            if (empty($postParams['examCenterCode'])) {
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
    public function actionAttendanceGetData($page = NULL, $subExamCenter)
    {
        if (Yii::$app->request->isAjax) {
            $offset =  ($page == 0) ? $page : ($page * StudentExamAttendance::ATTENDANCE_RECORD_LIMIT);

            $queryParams = [];
            $queryParams['resultCount'] = ModelCache::RETURN_ALL;
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
            $queryParams['offset'] = $offset;
            $queryParams['limit'] = StudentExamAttendance::ATTENDANCE_RECORD_LIMIT;
            $queryParams['examDate'] = date('Y-m-d');
            $queryParams['examCenterCode'] = $subExamCenter;
            $queryParams['orderBy'] = ['st_exam_attendance.course_code' => SORT_ASC];
            
            $attendanceData = \common\models\StudentExamAttendance::findByParentExamCenterCode($this->publicExamCenterCode, $queryParams);

            if(empty($attendanceData) || $attendanceData === NULL) {
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            $success = 1;
            $htmlTemplate = $this->renderAjax('partials/_attendance_summary.php', [ 'attendanceData' => $attendanceData, 'offset' => $offset]);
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
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['regionalCode'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $params = [
                'regionalCode' => $postData['regionalCode']
            ];
            
            $states = \common\models\PublicSubExamCenter::getExamCenterCodeDropdown($params);
            $str = '';
            if (!empty($states)) {
                $str .= "<option value=''>Select State/UT</option>";
                foreach ($states as $key => $state) {
                    $str .= "<option value='" . $key . "'>" . $state . "</option>";
                }
            } else {
                $str .= "<option value=''>Select State/UT</option>";
            }

            return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $str]);
        }
    }

}
