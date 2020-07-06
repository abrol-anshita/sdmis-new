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
        $renderFile = '';

        if(Yii::$app->request->post()){
            $postParams = Yii::$app->request->post();
            if($postParams['StudentReports']['selection_type'] == StudentReports::SUBJECT_WISE){
                $reports = $model->getStudentSubjectWiseReport($postParams);
            }else{
                $reports = $model->getNewReport($postParams);
            }
            
            if(!empty($reports)){

            }
            
            if($model->selection_type == StudentReports::SUBJECT_WISE){
                    $renderFile = 'partials/_add_gender_wise.php';
            }elseif($model->selection_type == StudentReports::WHOLE || $model->selection_type == StudentReports::STREAM_WISE){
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
        try {
            $model = new StudentReports;
            $reports = [];
            $renderFile = '';
            $output = "";
            if(Yii::$app->request->post()){
                $postParams = Yii::$app->request->post();
                if($postParams['StudentReports']['selection_type'] == StudentReports::SUBJECT_WISE){
                    $reports = $model->getStudentSubjectWiseReport($postParams);
                }else{
                    $reports = $model->getNewReport($postParams);
            }

            }
            $filename = "StudentAdmission" . time() . '.csv';
            
            if($model->selection_type == StudentReports::SUBJECT_WISE){
                
            }elseif($model->selection_type == StudentReports::WHOLE || $model->selection_type == StudentReports::STREAM_WISE){
                if($model->selection_wise == StudentReports::COURSE){
                    $headerFields = [
                        0 => 'Aggregate',
                        1 => 'Total',
                        2 => 'Secondary',
                        3 => 'SR_Secondary',
                    ];

                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }

                    $output .= "\r\n";
                    if(!empty($reports)){
                        foreach ($reports['academicYear'] as $academic => $acReport){
                            $output .= '"' . $academic . '",';
                            $output .= '"' . ($acReport['secondary'] + $acReport['sr_secondary']) . '",';
                            $output .= '"' . $acReport['secondary'] . '",';
                            $output .= '"' . $acReport['sr_secondary'] . '",';
                            $output .= "\r\n";
                            if(!empty($acReport['regional'])){
                                foreach ($acReport['regional'] as $region => $rcReport){
                                    $output .= '"' . $region. '",';
                                    $output .= '"' . ($rcReport['secondary'] + $rcReport['sr_secondary']) . '",';
                                    $output .= '"' . $rcReport['secondary'] . '",';
                                    $output .= '"' . $rcReport['sr_secondary'] . '",';
                                    $output .= "\r\n";
                                    if(!empty($rcReport['streamCode'])){
                                        foreach ($rcReport['streamCode'] as $stream => $strReport){
                                            $output .= '"' . $stream. '",';
                                            $output .= '"' . ($strReport['secondary'] + $strReport['sr_secondary']) . '",';
                                            $output .= '"' . $strReport['secondary'] . '",';
                                            $output .= '"' . $strReport['sr_secondary'] . '",';
                                            $output .= "\r\n";
                                            if(!empty($strReport['blockCode'])){
                                                foreach ($strReport['blockCode'] as $block => $blkReport){
                                                    $output .= '"' . $block . '",';
                                                    $output .= '"' . ($blkReport['secondary'] + $blkReport['sr_secondary']) . '",';
                                                    $output .= '"' . $blkReport['secondary'] . '",';
                                                    $output .= '"' . $blkReport['sr_secondary'] . '",';
                                                    $output .= "\r\n";

                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if($model->selection_wise == StudentReports::GENDER){
                    $headerFields = [
                        0 => 'Aggregate',
                        1 => 'Total',
                        2 => 'Male',
                        3 => 'Female',
                    ];

                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }

                    $output .= "\r\n";
                    if(!empty($reports)){
                        foreach ($reports['academicYear'] as $academic => $acReport){
                            $output .= '"' . $academic . '",';
                            $output .= '"' . $acReport['male'] + $acReport['female'] . '",';
                            $output .= '"' . $acReport['male'] . '",';
                            $output .= '"' . $acReport['female'] . '",';
                            $output .= "\r\n";
                            if(!empty($acReport['regional'])){
                                foreach ($acReport['regional'] as $region => $rcReport){
                                    $output .= '"' . $region. '",';
                                    $output .= '"' . $rcReport['male'] + $rcReport['female'] . '",';
                                    $output .= '"' . $rcReport['male'] . '",';
                                    $output .= '"' . $rcReport['female'] . '",';
                                    $output .= "\r\n";
                                    if(!empty($rcReport['streamCode'])){
                                        foreach ($rcReport['streamCode'] as $stream => $strReport){
                                            $output .= '"' . $stream. '",';
                                            $output .= '"' . $strReport['male'] + $strReport['female'] . '",';
                                            $output .= '"' . $strReport['male'] . '",';
                                            $output .= '"' . $strReport['female'] . '",';
                                            $output .= "\r\n";
                                            if(!empty($strReport['blockCode'])){
                                                foreach ($strReport['blockCode'] as $block => $blkReport){
                                                    $output .= '"' . $block . '",';
                                                    $output .= '"' . $blkReport['male'] + $blkReport['female'] . '",';
                                                    $output .= '"' . $blkReport['male'] . '",';
                                                    $output .= '"' . $blkReport['female'] . '",';
                                                    $output .= "\r\n";
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    $headerFields = [
                        0 => 'Aggregate',
                        1 => 'Total',
                        2 => 'MaleTotal',
                        3 => 'FemaleTotal',
                        4 => 'SecMale',
                        5 => 'SecFemale',
                        6 => 'SecTotal',
                        7 => 'SrSecMale',
                        8 => 'SrSecFemale',
                        9 => 'SrSecTotal',
                    ];

                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }

                    $output .= "\r\n";
                    if(!empty($reports)){
                        foreach ($reports['academicYear'] as $academic => $acReport){
                            $output .= '"' . $academic . '",';
                            $output .= '"' . ($acReport['sec_male'] + $acReport['sec_female'] + $acReport['sen_male'] + $acReport['sen_female']) . '",';
                            $output .= '"' . ($acReport['sec_male'] + $acReport['sen_male'])  .'",';
                            $output .= '"' . ($acReport['sec_female'] + $acReport['sen_female'])  .'",';
                            $output .= '"' . $acReport['sec_male'] . '",';
                            $output .= '"' . $acReport['sec_female'] . '",';
                            $output .= '"' . ($acReport['sec_male'] + $acReport['sec_female'])  .'",';
                            $output .= '"' . $acReport['sen_male'] . '",';
                            $output .= '"' . $acReport['sen_female'] . '",';
                            $output .= '"' . ($acReport['sen_male'] + $acReport['sen_female'])  .'",';
                            $output .= "\r\n";
                            if(!empty($acReport['regional'])){
                                foreach ($acReport['regional'] as $region => $rcReport){
                                    $output .= '"' . $region. '",';
                                    $output .= '"' . ($rcReport['sec_male'] + $rcReport['sec_female'] + $rcReport['sen_male'] + $rcReport['sen_female']) . '",';
                                    $output .= '"' . ($rcReport['sec_male'] + $rcReport['sen_male'])  .'",';
                                    $output .= '"' . ($rcReport['sec_female'] + $rcReport['sen_female'])  .'",';
                                    $output .= '"' . $rcReport['sec_male'] . '",';
                                    $output .= '"' . $rcReport['sec_female'] . '",';
                                    $output .= '"' . ($rcReport['sec_male'] + $rcReport['sec_female'])  .'",';
                                    $output .= '"' . $rcReport['sen_male'] . '",';
                                    $output .= '"' . $rcReport['sen_female'] . '",';
                                    $output .= '"' . ($rcReport['sen_male'] + $rcReport['sen_female'])  .'",';
                                    $output .= "\r\n";
                                    if(!empty($rcReport['streamCode'])){
                                        foreach ($rcReport['streamCode'] as $stream => $strReport){
                                            $output .= '"' . $stream. '",';
                                            $output .= '"' . ($strReport['sec_male'] + $strReport['sec_female'] + $strReport['sen_male'] + $strReport['sen_female']) . '",';
                                            $output .= '"' . ($strReport['sec_male'] + $strReport['sen_male'])  .'",';
                                            $output .= '"' . ($strReport['sec_female'] + $strReport['sen_female'])  .'",';
                                            $output .= '"' . $strReport['sec_male'] . '",';
                                            $output .= '"' . $strReport['sec_female'] . '",';
                                            $output .= '"' . ($strReport['sec_male'] + $strReport['sec_female'])  .'",';
                                            $output .= '"' . $strReport['sen_male'] . '",';
                                            $output .= '"' . $strReport['sen_female'] . '",';
                                            $output .= '"' . ($strReport['sen_male'] + $strReport['sen_female'])  .'",';
                                            $output .= "\r\n";
                                            if(!empty($strReport['blockCode'])){
                                                foreach ($strReport['blockCode'] as $block => $blkReport){
                                                    $output .= '"' . $block . '",';
                                                    $output .= '"' . ($blkReport['sec_male'] + $blkReport['sec_female'] + $blkReport['sen_male'] + $blkReport['sen_female']) . '",';
                                                    $output .= '"' . ($blkReport['sec_male'] + $blkReport['sen_male'])  .'",';
                                                    $output .= '"' . ($blkReport['sec_female'] + $blkReport['sen_female'])  .'",';
                                                    $output .= '"' . $blkReport['sec_male'] . '",';
                                                    $output .= '"' . $blkReport['sec_female'] . '",';
                                                    $output .= '"' . ($blkReport['sec_male'] + $blkReport['sec_female'])  .'",';
                                                    $output .= '"' . $blkReport['sen_male'] . '",';
                                                    $output .= '"' . $blkReport['sen_female'] . '",';
                                                    $output .= '"' . ($blkReport['sen_male'] + $blkReport['sen_female'])  .'",';
                                                    $output .= "\r\n";
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }else{
                if($model->selection_wise == StudentReports::COURSE){
                    $headerFields = [
                        0 => 'Aggregate',
                        1 => 'Total',
                        2 => 'Secondary',
                        3 => 'SR_Secondary',
                    ];

                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }

                    $output .= "\r\n";
                    if(!empty($reports)){
                        foreach ($reports['academicYear'] as $academic => $acReport){
                            $output .= '"' . $academic . '",';
                            $output .= '"' . ($acReport['secondary'] + $acReport['sr_secondary']) . '",';
                            $output .= '"' . $acReport['secondary'] . '",';
                            $output .= '"' . $acReport['sr_secondary'] . '",';
                            $output .= "\r\n";
                            if(!empty($acReport['addRecord'])){
                                foreach ($acReport['addRecord'] as $addName => $addReport){
                                    $output .= '"' . $addName . '",';
                                    $output .= '"' . ($addReport['secondary'] + $addReport['sr_secondary']) . '",';
                                    $output .= '"' . $addReport['secondary'] . '",';
                                    $output .= '"' . $addReport['sr_secondary'] . '",';
                                    $output .= "\r\n";
                                    if(!empty($addReport['regional'])){              
                                        foreach ($acReport['regional'] as $region => $rcReport){
                                            $output .= '"' . $region. '",';
                                            $output .= '"' . ($rcReport['secondary'] + $rcReport['sr_secondary']) . '",';
                                            $output .= '"' . $rcReport['secondary'] . '",';
                                            $output .= '"' . $rcReport['sr_secondary'] . '",';
                                            $output .= "\r\n";
                                            if(!empty($rcReport['streamCode'])){
                                                foreach ($rcReport['streamCode'] as $stream => $strReport){
                                                    $output .= '"' . $stream. '",';
                                                    $output .= '"' . ($strReport['secondary'] + $strReport['sr_secondary']) . '",';
                                                    $output .= '"' . $strReport['secondary'] . '",';
                                                    $output .= '"' . $strReport['sr_secondary'] . '",';
                                                    $output .= "\r\n";
                                                    if(!empty($strReport['blockCode'])){
                                                        foreach ($strReport['blockCode'] as $block => $blkReport){
                                                            $output .= '"' . $block . '",';
                                                            $output .= '"' . ($blkReport['secondary'] + $blkReport['sr_secondary']) . '",';
                                                            $output .= '"' . $blkReport['secondary'] . '",';
                                                            $output .= '"' . $blkReport['sr_secondary'] . '",';
                                                            $output .= "\r\n";

                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if($model->selection_wise == StudentReports::GENDER){
                    $headerFields = [
                        0 => 'Aggregate',
                        1 => 'Total',
                        2 => 'Male',
                        3 => 'Female',
                    ];

                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }

                    $output .= "\r\n";
                    if(!empty($reports)){
                        foreach ($reports['academicYear'] as $academic => $acReport){
                            $output .= '"' . $academic . '",';
                            $output .= '"' . $acReport['male'] + $acReport['female'] . '",';
                            $output .= '"' . $acReport['male'] . '",';
                            $output .= '"' . $acReport['female'] . '",';
                            $output .= "\r\n";
                            if(!empty($acReport['addRecord'])){
                                foreach ($acReport['addRecord'] as $addName => $addReport){
                                    $output .= '"' . $addName . '",';
                                    $output .= '"' . ($addReport['male'] + $addReport['female']) . '",';
                                    $output .= '"' . $addReport['male'] . '",';
                                    $output .= '"' . $addReport['female'] . '",';
                                    $output .= "\r\n";
                                    if(!empty($addReport['regional'])){
                                        foreach ($acReport['regional'] as $region => $rcReport){
                                            $output .= '"' . $region. '",';
                                            $output .= '"' . $rcReport['male'] + $rcReport['female'] . '",';
                                            $output .= '"' . $rcReport['male'] . '",';
                                            $output .= '"' . $rcReport['female'] . '",';
                                            $output .= "\r\n";
                                            if(!empty($rcReport['streamCode'])){
                                                foreach ($rcReport['streamCode'] as $stream => $strReport){
                                                    $output .= '"' . $stream. '",';
                                                    $output .= '"' . $strReport['male'] + $strReport['female'] . '",';
                                                    $output .= '"' . $strReport['male'] . '",';
                                                    $output .= '"' . $strReport['female'] . '",';
                                                    $output .= "\r\n";
                                                    if(!empty($strReport['blockCode'])){
                                                        foreach ($strReport['blockCode'] as $block => $blkReport){
                                                            $output .= '"' . $block . '",';
                                                            $output .= '"' . $blkReport['male'] + $blkReport['female'] . '",';
                                                            $output .= '"' . $blkReport['male'] . '",';
                                                            $output .= '"' . $blkReport['female'] . '",';
                                                            $output .= "\r\n";
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }

                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    $headerFields = [
                        0 => 'Aggregate',
                        1 => 'Total',
                        2 => 'MaleTotal',
                        3 => 'FemaleTotal',
                        4 => 'SecMale',
                        5 => 'SecFemale',
                        6 => 'SecTotal',
                        7 => 'SrSecMale',
                        8 => 'SrSecFemale',
                        9 => 'SrSecTotal',
                    ];

                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }

                    $output .= "\r\n";
                    if(!empty($reports)){
                        foreach ($reports['academicYear'] as $academic => $acReport){
                            $output .= '"' . $academic . '",';
                            $output .= '"' . ($acReport['sec_male'] + $acReport['sec_female'] + $acReport['sen_male'] + $acReport['sen_female']) . '",';
                            $output .= '"' . ($acReport['sec_male'] + $acReport['sen_male'])  .'",';
                            $output .= '"' . ($acReport['sec_female'] + $acReport['sen_female'])  .'",';
                            $output .= '"' . $acReport['sec_male'] . '",';
                            $output .= '"' . $acReport['sec_female'] . '",';
                            $output .= '"' . ($acReport['sec_male'] + $acReport['sec_female'])  .'",';
                            $output .= '"' . $acReport['sen_male'] . '",';
                            $output .= '"' . $acReport['sen_female'] . '",';
                            $output .= '"' . ($acReport['sen_male'] + $acReport['sen_female'])  .'",';
                            $output .= "\r\n";
                            if(!empty($acReport['addRecord'])){
                                foreach ($acReport['addRecord'] as $addName => $addReport){
                                    $output .= '"' . $addName . '",';
                                    $output .= '"' . ($addReport['sec_male'] + $addReport['sec_female'] + $addReport['sen_male'] + $addReport['sen_female']) . '",';
                                    $output .= '"' . ($addReport['sec_male'] + $addReport['sen_male'])  .'",';
                                    $output .= '"' . ($addReport['sec_female'] + $addReport['sen_female'])  .'",';
                                    $output .= '"' . $addReport['sec_male'] . '",';
                                    $output .= '"' . $addReport['sec_female'] . '",';
                                    $output .= '"' . ($addReport['sec_male'] + $addReport['sec_female'])  .'",';
                                    $output .= '"' . $addReport['sen_male'] . '",';
                                    $output .= '"' . $addReport['sen_female'] . '",';
                                    $output .= '"' . ($addReport['sen_male'] + $addReport['sen_female'])  .'",';
                                    $output .= "\r\n";
                                    if(!empty($addReport['regional'])){
                                        foreach ($acReport['regional'] as $region => $rcReport){
                                            $output .= '"' . $region. '",';
                                            $output .= '"' . ($rcReport['sec_male'] + $rcReport['sec_female'] + $rcReport['sen_male'] + $rcReport['sen_female']) . '",';
                                            $output .= '"' . ($rcReport['sec_male'] + $rcReport['sen_male'])  .'",';
                                            $output .= '"' . ($rcReport['sec_female'] + $rcReport['sen_female'])  .'",';
                                            $output .= '"' . $rcReport['sec_male'] . '",';
                                            $output .= '"' . $rcReport['sec_female'] . '",';
                                            $output .= '"' . ($rcReport['sec_male'] + $rcReport['sec_female'])  .'",';
                                            $output .= '"' . $rcReport['sen_male'] . '",';
                                            $output .= '"' . $rcReport['sen_female'] . '",';
                                            $output .= '"' . ($rcReport['sen_male'] + $rcReport['sen_female'])  .'",';
                                            $output .= "\r\n";
                                            if(!empty($rcReport['streamCode'])){
                                                foreach ($rcReport['streamCode'] as $stream => $strReport){
                                                    $output .= '"' . $stream. '",';
                                                    $output .= '"' . ($strReport['sec_male'] + $strReport['sec_female'] + $strReport['sen_male'] + $strReport['sen_female']) . '",';
                                                    $output .= '"' . ($strReport['sec_male'] + $strReport['sen_male'])  .'",';
                                                    $output .= '"' . ($strReport['sec_female'] + $strReport['sen_female'])  .'",';
                                                    $output .= '"' . $strReport['sec_male'] . '",';
                                                    $output .= '"' . $strReport['sec_female'] . '",';
                                                    $output .= '"' . ($strReport['sec_male'] + $strReport['sec_female'])  .'",';
                                                    $output .= '"' . $strReport['sen_male'] . '",';
                                                    $output .= '"' . $strReport['sen_female'] . '",';
                                                    $output .= '"' . ($strReport['sen_male'] + $strReport['sen_female'])  .'",';
                                                    $output .= "\r\n";
                                                    if(!empty($strReport['blockCode'])){
                                                        foreach ($strReport['blockCode'] as $block => $blkReport){
                                                            $output .= '"' . $block . '",';
                                                            $output .= '"' . ($blkReport['sec_male'] + $blkReport['sec_female'] + $blkReport['sen_male'] + $blkReport['sen_female']) . '",';
                                                            $output .= '"' . ($blkReport['sec_male'] + $blkReport['sen_male'])  .'",';
                                                            $output .= '"' . ($blkReport['sec_female'] + $blkReport['sen_female'])  .'",';
                                                            $output .= '"' . $blkReport['sec_male'] . '",';
                                                            $output .= '"' . $blkReport['sec_female'] . '",';
                                                            $output .= '"' . ($blkReport['sec_male'] + $blkReport['sec_female'])  .'",';
                                                            $output .= '"' . $blkReport['sen_male'] . '",';
                                                            $output .= '"' . $blkReport['sen_female'] . '",';
                                                            $output .= '"' . ($blkReport['sen_male'] + $blkReport['sen_female'])  .'",';
                                                            $output .= "\r\n";
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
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
    
    public function actionPrintAdmission()
    {
        try {
            $model = new StudentReports;
            $reports = [];
            $renderFile = '';
            $output = "";
            if(Yii::$app->request->post()){
                $postParams = Yii::$app->request->post();
                $reports = $model->getNewReport($postParams);
            }

            if($model->selection_type == StudentReports::WHOLE || $model->selection_type == StudentReports::STREAM_WISE){
                if($model->selection_wise == StudentReports::COURSE){
                return $this->renderPartial('partials/_admission_course_print', ['reports' => $reports]);
                }
                if($model->selection_wise == StudentReports::GENDER){
                return $this->renderPartial('partials/_admission_gender_print', ['reports' => $reports]);
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                return $this->renderPartial('partials/_admission_course_gender_print', ['reports' => $reports]);
                }
            }else{
                if($model->selection_wise == StudentReports::COURSE){
                return $this->renderPartial('partials/_admission_add_course_print', ['reports' => $reports]);
                }
                if($model->selection_wise == StudentReports::GENDER){
                return $this->renderPartial('partials/_admission_add_gender_print', ['reports' => $reports]);
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                return $this->renderPartial('partials/_admission_add_course_gender_print', ['reports' => $reports]);
                }
            }
        }
        catch (Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionSubjectWiseAdmission()
    {
        $model = new StudentReports;
        $reports = [];
        $renderFile = '';
        if(Yii::$app->request->post()){
                $postParams = Yii::$app->request->post();
                $reports = $model->getStudentSubjectWiseReport($postParams);
//               pr($reports);
            }
                if(!empty($reports)){
                    $renderFile = 'partials/_add_gender_wise.php';
                }
                
        return $this->render('subject-student-report',[
            'reports' => $reports,
            'model' => $model,
            'renderFile' => $renderFile,
        ]);
    }
    
    public function actionSubjectStudentExportAdmission()
    {
        try {
            $model = new StudentReports;
            $reports = [];
            $renderFile = '';
            $output = "";
            if(Yii::$app->request->post()){
                $postParams = Yii::$app->request->post();
                $reports = $model->getStudentSubjectWiseReport($postParams);
                //pr($reports);
            }
            $filename = "SubjectStudentAdmission" . time() . '.csv';
            $headerFields = [
                        0 => 'Aggregate',
                        1 => 'Total',
                        2 => 'Male',
                        3 => 'Female',
                    ];

                    $output = "";
                    for ($f = 0; $f < count($headerFields); $f++) {
                        $output .= '"' . $headerFields[$f] . '",';
                    }

                    $output .= "\r\n";
                    if(!empty($reports)){
                        foreach ($reports['academicYear'] as $academic => $acReport){
                            $output .= '"' . $academic . '",';
                            $output .= '"' . ($acReport['male'] + $acReport['female']) . '",';
                            $output .= '"' . $acReport['male'] . '",';
                            $output .= '"' . $acReport['female'] . '",';
                            $output .= "\r\n";
                            if(!empty($acReport['addRecord'])){
                                foreach ($acReport['addRecord'] as $addName => $addReport){
                                    $output .= '"' . $addName . '",';
                                    $output .= '"' . ($addReport['male'] + $addReport['female']) . '",';
                                    $output .= '"' . $addReport['male'] . '",';
                                    $output .= '"' . $addReport['female'] . '",';
                                    $output .= "\r\n";
                                    if(!empty($addReport['regional'])){
                                        foreach ($addReport['regional'] as $region => $rcReport){
                                            $output .= '"' . $region. '",';
                                            $output .= '"' . ($rcReport['male'] + $rcReport['female']) . '",';
                                            $output .= '"' . $rcReport['male'] . '",';
                                            $output .= '"' . $rcReport['female'] . '",';
                                            $output .= "\r\n";
                                            if(!empty($rcReport['streamCode'])){
                                                foreach ($rcReport['streamCode'] as $stream => $strReport){
                                                    $output .= '"' . $stream. '",';
                                                    $output .= '"' . ($strReport['male'] + $strReport['female']) . '",';
                                                    $output .= '"' . $strReport['male'] . '",';
                                                    $output .= '"' . $strReport['female'] . '",';
                                                    $output .= "\r\n";
                                                    if(!empty($strReport['blockCode'])){
                                                        foreach ($strReport['blockCode'] as $block => $blkReport){
                                                            $output .= '"' . $block . '",';
                                                            $output .= '"' . ($blkReport['male'] + $blkReport['female']) . '",';
                                                            $output .= '"' . $blkReport['male'] . '",';
                                                            $output .= '"' . $blkReport['female'] . '",';
                                                            $output .= "\r\n";
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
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
    
    public function actionSubjectStudentPrintAdmission()
    {
        try {
            $model = new StudentReports;
            $reports = [];
            $renderFile = '';
            $output = "";
            if(Yii::$app->request->post()){
                $postParams = Yii::$app->request->post();
                $reports = $model->getStudentSubjectWiseReport($postParams);
            }
            return $this->renderPartial('partials/_admission_add_gender_print', ['reports' => $reports]);
        }
        catch (Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionGetSubjects()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();
            if (empty($postData['courseCode'])) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $params = [
                'courseCode' => $postData['courseCode']
            ];
            $subject = \common\models\Subject::getSubjectDropdown($postData['courseCode']);
            $str = '';
            if (!empty($subject)) {
                $str .= "<option value=''>Select Subject</option>";
                foreach ($subject as $key => $sub) {
                    $str .= "<option value='" . $key . "'>" . $sub . "</option>";
                }
            }
            else {
                $str .= "<option value=''>Select Subject</option>";
            }

            return $str;
        }
    }
}
