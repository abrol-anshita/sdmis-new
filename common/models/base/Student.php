<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "student".
 *
 * @property int $id
 * @property string|null $guid
 * @property int|null $admission_type
 * @property string|null $reference_no
 * @property int|null $academic_year_code
 * @property int $stream_code
 * @property int|null $block_code
 * @property int $course_code
 * @property int|null $trade_id
 * @property int|null $regional_code
 * @property int|null $study_center_id
 * @property string|null $identity_type
 * @property string|null $identity_no
 * @property string|null $abc_apar_id
 * @property int $existing_learner
 * @property string|null $auth_key
 * @property string|null $api_auth_token
 * @property string|null $password_hash
 * @property string|null $old_password1
 * @property string|null $old_password2
 * @property string|null $old_password3
 * @property string|null $password_reset_token
 * @property string|null $enrollment_no
 * @property string $name
 * @property string $father_name
 * @property string $mother_name
 * @property string $date_of_birth
 * @property string $gender
 * @property string|null $aadhaar_number
 * @property string|null $email
 * @property string $mobile_no
 * @property int|null $medium_code
 * @property int $same_as_permanent_address
 * @property int|null $social_class_id
 * @property int|null $is_exserviceman
 * @property int|null $disability_id
 * @property int|null $previous_qualification_id
 * @property int|null $part_admission
 * @property int $persuing_pilot_licence
 * @property string|null $application_for
 * @property int $is_toc
 * @property int|null $marksheet_received
 * @property int|null $previous_qualification_status
 * @property int|null $previous_board
 * @property string|null $previous_year_of_passing
 * @property string|null $previous_roll_number
 * @property int|null $x_passing_year
 * @property int|null $x_passing_month
 * @property string|null $x_roll_number
 * @property int|null $x_board
 * @property int|null $is_enrolled_in_science
 * @property int|null $is_email_verified
 * @property int|null $is_mobile_verified
 * @property int|null $exam_center
 * @property int|null $exam_center_country
 * @property int|null $exam_center_state
 * @property int|null $exam_center_district
 * @property int|null $study_center_country
 * @property int|null $study_center_state
 * @property int|null $study_center_district
 * @property int|null $form_step
 * @property int|null $application_status
 * @property int|null $pay_status
 * @property int|null $vos_pay_status
 * @property int $is_ai_register
 * @property string|null $registration_date
 * @property int $is_nepia
 * @property int|null $command_id
 * @property int $is_army_ward
 * @property string|null $nearest_post_office
 * @property int $is_active
 * @property int $is_deleted
 * @property int $is_ftl
 * @property int|null $is_api
 * @property int|null $is_processed
 * @property int|null $beanstalk_job_id
 * @property string|null $otp_token
 * @property int|null $is_appear
 * @property int|null $is_result
 * @property int|null $modified_by
 * @property int|null $created_by
 * @property int|null $modified_on
 * @property int|null $created_on
 * @property string|null $other_docname
 * @property string|null $device_type
 * @property string|null $ip_address
 * @property string $master_name
 * @property int|null $is_self_certificate
 * @property int|null $is_jail
 * @property int|null $is_exam_fee
 * @property int|null $is_toc_fee_due
 * @property int $is_special_category
 * @property int|null $parent_child_id
 * @property string|null $alternate_email
 * @property int|null $alternate_mobile
 * @property string|null $bleap_email
 * @property int|null $failed_attempt
 * @property int|null $failed_timestamp
 * @property int|null $pcp_centre_id
 * @property int|null $approved_by
 * @property int|null $verified_by
 * @property string|null $theory_centre_code
 * @property string|null $practical_centre_code
 *
 * @property AcademicYear $academicYearCode
 * @property ApiLog[] $apiLogs
 * @property User $approvedBy
 * @property BeanstalkJob $beanstalkJob
 * @property BleapStudentLog[] $bleapStudentLogs
 * @property Block $blockCode
 * @property BulkTransactionDetail[] $bulkTransactionDetails
 * @property Student[] $children
 * @property Course $courseCode
 * @property CscRefundTransaction[] $cscRefundTransactions
 * @property ListType $disability
 * @property Country $examCenterCountry
 * @property District $examCenterDistrict
 * @property State $examCenterState
 * @property ExamOnDemand[] $examOnDemands
 * @property LogStudentApi[] $logStudentApis
 * @property LogStudentProfile[] $logStudentProfiles
 * @property LogSubjectExpertAssignment[] $logSubjectExpertAssignments
 * @property LogUnmask[] $logUnmasks
 * @property LogUserActivity[] $logUserActivities
 * @property Medium $mediumCode
 * @property Notification[] $notifications
 * @property Notification[] $notifications0
 * @property Student $parentChild
 * @property Student[] $parents
 * @property PcpBatchStudent[] $pcpBatchStudents
 * @property PcpBatch[] $pcpBatches
 * @property StudyCenter $pcpCentre
 * @property Board $previousBoard
 * @property ListType $previousQualification
 * @property Regional $regionalCode
 * @property ListType $socialClass
 * @property Stream $streamCode
 * @property StudentActivity[] $studentActivities
 * @property StudentAddress[] $studentAddresses
 * @property StudentBookTrack[] $studentBookTracks
 * @property StudentConnection[] $studentConnections
 * @property StudentConsent[] $studentConsents
 * @property StudentDocumentArchive[] $studentDocumentArchives
 * @property StudentDocument[] $studentDocuments
 * @property StudentEdmingle[] $studentEdmingles
 * @property StudentEservice[] $studentEservices
 * @property StudentEservice[] $studentEservices0
 * @property StudentEservice[] $studentEservices1
 * @property StudentExamOndemand[] $studentExamOndemands
 * @property StudentExamSubjectApril20[] $studentExamSubjectApril20s
 * @property StudentExamSubjectArchieve[] $studentExamSubjectArchieves
 * @property StudentExamSubject[] $studentExamSubjects
 * @property StudentFee[] $studentFees
 * @property StudentFreeExamSubject[] $studentFreeExamSubjects
 * @property StudentParentChild[] $studentParentChildren
 * @property StudentParentChild[] $studentParentChildren0
 * @property StudentParentChild[] $studentParentChildren1
 * @property StudentPreviousSubject[] $studentPreviousSubjects
 * @property StudentProfile[] $studentProfiles
 * @property StudentRecheckSubject[] $studentRecheckSubjects
 * @property StudentResultCorrection[] $studentResultCorrections
 * @property StudentResultCorrection[] $studentResultCorrections0
 * @property StudentResult[] $studentResults
 * @property StudentStudyCenter[] $studentStudyCenters
 * @property StudentSubjectRecheck[] $studentSubjectRechecks
 * @property StudentSubjectTmaLog[] $studentSubjectTmaLogs
 * @property StudentSubject[] $studentSubjects
 * @property StudentVideo[] $studentVideos
 * @property StudentWriter[] $studentWriters
 * @property Student[] $students
 * @property Student[] $students0
 * @property Student[] $students1
 * @property StudyCenter $studyCenter
 * @property Country $studyCenterCountry
 * @property District $studyCenterDistrict
 * @property State $studyCenterState
 * @property Subject[] $subjectCodes
 * @property Subject[] $subjectCodes0
 * @property Trade $trade
 * @property User $verifiedBy
 * @property Board $xBoard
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
            [['admission_type', 'academic_year_code', 'stream_code', 'block_code', 'course_code', 'trade_id', 'regional_code', 'study_center_id', 'existing_learner', 'medium_code', 'same_as_permanent_address', 'social_class_id', 'is_exserviceman', 'disability_id', 'previous_qualification_id', 'part_admission', 'persuing_pilot_licence', 'is_toc', 'marksheet_received', 'previous_qualification_status', 'previous_board', 'x_passing_year', 'x_passing_month', 'x_board', 'is_enrolled_in_science', 'is_email_verified', 'is_mobile_verified', 'exam_center', 'exam_center_country', 'exam_center_state', 'exam_center_district', 'study_center_country', 'study_center_state', 'study_center_district', 'form_step', 'application_status', 'pay_status', 'vos_pay_status', 'is_ai_register', 'is_nepia', 'command_id', 'is_army_ward', 'is_active', 'is_deleted', 'is_ftl', 'is_api', 'is_processed', 'beanstalk_job_id', 'is_appear', 'is_result', 'modified_by', 'created_by', 'modified_on', 'created_on', 'is_self_certificate', 'is_jail', 'is_exam_fee', 'is_toc_fee_due', 'is_special_category', 'parent_child_id', 'alternate_mobile', 'failed_attempt', 'failed_timestamp', 'pcp_centre_id', 'approved_by', 'verified_by'], 'integer'],
            [['stream_code', 'course_code', 'name', 'father_name', 'mother_name', 'date_of_birth', 'gender', 'mobile_no', 'master_name'], 'required'],
            [['date_of_birth', 'registration_date'], 'safe'],
            [['gender'], 'string'],
            [['guid'], 'string', 'max' => 40],
            [['reference_no'], 'string', 'max' => 12],
            [['identity_type', 'identity_no', 'enrollment_no'], 'string', 'max' => 50],
            [['abc_apar_id', 'aadhaar_number', 'previous_roll_number', 'x_roll_number', 'device_type'], 'string', 'max' => 20],
            [['auth_key'], 'string', 'max' => 32],
            [['api_auth_token', 'password_hash', 'old_password1', 'old_password2', 'old_password3', 'password_reset_token', 'name', 'father_name', 'mother_name', 'email', 'other_docname', 'alternate_email', 'bleap_email'], 'string', 'max' => 255],
            [['mobile_no'], 'string', 'max' => 10],
            [['application_for', 'previous_year_of_passing'], 'string', 'max' => 100],
            [['nearest_post_office'], 'string', 'max' => 700],
            [['otp_token'], 'string', 'max' => 43],
            [['ip_address'], 'string', 'max' => 15],
            [['master_name'], 'string', 'max' => 500],
            [['theory_centre_code', 'practical_centre_code'], 'string', 'max' => 6],
            [['course_code', 'master_name', 'is_deleted'], 'unique', 'targetAttribute' => ['course_code', 'master_name', 'is_deleted']],
            [['reference_no'], 'unique'],
            [['enrollment_no'], 'unique'],
            [['guid'], 'unique'],
            [['email'], 'unique'],
            [['study_center_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::class, 'targetAttribute' => ['study_center_id' => 'id']],
            [['academic_year_code'], 'exist', 'skipOnError' => true, 'targetClass' => AcademicYear::class, 'targetAttribute' => ['academic_year_code' => 'code']],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['approved_by' => 'id']],
            [['beanstalk_job_id'], 'exist', 'skipOnError' => true, 'targetClass' => BeanstalkJob::class, 'targetAttribute' => ['beanstalk_job_id' => 'id']],
            [['block_code'], 'exist', 'skipOnError' => true, 'targetClass' => Block::class, 'targetAttribute' => ['block_code' => 'code']],
            [['course_code'], 'exist', 'skipOnError' => true, 'targetClass' => Course::class, 'targetAttribute' => ['course_code' => 'code']],
            [['disability_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['disability_id' => 'id']],
            [['exam_center_country'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['exam_center_country' => 'code']],
            [['exam_center_district'], 'exist', 'skipOnError' => true, 'targetClass' => District::class, 'targetAttribute' => ['exam_center_district' => 'code']],
            [['exam_center_state'], 'exist', 'skipOnError' => true, 'targetClass' => State::class, 'targetAttribute' => ['exam_center_state' => 'code']],
            [['medium_code'], 'exist', 'skipOnError' => true, 'targetClass' => Medium::class, 'targetAttribute' => ['medium_code' => 'code']],
            [['parent_child_id'], 'exist', 'skipOnError' => true, 'targetClass' => Student::class, 'targetAttribute' => ['parent_child_id' => 'id']],
            [['pcp_centre_id'], 'exist', 'skipOnError' => true, 'targetClass' => StudyCenter::class, 'targetAttribute' => ['pcp_centre_id' => 'id']],
            [['previous_board'], 'exist', 'skipOnError' => true, 'targetClass' => Board::class, 'targetAttribute' => ['previous_board' => 'code']],
            [['previous_qualification_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['previous_qualification_id' => 'id']],
            [['regional_code'], 'exist', 'skipOnError' => true, 'targetClass' => Regional::class, 'targetAttribute' => ['regional_code' => 'code']],
            [['social_class_id'], 'exist', 'skipOnError' => true, 'targetClass' => ListType::class, 'targetAttribute' => ['social_class_id' => 'id']],
            [['stream_code'], 'exist', 'skipOnError' => true, 'targetClass' => Stream::class, 'targetAttribute' => ['stream_code' => 'code']],
            [['study_center_country'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['study_center_country' => 'code']],
            [['study_center_district'], 'exist', 'skipOnError' => true, 'targetClass' => District::class, 'targetAttribute' => ['study_center_district' => 'code']],
            [['study_center_state'], 'exist', 'skipOnError' => true, 'targetClass' => State::class, 'targetAttribute' => ['study_center_state' => 'code']],
            [['trade_id'], 'exist', 'skipOnError' => true, 'targetClass' => Trade::class, 'targetAttribute' => ['trade_id' => 'id']],
            [['verified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['verified_by' => 'id']],
            [['x_board'], 'exist', 'skipOnError' => true, 'targetClass' => Board::class, 'targetAttribute' => ['x_board' => 'code']],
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
            'admission_type' => 'Admission Type',
            'reference_no' => 'Reference No',
            'academic_year_code' => 'Academic Year Code',
            'stream_code' => 'Stream Code',
            'block_code' => 'Block Code',
            'course_code' => 'Course Code',
            'trade_id' => 'Trade ID',
            'regional_code' => 'Regional Code',
            'study_center_id' => 'Study Center ID',
            'identity_type' => 'Identity Type',
            'identity_no' => 'Identity No',
            'abc_apar_id' => 'Abc Apar ID',
            'existing_learner' => 'Existing Learner',
            'auth_key' => 'Auth Key',
            'api_auth_token' => 'Api Auth Token',
            'password_hash' => 'Password Hash',
            'old_password1' => 'Old Password1',
            'old_password2' => 'Old Password2',
            'old_password3' => 'Old Password3',
            'password_reset_token' => 'Password Reset Token',
            'enrollment_no' => 'Enrollment No',
            'name' => 'Name',
            'father_name' => 'Father Name',
            'mother_name' => 'Mother Name',
            'date_of_birth' => 'Date Of Birth',
            'gender' => 'Gender',
            'aadhaar_number' => 'Aadhaar Number',
            'email' => 'Email',
            'mobile_no' => 'Mobile No',
            'medium_code' => 'Medium Code',
            'same_as_permanent_address' => 'Same As Permanent Address',
            'social_class_id' => 'Social Class ID',
            'is_exserviceman' => 'Is Exserviceman',
            'disability_id' => 'Disability ID',
            'previous_qualification_id' => 'Previous Qualification ID',
            'part_admission' => 'Part Admission',
            'persuing_pilot_licence' => 'Persuing Pilot Licence',
            'application_for' => 'Application For',
            'is_toc' => 'Is Toc',
            'marksheet_received' => 'Marksheet Received',
            'previous_qualification_status' => 'Previous Qualification Status',
            'previous_board' => 'Previous Board',
            'previous_year_of_passing' => 'Previous Year Of Passing',
            'previous_roll_number' => 'Previous Roll Number',
            'x_passing_year' => 'X Passing Year',
            'x_passing_month' => 'X Passing Month',
            'x_roll_number' => 'X Roll Number',
            'x_board' => 'X Board',
            'is_enrolled_in_science' => 'Is Enrolled In Science',
            'is_email_verified' => 'Is Email Verified',
            'is_mobile_verified' => 'Is Mobile Verified',
            'exam_center' => 'Exam Center',
            'exam_center_country' => 'Exam Center Country',
            'exam_center_state' => 'Exam Center State',
            'exam_center_district' => 'Exam Center District',
            'study_center_country' => 'Study Center Country',
            'study_center_state' => 'Study Center State',
            'study_center_district' => 'Study Center District',
            'form_step' => 'Form Step',
            'application_status' => 'Application Status',
            'pay_status' => 'Pay Status',
            'vos_pay_status' => 'Vos Pay Status',
            'is_ai_register' => 'Is Ai Register',
            'registration_date' => 'Registration Date',
            'is_nepia' => 'Is Nepia',
            'command_id' => 'Command ID',
            'is_army_ward' => 'Is Army Ward',
            'nearest_post_office' => 'Nearest Post Office',
            'is_active' => 'Is Active',
            'is_deleted' => 'Is Deleted',
            'is_ftl' => 'Is Ftl',
            'is_api' => 'Is Api',
            'is_processed' => 'Is Processed',
            'beanstalk_job_id' => 'Beanstalk Job ID',
            'otp_token' => 'Otp Token',
            'is_appear' => 'Is Appear',
            'is_result' => 'Is Result',
            'modified_by' => 'Modified By',
            'created_by' => 'Created By',
            'modified_on' => 'Modified On',
            'created_on' => 'Created On',
            'other_docname' => 'Other Docname',
            'device_type' => 'Device Type',
            'ip_address' => 'Ip Address',
            'master_name' => 'Master Name',
            'is_self_certificate' => 'Is Self Certificate',
            'is_jail' => 'Is Jail',
            'is_exam_fee' => 'Is Exam Fee',
            'is_toc_fee_due' => 'Is Toc Fee Due',
            'is_special_category' => 'Is Special Category',
            'parent_child_id' => 'Parent Child ID',
            'alternate_email' => 'Alternate Email',
            'alternate_mobile' => 'Alternate Mobile',
            'bleap_email' => 'Bleap Email',
            'failed_attempt' => 'Failed Attempt',
            'failed_timestamp' => 'Failed Timestamp',
            'pcp_centre_id' => 'Pcp Centre ID',
            'approved_by' => 'Approved By',
            'verified_by' => 'Verified By',
            'theory_centre_code' => 'Theory Centre Code',
            'practical_centre_code' => 'Practical Centre Code',
        ];
    }

    /**
     * Gets query for [[AcademicYearCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYearCode()
    {
        return $this->hasOne(AcademicYear::class, ['code' => 'academic_year_code']);
    }

    /**
     * Gets query for [[ApiLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApiLogs()
    {
        return $this->hasMany(ApiLog::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[ApprovedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getApprovedBy()
    {
        return $this->hasOne(User::class, ['id' => 'approved_by']);
    }

    /**
     * Gets query for [[BeanstalkJob]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBeanstalkJob()
    {
        return $this->hasOne(BeanstalkJob::class, ['id' => 'beanstalk_job_id']);
    }

    /**
     * Gets query for [[BleapStudentLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBleapStudentLogs()
    {
        return $this->hasMany(BleapStudentLog::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[BlockCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBlockCode()
    {
        return $this->hasOne(Block::class, ['code' => 'block_code']);
    }

    /**
     * Gets query for [[BulkTransactionDetails]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBulkTransactionDetails()
    {
        return $this->hasMany(BulkTransactionDetail::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Children]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChildren()
    {
        return $this->hasMany(Student::class, ['id' => 'child_id'])->viaTable('student_parent_child', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[CourseCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCourseCode()
    {
        return $this->hasOne(Course::class, ['code' => 'course_code']);
    }

    /**
     * Gets query for [[CscRefundTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCscRefundTransactions()
    {
        return $this->hasMany(CscRefundTransaction::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Disability]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisability()
    {
        return $this->hasOne(ListType::class, ['id' => 'disability_id']);
    }

    /**
     * Gets query for [[ExamCenterCountry]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterCountry()
    {
        return $this->hasOne(Country::class, ['code' => 'exam_center_country']);
    }

    /**
     * Gets query for [[ExamCenterDistrict]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterDistrict()
    {
        return $this->hasOne(District::class, ['code' => 'exam_center_district']);
    }

    /**
     * Gets query for [[ExamCenterState]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamCenterState()
    {
        return $this->hasOne(State::class, ['code' => 'exam_center_state']);
    }

    /**
     * Gets query for [[ExamOnDemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExamOnDemands()
    {
        return $this->hasMany(ExamOnDemand::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogStudentApis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentApis()
    {
        return $this->hasMany(LogStudentApi::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogStudentProfiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogStudentProfiles()
    {
        return $this->hasMany(LogStudentProfile::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogSubjectExpertAssignments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogSubjectExpertAssignments()
    {
        return $this->hasMany(LogSubjectExpertAssignment::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogUnmasks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogUnmasks()
    {
        return $this->hasMany(LogUnmask::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[LogUserActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogUserActivities()
    {
        return $this->hasMany(LogUserActivity::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[MediumCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMediumCode()
    {
        return $this->hasOne(Medium::class, ['code' => 'medium_code']);
    }

    /**
     * Gets query for [[Notifications]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications()
    {
        return $this->hasMany(Notification::class, ['student_created_by' => 'id']);
    }

    /**
     * Gets query for [[Notifications0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotifications0()
    {
        return $this->hasMany(Notification::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[ParentChild]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParentChild()
    {
        return $this->hasOne(Student::class, ['id' => 'parent_child_id']);
    }

    /**
     * Gets query for [[Parents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParents()
    {
        return $this->hasMany(Student::class, ['id' => 'parent_id'])->viaTable('student_parent_child', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[PcpBatchStudents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatchStudents()
    {
        return $this->hasMany(PcpBatchStudent::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[PcpBatches]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpBatches()
    {
        return $this->hasMany(PcpBatch::class, ['id' => 'pcp_batch_id'])->viaTable('pcp_batch_student', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[PcpCentre]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPcpCentre()
    {
        return $this->hasOne(StudyCenter::class, ['id' => 'pcp_centre_id']);
    }

    /**
     * Gets query for [[PreviousBoard]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousBoard()
    {
        return $this->hasOne(Board::class, ['code' => 'previous_board']);
    }

    /**
     * Gets query for [[PreviousQualification]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousQualification()
    {
        return $this->hasOne(ListType::class, ['id' => 'previous_qualification_id']);
    }

    /**
     * Gets query for [[RegionalCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegionalCode()
    {
        return $this->hasOne(Regional::class, ['code' => 'regional_code']);
    }

    /**
     * Gets query for [[SocialClass]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSocialClass()
    {
        return $this->hasOne(ListType::class, ['id' => 'social_class_id']);
    }

    /**
     * Gets query for [[StreamCode]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStreamCode()
    {
        return $this->hasOne(Stream::class, ['code' => 'stream_code']);
    }

    /**
     * Gets query for [[StudentActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentActivities()
    {
        return $this->hasMany(StudentActivity::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentAddresses]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentAddresses()
    {
        return $this->hasMany(StudentAddress::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentBookTracks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentBookTracks()
    {
        return $this->hasMany(StudentBookTrack::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentConnections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentConnections()
    {
        return $this->hasMany(StudentConnection::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentConsents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentConsents()
    {
        return $this->hasMany(StudentConsent::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentDocumentArchives]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocumentArchives()
    {
        return $this->hasMany(StudentDocumentArchive::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentDocuments()
    {
        return $this->hasMany(StudentDocument::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentEdmingles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEdmingles()
    {
        return $this->hasMany(StudentEdmingle::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentEservices]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices()
    {
        return $this->hasMany(StudentEservice::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentEservices0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices0()
    {
        return $this->hasMany(StudentEservice::class, ['modified_by' => 'id']);
    }

    /**
     * Gets query for [[StudentEservices1]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentEservices1()
    {
        return $this->hasMany(StudentEservice::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamOndemands]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamOndemands()
    {
        return $this->hasMany(StudentExamOndemand::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamSubjectApril20s]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectApril20s()
    {
        return $this->hasMany(StudentExamSubjectApril20::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamSubjectArchieves]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjectArchieves()
    {
        return $this->hasMany(StudentExamSubjectArchieve::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentExamSubjects()
    {
        return $this->hasMany(StudentExamSubject::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentFees]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentFreeExamSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFreeExamSubjects()
    {
        return $this->hasMany(StudentFreeExamSubject::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentParentChildren]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentParentChildren()
    {
        return $this->hasMany(StudentParentChild::class, ['child_id' => 'id']);
    }

    /**
     * Gets query for [[StudentParentChildren0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentParentChildren0()
    {
        return $this->hasMany(StudentParentChild::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentParentChildren1]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentParentChildren1()
    {
        return $this->hasMany(StudentParentChild::class, ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[StudentPreviousSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentPreviousSubjects()
    {
        return $this->hasMany(StudentPreviousSubject::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentProfiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentProfiles()
    {
        return $this->hasMany(StudentProfile::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentRecheckSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentRecheckSubjects()
    {
        return $this->hasMany(StudentRecheckSubject::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentResultCorrections]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections()
    {
        return $this->hasMany(StudentResultCorrection::class, ['created_by' => 'id']);
    }

    /**
     * Gets query for [[StudentResultCorrections0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResultCorrections0()
    {
        return $this->hasMany(StudentResultCorrection::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentResults]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentResults()
    {
        return $this->hasMany(StudentResult::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentStudyCenters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentStudyCenters()
    {
        return $this->hasMany(StudentStudyCenter::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjectRechecks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectRechecks()
    {
        return $this->hasMany(StudentSubjectRecheck::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjectTmaLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjectTmaLogs()
    {
        return $this->hasMany(StudentSubjectTmaLog::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentSubjects]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentSubjects()
    {
        return $this->hasMany(StudentSubject::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentVideos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentVideos()
    {
        return $this->hasMany(StudentVideo::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[StudentWriters]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudentWriters()
    {
        return $this->hasMany(StudentWriter::class, ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Students]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents()
    {
        return $this->hasMany(Student::class, ['parent_child_id' => 'id']);
    }

    /**
     * Gets query for [[Students0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents0()
    {
        return $this->hasMany(Student::class, ['id' => 'student_id'])->viaTable('student_parent_child', ['child_id' => 'id']);
    }

    /**
     * Gets query for [[Students1]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudents1()
    {
        return $this->hasMany(Student::class, ['id' => 'student_id'])->viaTable('student_parent_child', ['parent_id' => 'id']);
    }

    /**
     * Gets query for [[StudyCenter]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenter()
    {
        return $this->hasOne(StudyCenter::class, ['id' => 'study_center_id']);
    }

    /**
     * Gets query for [[StudyCenterCountry]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterCountry()
    {
        return $this->hasOne(Country::class, ['code' => 'study_center_country']);
    }

    /**
     * Gets query for [[StudyCenterDistrict]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterDistrict()
    {
        return $this->hasOne(District::class, ['code' => 'study_center_district']);
    }

    /**
     * Gets query for [[StudyCenterState]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStudyCenterState()
    {
        return $this->hasOne(State::class, ['code' => 'study_center_state']);
    }

    /**
     * Gets query for [[SubjectCodes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes()
    {
        return $this->hasMany(Subject::class, ['code' => 'subject_code'])->viaTable('student_previous_subject', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[SubjectCodes0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSubjectCodes0()
    {
        return $this->hasMany(Subject::class, ['code' => 'subject_code'])->viaTable('student_subject', ['student_id' => 'id']);
    }

    /**
     * Gets query for [[Trade]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrade()
    {
        return $this->hasOne(Trade::class, ['id' => 'trade_id']);
    }

    /**
     * Gets query for [[VerifiedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVerifiedBy()
    {
        return $this->hasOne(User::class, ['id' => 'verified_by']);
    }

    /**
     * Gets query for [[XBoard]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getXBoard()
    {
        return $this->hasOne(Board::class, ['code' => 'x_board']);
    }
}
