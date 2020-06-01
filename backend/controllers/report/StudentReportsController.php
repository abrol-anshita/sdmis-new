<?php

namespace backend\controllers\report;

use Yii;
use common\models\report\PublicExamSearch;
use common\models\Student;
use common\models\StudentRecheckSubject;
use common\models\StudentSubject;
use common\models\StudentFee;
use common\models\report\StudentReports;
use yii\data\Pagination;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of StudentReportsController
 *
 * @author HP
 */
class StudentReportsController extends \backend\controllers\AdminController
{

    

	public function beforeAction($action)
	{
	    if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
	        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
	    }

	    return parent::beforeAction($action);
	}
    
   public function actionRegionalCenterWise()
   {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new \common\models\report\StudentReports;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchRegionalCenterWise(Yii::$app->request->queryParams);

        return $this->render('regional-center-wise', [
                    'model' => $model,
                    'reports' => $dataProvider,
                    'pagination' => $model->pagination
        ]);
    }

    public function actionRegionalCenterWiseExport()
    {
        try {
            $model = new \common\models\report\StudentReports;

            if (!empty($this->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }

            $studentData = $model->searchRegionalCenterWise(1);
            $filename = "RegionalCenter" . time() . '.csv';
            $headerFields = [
                0 => 'Regional',
                1 => 'StudyCenterName',
                2 => 'Secondary',
                3 => 'SeniorSecondary',
                4 => 'TotalCount'
            ];

            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $output .= '"' . $student['regional'] . '",';
                    $output .= '"' . $student['studyCenterName'] . '",';
                    $output .= '"' . $student['secondary'] . '",';
                    $output .= '"' . $student['seniorSecondary'] . '",';
                    $output .= '"' . $student['totalCount'] . '",';

                    $output .= "\r\n";
                }
            }

            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionRcWiseStudents()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new \common\models\report\StudentReports;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchRcWiseStudents(Yii::$app->request->queryParams);

        return $this->render('rc-wise-students', [
                    'model' => $model,
                    'reports' => $dataProvider,
                    'pagination' => $model->pagination
        ]);
    }

    public function actionRcWiseStudentsExport()
    {
        try {
            $model = new \common\models\report\StudentReports;

            if (!empty($this->regionalCode)) {
                $model->regional_code = $this->regionalCode;
            }

            $studentData = $model->searchRcWiseStudents(1);
            $filename = "RegionalCenter" . time() . '.csv';
            $headerFields = [
                0 => 'Regional',
                1 => 'Secondary',
                2 => 'SeniorSecondary',
                3 => 'TotalCount'
            ];

            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) {
                    $output .= '"' . $student['regional'] . '",';
                    $output .= '"' . $student['secondary'] . '",';
                    $output .= '"' . $student['seniorSecondary'] . '",';
                    $output .= '"' . $student['totalCount'] . '",';

                    $output .= "\r\n";
                }
            }

            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionSubjectWiseExamfee()
    {
         $model = new \common\models\report\StudentReports;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchSubjectWiseExamfee(Yii::$app->request->queryParams);
         
        return $this->render('subject-wise-examfee', [
                    'model' => $model,
                    'reports' => $dataProvider,
            'pagination'=>$model->pagination
         
        ]);
      
    }
    
    public function actionSubjectWiseExamfeeExport() 
    {
        try 
        {
             $model = new \common\models\report\StudentReports;
           
             if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
          
            $studentData = $model->searchSubjectWiseExamfee(1);
            $filename = "SubjectWiseExamfee" . time() . '.csv';
            $headerFields = [
                0=>'Student Name',
                1=>'Enrollment No',
                2=>'Subject Name' ,
                3=>'Region Name' 
            ];

            $output = "";
            for ($f = 0; $f < count($headerFields); $f++) 
            {
                $output .= '"' . $headerFields[$f] . '",';
            }

            $output .= "\r\n";

            if (!empty($studentData)) {
                foreach ($studentData as $student) 
                {
                    $output .= '"' . $student['studentname'] . '",';
                    $output .= '"' . $student['enrollmentno'] . '",';
                    $output .= '"' . $student['subjectname'] . '",';
                    $output .= '"' . $student['regional'] . '",';
                    $output .= "\r\n";
                }
            }
            
            $response = Yii::$app->getResponse();
            $response->setDownloadHeaders($filename);
            $response->content = $output;
        }
        catch (Exception $ex) 
        {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionAdmission()
    {
        $model = new StudentReports;
        $reports = [];
        $totalReport=$model->getTotalReportData();;
        
        
        
        
        $academicYearReport = '';
        $regionalReport = '';
        $streamReport = '';
        $blockReport = '';
        $renderFile = '';
        $addSelect = '';
        if(Yii::$app->request->post()){
            $postParams = Yii::$app->request->post();
            $reports = $model->getNewReport($postParams);
            if(!empty($reports)){
                $totalReport = $model->getTotalReportData();
                $academicYearReport = $model->getAcademicReportData();
                if($model->selection_type == StudentReports::WHOLE){
                    $regionalReport = $model->getRegionalReportData();
                    $streamReport = $model->getStreamReportData();
                    $blockReport = $model->getblockReportData();
                }
                if($model->selection_type == StudentReports::STREAM_WISE){
                    $regionalReport = $model->getStreamReportData();
                    $streamReport = $model->getblockReportData();
                    $blockReport = $model->getRegionalReportData();
                }
                if($model->selection_type != StudentReports::STREAM_WISE && $model->selection_type != StudentReports::WHOLE){
                    $addSelect = $model->getSelectiontypeReportData();
                    $regionalReport = $model->getRegionalReportData();
                    $streamReport = $model->getStreamReportData();
                }
               
            }
//            if($model->selection_type == StudentReports::WHOLE){
//                $renderFile = 'partials/_whole_student_report.php';
//                $title = "Student Report";
//            }
//            if($model->selection_type == StudentReports::STREAM_WISE){
//                $renderFile = 'partials/_stream_student_report.php';
//            }
//            if($model->selection_type == StudentReports::CATEGORY_WISE){
//                $renderFile = 'partials/_category_student_report.php';
//            }
//            if($model->selection_type == StudentReports::RELIGION_WISE){
//                $renderFile = 'partials/_religion_student_report.php';
//            }
//            if($model->selection_type == StudentReports::REGION_WISE){
//                $renderFile = 'partials/_regional_student_report.php';
//            }
//            if($model->selection_type == StudentReports::MEDIUM_WISE){
//                $renderFile = 'partials/_medium_student_report.php';
//            }
//            if($model->selection_type == StudentReports::STATE_WISE){
//                $renderFile = 'partials/_state_student_report.php';
//            }
//            if($model->selection_type == StudentReports::SUBJECT_WISE_SECONDARY){
//                $renderFile = 'partials/_subject_secondary_report.php';
//            }
//            if($model->selection_type == StudentReports::SUBJECT_WISE_SR_SECONDARY){
//                $renderFile = 'partials/_subject_sen_secondary_report.php';
//            }
            if($model->selection_type == StudentReports::WHOLE || $model->selection_type == StudentReports::STREAM_WISE){
                if($model->selection_wise == StudentReports::COURSE){
                    $renderFile = 'partials/_course_wise.php';
                }
                if($model->selection_wise == StudentReports::GENDER){
                    $renderFile = 'partials/_gender_wise.php';
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    $renderFile = 'partials/_course_gender_wise.php';
                }
            }else{
                if($model->selection_wise == StudentReports::COURSE){
                    $renderFile = 'partials/_add_course_wise.php';
                }
                if($model->selection_wise == StudentReports::GENDER){
                    $renderFile = 'partials/_add_gender_wise.php';
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    $renderFile = 'partials/_add_course_gender_wise.php';
                }
            }
        }
//        pr($addSelect);
        
        return $this->render('student-reports',[
            'reports' => $reports,
            'model' => $model,
            'renderFile' => $renderFile,
            'totalReport' => $totalReport,
            'academicYearReport' => $academicYearReport,
            'regionalReport' => $regionalReport, 
            'streamReport' => $streamReport,
            'blockReport' =>$blockReport,
            'addSelect' => $addSelect,
        ]);
    }
    
    public function actionStudyCenterListCount()
    {
        $model = new StudentReports;
        $reports = [];
        $reports = $model->getStudyCenterListCount($postParams = 0);
            print_($reports);
        if(Yii::$app->request->post()){
            $postParams = Yii::$app->request->post();
            $reports = $model->getStudyCenterListCount($postParams);
            
        }
        
    }






    public function actionExportAdmission()
    {
        $model = new StudentReports;
        $reports = [];
        $renderFile = 'partials/_whole_student_report.php';
        if(Yii::$app->request->post()){
            $postParams = Yii::$app->request->post();
            $reports = $model->getStudentReports($postParams);
            if($model->selection_type == StudentReports::WHOLE){
                $renderFile = 'partials/_whole_student_report.php';
            }
            if($model->selection_type == StudentReports::STREAM_WISE){
                $renderFile = 'partials/_stream_student_report.php';
            }
            if($model->selection_type == StudentReports::CATEGORY_WISE){
                $renderFile = 'partials/_category_student_report.php';
            }
            if($model->selection_type == StudentReports::RELIGION_WISE){
                $renderFile = 'partials/_religion_student_report.php';
            }
            if($model->selection_type == StudentReports::REGION_WISE){
                $renderFile = 'partials/_regional_student_report.php';
            }
            if($model->selection_type == StudentReports::MEDIUM_WISE){
                $renderFile = 'partials/_medium_student_report.php';
            }
            if($model->selection_type == StudentReports::STATE_WISE){
                $renderFile = 'partials/_state_student_report.php';
            }
        }
        print_r($reports); die;
    }
    
    
}
