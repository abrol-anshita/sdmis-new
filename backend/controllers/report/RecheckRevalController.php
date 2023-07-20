<?php

namespace backend\controllers\report;

use Yii;
use common\models\report\PublicExamSearch;
use common\models\Student;
use common\models\StudentSubjectRecheck;
use common\models\StudentSubject;
use common\models\StudentFee;

/**
 * Description of PublicExamController
 *
 * @author Nitish Mallick
 */
class RecheckRevalController extends \backend\controllers\AdminController
{

    public $regionalCode = NULL;

    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasAllRcExaminationRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        if (Yii::$app->user->hasMakerRole() || Yii::$app->user->hasRcExaminationRole() || Yii::$app->user->hasAllRcExaminationRole()) {
            $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
            if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
            }
            $this->regionalCode = $userConnectionModel['regional_code'];
        }

        return parent::beforeAction($action);
    }

    
    public function actionRecheckReportPublicExam()
    {
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
//        $model->exam_type = StudentRecheckSubject::TYPE_PUBLIC_EXAM;
//        $model->type = StudentRecheckSubject::TYPE_RECHECK;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $params['examType'] = StudentSubjectRecheck::EXAM_TYPE_PUBLIC;;
        $params['type'] = StudentSubjectRecheck::TYPE_RECHECK;
        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = $model->searchRecheckRevalFee(\yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $recordCountParams));
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;
        $mergedParams = \yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $params);
        $report = $model->searchRecheckRevalFee($mergedParams);
        return $this->render('_recheck-report', [
                    'model' => $model,
                    'reports' => $report,
                    'pages' =>  $pages,
                    'isRecheckReval' => \common\models\StudentSubjectRecheck::TYPE_RECHECK,
                    'exportCheck' => \common\models\StudentSubjectRecheck::EXPORT_RECHECK_PUBLIC_EXAM, 
        ]);
         
    }

    public function actionReEvalReportPublicExam()
    {
        
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
//        $model->exam_type = StudentRecheckSubject::TYPE_PUBLIC_EXAM;
//        $model->type = StudentRecheckSubject::TYPE_RECHECK;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $params['examType'] = StudentSubjectRecheck::EXAM_TYPE_PUBLIC;;
        $params['type'] = StudentSubjectRecheck::TYPE_REVALUATE;
        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = $model->searchRecheckRevalFee(\yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $recordCountParams));
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;
        $mergedParams = \yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $params);
        $report = $model->searchRecheckRevalFee($mergedParams);
        return $this->render('_recheck-report', [
                    'model' => $model,
                    'reports' => $report,
                    'pages' =>  $pages,
                    'isRecheckReval' => \common\models\StudentSubjectRecheck::TYPE_REVALUATE,
                    'exportCheck' => \common\models\StudentSubjectRecheck::EXPORT_RE_EVAL_PUBLIC_EXAM, 
        ]);
    }

    public function actionRecheckReportOnDemand()
    {
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
//        $model->exam_type = StudentRecheckSubject::TYPE_PUBLIC_EXAM;
//        $model->type = StudentRecheckSubject::TYPE_RECHECK;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $params['examType'] = StudentSubjectRecheck::EXAM_TYPE_ONDEMAND;;
        $params['type'] = StudentSubjectRecheck::TYPE_RECHECK;
        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = $model->searchRecheckRevalFee(\yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $recordCountParams));
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;
        $mergedParams = \yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $params);
        $report = $model->searchRecheckRevalFee($mergedParams);
        return $this->render('_recheck-report', [
                    'model' => $model,
                    'reports' => $report,
                    'pages' =>  $pages,
                    'isRecheckReval' => \common\models\StudentSubjectRecheck::TYPE_RECHECK,
                    'exportCheck' => \common\models\StudentSubjectRecheck::EXPORT_RECHECK_ON_DEMAND, 
                    'isOnDemad' => 1
        ]);
         
    }

    public function actionReEvalReportOnDemand()
    {
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
//        $model->exam_type = StudentRecheckSubject::TYPE_PUBLIC_EXAM;
//        $model->type = StudentRecheckSubject::TYPE_RECHECK;
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $params['examType'] = StudentSubjectRecheck::EXAM_TYPE_ONDEMAND;;
        $params['type'] = StudentSubjectRecheck::TYPE_RECHECK;
        $recordCountParams = $params;
        $recordCountParams['countOnly'] = true;
        $recordCountAll = $model->searchRecheckRevalFee(\yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $recordCountParams));
        $pages = new \yii\data\Pagination(['totalCount' => $recordCountAll, 'pageSize' => \Yii::$app->params['paginationLimit']]);

        $params['offset'] = $pages->offset;
        $params['limit'] = $pages->limit;
        $mergedParams = \yii\helpers\ArrayHelper::merge(Yii::$app->request->queryParams, $params);
        $report = $model->searchRecheckRevalFee($mergedParams);
        return $this->render('_recheck-report', [
                    'model' => $model,
                    'reports' => $report,
                    'pages' =>  $pages,
                    'isRecheckReval' => \common\models\StudentSubjectRecheck::TYPE_REVALUATE,
                    'exportCheck' => \common\models\StudentSubjectRecheck::EXPORT_RE_EVAL_ON_DEMAND
                ]);
    }
    
    public function actionRecheckFeeExport()
    {
        try {
            $model = new PublicExamSearch;
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchRecheckRevalFee(Yii::$app->request->queryParams);
            $filename = "student_recheck_fee" . time() . '.csv';
            $headerFields = PublicExamSearch::getExamFeeHeader(PublicExamSearch::TYPE_RECHECK_FEE);
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $output .= '"' . $student['exam_year'] . '",';
                    $exam_month = $student['block_code'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? 'April' : 'October'; 
                    $output .= '"' . $exam_month . '",';
                    $output .= '"' . $student['region_code'].' - '. $student['region_name'] . '",';
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $student['enrollment_no'] . '",';
                    $output .= '"' . $student['subject_Code'].' - '.$student['subjectName'] . '",';
                    $output .= '"' . $student['dateofapplication'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionReEvalFeeExport()
    {
        try {
            $model = new PublicExamSearch;
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchReevalFee(Yii::$app->request->queryParams);
            $filename = "student_re-eval_fee" . time() . '.csv';
            $headerFields = PublicExamSearch::getExamFeeHeader(PublicExamSearch::TYPE_REEVAL_FEE);
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $output .= '"' . $student['region_code'].'-'. $student['region_name'] . '",';
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $student['enrollment_no'] . '",';
                    $output .= '"' . $student['subject_Code'].'-'.$student['subjectName'] . '",';
                    // $output .= '"' . $student['exam_date'] . '",';
                    $output .= '"' . $student['block_code'] . '",';
                    $exam_month = $student['block_code'] == \common\models\Block::STREAM_1BLOCK_1_CODE ? 'April' : 'October'; 
                    $output .= '"' . $exam_month . '",';
                    $output .= '"' . $student['dateofapplication'] . '",';
                    $output .= '"' . $student['academic_year_code'] . '",';
                    $output .= '"' . $student['AccountHead'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionRecheckFeeExportOnDemand()
    {
        // try {
            $model = new PublicExamSearch;
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchRecheckFeeOnDemand(Yii::$app->request->queryParams);
            $filename = "student_recheck_fee_on_demand" . time() . '.csv';
            $headerFields = PublicExamSearch::getExamFeeHeader(PublicExamSearch::TYPE_RECHECK_FEE_ON_DEMAND);
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    if($student['block_code'] == \common\models\Block::STREAM_3BLOCK_1_CODE){
                        $block = 'Stream-3 Block-1';
                    }elseif($student['block_code'] == \common\models\Block::STREAM_3BLOCK_2_CODE){
                        $block = 'Stream-3 Block-2';
                    }elseif($student['block_code'] == \common\models\Block::STREAM_4BLOCK_1_CODE){
                        $block = 'Stream-4 Block-1';
                    }elseif($student['block_code'] == \common\models\Block::STREAM_4BLOCK_2_CODE){
                        $block = 'Stream-4 Block-2';
                    }
                    
                    $months = [
                        'JAN',
                        'FEB',
                        'MAR',
                        'APRIL',
                        'MAY',
                        'JUN',
                        'JUL',
                        'AUG',
                        'SEP',
                        'OCTOBER',
                        'NOV',
                        'DEC'
                    ];
                    
                    $explodedHead = explode('_', $student['AccountHead']);
                    $examMonth = array_filter($explodedHead,function ($month) use ($months) {
                        return in_array($month, $months);
                    });
                    $examMonthKey = array_keys($examMonth)[0];
                    $monthBlock = !empty($explodedHead[$examMonthKey + 1]) ? ('_'.$explodedHead[$examMonthKey + 1]) : '';

                    $output .= '"' . $student['region_code'].'-'. $student['region_name'] . '",';
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $student['enrollment_no'] . '",';
                    $output .= '"' . $student['subject_Code'].'-'.$student['subjectName'] . '",';
                    $output .= '"' . $student['exam_date'] . '",';
                    $output .= '"' . $block . '",';
                    $output .= '"' . array_values($examMonth)[0]. $monthBlock . '",';
                    $output .= '"' . $student['dateofapplication'] . '",';
                    $output .= '"' . $student['academic_year_code'] . '",';
                    $output .= '"' . $student['AccountHead'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        // }
        // catch (\Exception $ex) {
        //     throw new \components\exceptions\AppException($ex->getMessage());
        // }
    }
    
    public function actionReEvalFeeExportOnDemand()
    {
        try {
            $model = new PublicExamSearch;
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchReevalFeeOnDemand(Yii::$app->request->queryParams);
            $filename = "student_re-eval_fee_on_demand" . time() . '.csv';
            $headerFields = PublicExamSearch::getExamFeeHeader(PublicExamSearch::TYPE_REEVAL_FEE_ON_DEMAND);
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {

                    if($student['block_code'] == \common\models\Block::STREAM_3BLOCK_1_CODE){
                        $block = 'Stream-3 Block-1';
                    }elseif($student['block_code'] == \common\models\Block::STREAM_3BLOCK_2_CODE){
                        $block = 'Stream-3 Block-2';
                    }elseif($student['block_code'] == \common\models\Block::STREAM_4BLOCK_1_CODE){
                        $block = 'Stream-4 Block-1';
                    }elseif($student['block_code'] == \common\models\Block::STREAM_4BLOCK_2_CODE){
                        $block = 'Stream-4 Block-2';
                    }
                    
                    $months = [
                        'JAN',
                        'FEB',
                        'MAR',
                        'APRIL',
                        'MAY',
                        'JUN',
                        'JUL',
                        'AUG',
                        'SEP',
                        'OCTOBER',
                        'NOV',
                        'DEC'
                    ];
                    
                    $explodedHead = explode('_', $student['AccountHead']);
                    $examMonth = array_filter($explodedHead,function ($month) use ($months) {
                        return in_array($month, $months);
                    });
                    $examMonthKey = array_keys($examMonth)[0];
                    $monthBlock = !empty($explodedHead[$examMonthKey + 1]) ? ('_'.$explodedHead[$examMonthKey + 1]) : '';

                    $output .= '"' . $student['region_code'].'-'. $student['region_name'] . '",';
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $student['enrollment_no'] . '",';
                    $output .= '"' . $student['subject_Code'].'-'.$student['subjectName'] . '",';
                    $output .= '"' . $student['exam_date'] . '",';
                    $output .= '"' . $block . '",';
                    $output .= '"' . array_values($examMonth)[0]. $monthBlock . '",';
                    $output .= '"' . $student['dateofapplication'] . '",';
                    $output .= '"' . $student['academic_year_code'] . '",';
                    $output .= '"' . $student['AccountHead'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionTma()
    {
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchTma(Yii::$app->request->queryParams);
        return $this->render('_tma-report', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }

    public function actionTmaExport()
    {
        try {
            $model = new PublicExamSearch;
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
            $studentData = $model->searchTma(Yii::$app->request->queryParams);
            $filename = "student_tma_fee" . time() . '.csv';
            $headerFields = PublicExamSearch::getExamFeeHeader(PublicExamSearch::TYPE_TMA_FEE);
            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $subjectCode = explode("-", $student['subjectName']);
                    $output .= '"' . $student['regional'] . '",';
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $subjectCode[1] . '",';
                    $output .= '"' . $student['subjectName'] . '",';
                    $output .= '"' . $student['enrollmentNo'] . '",';
                    $output .= '"' . date('d-m-Y', $student['feeDate']) . '",';
                    $output .= '"' . $student['totalFee'] . '",';
                    $output .= "\r\n";
                }
            }
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionTmaFeeReceipt($enrollmentNo)
    {
        $studentModel = Student::findByKeys([
                    'enrollmentNumber' => $enrollmentNo
        ]);
        $tmaSubjects = StudentSubject::findByStudentId($studentModel['id'], [
                    'selectCols' => ['student_subject.*', 'subject.name as subjectName'],
                    'resultCount' => \common\models\caching\ModelCache::RETURN_ALL,
                    'joinWithSubject' => 'innerJoin',
                    'isTma' => StudentSubject::IS_TMA_YES,
                    'orderBy' => ['subject.name' => SORT_ASC]
        ]);
        if (empty($tmaSubjects)) {
            throw new \components\exceptions\AppException("No TMA subjects found");
        }
        $tmaFeeStatusPaid = StudentFee::checkStudentFeeStatus([
                    'studentId' => $studentModel['id'],
                    'module' => StudentFee::MODULE_TMA_FEE
        ]);
        if (empty($tmaFeeStatusPaid)) {
            throw new \components\exceptions\AppException("No TMA fee not paid !!");
        }
        $studentTmaFee = StudentFee::getStudentTmaFeeByStudentId($studentModel['id']);
        if (empty($studentTmaFee)) {
            throw new \components\exceptions\AppException("No TMA fee not paid !!");
        }
        $transaction = \common\models\Transaction::findByStudentId($studentModel['id'], [
                    'studentFeeId' => $studentTmaFee['id'],
                    'payStatus' => \common\models\Transaction::TYPE_STATUS_PAID,
        ]);

        return $this->renderPartial('@common/views/receipt/tma_receipt.php', [
                    'studentModel' => $studentModel,
                    'studentFee' => $studentTmaFee,
                    'subjects' => $tmaSubjects,
                    'transaction' => $transaction
        ]);
    }
    
    public function actionAdmissionCourseWise()
    {

        ini_set("memory_limit", "-1");
        set_time_limit(0);       
        
        $model = new PublicExamSearch;
        
        
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchAdmissionCourseWise(Yii::$app->request->queryParams);

        return $this->render('_admission-report-course', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }
    
    public function actionAdmissionSubjectWise()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new PublicExamSearch;
        $model->regional_code = \common\models\Regional::REGION_CODE_HYDERABAD;
        if(!empty($this->regionalCode)){
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchAdmissionSubjectWise(Yii::$app->request->queryParams);
        
        return $this->render('_admission-report-subject', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
    }

}
