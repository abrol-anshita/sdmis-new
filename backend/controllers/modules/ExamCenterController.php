<?php

namespace backend\controllers\modules;

use backend\models\MapPracticalCentreForm;
use common\models\Block;
use Yii;
use common\models\ExamCenter;
use common\models\caching\ModelCache;
use common\models\ExamCentrePractical;
use common\models\ExamCentrePracticalSubject;
use common\models\ExamOnDemand;
use common\models\AuthItem;
use components\Security;
/**
 * Description of ExamCenterController
 *
 * @author Pawan Kumar
 */
class ExamCenterController extends \backend\controllers\AdminController
{
    private $examCenterCode;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasModulePermission(AuthItem::EXAM_CENTER)) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

        // if (!Yii::$app->user->hasExamCenterRole()) {
        //     throw new \components\exceptions\AppException("Forbidden Access.");
        // }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id, ['notNullExamCenterCode' => TRUE]);
        if ($userConnectionModel === NULL || empty($userConnectionModel['exam_center_code'])) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

        $this->examCenterCode = $userConnectionModel['exam_center_code'];

        return parent::beforeAction($action);
    }

    public function actionIndex()
    { 
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $currentMonth = date('m-Y');
        $nextMonth = date('m-Y', strtotime('+1 month', time()));
        if (Yii::$app->request->isAjax) {
            $postDate = Yii::$app->request->post('date');
            $action = Yii::$app->request->post('action');
            if (empty($postDate) || empty($action)) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }

            $currentMonth = date('m-Y', strtotime($postDate));
            $nextMonth = ($action == 'next') ? date('m-Y', strtotime('+1 month', strtotime($postDate))) : date('m-Y', strtotime('-1 month', strtotime($postDate)));
        }

        $params = [
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $calendarExamDates = \common\models\ExamCenterCalendar::findByExamCenterCode($this->examCenterCode, $params);


        $queryParams = [$currentMonth, $nextMonth];
        sort($queryParams);
        if (Yii::$app->request->isAjax) {
            $calendar = $this->renderPartial('partials/_calendar.php', ['dates' => $queryParams, 'calendarDates' => $calendarExamDates, 'code' => $this->examCenterCode]);
            return \components\Helper::outputJsonResponse(['success' => 1, 'calendar' => $calendar]);
        }

        $examCenterParams = [
            'selectCols' => ['subject.name', 'exam_on_demand.*', 'count(exam_on_demand.id) as count', 'course.name AS courseName'],
            'confirmDate' => date('Y-m-d'),
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'joinStudent' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL,
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED,
            'enrollmentIsNotNull' => true,
            'groupBy' => 'exam_on_demand.subject_code'
        ];

        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($this->examCenterCode, $examCenterParams);

        $examCenterModel = ExamCenter::findByCode($this->examCenterCode);
        return $this->render('index', [
                    'calendarDates' => $calendarExamDates,
                    'dates' => $queryParams,
                    'todayExams' => $todayExamList,
                    'code' => $this->examCenterCode,
                    'examCenterModel' => $examCenterModel
        ]);
    }

    public function actionTodayExam()
    {
        // if (!Yii::$app->user->hasExamCenterRole()) {
        //     throw new \components\exceptions\AppException("Forbidden Access.");
        // }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['date']) || $postParams['date'] <= 0) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }


        $examCenterParams = [
            'selectCols' => ['subject.name', 'exam_on_demand.*', 'count(exam_on_demand.id) as count', 'course.name AS courseName'],
            'confirmDate' => date('Y-m-d', strtotime($postParams['date'])),
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'joinStudent' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL,
            'payStatus' => \common\models\Student::PAY_STATUS_PAID,
            'applicationStatus' => \common\models\Student::APPLICATION_STATUS_APPROVED,
            'enrollmentIsNotNull' => true,
            'groupBy' => 'exam_on_demand.subject_code'
        ];

        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($this->examCenterCode, $examCenterParams);
        $examCenterModel = ExamCenter::findByCode($this->examCenterCode);
        $template = $this->renderPartial('partials/_subject-list.php', ['exams' => $todayExamList, 'examCenterModel' => $examCenterModel]);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionSummary()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_SUMMARY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\search\ExamOnDemandSearch;
        $searchModel->exam_center_code = $this->examCenterCode;
        $searchModel->confirm_date = date('Y-m-d');
        $dataProvider = $searchModel->examCenterSearch(\Yii::$app->request->queryParams);

        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'examCentreCode' => $this->examCenterCode
        ]);
    }
    
    public function actionDownload($subjectCode)
    {
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
        if($networkCurrentTime < Yii::$app->params['paper.downloading.time']) {
            return $this->redirect(\yii\helpers\Url::toRoute(['modules/exam-center/summary']));
        }
        
        $params = [
            'confirmDate' => date('Y-m-d'),
            'subjectCode' => $subjectCode
        ];
        $model = \common\models\ExamOnDemand::findByExamCenterCode($this->examCenterCode, $params);
        if ($model == NULL) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $queryParams = [
            'date' => date('Y-m-d'),
            'isVerified' => \common\models\ExaminationPaper::IS_VERIFIED_YES
        ];
        $paperModel = \common\models\ExaminationPaper::findBySubjectId($subjectCode, $queryParams);
        if ($paperModel == NULL) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $this->logDownloadPapers($paperModel['id']);
        $response = Yii::$app->getResponse();
        $response->setDownloadHeaders($paperModel['filename'], 'application/pdf', FALSE);
        $response->content = base64_decode($paperModel['filecontent']);
    }

    public function actionDownloadAll()
    {
        $subjectCodes = Yii::$app->request->post('ids');
        if (!isset($subjectCodes) || empty($subjectCodes)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }
        
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
        if($networkCurrentTime < Yii::$app->params['paper.downloading.time']) {
            return $this->redirect(\yii\helpers\Url::toRoute(['modules/exam-center/summary']));
        }
        
        $zip = new \ZipArchive();
        $tempFile = tempnam('.', '');
        $zip->open($tempFile, \ZipArchive::CREATE);

        foreach ($subjectCodes as $subjectCode) {

            $params = [
                'confirmDate' => date('Y-m-d'),
                'subjectCode' => $subjectCode
            ];
            $model = \common\models\ExamOnDemand::findByExamCenterCode($this->examCenterCode, $params);
            if ($model == NULL) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }

            $queryParams = [
                'date' => date('Y-m-d'),
                'isVerified' => \common\models\ExaminationPaper::IS_VERIFIED_YES
            ];

            $paperModel = \common\models\ExaminationPaper::findBySubjectId($subjectCode, $queryParams);
            if ($paperModel == NULL) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }
            $this->logDownloadPapers($paperModel['id']);
            $zip->addFromString(basename($paperModel['filename']), base64_decode($paperModel['filecontent']));
        }

        $zip->close();
        $filename = 'examination-' . date('d-M-Y');
        header('Content-disposition: attachment; filename=' . $filename . '.zip');
        header('Content-type: application/zip');
        readfile($tempFile);
        exit;
    }

    private function logDownloadPapers($examinationPaperId)
    {
        try {
            $requestHeaders = Yii::$app->request->headers->toArray();
            $user_ip = \components\Helper::GetUserIp();

            $loggingParams = [
                'examination_paper_id' => $examinationPaperId,
                'user_id' => Yii::$app->user->id,
                'ipaddress' => $user_ip,
                'datetime' => date('Y-m-d H:i:s'),
                'useragent' => $requestHeaders['user-agent'][0]
            ];

            (new \common\models\DownloadExaminationPaper)->saveDownloadLogs($loggingParams);
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return TRUE;
    }
    
    /**
     * Action for attendacne 
     * @return type
     * @throws \components\exceptions\AppException
     */
    

    public function actionAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       $this->layout = false;
       $result = $this->_attendance();
       $unsorted = false;
       $examCenterModel = $result['examCenterModel'];
       $examCenterName = $result['examCenterName'];
       if (Yii::$app->request->isPost) {
        $course  = Yii::$app->request->post("course");
        if(empty($course)){
             throw new \components\exceptions\AppException(Yii::t('app', 'Please Select Course'));
        }
         return $this->render('attendance', [
             'examCenterModel' => $examCenterModel,
             'examCenterName' => $examCenterName,
             'unsorted' => $unsorted,
             'course' => $course
         ]);
     }
    }

    public function actionOdeAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_ODE_SUMMARY)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        return $this->render("exam-centre-attendance");
    }

     /**
     * Action for Unsorted attendacne 
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionUnsortedAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_UNSORTED_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
       $this->layout = false;
       $result = $this->_attendance();
       $unsorted = true;
       $examCenterModel = $result['examCenterModel'];
       $examCenterName = $result['examCenterName'];
       return $this->render('attendance', [
                    'examCenterModel' => $examCenterModel,
                    'examCenterName' => $examCenterName,
                    'unsorted' => $unsorted
        ]);
    }
    
    private function _attendance(){
        $this->layout = false;

        // if (!Yii::$app->user->hasExamCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        $params['joinUserConnection'] = true;
        $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $examCenterModel = \common\models\ExamCenter::findByUserId(Yii::$app->user->id, $params);

        if ($examCenterModel === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $params = [];
        $params['date'] = date('Y-m-d');
        $examCenterCalendar = \common\models\ExamCenterCalendar::findByExamCenterCode($this->examCenterCode, $params);

        if ($examCenterCalendar === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'There is no exam for you today!'));
        }

        if (date('H:i') < ExamCenter::ATTENDANCE_DOWNLOAD_TIME) {
            throw new \components\exceptions\AppException(Yii::t('app', 'The time is for download ' . ExamCenter::ATTENDANCE_DOWNLOAD_TIME));
        }

        $examCenterName = $this->__generateExamCenterName($examCenterModel);
        $result['examCenterModel'] = $examCenterModel;
        $result['examCenterName'] = $examCenterName;
        return $result;
        
    }
    
    /**
     * Action for practical attendance sheet
     * @param type $pdf
     * @param type $start
     * @param type $end
     * @return type
     * @throws \components\exceptions\AppException
     */
    public function actionPracticalAttendance($pdf = NULL, $start = NULL, $end = NULL, $course = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_PRACTICAL_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasExamCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

        if(isset($pdf) && !empty($pdf)) {

            $this->layout = false;
            if(empty($start) || empty($end) || empty($course)) {
                throw new \components\exceptions\AppException(Yii::t('app', 'From and To date are required!'));
            }
            else if(strtotime($start) > strtotime($end)) {
                
                throw new \components\exceptions\AppException(Yii::t('app', 'From never large to date!'));
            }
            else if(strtotime($end) > time()) {
                throw new \components\exceptions\AppException(Yii::t('app', "You can't download future dates attendance!"));
            }

            // exam-center detail
            $params = [];
            $params['joinUserConnection'] = true;
            $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
            $examCenterModel = \common\models\ExamCenter::findByUserId(Yii::$app->user->id, $params);

            if ($examCenterModel === NULL) {
                throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
            }

            $examCenterName = $this->__generateExamCenterName($examCenterModel);
            return $this->render('attendance', [
                'examCenterModel' => $examCenterModel,
                'examCenterName' => $examCenterName,
                'isPractical' => $pdf,
                'startDate' => $start,
                'toDate' => $end,
                'course' => $course,
                'unsorted' => false
            ]);

        }

        return $this->render('practical-attendance');
    }
    
    /**
     * Ajax function for getting attendence data
     * @param type $page
     * @param type $practical
     * @param type $startDate
     * @param type $toDate
     * @return type
     */
    public function actionAttendanceGetData($page = NULL, $practical = NULL, $startDate = NULL, $toDate = NULL, $course = NULL, $unsorted = false)
    {
        if (Yii::$app->request->isAjax) {
            $offset =  ($page == 0) ? $page : ($page * ExamCenter::ATTENDANCE_RECORD_LIMIT);

            $queryParams = [];
            $queryParams['offset'] = $offset;
            $queryParams['limit'] = ExamCenter::ATTENDANCE_RECORD_LIMIT;
            if(isset($practical) && $practical == \common\models\Subject::IS_PRACTICAL_YES) {
                $queryParams['subjectIsPractical'] = \common\models\Subject::IS_PRACTICAL_YES;
                $queryParams['confirmFromDate'] = $startDate;
                $queryParams['confirmToDate'] = $toDate;
            }
            else {
                $queryParams['confirmDate'] = date('Y-m-d');
            }

            if((isset($course) && !empty($course )) && ($course != ModelCache::RETURN_ALL)){
                $queryParams['course'] = $course;
            }

            $examOnDemandModel = $this->_attenanceData($queryParams, $unsorted);

            if(empty($examOnDemandModel) || $examOnDemandModel === NULL) {
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            $success = 1;
            $htmlTemplate = $this->renderAjax('partials/_attendance_summary.php', [ 'examOnDemandModel' => $examOnDemandModel, 'offset' => $offset]);
            return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);        
        }
    }
    
    /**
     * common function for getting attendance data
     * @param type $queryParams
     * @return type
     */
    private function _attenanceData($queryParams = [], $unsorted = false) {
        $params = [];
        $params['joinUserConnection'] = true;
        $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $examCenterModel = ExamCenter::findByUserId(Yii::$app->user->id, $params);
        
        
        $queryParams['resultCount'] = ModelCache::RETURN_ALL;
        $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $queryParams['joinStudent'] = 'student';
        $queryParams['joinSubject'] = 'subject';
        $queryParams['joinCourse'] = 'course';
        $queryParams['examCenterCode'] = $examCenterModel->code;
        if(!$unsorted){
           $queryParams['orderBy'] = ['subject.code' => SORT_ASC, 'course.code' => SORT_ASC, 'student.id' => SORT_ASC]; 
        }
        $queryParams['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $queryParams['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;;
        $queryParams['enrollmentIsNotNull'] = true;
        //print_r($queryParams);exit;
//        $queryParams['groupBy'] = 'exam_on_demand.student_id';
        
        return \common\models\ExamOnDemand::findByExamCenterCode($examCenterModel->code, $queryParams);
    }

    private function __generateExamCenterName($model)
    {

        $address1 = (!empty($model->address1)) ? ($model->address1 . ', ') : '';
        $address2 = (!empty($model->address2)) ? ($model->address2 . ', ') : '';
        $address3 = (!empty($model->address3)) ? ($model->address3 . ', ') : '';
        $district = (isset($model->district_code->name)) ? $model->district_code->name . ', ' : '';
        $state = (isset($model->state_code->name)) ? $model->state_code->name . ', ' : '';
        $pincode = (isset($model->pincode)) ? ' - ' . ($model->pincode) : '';
        return $model->name . '&nbsp;&nbsp;&nbsp;' . $address1 . $address2 . $address3 . $district . $state . $pincode;
    }
    
    /**
     * Export Attendance with csv
     * @param type $pdf
     * @param type $start
     * @param type $end
     * @throws \components\exceptions\AppException
     */
    public function actionCsvAttendance($pdf = NULL, $start = NULL, $end = NULL)
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_CSV_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasExamCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        try {
            
            $queryParams = [];
            if(isset($pdf) && $pdf == \common\models\Subject::IS_PRACTICAL_YES) {
                $queryParams['subjectIsPractical'] = \common\models\Subject::IS_PRACTICAL_YES;
                $queryParams['confirmFromDate'] = $start;
                $queryParams['confirmToDate'] = $end;
            }
            else {
                $queryParams['confirmDate'] = date('Y-m-d');
            }
            
           
            $examOnDemandModel = $this->_attenanceData($queryParams);
            
            $this->_generateCsv($examOnDemandModel);
        }
        catch (\Exception $ex) { 
           throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
   /**
    * 
    * @throws \components\exceptions\AppException
    */
    public function actionCsvUnsortedAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_CSV_UNSORTED_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasExamCenterRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        
        try {
            
            $queryParams['confirmDate'] = date('Y-m-d');
           
            $examOnDemandModel = $this->_attenanceData($queryParams, TRUE);
            
            $this->_generateCsv($examOnDemandModel);
        }
        catch (\Exception $ex) { 
           throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    /**
     * common function for generating csv
     * @param type $examOnDemandModel
     */
    private function _generateCsv($examOnDemandModel){
        $output = "";
        $headerFields = ['SNo','Enrollment No','Name','Medium','Subject Code & Name','AB No.','Signature'];

        for ($f = 0; $f < count($headerFields); $f++):
            $output .= '"' . $headerFields[$f] . '",';
        endfor;
        $output .="\r\n";

        $i = 1;
        $ids = '';
        foreach($examOnDemandModel as $data) {

            $medium = (isset($record->student->medium_code->name)) ? $record->student->medium_code->name : '';

            $output .= '"'.$i++.'",';
            $output .= '"'.$data->student->enrollment_no.'",';
            $output .= '"'.$data->student->name.'",';
            $output .= '"'.$medium.'",';
            $output .= '"'.$data->subjectCode->code.'-'.$data->subjectCode->name.'",';
            $output .= '"",';
            $output .= '""';

            $output .= "\r\n";
        }

        $filename = 'attendance_'.date('d-m-Y'). '_'.date('h_i_s'). '.csv';

        header('Content0-type: text/csv');
        header('Content-Disposition: attachment; filename='.$filename);
        echo $output;die;
    }
    
    public function actionQrCode()
    {
        $accessToken = Yii::$app->user->identity->access_token;
        if (empty($accessToken)) {
            $accessToken = Yii::$app->getSecurity()->generateRandomString();
            $userModel = \common\models\User::findById(Yii::$app->user->id, ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
            if ($userModel == NULL) {
                throw new \components\exceptions\AppException("Forbidden access.");
            }
            $userModel->access_token = $accessToken;
            $userModel->save(TRUE, ['access_token']);
        }

        $qrParams = \yii\helpers\Json::encode([
                    'token' => $accessToken,
                    'examCenterCode' => $this->examCenterCode
        ]);

        $qrcode = Yii::$app->get('qrcode');
        Yii::$app->response->format = \yii\web\Response::FORMAT_RAW;
        Yii::$app->response->headers->add('Content-Type', $qrcode->getContentType());
        return $qrcode->setText($qrParams)
                        ->setSize(500)
                        ->setMargin(5)
                        ->writeString();
    }
    
    public function actionMarkAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_MARKED_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $searchModel = new \common\models\search\ExamOnDemandSearch;
        $searchModel->exam_center_code = $this->examCenterCode;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        return $this->render('_mark-attendance', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'examCenterCode' => $this->examCenterCode
        ]);
    }
    
    public function actionMarked()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_MARKED)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        if (!Yii::$app->request->isPost) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $publicExamFormat = Yii::$app->params['public.exam'];
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i', Yii::$app->timeZone, 'UTC');
        if ($networkCurrentTime < $publicExamFormat['startTime']['24Format'] || $networkCurrentTime > $publicExamFormat['endTime']['24Format']) {
            $this->setErrorMessage("Sorry, Currently we are not allow to mark student(s) attendance. System allow to mark student(s) attendance betweem ".$publicExamFormat['startTime']['12Format']." - ".$publicExamFormat['endTime']['12Format']);
            return $this->redirect(\yii\helpers\Url::toRoute(['/modules/exam-center/mark-attendance']));
        }

        $postParams = Yii::$app->request->post();
        if (empty($postParams['attendance'])) {
            $this->setErrorMessage("Student attendance data cannot be blank.");
            return $this->redirect(\yii\helpers\Url::toRoute(['/modules/exam-center/mark-attendance']));
        }

        $studentList = [];
        foreach ($postParams['attendance'] as $id => $status) {
            $studentList[] = [
                'id' => $id,
                'attendance' => $status,
            ];
        }
        
        $model = new \common\models\StudentExamAttendanceForm;
        if (!$model->saveOndemand($studentList)) {
            $this->setErrorMessage("Sorry, Student attendance cannot be updated please try again.");
        }
        else {
            $this->setSuccessMessage("Success! Student attendance marked successfully.");
        }

        return $this->redirect(\yii\helpers\Url::toRoute(['/modules/exam-center/mark-attendance']));
    }

    public function actionGetStreamSubject()
    {
        if (Yii::$app->request->isAjax) {
            $code = $this->examCenterCode;
            $encstreamCode = Yii::$app->request->post('streamCode');
            $streamCode = Security::cryptoAesDecrypt($encstreamCode, Yii::$app->params['hashKey']);
            
            if(empty($code) || empty($streamCode)){
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }

            $activeBlockDate = Block::getActiveBlockDate($streamCode);
            $queryParams = [
                'academicYearCode' => $activeBlockDate['academic_year_code'],
                'examCenterCode' => $code,
                'blockCode' => $activeBlockDate['block_code'],
                'subjectIsPractical' => 1
            ];
            $subjectList = ExamOnDemand::getSubjectDropdown($queryParams);
            if(!empty($subjectList)){
                $subjectDropdown = $this->renderPartial('/common/dropdown-list/_dropdown.php', ['dropdownArr' => $subjectList, 'prompt' => 'Select Subject']);
                return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $subjectDropdown]); 
            }

            return \components\Helper::outputJsonResponse(['success' => 0]); 
        }

        return \components\Helper::outputJsonResponse(['success' => 0]); 
    }

    public function actionGetPracticalStudentData()
    {
        if (Yii::$app->request->isAjax) {
            $code = $this->examCenterCode;
            $encsubjectCode = Yii::$app->request->post('subjectCode');
            $encstreamCode = Yii::$app->request->post('streamCode');

            $subjectCode = Security::cryptoAesDecrypt($encsubjectCode, Yii::$app->params['hashKey']);
            $streamCode = Security::cryptoAesDecrypt($encstreamCode, Yii::$app->params['hashKey']);

            if(empty($code) || empty($subjectCode) || empty($streamCode)){
                return \components\Helper::outputJsonResponse(['success' => 0]);
            }
            $activeBlockDate = Block::getActiveBlockDate($streamCode);
            $queryParams = [
                'academicYearCode' => $activeBlockDate['academic_year_code'],
                'examCenterCode' => $code,
                'blockCode' => $activeBlockDate['block_code'],
                'subjectCode' => $subjectCode,
                'isNotPracticalAssign' => true,
            ];
            $studentList = ExamOnDemand::getStudentDropdown($queryParams);
            if(!empty($studentList)){
                $studentDropdown = $this->renderPartial('partials/_student_list_for_practical.php', ['list' => $studentList, 'prompt' => 'Select Student']);
            }

            $examCentreData = ExamCenter::findByCode($this->examCenterCode);
            $practicalCetreList = ExamCentrePractical::getExamCenterDropdown(['regionalCode' => $examCentreData['regional_code'],'joinExamCentrePracticalSubject' => true ,'subjectCode' => $subjectCode]);
            if(!empty($practicalCetreList)){
                $practicalDropdown = $this->renderPartial('/common/dropdown-list/_dropdown.php', ['dropdownArr' => $practicalCetreList, 'prompt' => 'Select Practical Centre']);
            }

            return \components\Helper::outputJsonResponse(['success' => 1, 'practicalCentre' => $practicalDropdown, 'studentList' => $studentDropdown]); 

        }
        return \components\Helper::outputJsonResponse(['success' => 0]); 
    }

    public function actionMapPracticalCentre()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_MAP_PRACTICAL_CENTRE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new MapPracticalCentreForm;
        $model->examCentreCode = $this->examCenterCode;

        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();
            if($model->load($postParams) && $model->validate() && $model->save()){
                $this->setSuccessMessage('Practical Exam Center added successfully.');
            }
        }

        return $this->render('map-practical-centre', ['model' => $model]);
    }

    public function actionOdePracticalList()
    {
        if (!Yii::$app->user->can(AuthItem::EXAM_CENTER_ODE_PRACTICAL_LIST)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new ExamOnDemand;
        $model->exam_center_code = $this->examCenterCode;
        if(Yii::$app->request->isPost){
            $postParams = Yii::$app->request->post();
            $subjectCode = $postParams['ExamOnDemand']['subject_code'];
            $streamCode = $postParams['ExamOnDemand']['block_code'];
            $fromDate = $postParams['ExamOnDemand']['from_date'];
            $toDate = $postParams['ExamOnDemand']['to_date'];
            if(!empty($streamCode)){
                $activeBlockDate = Block::getActiveBlockDate($streamCode);
                $queryParams = [
                    'selectCols' => [
                        'exam_on_demand.*',
                        'exam_centre_practical.code',
                        'exam_centre_practical.name as pracName',
                        'exam_centre_practical.address as pracAdd',
                        'exam_centre_practical.address1 as pracAdd1',
                        'exam_centre_practical.address2 as pracAdd2',
                    ],
                    'joinExamCentrePractical' => true,
                    'academicYearCode' => $activeBlockDate['academic_year_code'],
                    'blockCode' => $activeBlockDate['block_code'],
                    'subjectCode' => $subjectCode,
                    'orderBy' => [
                        'practical_centre_code' => SORT_ASC,
                        'student_id' => SORT_ASC
                    ],
                    'isPracticalAssign' => true,
                    'resultCount' => ModelCache::RETURN_ALL,
                ];
                $qParams = [
                    'academicYearCode' => $activeBlockDate['academic_year_code'],
                    'examCenterCode' => $this->examCenterCode,
                    'blockCode' => $activeBlockDate['block_code'],
                    'subjectIsPractical' => 1,
                    'confirmFromDate' => $fromDate,
                    'confirmToDate' => $toDate
                ];
                $subjectList = ExamOnDemand::getSubjectDropdown($qParams);
                $examOnDemandModel = ExamOnDemand::findByExamCenterCode($this->examCenterCode, $queryParams);
                $queryParams['examCenterCode'] = $this->examCenterCode;
                $studentList = ExamOnDemand::getStudentDropdown($queryParams);
                $examCentreData = ExamCenter::findByCode($this->examCenterCode);
                $practicalCetreList = ExamCentrePractical::getExamCenterDropdown(['regionalCode' => $examCentreData['regional_code'],'joinExamCentrePracticalSubject' => true ,'subjectCode' => $subjectCode]);
                return $this->renderPartial('@common/views/exam-center/student-practical-list',[
                    'list' => $examOnDemandModel,
                    'practicalCenter' => $practicalCetreList,
                    'studentList' => $studentList,
                    'subjectList' => $subjectList
                ]);

            }else{
                $this->setErrorMessage("Sorry, Please Select the Course.");
            }
            
            
        }
        return $this->render('exam-practical-list', ['model' => $model]);
    }
}
