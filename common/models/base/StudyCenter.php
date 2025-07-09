<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "study_center".
 *
 * @property int $id
 * @property string $code
 * @property string|null $ai_code
 * @property string $guid
 * @property int|null $category
 * @property int|null $regional_center_code
 * @property int|null $country_code
 * @property int $state_code
 * @property int $district_code
 * @property int|null $geo_block_code
 * @property int|null $is_nodal
 * @property string|null $nodal_center_code
 * @property string|null $name
 * @property int $is_science
 * @property int $jail
 * @property int $type
 * @property string|null $school
 * @property string|null $address1
 * @property string|null $address2
 * @property string|null $address3
 * @property string|null $pincode
 * @property string|null $phone_no
 * @property string|null $mobile_no
 * @property string|null $std_code
 * @property string|null $email
 * @property string|null $coordinator_name
 * @property string|null $principal_name
 * @property string|null $viceprincipal_name
 * @property string|null $head_name
 * @property string|null $designation
 * @property int $gender_for
 * @property string|null $town_name
 * @property int $is_disabled
 * @property int $is_army
 * @property int $command_id
 * @property int|null $is_email_verified
 * @property int|null $is_mobile_verified
 * @property int $is_active
 * @property int $is_deleted
 * @property int|null $status_reason_id
 * @property int|null $is_spqem
 * @property int $is_practical_centre
 * @property int $study_center_type
 * @property string|null $latitude
 * @property string|null $longitude
 * @property int|null $renewal_required
 * @property string|null $accreditation_expiry_date
 * @property int|null $accreditation_year
 * @property string|null $accreditation_date
 * @property int|null $accreditation_upto
 * @property int|null $student_registration_enabled
 * @property int|null $is_fee_required
 * @property int|null $sub_category
 * @property int|null $created_by
 * @property int|null $modified_by
 * @property int|null $created_on
 * @property int|null $modified_on
 * @property string|null $temp
 * @property string|null $bank_account_holder_name
 * @property string|null $bank_name
 * @property string|null $bank_account_number
 * @property string|null $ifsc_code
 * @property int|null $media_id1
 * @property int|null $media_id2
 * @property int|null $old_rc
 * @property int|null $accreditation_media_id
 * @property int $status_update_inprocess
 * @property string|null $udise_code
 *
 * @property Media $accreditationMedia
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property Country $countryCode
 * @property Course[] $courseCodes
 * @property District $districtCode
 * @property MstGeoBlock $geoBlockCode
 * @property Media $mediaId1
 * @property Media $mediaId2
 * @property PcpBatch[] $pcpBatches
 * @property PcpStudyCentreAllocation[] $pcpStudyCentreAllocations
 * @property PcpStudyCentreAllocation[] $pcpStudyCentreAllocations0
 * @property Regional $regionalCenterCode
 * @property ResultArchieve[] $resultArchieves
 * @property Result[] $results
 * @property State $stateCode
 * @property ListType $statusReason
 * @property StudentStudyCenter[] $studentStudyCenters
 * @property Student[] $students
 * @property Student[] $students0
 * @property StudyCenterCourse[] $studyCenterCourses
 * @property StudyCenterDatesheet[] $studyCenterDatesheets
 * @property StudyCenterLog[] $studyCenterLogs
 * @property StudyCenterMedium[] $studyCenterMedia
 * @property StudyCenterNotification[] $studyCenterNotifications
 * @property StudyCenterSeat[] $studyCenterSeats
 * @property StudyCenterStatus[] $studyCenterStatuses
 * @property StudyCentreSubject[] $studyCentreSubjects
 * @property Medium[] $studyMediumCodes
 * @property Subject[] $subjectCodes
 * @property SubjectExpert[] $subjectExperts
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
            [['category', 'regional_center_code', 'country_code', 'state_code', 'district_code', 'geo_block_code', 'is_nodal', 'is_science', 'jail', 'type', 'gender_for', 'is_disabled', 'is_army', 'command_id', 'is_email_verified', 'is_mobile_verified', 'is_active', 'is_deleted', 'status_reason_id', 'is_spqem', 'is_practical_centre', 'study_center_type', 'renewal_required', 'accreditation_year', 'accreditation_upto', 'student_registration_enabled', 'is_fee_required', 'sub_category', 'created_by', 'modified_by', 'created_on', 'modified_on', 'media_id1', 'media_id2', 'old_rc', 'accreditation_media_id', 'status_update_inprocess'], 'integer'],
            [['accreditation_expiry_date', 'accreditation_date'], 'safe'],
            [['code', 'nodal_center_code', 'pincode'], 'string', 'max' => 6],
            [['ai_code'], 'string', 'max' => 9],
            [['guid'], 'string', 'max' => 36],
            [['name', 'coordinator_name', 'principal_name', 'viceprincipal_name', 'town_name', 'temp'], 'string', 'max' => 100],
            [['school'], 'string', 'max' => 150],
            [['address1', 'address2', 'address3', 'bank_account_holder_name', 'bank_name', 'bank_account_number', 'ifsc_code'], 'string', 'max' => 255],
            [['phone_no', 'std_code', 'email', 'head_name', 'designation'], 'string', 'max' => 50],
            [['mobile_no'], 'string', 'max' => 10],
            [['latitude', 'longitude'], 'string', 'max' => 32],
            [['udise_code'], 'string', 'max' => 11],
            [['guid'], 'unique'],
            [['code'], 'unique'],
            [['code', 'country_code', 'state_code', 'district_code'], 'unique', 'targetAttribute' => ['code', 'country_code', 'state_code', 'district_code']],
            [['geo_block_code'], 'exist', 'skipOnError' => true, 'targetClass' => MstGeoBlock::class, 'targetAttribute' => ['geo_block_code' => 'code']],
            [['accreditation_media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::class, 'targetAttribute' => ['accreditation_media_id' => 'id']],
            [['country_code'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['country_code' => 'code']],
            [['district_code'], 'exist', 'skipOnError' => true, 'targetClass' => District::class, 'targetAttribute' => ['district_code' => 'code']],
            [['media_id1'], 'exist', 'skipOnError' => true, 'targetClass' => Media::class, 'targetAttribute' => ['media_id1' => 'id']],
            [['media_id2'], 'exist', 'skipOnError' => true, 'targetClass' => Media::class, 'targetAttribute' => ['media_id2' => 'id']],
            [['regional_center_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::class, 'targetAttribute' => ['regional_center_code' => 'code']],
            [['state_code'], 'exist', 'skipOnError' => true, 'targetClass' => State::class, 'targetAttribute' => ['state_code' => 'code']],
            [['status_reason_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['status_reason_id' => 'id']],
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
            'geo_block_code' => 'Geo Block Code',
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
            'coordinator_name' => 'Coordinator Name',
            'principal_name' => 'Principal Name',
            'viceprincipal_name' => 'Viceprincipal Name',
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
            'status_reason_id' => 'Status Reason ID',
            'is_spqem' => 'Is Spqem',
            'is_practical_centre' => 'Is Practical Centre',
            'study_center_type' => 'Study Center Type',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'renewal_required' => 'Renewal Required',
            'accreditation_expiry_date' => 'Accreditation Expiry Date',
            'accreditation_year' => 'Accreditation Year',
            'accreditation_date' => 'Accreditation Date',
            'accreditation_upto' => 'Accreditation Upto',
            'student_registration_enabled' => 'Student Registration Enabled',
            'is_fee_required' => 'Is Fee Required',
            'sub_category' => 'Sub Category',
            'created_by' => 'Created By',
            'modified_by' => 'Modified By',
            'created_on' => 'Created On',
            'modified_on' => 'Modified On',
            'temp' => 'Temp',
            'bank_account_holder_name' => 'Bank Account Holder Name',
            'bank_name' => 'Bank Name',
            'bank_account_number' => 'Bank Account Number',
            'ifsc_code' => 'Ifsc Code',
            'media_id1' => 'Media Id1',
            'media_id2' => 'Media Id2',
            'old_rc' => 'Old Rc',
            'accreditation_media_id' => 'Accreditation Media ID',
            'status_update_inprocess' => 'Status Update Inprocess',
            'udise_code' => 'Udise Code',
        ];
    }

    /**
     * Gets query for [[AccreditationMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAccreditationMedia()
    {
        return $this->hasOne(Media::class, ['id' => 'accreditation_media_id']);
    }

    /**
     * Gets query for [[BulkTransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::class, ['study_centre_id' => 'id']);
    }

    /**
     * Gets query for [[CountryCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCountryCode()
    {
        return $this->hasOne(Country::class, ['code' => 'country_code']);
    }

    /**
     * Gets query for [[CourseCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCodes()
    {
        return $this->hasMany(Course::class, ['code' => 'course_code'])->viaTable('study_center_course', ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[DistrictCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDistrictCode()
    {
        return $this->hasOne(District::class, ['code' => 'district_code']);
    }

    /**
     * Gets query for [[GeoBlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGeoBlockCode()
    {
        return $this->hasOne(MstGeoBlock::class, ['code' => 'geo_block_code']);
    }

    /**
     * Gets query for [[MediaId1]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMediaId1()
    {
        return $this->hasOne(Media::class, ['id' => 'media_id1']);
    }

    /**
     * Gets query for [[MediaId2]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMediaId2()
    {
        return $this->hasOne(Media::class, ['id' => 'media_id2']);
    }

    /**
     * Gets query for [[PcpBatches]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[PcpStudyCentreAllocations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpStudyCentreAllocations()
    {
        return $this->hasMany(PcpStudyCentreAllocation::class, ['pcp_centre_id' => 'id']);
    }

    /**
     * Gets query for [[PcpStudyCentreAllocations0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpStudyCentreAllocations0()
    {
        return $this->hasMany(PcpStudyCentreAllocation::class, ['study_centre_id' => 'id']);
    }

    /**
     * Gets query for [[RegionalCenterCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCenterCode()
    {
        return $this->hasOne(Regional::class, ['code' => 'regional_center_code']);
    }

    /**
     * Gets query for [[ResultArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResultArchieves()
    {
        return $this->hasMany(ResultArchieve::class, ['study_center_code' => 'code']);
    }

    /**
     * Gets query for [[Results]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResults()
    {
        return $this->hasMany(Result::class, ['study_center_code' => 'code']);
    }

    /**
     * Gets query for [[StateCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStateCode()
    {
        return $this->hasOne(State::class, ['code' => 'state_code']);
    }

    /**
     * Gets query for [[StatusReason]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatusReason()
    {
        return $this->hasOne(ListType::class, ['id' => 'status_reason_id']);
    }

    /**
     * Gets query for [[StudentStudyCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentStudyCenters()
    {
        return $this->hasMany(StudentStudyCenter::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[Students0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::class, ['pcp_centre_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterCourses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCourses()
    {
        return $this->hasMany(StudyCenterCourse::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterDatesheets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterDatesheets()
    {
        return $this->hasMany(StudyCenterDatesheet::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterLogs()
    {
        return $this->hasMany(StudyCenterLog::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterMedia]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterMedia()
    {
        return $this->hasMany(StudyCenterMedium::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterNotifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterNotifications()
    {
        return $this->hasMany(StudyCenterNotification::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterSeats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterSeats()
    {
        return $this->hasMany(StudyCenterSeat::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenterStatuses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterStatuses()
    {
        return $this->hasMany(StudyCenterStatus::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCentreSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCentreSubjects()
    {
        return $this->hasMany(StudyCentreSubject::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[StudyMediumCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyMediumCodes()
    {
        return $this->hasMany(Medium::class, ['code' => 'study_medium_code'])->viaTable('study_center_medium', ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::class, ['code' => 'subject_code'])->viaTable('study_centre_subject', ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectExperts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectExperts()
    {
        return $this->hasMany(SubjectExpert::class, ['study_center_id' => 'id']);
    }

    /**
     * Gets query for [[UserConnections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserConnections()
    {
        return $this->hasMany(UserConnection::class, ['study_center_id' => 'id']);
    }
}
