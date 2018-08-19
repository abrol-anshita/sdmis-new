<?php

namespace frontend\modules\admin\controllers\modules;

use Yii;
use common\models\ExaminationPaper;
use common\models\caching\ModelCache;
/**
 * Description of ExaminerController
 *
 * @author Pawan Kumar
 */
class ExaminerController extends \frontend\modules\admin\controllers\AdminController
{

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasExaminerRole())

            if(!\yii\helpers\ArrayHelper::isIn($action->id, ['verify-paper', 'verified-all', 'summary', 'download', 'download-all']) && Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }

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

        $queryParams = [$currentMonth, $nextMonth];
        sort($queryParams);

        $calendarDates = [];
        $examCenterModel = \common\models\ExamCenterCalendar::groupByMonthlyExamCalendar($queryParams);
        if ($examCenterModel !== NULL) {
            $calendarDates = \yii\helpers\ArrayHelper::getColumn($examCenterModel, 'date');
        }
        
        if (Yii::$app->request->isAjax) {
            $calendar = $this->renderPartial('partials/_calendar.php', ['dateList' => $queryParams, 'calendarDates' => $calendarDates]);
            return \components\Helper::outputJsonResponse(['success' => 1, 'calendar' => $calendar]);
        }
        
        //Current Day Exam Subjects
        $examOnDemandParams = [
            'selectCols' => [
                'exam_on_demand.*', 'subject.name', 'course.name AS courseName', 'course.code AS courseCode'
            ],
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'confirmDate' => date('Y-m-d'),
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $courseSubjects = [];
        $examOnDemandModel = \common\models\ExamOnDemand::findByConfirmDate(date('Y-m-d'), $examOnDemandParams);
        if ($examOnDemandModel !== NULL) {
            foreach ($examOnDemandModel as $exam) {
                $courseSubjects[$exam['courseCode']][] = [
                    'name' => $exam['name'],
                    'code' => $exam ['subject_code'],
                    'date' => $exam['confirm_date']
                ];
            }
        }

        return $this->render('index', [
                    'dateList' => $queryParams,
                    'calendarDates' => $calendarDates,
                    'courseSubjects' => $courseSubjects
        ]);
    }
    
    public function actionLoadExam()
    {
        $postDate = Yii::$app->request->post('date');
        if (empty($postDate)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        //Current Day Exam Subjects
        $examOnDemandParams = [
            'selectCols' => [
                'exam_on_demand.*', 'subject.name', 'course.name AS courseName', 'course.code AS courseCode'
            ],
            'joinSubject' => TRUE,
            'joinCourse' => TRUE,
            'confirmDate' => date('Y-m-d', strtotime($postDate)),
            'resultCount' => ModelCache::RETURN_ALL
        ];
        
        $courseSubjects = [];
        $examOnDemandModel = \common\models\ExamOnDemand::findByConfirmDate(date('Y-m-d'), $examOnDemandParams);
        if ($examOnDemandModel !== NULL) {
            foreach ($examOnDemandModel as $exam) {
                $courseSubjects[$exam['courseCode']][] = [
                    'name' => $exam['name'],
                    'code' => $exam ['subject_code'],
                    'date' => $exam['confirm_date']
                ];
            }
        }

        $template = $this->renderPartial('partials/_exam-subjects.php', ['courseSubjects' => $courseSubjects]);
        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionSummary()
    {
        $searchModel = new \common\models\search\ExaminationPaperSearch;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('summary', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

    public function actionVerifyPaper($guid)
    {
        try {
            /*if (!Yii::$app->user->hasAdminRole()) {
                throw new \components\exceptions\AppException("Forbidden Access.");
            }*/
            $model = $this->__ExamPaperModel($guid);
            $status = ($model->is_verified == ExaminationPaper::IS_VERIFIED_YES) ? ExaminationPaper::IS_VERIFIED_NO : ExaminationPaper::IS_VERIFIED_YES;
            $model->is_verified = $status;
            $model->save(TRUE, ['is_verified']);

            return \components\Helper::outputJsonResponse(['success' => 1, 'status' => $status]);
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionDelete($guid)
    {
        try {
            $model = $this->__ExamPaperModel($guid);
            $model->delete();
            $this->setSuccessMessage('Examination Paper deleted successfully.');
            return $this->redirect(\yii\helpers\Url::toRoute(['modules/examiner/summary']));
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionUploadSecondaryExam()
    {
        if(!\common\models\ExamCenterCalendar::findByExamDate(date('Y-m-d'), ['existOnly' => TRUE])) {
            $this->setErrorMessage("Sorry, You can not upload exam paper(s) because today has no exam on any exam center(s).");
            return $this->redirect(\yii\helpers\Url::toRoute(['modules/examiner/summary']));
        }
        
        $courseCode = \common\models\Course::SECONDARY;
        $model = new \frontend\modules\admin\models\UploadForm;
        if (Yii::$app->request->isPost) {
            $model->course_code = $courseCode;
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('Secondary Examination Paper uploaded successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['modules/examiner/summary']));
            }
        }

        //Uploaded subject files
        $queryParams = [
            'date' => date('Y-m-d'),
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $examinationPapers = [];
        $examinationPaperModel = ExaminationPaper::findByCourseCode($courseCode, $queryParams);
        if ($examinationPaperModel !== NULL) {
            foreach ($examinationPaperModel as $paper) {
                $examinationPapers[$paper['subject_code']] = $paper['filename'];
            }
        }

        $subjects = \common\models\Subject::getSubjectDropdown($courseCode,['onDemand' => \common\models\Subject::IS_ON_DEMAND_YES]);
        return $this->render('secondary-upload', [
                    'secondary' => TRUE,
                    'model' => $model,
                    'subjects' => $subjects,
                    'examinationPapers' => $examinationPapers
        ]);
    }

    public function actionUploadSeniorSecondaryExam()
    {
        if(!\common\models\ExamCenterCalendar::findByExamDate(date('Y-m-d'), ['existOnly' => TRUE])) {
            $this->setErrorMessage("Sorry, You can not upload exam paper(s) because today has no exam on any exam center(s).");
            return $this->redirect(\yii\helpers\Url::toRoute(['modules/examiner/summary']));
        }
        
        $courseCode  = \common\models\Course::SENIOR_SECONDARY;
        $model = new \frontend\modules\admin\models\UploadForm;
        if (Yii::$app->request->isPost) {
            $model->course_code = $courseCode;
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                $this->setSuccessMessage('Senior Secondary Examination Paper uploaded successfully.');
                return $this->redirect(\yii\helpers\Url::toRoute(['modules/examiner/summary']));
            }
        }
        
           //Uploaded subject files
        $queryParams = [
            'date' => date('Y-m-d'),
            'resultCount' => ModelCache::RETURN_ALL
        ];
        $examinationPapers = [];
        $examinationPaperModel = ExaminationPaper::findByCourseCode($courseCode, $queryParams);
        if ($examinationPaperModel !== NULL) {
            foreach ($examinationPaperModel as $paper) {
                $examinationPapers[$paper['subject_code']] = $paper['filename'];
            }
        }
        
        $subjects = \common\models\Subject::getSubjectDropdown($courseCode,['onDemand' => \common\models\Subject::IS_ON_DEMAND_YES]);
        return $this->render('senior-secondary-upload', [
                    'seniorSecondary' => TRUE,
                    'model' => $model,
                    'subjects' => $subjects,
                    'examinationPapers' => $examinationPapers
        ]);
    }

    public function actionDownload($guid)
    {
        $model = ExaminationPaper::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model == NULL) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }


        $response = Yii::$app->getResponse();
        $response->setDownloadHeaders($model['filename'], 'application/pdf', false);
        $response->content = base64_decode($model['filecontent']);
    }

    public function actionDownloadAll()
    {
        $examPaperIds = Yii::$app->request->post('ids');
        if (!isset($examPaperIds) || empty($examPaperIds)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        $zip = new \ZipArchive();
        $tempFile = tempnam('.', '');
        $zip->open($tempFile, \ZipArchive::CREATE);

        foreach ($examPaperIds as $id) {
            $model = $this->__ExamPaperModel(NULL, $id);
            $zip->addFromString(basename($model->filename), base64_decode($model->filecontent));
        }

        $zip->close();
        $filename = 'examination-' . date('d-M-Y');
        header('Content-disposition: attachment; filename=' . $filename . '.zip');
        header('Content-type: application/zip');
        readfile($tempFile);
        exit;
    }

    public function actionVerifiedAll()
    {
        /*if (!Yii::$app->user->hasAdminRole()) {
            throw new \components\exceptions\AppException("Forbidden Access.");
        }*/

        $examPaperIds = Yii::$app->request->post('ids');
        if (!isset($examPaperIds) || empty($examPaperIds)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        try {

            foreach ($examPaperIds as $id) {
                $model = $this->__ExamPaperModel(NULL, $id);
                $status = ($model->is_verified == ExaminationPaper::IS_VERIFIED_YES) ? ExaminationPaper::IS_VERIFIED_NO : ExaminationPaper::IS_VERIFIED_YES;
                $model->is_verified = $status;
                $model->save(TRUE, ['is_verified']);
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    public function actionDeleteAll()
    {
        $examPaperIds = Yii::$app->request->post('ids');
        if (!isset($examPaperIds) || empty($examPaperIds)) {
            throw new \components\exceptions\AppException("Invalid Request.");
        }

        try {
            foreach ($examPaperIds as $id) {
                $model = $this->__ExamPaperModel(NULL, $id);
                $model->delete();
            }
            $this->setSuccessMessage('Examination Paper deleted successfully.');
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return \components\Helper::outputJsonResponse(['success' => 1]);
    }

    private function __ExamPaperModel($guid = NULL, $id = NULL)
    {
        try {
            $function = (!empty($guid)) ? 'findByGuid' : 'findById';
            $param = (!empty($guid)) ? $guid : $id;
            $model = \common\models\ExaminationPaper::{$function}($param, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
            if ($model === NULL) {
                throw new \components\exceptions\AppException("Invalid Request.");
            }
        }
        catch (Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
        return $model;
    }
}
