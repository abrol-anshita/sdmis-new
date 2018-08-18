<?php
namespace console\controllers\import;

use Yii;

/**
 * Description of ImportController
 *
 * @author Ravi Sikarwar
 */
class CourseMediumController extends \yii\console\Controller
{
    
    public function actionIndex()
    {
        set_time_limit(0);

        try {
            // Import Study Center
//            $this->getStudyCenterMediumAndImport();
            $this->getStudyCenterCourseAndImport();

            // Import States
            //$this->getStateAndImport();

            // Import District
            //$this->getDistrictAndImport();

            echo "Import Successful";
            exit;
        }
        catch (\Exception $e) {
            print $e;
        }
    }
    
    public function getStudyCenterMediumAndImport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $existingMediums = [
            1 => 'English',
            2 => 'Hindi',
            3 => 'Telugu',
            4 => 'Marathi',
            5 => 'Urdu',
            6 => 'Gujarati',
            7 => 'Malayalam',
            8 => 'Odiya',
            9 => 'Tamil',
            10 => 'Bengali'
        ];
        $exStudyCenterMediums = \common\models\base\ScStudyMediums::find()->asArray()->all();
//        print"<pre>";var_dump(count($exStudyCenterMediums));die;
        $counter = 0;
        foreach($exStudyCenterMediums as $value){
            
            if(array_key_exists($value['study_medium_id'], $existingMediums)){
                $mediumName = $existingMediums[$value['study_medium_id']];
            }
            
            if(empty($mediumName)){
                continue;
            }
            
            $mediumCode = \common\models\Medium::getMediumCodeByName($mediumName);
            $exisStudyCenter = \common\models\StudyCenter::findById($value['study_center_id'], [
                'existOnly' => true
            ]);
            
            $exisStudyCenterMedium = \common\models\StudyCenterMedium::findByStudyCenterId($value['study_center_id'], [
                'existOnly' => true,
                'studyMediumCode' => $mediumCode
            ]);
            
            if($exisStudyCenter && !empty($mediumCode) && !$exisStudyCenterMedium){
                $model = new \common\models\StudyCenterMedium;
                $model->study_center_id = $value['study_center_id'];
                $model->study_medium_code = $mediumCode;
//                if($model->validate()){
//                    print"<pre>";var_dump($model);die;
//                }else{
//                    print"<pre>";var_dump($model->getErrors());die;
//                }
                if($model->save()){
                    $counter++;
                }
            }
//            print"<pre>";var_dump($value['study_center_id'], $exisStudyCenter);die;
        }
        echo "Import Successful of ". $counter;
        exit;
    }
    
    public function getStudyCenterCourseAndImport()
    {
        ini_set("memory_limit", "-1");
        set_time_limit(0);
        
        $existingCourse = [
            1 => 'Secondary',
            2 => 'Senior Secondary'
        ];
        $exStudyCenterCourses = (new \yii\db\Query())
                ->select(['id', 'course_id', 'study_center_id'])
                ->from('sc_courses')
                ->all();
//        print"<pre>";var_dump(count($exStudyCenterCourses));die;
        $counter = 0;
        foreach($exStudyCenterCourses as $value){
            
            if(array_key_exists($value['course_id'], $existingCourse)){
                $courseName = $existingCourse[$value['course_id']];
            }
            
            if(empty($courseName)){
                continue;
            }
            
            $courseCode = \common\models\Course::getCourseCodeByName($courseName);
            
            $exisStudyCenter = \common\models\StudyCenter::findById($value['study_center_id'], [
                'existOnly' => true
            ]);
            
            $exisStudyCenterCourse = \common\models\StudyCenterCourse::findByStudyCenterId($value['study_center_id'], [
                'existOnly' => true,
                'courseCode' => $courseCode
            ]);
//            print"<pre>";var_dump($courseCode, $value['study_center_id'], $exisStudyCenterCourse);die;
            if($exisStudyCenter && !empty($courseCode) && !$exisStudyCenterCourse){
                $model = new \common\models\StudyCenterCourse;
                $model->study_center_id = $value['study_center_id'];
                $model->course_code = $courseCode;
//                if($model->validate()){
//                    print"<pre>";var_dump($model);die;
//                }else{
//                    print"<pre>";var_dump($model->getErrors());die;
//                }
                if($model->save()){
                    $counter++;
                }
            }
//            print"<pre>";var_dump($value['study_center_id'], $exisStudyCenter);die;
        }
        echo "Import Successful of ". $counter;
        exit;
    }
    
    public function actionStudyCenterSeat()
    {
        $data = (new \yii\db\Query())
                ->select(['id', 'pref1_consumption', 'seats_available', 'seats_used'])
                ->from('study_centers')
                ->all();
//        var_dump(count($data));die;
        $list = [];
        $counter = 0;
        foreach ($data as $key => $value) {
            $studyCenterseatExist = \common\models\StudyCenterSeat::findByStudyCenterId($value['id'], [
                'existOnly' => true,
                'streamCode' => 1,
                'blockCode' => 1,
                'academicYearCode' => '2018'
            ]);
//            var_dump($studyCenterseatExist);die;
            if(!$studyCenterseatExist){
                $studyCenterseat = new \common\models\StudyCenterSeat();
                $studyCenterseat->study_center_id = $value['id'];
                $studyCenterseat->stream_code = 1;
                $studyCenterseat->block_code = 1;
                $studyCenterseat->seats_available = $value['seats_available'];
                $studyCenterseat->preference1 = (int)$value['pref1_consumption'];
                $studyCenterseat->academic_year_code = '2018';
                $studyCenterseat->seats_consumed = (int)$value['seats_used'];
//                if($studyCenterseat->validate()){
//                    print"<pre>";var_dump($studyCenterseat);die;
//                }else{
//                    print"<pre>";var_dump($studyCenterseat->getErrors());die;
//                }
                if($studyCenterseat->save()){
                    $counter++;
                }
            } 
        }
        echo "Import Successful of ". $counter;
        exit;
    }
}
