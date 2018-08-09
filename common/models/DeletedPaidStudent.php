<?php

namespace common\models;

use Yii;
use common\models\base\DeletedPaidStudent as BaseDeletedPaidStudent;

class DeletedPaidStudent extends BaseDeletedPaidStudent
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function beforeSave($insert) 
    {
        $fromData = new \DateTime($this->from_date);
        $toData = new \DateTime($this->to_date);
        if($fromData > $toData){
            throw new \components\exceptions\AppException('from date can not be greater than to date');
        }
        
        return parent::beforeSave($insert);
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function getDataForRestore($id)
    {
        $deletedPaidStudentData =  \common\models\DeletedPaidStudent::findById($id);
    	$getDecodedData = json_decode($deletedPaidStudentData['data']);
    	$studentRecord['reference_no'] = $deletedPaidStudentData['reference_no'];
        $studentRecord['name'] = $deletedPaidStudentData['name'];
        $studentRecord['email'] = $deletedPaidStudentData['email'];
        $studentRecord['mobile_no'] = $deletedPaidStudentData['mobile_no'];
        $studentRecord['stream_code'] = $deletedPaidStudentData['stream_code'];
        $studentRecord['block_code'] = $deletedPaidStudentData['block_code'];
        $studentRecord['course_code'] = $deletedPaidStudentData['course_code'];///////////
        $studentRecord['guid'] =  $getDecodedData->studentData->guid;
        $studentRecord['auth_key'] =  $getDecodedData->studentData->auth_key;
        $studentRecord['api_auth_token'] =  $getDecodedData->studentData->api_auth_token;
        $studentRecord['password_hash'] =  $getDecodedData->studentData->password_hash;
        $studentRecord['password_reset_token'] =  $getDecodedData->studentData->password_reset_token;
        $studentRecord['enrollment_no'] =  $getDecodedData->studentData->enrollment_no;
        $studentRecord['academic_year_code'] =  $getDecodedData->studentData->academic_year_code;
        $studentRecord['regional_code'] =  $getDecodedData->studentData->regional_code;
        $studentRecord['study_center_id'] =  $getDecodedData->studentData->study_center_id;
        $studentRecord['identity_type'] =  $getDecodedData->studentData->identity_type;
        $studentRecord['identity_no'] =  $getDecodedData->studentData->identity_no;
        $studentRecord['existing_learner'] =  $getDecodedData->studentData->existing_learner;
        $studentRecord['father_name'] =  $getDecodedData->studentData->father_name;
        $studentRecord['mother_name'] =  $getDecodedData->studentData->mother_name;
        $studentRecord['date_of_birth'] =  $getDecodedData->studentData->date_of_birth;
        $studentRecord['gender'] =  $getDecodedData->studentData->gender;
        $studentRecord['aadhaar_number'] =  $getDecodedData->studentData->aadhaar_number;
        $studentRecord['house_number'] =  $getDecodedData->studentData->house_number;
        $studentRecord['street'] =  $getDecodedData->studentData->street;
        $studentRecord['village'] =  $getDecodedData->studentData->village;
        $studentRecord['country_code'] =  $getDecodedData->studentData->country_code;
        $studentRecord['state_code'] =  $getDecodedData->studentData->state_code;
        $studentRecord['district_code'] =  $getDecodedData->studentData->district_code;
        $studentRecord['medium_code'] =  $getDecodedData->studentData->medium_code;
        $studentRecord['std_code'] =  $getDecodedData->studentData->std_code;
        $studentRecord['telephone'] =  $getDecodedData->studentData->telephone;
        $studentRecord['pincode'] =  $getDecodedData->studentData->pincode;
        $studentRecord['cros_house_number'] =  $getDecodedData->studentData->cros_house_number;
        $studentRecord['cros_street'] =  $getDecodedData->studentData->cros_street;
        $studentRecord['cros_village'] =  $getDecodedData->studentData->cros_village;
        $studentRecord['cros_country_code'] =  $getDecodedData->studentData->cros_country_code;
        $studentRecord['cros_state_code'] =  $getDecodedData->studentData->cros_state_code;
        $studentRecord['cros_district_code'] =  $getDecodedData->studentData->cros_district_code;
        $studentRecord['cros_std_code'] =  $getDecodedData->studentData->cros_std_code;
        $studentRecord['cros_telephone'] =  $getDecodedData->studentData->cros_telephone;
        $studentRecord['cros_pincode'] =  $getDecodedData->studentData->cros_pincode;
        $studentRecord['same_as_permanent_address'] =  $getDecodedData->studentData->same_as_permanent_address;
        $studentRecord['social_class_id'] =  $getDecodedData->studentData->social_class_id;
        $studentRecord['is_exserviceman'] =  $getDecodedData->studentData->is_exserviceman;
        $studentRecord['disability_id'] =  $getDecodedData->studentData->disability_id;
        $studentRecord['disadvantage_group_id'] =  $getDecodedData->studentData->disadvantage_group_id;
        $studentRecord['orphan_id'] =  $getDecodedData->studentData->orphan_id;
        $studentRecord['guardian_name'] =  $getDecodedData->studentData->guardian_name;
        $studentRecord['mother_tongue_id'] =  $getDecodedData->studentData->mother_tongue_id;
        $studentRecord['nationality_id'] =  $getDecodedData->studentData->nationality_id;
        $studentRecord['religion_id'] =  $getDecodedData->studentData->religion_id;
        $studentRecord['previous_qualification_id'] =  $getDecodedData->studentData->previous_qualification_id;
        $studentRecord['part_admission'] =  $getDecodedData->studentData->part_admission;
        $studentRecord['father_educational_qualification_id'] =  $getDecodedData->studentData->father_educational_qualification_id;
        $studentRecord['mother_educational_qualification_id'] =  $getDecodedData->studentData->mother_educational_qualification_id;
        $studentRecord['residence_place_id'] =  $getDecodedData->studentData->residence_place_id;
        $studentRecord['geographical_area_id'] =  $getDecodedData->studentData->geographical_area_id;
        $studentRecord['employment_id'] =  $getDecodedData->studentData->employment_id;
        $studentRecord['extra_curricular_id'] =  $getDecodedData->studentData->extra_curricular_id;
        $studentRecord['annual_family_income_id'] =  $getDecodedData->studentData->annual_family_income_id;
        $studentRecord['economically_backward_class_id'] =  $getDecodedData->studentData->economically_backward_class_id;
        $studentRecord['persuing_pilot_licence'] =  $getDecodedData->studentData->persuing_pilot_licence;
        $studentRecord['application_for'] =  $getDecodedData->studentData->application_for;
        $studentRecord['previous_board'] =  $getDecodedData->studentData->previous_board;
        $studentRecord['previous_year_of_passing'] =  $getDecodedData->studentData->previous_year_of_passing;
        $studentRecord['previous_roll_number'] =  $getDecodedData->studentData->previous_roll_number;
        $studentRecord['x_passing_year'] =  $getDecodedData->studentData->x_passing_year;
        $studentRecord['x_roll_number'] =  $getDecodedData->studentData->x_roll_number;
        $studentRecord['x_board'] =  $getDecodedData->studentData->x_board;
        $studentRecord['is_enrolled_in_science'] =  $getDecodedData->studentData->is_enrolled_in_science;
        $studentRecord['is_email_verified'] =  $getDecodedData->studentData->is_email_verified;
        $studentRecord['is_mobile_verified'] =  $getDecodedData->studentData->is_mobile_verified;
        $studentRecord['exam_center'] =  $getDecodedData->studentData->exam_center;
        $studentRecord['exam_center_country'] =  $getDecodedData->studentData->exam_center_country;
        $studentRecord['exam_center_state'] =  $getDecodedData->studentData->exam_center_state;
        $studentRecord['exam_center_district'] =  $getDecodedData->studentData->exam_center_district;
        $studentRecord['study_center_country'] =  $getDecodedData->studentData->study_center_country;
        $studentRecord['study_center_state'] =  $getDecodedData->studentData->study_center_state;
        $studentRecord['study_center_district'] =  $getDecodedData->studentData->study_center_district;
        $studentRecord['form_step'] =  $getDecodedData->studentData->form_step;
        $studentRecord['application_status'] =  $getDecodedData->studentData->application_status;
        $studentRecord['registration_date'] =  $getDecodedData->studentData->registration_date;
        $studentRecord['pay_status'] =  $getDecodedData->studentData->pay_status;
        $studentRecord['is_active'] =  $getDecodedData->studentData->is_active;
        $studentRecord['modified_by'] =  $getDecodedData->studentData->modified_by;
        $studentRecord['created_by'] =  $getDecodedData->studentData->created_by;
        $studentRecord['modified_on'] =  $getDecodedData->studentData->modified_on;
        $studentRecord['created_on'] =  $getDecodedData->studentData->created_on;

        return $studentRecord;
    }
    
}