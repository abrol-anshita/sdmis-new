<?php

namespace backend\controllers;

use common\models\Block;
use common\models\caching\ModelCache;
use common\models\Course;
use common\models\ExamCenter;
use common\models\ExamOnDemand;
use common\models\ExamOnDemandPractical;
use common\models\Stream;
use common\models\Subject;
use Yii;
use common\models\AuthItem;



class SummativeAssessmentController extends AdminController
{
    public $isEditable = true;
    
    public function beforeAction($action)
    {
        
        if (!Yii::$app->user->hasModulePermission(AuthItem::SUMMATIVE_ASSESSMENT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // $blockData= \common\models\BlockDate::getActiveBlockDateData();
        // if(empty($blockData)){
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }
        // if(empty($blockData['summative_award_start_date']) && empty($blockData['summative_award_end_date'])){
        //     throw new \components\exceptions\AppException(Yii::t('app', 'Invalid exam dates'));
        // }
        // $examDates = \common\models\BlockDate::validateExamDate($blockData['summative_award_start_date'],$blockData['summative_award_end_date']);
        // if ($examDates == FALSE || empty($examDates)) {
        //     $this->isEditable = false;
        // }
        //throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        if (!Yii::$app->user->can(AuthItem::SUMMATIVE_ASSESSMENT_VIEW)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $searchModel = new \common\models\search\SummativeAssessmentSearch;
        $studentData = $searchModel->search(\Yii::$app->request->queryParams);
        if($studentData['isDownloadFormat'] == 1){
            $this->layout = false;           
            $streamStudentData = $searchModel->getDataWithStream($studentData['records']);
            return $this->render('partials/_award-entry-format', [
                'records' => $streamStudentData
            ]);
        }
        if($studentData['isDownloadData'] == 1){
            $this->layout = false;           
            $streamStudentData = $searchModel->getDataWithStream($studentData['records']);
            return $this->render('partials/_award-entry-data', [
                'records' => $streamStudentData
            ]);
        }      
        // echo "<pre>"; print_r($studentData); die;
        return $this->render('index', [
            'model' => $searchModel,
            'records' => $studentData['records'],
            'pages' => $studentData['pages'],
            'freezeState' => $studentData['freezeState'],
            'isEditable' => $this->isEditable
        ]);   
    }

    public function actionGetExamCentreSubject()
    {
        $examCentreCode = Yii::$app->request->post('examCentreCode');
        $courseCode = Yii::$app->request->post('courseCode');
        if (empty($examCentreCode) || empty($courseCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }
        $assessmentType = Yii::$app->request->post('assessmenttype');

    if($courseCode == Course::SECONDARY){
        $activeBlockDate = Block::getActiveBlockDate(Stream::STREAM_3CODE);
    }else{
        $activeBlockDate = Block::getActiveBlockDate(Stream::STREAM_4CODE);
    }

        $studyCentreSubjectModel = ExamOnDemand::find()
                                    ->select(['exam_on_demand.subject_code', 'subject.name'])
                                    ->distinct()
                                    ->innerJoin('subject', 'subject.code = exam_on_demand.subject_code')
                                    ->andWhere('exam_on_demand.exam_center_code = :examCenterCode', [':examCenterCode' => $examCentreCode])
                                    ->andWhere('exam_on_demand.academic_year_code = :academicYearCode', [':academicYearCode' => $activeBlockDate['academic_year_code']])
                                    ->andWhere('subject.is_practical = :isPractical', [':isPractical' => ModelCache::IS_ACTIVE_YES])
                                    ->andWhere('exam_on_demand.confirm_date <= :confirmDate', [':confirmDate' => date('Y-m-d')])
                                    ->andWhere('exam_on_demand.block_code = :blockCode', [':blockCode' => $activeBlockDate['block_code']])->asArray()->all();
        
        

        $examCentreSubject = Subject::getExamSubjectDropdown($studyCentreSubjectModel);

        // print_r($examCentreSubject); die;

        $template = $this->renderPartial('partials/_dropdown.php', ['dropdownArr' => $examCentreSubject, 'prompt' => 'Select Subject']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }

    public function actionUpdate()
    {
        if (!Yii::$app->user->can(AuthItem::SUMMATIVE_ASSESSMENT_UPDATE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            if (Yii::$app->request->isPost) {
                $postData = Yii::$app->request->post();
                if(!(array_key_exists('guid',$postData)) || empty($postData['guid'])){
                    return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => 'Invalid guid']);
                }
                $summativeModel = ExamOnDemandPractical::findByGuid($postData['guid'],['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
                
                if($summativeModel == NULL){
                    throw new \components\exceptions\AppException(Yii::t('app', 'Invalid Student'));
                }

                $streamSubjectMarks = ExamOnDemand::findById($summativeModel->exam_on_demand_id, [
                    'selectCols' => ['student.stream_code', 'subject.practical_max_marks'],
                    'joinStudent' => 'innerJoin',
                    'joinSubject' => 'innerJoin'
                ]);
                
                if ($streamSubjectMarks == NULL){
                    throw new \components\exceptions\AppException(Yii::t('app', 'Invalid Exam On Demand Value'));
                }
                $maxMarks = $streamSubjectMarks['practical_max_marks'] * 2;
                if ($streamSubjectMarks['stream_code'] == Stream::STREAM_1CODE) {
                    $maxMarks = $streamSubjectMarks['practical_max_marks'];
                }
                if ($postData['sumMarks'] > $maxMarks)
                {
                    throw new \components\exceptions\AppException(Yii::t('app', 'Summative marks can not be greater than maximum practical marks.'));
                }
                $success = 1;
                $summativeModel->modified_by = \Yii::$app->user->id;
                $summativeModel->practical_marks = $postData['sumMarks'];
                $summativeModel->attendance_type = $postData['attendanceType'];

                if (!($summativeModel->validate() && $summativeModel->save())) {
                    return \components\Helper::outputJsonResponse(['success' => 0, 'errors' => $summativeModel->getErrors(),'id' => $summativeModel->id]);
                }
                $response = ['success' => $success,'attendanceType' => $summativeModel->attendance_type,'sumMarks' => $summativeModel->practical_marks,'id' => $summativeModel->id];
                return \components\Helper::outputJsonResponse($response);      
            }      
        } catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }  
    }

    public function actionGetStudyCentreByRegionalCode()
    {
        $regionalCode = Yii::$app->request->post('regionalcode');
        if (!isset($regionalCode) || empty($regionalCode)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'invalid.request'));
        }

        $examCenterlist = ExamOnDemand::getExamCentreDropdown(['examCenterRegional' => $regionalCode]);
        $template = $this->renderPartial('partials/_dropdown.php', ['dropdownArr' => $examCenterlist, 'prompt' => 'Select Exam Center']);

        return \components\Helper::outputJsonResponse(['success' => 1, 'template' => $template]);
    }
}