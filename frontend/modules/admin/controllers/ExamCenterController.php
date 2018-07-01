<?php

namespace frontend\modules\admin\controllers;

use Yii;
use common\models\ExamCenter;
use common\models\search\ExamCenterSearch;
use common\models\caching\ModelCache;
use frontend\modules\admin\models\ExamCenterForm;

/**
 * Description of ExamCenterController
 *
 * @author Pawan Kumar
 */
class ExamCenterController extends AdminController
{

    public function actionIndex()
    {
        if (!Yii::$app->user->hasAdminUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new ExamCenterSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        if (!Yii::$app->user->hasAdminUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        $model = new ExamCenterForm;
        if (Yii::$app->request->isPost) {
            $model->created_by = Yii::$app->user->id;
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center added successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', ['model' => $model]);
    }
    
    public function actionEdit($guid)
    {
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid]);
        $model = new ExamCenterForm;
        $model->attributes = $examCenterModel;
        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $this->setSuccessMessage('Exam Center updated successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
            }
            $this->setErrorMessage(\yii\helpers\Html::errorSummary($model, ['header' => '']));
        }

        return $this->render('create', ['model' => $model]);
    }
    
    public function actionView($guid) 
    {
        $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
        return $this->render('view', ['model' => $examCenterModel]);
    }
    
