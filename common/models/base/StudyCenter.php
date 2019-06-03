<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center".
 *
 * @property int $id
 * @property string $code
 * @property string $ai_code
 * @property string $guid
 * @property int $category
 * @property int $regional_center_code
 * @property int $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int $is_nodal
 * @property string $nodal_center_code
 * @property string $name
 * @property int $is_science
 * @property int $jail
 * @property int $type
 * @property string $school
 * @property string $address1
 * @property string $address2
 * @property string $address3
 * @property string $pincode
 * @property string $phone_no
 * @property string $mobile_no
 * @property string $std_code
 * @property string $email
 * @property string $head_name
 * @property string $designation
 * @property int $gender_for
 * @property string $town_name
 * @property int $is_disabled
 * @property int $is_army
 * @property int $command_id
 * @property int $is_email_verified
 * @property int $is_mobile_verified
 * @property int $is_active
 * @property int $is_deleted
 * @property int $is_spqem
 * @property int $study_center_type
 * @property int $renewal_required
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 * @property string $temp
 * @property string $bank_account_holder_name
 * @property string $bank_name
 * @property string $bank_account_number
 * @property string $ifsc_code
 *
 * @property PcpBatch[] $pcpBatches
 * @property Result[] $results
 * @property ResultArchieve[] $resultArchieves
 * @property Student[] $students
 * @property StudentStudyCenter[] $studentStudyCenters
 * @property Country $countryCode
 * @property District $districtCode
 * @property Regional $regionalCenterCode
 * @property State $stateCode
 * @property StudyCenterCourse[] $studyCenterCourses
 * @property Course[] $courseCodes
 * @property StudyCenterLog[] $studyCenterLogs
 * @property StudyCenterMedium[] $studyCenterMedia
 * @property Medium[] $studyMediumCodes
 * @property StudyCenterSeat[] $studyCenterSeats
 * @property UserConnection[] $userConnections
 */
class StudyCenter extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'study_center';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'state_code', 'district_code'], 'required'],
            [['category', 'regional_center_code', 'country_code', 'state_code', 'district_code', 'is_nodal', 'is_science', 'jail', 'type', 'gender_for', 'is_disabled', 'is_army', 'command_id', 'is_email_verified', 'is_mobile_verified', 'is_active', 'is_deleted', 'is_spqem', 'study_center_type', 'renewal_required', 'created_by', 'modified_by', 'created_on', 'modified_on'], 'integer'],
            [['code', 'nodal_center_code', 'pincode'], 'string', 'max' => 6],
            [['ai_code'], 'string', 'max' => 9],
            [['guid'], 'string', 'max' => 36],
            [['name', 'town_name', 'temp'], 'string', 'max' => 100],
            [['school'], 'string', 'max' => 150],
            [['address1', 'address2', 'address3', 'bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code'], 'string', 'max' => 255],
            [['phone_no', 'std_code', 'email', 'head_name', 'designation'], 'string', 'max' => 50],
            [['mobile_no'], 'string', 'max' => 10],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['code', 'country_code', 'state_code', 'district_code'], 'unique', 'targetAttribute' => ['code', 'country_code', 'state_code', 'district_code']],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['regional_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::className(), 'targetAttribute' => ['regional_center_code' => 'code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::className(), 'targetAttribute' => ['state_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'code' => 'Code',
            'ai_code' => 'Ai Code',
            'guid' => 'Guid',
            'category' => 'Category',
            'regional_center_code' => 'Regional Center Code',
            'country_code' => 'Country Code',
            'state_code' => 'State Code',
            'district_code' => 'District Code',
            'is_nodal' => 'Is Nodal',
            'nodal_center_code' => 'Nodal Center Code',
            'name' => 'Name',
            'is_science' => 'Is Science',
            'jail' => 'Jail',
            'type' => 'Type',
            'school' => 'School',
            'address1' => 'Address1',
            'address2' => 'Address2',
            'address3' => 'Address3',
            'pincode' => 'Pincode',
            'phone_no' => 'Phone No',
            'mobile_no' => 'Mobile No',
            'std_code' => 'Std Code',
            'email' => 'Email',
            'head_name' => 'Head Name',
            'designation' => 'Designation',
            'gender_for' => 'Gender For',
            'town_name' => 'Town Name',
            'is_disabled' => 'Is Disabled',
            'is_army' => 'Is Army',
            'command_id' => 'Command ID',
            'is_email_verified' => 'Is Email Verified',
            'is_mobile_verified' => 'Is Mobile Verified',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'is_spqem' => 'Is Spqem',
            'study_center_type' => 'Study Center Type',
            'renewal_required' => 'Renewal Required',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'temp' => 'Temp',
            'bank_account_holder_name' => 'Bank Account Holder Name',
            'bank_name' => 'Bank Name',
            'bank_account_number' => 'Bank Account Number',
            'ifsc_code' => 'Ifsc Code',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::className(), ['study_center_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getResultArchieves()
    {
        return $this->hasMany(ResultArchieve::className(), ['study_center_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentStudyCenters()
    {
        return $this->hasMany(StudentStudyCenter::className(), ['study_center_id' => 'id']);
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
    public function getDistrictCode()
    {
        return $this->hasOne(District::className(), ['code' => 'district_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCenterCode()
    {
        return $this->hasOne(Regional::className(), ['code' => 'regional_center_code']);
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
    public function getStudyCenterCourses()
    {
        return $this->hasMany(StudyCenterCourse::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCodes()
    {
        return $this->hasMany(Course::className(), ['code' => 'course_code'])->viaTable('study_center_course', ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterLogs()
    {
        return $this->hasMany(StudyCenterLog::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterMedia()
    {
        return $this->hasMany(StudyCenterMedium::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyMediumCodes()
    {
        return $this->hasMany(Medium::className(), ['code' => 'study_medium_code'])->viaTable('study_center_medium', ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterSeats()
    {
        return $this->hasMany(StudyCenterSeat::className(), ['study_center_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserConnections()
    {
        return $this->hasMany(UserConnection::className(), ['study_center_id' => 'id']);
    }
}
