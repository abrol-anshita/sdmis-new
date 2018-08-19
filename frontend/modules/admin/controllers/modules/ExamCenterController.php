<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use common\models\ExamCenter;
use common\models\caching\ModelCache;

/**
 * Description of ExamCenterController
 *
 * @author Pawan Kumar
 */
class ExamCenterController extends \frontend\modules\admin\controllers\AdminController
{
    private $examCenterCode;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasExamCenterRole()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

        $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id, ['notNullExamCenterCode' => TRUE]);
        if ($userConnectionModel === NULL || empty($userConnectionModel['exam_center_code'])) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

        $this->examCenterCode = $userConnectionModel['exam_center_code'];

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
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
            'selectCols' => ['subject.name', 'exam_on_demand.*', 'course.name AS courseName'],
            'confirmDate' => date('Y-m-d'),
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];

        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($this->examCenterCode, $examCenterParams);

        return $this->render('index', [
                    'calendarDates' => $calendarExamDates,
                    'dates' => $queryParams,
                    'todayExams' => $todayExamList,
                    'code' => $this->examCenterCode
        ]);
    }

    public function actionTodayExam()
    {
        if (!Yii::$app->user->hasExamCenterRole()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

        $postParams = Yii::$app->request->post();
        if (!isset($postParams['date']) || $postParams['date'] <= 0) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }


        $examCenterParams = [
            'selectCols' => ['subject.name', 'exam_on_demand.*', 'course.name AS courseName'],
            'confirmDate' => $postParams['date'],
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'resultCount' => ModelCache::RETURN_ALL
        ];

        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($this->examCenterCode, $examCenterParams);
        $template = $this->renderPartial('partials/_subject-list.php', ['exams' => $todayExamList]);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionSummary()
    {
        $searchModel = new \common\models\search\ExamOnDemandSearch;
        $searchModel->exam_center_code = $this->examCenterCode;
        $searchModel->confirm_date = date('Y-m-d');
        $dataProvider = $searchModel->examCenterSearch(\Yii::$app->request->queryParams);

        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionDownload($subjectCode)
    {
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'h:i A', Yii::$app->timeZone, 'UTC');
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
        
        $networkCurrentTime = \components\Helper::convertNetworkTimeZone(time(), 'H:i A', Yii::$app->timeZone, 'UTC');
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

    public function actionAttendance()
    {
        $this->layout = false;

        if (!Yii::$app->user->hasExamCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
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
        return $this->render('attendance', [
                    'examCenterModel' => $examCenterModel,
                    'examCenterName' => $examCenterName
        ]);
    }

    /**
     *  get practical attendance
     */
    public function actionPracticalAttendance($pdf = NULL, $start = NULL, $end = NULL)
    {
        if (!Yii::$app->user->hasExamCenterRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if(isset($pdf) && !empty($pdf)) {

            $this->layout = false;
            if(empty($start) || empty($end)) {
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
                'toDate' => $end
            ]);

        }

        return $this->render('practical-attendance');
    }

    public function actionAttendanceGetData($page = NULL, $practical = NULL, $startDate = NULL, $toDate = NULL)
    {
        $offset =  ($page == 0) ? $page : ($page * ExamCenter::ATTENDANCE_RECORD_LIMIT);

        $params = [];
        $params['joinUserConnection'] = true;
        $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $examCenterModel = ExamCenter::findByUserId(Yii::$app->user->id, $params);
        
        $queryParams = [];
        $queryParams['resultCount'] = ModelCache::RETURN_ALL;
        $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $queryParams['joinStudent'] = 'student';
        $queryParams['joinSubject'] = 'subject';
        $queryParams['joinCourse'] = 'course';
        $queryParams['examCenterCode'] = $examCenterModel->code;
        $queryParams['offset'] = $offset;
        $queryParams['limit'] = ExamCenter::ATTENDANCE_RECORD_LIMIT;
        $queryParams['orderBy'] = ['subject.code' => SORT_ASC, 'course.code' => SORT_ASC, 'student.id' => SORT_ASC];
        $queryParams['payStatus'] = \common\models\Student::PAY_STATUS_PAID;
        $queryParams['applicationStatus'] = \common\models\Student::APPLICATION_STATUS_APPROVED;;
        $queryParams['enrollmentIsNotNull'] = true;

        if(isset($practical) && $practical == \common\models\Subject::IS_PRACTICAL_YES) {
            $queryParams['subjectIsPractical'] = \common\models\Subject::IS_PRACTICAL_YES;
            $queryParams['confirmFromDate'] = $startDate;
            $queryParams['confirmToDate'] = $toDate;
        }
        else {
            $queryParams['confirmDate'] = date('Y-m-d');
        }        

        $examOnDemandModel = \common\models\ExamOnDemand::findByExamCenterCode($examCenterModel->code, $queryParams);

        if(empty($examOnDemandModel) || $examOnDemandModel === NULL) {
            return \components\Helper::outputJsonResponse(['success' => 0]);
        }

        $success = 1;
        $htmlTemplate = $this->renderAjax('partials/_attendance_summary.php', [ 'examOnDemandModel' => $examOnDemandModel, 'offset' => $offset]);
        return \components\Helper::outputJsonResponse(['success' => $success, 'template' => $htmlTemplate]);        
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

}
