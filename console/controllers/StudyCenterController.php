<?php

namespace console\controllers;

use Yii;
use common\models\StudyCenterSeat;
/**
 * Description of StudyCenterController
 *
 * @author Pawan Kumar
 */
class StudyCenterController extends \yii\console\Controller
{
    public function actionIndex()
    {
        $query = "SELECT *  FROM registration_study_centers";
        $students = Yii::$app->remotedb->createCommand($query)->queryAll();
        if (!empty($students)) {
            $studentDataList = [];
            foreach ($studentDataList as $studentData) {
                $studentDataList[]['id'] = $studentData['id'];
                $studentDataList[]['guid'] = \components\Helper::GUIDv4();
                $studentDataList[]['student_id'] = $studentData['registration_id'];
                $studentDataList[]['study_center_id'] = $studentData['study_center_id'];
                $studentDataList[]['preference'] = $studentData['preference'];
                $studentDataList[]['modified_on'] = strtotime($studentData['modified_on']);
                $studentDataList[]['created_on'] = strtotime($studentData['created_on']);
            }

            $studentArr = array_chunk($studentDataList, 50);
            foreach ($studentArr as $stdData) {
                Yii::$app->db->createCommand()->batchInsert('student_study_center', ['id', 'guid', 'student_id', 'study_center_id', 'perference', 'modified_on', 'created_on'], $stdData)->execute();
            }
        }
    }
    
    public function actionAddSeat()
    {
        $studyCenters = \common\models\StudyCenter::find()
                ->select(['id', 'type'])
                ->where(['is_active' => 1])
                ->asArray()
                ->all();
//        var_dump(count($studyCenters));die;
        $counter = 0;
        foreach ($studyCenters as $studyCenter) {
            $studyCenterseatExist = \common\models\StudyCenterSeat::findByStudyCenterId($studyCenter['id'], [
                'academicYearCode' => '2018',
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ]);
//            var_dump($studyCenter);die;
//            var_dump($studyCenterseatExist);die;
            if(empty($studyCenterseatExist)){
                if($studyCenter['type'] == 1){
                    $seats = 500;
                }else if($studyCenter['type'] == 2){
                    $seats = 300;
                }else if($studyCenter['type'] == 3){
                    $seats = 150;
                }    
                $seatArr = [ 
                    [
                        'streamCode' => 1,
                        'blockCode' => 1,
                        'seatsAvailable' => $seats,
                        'seatsConsumed' => 0,
                        'academicYearCode' => '2018'
                    ],
                    [
                        'streamCode' => 1,
                        'blockCode' => 2,
                        'seatsAvailable' => $seats,
                        'seatsConsumed' => 0,
                        'academicYearCode' => '2018'
                    ],
                    [
                        'streamCode' => 2,
                        'blockCode' => 3,
                        'seatsAvailable' => $seats,
                        'seatsConsumed' => 0,
                        'academicYearCode' => '2018'
                    ],
                ];
//                var_dump($studyCenter['id'], $seatArr);die;
                foreach($seatArr as $value){
                    $model = new StudyCenterSeat;
                    $model->isNewRecord = TRUE;
                    $model->study_center_id = $studyCenter['id'];
                    $model->stream_code = $value['streamCode'];
                    $model->block_code = $value['blockCode'];
                    $model->seats_available = $value['seatsAvailable'];
                    $model->seats_consumed = $value['seatsConsumed'];
                    $model->academic_year_code = $value['academicYearCode'];
                    $model->save();
                }
                $counter++;
            }
             
        }
        echo "Import Successful of ". $counter;
        exit;
    }

}
