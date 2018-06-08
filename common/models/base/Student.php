<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student".
 *
 * @property int $id
 * @property string $guid
 * @property int $stream_code
 * @property int $block_code
 * @property int $study_center_code
 * @property string $auth_key
 * @property string $api_auth_token
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $enrollment_no
 * @property string $first_name
 * @property string $last_name
 * @property string $father_name
 * @property string $mother_name
 * @property string $date_of_birth
 * @property string $gender
 * @property string $aadhaar_number
 * @property string $house_number
 * @property string $street
 * @property string $village
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property string $std_code
 * @property string $telephone
 * @property string $pincode
 * @property string $cros_house_number
 * @property string $cros_street
 * @property string $cros_village
 * @property int $cros_country_code
 * @property int $cros_state_code
 * @property int $cros_district_code
 * @property string $cros_std_code
 * @property string $cros_telephone
 * @property int $cros_pincode
 * @property int $social_class_id
 * @property int $is_exserviceman
 * @property int $disability_id
 * @property int $disadvantage_group_id
 * @property int $orphan_id
 * @property int $mother_tongue_id
 * @property int $nationality_id
 * @property int $religion_id
 * @property int $previous_qualification_id
 * @property int $father_educational_qualification_id
 * @property int $mother_educational_qualification_id
 * @property int $residence_place_id
 * @property int $geographical_area_id
 * @property int $employment_id
 * @property int $extra_curricular_id
 * @property int $annual_family_income_id
 * @property int $economically_backward_class_id
 * @property string $persuing_pilot_licence
 * @property string $application_for
 * @property string $previous_year_of_passing
 * @property int $is_enrolled_in_science
 * @property int $is_email_verified
 * @property int $is_mobile_verified
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 *
 * @property StudentDocument[] $studentDocuments
 */
class Student extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'student';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['stream_code', 'block_code', 'study_center_code', 'country_code', 'state_code', 'district_code', 'cros_country_code', 'cros_state_code', 'cros_district_code', 'cros_pincode', 'social_class_id', 'is_exserviceman', 'disability_id', 'disadvantage_group_id', 'orphan_id', 'mother_tongue_id', 'nationality_id', 'religion_id', 'previous_qualification_id', 'father_educational_qualification_id', 'mother_educational_qualification_id', 'residence_place_id', 'geographical_area_id', 'employment_id', 'extra_curricular_id', 'annual_family_income_id', 'economically_backward_class_id', 'is_enrolled_in_science', 'is_email_verified', 'is_mobile_verified', 'is_active', 'is_deleted', 'modified_by', 'created_by', 'modified_on', 'created_on'], 'integer'],
            [['date_of_birth'], 'safe'],
            [['gender'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['auth_key'], 'string', 'max' => 32],
            [['api_auth_token', 'password_hash', 'password_reset_token', 'first_name', 'last_name', 'father_name', 'mother_name', 'house_number', 'street', 'village', 'pincode', 'cros_house_number', 'cros_street', 'cros_village'], 'string', 'max' => 255],
            [['enrollment_no', 'persuing_pilot_licence'], 'string', 'max' => 50],
            [['aadhaar_number'], 'string', 'max' => 20],
            [['std_code', 'telephone', 'cros_std_code', 'cros_telephone'], 'string', 'max' => 11],
            [['application_for', 'previous_year_of_passing'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'stream_code' => Yii::t('app', 'Stream Code'),
            'block_code' => Yii::t('app', 'Block Code'),
            'study_center_code' => Yii::t('app', 'Study Center Code'),
            'auth_key' => Yii::t('app', 'Auth Key'),
            'api_auth_token' => Yii::t('app', 'Api Auth Token'),
            'password_hash' => Yii::t('app', 'Password Hash'),
            'password_reset_token' => Yii::t('app', 'Password Reset Token'),
            'enrollment_no' => Yii::t('app', 'Enrollment No'),
            'first_name' => Yii::t('app', 'First Name'),
            'last_name' => Yii::t('app', 'Last Name'),
            'father_name' => Yii::t('app', 'Father Name'),
            'mother_name' => Yii::t('app', 'Mother Name'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender' => Yii::t('app', 'Gender'),
            'aadhaar_number' => Yii::t('app', 'Aadhaar Number'),
            'house_number' => Yii::t('app', 'House Number'),
            'street' => Yii::t('app', 'Street'),
            'village' => Yii::t('app', 'Village'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'std_code' => Yii::t('app', 'Std Code'),
            'telephone' => Yii::t('app', 'Telephone'),
            'pincode' => Yii::t('app', 'Pincode'),
            'cros_house_number' => Yii::t('app', 'Cros House Number'),
            'cros_street' => Yii::t('app', 'Cros Street'),
            'cros_village' => Yii::t('app', 'Cros Village'),
            'cros_country_code' => Yii::t('app', 'Cros Country Code'),
            'cros_state_code' => Yii::t('app', 'Cros State Code'),
            'cros_district_code' => Yii::t('app', 'Cros District Code'),
            'cros_std_code' => Yii::t('app', 'Cros Std Code'),
            'cros_telephone' => Yii::t('app', 'Cros Telephone'),
            'cros_pincode' => Yii::t('app', 'Cros Pincode'),
            'social_class_id' => Yii::t('app', 'Social Class ID'),
            'is_exserviceman' => Yii::t('app', 'Is Exserviceman'),
            'disability_id' => Yii::t('app', 'Disability ID'),
            'disadvantage_group_id' => Yii::t('app', 'Disadvantage Group ID'),
            'orphan_id' => Yii::t('app', 'Orphan ID'),
            'mother_tongue_id' => Yii::t('app', 'Mother Tongue ID'),
            'nationality_id' => Yii::t('app', 'Nationality ID'),
            'religion_id' => Yii::t('app', 'Religion ID'),
            'previous_qualification_id' => Yii::t('app', 'Previous Qualification ID'),
            'father_educational_qualification_id' => Yii::t('app', 'Father Educational Qualification ID'),
            'mother_educational_qualification_id' => Yii::t('app', 'Mother Educational Qualification ID'),
            'residence_place_id' => Yii::t('app', 'Residence Place ID'),
            'geographical_area_id' => Yii::t('app', 'Geographical Area ID'),
            'employment_id' => Yii::t('app', 'Employment ID'),
            'extra_curricular_id' => Yii::t('app', 'Extra Curricular ID'),
            'annual_family_income_id' => Yii::t('app', 'Annual Family Income ID'),
            'economically_backward_class_id' => Yii::t('app', 'Economically Backward Class ID'),
            'persuing_pilot_licence' => Yii::t('app', 'Persuing Pilot Licence'),
            'application_for' => Yii::t('app', 'Application For'),
            'previous_year_of_passing' => Yii::t('app', 'Previous Year Of Passing'),
            'is_enrolled_in_science' => Yii::t('app', 'Is Enrolled In Science'),
            'is_email_verified' => Yii::t('app', 'Is Email Verified'),
            'is_mobile_verified' => Yii::t('app', 'Is Mobile Verified'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocuments()
    {
        return $this->hasMany(StudentDocument::className(), ['student_id' => 'id']);
    }
}
