<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "deleted_paid_student".
 *
 * @property int $id
 * @property string $guid
 * @property string $reference_no
 * @property int $academic_year_code
 * @property int $stream_code
 * @property int $block_code
 * @property int $course_code
 * @property int $regional_code
 * @property int $study_center_id
 * @property string $identity_type
 * @property string $identity_no
 * @property int $existing_learner
 * @property string $auth_key
 * @property string $api_auth_token
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $enrollment_no
 * @property string $name
 * @property string $father_name
 * @property string $mother_name
 * @property string $date_of_birth
 * @property string $gender
 * @property string $aadhaar_number
 * @property string $email
 * @property string $mobile_no
 * @property string $house_number
 * @property string $street
 * @property string $village
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int $medium_code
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
 * @property int $same_as_permanent_address
 * @property int $social_class_id
 * @property int $is_exserviceman
 * @property int $disability_id
 * @property int $disadvantage_group_id
 * @property int $orphan_id
 * @property string $guardian_name
 * @property int $mother_tongue_id
 * @property int $nationality_id
 * @property int $religion_id
 * @property int $previous_qualification_id
 * @property int $part_admission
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
 * @property int $previous_board
 * @property string $previous_year_of_passing
 * @property string $previous_roll_number
 * @property string $x_passing_year
 * @property string $x_roll_number
 * @property int $x_board
 * @property int $is_enrolled_in_science
 * @property int $is_email_verified
 * @property int $is_mobile_verified
 * @property int $exam_center
 * @property int $exam_center_country
 * @property int $exam_center_state
 * @property int $exam_center_district
 * @property int $study_center_country
 * @property int $study_center_state
 * @property int $study_center_district
 * @property int $form_step
 * @property int $transaction_id
 * @property int $application_status
 * @property int $pay_status
 * @property string $registration_date
 * @property int $is_active
 * @property int $is_deleted
 * @property int $modified_by
 * @property int $created_by
 * @property int $modified_on
 * @property int $created_on
 */
class DeletedPaidStudent extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'deleted_paid_student';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['reference_no'], 'string', 'max' => 12],
            [['stream_code', 'block_code', 'course_code', 'created_on', 'created_by'], 'integer'],
            [['name', 'email'], 'string', 'max' => 255],
            [['mobile_no'], 'string', 'max' => 10],
            [['email'], 'unique'],
            [['data'],'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'guid' => 'Guid',
            'reference_no' => 'Reference No',
            'auth_key' => 'Auth Key',
            'api_auth_token' => 'Api Auth Token',
            'password_hash' => 'Password Hash',
            'password_reset_token' => 'Password Reset Token',
            'enrollment_no' => 'Enrollment No',
            'name' => 'Name',
            'email' => 'Email',
            'pay_status' => 'Pay Status',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
            'data' => 'Data',
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::className(), ['student_created_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications0()
    {
        return $this->hasMany(Notification::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::className(), ['code' => 'academic_year_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::className(), ['code' => 'block_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCountryCode()
    {
        return $this->hasOne(Country::className(), ['code' => 'country_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::className(), ['code' => 'course_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistrictCode()
    {
        return $this->hasOne(District::className(), ['code' => 'district_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::className(), ['code' => 'medium_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::className(), ['code' => 'state_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::className(), ['code' => 'stream_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::className(), ['id' => 'study_center_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocuments()
    {
        return $this->hasMany(StudentDocument::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::className(), ['created_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees0()
    {
        return $this->hasMany(StudentFee::className(), ['modified_by' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees1()
    {
        return $this->hasMany(StudentFee::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentStudyCenters()
    {
        return $this->hasMany(StudentStudyCenter::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::className(), ['student_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::className(), ['student_id' => 'id']);
    }
}
