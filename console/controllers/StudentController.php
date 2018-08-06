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

    public function actionResetPassword()
    {
        $totalRecord = 300000;
        for ($i = 0; $i <= $totalRecord; $i + 100) {
            $studentList = \common\models\Student::find()
                    ->where('password_hash IS NOT NULL')
                    ->limit(100)
                    ->offset($i)
                    ->all();

            if ($studentList !== NULL) {
                foreach ($studentList as $student) {
                    $student->generateAuthKey();
                    $student->api_auth_token = \Yii::$app->security->generateRandomString();
                    $student->setPassword($student->mobile_no);
                    if(!$student->save()) {
                        print_r($student->errors); die;
                    }
                    else {
                        print 1;
                    }
                }
            }
        }



        print "done"; die;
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
                'country_code' => 91,
                'state_code' => $stateCode,
                'district_code' => $districtCode,
                'std_code' => $studentData['p_stdcode'],
                'telephone' => $studentData['p_telephone'],
                'pincode' => $studentData['p_pincode'],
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
               // 'study_center_id' => $studentData['study_center_id']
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
            
//            if(!empty($studentData['study_center_id'])) {
//                
//                $field['study_center_id'] = $studentData['study_center_id'];
//                $field['study_center_country'] = 91;
//                $field['study_center_state'] = 91;
//                if (\yii\helpers\ArrayHelper::keyExists($examCenter['state_id'], $existStateArr)) {
//                    if (isset($newStatesArr[$existStateArr[$examCenter['state_id']]])) {
//                        $field['exam_center_state'] = $newStatesArr[$existStateArr[$examCenter['state_id']]];
//                    }
//                }
//
//                $field['study_center_district'] = NULL;
//                if (\yii\helpers\ArrayHelper::keyExists($examCenter['district_id'], $existDistArr)) {
//                    if (isset($newDistArr[$existDistArr[$examCenter['district_id']]])) {
//                        $field['exam_center_district'] = $newDistArr[$existDistArr[$examCenter['district_id']]];
//                    }
//                }
//               
//                
//                
//           }
            
///////////////////////////// MISSING COLUMN //////////////////////////////////////////////////////////
//            'study_center_id' => '',
//            'study_center_country' => '',
//            'study_center_state' => '',
//            'study_center_district' => '',
//            'identity_no' => '',
//            'existing_learner' => '',
//            'part_admission' => 'application_for',
//            'previous_board' => '',
//            'previous_roll_number' => '',
//            'x_passing_year' => '',
            
            
            \common\models\Student::updateAll($field, 'id=:id', [':id' => $studentData['id']]);
        }
    }

//    public function actionBulkInsert()
//    {
//        $query = "SELECT id, guid, name,enrollment_no,reference_no FROM registrations LIMIT 50000 OFFSET 250000";
//        $students = Yii::$app->remotedb->createCommand($query)->queryAll();
//        if (!empty($students)) {
//            $studentDataList = array_chunk($students, 50);
//            foreach ($studentDataList as $studentData) {
//                Yii::$app->db->createCommand()->batchInsert('student', ['id', 'guid', 'name', 'enrollment_no', 'reference_no'], $studentData)->execute();
//            }
//        }
//    }

//    public function missing()
//    {
//        return [
//            
//            'study_center_id' => '',
//            'study_center_country' => '',
//            'study_center_state' => '',
//            'study_center_district' => '',
//            'identity_no' => '',
//            'existing_learner' => '',
//            'part_admission' => 'application_for',
//            'previous_board' => '',
//            'previous_roll_number' => '',
//            'x_passing_year' => '',
//        ];
//    }

}
