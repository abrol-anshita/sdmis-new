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
        ini_set('memory_limit', '-1');
        
        $query = "SELECT id, mobile_no FROM student WHERE password_hash IS NULL ORDER BY id DESC LIMIT 100";
        $studentModel =Yii::$app->db->createCommand($query)->queryAll();
               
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
        
        $studentDataList = array_chunk($records, 100);
        foreach ($studentDataList as $studentData) {
            Yii::$app->db->createCommand()->batchInsert('student_password', ['id', 'password_hash', 'auth_key', 'api_auth_token'], $studentData)->execute();
        }

        die('done');
    }

    public function actionIndex()
    {
        ini_set('memory_limit', '-1');
        
        $exServiceman = [128,129];
        $partAdmission = [130, 131];
        
        $query = "SELECT * FROM registrations WHERE is_processed = 0 LIMIT 20000";
        
        $existRegionalCenter = Yii::$app->remotedb->createCommand("SELECT * FROM regional_centers")->queryAll(); 
        $regionalCodeArr = \yii\helpers\ArrayHelper::map($existRegionalCenter, 'id', 'name');
        
        $regional = Yii::$app->db->createCommand("select * from regional")->queryAll();
        $newRegionalCodeArr = \yii\helpers\ArrayHelper::map($regional, 'name', 'code');
        
        
        $existStates = Yii::$app->remotedb->createCommand("SELECT * FROM states")->queryAll(); 
        $existStateArr = \yii\helpers\ArrayHelper::map($existStates, 'id', 'name');
        
        $existStudyStates = Yii::$app->remotedb->createCommand("SELECT * FROM study_center_states")->queryAll(); 
        $existStudyStateArr = \yii\helpers\ArrayHelper::map($existStudyStates, 'id', 'name');
        
        $states = Yii::$app->db->createCommand("select * from state")->queryAll();
        $newStatesArr = \yii\helpers\ArrayHelper::map($states, 'name', 'code');
        
        // District
        $existDistricts = Yii::$app->remotedb->createCommand("SELECT * FROM districts")->queryAll(); 
        $existDistArr = \yii\helpers\ArrayHelper::map($existDistricts, 'id', 'name');
        
        $existStudyDistricts  = Yii::$app->remotedb->createCommand("SELECT * FROM study_center_districts")->queryAll(); 
        $existStudyDistArr = \yii\helpers\ArrayHelper::map($existStudyDistricts, 'id', 'name');
        
        
        $districts = Yii::$app->db->createCommand("select * from district")->queryAll();
        $newDistArr = \yii\helpers\ArrayHelper::map($districts, 'name', 'code');

        $resultset = Yii::$app->remotedb->createCommand($query)->queryAll();
        
        foreach ($resultset as $studentData) {
            
            \Yii::$app->remotedb->createCommand("UPDATE registrations SET is_processed = 2 WHERE id = " . $studentData['id'])->execute();

            try {
                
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
                    'identity_no' => '', //passport,ration_card,bank_acount,birth_certificate,other_govt_identity,identity_document,signature_document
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
                    'course_code' => ($studentData['course_id'] == 1) ? 2 : 3,
                    'identity_type' => $studentData['identity_type'],
                    'medium_code' => $studentData['study_medium_id'],
                    'x_passing_year' => $studentData['previous_year_of_passing'],
                    'previous_roll_number' => $studentData['toc_enrollment_no'],
                    'existing_learner' => $studentData['is_existing_learner'],
                    'is_nepia' => $studentData['is_nepia'],
                    'command_id' => $studentData['command_id'],
                    'is_army_ward' => $studentData['is_army_ward'],
                    'previous_qualification_id' => $studentData['previous_qualification_id'],
                    'x_roll_number' => $studentData['x_roll_no']
                ];

                $field['part_admission'] = isset($partAdmission[$studentData['application_for']]) ? $partAdmission[$studentData['application_for']] : NULL;
                if (!empty($studentData['exam_center_id'])) {
                    $examCenter = Yii::$app->remotedb->createCommand("SELECT * FROM exam_centers where id =" . $studentData['exam_center_id'])->queryOne();
                    if (!empty($examCenter)) {
                        $field['exam_center'] = $examCenter['exam_center_code'];
                        $field['exam_center_country'] = 91;
                        $field['exam_center_state'] = NULL;
                        if (\yii\helpers\ArrayHelper::keyExists($examCenter['state_id'], $existStudyStateArr)) {
                            if (isset($newStatesArr[$existStudyStateArr[$examCenter['state_id']]])) {
                                $field['exam_center_state'] = $newStatesArr[$existStudyStateArr[$examCenter['state_id']]];
                            }
                        }

                        $field['exam_center_district'] = NULL;
                        if (\yii\helpers\ArrayHelper::keyExists($examCenter['district_id'], $existStudyDistArr)) {
                            if (isset($newDistArr[$existStudyDistArr[$examCenter['district_id']]])) {
                                $field['exam_center_district'] = $newDistArr[$existStudyDistArr[$examCenter['district_id']]];
                            }
                        }
                    }
                }

                if (!empty($studentData['x_board_id'])) {
                    $board = Yii::$app->remotedb->createCommand("SELECT code FROM boards where id =" . $studentData['x_board_id'])->queryOne();
                    if (isset($board['code']) && !empty($board['code'])) {
                        $code = ltrim($board['code'], '0');
                        $newBoardCode = Yii::$app->db->createCommand("SELECT code FROM board where code =" . $code)->queryOne();
                        if (isset($newBoardCode['code']) && !empty($newBoardCode['code'])) {
                            $field['x_board'] = $newBoardCode['code'];
                        }
                    }
                }

                if (!empty($studentData['toc_board_id'])) {
                    $board = Yii::$app->remotedb->createCommand("SELECT code FROM boards where id =" . $studentData['toc_board_id'])->queryOne();
                    if (isset($board['code']) && !empty($board['code'])) {
                        $code = ltrim($board['code'], '0');
                        $prevBoardCode = Yii::$app->db->createCommand("SELECT code FROM board where code =" . $code)->queryOne();
                        if (isset($prevBoardCode['code']) && !empty($prevBoardCode['code'])) {
                            $field['previous_board'] = $prevBoardCode['code'];
                        }
                    }
                }

                if (!empty($studentData['previous_year_of_passing_id'])) {
                    $field['x_passing_year'] = $studentData['previous_year_of_passing_id'];
                }

                if ($studentData['gender'] == 1) {
                    $field['gender'] = 'male';
                }
                if ($studentData['gender'] == 2) {
                    $field['gender'] = 'female';
                }
                if ($studentData['gender'] == 3) {
                    $field['gender'] = 'transgender';
                }

                if (!empty($studentData['aadhar'])) {
                    $field['identity_type'] = 'aadhar';
                    $field['identity_no'] = $studentData['aadhar_no'];
                }
                if (!empty($studentData['aadhar_enrollment'])) {
                    $field['identity_type'] = 'aadhar_enrollment';
                    $field['identity_no'] = $studentData['aadhar_enrollment'];
                }
                if (!empty($studentData['ration_card'])) {
                    $field['identity_type'] = 'ration_card';
                    $field['identity_no'] = $studentData['ration_card'];
                }
                if (!empty($studentData['passport'])) {
                    $field['identity_type'] = 'passport';
                    $field['identity_no'] = $studentData['passport'];
                }
                if (!empty($studentData['bank_account'])) {
                    $field['identity_type'] = 'bank_account';
                    $field['identity_no'] = $studentData['bank_account'];
                }
                if (!empty($studentData['birth_certificate'])) {
                    $field['identity_type'] = 'birth_certificate';
                    $field['identity_no'] = $studentData['birth_certificate'];
                }

                if (!empty($studentData['other_govt_identity'])) {
                    $field['identity_type'] = 'other_govt_identity';
                    $field['identity_no'] = $studentData['other_govt_identity'];
                }

                // Created On
                if (!empty($studentData['created'])) {
                    $field['created_on'] = strtotime($studentData['created']);
                }

                // Modified On
                if (!empty($studentData['modified'])) {
                    $field['modified_on'] = strtotime($studentData['modified']);
                }

                if (!empty($studentData['study_center_id'])) {
                    $studyCenter = Yii::$app->remotedb->createCommand("SELECT * FROM study_centers where id =" . $studentData['study_center_id'])->queryOne();

                    if (!empty($studyCenter)) {
                        $field['study_center_id'] = $studentData['study_center_id'];
                        $field['study_center_country'] = 91;

                        if (\yii\helpers\ArrayHelper::keyExists($studyCenter['state_id'], $existStudyStateArr)) {
                            if (isset($newStatesArr[$existStudyStateArr[$studyCenter['state_id']]])) {
                                $field['study_center_state'] = $newStatesArr[$existStudyStateArr[$studyCenter['state_id']]];
                            }
                        }

                        if (\yii\helpers\ArrayHelper::keyExists($studyCenter['district_id'], $existStudyDistArr)) {
                            if (isset($newDistArr[$existStudyDistArr[$studyCenter['district_id']]])) {
                                $field['study_center_district'] = $newDistArr[$existStudyDistArr[$studyCenter['district_id']]];
                            }
                        }
                    }
                }

                \common\models\Student::updateAll($field, 'id=:id', [':id' => $studentData['id']]);
                \Yii::$app->remotedb->createCommand("UPDATE registrations SET is_processed = 1 WHERE id = " . $studentData['id'])->execute();
            }
            catch (\Exception $ex) {
                \Yii::$app->remotedb->createCommand("UPDATE registrations SET is_processed = -1 WHERE id = " . $studentData['id'])->execute();
             
            }
        }

        echo 'done'; die;
    }

    public function actionBulkInsert()
    { //436464
        $query = "SELECT id, guid, name,enrollment_no,reference_no FROM registrations where id > 436479";
        $students = Yii::$app->remotedb->createCommand($query)->queryAll();
        if (!empty($students)) {
            $studentDataList = array_chunk($students, 50);
            foreach ($studentDataList as $studentData) {
                Yii::$app->db->createCommand()->batchInsert('student', ['id', 'guid', 'name', 'enrollment_no', 'reference_no'], $studentData)->execute();
            }
        }
    }


}
