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
use common\models\AuthItem;
use components\Security;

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
	    if (!Yii::$app->user->hasModulePermission(AuthItem::STUDENT_REPORT)) {
	        throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
	    }
        // if (!Yii::$app->user->hasAdminRole() && !Yii::$app->user->hasSubAdminRole()) {
	    //     throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
	    // }

	    return parent::beforeAction($action);
	}
    
   public function actionRegionalCenterWise()
   {
       if (!Yii::$app->user->can(AuthItem::REGIONAL_CENTER_WISE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        if (!Yii::$app->user->can(AuthItem::REGIONAL_CENTER_WISE_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionRcWiseStudents()
    {
        if (!Yii::$app->user->can(AuthItem::RC_WISE_STUDENTS)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        if (!Yii::$app->user->can(AuthItem::RC_WISE_STUDENTS_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionSubjectWiseExamfee()
    {
        if (!Yii::$app->user->can(AuthItem::SUBJECT_WISE_EXAM_FEE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        if (!Yii::$app->user->can(AuthItem::SUBJECT_WISE_EXAM_FEE_EXPORT)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
        catch (\Exception $ex) 
        {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionAdmission()
    {
        if (!Yii::$app->user->can(AuthItem::ADMISSION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        $model = new StudentReports;
        $reports = [];
        $renderFile = '';

        if(Yii::$app->request->post()){
            $postParams = Yii::$app->request->post();
            if($postParams['StudentReports']['selection_type'] == StudentReports::SUBJECT_WISE){
                $reports = $model->getStudentSubjectWiseReport($postParams);
            }else{
                if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                    $reports = $model->getNewReportObe($postParams);
                }else{
                    $reports = $model->getNewReport($postParams);
                }
            }
            
            if(!empty($reports)){

            }
            
            if($model->selection_type == StudentReports::SUBJECT_WISE){
                    $renderFile = 'partials/_add_gender_wise.php';
            }elseif($model->selection_type == StudentReports::WHOLE || $model->selection_type == StudentReports::STREAM_WISE){
                if($model->selection_wise == StudentReports::COURSE){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $renderFile = 'partials/_obe_course_wise.php';
                    }else{
                        $renderFile = 'partials/_course_wise.php';
                    }
                }
                if($model->selection_wise == StudentReports::GENDER){
                    $renderFile = 'partials/_gender_wise.php';
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $renderFile = 'partials/_obe_course_gender_wise.php';
                    }else{
                        $renderFile = 'partials/_course_gender_wise.php';
                    }
                }
            }else{
                if($model->selection_wise == StudentReports::COURSE){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $renderFile = 'partials/_add_obe_course_wise.php';
                    }else{
                        $renderFile = 'partials/_add_course_wise.php';
                    }
                }
                if($model->selection_wise == StudentReports::GENDER){
                    $renderFile = 'partials/_add_gender_wise.php';
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $renderFile = 'partials/_add_obe_course_gender_wise.php';
                    }else{
                        $renderFile = 'partials/_add_course_gender_wise.php';
                    }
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
            //print_($reports);
        if(Yii::$app->request->post()){
            $postParams = Yii::$app->request->post();
            $reports = $model->getStudyCenterListCount($postParams);
            
        }
        
    }






    public function actionExportAdmission()
    {
        if (!Yii::$app->user->can(AuthItem::EXPORT_ADMISSION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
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
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                    $reports = $model->getNewReportObe($postParams);
                }else{
                    $reports = $model->getNewReport($postParams);
                }
            }

            }
            $filename = "StudentAdmission" . time() . '.csv';
            
            if($model->selection_type == StudentReports::SUBJECT_WISE){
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
                            }
                        }
                    }
                }
            }elseif($model->selection_type == StudentReports::WHOLE || $model->selection_type == StudentReports::STREAM_WISE){
                if($model->selection_wise == StudentReports::COURSE){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $headerFields = [
                            0 => 'Aggregate',
                            1 => 'Total',
                            2 => 'Level A',
                            3 => 'Level B',
                            4 => 'Level C',
                        ];

                        $output = "";
                        for ($f = 0; $f < count($headerFields); $f++) {
                            $output .= '"' . $headerFields[$f] . '",';
                        }

                        $output .= "\r\n";
                        if(!empty($reports)){
                            foreach ($reports['academicYear'] as $academic => $acReport){
                                $output .= '"' . $academic . '",';
                                $output .= '"' . ($acReport['level_A'] + $acReport['level_B'] + $acReport['level_C'] ) . '",';
                                $output .= '"' . $acReport['level_A'] . '",';
                                $output .= '"' . $acReport['level_B'] . '",';
                                $output .= '"' . $acReport['level_C'] . '",';
                                $output .= "\r\n";
                            }
                        }
                    }else{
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
                        }
                    }
                }

                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $headerFields = [
                            0 => 'Aggregate',
                            1 => 'Total',
                            2 => 'MaleTotal',
                            3 => 'FemaleTotal',
                            4 => 'LevelAMale',
                            5 => 'LevelAFemale',
                            6 => 'LevelATotal',
                            7 => 'LevelBMale',
                            8 => 'LevelBFemale',
                            9 => 'LevelBTotal',
                            10 => 'LevelCMale',
                            11 => 'LevelCFemale',
                            12 => 'LevelCTotal',
                        ];

                        $output = "";
                        for ($f = 0; $f < count($headerFields); $f++) {
                            $output .= '"' . $headerFields[$f] . '",';
                        }

                        $output .= "\r\n";
                        if(!empty($reports)){
                            foreach ($reports['academicYear'] as $academic => $acReport){
                                $output .= '"' . $academic . '",';
                                $output .= '"' . ($acReport['lvl_a_male'] + $acReport['lvl_a_female'] + $acReport['lvl_b_male'] + $acReport['lvl_b_female'] + $acReport['lvl_c_male'] + $acReport['lvl_c_female']) . '",';
                                $output .= '"' . ($acReport['lvl_a_male'] + $acReport['lvl_b_male'])  .'",';
                                $output .= '"' . ($acReport['lvl_a_female'] + $acReport['lvl_b_female'])  .'",';
                                $output .= '"' . $acReport['lvl_a_male'] . '",';
                                $output .= '"' . $acReport['lvl_a_female'] . '",';
                                $output .= '"' . ($acReport['lvl_a_male'] + $acReport['lvl_a_female'])  .'",';
                                $output .= '"' . $acReport['lvl_b_male'] . '",';
                                $output .= '"' . $acReport['lvl_b_female'] . '",';
                                $output .= '"' . ($acReport['lvl_b_male'] + $acReport['lvl_b_female'])  .'",';
                                $output .= '"' . $acReport['lvl_c_male'] . '",';
                                $output .= '"' . $acReport['lvl_c_female'] . '",';
                                $output .= '"' . ($acReport['lvl_c_male'] + $acReport['lvl_c_female'])  .'",';
                                $output .= "\r\n";
                            }
                        }

                    }else{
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
                            }
                        }
                    }    
                }
            }else{
                if($model->selection_wise == StudentReports::COURSE){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $headerFields = [
                            0 => 'Aggregate',
                            1 => 'Total',
                            2 => 'Level A',
                            3 => 'Level B',
                            6 => 'Level C',
                        ];

                        $output = "";
                        for ($f = 0; $f < count($headerFields); $f++) {
                            $output .= '"' . $headerFields[$f] . '",';
                        }

                        $output .= "\r\n";
                        if(!empty($reports)){
                            foreach ($reports['academicYear'] as $academic => $acReport){
                                $output .= '"' . $academic . '",';
                                $output .= '"' . ($acReport['level_A'] + $acReport['level_B'] + $acReport['level_C']) . '",';
                                $output .= '"' . $acReport['level_A'] . '",';
                                $output .= '"' . $acReport['level_B'] . '",';
                                $output .= '"' . $acReport['level_C'] . '",';
                                $output .= "\r\n";
                                if(!empty($acReport['addRecord'])){
                                    foreach ($acReport['addRecord'] as $addName => $addReport){
                                        $output .= '"' . $addName . '",';
                                        $output .= '"' . ($addReport['level_A'] + $addReport['level_B'] + $addReport['level_C']) . '",';
                                        $output .= '"' . $addReport['level_A'] . '",';
                                        $output .= '"' . $addReport['level_B'] . '",';
                                        $output .= '"' . $addReport['level_C'] . '",';
                                        $output .= "\r\n";
                                    }
                                }
                            }
                        }
                    }else{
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
                                }
                            }
                        }
                    }
                }

                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
$headerFields = [
                            0 => 'Aggregate',
                            1 => 'Total',
                            2 => 'MaleTotal',
                            3 => 'FemaleTotal',
                            4 => 'LevelAMale',
                            5 => 'LevelAFemale',
                            6 => 'LevelATotal',
                            7 => 'LevelBMale',
                            8 => 'LevelBFemale',
                            9 => 'LevelBTotal',
                            10 => 'LevelCMale',
                            11 => 'LevelCFemale',
                            12 => 'LevelCTotal',
                        ];

                        $output = "";
                        for ($f = 0; $f < count($headerFields); $f++) {
                            $output .= '"' . $headerFields[$f] . '",';
                        }

                        $output .= "\r\n";
                        if(!empty($reports)){
                            foreach ($reports['academicYear'] as $academic => $acReport){
                                $output .= '"' . $academic . '",';
                                $output .= '"' . ($acReport['lvl_a_male'] + $acReport['lvl_a_female'] + $acReport['lvl_b_male'] + $acReport['lvl_b_female'] + $acReport['lvl_c_male'] + $acReport['lvl_c_female']) . '",';
                                $output .= '"' . ($acReport['lvl_a_male'] + $acReport['lvl_b_male'])  .'",';
                                $output .= '"' . ($acReport['lvl_a_female'] + $acReport['lvl_b_female'])  .'",';
                                $output .= '"' . $acReport['lvl_a_male'] . '",';
                                $output .= '"' . $acReport['lvl_a_female'] . '",';
                                $output .= '"' . ($acReport['lvl_a_male'] + $acReport['lvl_a_female'])  .'",';
                                $output .= '"' . $acReport['lvl_b_male'] . '",';
                                $output .= '"' . $acReport['lvl_b_female'] . '",';
                                $output .= '"' . ($acReport['lvl_b_male'] + $acReport['lvl_b_female'])  .'",';
                                $output .= '"' . $acReport['lvl_c_male'] . '",';
                                $output .= '"' . $acReport['lvl_c_female'] . '",';
                                $output .= '"' . ($acReport['lvl_c_male'] + $acReport['lvl_c_female'])  .'",';
                                $output .= "\r\n";
                                if(!empty($acReport['addRecord'])){
                                    foreach ($acReport['addRecord'] as $addName => $addReport){
                                        $output .= '"' . $addName . '",';
                                        $output .= '"' . ($addReport['lvl_a_male'] + $addReport['lvl_a_female'] + $addReport['lvl_b_male'] + $addReport['lvl_b_female'] + $addReport['lvl_c_male'] + $addReport['lvl_c_female']) . '",';
                                        $output .= '"' . ($addReport['lvl_a_male'] + $addReport['lvl_b_male'])  .'",';
                                        $output .= '"' . ($addReport['lvl_a_female'] + $addReport['lvl_b_female'])  .'",';
                                        $output .= '"' . $addReport['lvl_a_male'] . '",';
                                        $output .= '"' . $addReport['lvl_a_female'] . '",';
                                        $output .= '"' . ($addReport['lvl_a_male'] + $addReport['lvl_a_female'])  .'",';
                                        $output .= '"' . $addReport['lvl_b_male'] . '",';
                                        $output .= '"' . $addReport['lvl_b_female'] . '",';
                                        $output .= '"' . ($addReport['lvl_b_male'] + $addReport['lvl_b_female'])  .'",';
                                        $output .= '"' . $addReport['lvl_c_male'] . '",';
                                        $output .= '"' . $addReport['lvl_c_female'] . '",';
                                        $output .= '"' . ($addReport['lvl_c_male'] + $addReport['lvl_c_female'])  .'",';
                                        $output .= "\r\n";
                                    }
                                }
                            }
                        }
                    }else{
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
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionPrintAdmission()
    {
        if (!Yii::$app->user->can(AuthItem::PRINT_ADMISSION)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        try {
            $model = new StudentReports;
            $reports = [];
            $renderFile = '';
            $output = "";
            $paramsVal = "";
            if(Yii::$app->request->post()){
                $postParams = Yii::$app->request->post();
                if($postParams['StudentReports']['selection_type'] == StudentReports::SUBJECT_WISE){
                    $reports = $model->getStudentSubjectWiseReport($postParams);
                }else{
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        $reports = $model->getNewReportObe($postParams);
                    }else{
                        $reports = $model->getNewReport($postParams);
                    }
                }
                $paramsVal = $postParams['StudentReports'];
            }

            if($model->selection_type == StudentReports::SUBJECT_WISE){
                return $this->renderPartial('partials/_admission_add_gender_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
            }elseif($model->selection_type == StudentReports::WHOLE || $model->selection_type == StudentReports::STREAM_WISE){
                if($model->selection_wise == StudentReports::COURSE){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        return $this->renderPartial('partials/_admission_obe_course_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }else{
                        return $this->renderPartial('partials/_admission_course_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }
                }
                if($model->selection_wise == StudentReports::GENDER){
                return $this->renderPartial('partials/_admission_gender_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){
                        return $this->renderPartial('partials/_admission_obe_course_gender_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }else{
                        return $this->renderPartial('partials/_admission_course_gender_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }
                }
            }else{
                if($model->selection_wise == StudentReports::COURSE){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){  
                        return $this->renderPartial('partials/_admission_add_obe_course_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }else{
                        return $this->renderPartial('partials/_admission_add_course_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }
                }
                if($model->selection_wise == StudentReports::GENDER){
                return $this->renderPartial('partials/_admission_add_gender_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                }
                if($model->selection_wise == StudentReports::COURSE_GENDER){
                    if(!empty($postParams['StudentReports']['stream_arr']) && $postParams['StudentReports']['stream_arr'][0] == \common\models\Stream::STREAM_5CODE){  
                        return $this->renderPartial('partials/_admission_add_obe_course_gender_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }else{
                        return $this->renderPartial('partials/_admission_add_course_gender_print', ['reports' => $reports, 'paramsVal' => $paramsVal]);
                    }
                }
            }
        }
        catch (\Exception $ex) {
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
    public function actionGetSubjects()
    {
        if (Yii::$app->request->isAjax) {
            $postData = Yii::$app->request->post();

            $courseCode = Security::cryptoAesDecrypt($postData['courseCode'], Yii::$app->params['hashKey']);
            if (empty($courseCode)) {
                throw new \components\exceptions\AppException('Invalid Args supplied !!');
            }
            $params = [
                'courseCode' => $courseCode
            ];
            $subject = \common\models\Subject::getSubjectDropdown($courseCode);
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
