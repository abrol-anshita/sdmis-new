<?php

namespace backend\controllers\report;

use Yii;
use common\models\report\PublicExamSearch;
use common\models\Student;
use common\models\StudentSubjectRecheck;
use common\models\StudentSubject;
use common\models\StudentFee;
use common\models\AuthItem;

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
        if (!Yii::$app->user->hasModulePermission(AuthItem::RECHECK_REVAL_REPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole() && !Yii::$app->user->hasRcExaminationRole() && !Yii::$app->user->hasMakerRole() && !Yii::$app->user->hasAllRcExaminationRole() && !Yii::$app->user->hasDevRole()) {
        //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        // }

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
        if (!Yii::$app->user->can(AuthItem::RECHECK_REPORT_PUBLIC_EXAM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $model->exam_type  = StudentSubjectRecheck::EXAM_TYPE_PUBLIC;
        $model->recheck_type = StudentSubjectRecheck::TYPE_RECHECK;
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
                    'examType' => StudentSubjectRecheck::EXAM_TYPE_PUBLIC,
                    'tab' => 'RCP',
                    'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
        ]);
         
    }

    public function actionReEvalReportPublicExam()
    {
        if (!Yii::$app->user->can(AuthItem::REEVAL_REPORT_PUBLIC_EXAM)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $model->exam_type  = StudentSubjectRecheck::EXAM_TYPE_PUBLIC;;
        $model->recheck_type = StudentSubjectRecheck::TYPE_REVALUATE;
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
                    'examType' => StudentSubjectRecheck::EXAM_TYPE_PUBLIC  ,
                    'tab' => 'RVP',
                    'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
        ]);
    }

    public function actionRecheckReportOnDemand()
    {
        if (!Yii::$app->user->can(AuthItem::RECHECK_REPORT_ONDEMAND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $params['forceCache'] = true;
        $params['cacheTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $model->exam_type = StudentSubjectRecheck::EXAM_TYPE_ONDEMAND;;
        $model->recheck_type = StudentSubjectRecheck::TYPE_RECHECK;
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
                    'examType' => StudentSubjectRecheck::EXAM_TYPE_ONDEMAND,
                    'tab' => 'RCD',
                    'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
        ]);
         
    }

    public function actionReEvalReportOnDemand()
    {
        if (!Yii::$app->user->can(AuthItem::REEVAL_REPORT_ONDEMAND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $params = [];
        $model = new PublicExamSearch;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $params['forceCache'] = true;
        $params['cachee2oTime'] = \common\components\caching\base\Cache::CACHE_FOR_1HR;
        $model->exam_type = StudentSubjectRecheck::EXAM_TYPE_ONDEMAND;;
        $model->recheck_type = StudentSubjectRecheck::TYPE_RECHECK;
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
                    'exportCheck' => \common\models\StudentSubjectRecheck::EXPORT_RE_EVAL_ON_DEMAND,
                     'examType' => StudentSubjectRecheck::EXAM_TYPE_ONDEMAND,
                    'tab' => 'RVD',
                    'srNo' => empty($params['offset']) ? 1 : ($params['offset'] + 1),
                ]);
    }
    
    public function actionRecheckFeeExport()
    {
        if (!Yii::$app->user->can(AuthItem::RECHECK_FEE_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
           $queryParams = Yii::$app->request->queryParams[1]['PublicExamSearch'];
           $exam_type = $queryParams['exam_type'];
           $recheck_type = $queryParams['recheck_type'];
            $model = new PublicExamSearch;
            if($exam_type == \common\models\StudentSubjectRecheck::EXAM_TYPE_ONDEMAND){
                $examMonths = \common\models\StudentSubjectRecheck::getOnDemandBlocks();
            }else{
               $examMonths = \common\models\StudentSubjectRecheck::getPublicExamBlocks(); 
            }
            if (!empty($model->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }
//            $model->exam_type = $exam_type;
//            $model->recheck_type = $recheck_type;
            $model->attributes = $queryParams;
          
            $studentData = $model->searchRecheckRevalFee($queryParams);
            
            
            $examTitle = $exam_type == \common\models\StudentSubjectRecheck::EXAM_TYPE_ONDEMAND ? "On Demand"  :"Public Exam" ;
            $recheckTitle = $recheck_type == \common\models\StudentSubjectRecheck::TYPE_RECHECK ? "Recheck Report "  :"Reval Report " ;
            $filename =  $recheckTitle.$examTitle.time() . '.csv';
            $headerFields = PublicExamSearch::getRecheckRevalFeeHeader();
            $output = "";
            $output .= '"' . $recheckTitle ." " . $examTitle . '",';
            $output .= "\r\n";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }
            $output .= "\r\n";
            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $output .= '"' . $student['exam_year'] . '",';
                    $output .= '"' . (isset($examMonths[$student['exam_block']]) ? $examMonths[$student['exam_block']] : '')  . '",';
                    $output .= '"' . $student['region_code'].' - '. $student['region_name'] . '",';
                    $output .= '"' . $student['courseName'] . '",';
                    $output .= '"' . $student['enrollment_no'] . '",';
                    $output .= '"' . $student['subject_Code'].' - '.$student['subjectName'] . '",';
                    $output .= '"' . date('d-m-Y', strtotime($student['examDate'])) . '",';
                    $output .= '"' . date('d-m-Y', strtotime($student['dateofapplication'])) . '",';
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
        if (!Yii::$app->user->can(AuthItem::RECHECK_FEE_EXPORT_ONDEMAND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        if (!Yii::$app->user->can(AuthItem::REEVAL_FEE_EXPORT_ONDEMAND)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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

}
