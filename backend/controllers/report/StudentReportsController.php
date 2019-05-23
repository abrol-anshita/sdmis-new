<?php
namespace backend\controllers\report;

use Yii;
use common\models\report\PublicExamSearch;
use common\models\Student;
use common\models\StudentRecheckSubject;
use common\models\StudentSubject;
use common\models\StudentFee;
use common\models\report\StudentReports;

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
   public function actionRegionalCenterWise()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        $model = new \common\models\report\StudentReports;
        if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
        $dataProvider = $model->searchAdmissionCourseWise(Yii::$app->request->queryParams);

        return $this->render('regional-center-wise', [
                    'model' => $model,
                    'reports' => $dataProvider
        ]);
          
    }
    public function actionRegionalCenterWiseExport() 
    {
        try 
        {
             $model = new \common\models\report\StudentReports;
           
             if (!empty($this->regionalCode)) {
            $model->regional_code = $this->regionalCode;
        }
          
            $studentData = $model->searchAdmissionCourseWise(Yii::$app->request->queryParams);
            $filename = "RegionalCenter" . time() . '.csv';
            $headerFields = [
                0 => 'stateName',
                1 => 'districtName',
                2 => 'ReligionName',
                3 => 'SocialName',
                4=> 'disabilityName',
                5=>'regional',
                6=>'studyCenterName',
                7=>'secondary',
                8=>'seniorSecondary'
                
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
                    $output .= '"' . $student['stateName'] . '",';
                    $output .= '"' . $student['districtName'] . '",';
                    $output .= '"' . $student['ReligionName'] . '",';
                    $output .= '"' . $student['SocialName'] . '",';
                    $output .= '"' . $student['disabilityName'] . '",';
                    $output .= '"' . $student['studyCenterName'] . '",';
                    $output .= '"' . $student['secondary'] . '",';
                    $output .= '"' . $student['seniorSecondary'] . '",';
                   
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
    
    
}
