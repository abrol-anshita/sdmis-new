<?php

namespace console\controllers;

use Yii;
/**
 * Description of StudentController
 *
 * @author Pawan
 */
class StudentController extends \yii\console\Controller
{

//    public function actionDemo()
//    {
//        
//        $table = "abc";
//        $file = Yii::getAlias('@console').'/data/18262.csv';
//        $fp = fopen($file, 'r');
//        $cols = array();
//        $row = 0;
//        $i = 0;
//        while (!feof($fp) && $row < 1) {
//            $temp = fgetcsv($fp);
//            if ($temp)
//                $csv[$i] = $temp;
//            $i++;
//            $row++;
//        }
//
//        //print_r($csv);die;
//
//        $headers = array();
//
//        $count = count($csv[0]);
//        for ($j = 0; $j < $count; $j++) {
//            $chars = array(" ", "?", ",", "/", "(", ")", "-");
//            
//            $header = $row1;
//            if (!$csv[0][$j] == "") {
//                $row1 = str_replace($chars, "_", trim($csv[0][$j]));
//            }
////
////            if ($csv[0][$j] == $csv[1][$j]) {
////                $header = str_replace($chars, "_", trim($csv[0][$j]));
////            }
////            elseif ($csv[1][$j] == "") {
////                $header = $row1;
////            }
////            else {
////                $header = $row1 . "_" . str_replace($chars, "_", trim($csv[1][$j]));
////            }
//
////            $header = substr($header, 0, 60);
////            if (in_array($header, $headers)) {
////                $header = $header . "_" . $j;
////            }
//            //$headers[] = substr($header, 0, 64);
//            $headers[] = $row1;
//        }
//
//
//        $columns = implode($headers, " varchar(65), ");
//        $columns .= " varchar(65)";
//        /* $frow = fgetcsv($fp);
//          $columns = "";
//          foreach ($frow as $column) {
//          if ($columns)
//          $columns .= ', ';
//          $columns .= "$column varchar(250)";
//          } */
//
//        //echo $columns; die;
//        $drop_query = 'DROP TABLE IF EXISTS ' . $table;
//        Yii::$app->db->createCommand($drop_query)->execute();
//
//        $create = "CREATE TABLE $table ($columns);";
//        echo $create; die;
//        Yii::$app->db->createCommand($create)->execute();
//        die;
//    }
    
    public function actionResetPassword()
    {
        ini_set('memory_limit', '-1');
        
        $query = "SELECT id, mobile_no FROM student WHERE password_hash IS NULL LIMIT 100";
        $studentModel =Yii::$app->remotedb->createCommand($query)->queryAll();
               
        $records = [];
        if ($studentModel !== NULL) {
            foreach ($studentModel as $student) {
                $records[] = [
                    'id' => $student['id'],
                    'password_hash' => \Yii::$app->security->generatePasswordHash($student['mobile_no']),
                    'auth_key' => \Yii::$app->security->generateRandomString(),
                    'api_auth_token' => \Yii::$app->security->generateRandomString(),
                ];
            }
        }
        
        print "<pre>";
        print_r($records);die;
        
        $studentDataList = array_chunk($records, 500);
        foreach ($studentDataList as $studentData) {
            Yii::$app->remotedb->createCommand()->batchInsert('student_password', ['id', 'password_hash', 'auth_key', 'api_auth_token'], $studentData)->execute();
        }

        die('done');
    }

