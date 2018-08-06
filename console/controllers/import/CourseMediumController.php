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
            $this->getStudyCenterMediumAndImport();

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
            
//            var_dump($exisStudyCenterMedium);die;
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
    
    public function actionStudyCenterSeat()
    {
        $data = (new \yii\db\Query())
                ->select(['id', 'pref1_consumption', 'seats_used'])
                ->from('study_centers')
                ->all();
//        var_dump(count($data));die;
        $list = [];
        foreach ($data as $key => $value) {
            $studyCenterseat = \common\models\StudyCenterSeat::findByStudyCenterId($value['id'], [
                'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT,
                'streamCode' => 1,
                'blockCode' => 1,
                'academicYearCode' => '2018'
            ]);
            if(!empty($studyCenterseat) && !empty($studyCenterseat->study_center_id)){
                $studyCenterseat->preference1 = (int)$value['pref1_consumption'];
                $studyCenterseat->academic_year_code = '2018';
                $studyCenterseat->seats_consumed = (int)$value['seats_used'];
                $studyCenterseat->save();
            } 
        }
    }
}