    public function actionDelete($guid)
    {
        if (!Yii::$app->user->hasAdminUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        try {
            $examCenterModel = $this->__validateExamCenterModel(['guid' => $guid], TRUE);
            $examCenterModel->delete();
            $this->setSuccessMessage('Exam Center deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/index']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
//    public function actionCalendar()
//    {
//        if (!Yii::$app->user->hasExamCenterUser()) {
//            throw new \components\exceptions\AppException("Forbidden Access.");
//        }
//
//        $model = ExamCenter::findByUserId(Yii::$app->user->id);
//        if ($model === NULL) {
//            throw new \components\exceptions\AppException('Invalid Request');
//        }
//
//        $currentMonth = date('m-Y');
//        $nextMonth = date('m-Y', strtotime('+1 month', time()));
//        if (Yii::$app->request->isAjax) {
//            $postDate = Yii::$app->request->post('date');
//            $action = Yii::$app->request->post('action');
//            if (empty($postDate) || empty($action)) {
//                throw new \components\exceptions\AppException("Invalid Request.");
//            }
//
//            $currentMonth = date('m-Y', strtotime($postDate));
//            $nextMonth = ($action == 'next') ? date('m-Y', strtotime('+1 month', strtotime($postDate))) : date('m-Y', strtotime('-1 month', strtotime($postDate)));
//        }
//
//        $params = [
//            'resultCount' => ModelCache::RETURN_ALL
//        ];
//        $calendarExamDates = \common\models\ExamCenterCalendar::findByExamCenterCode($model['code'], $params);
//
//
//        $queryParams = [$currentMonth, $nextMonth];
//        sort($queryParams);
//        if (Yii::$app->request->isAjax) {
//            $calendar = $this->renderPartial('partials/_calendar.php', ['dates' => $queryParams,'calendarDates' => $calendarExamDates, 'code' => $model['code']]);
//            return \components\Helper::outputJsonResponse(['success' => 1, 'calendar' => $calendar]);
//        }
//
//        $examCenterParams = [
//            'selectCols' => ['subject.name', 'exam_on_demand.*', 'course.name AS courseName'],
//            'confirmDate' => date('Y-m-d'),
//            'joinSubject' => TRUE,
//            'joinCourse' => TRUE,
//            'resultCount' => ModelCache::RETURN_ALL
//        ];
//
//        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($model['code'], $examCenterParams);
//
//        return $this->render('dashboard', ['calendarDates' => $calendarExamDates, 'dates' => $queryParams, 'todayExams' => $todayExamList, 'code' => $model['code']]);
//    }

//    public function actionTodayExam()
//    {
//        if (!Yii::$app->user->hasExamCenterUser()) {
//            throw new \components\exceptions\AppException("Forbidden Access.");
//        }
//        
//        $postParams = Yii::$app->request->post();
//        if (!isset($postParams['code']) || $postParams['code'] <= 0) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
//
//        if (!isset($postParams['date']) || $postParams['date'] <= 0) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
//
//
//        $examCenterParams = [
//            'selectCols' => ['subject.name', 'exam_on_demand.*', 'course.name AS courseName'],
//            'confirmDate' => $postParams['date'],
//            'joinSubject' => TRUE,
//            'joinCourse' => TRUE,
//            'resultCount' => ModelCache::RETURN_ALL
//        ];
//
//        $todayExamList = \common\models\ExamOnDemand::findByExamCenterCode($postParams['code'], $examCenterParams);
//        $template = $this->renderPartial('partials/_subject-list.php', ['exams' => $todayExamList]);
//        
//        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
//    }
//    
//    public function actionExam()
//    {
//        if (!Yii::$app->user->hasExamCenterUser()) {
//            throw new \components\exceptions\AppException("Forbidden Access.");
//        }
//
//        $model = ExamCenter::findByUserId(Yii::$app->user->id);
//        if ($model === NULL) {
//            throw new \components\exceptions\AppException('Invalid Request');
//        }
//    }

    public function actionCreateCalendar()
    {
//        if (!Yii::$app->user->hasAdminUser()) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }
        
        $model = new \frontend\modules\admin\models\CalenderForm;
//        if (!Yii::$app->user->hasAdminUser() && !Yii::$app->user->hasExamCenterUser()) {
//            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
//        }

//        if (Yii::$app->user->hasExamCenterUser()) {
//            $examCenterModel = ExamCenter::findByUserId(Yii::$app->user->id);
//            if ($examCenterModel === NULL) {
//                throw new \components\exceptions\AppException("Sorry, You are trying to access exam center doesn't exist or deleted");
//            }
//            $model->exam_center_code = $examCenterModel['code'];
//        }

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->save()) {
                $sessionParams = [
                    'startMonth' => $model->start_month,
                    'endMonth' => $model->end_month,
                    'days' => $model->days
                ];
                Yii::$app->session->set('calendar', $sessionParams);
                return $this->redirect(\yii\helpers\Url::toRoute(['exam-center/view-calendar']));
            }
        }
        return $this->render('calendar', ['model' => $model]);
    }

    

    

  

   

    /**
     *  get attendance
     */
    public function actionAttendance()
    {   
        $this->layout = false;
        if (!Yii::$app->user->hasExamCenterUser()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $params = [];
        $params['joinUserConnection'] = true;
        $params['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        $examCenterModel = \common\models\ExamCenter::findByUserId(Yii::$app->user->id, $params);

        if ($examCenterModel === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $params = [];
        $params['date'] = date('Y-m-d');
        $examCenterCalendar = \common\models\ExamCenterCalendar::findByExamCenterCode($examCenterModel->code, $params);

        if ($examCenterCalendar === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'There is no exam for you today!'));
        }

        if(date('H:i') < ExamCenter::ATTENDANCE_DOWNLOAD_TIME) {
            throw new \components\exceptions\AppException(Yii::t('app', 'The time is for download '.ExamCenter::ATTENDANCE_DOWNLOAD_TIME));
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
        if (!Yii::$app->user->hasExamCenterUser()) {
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
        //$queryParams['is_paid'] = ACTIVE;
        //$queryParams['Registration.is_approved'] = ACTIVE;
        //$queryParams['AND']['not']['enrollment_no'] = '';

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
        $district = (isset($model->district->name)) ? $model->district->name . ', ' : '';
        $state = (isset($model->state->name)) ? $model->state->name . ', ' : '';
        $pincode = (isset($model->pincode)) ? ' - ' . ($model->pincode) : '';
        return $model->name . '&nbsp;&nbsp;&nbsp;' . $address1 . $address2 . $address3 . $district . $state . $pincode;
    }

    private function __validateExamCenterModel($params = [], $isObject = FALSE)
    {
        $model = NULL;
        $queryParams = [];
        if ($isObject) {
            $queryParams['resultFormat'] = ModelCache::RETURN_TYPE_OBJECT;
        }
        if (isset($params['guid']) && $params['guid']) {
            $model = ExamCenter::findByGuid($params['guid'], $queryParams);
        }

        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        return $model;
    }

}