    public function actionIndex()
    {
        ini_set('memory_limit', '-1');
        
        $exServiceman = [128,129];
        $partAdmission = [130, 131];
        
        $existRegionalCenter = Yii::$app->remotedb->createCommand("SELECT * FROM regional_centers")->queryAll(); 
        $regionalCodeArr = \yii\helpers\ArrayHelper::map($existRegionalCenter, 'id', 'name');
        
        $regional = Yii::$app->db->createCommand("select * from regional")->queryAll();
        $newRegionalCodeArr = \yii\helpers\ArrayHelper::map($regional, 'name', 'code');
        
        
        $existStates = Yii::$app->remotedb->createCommand("SELECT * FROM states")->queryAll(); 
        $existStateArr = \yii\helpers\ArrayHelper::map($existStates, 'id', 'name');
        
        $states = Yii::$app->db->createCommand("select * from state")->queryAll();
        $newStatesArr = \yii\helpers\ArrayHelper::map($states, 'name', 'code');
        
        // District
        $existDistricts = Yii::$app->remotedb->createCommand("SELECT * FROM districts")->queryAll(); 
        $existDistArr = \yii\helpers\ArrayHelper::map($existDistricts, 'id', 'name');
        
        $districts = Yii::$app->db->createCommand("select * from district")->queryAll();
        $newDistArr = \yii\helpers\ArrayHelper::map($districts, 'name', 'code');

        $query = "SELECT * FROM registrations LIMIT 50000";
        $resultset = Yii::$app->remotedb->createCommand($query)->queryAll();
        
        foreach ($resultset as $studentData) {
            
            $regionalCode = NULL;
            if (\yii\helpers\ArrayHelper::keyExists($studentData['regional_center_id'], $regionalCodeArr)) {
                if (isset($newRegionalCodeArr[$regionalCodeArr[$studentData['regional_center_id']]])) {
                    $regionalCode = $newRegionalCodeArr[$regionalCodeArr[$studentData['regional_center_id']]];
                }
            }
            
            $stateCode = NULL;
            if (\yii\helpers\ArrayHelper::keyExists($studentData['p_state_id'], $existStateArr)) {
                if (isset($newStatesArr[$existStateArr[$studentData['p_state_id']]])) {
                    $stateCode = $newStatesArr[$existStateArr[$studentData['p_state_id']]];
                }
            }
            
            $districtCode = NULL;
            if (\yii\helpers\ArrayHelper::keyExists($studentData['p_district_id'], $existDistArr)) {
                if (isset($newDistArr[$existDistArr[$studentData['p_district_id']]])) {
                    $districtCode = $newDistArr[$existDistArr[$studentData['p_district_id']]];
                }
            }
            
            // Cross Address 
            $cStateCode = NULL;
            if (\yii\helpers\ArrayHelper::keyExists($studentData['c_state_id'], $existStateArr)) {
                if (isset($newStatesArr[$existStateArr[$studentData['c_state_id']]])) {
                    $cStateCode = $newStatesArr[$existStateArr[$studentData['c_state_id']]];
                }
            }
            
            $cDistrictCode = NULL;
            if (\yii\helpers\ArrayHelper::keyExists($studentData['c_district_id'], $existDistArr)) {
                if (isset($newDistArr[$existDistArr[$studentData['c_district_id']]])) {
                    $cDistrictCode = $newDistArr[$existDistArr[$studentData['c_district_id']]];
                }
            }
            

            $field = [
                'academic_year_code' => 2018,
                'stream_code' => $studentData['stream_id'],
                'block_code' => $studentData['block_id'],
                'regional_code' => $regionalCode,
                'identity_no' => '',//passport,ration_card,bank_acount,birth_certificate,other_govt_identity,identity_document,signature_document
                'father_name' => $studentData['father_name'],
                'mother_name' => $studentData['mother_name'],
                'date_of_birth' => $studentData['date_of_birth'],
                'aadhaar_number' => $studentData['aadhar_no'],
                'house_number' => $studentData['p_house_no'],
                'street' => $studentData['p_street'],
                'village' => $studentData['p_village'],
                'country_code' => 91,
                'state_code' => $stateCode,
                'district_code' => $districtCode,
                'std_code' => $studentData['p_stdcode'],
                'telephone' => $studentData['p_telephone'],
                'pincode' => $studentData['p_pincode'],
                'cros_house_number' => $studentData['c_house_no'],
                'cros_street' => $studentData['c_street'],
                'cros_village' => $studentData['c_village'],
                'cros_country_code' => 91,
                'cros_state_code' => $cStateCode,
                'cros_district_code' => $cDistrictCode,
                'cros_std_code' => $studentData['c_stdcode'],
                'cros_telephone' => $studentData['c_telephone'],
                'cros_pincode' => $studentData['c_pincode'],
                'same_as_permanent_address' => $studentData['same_as_permanent_address'],
                'social_class_id' => $studentData['category_id'],
                'is_exserviceman' => $exServiceman[$studentData['is_ex_servicemen']],
                'disability_id' => $studentData['disability_id'],
                'disadvantage_group_id' => $studentData['disadvantaged_group_id'],
                'orphan_id' => $studentData['orphan_id'],
                'guardian_name' => $studentData['guardian_name'],
                'mother_tongue_id' => $studentData['mother_tongue_id'],
                'nationality_id' => $studentData['nationality_id'],
                'religion_id' => $studentData['religion_id'],
                'previous_qualification_id' => $studentData['previous_qualification_id'],
                'father_educational_qualification_id' => $studentData['father_educational_qualification_id'],
                'mother_educational_qualification_id' => $studentData['mother_educational_qualification_id'],
                'residence_place_id' => $studentData['residence_place_id'],
                'geographical_area_id' => $studentData['geographical_area_id'],
                'employment_id' => $studentData['employment_id'],
                'extra_curricular_id' => $studentData['extra_curricular_id'],
                'annual_family_income_id' => $studentData['annual_family_income_id'],
                'economically_backward_class_id' => $studentData['economically_backward_class_id'],
                'persuing_pilot_licence' => $studentData['persuing_pilot_licence'],
               // 'application_for' => $studentData['application_for'],
                'previous_year_of_passing' => $studentData['previous_year_of_passing'],
                'x_roll_number' => $studentData['x_roll_no'],
                'x_board' => $studentData['x_board_id'],
                'is_enrolled_in_science' => $studentData['is_enrolled_in_science'],
                'is_books_sent' => $studentData['is_books_sent'],
                'publisher_download_date' => $studentData['publisher_download_date'],
                'publishers_comments' => $studentData['publishers_comments'],
                'dispatch_date' => $studentData['dispatch_date'],
                'book_status' => $studentData['book_status'],
                'post_office' => $studentData['post_office'],
                'tracking_no' => $studentData['tracking_no'],
                'form_step' => $studentData['form_tab'],
                'pay_status' => $studentData['is_paid'],
                'registration_date' => date('Y-m-d', strtotime($studentData['created'])),
                'is_active' => $studentData['is_active'],
                'course_code' => $studentData['course_id'],
                'identity_type' => $studentData['identity_type'],
                'medium_code' => $studentData['study_medium_id'],
                'x_passing_year' => $studentData['previous_year_of_passing'],
                'previous_roll_number' => $studentData['toc_enrollment_no'],
                'previous_board' => $studentData['toc_board_id'],
                'existing_learner' => $studentData['is_existing_learner'],
                'is_nepia' => $studentData['is_nepia'],
                'command_id' => $studentData['command_id'],
                'is_army_ward' => $studentData['is_army_ward']
            ];
            
            if (!empty($studentData['exam_center_id'])) {
                $examCenter = Yii::$app->remotedb->createCommand("SELECT * FROM exam_centers where id =" . $studentData['exam_center_id'])->queryOne();
                if (!empty($examCenter)) {
                    $field['exam_center'] = $examCenter['exam_center_code'];
                    $field['exam_center_country']  = 91;
                    $field['exam_center_state'] = NULL;
                    if (\yii\helpers\ArrayHelper::keyExists($examCenter['state_id'], $existStateArr)) {
                        if (isset($newStatesArr[$existStateArr[$examCenter['state_id']]])) {
                            $field['exam_center_state'] = $newStatesArr[$existStateArr[$examCenter['state_id']]];
                        }
                    }

                    $field['exam_center_district'] = NULL;
                    if (\yii\helpers\ArrayHelper::keyExists($examCenter['district_id'], $existDistArr)) {
                        if (isset($newDistArr[$existDistArr[$examCenter['district_id']]])) {
                            $field['exam_center_district'] = $newDistArr[$existDistArr[$examCenter['district_id']]];
                        }
                    }
                }
            }


            if($studentData['gender'] == 1) {
              $field['gender'] = 'male';  
            }
            if($studentData['gender'] == 2) {
              $field['gender'] = 'female';  
            }
            if($studentData['gender'] == 3) {
              $field['gender'] = 'transgender';  
            }
            
            if(!empty($studentData['study_center_id'])) {
                
                $field['study_center_id'] = $studentData['study_center_id'];
//                $field['study_center_country'] = 91;
//                $field['study_center_state'] = 91;
//                if (\yii\helpers\ArrayHelper::keyExists($examCenter['state_id'], $existStateArr)) {
//                    if (isset($newStatesArr[$existStateArr[$examCenter['state_id']]])) {
//                        $field['study_center_state'] = $newStatesArr[$existStateArr[$examCenter['state_id']]];
//                    }
//                }
//
//                $field['study_center_district'] = NULL;
//                if (\yii\helpers\ArrayHelper::keyExists($examCenter['district_id'], $existDistArr)) {
//                    if (isset($newDistArr[$existDistArr[$examCenter['district_id']]])) {
//                        $field['study_center_district'] = $newDistArr[$existDistArr[$examCenter['district_id']]];
//                    }
//                }      
           }
            

            \common\models\Student::updateAll($field, 'id=:id', [':id' => $studentData['id']]);
        }
    }

    public function actionBulkInsert()
    {
        $query = "SELECT id, guid, name,enrollment_no,reference_no FROM registrations LIMIT 50000 OFFSET 250000";
        $students = Yii::$app->remotedb->createCommand($query)->queryAll();
        if (!empty($students)) {
            $studentDataList = array_chunk($students, 50);
            foreach ($studentDataList as $studentData) {
                Yii::$app->db->createCommand()->batchInsert('student', ['id', 'guid', 'name', 'enrollment_no', 'reference_no'], $studentData)->execute();
            }
        }
    }


}
