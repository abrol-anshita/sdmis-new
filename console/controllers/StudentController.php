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

    public function actionIndex()
    {
        ini_set('memory_limit', '-1');
        
//        $countries = Yii::$app->remotedb->createCommand("SELECT id, code FROM states")->queryAll();
//        $countriesList = \yii\helpers\ArrayHelper::map($states, 'id', 'code');
        
        $states = Yii::$app->remotedb->createCommand("SELECT id, code FROM states")->queryAll();
        $stateList = \yii\helpers\ArrayHelper::map($states, 'id', 'code');

        $districts = Yii::$app->remotedb->createCommand("SELECT id, code FROM districts")->queryAll();
        $districtList = \yii\helpers\ArrayHelper::map($districts, 'id', 'code');

        $query = "SELECT * FROM registrations";
        $resultset = Yii::$app->remotedb->createCommand($query)->queryAll();

        foreach ($resultset as $studentData) {
            
            $field = [
                'academic_year_code' => 2018,
                'stream_code' => $studentData['stream_id'],
                'block_code' => $studentData['block_id'],
                'regional_code' => $studentData['region_code'],
                'country_code' => 91,
                'state_code' => $stateList[$studentData['p_state_id']],
                'district_code' => $districtList[$studentData['p_district_id']],
                'std_code' => $studentData['p_stdcode'],
                'telephone' => $studentData['p_telephone'],
                'pincode' => $studentData['p_pincode'],
                'cros_country_code' => 91,
                'cros_state_code' => $stateList[$studentData['c_state_id']],
                'cros_district_code' => $districtList[$studentData['c_district_id']],
                'cros_std_code' => $studentData['c_stdcode'],
                'cros_telephone' => $studentData['c_telephone'],
                'cros_pincode' => $studentData['c_pincode'],
                'same_as_permanent_address' => $studentData['same_as_permanent_address'],
                'social_class_id' => $studentData['category_id'],
                'is_exserviceman' => $studentData['is_ex_servicemen'],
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
                'application_for' => $studentData['application_for'],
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
                'registration_date' => date('Y-m-d', $studentData['created_on']),
                'is_active' => $studentData['is_active'],
                'course_code' => $studentData['course_id'],
                'identity_type' => $studentData['identity_type'],
                'medium_code' => $studentData['study_medium_id']
            ];
            
            $examCenter = Yii::$app->remotedb->createCommand("SELECT * FROM exam_centers where id =".$studentData['exam_center_id'])->queryOne(); 
            if(!empty($examCenter)) {
              $field['exam_center']  = $examCenter['exam_center_code'];
              $field['exam_center_country']  = 91;
              $field['exam_center_state']  = $stateList[$examCenter['state_id']];
              $field['exam_center_district']  = $districtList[$examCenter['district_id']];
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
