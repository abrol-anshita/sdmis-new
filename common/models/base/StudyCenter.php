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
 * @property string $coordinator_name
 * @property string $principal_name
 * @property string $viceprincipal_name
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
 * @property int $is_practical_centre
 * @property int $study_center_type
 * @property int $renewal_required
 * @property int $student_registration_enabled
 * @property int $created_by
 * @property int $modified_by
 * @property int $created_on
 * @property int $modified_on
 * @property string $temp
 * @property string $bank_account_holder_name
 * @property string $bank_name
 * @property string $bank_account_number
 * @property string $ifsc_code
 * @property int $media_id1
 * @property int $media_id2
 * @property int $old_rc
 *
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property PcpBatch[] $pcpBatches
 * @property Result[] $results
 * @property ResultArchieve[] $resultArchieves
 * @property Student[] $students
 * @property StudentStudyCenter[] $studentStudyCenters
 * @property Country $countryCode
 * @property District $districtCode
 * @property Media $mediaId1
 * @property Media $mediaId2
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
            [['category', 'regional_center_code', 'country_code', 'state_code', 'district_code', 'is_nodal', 'is_science', 'jail', 'type', 'gender_for', 'is_disabled', 'is_army', 'command_id', 'is_email_verified', 'is_mobile_verified', 'is_active', 'is_deleted', 'is_spqem', 'is_practical_centre', 'study_center_type', 'renewal_required','student_registration_enabled', 'created_by', 'modified_by', 'created_on', 'modified_on', 'media_id1', 'media_id2', 'old_rc'], 'integer'],
            [['code', 'nodal_center_code', 'pincode'], 'string', 'max' => 6],
            [['ai_code'], 'string', 'max' => 9],
            [['guid'], 'string', 'max' => 36],
            [['name', 'coordinator_name', 'principal_name', 'viceprincipal_name', 'town_name', 'temp'], 'string', 'max' => 100],
            [['school'], 'string', 'max' => 150],
            [['address1', 'address2', 'address3', 'bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code'], 'string', 'max' => 255],
            [['phone_no', 'std_code', 'email', 'head_name', 'designation'], 'string', 'max' => 50],
            [['mobile_no'], 'string', 'max' => 10],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['code', 'country_code', 'state_code', 'district_code'], 'unique', 'targetAttribute' => ['code', 'country_code', 'state_code', 'district_code']],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::className(), 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::className(), 'targetAttribute' => ['district_code' => 'code']],
            [['media_id1'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id1' => 'id']],
            [['media_id2'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id2' => 'id']],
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
            'id' => Yii::t('app', 'ID'),
            'code' => Yii::t('app', 'Code'),
            'ai_code' => Yii::t('app', 'Ai Code'),
            'guid' => Yii::t('app', 'Guid'),
            'category' => Yii::t('app', 'Category'),
            'regional_center_code' => Yii::t('app', 'Regional Center Code'),
            'country_code' => Yii::t('app', 'Country Code'),
            'state_code' => Yii::t('app', 'State Code'),
            'district_code' => Yii::t('app', 'District Code'),
            'is_nodal' => Yii::t('app', 'Is Nodal'),
            'nodal_center_code' => Yii::t('app', 'Nodal Center Code'),
            'name' => Yii::t('app', 'Name'),
            'is_science' => Yii::t('app', 'Is Science'),
            'jail' => Yii::t('app', 'Jail'),
            'type' => Yii::t('app', 'Type'),
            'school' => Yii::t('app', 'School'),
            'address1' => Yii::t('app', 'Address1'),
            'address2' => Yii::t('app', 'Address2'),
            'address3' => Yii::t('app', 'Address3'),
            'pincode' => Yii::t('app', 'Pincode'),
            'phone_no' => Yii::t('app', 'Phone No'),
            'mobile_no' => Yii::t('app', 'Mobile No'),
            'std_code' => Yii::t('app', 'Std Code'),
            'email' => Yii::t('app', 'Email'),
            'coordinator_name' => Yii::t('app', 'Coordinator Name'),
            'principal_name' => Yii::t('app', 'Principal Name'),
            'viceprincipal_name' => Yii::t('app', 'Viceprincipal Name'),
            'head_name' => Yii::t('app', 'Head Name'),
            'designation' => Yii::t('app', 'Designation'),
            'gender_for' => Yii::t('app', 'Gender For'),
            'town_name' => Yii::t('app', 'Town Name'),
            'is_disabled' => Yii::t('app', 'Is Disabled'),
            'is_army' => Yii::t('app', 'Is Army'),
            'command_id' => Yii::t('app', 'Command ID'),
            'is_email_verified' => Yii::t('app', 'Is Email Verified'),
            'is_mobile_verified' => Yii::t('app', 'Is Mobile Verified'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'is_spqem' => Yii::t('app', 'Is Spqem'),
            'is_practical_centre' => Yii::t('app', 'Is Practical Centre'),
            'study_center_type' => Yii::t('app', 'Study Center Type'),
            'renewal_required' => Yii::t('app', 'Renewal Required'),
			'student_registration_enabled' => Yii::t('app', 'Student Registration Enabled'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_by' => Yii::t('app', 'Modified By'),
            'created_on' => Yii::t('app', 'Created On'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'temp' => Yii::t('app', 'Temp'),
            'bank_account_holder_name' => Yii::t('app', 'Bank Account Holder Name'),
            'bank_name' => Yii::t('app', 'Bank Name'),
            'bank_account_number' => Yii::t('app', 'Bank Account Number'),
            'ifsc_code' => Yii::t('app', 'Ifsc Code'),
            'media_id1' => Yii::t('app', 'Media Id1'),
            'media_id2' => Yii::t('app', 'Media Id2'),
            'old_rc' => Yii::t('app', 'Old Rc'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::className(), ['study_centre_id' => 'id']);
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
    public function getMediaId1()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id1']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMediaId2()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id2']);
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
